<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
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
  /**
	 * Constructor
	 *
	 * Loads the calendar language file and sets the default time reference
	 */
	public function __construct($config = array())
	{
    $this->ci = & get_instance();
    //$this->initialize($config);
	} 

  /**
  * startNewDC
  * This function takes in a project object and start
  * recording the transactions in the table that are
  * required for a contest to start.
  *
  * @param project $contest : a fully populated and existing project
  * @param mixed $payment_info: if this parameter is a number, then it's the payment_method_id, otherwise if it's an array, it's the parameters for a new payment method.
  */
  public function startNewDC( $contest, $payment_info = null, $force_write = false )
  {
    $return = true;
    $transaction_ids = array();

    $ledger = $this->ci->load->model_temp('ledger');
    $paymentMethod = $this->ci->load->model_temp('paymentmethod');
    $invoice = $this->ci->load->model_temp('invoice');
    $ledger->clear();
    $paymentMethod->clear();
    $invoice->clear();

    $global_project_id = $contest->project_get_project_id();

    // There is going to be an invoice for this operation, so lets
    // create that invoice
    $invoice->modified = date('Y-m-d H:i:s');
    $invoice->user_id = $contest->owner_id;
    $invoice->project_id = $global_project_id;
    $invoice->note = 'Design Contest fee for "'.$contest->name.'"';
    $invoice->save();


    // Transfer the admin fee from the project account to HTW
    $transaction_ids[] = ledger::transfer( $contest->adminFee(), $contest->owner_id, $global_project_id, ledger::$_TYPE['fees'], null, null, null, null, null, null, 'Listing fee for '.$contest->name, $invoice->id );
    
    // Transfer the commision from the project to HTW
    $transaction_ids[] = ledger::transfer( $contest->tourneyCharge(), $contest->owner_id, $global_project_id, ledger::$_TYPE['commission'], null, null, null, null, null, null, 'Commission for '.$contest->name, $invoice->id );

    // Transfer each prize amount from the project account to HTW
    foreach( $contest->prizes() as $prize )
    {
      $amount = $prize->amount - $prize->amount * project::$_TOURNEY_PERCENT;
      $transaction_ids[] = ledger::transfer( $amount , $contest->owner_id, $global_project_id, ledger::$_TYPE['prize'], null, null, null, null, null, null, 'Prize for '.$contest->name, $invoice->id );
    }

    // Transfer each paid feature from the project account to HTW
    foreach( $contest->features('paid') as $feature )
      $transaction_ids[] = ledger::transfer( $feature['price'], $contest->owner_id, $global_project_id, ledger::$_TYPE['options'], null, null, null, null, null, null, $feature['name'].' for '.$contest->name, $invoice->id );

    // Transfer the extension fee from the project account to HTW
    if( $contest->extended )
      $transaction_ids[] = ledger::transfer( $contest->extensionFee(), $contest->owner_id, $global_project_id, ledger::$_TYPE['options'], null, null, null, null, null, null, 'Extension fee for '.$contest->name, $invoice->id );

    // Credit the project account the discount
    $adjustment = abs( $contest->adjustment() );
    if( $adjustment > 0 )
      $transaction_ids[] = ledger::transfer( $adjustment, null, $global_project_id, ledger::$_TYPE['htwcredit'], null, $contest->owner_id, $global_project_id, ledger::$_TYPE['htwcredit'], null, null, 'Discount for promo code '.$contest->promoCode()->code, $invoice->id );

    // Transfer the tax from the project account to HTW
    if( $contest->tax() > 0 )
        $transaction_ids[] = ledger::transfer( $contest->tax(), $contest->owner_id, $global_project_id, ledger::$_TYPE['taxes'], null, null, null, null, null, null, 'Tax for '.$contest->name, $invoice->id );

    // Now Make a transfer from the user's HTW account into their project account
    $transaction_ids[] = ledger::transfer( $contest->amount(), $contest->owner_id, null, ledger::$_TYPE['default'], $contest->owner_id, $global_project_id, ledger::$_TYPE['default'], null, null, 'Credit transfer to the project account' );

    // And put the prize amounts back in the project account
    $amount = $contest->combinedPrizeAmounts() - $contest->combinedPrizeAmounts() * project::$_TOURNEY_PERCENT;
    $transaction_ids[] = ledger::transfer( $amount, null, $global_project_id, ledger::$_TYPE['default'], $contest->owner_id, $global_project_id, ledger::$_TYPE['default'], null, null, 'Transfering prizes to the project account' );

    // If the balance of the user's HTW account has now dropped below zero
    // Take it from their payment method
    if( ($htw_balance = ledger::userBalance( $contest->owner_id )) < 0 )
    {
      $transaction_id = ledger::transfer( $htw_balance, $contest->owner_id, null, ledger::$_TYPE['xdebit'], $contest->owner_id, null, ledger::$_TYPE['default'], null, null, 'Payment to balance the HTW account' );
      $transaction_ids[] = $transaction_id;

      // This will not happen in any normal circumstance. This will be use for importing existing projects in the ledger table
      if( $force_write )
        return true;

      if( is_numeric( $payment_info ) )
        $paymentMethod->read( $payment_info );

      if( !$paymentMethod->exists() )
        $paymentMethod = $contest->owner()->addPaymentMethod( $payment_info, $htw_balance );

      if( $paymentMethod and $paymentMethod->exists() )
      {
        // Append the Payment method to the xdebit transfer
        $ledger->readTransaction( $transaction_id );
        $ledger->payment_method_id = $paymentMethod->id;
        $ledger->save();
        $return = true;
      }
      else
        $return = false;

      // If the payment is not successfull, then reverse the transactions
      if( !$return )
        ledger::reverseTransactionIds( $transaction_ids );
    }
    return $return;
  }

  /**
  * extendDC
  * This function takes in a project object
  * and records all the transactions in the table
  * that are required for the project to be extended
  *
  * @param project $contest
  * @param mixed $payment_info
  */
  public function extendDC( $contest, $payment_info = null, $force_write = false )
  {
    $return = true;
    $transaction_ids = array();

    $ledger = $this->ci->load->model_temp('ledger');
    $paymentMethod = $this->ci->load->model_temp('paymentmethod');
    $invoice = $this->ci->load->model_temp('invoice');
    $ledger->clear();
    $paymentMethod->clear();
    $invoice->clear();

    $global_project_id = $contest->project_get_project_id();


    // There is going to be an invoice for this operation, so lets
    // create that invoice
    $invoice->modified = date('Y-m-d H:i:s');
    $invoice->user_id = $contest->owner_id;
    $invoice->project_id = $global_project_id;
    $invoice->note = 'Design Contest fee for "'.$contest->name.'"';
    $invoice->save(); 

    // Transfer the extension fee from the project account to HTW
    $transaction_ids[] = ledger::transfer( $contest->extensionFee(), $contest->owner_id, $global_project_id, ledger::$_TYPE['fees'], null, null, null, null, null, null, 'Extension fee for '.$contest->name, $invoice->id );

    // Transfer the extension tax from the project account to HTW
    if( $contest->tax('extension_tax') > 0 )
        $transaction_ids[] = ledger::transfer( $contest->tax('extension_tax'), $contest->owner_id, $global_project_id, ledger::$_TYPE['taxes'], null, null, null, null, null, null, 'Extension tax for '.$contest->name, $invoice->id );

    // Now transfer the total from the user's HTW to the project account
    $transaction_ids[] = ledger::transfer( $contest->extensionFee() + $contest->tax('extension_tax'), $contest->owner_id, null, ledger::$_TYPE['default'], $contest->owner_id, $global_project_id, ledger::$_TYPE['default'], null, null, 'Credit transfer to the project account' );

    // If the balance of the user's HTW account has now dropped below zero
    // Take it from their payment method
    if( ($htw_balance = ledger::userBalance( $contest->owner_id )) < 0 )
    {
      $transaction_id = ledger::transfer( $htw_balance, $contest->owner_id, null, ledger::$_TYPE['xdebit'], $contest->owner_id, null, ledger::$_TYPE['default'], null, null, 'Payment to balance the HTW account' );
      $transaction_ids[] = $transaction_id;

    if( is_numeric( $payment_info ) )
      $paymentMethod->read( $payment_info );

      // This will not happen in any normal circumstance. This will be use for importing existing projects in the ledger table
      if( $force_write )
        return true;
      if( !$paymentMethod->exists() )
        $paymentMethod = $contest->owner()->addPaymentMethod( $payment_info, $htw_balance );

      if( $paymentMethod and $paymentMethod->exists() )
      {
        // Append the Payment method to the xdebit transfer
        $ledger->readTransaction( $transaction_id );
        $ledger->payment_method_id = $paymentMethod->id;
        $ledger->save();
        $return = true;
      }
      else
        $return = false;

      // If the payment is not successfull, then reverse the transactions
      if( !$return )
        ledger::reverseTransactionIds( $transaction_ids );
    }
    return $return;

  }

  /**
  * addDCFeatures
  * This function takes in a project object and
  * the features array that needs to be paid for
  * and records all the transactions in the table
  *
  * @param project $contest
  * @param array $features
  * @param mixed $payment_info
  */
  public function addDCFeatures( $contest, $features, $payment_info = null, $force_write = false )
  {
    $return = true;
    $transaction_ids = array();

    $ledger = $this->ci->load->model_temp('ledger');
    $paymentMethod = $this->ci->load->model_temp('paymentmethod');
    $invoice = $this->ci->load->model_temp('invoice');
    $ledger->clear();
    $paymentMethod->clear();
    $invoice->clear();

    $global_project_id = $contest->project_get_project_id();


    // There is going to be an invoice for this operation, so lets
    // create that invoice
    $invoice->modified = date('Y-m-d H:i:s');
    $invoice->user_id = $contest->owner_id;
    $invoice->project_id = $global_project_id;
    $invoice->note = 'Design Contest fee for "'.$contest->name.'"';
    $invoice->save(); 

    // Transfer each paid feature from the project account to HTW
    // And also calculate the total tax payable
    $tax = 0;
    $total = 0;
    foreach( $features as $feature_id )
    {
      $feature = $contest->feature( $feature_id );
      $transaction_ids[] = ledger::transfer( $feature['price'], $contest->owner_id, $global_project_id, ledger::$_TYPE['options'], null, null, null, null, null, null, $feature['name'].' for '.$contest->name, $invoice->id );
      $tax += $feature['price'] * $contest->taxRate();
      $total += $feature['price'];
    }
    $total += $tax;

    // Transfer the extension tax from the project account to HTW
    if( $tax > 0 )
        $transaction_ids[] = ledger::transfer( $tax, $contest->owner_id, $global_project_id, ledger::$_TYPE['taxes'], null, null, null, null, null, null, 'Features tax for '.$contest->name, $invoice->id );

    // Now transfer the total from the user's HTW to the project account
    $transaction_ids[] = ledger::transfer( $total, $contest->owner_id, null, ledger::$_TYPE['default'], $contest->owner_id, $global_project_id, ledger::$_TYPE['default'], null, null, 'Credit transfer to the project account' );

    // If the balance of the user's HTW account has now dropped below zero
    // Take it from their payment method
    if( ($htw_balance = ledger::userBalance( $contest->owner_id )) < 0 )
    {
      $transaction_id = ledger::transfer( $htw_balance, $contest->owner_id, null, ledger::$_TYPE['xdebit'], $contest->owner_id, null, ledger::$_TYPE['default'], null, null, 'Payment to balance the HTW account' );
      $transaction_ids[] = $transaction_id;

    if( is_numeric( $payment_info ) )
      $paymentMethod->read( $payment_info );

      // This will not happen in any normal circumstance. This will be use for importing existing projects in the ledger table
      if( $force_write )
        return true;
      if( !$paymentMethod->exists() )
        $paymentMethod = $contest->owner()->addPaymentMethod( $payment_info, $htw_balance );

      if( $paymentMethod and $paymentMethod->exists() )
      {
        // Append the Payment method to the xdebit transfer
        $ledger->readTransaction( $transaction_id );
        $ledger->payment_method_id = $paymentMethod->id;
        $ledger->save();
        $return = true;
      }
      else
        $return = false;

      // If the payment is not successfull, then reverse the transactions
      if( !$return )
        ledger::reverseTransactionIds( $transaction_ids );
    }
    return $return;
  }

  /**
  * payDCWinner
  * This function takes in a projectWinner object
  * and records all the transactions necessary for
  * the money to be transferred to the designer
  *
  * @param projectwinner $projectWinner
  */
  public function payDCWinner( $projectWinner )
  {
    $ledger = $this->ci->load->model_temp('ledger');
    $prize = $projectWinner->project()->prize( $projectWinner->prize_rank )->amount;
    // Deduct the commision from the prize
    $prize = $prize - $prize * project::$_TOURNEY_PERCENT;
    $designer_id = $projectWinner->entry()->designer_id;
    $global_project_id = $projectWinner->project()->project_get_project_id();

    //Transfer the prize amount from the project account to the freelancers HTW account
    ledger::transfer( $prize, $projectWinner->project()->owner_id, $global_project_id, ledger::$_TYPE['prize'], null, $designer_id, null, ledger::$_TYPE['default'], null, null, 'Prize for '.$projectWinner->project()->name );
    
    return true;

  }

  /**
  * postNewJob
  * This function takes in a job object and start
  * recording the transactions in the table that are
  * required for a job to get posted.
  *
  * @param job $job : a fully populated and existing job
  * @param mixed $payment_info: if this parameter is a number, then it's the payment_method_id, otherwise if it's an array, it's the parameters for a new payment method.
  */
  public function postNewJob( $job, $payment_info = null, $force_write = false )
  {
    $return = true;
    $transaction_ids = array();

    $ledger = $this->ci->load->model_temp('ledger');
    $paymentMethod = $this->ci->load->model_temp('paymentmethod');
    $invoice = $this->ci->load->model_temp('invoice');
    $budgetType = $this->ci->load->model_temp('budget_types');
    $ledger->clear();
    $paymentMethod->clear();
    $invoice->clear();

    $global_project_id = $job->project_get_project_id();

    // Transfer the admin fee from the project account to HTW
    if( $job->adminFee() > 0 )
    {
      // There is going to be an invoice for this operation, so lets
      // create that invoice
      $invoice->modified = date('Y-m-d H:i:s');
      $invoice->user_id = $job->owner_id;
      $invoice->project_id = $global_project_id;
      $invoice->note = 'Job Posting fee for "'.$job->title.'"';
      $invoice->save();
      $transaction_ids[] = ledger::transfer( $job->adminFee(), $job->owner_id, $global_project_id, ledger::$_TYPE['fees'], null, null, null, null, null, null, 'Listing fee for '.$job->title, $invoice->id );
    }
    
    // Transfer the tax from the project account to HTW
    if( $job->tax() > 0 )
        $transaction_ids[] = ledger::transfer( $job->tax(), $job->owner_id, $global_project_id, ledger::$_TYPE['taxes'], null, null, null, null, null, null, 'Tax for '.$job->title, $invoice->id );

    // Transfer each paid feature from the project account to HTW
    foreach( $job->features('paid') as $feature )
      $transaction_ids[] = ledger::transfer( $feature['price'], $job->owner_id, $global_project_id, ledger::$_TYPE['options'], null, null, null, null, null, null, $feature['name'].' for '.$job->title, $invoice->id );
    
    // Now Make a transfer from the user's HTW account into their project account
    if( $job->amount() > 0 )
      $transaction_ids[] = ledger::transfer( $job->amount(), $job->owner_id, null, ledger::$_TYPE['default'], $job->owner_id, $global_project_id, ledger::$_TYPE['default'], null, null, 'Credit transfer to the project account' );

    // If the job's budget type requires a deposit, 
    // make sure to take that into consideration for charging
    // their payment method
    $htw_balance = ledger::userBalance( $job->owner_id );
    if( $budgetType->amount() > $job->adminFee() )
      $htw_balance -= $budgetType->deposit;

    // If the balance of the user's HTW account has now dropped below zero
    // Take it from their payment method
    if( $htw_balance < 0 )
    {
      $transaction_id = ledger::transfer( $htw_balance, $job->owner_id, null, ledger::$_TYPE['xdebit'], $job->owner_id, null, ledger::$_TYPE['default'], null, null, 'Payment to balance the HTW account' );
      $transaction_ids[] = $transaction_id;

      // This will not happen in any normal circumstance. This will be use for importing existing projects in the ledger table
      if( $force_write )
        return true;

      if( is_numeric( $payment_info ) )
        $paymentMethod->read( $payment_info );

      if( !$paymentMethod->exists() )
        $paymentMethod = $job->owner()->addPaymentMethod( $payment_info, $htw_balance );

      if( $paymentMethod and $paymentMethod->exists() )
      {
        // Append the Payment method to the xdebit transfer
        $ledger->readTransaction( $transaction_id );
        $ledger->payment_method_id = $paymentMethod->id;
        $ledger->save();
        $return = true;
      }
      else
        $return = false;

      // If the payment is not successfull, then reverse the transactions
      if( !$return )
        ledger::reverseTransactionIds( $transaction_ids );
    }
    return $return;
  }

  /**
  * requestWithdrawal
  * This function takes in a withdrawal object
  * and records the transactions in the ledger table
  *
  */
  function requestWithdrawal( $withdrawal )
  {
    $ledger = $this->ci->load->model_temp('ledger');
    $method = $withdrawal->method();
    $fee = $withdrawal->fee( $method->type, $withdrawal->date );
    $total = $withdrawal->amount + $fee;
    
    // Transfer the withdrawal fee from user's HTW acccount to HTW
    ledger::transfer( $fee, $withdrawal->user_id, null, ledger::$_TYPE['fees'], null, null, null, null, null, 'Withdrawal fee for '.$method->name() ); 

    // Record the withdrawal for the user
    ledger::withdrawUser( $total, $method, null, 'Withdrawal to '.$method->credentials() );
    return true;
  }
	
}

?>
