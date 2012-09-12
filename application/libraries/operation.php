<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 *  Operation library
 *
 *  This library handles multiple financial transactions
 *  that need to happen for certain operations, such as
 *  when a contest starts, a job is paid for, an assignment
 *  receives a payment etc.
 *
 */

class Operation
{
  // minimum amount to fund immediately from payment method without
  // queuing to pending (may be set to 0)
  public static $_MIN_IMMEDIATE_AMOUNT = 10;

  // review period for auto billing
  public static $_REVIEW_PERIOD_LENGTH = 4;
  public static $_REVIEW_PERIOD_START_DAY = 'monday';

  // security period for auto billing
  public static $_SECURITY_PERIOD_LENGTH = 6;
  public static $_SECURITY_PERIOD_START_DAY = 'friday';

  /**
   * Constructor
   *
   * Loads the calendar language file and sets the default time reference
   */
  public function __construct($config = array())
  {
    $this->ci = & get_instance();
    $this->ci->load->model_only('ledger');
    //$this->initialize($config);
  }

  /**
   * handle the project_has_unverified_funds field for contests
   *
   * $contest is a fully populated and existing project.  $amount should
   * be an invoice amt_total.
   *
   * @param object
   * @param float
   */
  protected function flagDCUnverifiedFunds($contest, $amount)
  {
    // Check to see if there are enough available funds to start the
    // contest.  Flag the contest if there are not enough funds.
    if ($contest->owner()->hasUnverifiedPaymentMethods() || (!$contest->owner()->canVerifyBalance($amount)))
    {
      $systemProject = $contest->systemProject();

      $systemProject->project_has_unverified_funds = $contest->owner()->id;

      // calling save_project directly to manually set the
      // project_has_unverified_funds flag
      $systemProject->save_project();
    }
  }

  /**
   * startNewDC
   *
   * This function takes in a project object and start
   * recording the transactions in the table that are
   * required for a contest to start.
   *
   * @param project $contest : a fully populated and existing project
   * @param mixed $payment_info: if this parameter is a number, then it's the payment_method_id, otherwise if it's an array, it's the parameters for a new payment method.
   */
  public function startNewDC( $contest, $payment_info = null )
  {
    $return = true;
    $transaction_ids = array();

    $paymentMethod = $this->ci->load->model_temp('paymentmethod');
    $invoice = $this->ci->load->model_temp('invoice');
    $systemproject = $this->ci->load->model_temp('systemproject');
    $paymentMethod->clear();
    $invoice->clear();
    $systemproject->clear();

    $global_project_id = $contest->project_get_project_id();

    // There is going to be an invoice for this operation, so lets
    // create that invoice
    $invoice->setModified();
    $invoice->user_id = $contest->owner_id;
    $invoice->project_id = $global_project_id;
    $invoice->note = 'Fee for starting Design Contest "'.$contest->name.'"';
    $invoice->action = Invoice::$_ACTION['dc_e_payment'];
    $invoice->amt_total = $contest->amount();
    $invoice->amt_tax = $contest->tax();
    $invoice->amt_htw = $contest->tourneyCharge() + $contest->fees();
    $invoice->amt_freelancer = $invoice->amt_total - $invoice->amt_tax - $invoice->amt_htw;
    if( !empty( $contest->start_date ) )
      $invoice->created = $contest->start_date;
    $invoice->setCreated();
    $invoice->status = Ledger::$_STATUS['pending'];
    $invoice->save();

    $this->flagDCUnverifiedFunds($contest, $invoice->amt_total);

    // Transfer the admin fee from the project account to HTW
    if( ledger::pushTransactions($transaction_ids, self::transferToHTW( $contest->adminFee(), $contest->owner_id, $global_project_id, Ledger::$_TYPE['fees'], null, 'Listing fee for '.$contest->name, $invoice->id ) ) === false )
    {
      $invoice->setActionFlag('flag_fail', true);
      return array('status' => false,'confidence' => false);
    }

    // Transfer the commision from the project to HTW
    if( ledger::pushTransactions($transaction_ids, self::transferToHTW( $contest->tourneyCharge(), $contest->owner_id, $global_project_id, Ledger::$_TYPE['commission'], null, 'Commission for '.$contest->name, $invoice->id ) ) === false )
    {
      $invoice->setActionFlag('flag_fail', true);
      return array('status' => false,'confidence' => false);
    }

    // Transfer each prize amount from the project account to HTW
    foreach( $contest->prizes() as $prize )
    {
      $amount = $prize->amount - $prize->amount * project::$_TOURNEY_PERCENT;
      if( ledger::pushTransactions($transaction_ids, self::transferToHTW( $amount, $contest->owner_id, $global_project_id, Ledger::$_TYPE['prize'], null, 'Prize for '.$contest->name, $invoice->id ) ) === false )
      {
        $invoice->setActionFlag('flag_fail', true);
        return array('status' => false,'confidence' => false);
      }
    }

    // Transfer each paid feature from the project account to HTW
    foreach( $contest->features('paid') as $feature )
    {
      if( ledger::pushTransactions($transaction_ids, self::transferToHTW( $feature['price'], $contest->owner_id, $global_project_id, Ledger::$_TYPE['options'], null, $feature['name'].' for '.$contest->name, $invoice->id ) ) === false )
      {
        $invoice->setActionFlag('flag_fail', true);
        return array('status' => false,'confidence' => false);
      }
    }

    // Transfer the extension fee from the project account to HTW
    if( $contest->extended )
    {
      if( ledger::pushTransactions($transaction_ids, self::transferToHTW( $contest->extensionFee(), $contest->owner_id, $global_project_id, Ledger::$_TYPE['options'], null, 'Extension fee for '.$contest->name, $invoice->id ) ) === false )
      {
        $invoice->setActionFlag('flag_fail', true);
        return array('status' => false,'confidence' => false);
      }
    }

    // Credit the project account the discount. This part is only so that we record the discount and display it in the financial invoice
    $adjustment = abs( $contest->adjustment() );
    if( $adjustment > 0 )
    {
      if( ledger::pushTransactions($transaction_ids, ledger::addDiscount($adjustment, $contest->owner_id, $global_project_id, null, 'Adding Discount for promo code '.$contest->promoCode()->code, $invoice->id) ) === false )
      {
        $invoice->setActionFlag('flag_fail', true);
        return array('status' => false,'confidence' => false);
      }
      if( ledger::pushTransactions($transaction_ids, ledger::useDiscount($adjustment, $contest->owner_id, $global_project_id, null, 'Discount for promo code '.$contest->promoCode()->code, $invoice->id) ) === false )
      {
        $invoice->setActionFlag('flag_fail', true);
        return array('status' => false,'confidence' => false);
      }
    }

    // Transfer the tax from the project account to HTW
    if( $contest->tax() > 0 )
    {
      if( ledger::pushTransactions($transaction_ids, self::transferToHTW( $contest->tax(), $contest->owner_id, $global_project_id, Ledger::$_TYPE['taxes'], null, 'Tax for '.$contest->name, $invoice->id ) ) === false )
      {
        $invoice->setActionFlag('flag_fail', true);
        return array('status' => false,'confidence' => false);
      }
    }

    // Now Make a transfer from the user's HTW account into their project account
    if( ledger::pushTransactions($transaction_ids, ledger::fundProject($contest->amount(), $contest->owner_id, $global_project_id, null, 'Payment to start design contest '.$contest->name, $invoice->id, null, true, $payment_info) ) === false )
    {
      $invoice->setActionFlag('flag_fail', true);
      return array('status' => false,'confidence' => false);
    }

    // And put the prize amounts back in the project account
    $amount = $contest->combinedPrizeAmounts() - $contest->combinedPrizeAmounts() * project::$_TOURNEY_PERCENT;

    if( ledger::pushTransactions($transaction_ids, Ledger::transfer($amount, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], null, $global_project_id, Ledger::$_TYPE['prize'], Ledger::$_ATTR['default'], null, 'Transfering prizes to the HTW project account', $invoice->id) ) === false )
    {
      self::externalToDefault( $contest->owner_id, $global_project_id );
      $invoice->setActionFlag('flag_fail', true);
      return array('status' => false,'confidence' => false);
    }

    // Mark the invoice as completed
    $invoice->status = Ledger::$_STATUS['completed'];
    $invoice->save();

    $confidence = $systemproject->paymentConfidenceFromLedger( $global_project_id, $transaction_ids);

    return array('status' => true,'confidence' => $confidence);
  }

  /**
   * extendDC
   *
   * This function takes in a project object
   * and records all the transactions in the table
   * that are required for the project to be extended
   *
   * @param project $contest
   * @param mixed $payment_info
   */
  public function extendDC( $contest, $payment_info = null )
  {
    $return = true;
    $transaction_ids = array();

    $paymentMethod = $this->ci->load->model_temp('paymentmethod');
    $invoice = $this->ci->load->model_temp('invoice');
    $systemproject = $this->ci->load->model_temp('systemproject');
    $paymentMethod->clear();
    $systemproject->clear();
    $invoice->clear();

    $global_project_id = $contest->project_get_project_id();

    // There is going to be an invoice for this operation, so lets
    // create that invoice
    $invoice->setModified();
    $invoice->user_id = $contest->owner_id;
    $invoice->project_id = $global_project_id;
    $invoice->note = 'Fee for extending Design Contest "'.$contest->name.'"';
    $invoice->action = Invoice::$_ACTION['dc_e_payment'];
    $invoice->amt_total = $contest->extensionFee(true) + $contest->tax('extension_tax');
    $invoice->amt_tax = $contest->tax('extension_tax');
    $invoice->amt_htw = $contest->extensionFee(true);
    $invoice->setCreated();
    $invoice->status = Ledger::$_STATUS['pending'];
    $invoice->save();

    $this->flagDCUnverifiedFunds($contest, $invoice->amt_total);

    // Transfer the extension fee from the project account to HTW
    if( ledger::pushTransactions($transaction_ids, self::transferToHTW( $contest->extensionFee(true), $contest->owner_id, $global_project_id, Ledger::$_TYPE['options'], null, 'Extension fee for '.$contest->name, $invoice->id ) ) === false )
    {
      $invoice->setActionFlag('flag_fail', true);
      return array('status' => false,'confidence' => false);
    }

    // Transfer the extension tax from the project account to HTW
    if( $contest->tax('extension_tax') > 0 )
    {
      if( ledger::pushTransactions($transaction_ids, self::transferToHTW( $contest->tax('extension_tax'), $contest->owner_id, $global_project_id, Ledger::$_TYPE['taxes'], null, 'Extension tax for '.$contest->name, $invoice->id ) ) === false )
      {
        $invoice->setActionFlag('flag_fail', true);
        return array('status' => false,'confidence' => false);
      }
    }

    // Now fund the project account with the total for extension `
    $amount = $contest->extensionFee(true) + $contest->tax('extension_tax');
    if( ledger::pushTransactions($transaction_ids, ledger::fundProject($amount, $contest->owner_id, $global_project_id, null, 'Payment to extend design contest '.$contest->name, $invoice->id, null, true, $payment_info) ) === false )
    {
      $invoice->setActionFlag('flag_fail', true);
      return array('status' => false,'confidence' => false);
    }
    // Mark the invoice as completed
    $invoice->status = Ledger::$_STATUS['completed'];
    $invoice->save();

    $confidence = $systemproject->paymentConfidenceFromLedger( $global_project_id, $transaction_ids);
    return array('status' => true,'confidence' => $confidence);
  }

  /**
   * addDCFeatures
   *
   * This function takes in a project object and
   * the features array that needs to be paid for
   * and records all the transactions in the table
   *
   * @param project $contest
   * @param array $features
   * @param mixed $payment_info
   */
  public function addDCFeatures( $contest, $features, $payment_info = null )
  {
    $return = true;
    $transaction_ids = array();

    $paymentMethod = $this->ci->load->model_temp('paymentmethod');
    $invoice = $this->ci->load->model_temp('invoice');
    $systemproject = $this->ci->load->model_temp('systemproject');
    $systemproject->clear();
    $paymentMethod->clear();
    $invoice->clear();

    $global_project_id = $contest->project_get_project_id();

    // There is going to be an invoice for this operation, so lets
    // create that invoice
    $invoice->setModified();
    $invoice->user_id = $contest->owner_id;
    $invoice->project_id = $global_project_id;
    $invoice->note = 'Fee for adding features to Design Contest "'.$contest->name.'"';
    $invoice->action = Invoice::$_ACTION['dc_e_payment'];
    $invoice->setCreated();
    $invoice->status = Ledger::$_STATUS['pending'];
    $invoice->save();

    // Transfer each paid feature from the project account to HTW
    // And also calculate the total tax payable
    $tax = 0;
    $amount = 0;
    foreach( $features as $feature_id )
    {
      $feature = $contest->feature( $feature_id );
      if( ledger::pushTransactions($transaction_ids, self::transferToHTW( $feature['price'], $contest->owner_id, $global_project_id, Ledger::$_TYPE['options'], null, $feature['name'].' for '.$contest->name, $invoice->id ) ) === false )
      {
        $invoice->setActionFlag('flag_fail', true);
        return array('status' => false,'confidence' => false);
      }
      $tax += $feature['price'] * $contest->taxRate();
      $amount += $feature['price'];
    }
    $invoice->amt_total = $amount + $tax;
    $invoice->amt_tax = $tax;
    $invoice->amt_htw = $amount;

    $this->flagDCUnverifiedFunds($contest, $invoice->amt_total);

    // Transfer the features tax from the project account to HTW
    if( $tax > 0 )
    {
      if( ledger::pushTransactions($transaction_ids, self::transferToHTW( $tax, $contest->owner_id, $global_project_id, Ledger::$_TYPE['taxes'], null, 'Features tax for '.$contest->name, $invoice->id ) ) === false )
      {
        $invoice->setActionFlag('flag_fail', true);
        return array('status' => false,'confidence' => false);
      }
    }

    // Now fund the project account with the total for features
    if (ledger::pushTransactions($transaction_ids, ledger::fundProject(($amount+$tax), $contest->owner_id, $global_project_id, null, 'Payment to add features to design contest ' . $contest->name, $invoice->id, null, true, $payment_info, true)) === false)
    {
      $invoice->setActionFlag('flag_fail', true);
      return array('status' => false,'confidence' => false);
    }

    // Mark the invoice as completed
    $invoice->status = Ledger::$_STATUS['completed'];
    $invoice->save();

    $confidence = $systemproject->paymentConfidenceFromLedger( $global_project_id, $transaction_ids);
    return array('status' => true,'confidence' => $confidence);
  }

  /**
   * [addDCPrizes description]
   * @param [type] $contest      [description]
   * @param [type] $prizes       [description]
   * @param [type] $payment_info [description]
   */
  public function addDCPrizes( $contest, $prizes, $payment_info = null)
  {
    $return = true;
    $transaction_ids = array();

    $paymentMethod = $this->ci->load->model_temp('paymentmethod');
    $invoice = $this->ci->load->model_temp('invoice');
    $systemproject = $this->ci->load->model_temp('systemproject');
    $paymentMethod->clear();
    $systemproject->clear();
    $invoice->clear();

    $global_project_id = $contest->project_get_project_id();


    // There is going to be an invoice for this operation, so lets
    // create that invoice
    $invoice->setModified();
    $invoice->user_id = $contest->owner_id;
    $invoice->project_id = $global_project_id;
    $invoice->note = 'Adding prizes to Design Contest "'.$contest->name.'"';
    $invoice->action = Invoice::$_ACTION['dc_e_payment'];
    $invoice->setCreated();
    $invoice->status = Ledger::$_STATUS['pending'];
    $invoice->save();

    $total = 0;
    $tax = 0;
    $com = 0;

    // Transfer each prize amount from the project account to HTW
    foreach( $prizes as $prize )
    {
      if( is_numeric($prize) )
      {
        $com += abs($prize) * project::$_TOURNEY_PERCENT;
        $new_amount = abs($prize) * (1 - project::$_TOURNEY_PERCENT);
        $total += $new_amount;
        if( ledger::pushTransactions($transaction_ids, self::transferToHTW( $new_amount, $contest->owner_id, $global_project_id, Ledger::$_TYPE['prize'], null, 'Prize for '.$contest->name, $invoice->id ) ) === false )
        {
          $invoice->setActionFlag('flag_fail', true);
          return array('status' => false,'confidence' => false);
        }
        $tax += abs($prize) * project::$_TOURNEY_PERCENT * $contest->taxRate();
      }
    }

    $invoice->amt_total = ($total + $tax + $com);
    $invoice->amt_tax = $tax;
    $invoice->amt_htw = $com;
    $invoice->amt_freelancer = $invoice->amt_total - $invoice->amt_tax - $invoice->amt_htw;

    $this->flagDCUnverifiedFunds($contest, $invoice->amt_total);

    // Transfer the commision from the project to HTW
    if( $com > 0 )
    {
      if( ledger::pushTransactions($transaction_ids, self::transferToHTW( $com, $contest->owner_id, $global_project_id, Ledger::$_TYPE['commission'], null, 'Commission for '.$contest->name, $invoice->id ) ) === false )
      {
        $invoice->setActionFlag('flag_fail', true);
        return array('status' => false,'confidence' => false);
      }
    }

    // Transfer the features tax from the project account to HTW
    if( $tax > 0 )
    {
      if( ledger::pushTransactions($transaction_ids, self::transferToHTW( $tax, $contest->owner_id, $global_project_id, Ledger::$_TYPE['taxes'], null, 'Taxes for adding prizes to '.$contest->name, $invoice->id ) ) === false )
      {
        $invoice->setActionFlag('flag_fail', true);
        return array('status' => false,'confidence' => false);
      }
    }

    // Now fund the project account with the total amount for the prizes + the tax
    if( ledger::pushTransactions($transaction_ids, ledger::fundProject( ($total+$tax+$com) , $contest->owner_id, $global_project_id, null, 'Payment to add prizes to design contest ' . $contest->name, $invoice->id, null, true, $payment_info) ) === false )
    {
      $invoice->setActionFlag('flag_fail', true);
      return array('status' => false,'confidence' => false);
    }
    if( ledger::pushTransactions($transaction_ids, Ledger::transfer($total, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], null, $global_project_id, Ledger::$_TYPE['prize'], Ledger::$_ATTR['default'], null, 'Transfering prizes to the HTW project account', $invoice->id) ) === false )
    {
      self::externalToDefault( $contest->owner_id, $global_project_id );
      $invoice->setActionFlag('flag_fail', true);
      return array('status' => false,'confidence' => false);
    }

    // Mark the invoice as completed
    $invoice->status = Ledger::$_STATUS['completed'];
    $invoice->save();

    $confidence = $systemproject->paymentConfidenceFromLedger( $global_project_id, $transaction_ids);
    return array('status' => true,'confidence' => $confidence);
  }

  /**
   * payDCWinner
   *
   * This function takes in a projectWinner object
   * and records all the transactions necessary for
   * the money to be transferred to the designer
   *
   * @param projectwinner $projectWinner
   * @param boolean $hold_funds: If set to true, the funds will be not be available for withdrawal yet ( pending feedabck )
   */
  public function payDCWinner( $projectWinner, $hold_funds = true )
  {

    $invoice = $this->ci->load->model_temp('invoice');
    $invoice->clear();

    $prize = $projectWinner->project()->prize( $projectWinner->prize_rank )->amount;

    // If this is a refunded contest, calculate the prize for it
    if( $projectWinner->project()->refunded )
    {
      $prize = ( ($prize * project::$_REFUND_PRIZE_PCT) < project::$_MIN_REFUND_AMT ) ? project::$_MIN_REFUND_AMT : $prize * project::$_REFUND_PRIZE_PCT;
    }
    else
    {
      // Deduct the commision from the prize
      $prize = $prize - $prize * project::$_TOURNEY_PERCENT;
    }
    $designer_id = $projectWinner->entry()->designer_id;
    $owner_id = $projectWinner->project()->owner_id;
    $contest = $projectWinner->project();
    $global_project_id = $projectWinner->project()->project_get_project_id();

    // If we're holding funds, it's because the designer will still have to provide feedback.
    // In this case, we'll transfer from the contest holder's project account to the freelancer's
    // project account.
    if( $hold_funds )
    {
      // Generate the invoice
      $invoice->setModified();
      if( !empty( $projectWinner->confirmed ) )
        $invoice->created = $projectWinner->confirmed;
      $invoice->setCreated();
      $invoice->origin_user_id = $owner_id;
      $invoice->secondary_user_id = $designer_id;
      $invoice->project_id = $global_project_id;
      $invoice->amt_total = $prize;
      $invoice->amt_freelancer = $prize;
      $invoice->action =  Invoice::$_ACTION['dc_final_pending'];
      $invoice->status = Ledger::$_STATUS['pending'];
      $invoice->save();
      if( ledger::pushTransactions($transaction_ids, Ledger::transfer($prize, null, $global_project_id, ledger::$_TYPE['prize'], null, $designer_id, $global_project_id, Ledger::$_TYPE['prize'], null, null, 'Prize transfer for design contest '.$contest->name, $invoice->id) ) === false )
      {
        $invoice->setActionFlag('flag_fail', true);
        return array('status' => false,'confidence' => false);
      }

      if( ledger::pushTransactions($transaction_ids, Ledger::transfer( $prize, $designer_id, $global_project_id, Ledger::$_TYPE['prize'], null, $designer_id, $global_project_id, Ledger::$_TYPE['default'], null, null, 'Convert prize to cash for '.$contest->name, $invoice->id ) ) === false )
      {
        $invoice->setActionFlag('flag_fail', true);
        return array('status' => false,'confidence' => false);
      }
      $invoice->status = Ledger::$_STATUS['completed'];
      $invoice->save();
      return array('status' => true);
    }
    else
    {
      $invoice->readFirstRow( array('secondary_user_id'=>$designer_id, 'project_id'=>$global_project_id, 'amt_total'=>$prize, '(action & ' . Invoice::$_ACTION['dc_final_pending'] . ') =' => Invoice::$_ACTION['dc_final_pending']), true );
      if( ledger::pushTransactions($transaction_ids, Ledger::withdrawProject($prize, $designer_id, $global_project_id, null, 'Releasing prize for "' . $contest->name . '"', $invoice->id) ) === false )
      {
        $invoice->setActionFlag('flag_fail', true);
        return array('status' => false,'confidence' => false);
      }
      // Update the invoice
      if( $invoice->exists() )
      {
        if( $contest->refunded )
          $invoice->note = 'Releasing prize for refunded design contest ' . $contest->name;
        else
          $invoice->note = 'Releasing prize for design contest ' . $contest->name;
        $invoice->action = Invoice::$_ACTION['dc_final_released'];
        $invoice->setModified();
        $invoice->save();

        // Log that the user is paid
        $ci = &get_instance();
        $ci->load->model_only('systemlog');
        $user = $projectWinner->entry()->designer();
        $info = json_encode( array('project_winner_id'=>$projectWinner->id, 'entry_id'=>$projectWinner->entry()->id, 'project_id'=>$projectWinner->project()->id, 'project_private'=>$projectWinner->project()->has('see'), 'project_type'=>$projectWinner->project()->projectType()->name, 'entry_id'=>$projectWinner->entry_id) );
        systemlog::log( $user->logGetGlobalClass(), 0, 'HTW_User', $user->id, htw_user::$_LOG_TYPES['user_got_paid'], $info, false, true );

        return array('status' => true);
      }
      ledger::reverseTransactionIds( $transaction_ids );
      return array('status' => false);
    }
  }

  /**
  * refundDC
  *
  * This function takes in a contest and
  * refunds 85% of the prize amount to the contest holder.
  * it also looks at the difference between the original
  * tax paid and how much tax needs to be returned to the
  * contest holder and adds that to the amount returned.
  */
  public function refundDC( $contest )
  {
    $transaction_ids = array();
    $global_project_id = $contest->project_get_project_id();
    $old_invoice = $this->ci->load->model_temp('invoice');
    $invoice = $this->ci->load->model_temp('invoice', true);
    $this->ci->load->model_only('ledger');

    // Let's create an invoice
    $invoice->setModified();
    $invoice->setCreated();
    $invoice->secondary_user_id = $contest->owner_id;
    $invoice->project_id = $global_project_id;
    $invoice->amt_freelancer = 0;
    $invoice->note = 'Refund for contest "' . $contest->name. '"';
    $invoice->action =  Invoice::$_ACTION['subsystem_system'] | Invoice::$_ACTION['rel_system'] | Invoice::$_ACTION['sys_refund_dc'] | Invoice::$_ACTION['sys_refund'];
    $invoice->status = Ledger::$_STATUS['pending'];
    $invoice->save();

    // Get the original invoice for comparison
    $old_invoice->readFirstRow( array('user_id'=>$contest->owner_id, 'project_id'=>$global_project_id), true );
    if( !$old_invoice->exists() )
    {
      $invoice->setActionFlag('flag_fail', true);
      return array('status' => false);
    }

    // Let's figure out if we need to return any tax and make the proper
    // transactions if we do
    $prize_amt = 0;
    foreach( $contest->prizes() as $prize )
    {
      $amt_to_fr = ( ($prize->amount * project::$_REFUND_PRIZE_PCT) < project::$_MIN_REFUND_AMT ) ? project::$_MIN_REFUND_AMT : $prize->amount * project::$_REFUND_PRIZE_PCT;
      // If the prize amount is less than $20 dollars, lets keep that as the prize amount
      if( $amt_to_fr > $prize->amount )
        $amt_to_fr = $prize->amount;
      $prize_amt += $amt_to_fr;
    }
    $commission = $contest->tourneyCharge();
    $amt_kept = $contest->combinedPrizeAmounts() * ( 1 -  project::$_REFUND_PCT_EMP );

    // aha, We have collected too much tax ...
    if( $amt_kept - $prize_amt < $commission )
    {
      // Ok let's see how much tax we have to return now
      $tax_pct = $old_invoice->amt_tax / $old_invoice->amt_htw;
      $orig_tax = $commission * $tax_pct;
      $correct_tax = ( $amt_kept - $prize_amt ) * $tax_pct;
      $tax_balance = $orig_tax - $correct_tax;

      // Set the invoice amount
      $invoice->amt_freelancer = $tax_balance;

      if( ledger::pushTransactions( $transaction_ids, Ledger::transfer($tax_balance, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], null, null, Ledger::$_TYPE['taxes'], null, null, 'Refunding Tax for contest '.$contest->name, $invoice->id) ) === false )
      {
        $invoice->setActionFlag('flag_fail', true);
        return array('status' => false);
      }
      if( ledger::pushTransactions( $transaction_ids, Ledger::transfer($tax_balance, null, null, Ledger::$_TYPE['taxes'], Ledger::$_ATTR['default'], null, $global_project_id, Ledger::$_TYPE['taxes'], null, null, 'Refunding Tax for contest '.$contest->name, $invoice->id) ) === false )
      {
        $invoice->setActionFlag('flag_fail', true);
        return array('status' => false);
      }
      if( ledger::pushTransactions( $transaction_ids, Ledger::transfer($tax_balance, null, $global_project_id, Ledger::$_TYPE['taxes'], Ledger::$_ATTR['default'], $contest->owner_id, $global_project_id, Ledger::$_TYPE['taxes'], null, null, 'Refunding Tax for contest '.$contest->name, $invoice->id) ) === false )
      {
        $invoice->setActionFlag('flag_fail', true);
        return array('status' => false);
      }
      if( ledger::pushTransactions( $transaction_ids, Ledger::transfer($tax_balance, $contest->owner_id, $global_project_id, Ledger::$_TYPE['taxes'], Ledger::$_ATTR['default'], $contest->owner_id, $global_project_id, Ledger::$_TYPE['default'], null, null, 'Refunding Tax for contest '.$contest->name, $invoice->id) ) === false )
      {
        $invoice->setActionFlag('flag_fail', true);
        return array('status' => false);
      }
    }

    // Set the invoice amount
    $invoice->amt_freelancer += $contest->combinedPrizeAmounts() * project::$_REFUND_PCT_EMP;
    $invoice->amt_total = $invoice->amt_freelancer;
    $invoice->save();

    // Now transfer the refund for the prize
    $refund_amt = $contest->combinedPrizeAmounts() * project::$_REFUND_PCT_EMP;
    if( ledger::pushTransactions( $transaction_ids, Ledger::transfer($refund_amt, null, $global_project_id, Ledger::$_TYPE['prize'], Ledger::$_ATTR['default'], $contest->owner_id, $global_project_id, Ledger::$_TYPE['prize'], null, null, 'Refunding The prize for contest '.$contest->name, $invoice->id) ) === false )
    {
      $invoice->setActionFlag('flag_fail', true);
      return array('status' => false);
    }
    if( ledger::pushTransactions( $transaction_ids, Ledger::transfer($refund_amt, $contest->owner_id, $global_project_id, Ledger::$_TYPE['prize'], Ledger::$_ATTR['default'], $contest->owner_id, $global_project_id, Ledger::$_TYPE['default'], null, null, 'Refunding The prize for contest '.$contest->name, $invoice->id) ) === false )
    {
      $invoice->setActionFlag('flag_fail', true);
      return array('status' => false);
    }
    if( ledger::pushTransactions( $transaction_ids, ledger::withdrawProject(true, $contest->owner_id, $global_project_id, null, 'Refunding The prize for contest '.$contest->name, $invoice->id) ) === false )
    {
      $invoice->setActionFlag('flag_fail', true);
      return array('status' => false);
    }

    // Mark the invoice as completed
    $invoice->status = Ledger::$_STATUS['completed'];
    $invoice->save();
    return array('status' => true);

  }

  /**
   * postNewJob
   *
   * This function takes in a job object and start
   * recording the transactions in the table that are
   * required for a job to get posted.
   *
   * @param job $job : a fully populated and existing job
   * @param mixed $payment_info: if this parameter is a number, then it's the payment_method_id, otherwise if it's an array, it's the parameters for a new payment method.
   */
  public function postNewJob( $job, $payment_info = null )
  {
    $return = true;
    $transaction_ids = array();
    $paymentMethod = $this->ci->load->model_temp('paymentmethod');
    $invoice = $this->ci->load->model_temp('invoice');
    $budgetType = $this->ci->load->model_temp('budget_types');
    $systemproject = $this->ci->load->model_temp('systemproject');
    $contract_terms = $this->ci->load->model_temp('contract_terms');

    $paymentMethod->clear();
    $systemproject->clear();
    $invoice->clear();

    $global_project_id = $job->project_get_project_id();
    $budgetType->read( $job->budget_type_id );

    // Record things in ledger, if this isnt a free posting
    if( $budgetType->amount( $job->owner() ) > 0 )
    {
      // update user profile if there is no address
      if ((!$job->owner()->address()->exists()) && (!$job->owner()->saveAddressFromPayment()))
      {
        return array('status' => false,'confidence' => false);
      }

      $tax = $job->tax();

      // if there is going to be an invoice for this operation
      if( $budgetType->fee > 0 )
      {
        // calculate the the tax portion of the deposit
        // - the tax portion undoes what $job->tax does
        $deposit = $job->deposit();

        $deposit_tax = $deposit * $contract_terms->feeRate() * $job->taxRate();

        $invoice->setModified();
        $invoice->user_id = $job->owner_id;
        $invoice->project_id = $global_project_id;
        $invoice->note = 'Fee for posting Freelance Job "'.$job->title.'"';
        $invoice->action = Invoice::$_ACTION['fr_posting_payment'];
        $invoice->amt_htw = $job->adminFee();
        $invoice->amt_tax = $tax - $deposit_tax;
        $invoice->amt_total = $invoice->amt_htw + $invoice->amt_tax;
        if( !empty( $job->publish_date ) )
          $invoice->created = $job->publish_date;
        $invoice->setCreated();
        $invoice->status = Ledger::$_STATUS['pending'];
        $invoice->save();

        // Transfer the fee to HTW
        if( ledger::pushTransactions($transaction_ids, self::transferToHTW( $budgetType->fee, $job->owner_id, $global_project_id, Ledger::$_TYPE['fees'], null, 'Listing fee for Freelance Job'.$job->title, $invoice->id ) ) === false )
        {
          $invoice->setActionFlag('flag_fail', true);
          return array('status' => false,'confidence' => false);
        }

        // Transfer the tax from the project account to HTW
        if ($invoice->amt_tax > 0)
        {
          if (ledger::pushTransactions($transaction_ids, self::transferToHTW($invoice->amt_tax, $job->owner_id, $global_project_id, Ledger::$_TYPE['taxes'], null, 'Tax for '.$job->title, $invoice->id)) === false)
          {
            $invoice->setActionFlag('flag_fail', true);
            return array('status' => false,'confidence' => false);
          }

        }

        // Transfer each paid feature from the project account to HTW
        foreach( $job->features('paid') as $feature )
        {
          if( ledger::pushTransactions( $transaction_ids, self::transferToHTW( $feature['price'], $job->owner_id, $global_project_id, Ledger::$_TYPE['options'], null, $feature['name'].' for '.$job->title, $invoice->id ) ) === false )
          {
            $invoice->setActionFlag('flag_fail', true);
            return array('status' => false,'confidence' => false);
          }

        }

        // Now fund the project account with the total amount payable
        // If the job's budget type requires a deposit,
        // make sure to take that into consideration for charging
        // their payment method
        $amount = $budgetType->amount();
        if( ledger::pushTransactions( $transaction_ids, ledger::fundProject($amount + $tax, $job->owner_id, $global_project_id, null, 'Payment to post freelance job '.$job->title, $invoice->id, null, true, $payment_info) ) === false )
        {
          $invoice->setActionFlag('flag_fail', true);
          return array('status' => false,'confidence' => false);
        }

        if ($deposit > 0)
        {
          if (ledger::pushTransactions($transaction_ids, ledger::withdrawProject($deposit + $deposit_tax, $job->owner_id, $global_project_id, null, 'Deposit for payment method verification', $invoice->id)) === false)
          {
            self::externalToDefault($job->owner_id, $global_project_id);
            $invoice->setActionFlag('flag_fail', true);
            return array('status' => false,'confidence' => false);
          }

        }

        $invoice->status = Ledger::$_STATUS['completed'];
        $invoice->save();
      }
      elseif ($budgetType->deposit > 0)
      {
        if( Ledger::pushTransactions($transaction_ids, Ledger::fundUser($budgetType->deposit + $tax, $job->owner_id, $payment_info, null, 'Deposit for payment method verification')) === false )
          return array('status' => false,'confidence' => false);
      }

      $confidence = $systemproject->paymentConfidenceFromLedger( $global_project_id, $transaction_ids);
      return array('status' => true,'confidence' => $confidence);
    }
    return array('status' => true,'confidence' => true);
  }

  /**
   * requestWithdrawal
   *
   * This function takes in a withdrawal object
   * and records the transactions in the ledger table
   *
   * Patch the withdrawal object with the invoice id.
   */
  public function requestWithdrawal( $withdrawal, $invoice_note = null )
  {
    $invoice = $this->ci->load->model_temp('invoice');
    $invoice->clear();
    $method = $withdrawal->method();
    $fee = $withdrawal->fee;
    $total = $withdrawal->amount;
    $transaction_ids = array();

    // There is going to be an invoice for this operation, so lets
    // create that invoice

    $invoice->setModified();
    $invoice->user_id = $withdrawal->user_id;
    if( !empty( $invoice_note ) )
      $invoice->note = $invoice_note;
    else
      $invoice->note = 'Withdrawing money to "'.$withdrawal->method()->credentials().'"';
    $invoice->action = Invoice::$_ACTION['subsystem_withdrawal'] | invoice::$_ACTION['rel_system'];
    $invoice->amt_total = $total + $fee;
    $invoice->amt_htw = $fee;
    $invoice->amt_freelancer = $total;
    $invoice->setCreated();
    $invoice->status = Ledger::$_STATUS['pending'];
    $invoice->payment_id = $withdrawal->id;
    $invoice->save();

    // Transfer the withdrawal fee from user's HTW acccount to HTW
    if( $fee > 0 )
    {
      if( ledger::pushTransactions($transaction_ids, self::transferToHTW( $fee, $withdrawal->user_id, null, Ledger::$_TYPE['fees'], null, 'Withdrawal fee for '.$method->name(), $invoice->id ) ) === false )
      {
        $invoice->setActionFlag('flag_fail', true);
        return array('status' => false,'confidence' => false);
      }
    }

    // Record the withdrawal for the user
    if( $total > 0 )
    {
      if( ledger::pushTransactions($transaction_ids, ledger::withdrawUser( $total, $method, null, 'Withdrawal to '.$method->credentials(), $invoice->id ) ) === false )
      {
        $invoice->setActionFlag('flag_fail', true);
        return array('status' => false,'confidence' => false);
      }
    }
    $invoice->status = Ledger::$_STATUS['external'];
    $invoice->save();
    $withdrawal->invoice_id = $invoice->id;
    $withdrawal->save();
    return array('status' => true);
  }

  /**
   * Produce the proper set of transactions to transfer money to HTW for
   * fees, taxes etc.
   *
   * If $type is null, do a straight transfer (from the project account
   * to the htw default account).
   *
   * The first call in this variant is transfer() which does NOT handle
   * credits and discounts.  Code that calls this function MUST already
   * explicitly and separately handle credits and discounts.  This is
   * most useful in situations where credits and discounts are not
   * stored in the project account, but are taken out as soon as they
   * are put in (e.g. in Design Contest).
   */
  private static function transferToHTW($amount, $user_id, $project_id = null, $type = null, $currency = null, $note = null, $invoice_id = null, $parent_id = null)
  {
    // don't attempt transfer for amount == 0
    if (Ledger::eq($amount, 0))
    {
      return array();
    }

    if (is_null($type))
    {
      return Ledger::transfer($amount, $user_id, $project_id, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], null, null, null, null, $currency, $note, $invoice_id, $parent_id);
    }

    $transaction_ids = array();

    if (Ledger::pushTransactions($transaction_ids, Ledger::transfer($amount, $user_id, $project_id, ledger::$_TYPE['default'], Ledger::$_ATTR['default'], null, $project_id, $type, Ledger::$_ATTR['default'], $currency, $note, $invoice_id, $parent_id)) === false)
    {
      return false;
    }

    if (!empty($project_id))
    {
      if (Ledger::pushTransactions($transaction_ids, Ledger::transfer($amount, null, $project_id, $type, Ledger::$_ATTR['default'], null, null, $type, Ledger::$_ATTR['default'], $currency, $note, $invoice_id, $parent_id)) === false)
      {
        return false;
      }

    }

    if (Ledger::pushTransactions($transaction_ids, Ledger::transfer($amount, null, null, $type, Ledger::$_ATTR['default'], null, null, ledger::$_TYPE['default'], Ledger::$_ATTR['default'], $currency, $note, $invoice_id, $parent_id)) === false)
    {
      return false;
    }

    return $transaction_ids;
  }

  /**
   * Produce the proper set of transactions to transfer money to HTW for
   * fees, taxes etc.
   *
   * If $type is null, do a straight transfer (from the project account
   * to the htw default account).
   *
   * The first call in this variant is transferProject which handles
   * credits and discounts.  This is most useful in situations where
   * credits and discounts are stored in the project account to be used
   * only when the project is paid out (e.g. in Freelance).
   */
  private static function payToHTW($amount, $user_id, $project_id = null, $type = null, $currency = null, $note = null, $invoice_id = null, $parent_id = null)
  {
    // don't attempt transfer for amount == 0
    if (Ledger::eq($amount, 0))
    {
      return array();
    }

    if (is_null($type))
    {
      return Ledger::transferProject(null, $amount, $user_id, $project_id, Ledger::$_TYPE['default'], null, $note, $invoice_id, $parent_id, true, false);
    }

    $transaction_ids = array();

    if (Ledger::pushTransactions($transaction_ids, Ledger::transferProject(null, $amount, $user_id, $project_id, $type, null, $note, $invoice_id, $parent_id, true, false)) === false)
    {
      return false;
    }

    if (!empty($project_id))
    {
      if (Ledger::pushTransactions($transaction_ids, Ledger::transfer($amount, null, $project_id, $type, Ledger::$_ATTR['default'], null, null, $type, Ledger::$_ATTR['default'], $currency, $note, $invoice_id, $parent_id)) === false)
      {
        return false;
      }

    }

    if (Ledger::pushTransactions($transaction_ids, Ledger::transfer($amount, null, null, $type, Ledger::$_ATTR['default'], null, null, ledger::$_TYPE['default'], Ledger::$_ATTR['default'], $currency, $note . ' (withdrawal)', $invoice_id, $parent_id)) === false)
    {
      return false;
    }

    return $transaction_ids;
  }

  /**
   * Produce the proper set of pending transactions to transfer money to
   * a user for an arbitrary type (e.g. fees, taxes etc.).
   *
   * If $type is null, do a straight transfer (from the project account
   * to the htw default account).
   *
   * Note that the first argument is for the target user id.  This is
   * different from transferToHTW and payToHTW.
   *
   * $noescrow is passed into pendingTransfer.
   */
  private static function payToPending($target_user_id, $amount, $user_id, $project_id = null, $type = null, $currency = null, $note = null, $invoice_id = null, $parent_id = null, $noescrow = false)
  {
    $transaction_ids = array();
    if (Ledger::pushTransactions($transaction_ids, Ledger::pendingTransfer($amount, $user_id, $project_id, Ledger::$_TYPE['default'], $target_user_id, $project_id, $type, null, $note, $invoice_id, $parent_id, true, true, true, $noescrow)) === false)
    {
      return false;
    }

    if (Ledger::pushTransactions($transaction_ids, Ledger::pendingTransfer($amount, $target_user_id, $project_id, $type, $target_user_id, null, Ledger::$_TYPE['default'], null, $note . ' (withdrawal)', $invoice_id, $parent_id, true, true, true)) === false)
    {
      return false;
    }

    return $transaction_ids;
  }

  /**
   * Returns a break down for a provided invoice
   * Can set a type to get breakdowns for a single type
   *
   * @param  [type]  $invoice [description]
   * @param  boolean $type    [description]
   * @return [type]
   */
  public function invoiceBreakdown($invoice, $type = false)
  {
    $transactions = ledger::x_listTransactions($invoice->user_id, $invoice->project_id, null, $invoice->project_id, $type, $type, Ledger::$_STATUS['completed'], null, false, false, $invoice->id, false, null);

    // Get the discounts
    if($type == false)
    {
      $discounts = ledger::x_listTransactions($invoice->user_id, $invoice->project_id, $invoice->user_id, $invoice->project_id, 0, 0, Ledger::$_STATUS['completed'], null, 4, 1, $invoice->id, false, null);
    }
    else
    {
      $discounts = array();
    }

    return array('transactions'=> $transactions, 'discounts'=>$discounts);
  }

  /**
   * break down a raw amount into escrow, fee, and taxes
   *
   * Passing all amounts through this function ensures consistent
   * rounding.
   *
   * The raw amount is the total amount including fees, but before
   * taxes.
   *
   * Return an object with members: htw amount, escrow amount, tax,
   * total amount, raw amount.
   *
   * @param object (assignment model)
   * @param float
   * @return object
   */
  public static function rawFRAmountParts($assignment, $raw_amount)
  {
    // split raw amount into:
    // - amount for htw
    // - amount that goes into escrow
    // - tax
    $raw_amount = Ledger::roundExternal($raw_amount);
    $htw_percentage = $assignment->feeRateNow();
    $tax_rate = $assignment->taxRateNow();

    $htw_amount = Ledger::roundExternal($htw_percentage * $raw_amount);
    $freelancer_amount = Ledger::roundExternal($raw_amount - $htw_amount);
    $tax = Ledger::roundExternal($htw_amount * $tax_rate);
    $total_amount = Ledger::roundExternal($htw_amount + $freelancer_amount + $tax);

    // build return object
    return
      (object)array(
        'htw' => $htw_amount,
        'freelancer' => $freelancer_amount,
        'tax' => $tax,
        'total' => $total_amount,
        'raw' => $raw_amount,
      );
  }

  /**
   * break down a total amount into escrow, fee, and taxes
   *
   * Passing all amounts through this function ensures consistent
   * rounding.  Using the rawFRAmountParts function is preferable
   * because the raw number is the one passed into the system from the
   * user.
   *
   * The total amount is the amount after taxes and fees.
   *
   * Return an object with members: htw amount, escrow amount, tax,
   * total amount, raw amount.
   *
   * This method also does a sanity check to make sure that the total
   * amount of the returned object is the same as $total_amount.
   *
   * The difference will be less than or equal to 0.01.  If the
   * difference is positive, apply it to the htw amount.  If the
   * difference is negative, apply it to the following amounts in order:
   * htw, tax, freelancer.
   *
   * @param object (assignment model)
   * @param float
   * @return object
   */
  public static function totalFRAmountParts($assignment, $total_amount)
  {
    $htw_percentage = $assignment->feeRateNow();
    $tax_rate = $assignment->taxRateNow();

    $raw_amount = $total_amount / (1 + ($tax_rate * $htw_percentage));
    $parts = self::rawFRAmountParts($assignment, $raw_amount);

    // make sure that $total_amount matches $parts->total
    $total_amount = Ledger::roundExternal($total_amount);
    if (!Ledger::eq($total_amount, $parts->total))
    {
      $diff = Ledger::roundExternal($total_amount - $parts->total);
      if (Ledger::ge($diff, 0))
      {
        $parts->htw = Ledger::roundExternal($parts->htw + $diff);
      }
      else
      {
        if ($parts->htw > 0)
        {
          $parts->htw = Ledger::roundExternal($parts->htw - $diff);
        }
        elseif ($parts->tax > 0)
        {
          $parts->tax = Ledger::roundExternal($parts->tax - $diff);
        }
        elseif ($parts->freelancer > 0)
        {
          $parts->freelancer = Ledger::roundExternal($parts->freelancer - $diff);
        }

      }

    }

    return $parts;
  }

  /**
   * get the diff of two amount parts objects
   *
   * Returns an object compatible with amountParts.
   *
   * @param object
   * @param object
   * @return object
   */
  public static function diffAmountParts($a, $b)
  {
    // build return object
    return
      (object)array(
        'htw' => Ledger::roundExternal($a->htw - $b->htw),
        'freelancer' => Ledger::roundExternal($a->freelancer - $b->freelancer),
        'tax' => Ledger::roundExternal($a->tax - $b->tax),
        'total' => Ledger::roundExternal($a->total - $b->total),
        'raw' => Ledger::roundExternal($a->raw - $b->raw),
      );
  }

  /**
   * get the sum of two amount parts objects
   *
   * Returns an object compatible with amountParts.
   *
   * @param object
   * @param object
   * @return object
   */
  public static function sumAmountParts($a, $b)
  {
    // build return object
    return
      (object)array(
        'htw' => Ledger::roundExternal($a->htw + $b->htw),
        'freelancer' => Ledger::roundExternal($a->freelancer + $b->freelancer),
        'tax' => Ledger::roundExternal($a->tax + $b->tax),
        'total' => Ledger::roundExternal($a->total + $b->total),
        'raw' => Ledger::roundExternal($a->raw + $b->raw),
      );
  }

  /**
   * create the zero amount parts object
   *
   * Returns an object compatible with amountParts.
   *
   * @return object
   */
  public static function zeroAmountParts()
  {
    return
      (object)array(
        'htw' => 0,
        'freelancer' => 0,
        'tax' => 0,
        'total' => 0,
        'raw' => 0,
      );
  }

  /**
   * transfer funds to freelancer and pay fees and taxes at the same
   * time
   *
   * Assume that there is enough in the escrow account to cover the
   * transfer.
   *
   * $amount is the raw amount (before taxes and fees are calculated).
   * If $amount is an object, then assume that it is the output of
   * *FRAmountParts.
   *
   * @param object
   * @param float|object
   * @param string
   * @param integer
   * @param integer
   * @return array|false
   */
  public function transferFREscrowFunds($assignment, $amount, $note = null, $invoice_id = null, $parent_id = null)
  {
    $transaction_ids = array();

    // get ids
    $employer_id = $assignment->job()->owner_id;
    $freelancer_id = $assignment->provider_id;
    $project_id = $assignment->project_get_project_id();

    // get amounts breakdown
    $amounts = (is_numeric($amount)) ? $this->rawFRAmountParts($assignment, $amount) : $amount;

    // htw amount and taxes are paid first
    if (Ledger::pushTransactions($transaction_ids, self::payToHTW($amounts->htw, $employer_id, $project_id, Ledger::$_TYPE['fees'], null, $note . ' (htw fee for assignment ' . $project_id . ')', $invoice_id, $parent_id)) === false)
    {
      return false;
    }

    if (Ledger::gt($amounts->tax, 0))
    {
      if (Ledger::pushTransactions($transaction_ids, self::payToHTW($amounts->tax, $employer_id, $project_id, Ledger::$_TYPE['taxes'], null, $note . ' (tax for assignment ' . $project_id . ')', $invoice_id, $parent_id)) === false)
      {
        return false;
      }

    }

    // escrow amount paid last so that credits and discounts are
    // used first
    if (Ledger::pushTransactions($transaction_ids, Ledger::transferProject($freelancer_id, $amounts->freelancer, $employer_id, $project_id, null, null, $note, $invoice_id, $parent_id, true, false)) === false)
    {
      return false;
    }

    return $transaction_ids;
  }

  /**
   * add funds into escrow
   *
   * If $transfer_to_freelancer is true, transfer $amount to the
   * freelancer, else leave the funds in the project account under
   * the employer's ownership.
   *
   * $amount is the raw amount (before taxes and fees are calculated).
   * If $amount is an object, then assume that it is the output of
   * *FRAmountParts.
   *
   * If the raw amount is less than $_MIN_IMMEDIATE_AMOUNT, attempt to
   * fund immediately from payment method (if we need to), and return
   * false if the payment method charge fails.
   *
   * Pass the $noescrow parameter directly into pendingTransfer (through
   * payToPending).
   *
   * Sets $escrow_ok to true if enough funds are available (else
   * $escrow_ok is pre-set to false).
   *
   * @parm bool (by reference)
   * @param object
   * @param float
   * @param string
   * @param bool
   * @param bool
   * @return array|false
   */
  public function addFREscrowFunds(&$escrow_ok, $assignment, $amount, $note = null, $invoice_id = null, $parent_id = null, $transfer_to_freelancer = false, $noescrow = false)
  {
    $escrow_ok = false;
    $transaction_ids = array();

    // get ids
    $employer_id = $assignment->job()->owner_id;
    $freelancer_id = $assignment->provider_id;
    $project_id = $assignment->project_get_project_id();

    // get amounts breakdown
    $amounts = (is_numeric($amount)) ? $this->rawFRAmountParts($assignment, $amount) : $amount;
    $default_balance = Ledger::balance($employer_id, null);

    // fund escrow
    if (Ledger::ge($default_balance, $amounts->total))
    {
      // pull amounts into the project account and immediately
      // transfer to sub-accounts if $transfer_to_freelancer
      if (Ledger::pushTransactions($transaction_ids, Ledger::fundProject($amounts->total, $employer_id, $project_id, null, $note . ' (including estimated fees and taxes)', $invoice_id, $parent_id, true, false)) === false)
      {
        return false;
      }

      if ($transfer_to_freelancer)
      {
        if (Ledger::pushTransactions($transaction_ids, $this->transferFREscrowFunds($assignment, $amounts, $note, $invoice_id, $parent_id)) === false)
        {
          return false;
        }

      }

      $escrow_ok = true;
      return $transaction_ids;
    }
    elseif (Ledger::ge($amounts->raw, self::$_MIN_IMMEDIATE_AMOUNT))
    {
      // direct funding failed, so attempt to charge payment method if
      // $amounts->raw > min_immediate
      if (Ledger::pushTransactions($transaction_ids, Ledger::fundProject($amounts->total, $employer_id, $project_id, null, $note . ' (including estimated fees and taxes)', $invoice_id, $parent_id, true, true)) === false)
      {
        // if charge fails, return false without doing any transfers
        return false;
      }

      if ($transfer_to_freelancer)
      {
        if (Ledger::pushTransactions($transaction_ids, $this->transferFREscrowFunds($assignment, $amounts, $note, $invoice_id, $parent_id)) === false)
        {
          return false;
        }

      }

      // successful funding
      $escrow_ok = true;
      return $transaction_ids;
    }
    else
    {
      // queue transfers (order doesn't matter)

      // freelancer amount
      if ($transfer_to_freelancer)
      {
        // fees and taxes
        if (Ledger::pushTransactions($transaction_ids, self::payToPending(null, $amounts->htw, $employer_id, $project_id, Ledger::$_TYPE['fees'], null, $note . ' (htw fee)', $invoice_id, $parent_id, $noescrow)) === false)
        {
          return false;
        }

        if ($amounts->tax > 0)
        {
          if (Ledger::pushTransactions($transaction_ids, self::payToPending(null, $amounts->tax, $employer_id, $project_id, Ledger::$_TYPE['taxes'], null, $note . ' (tax)', $invoice_id, $parent_id, $noescrow)) === false)
          {
            return false;
          }

        }

        if (Ledger::pushTransactions($transaction_ids, self::payToPending($freelancer_id, $amounts->freelancer, $employer_id, $project_id, Ledger::$_TYPE['default'], null, $note . ' (funding)', $invoice_id, $parent_id, $noescrow)) === false)
        {
          return false;
        }

      }
      else
      {
        if (Ledger::pushTransactions($transaction_ids, Ledger::pendingTransfer($amounts->total, $employer_id, null, Ledger::$_TYPE['default'], $employer_id, $project_id, Ledger::$_TYPE['default'], null, $note, $invoice_id, $parent_id, true, true, true)) === false)
        {
          return false;
        }

      }

      return $transaction_ids;
    }

  }

  /**
   * refund to employer
   *
   * Refunds the amount in $invoice.  Returns a list of transaction ids
   * or false.  May modify the invoice amount if the difference between
   * the project balance and the invoice amount is less than or equal to
   * $0.01.
   *
   * Calls $invoice->save to ensure that the invoice has an id, but
   * changes the invoice status to pending.  Sets the fail flag and the
   * status to cancelled if there was an error in the withdrawl.
   * Otherwise, sets the invoice status to completed.
   *
   * @param object
   * @param object
   * @param integer
   * @return array|false
   */
  public function refundFREscrowFunds($assignment, $invoice, $parent_id = null)
  {
    // get ids
    $employer_id = $assignment->job()->owner_id;
    $freelancer_id = $assignment->provider_id;
    $project_id = $assignment->project_get_project_id();

    // fill in extra details for invoice
    $invoice->user_id = null;
    $invoice->origin_user_id = null;
    $invoice->secondary_user_id = $employer_id;
    $invoice->project_id = $project_id;
    $invoice->action = Invoice::$_ACTION['subsystem_system'] | Invoice::$_ACTION['sys_refund_fr'] | Invoice::$_ACTION['sys_refund'] | Invoice::$_ACTION['rel_system'];

    $invoice->note = (empty($invoice->note)) ? 'refunded escrow amount for: ' . $assignment->application()->title() : $invoice->note;

    // save the invoice if we don't have an id
    if (!$invoice->exists())
    {
      $invoice->status = Ledger::$_STATUS['pending'];
      $invoice->save();
    }

    // transfer the refunded amount out
    $balance = Ledger::balance($employer_id, $project_id);
    $diff_total = $balance - $invoice->amt_total;
    if (Ledger::le($diff_total, 0.01) && (!Ledger::eq($diff_total, 0)))
    {
      $invoice->setTotalAmount($assignment, $balance);
    }

    // further patching of the invoice nees to be done here because
    // setTotalAmount might change the amt_* fields
    $invoice->prj_subtotal = $invoice->amt_freelancer + $invoice->amt_htw;
    $invoice->prj_total = $invoice->amt_total;

    $invoice->amt_freelancer += $invoice->amt_htw;
    $invoice->amt_htw = 0;

    // break the withdrawProject call out for credits and discounts:
    // these are transferred out LAST, and are implemented as direct
    // transfers (instead of using withdrawProject)
    $credit_balance = Ledger::balance($employer_id, $project_id, Ledger::$_TYPE['default'], null, null, Ledger::$_ATTR['htwcredit']);
    $discount_balance = Ledger::balance($employer_id, $project_id, Ledger::$_TYPE['default'], null, null, Ledger::$_ATTR['htwdiscount']);
    $default_balance = $balance - $credit_balance - $discount_balance;

    $transfer_amount = $invoice->amt_total;
    if ($transfer_amount < $default_balance)
    {
      $default_balance = $transfer_amount;
      $transfer_amount = 0;
    }
    else
    {
      $transfer_amount -= $default_balance;
    }

    // withdraw invoice total from project
    $transaction_ids = array();
    if (($default_balance > 0) && (Ledger::pushTransactions($transaction_ids, Ledger::withdrawProject($default_balance, $employer_id, $project_id, null, $invoice->note, $invoice->id, $parent_id)) === false))
    {
      // Cancel and set failed flag (should not need to be unset by
      // caller).
      $invoice->setStatus('cancelled');
      $invoice->setActionFlag('flag_fail');
      $invoice->save();

      return false;
    }

    // transfer out credits and discounts

    // credits
    if ($transfer_amount > 0)
    {
      if ($transfer_amount < $credit_balance)
      {
        $credit_balance = $transfer_amount;
        $transfer_amount = 0;
      }
      else
      {
        $transfer_amount -= $credit_balance;
      }

      if (($credit_balance > 0) && (Ledger::pushTransactions($transaction_ids, Ledger::transfer($credit_balance, $employer_id, $project_id, Ledger::$_TYPE['default'], Ledger::$_ATTR['htwcredit'], $employer_id, null, null, null, null, $invoice->note, $invoice->id, $parent_id)) === false))
      {
        // Cancel and set failed flag (should not need to be unset by
        // caller).
        $invoice->setStatus('cancelled');
        $invoice->setActionFlag('flag_fail');
        $invoice->save();

        return false;
      }

      // discounts
      if ($transfer_amount > 0)
      {
        if ($transfer_amount < $discount_balance)
        {
          $discount_balance = $transfer_amount;
          $transfer_amount = 0;
        }
        else
        {
          $transfer_amount -= $discount_balance;
        }

        if (($discount_balance > 0) && (Ledger::pushTransactions($transaction_ids, Ledger::transfer($discount_balance, $employer_id, $project_id, Ledger::$_TYPE['default'], Ledger::$_ATTR['htwdiscount'], $employer_id, null, null, null, null, $invoice->note, $invoice->id, $parent_id)) === false))
        {
          // Cancel and set failed flag (should not need to be unset by
          // caller).
          $invoice->setStatus('cancelled');
          $invoice->setActionFlag('flag_fail');
          $invoice->save();

          return false;
        }

      }

    }

    // at this point, $transfer_amount should be 0

    // Set the status to completed: if the caller reverse the returned
    // transactions, it should also set the failed flag for $invoice.
    $invoice->setStatus('completed');
    $invoice->save();

    return $transaction_ids;
  }

  /**
   * handle payment process
   *
   * $amount is a raw amount (total before taxes).  Updates the status
   * of $invoice when done.
   *
   * Sets $escrow_ok to true if fully funded (else $escrow_ok should be
   * false).  If we return false, then escrow is not fully funded and
   * $escrow_ok is false.
   *
   * If $use_escrow is not true, attempt to fully fund the invoice
   * amount from the payment method.  Fail if the full amount can not be
   * immediately funded.
   *
   * @param bool (by reference)
   * @param bool
   * @param object
   * @param object
   * @param double
   * @param string
   * @param integer
   * @return array|false
   */
  public function handleFRPayment(&$escrow_ok, $use_escrow, $assignment, $invoice, $note = null, $parent_id = null)
  {
    $transaction_ids = array();

    $employer_id = $assignment->job()->owner_id;
    $freelancer_id = $assignment->provider_id;
    $project_id = $assignment->project_get_project_id();

    $invoice_id = $invoice->id;

    // if we're not using escrow funds, attempt to fund the project
    // account with the full invoice amount
    $balance = ($use_escrow) ? Ledger::balance($employer_id, $project_id) : 0;

    $escrow_ok = true;
    if (Ledger::ge($balance, $invoice->amt_total))
    {
      // enough funds in escrow: do a direct transfer
      if (Ledger::pushTransactions($transaction_ids, $this->transferFREscrowFunds($assignment, $invoice->amountParts(), $note, $invoice_id, $parent_id)) === false)
      {
        $escrow_ok = false;
        return false;
      }

      if (Ledger::pushTransactions($transaction_ids, Ledger::withdrawProject($invoice->amt_freelancer, $freelancer_id, $project_id, null, $note, $invoice_id, $parent_id)) === false)
      {
        $escrow_ok = false;
        return false;
      }

    }
    elseif (Ledger::ge($invoice->rawTotal(), self::$_MIN_IMMEDIATE_AMOUNT))
    {
      // direct funding failed, so attempt to charge payment method if
      // $invoice->rawTotal > min_immediate
      if (Ledger::pushTransactions($transaction_ids, Ledger::fundProject($invoice->amt_total - $balance, $employer_id, $project_id, null, $note, $invoice_id, $parent_id, true, true)) === false)
      {
        // if charge fails, return false without doing any transfers
        $escrow_ok = false;
        return false;
      }

      // enough funds in escrow: do a direct transfer
      if (Ledger::pushTransactions($transaction_ids, $this->transferFREscrowFunds($assignment, $invoice->amountParts(), $note, $invoice_id, $parent_id)) === false)
      {
        $escrow_ok = false;
        return false;
      }

      if (Ledger::pushTransactions($transaction_ids, Ledger::withdrawProject($invoice->amt_freelancer, $freelancer_id, $project_id, null, $note, $invoice_id, $parent_id)) === false)
      {
        $escrow_ok = false;
        return false;
      }

    }
    else
    {
      // not enough funds in escrow: transfer into escrow first
      // - ignore differences of $0.01 or less
      $amount_diff = $invoice->amt_total - $balance;
      if (Ledger::le($amount_diff, 0.01))
      {
        // try direct transfer with raw amount - $0.01
        $invoice_clone = clone $invoice;
        $invoice_clone->nudgeDiff(-0.01);
        if (Ledger::pushTransactions($transaction_ids, $this->transferFREscrowFunds($assignment, $invoice_clone->rawTotal(), $note, $invoice_id, $parent_id)) === false)
        {
          $escrow_ok = false;
          return false;
        }

        if (Ledger::pushTransactions($transaction_ids, Ledger::withdrawProject($invoice_clone->amt_freelancer, $freelancer_id, $project_id, null, $note, $invoice_id, $parent_id)) === false)
        {
          $escrow_ok = false;
          return false;
        }

        // since the transfer and withdrawal worked on the cloned
        // invoice, copy back the changes into the original invoice
        $invoice = $invoice_clone;
      }
      else
      {
        $amounts_diff = $this->totalFRAmountParts($assignment, $amount_diff);

        $this->addFREscrowFunds($escrow_ok, $assignment, $amounts_diff, $note . ' (funding)', $invoice_id, $parent_id, true, !$use_escrow);
        if ($escrow_ok)
        {
          // project account is fully funded: do a direct transfer
          if (Ledger::pushTransactions($transaction_ids, Ledger::withdrawProject($invoice->amt_freelancer, $freelancer_id, $project_id, null, $note, $invoice_id, $parent_id)) === false)
          {
            $escrow_ok = false;
            return false;
          }

        }
        else
        {
          if (Ledger::gt($balance, 0))
          {
            // project account has a pending amount: queue up the rest
            // and transfer the balance.
            $amounts_balance = $this->totalFRAmountParts($assignment, $balance);

            if (Ledger::pushTransactions($transaction_ids, $this->transferFREscrowFunds($assignment, $amounts_balance->raw, $note, $invoice_id, $parent_id)) === false)
            {
              $escrow_ok = false;
              return false;
            }

            if (Ledger::pushTransactions($transaction_ids, Ledger::withdrawProject($amounts_balance->freelancer, $freelancer_id, $project_id, null, $note, $invoice_id, $parent_id)) === false)
            {
              $escrow_ok = false;
              return false;
            }

          }

          $escrow_ok = false;
        }

      }

    }

    // update the prj_* fields if we're using escrow funds
    if ($use_escrow)
    {
      // The project balance that we got earlier is how much was
      // originally in the project account.  If the project balance was
      // greater than the invoice total, then log the invoice total
      // amount, else log all of the project balance as what we used.
      if (Ledger::ge($balance, $invoice->amt_total))
      {
        $invoice->prj_subtotal = $invoice->amt_freelancer + $invoice->amt_htw;
        $invoice->prj_total = $invoice->amt_total;
      }
      else
      {
        $invoice->prj_subtotal = Invoice::getRawEscrowAmount($invoice->project_id);
        $invoice->prj_total = $balance;
      }

    }

    $status = ($escrow_ok) ? Ledger::$_STATUS['completed'] : Ledger::$_STATUS['pending'];
    $invoice->setStatus($status);
    $invoice->action |= ( !$this->ci->auth_user->exists() || $this->ci->auth_user->isAdministrator()) ? Invoice::$_ACTION['rel_system'] : 0;
    $invoice->save();
    return $transaction_ids;
  }

  /**
   * Creates an invoice for auto billing and proposes the transfer
   * @param  object $assignment
   * @param  integer $amount
   */
  public function createFRAutobill($assignment, $amount, $note = 'Auto Bill', $isOvertime = false)
  {
    $invoice = $this->ci->load->model_temp('invoice');

    $invoice->clear();
    $invoice->setRawAmount($assignment, $amount);
    $invoice->origin_user_id = $assignment->job()->owner_id;
    $invoice->secondary_user_id = null;
    $invoice->action =  ($isOvertime) ? Invoice::$_ACTION['fr_autobill_ot_in_review'] : Invoice::$_ACTION['fr_autobill_in_review'];
    $invoice->note = $note;
    $invoice->status = Ledger::$_STATUS['proposed'];

    // OT invoices will never get auto triggered.
    if( !$isOvertime )
      $invoice->trigger_date = date('Y-m-d 00:00:00', strtotime('this ' . self::$_REVIEW_PERIOD_START_DAY . ' + ' . self::$_REVIEW_PERIOD_LENGTH . ' days'));

    $invoice->save();

    $employer_id = $assignment->client()->id;
    $project_id = $assignment->project_get_project_id();
    $freelancer_id = $assignment->application()->provider_id;

    Ledger::proposeTransfer($invoice->amt_total, $employer_id, $project_id, Ledger::$_TYPE['default'], $freelancer_id, $project_id, Ledger::$_TYPE['default'], null, $note, $invoice->id);

    return $invoice->id;
  }

  /**
   * Charges the employer for auto bill invoice
   *  and puts the money in freelancer's project account
   * @param  object $invoice
   */
  public function transferFRAutobill($invoice)
  {
    // load the invoice and assignment
    $this->ci->load->model('systemproject');
    $assignment = $this->ci->systemproject->project_factory($invoice->project_id);

    // Don't process disputed invoices
    if( $invoice->isAction('flag_disputed') )
    {
      return false;
    }

    // Allow the client to pay only if he has a verified payment method or has enough money on his account
    if( !$assignment->client()->canVerifyBalance($invoice->amt_total, $invoice->project_id) )
    {
      return false;
    }

    $transaction_ids = array();

    $employer_id = $assignment->job()->owner_id;
    $freelancer_id = $assignment->provider_id;
    $project_id = $assignment->project_get_project_id();

    // direct funding failed, so attempt to charge payment method if
    // $invoice->rawTotal > min_immediate
    if (Ledger::pushTransactions($transaction_ids, Ledger::fundProject($invoice->amt_total, $employer_id, $project_id, null, $invoice->note, $invoice->id, null, true, true)) === false)
    {
      // Charge Failed
      return false;
    }

    // enough funds in escrow: do a direct transfer
    if (Ledger::pushTransactions($transaction_ids, $this->transferFREscrowFunds($assignment, $invoice->amountParts(), $invoice->note, $invoice->id, null)) === false)
    {
      return false;
    }

    Ledger::markTransferCompleted($invoice->proposedTransactionId());

    $invoice->status = Ledger::$_STATUS['completed'];
    $invoice->save();

    $invoice->id = '(null)';
    $invoice->user_id = '(null)';
    $invoice->secondary_user_id = $assignment->provider_id;
    $invoice->action = Invoice::$_ACTION['fr_autobill_paid'];
    $invoice->status = Ledger::$_STATUS['proposed'];
    $invoice->trigger_date = date('Y-m-d 00:00:00', strtotime('this '. self::$_SECURITY_PERIOD_START_DAY . ' + ' . self::$_SECURITY_PERIOD_LENGTH . ' days'));

    $invoice->save();

    return true;
  }

  /**
   * Releases the locked auto bill payments to freelancers
   * @param  object $invoice
   */
  public function completeFRAutobill($invoice)
  {
    $this->ci->load->model('systemproject');
    $assignment = $this->ci->systemproject->project_factory($invoice->project_id);

    $transaction_ids = array();

    $employer_id = $assignment->job()->owner_id;
    $freelancer_id = $assignment->provider_id;
    $project_id = $assignment->project_get_project_id();

    if (Ledger::pushTransactions($transaction_ids, Ledger::withdrawProject($invoice->amt_freelancer, $freelancer_id, $project_id, null, $invoice->note, $invoice->id, null)) === false)
    {
      return false;
    }

    $invoice->status = Ledger::$_STATUS['completed'];
    $invoice->save();

    return true;
  }

  /**
   * Takes an assignment and an invoice to readjust. reverses the previous transactions
   * attached to the invoice and re-writes the new values. then re proposes the
   * transaction
   *
   * @param  assignment $assignment
   * @param  integer $invoice_id
   * @param  double $new_amount
   * @param  string $new_note
   */
  public function adjustFRAutobillInvoice($assignment, $invoice_id, $new_amount, $new_note)
  {
    $employer_id = $assignment->client()->id;
    $project_id = $assignment->project_get_project_id();
    $freelancer_id = $assignment->application()->provider_id;

    $invoice = $this->ci->load->model_temp('invoice', true);
    $invoice->clear();
    $invoice->read($invoice_id);

    if( $invoice->exists() )
    {
      //reverse transactions for the previous bill
      Ledger::reverseTransactions(false, false, false, false, false, false, $invoice->id , false, null);

      $invoice->note = $new_note;
      $invoice->setRawAmount($assignment, $new_amount);

      // Cancel the invoice if new amount is 0
      if( $new_amount <= 0)
      {
        $invoice->status = Ledger::$_STATUS['cancelled'];
        $invoice->save();
      }
      else
      {
        $invoice->save();
        Ledger::proposeTransfer($invoice->amt_total, $employer_id, $project_id, Ledger::$_TYPE['default'], $freelancer_id, $project_id, Ledger::$_TYPE['default'], null, $invoice->note, $invoice->id);
      }
    }
  }

  /**
   * release all escrow funds to the freelancer
   *
   * @param object
   * @return array|false
   */
  public function releaseFRFinalPayment($assignment)
  {
    $transaction_ids = array();

    $employer_id = $assignment->client()->id;
    $freelancer_id = $assignment->application()->provider_id;
    $project_id = $assignment->project_get_project_id();

    $summary = Ledger::summary($employer_id, $project_id);
    $amounts = $this->totalFRAmountParts($assignment, $summary->balance);

    $invoice = Invoice::finalInvoice($assignment->project_get_project_id());

    // no final invoice means no final payment
    if (empty($invoice))
    {
      // should also be empty($amounts->raw)
      return;
    }

    $note = $invoice->note . ' (payment release on feedback)';
    $invoice_id = $invoice->id;
    $parent_id = null;

    // how much of the amount currently in escrow should we transfer?
    // - don't need to consider pending escrow here because if the
    //   invoice amount is less than the escrow amount, there will not
    //   be any pending escrow.
    $invoice_amounts = $invoice->amountParts();
    $escrow_transfer = ($invoice_amounts->total <= $amounts->total) ? $invoice_amounts : $amounts;

    // directly transfer any funds currently in escrow
    if (Ledger::gt($escrow_transfer->total, 0))
    {
      if (Ledger::pushTransactions($transaction_ids, $this->transferFREscrowFunds($assignment, $escrow_transfer, $note, $invoice_id, $parent_id)) === false)
      {
        return false;
      }

      if (Ledger::pushTransactions($transaction_ids, Ledger::withdrawProject($escrow_transfer->freelancer, $freelancer_id, $project_id, null, $note, $invoice_id, $parent_id)) === false)
      {
        return false;
      }

    }

    // reroute any funds that are currently transferring into escrow
    // - these ONLY cover pending escrow funding, and NOT pending
    //   payments (because pending payments are already transferred
    //   to the freelancer when batch processing runs)
    // - pending escrow is only generated if we needed extra funding at
    //   endAssignment.  Whatever pending escrow is generated should be
    //   transferred to the freelancer.
    // - get the exact amount of pending escrow we need to put through
    //   by assuming that whatever wasn't already in escrow is being
    //   made up in pending_escrow
    $pending_escrow = $this->diffAmountParts($invoice->amountParts(), $amounts);

    $escrow_ok = true;
    if (Ledger::gt($pending_escrow->total, 0))
    {
      // cancel out pending escrow deposits first
      $tx_ids = Ledger::x_listTransactionIds($employer_id, null, $employer_id, $project_id, false, false, Ledger::$_STATUS['pending'], null, false, false, false, false, Ledger::$_ATTR['cancelled'] | Ledger::$_ATTR['completed'] | Ledger::$_ATTR['reversed']);
      Ledger::reverseTransactionIds($tx_ids);

      if (Ledger::pushTransactions($transaction_ids, $this->addFREscrowFunds($escrow_ok, $assignment, $pending_escrow, 'consolidating pending escrow funding and transferring to freelancer', $invoice_id, $parent_id, true)) === false)
      {
        return false;
      }

      if (($escrow_ok === false) && Ledger::ge($pending_escrow->raw, self::$_MIN_IMMEDIATE_AMOUNT))
      {
        // on error, we should reverse transactions and return false
        Ledger::pushTransactions($transaction_ids, false);
        return false;
      }
      else if ($escrow_ok)
      {
        // if escrow if funded properly, do the withdrawProject
        // operation that addFREscrowFunds doesn't do
        if (Ledger::pushTransactions($transaction_ids, Ledger::withdrawProject($pending_escrow->freelancer, $freelancer_id, $project_id, null, $note, $invoice_id, $parent_id)) === false)
        {
          return false;
        }

      }

    }

    if (($escrow_ok === false) && Ledger::ge($pending_escrow->raw, self::$_MIN_IMMEDIATE_AMOUNT))
    {
      // payment failed - not handled well here
      $invoice->setStatus('cancelled');
      $invoice->action |= Invoice::$_ACTION['flag_fail'] | Invoice::$_ACTION['rel_system'];
      $invoice->save();

      if (isset($this->ci->session))
      {
        $this->ci->session->set_usermsg(4, 'Payment failed');
      }

    }
    elseif ($escrow_ok)
    {
      // payment completed
      $invoice->setStatus('completed');
    }

    // release final payment in invoice
    $invoice->action = Invoice::$_ACTION['fr_final_released'];
    $invoice->save();

    return $transaction_ids;
  }

  /*
  * This function looks for unbalanced xdebits on the
  * external user account, if there are any, it moves
  * them over to the user's default account
  * Sends out an email to payments@hiretheworld.com
  * to let them know something like this is happeneing
  */
  private static function externalToDefault( $user_id, $project_id )
  {
    $xdebit_balance = Ledger::balance($user_id, false, ledger::$_TYPE['xdebit'], ledger::$_STATUS['completed']);

    if( $xdebit_balance > 0 )
    {
      $ci = &get_instance();

      $invoice = $ci->load->model_temp('invoice', true);
      $invoice->setModified();
      $invoice->secondary_user_id = $user_id;
      $invoice->amt_total = $xdebit_balance;
      $invoice->amt_freelancer = $xdebit_balance;
      $invoice->amt_htw = 0;
      $invoice->amt_tax = 0;
      $invoice->project_id = $project_id;
      $invoice->note = 'Transferring xdebits to default account for failing to start a project';
      $invoice->action = Invoice::$_ACTION['pay_resume'];
      $invoice->setCreated();
      $invoice->status = Ledger::$_STATUS['completed'];
      $invoice->save();

      return ledger::transfer($xdebit_balance, $user_id, null, Ledger::$_TYPE['xdebit'], Ledger::$_ATTR['default'], $user_id, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], null, 'Transfering payment from xdebit to default', $invoice->id );
    }
  }

/**
 * createReferralPayment
 * Creates an invoice for a referral payment
 * @param  interger $invitee the id of the invitee
 * @param  interger $inviter the id of the inviter
 * @param  interger $project the id of the project
 * @param  integer  $amount the amount to be parid
 * @param  interger $parent the id of the parent invoice
 *
 * @return mixed false/array of transaction ids
 */
  public function createReferralPayment($invitee, $inviter, $project, $amount, $parent)
  {
    $invoice = $this->ci->load->model_temp('invoice');

    $note = 'Referral Payment';
    $invoice->clear();
    $invoice->amt_freelancer = $amount;
    $invoice->amt_total = $amount;
    $invoice->user_id = null;
    $invoice->origin_user_id = $invitee;
    $invoice->secondary_user_id = $inviter;
    $invoice->action = Invoice::$_ACTION['subsystem_referral'] | Invoice::$_ACTION['referral_payment'];
    $invoice->note = $note;
    $invoice->project_id = $project;
    $invoice->setCreated();
    $invoice->setModified();
    $invoice->status = Ledger::$_STATUS['proposed'];
    $invoice->trigger_date = date('Y-m-d 00:00:00', strtotime('+3 week'));
    $invoice->parent_invoice = $parent;
    $invoice->save();

    $transaction_ids = array();
    if( ledger::pushTransactions($transaction_ids, Ledger::proposeTransfer($invoice->amt_total,null, null, Ledger::$_TYPE['default'], $invoice->secondary_user_id, null, Ledger::$_TYPE['default'], null, $invoice->note, $invoice->id) ) === false )
    {
      $invoice->action |= Invoice::$_ACTION['flag_fail'];
      $invoice->save();
      return false;
    }
    return $transaction_ids;
  }


  /**
   * completeReferralPayment
   * completes a payment for a referral invoice
   * @param  integer $invoice_id
   *
   * @return boolean
   */
  public function completeReferralPayment($invoice_id)
  {
    $ci = &get_instance();
    $invoice = $ci->load->model_temp('invoice', true);
    $invoice->read($invoice_id);

    $proposed_transaction_ids = Ledger::listTransactionIds(false, false, false, Ledger::$_STATUS['proposed'], null, Ledger::$_ATTR['default'], $invoice_id);
    $transaction_ids = array();

    if( ledger::pushTransactions($transaction_ids, Ledger::markTransferCompleted($proposed_transaction_ids) ) === false )
    {
      return false;
    }
    if( ledger::pushTransactions($transaction_ids, $this->makeReferralPayment($invoice)) === false )
    {
      return false;
    }

    $invoice->status = Ledger::$_STATUS['completed'];
    $invoice->save();
    return true;
  }


  /**
   * makeReferralPayment
   * performs ledger movements for referral payment
   * @param  integer $invoice_id
   *
   * @return mixed false/array of transaction ids
   */
  public function makeReferralPayment($invoice)
  {
    $transaction_ids = array();

    if( ledger::pushTransactions($transaction_ids, Ledger::transfer($invoice->amt_total,null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], null, null, Ledger::$_TYPE['referral'], Ledger::$_ATTR['default'], null, $invoice->note, $invoice->id) ) === false )
    {
      return false;
    }
    if( ledger::pushTransactions($transaction_ids, Ledger::transfer($invoice->amt_total,null, null, Ledger::$_TYPE['referral'], Ledger::$_ATTR['default'], null, $invoice->project_id, Ledger::$_TYPE['referral'], Ledger::$_ATTR['default'], null, $invoice->note, $invoice->id) ) === false )
    {
      return false;
    }
    if( ledger::pushTransactions($transaction_ids, Ledger::transfer($invoice->amt_total,null, $invoice->project_id, Ledger::$_TYPE['referral'], Ledger::$_ATTR['default'], $invoice->secondary_user_id, $invoice->project_id, Ledger::$_TYPE['referral'], Ledger::$_ATTR['default'], null, $invoice->note, $invoice->id) ) === false )
    {
      return false;
    }
    if( ledger::pushTransactions($transaction_ids, Ledger::transfer($invoice->amt_total,$invoice->secondary_user_id, $invoice->project_id, Ledger::$_TYPE['referral'], Ledger::$_ATTR['default'], $invoice->secondary_user_id, null, Ledger::$_TYPE['referral'], Ledger::$_ATTR['default'], null, $invoice->note, $invoice->id) ) === false )
    {
      return false;
    }
    if( ledger::pushTransactions($transaction_ids, Ledger::transfer($invoice->amt_total,$invoice->secondary_user_id, null, Ledger::$_TYPE['referral'], Ledger::$_ATTR['default'], $invoice->secondary_user_id, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], null, $invoice->note, $invoice->id) ) === false )
    {
      return false;
    }

    return $transaction_ids;
  }
}
