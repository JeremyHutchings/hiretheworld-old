<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the ledger transaction processor model
 *
 * This class is used by the ledger model to complete transactions.  It
 * should not be used on its own.
 *
 * @package Application
 * @subpackage Models
 */
class Ledger_TP extends Ledger
{
  /**
   * complete pending transfers
   *
   * Complete pending transfers by withdrawing from a payment method (if
   * necessary).  Payment methods are always charged through the user's
   * default account.  All matching pending transfers are completed at
   * the same time.
   *
   * Charging order is: existing funds and credits, non-default payment
   * methods by payment method id order, default payment method.
   *
   * Existing funds and credits are always transferred.  If there is any
   * overage, the default payment method takes the overage amount.  If
   * the accepted charge amount is greater than the required amount,
   * reduce the charges to the non-default payment methods equally
   * (instead of by percentage of the accepted amounts of each payment
   * method).
   *
   * After the pending transfers are successfully completed, immediately
   * create records balancing them out and post completed transfers
   * matching the pending transfers (if funds are already available).
   *
   * If $project_id is empty, try to fund all projects with liabilities.
   *
   * Return false if funds are not already available.
   *
   * @param integer
   * @param integer
   * @param bool
   * @return mixed integer|false
   */
  public static function completeTransfer($user_id = false, $project_id = false, $use_credits = true)
  {
    // TODO: need to deal with all currencies later...
    return self::completeTransferByCurrency($user_id, $project_id, null, $use_credits);
  }

  /**
   * complete transfer by currency
   *
   * Helper method for completeTransfer.
   *
   * @param integer
   * @param integer
   * @param string
   * @param bool
   * @return mixed integer|false
   */
  private static function completeTransferByCurrency($user_id = false, $project_id = false, $currency = null, $use_credits = true)
  {
    // pending will contain a record of all transactions to run after
    // charges are all processed
    $pending = self::pendingTransferRoutes($user_id, $project_id, $currency);

    if ((!isset($pending->route)) || is_null($pending->route))
    {
      return false;
    }

    // book-keeping for all the completed balances we'll be using
    $balances = self::balanceByUserProjectAttr($user_id, $project_id, $currency, $use_credits);

    // use any project balances first
    self::completeTransferProcessProjects($pending, $balances);

    // use global credits on type 2 transfers only
    self::completeTransferProcessGlobal(2, $pending, $balances);

    // use global credits on type 1 transfers only
    self::completeTransferProcessGlobal(1, $pending, $balances);

    // process charges on payment methods
    self::completeTransferProcessCharges($pending);

    // patch the charge amounts with the additions from the noescrow
    // flag
    self::completeTransferProcessNoEscrow($pending);

    // process overages
    self::completeTransferProcessOverages($pending, $balances);

    // run charges
    // - if there are any failures, $pending->failed will exist
    $transaction_ids = self::completeTransferRunCharges($pending, $currency);

    // run transactions (left in $pending->route)
    $last_transaction_ids = self::completeTransferRunPending($pending, $balances, $currency);
    if (self::pushTransactions($transaction_ids, $last_transaction_ids) === false)
    {
      return false;
    }

    // now that transfer processing is complete, we can undo pending
    // transfers and mark them as done
    $pending_transaction_ids = self::completeTransferPendingRouteTransactionIds($pending);
    $undo_transaction_ids = self::undoTransactionIds($pending_transaction_ids);
    $completed_pending_transaction_ids = self::setTransactionAttr(array_merge($pending_transaction_ids, $undo_transaction_ids), self::$_ATTR['completed']);
    if ($completed_pending_transaction_ids === false)
    {
      self::reverseTransactionIds($transaction_ids);
      return false;
    }

    // update invoices
    self::updateInvoices($pending);

    // return transaction ids, but any reversal of these transactions
    // should also unset the 'completed' flag from any pending
    // transactions in the list
    return self::pushTransactions($transaction_ids, $undo_transaction_ids);
  }

  /**
   * get routing for pending transfers
   *
   * See method ledgerFilter for parameter definitions.
   *
   * Returns an array of object:
   * - pairs: raw transaction pairs data
   * - route: source user, source project id, target user, payment method => ...
   * - charges: user, payment method => amount
   * - invoices: payment method => array(invoice ids)
   * target project id => balance
   */
  private static function pendingTransferRoutes($user_id = false, $project_id = false, $currency = null)
  {
    $exclude_attr = self::$_ATTR['completed'] | self::$_ATTR['reversed'];
    $transaction_ids = self::listTransactionIds($user_id, $project_id, false, self::$_STATUS['pending'], $currency, false, false, false, $exclude_attr);
    if ($transaction_ids === false)
    {
      return false;
    }

    // multi-dimensional array of transaction routes and charges
    $xroute = array();
    $charges = array();
    $invoices = array();

    $transaction_pairs = self::listTransactionPairs($transaction_ids);
    foreach ($transaction_pairs as $transaction_id => $transaction_pair)
    {
      $source = $transaction_pair[0];
      $target = $transaction_pair[1];

      $source->user_id = (is_null($source->user_id)) ? 'NULL' : $source->user_id;
      $target->user_id = (is_null($target->user_id)) ? 'NULL' : $target->user_id;

      $source->project_id = (is_null($source->project_id)) ? 'NULL' : $source->project_id;
      $target->project_id = (is_null($target->project_id)) ? 'NULL' : $target->project_id;

      // $xroute
      if (!isset($xroute[$source->user_id][$source->project_id][$target->user_id][$target->project_id][$source->payment_method_id]))
      {
        // keep track of what should eventually be transferred from the
        // source user-project to the target user-project (by payment
        // method id)
        $xroute[$source->user_id][$source->project_id][$target->user_id][$target->project_id][$source->payment_method_id] = 0;

        // track how much goes into offsetting each payment method
        $obj = new stdClass;

        $obj->global_credits = 0;
        $obj->global_discount = 0;
        $obj->global_default = 0;

        $obj->project_credits = 0;
        $obj->project_discount = 0;
        $obj->project_default = 0;

        $obj->noescrow = 0;

        $xroute[$source->user_id][$source->project_id][$target->user_id][$target->project_id]['payments'][$source->payment_method_id] = $obj;
      }

      $xroute[$source->user_id][$source->project_id][$target->user_id][$target->project_id][$source->payment_method_id] += $source->debit;

      // check for and track the no-escrow flag
      if ($source->attr & self::$_ATTR['noescrow'])
      {
        $xroute[$source->user_id][$source->project_id][$target->user_id][$target->project_id]['payments'][$source->payment_method_id]->noescrow += $source->debit;
      }

      if (!isset($xroute[$source->user_id][$source->project_id][$target->user_id][$target->project_id]['balances']))
      {
        // - global balances are transfers from the source user's null
        //   project
        // - project balances are transfers from the source project
        // - withdrawal is how much to withdraw to the null project
        $obj = new stdClass;

        $obj->global_credits = 0;
        $obj->global_discount = 0;
        $obj->global_default = 0;

        $obj->project_credits = 0;
        $obj->project_discount = 0;
        $obj->project_default = 0;

        $obj->withdrawal = 0;

        $xroute[$source->user_id][$source->project_id][$target->user_id][$target->project_id]['balances'] = $obj;

        // transaction ids and amounts are tracked too
        $xroute[$source->user_id][$source->project_id][$target->user_id][$target->project_id]['transaction_ids'] = array();
        $xroute[$source->user_id][$source->project_id][$target->user_id][$target->project_id]['transaction_amounts'] = array();
      }

      // handle type 3 transfers
      if (($source->user_id == $target->user_id) && ($target->project_id == 'NULL'))
      {
        $xroute[$source->user_id][$source->project_id][$target->user_id][$target->project_id]['withdrawals'][$source->transaction_id] = $source->debit;
      }

      $xroute[$source->user_id][$source->project_id][$target->user_id][$target->project_id]['transaction_ids'][$source->transaction_id] = $source->payment_method_id;
      $xroute[$source->user_id][$source->project_id][$target->user_id][$target->project_id]['transaction_amounts'][$source->transaction_id] = $source->debit;

      // $charges
      if (!isset($charges[$source->user_id][$source->payment_method_id]))
      {
        $charges[$source->user_id][$source->payment_method_id] = 0;
      }

      $charges[$source->user_id][$source->payment_method_id] += $source->debit;

      // $invoices
      if ((!empty($source->payment_method_id)) && (!empty($source->invoice_id)))
      {
        if (!isset($invoices[$source->payment_method_id]))
        {
          $invoices[$source->payment_method_id] = array();
        }

        $invoices[$source->payment_method_id][$source->invoice_id] = $source->invoice_id;
      }

    }

    return (object)array(
      'pairs' => $transaction_pairs,
      'route' => $xroute,
      'charges' => $charges,
      'invoices' => $invoices,
    );
  }

  /**
   * transfer amounts
   *
   * Transfer $source to $target and update $diff with the transfer
   * amount.  All parameters are passed in by reference.  $source and
   * $target are both positive numbers, and $source is subtracted from
   * $target after the transfer.
   *
   * The two 'diff' parameters have the same difference added on to
   * them.
   *
   * @param double
   * @param double
   * @param double
   * @param double
   * @return void
   */
  private static function completeTransferProcessTransfer(&$source, &$target, &$diff1, &$diff2)
  {
    self::roundToTolerance($source);
    self::roundToTolerance($target);
    if (($source > 0) && ($target > 0))
    {
      if ($source < $target)
      {
        $diff1 += $source;
        $diff2 += $source;

        $target -= $source;
        $source = 0;
      }
      else
      {
        $diff1 += $target;
        $diff2 += $target;

        $source -= $target;
        $target = 0;
      }

    }

  }

  /**
   * process project balances
   *
   * Helper method for completeTransferByCurrency.  Only process
   * existing balances on projects.
   *
   * Parameters are passed in by reference and will be modified to
   * account for any transfers.
   *
   * @param object
   * @param array
   * @return void
   */
  private static function completeTransferProcessProjects(&$pending, &$balances)
  {
    $xroute = &$pending->route;
    $charges = &$pending->charges;

    if (is_null($xroute))
    {
      return;
    }

    // re-order payment methods
    $xroute = self::reorderXRoutePaymentMethods($xroute);
    $charges = self::reorderChargesPaymentMethods($charges);

    foreach ($xroute as $source_user_id => &$source_projects)
    {
      foreach ($source_projects as $source_project_id => &$target_users)
      {
        // skip if there are no balances to apply
        if (!isset($balances[$source_user_id][$source_project_id]))
        {
          continue;
        }

        $project_balance = &$balances[$source_user_id][$source_project_id];

        foreach ($target_users as $target_user_id => &$target_projects)
        {
          // we can only use project balances if the source user is
          // different from the target user
          if ($source_user_id == $target_user_id)
          {
            continue;
          }

          foreach ($target_projects as $target_project_id => &$payment_methods)
          {
            $transaction_balance = &$payment_methods['balances'];

            foreach ($payment_methods as $payment_method_id => &$amount)
            {
              // don't process balance objects
              if (!is_numeric($amount))
              {
                continue;
              }

              $payment_balance = &$payment_methods['payments'][$payment_method_id];

              self::completeTransferProcessTransfer($project_balance->credits, $amount, $transaction_balance->project_credits, $payment_balance->project_credits);
              self::completeTransferProcessTransfer($project_balance->discount, $amount, $transaction_balance->project_discount, $payment_balance->project_discount);
              self::completeTransferProcessTransfer($project_balance->default, $amount, $transaction_balance->project_default, $payment_balance->project_default);
            }

          }

        }

      }

    }

  }

  /**
   * process type 1 and 2 global transfers
   *
   * Helper method for completeTransferByCurrency.
   * - type 1 transfers are from a user's default account to a project
   *   account
   * - type 2 transfers are between users
   *
   * $type can be either 1 or 2.  Make sure that we do not process type
   * 3 transactions.  See completeTransferRunPending_type_3 for the type
   * 3 transaction handler.
   *
   * $pending and $balances are passed in by reference and will be
   * modified to account for any transfers.
   *
   * @param integer
   * @param object
   * @param array
   * @return void
   */
  private static function completeTransferProcessGlobal($type, &$pending, &$balances)
  {
    if (($type != 1) && ($type != 2))
    {
      return;
    }

    $xroute = &$pending->route;
    $charges = &$pending->charges;

    if (is_null($xroute))
    {
      return;
    }

    // re-order payment methods
    $xroute = self::reorderXRoutePaymentMethods($xroute);
    $charges = self::reorderChargesPaymentMethods($charges);

    foreach ($xroute as $source_user_id => &$source_projects)
    {
      // skip if there are no balances to apply
      if (!isset($balances[$source_user_id]['NULL']))
      {
        continue;
      }

      $project_balance = &$balances[$source_user_id]['NULL'];

      foreach ($source_projects as $source_project_id => &$target_users)
      {
        foreach ($target_users as $target_user_id => &$target_projects)
        {
          // type 1 and type 2 transfers are handled separately
          if
            (
              (($type == 1) && ($source_user_id != $target_user_id)) ||
              (($type == 2) && ($source_user_id == $target_user_id))
            )
          {
            continue;
          }

          foreach ($target_projects as $target_project_id => &$payment_methods)
          {
            // make sure that we don't process type 3 transfers here
            if (($source_user_id == $target_user_id) && ($target_project_id == 'NULL'))
            {
              continue;
            }

            $transaction_balance = &$payment_methods['balances'];

            foreach ($payment_methods as $payment_method_id => &$amount)
            {
              // don't process balance objects
              if (!is_numeric($amount))
              {
                continue;
              }

              $payment_balance = &$payment_methods['payments'][$payment_method_id];

              self::completeTransferProcessTransfer($project_balance->credits, $amount, $transaction_balance->global_credits, $payment_balance->global_credits);
              self::completeTransferProcessTransfer($project_balance->discount, $amount, $transaction_balance->global_discount, $payment_balance->global_discount);
              self::completeTransferProcessTransfer($project_balance->default, $amount, $transaction_balance->global_default, $payment_balance->global_default);
            }

          }

        }

      }

    }

  }

  /**
   * process charges and update transfers to projects
   *
   * Helper method for completeTransferByCurrency.  When this method
   * returns, $pending->charges will reflect the actual amount to charge
   * the payment method.
   *
   * $pending is passed in by reference and will be modified to account
   * for any transfers.
   *
   * @param object
   * @return void
   */
  private static function completeTransferProcessCharges(&$pending)
  {
    // keep a copy of the original charge values so that we can take the
    // difference at the end
    $original_charges = $pending->charges;

    $xroute = &$pending->route;
    $charges = &$pending->charges;

    if (is_null($xroute))
    {
      return;
    }

    // re-order payment methods
    $xroute = self::reorderXRoutePaymentMethods($xroute);
    $charges = self::reorderChargesPaymentMethods($charges);

    foreach ($xroute as $source_user_id => &$source_projects)
    {
      // skip if the user doesn't have a payment method
      if (!isset($charges[$source_user_id]))
      {
        continue;
      }

      foreach ($source_projects as $source_project_id => &$target_users)
      {
        foreach ($target_users as $target_user_id => &$target_projects)
        {
          foreach ($target_projects as $target_project_id => &$payment_methods)
          {
            $transaction_balance = &$payment_methods['balances'];

            foreach ($payment_methods as $payment_method_id => &$amount)
            {
              // don't process balance objects
              // - or if the payment method doesn't exist or is negative
              self::roundToTolerance($charges[$source_user_id][$payment_method_id]);
              if
                (
                  (!is_numeric($amount)) ||
                  (!isset($charges[$source_user_id][$payment_method_id])) ||
                  ($charges[$source_user_id][$payment_method_id] <= 0)
                )
              {
                continue;
              }

              $payment_balance = &$payment_methods['payments'][$payment_method_id];

              self::completeTransferProcessTransfer($charges[$source_user_id][$payment_method_id], $amount, $transaction_balance->global_default, $payment_balance->global_default);
            }

          }

        }

      }

    }

    // update to actual charge amounts
    foreach ($charges as $user_id => &$payment_methods)
    {
      foreach ($payment_methods as $payment_method_id => &$amount)
      {
        if (!is_numeric($payment_method_id))
        {
          continue;
        }

        $amount = self::roundExternal($original_charges[$user_id][$payment_method_id] - $amount);
      }

    }

  }

  /**
   * process the no-escrow flag
   *
   * Add the amounts used from the no-escrow balance.  If the project
   * amounts used is greater than the no-escrow amount, then add only
   * the no-escrow amount.  This amount will be used later again to
   * transfer funds from global default to project default.
   *
   * Note that this has the side effect of converting credits and
   * discounts to default, and this is correct behaviour.
   *
   * @param object
   * @return void
   */
  private static function completeTransferProcessNoEscrow(&$pending)
  {
    $xroute = &$pending->route;
    $charges = &$pending->charges;

    if (is_null($xroute))
    {
      return;
    }

    foreach ($xroute as $source_user_id => &$source_projects)
    {
      foreach ($source_projects as $source_project_id => &$target_users)
      {
        foreach ($target_users as $target_user_id => &$target_projects)
        {
          foreach ($target_projects as $target_project_id => &$payment_methods)
          {
            // look at each payment method to find the noescrow value
            $payments = $payment_methods['payments'];
            foreach ($payments as $payment_method_id => $payment_data)
            {
              $project_total = $payment_data->project_credits + $payment_data->project_discount + $payment_data->project_default;
              $no_escrow = $payment_data->noescrow;

              $extra_charge = min($project_total, $no_escrow);

              $charges[$source_user_id][$payment_method_id] += $extra_charge;
            }

          }

        }

      }

    }

  }

  /**
   * resolve overages
   *
   * Overages are any accounts with a default amount less than 0.  Bring
   * those accounts up to 0 by charging the default payment method.
   *
   * Don't need to do anything more if the default payment method fails
   * because there was already a negative amount on the account.  It
   * means that the negative amount will remain on the account until the
   * default payment method succeeds (or if something else brings the
   * account positive).
   *
   * @param object
   * @param array
   * @return void
   */
  private static function completeTransferProcessOverages(&$pending, &$balances)
  {
    $charges = &$pending->charges;

    foreach ($balances as $user_id => &$projects)
    {
      foreach ($projects as $project_id => &$balance)
      {
        if ($balance->default < 0)
        {
          $default_payment_method_id = self::paymentMethodId($user_id);
          if (!isset($charges[$user_id][$default_payment_method_id]))
          {
            $charges[$user_id][$default_payment_method_id] = 0;
          }

          // subtract negative $balance->default to increase the amount
          // to charge on the payment id
          $charges[$user_id][$default_payment_method_id] -= $balance->default;
          $balance->default = 0;
        }

      }

    }

  }

  /**
   * charge payment methods
   *
   * Run pending charges.  Log each transaction id as each charge goes
   * through.  If any charge fails, log that payment method as failed by
   * creating an entry in the 'failed' array.
   *
   * Return an array of transaction ids.
   *
   * @param array
   * @return array
   */
  private function completeTransferRunCharges(&$pending, $currency = null)
  {
    $transaction_ids = array();

    $xroute = &$pending->route;
    $charges = &$pending->charges;

    foreach ($charges as $user_id => &$payment_methods)
    {
      foreach ($payment_methods as $payment_method_id => &$amount)
      {
        // don't try to run charges if there is nothing to run
        self::roundExternal($amount);
        if ($amount <= 0)
        {
          continue;
        }

        $last_transaction_ids = self::fundUser($amount, $user_id, $payment_method_id, $currency);
        if ($last_transaction_ids === false)
        {
          if (!property_exists($pending, 'failed'))
          {
            $pending->failed = array();
          }

          $pending->failed[$payment_method_id] = $amount;

          // clear payment method id from the cache in case someone
          // tries to use it again
          if (isset(self::$_PAYMENT_METHOD_ID_CACHE[$user_id]) && (self::$_PAYMENT_METHOD_ID_CACHE[$user_id] == $payment_method_id))
          {
            unset(self::$_PAYMENT_METHOD_ID_CACHE[$user_id]);
          }

          // next iteration of foreach without add to the list of
          // transaction_ids
          continue;
        }
        self::pushTransactions($transaction_ids, $last_transaction_ids);

        // make a list of payment method ids that were successfully
        // processed, with the row id the payment method paid at

        // make a list of invoice ids that were successfully processed
        if (!property_exists($pending, 'paid'))
        {
          $pending->paid = array();
        }

        $payment_transaction_id = current($last_transaction_ids);
        $pending->paid[$payment_method_id] = $payment_transaction_id;

        // $amount successfully charged
        $amount = 0;
      }

    }

    return $transaction_ids;
  }

  /**
   * run pending transactions
   *
   * Return an array of transaction ids.  Return false if there are no
   * transaction ids run.
   *
   * @param object
   * @param array
   * @param string
   * @return array
   */
  private function completeTransferRunPending(&$pending, &$balances, $currency = null)
  {
    $xroute = &$pending->route;
    if (is_null($xroute) || empty($xroute))
    {
      return false;
    }

    $transaction_ids = array();

    $last_transaction_ids = self::completeTransferRunPending_type_1_2($pending, $balances, $currency);
    if ($last_transaction_ids !== false)
    {
      $transaction_ids += $last_transaction_ids;
    }

    $last_transaction_ids = self::completeTransferRunPending_type_3($pending, $balances, $currency);
    if ($last_transaction_ids !== false)
    {
      $transaction_ids += $last_transaction_ids;
    }

    if (empty($transaction_ids))
    {
      return false;
    }

    // patch status to completed
    $self = new self;
    $ci = &get_instance();
    $status = $ci->db->set('status', self::$_STATUS['completed'])->where_in('transaction_id', $transaction_ids)->update($self->_table);

    // for every transaction that was patched to completed, extract the
    // affected invoice ids so that we can mark them as completed later
    $invoices = Ledger::invoices(false, false, false, self::$_STATUS['completed'], false, false, false, null, $transaction_ids);
    if ($invoices)
    {
      $pending->succeeded = $invoices;
    }

    return ($status) ? $transaction_ids : false;
  }

  /**
   * run pending transactions (type 1 and 2)
   *
   * Return an array of transaction ids.  Return false if there are no
   * transaction ids run.
   *
   * @param object
   * @param array
   * @param string
   * @return array
   */
  private function completeTransferRunPending_type_1_2(&$pending, &$balances, $currency = null)
  {
    $transaction_ids = array();

    $transaction_pairs = $pending->pairs;
    $xroute = &$pending->route;

    $failed = (property_exists($pending, 'failed')) ? $pending->failed : array();
    $balance_properties = array('global_credits', 'global_discount', 'global_default', 'project_credits', 'project_discount', 'project_default');

    foreach ($xroute as $source_user_id => &$source_projects)
    {
      foreach ($source_projects as $source_project_id => &$target_users)
      {
        foreach ($target_users as $target_user_id => &$target_projects)
        {
          foreach ($target_projects as $target_project_id => &$payment_methods)
          {
            // create global balance records if they don't exist
            if (!isset($balances[$target_user_id][$target_project_id]))
            {
              $balances[$target_user_id][$target_project_id] = (object)array('default' => 0, 'credits' => 0, 'discount' => 0);
            }

            // type 3 transfers are independent of types 1 and 2
            if (($source_user_id == $target_user_id) && ($target_project_id == 'NULL'))
            {
              continue;
            }

            // transfer funds
            $balance = &$payment_methods['balances'];

            $source_user_id = ($source_user_id ==  'NULL') ? null : $source_user_id;
            $source_project_id = ($source_project_id == 'NULL') ? null : $source_project_id;
            $target_user_id = ($target_user_id ==  'NULL') ? null : $target_user_id;
            $target_project_id = ($target_project_id == 'NULL') ? null : $target_project_id;

            // undo any failed payment method ids
            foreach ($payment_methods['payments'] as $payment_method_id => &$payment_balance)
            {
              if (isset($pending->failed[$payment_method_id]))
              {
                foreach ($balance_properties as $property)
                {
                  $balance->$property -= $payment_balance->$property;
                  $payment_balance->$property = 0;
                }

              }

            }

            foreach ($payment_methods['transaction_amounts'] as $transaction_id => $amount)
            {
              // global credits may be type 1 or type 2
              self::completeTransferRunPending_type_1_2_global_helper($transaction_ids, $source_user_id, $source_project_id, $target_user_id, $target_project_id, $currency, $transaction_pairs, $transaction_id, $amount, $balances, 'credits', $balance, 'global_credits', 'htwcredit');
              self::completeTransferRunPending_type_1_2_global_helper($transaction_ids, $source_user_id, $source_project_id, $target_user_id, $target_project_id, $currency, $transaction_pairs, $transaction_id, $amount, $balances, 'discount', $balance, 'global_discount', 'htwdiscount');
              self::completeTransferRunPending_type_1_2_global_helper($transaction_ids, $source_user_id, $source_project_id, $target_user_id, $target_project_id, $currency, $transaction_pairs, $transaction_id, $amount, $balances, 'default', $balance, 'global_default', 'default');

              // project credits are always a type 2 transfer
              self::completeTransferRunPending_type_1_2_project_helper($transaction_ids, $source_user_id, $source_project_id, $target_user_id, $target_project_id, $currency, $transaction_pairs, $transaction_id, $amount, $balances, 'credits', $balance, 'project_credits', 'htwcredit');
              self::completeTransferRunPending_type_1_2_project_helper($transaction_ids, $source_user_id, $source_project_id, $target_user_id, $target_project_id, $currency, $transaction_pairs, $transaction_id, $amount, $balances, 'discount', $balance, 'project_discount', 'htwdiscount');
              self::completeTransferRunPending_type_1_2_project_helper($transaction_ids, $source_user_id, $source_project_id, $target_user_id, $target_project_id, $currency, $transaction_pairs, $transaction_id, $amount, $balances, 'default', $balance, 'project_default', 'default');
            }

          }

        }

      }

    }

    return (empty($transaction_ids)) ? false : $transaction_ids;
  }

  /**
   * helper for completeTransferRunPending_type_1_2
   *
   * @param array transaction_ids
   * @param integer source_user_id
   * @param integer source_project_id
   * @param integer target_user_id
   * @param integer target_project_id
   * @param string currency
   * @param array transaction_pairs
   * @param integer transaction_id
   * @param float amount
   * @param array global balances
   * @param string global balances type
   * @param object balance
   * @param string balance type
   * @param string attribute
   * @return void
   */
  private static function completeTransferRunPending_type_1_2_global_helper(&$transaction_ids, $source_user_id, $source_project_id, $target_user_id, $target_project_id, $currency, $transaction_pairs, $transaction_id, &$amount, &$global_balances, $global_balances_type, &$balance, $balance_type, $attr)
  {
    self::roundToTolerance($amount);
    self::roundToTolerance($balance->$balance_type);

    $temp_amount = ($amount < $balance->$balance_type) ? $amount : $balance->$balance_type;
    if ($temp_amount > 0)
    {
      $transaction_pair = $transaction_pairs[$transaction_id];
      $source = $transaction_pair[0];
      $target = $transaction_pair[1];

      $isType1 = ($source_user_id == $target_user_id);
      $target_attr = ($isType1) ? self::$_ATTR[$attr] : self::$_ATTR['default'];

      self::pushTransactions($transaction_ids, self::transferHelper($temp_amount, $source_user_id, null, $source->type, self::$_ATTR[$attr], $target_user_id, $target_project_id, $target->type, $target_attr, $currency, $source->note, $source->invoice_id, $source->id, $transaction_id));

      // make up transfer from global to project accounts if the
      // noescrow flag is set
      $extra_charge = $source->debit - $temp_amount;
      if (($source->attr & self::$_ATTR['noescrow']) && ($extra_charge > 0))
      {
        self::pushTransactions($transaction_ids, self::transferHelper($extra_charge, $source_user_id, null, self::$_TYPE['default'], self::$_ATTR['default'], $source_user_id, $source_project_id, self::$_TYPE['default'], self::$_ATTR['default'], $currency, $source->note, $source->invoice_id, $source->id, $transaction_id));
      }

      $target_user_id_str = (is_null($target_user_id)) ? 'NULL' : $target_user_id;
      $target_project_id_str = (is_null($target_project_id)) ? 'NULL' : $target_project_id;

      // acount for attribute transition to default if the user id
      // changes
      $global_balances_type = ($source_user_id == $target_user_id) ? $global_balances_type : 'default';
      $global_balances[$target_user_id_str][$target_project_id_str]->$global_balances_type += $temp_amount;

      $amount -= $temp_amount;
      $balance->$balance_type -= $temp_amount;
    }

  }

  /**
   * helper for completeTransferRunPending_type_1_2
   *
   * @param array transaction_ids
   * @param integer source_user_id
   * @param integer source_project_id
   * @param integer target_user_id
   * @param integer target_project_id
   * @param string currency
   * @param array transaction_pairs
   * @param integer transaction_id
   * @param float amount
   * @param array global balances
   * @param string global balances type
   * @param object balance
   * @param string balance type
   * @param string attribute
   * @return void
   */
  private static function completeTransferRunPending_type_1_2_project_helper(&$transaction_ids, $source_user_id, $source_project_id, $target_user_id, $target_project_id, $currency, $transaction_pairs, $transaction_id, &$amount, &$global_balances, $global_balances_type, &$balance, $balance_type, $attr)
  {
    self::roundToTolerance($amount);
    self::roundToTolerance($balance->$balance_type);

    $temp_amount = ($amount < $balance->$balance_type) ? $amount : $balance->$balance_type;
    if ($temp_amount > 0)
    {
      $transaction_pair = $transaction_pairs[$transaction_id];
      $source = $transaction_pair[0];
      $target = $transaction_pair[1];

      self::pushTransactions($transaction_ids, self::transferHelper($temp_amount, $source_user_id, $source_project_id, $source->type, self::$_ATTR[$attr], $target_user_id, $target_project_id, $target->type, self::$_ATTR['default'], $currency, $source->note, $source->invoice_id, $source->id, $transaction_id));

      $target_user_id_str = (is_null($target_user_id)) ? 'NULL' : $target_user_id;
      $target_project_id_str = (is_null($target_project_id)) ? 'NULL' : $target_project_id;

      // acount for attribute transition to default if the user id
      // changes
      $global_balances_type = ($source_user_id == $target_user_id) ? $global_balances_type : 'default';
      $global_balances[$target_user_id_str][$target_project_id_str]->$global_balances_type += $temp_amount;

      $amount -= $temp_amount;
      $balance->$balance_type -= $temp_amount;
    }

  }

  /**
   * process type 3 transactions
   *
   * Helper method for completeTransferByCurrency.
   * - type 3 transfers are from a project account to the default
   *   account of a user.  This is used to queue up a release of funds
   *   from a project account into the user's default account.  Type 3
   *   transfers do NOT use credits, discounts, and CANNOT be funded
   *   from a payment method: funds must already exist in the account or
   *   else the transfer will fail.
   *
   * By the time this is run, all funds should already be available in
   * the project account.
   *
   * $pending and $balances are passed in by reference and will be
   * modified to account for any transfers.
   *
   * @param object
   * @param array
   * @param string
   * @return array
   */
  private static function completeTransferRunPending_type_3(&$pending, &$balances, $currency = null)
  {
    $transaction_ids = array();

    $pairs = $pending->pairs;
    $xroute = &$pending->route;
    $charges = &$pending->charges;

    foreach ($xroute as $source_user_id => &$source_projects)
    {
      foreach ($source_projects as $source_project_id => &$target_users)
      {
        // skip if there are no balances to apply
        if (!isset($balances[$source_user_id][$source_project_id]))
        {
          continue;
        }

        $project_balance = &$balances[$source_user_id][$source_project_id];

        foreach ($target_users as $target_user_id => &$target_projects)
        {
          // only process type 3 transfers here
          if ($source_user_id != $target_user_id)
          {
            continue;
          }

          foreach ($target_projects as $target_project_id => &$payment_methods)
          {
            // only process type 3 transfers here
            if ($target_project_id != 'NULL')
            {
              continue;
            }

            $transaction_balance = &$payment_methods['balances'];

            self::roundToTolerance($project_balance->default);
            self::roundToTolerance($transaction_balance->global_default);

            // process withdrawals in transaction order
            if (isset($payment_methods['withdrawals']))
            {
              foreach ($payment_methods['withdrawals'] as $transaction_id => &$amount)
              {
                // all-or-nothing transfer from project account to
                // default account
                self::roundToTolerance($amount);
                self::roundToTolerance($project_balance->default);
                if ($amount <= $project_balance->default)
                {
                  $transaction_balance->global_default -= $amount;
                  $transaction_balance->withdrawal += $amount;

                  $project_balance->default -= $amount;

                  $source_user_id = ($source_user_id ==  'NULL') ? null : $source_user_id;
                  $source_project_id = ($source_project_id == 'NULL') ? null : $source_project_id;
                  $target_user_id = ($target_user_id ==  'NULL') ? null : $target_user_id;
                  $target_project_id = ($target_project_id == 'NULL') ? null : $target_project_id;

                  $transaction_pair = $pairs[$transaction_id];

                  // transferHelper will do project conversion before
                  // type conversion so the type crosses the project
                  // boundary.  User is converted last.
                  self::pushTransactions($transaction_ids, self::transferHelper($amount, $source_user_id, $source_project_id, $transaction_pair[0]->type, self::$_ATTR['default'], $target_user_id, $target_project_id, $transaction_pair[1]->type, self::$_ATTR['default'], $currency, $transaction_pair[0]->note, $transaction_pair[0]->invoice_id, $transaction_pair[0]->id, $transaction_id));

                  $amount = 0;
                }

              }

            }

          }

        }

      }

    }

    return (empty($transaction_ids)) ? false : $transaction_ids;
  }

  /**
   * get transaction ids from $pending->route
   *
   * @param object
   * @return array
   */
  private static function completeTransferPendingRouteTransactionIds($pending)
  {
    $failed = (property_exists($pending, 'failed')) ? $pending->failed : array();

    $transaction_ids = array();

    $xroute = &$pending->route;
    foreach ($xroute as $source_user_id => &$source_projects)
    {
      foreach ($source_projects as $source_project_id => &$target_users)
      {
        foreach ($target_users as $target_user_id => &$target_projects)
        {
          foreach ($target_projects as $target_project_id => &$payment_methods)
          {
            // type 3 transfers are handled differently
            if (($source_user_id == $target_user_id) && ($target_project_id == 'NULL') && isset($payment_methods['withdrawals']))
            {
              foreach ($payment_methods['withdrawals'] as $transaction_id => $amount)
              {
                self::roundToTolerance($amount);
                if ($amount == 0)
                {
                  self::pushTransactions($transaction_ids, $transaction_id);
                }

              }

              continue;
            }

            // type 1 and 2 transfers
            foreach ($payment_methods['transaction_ids'] as $transaction_id => $payment_method_id)
            {
              if (!isset($failed[$payment_method_id]))
              {
                self::pushTransactions($transaction_ids, $transaction_id);
              }

            }

          }

        }

      }

    }

    return $transaction_ids;
  }

  /**
   * update invoices
   *
   * Update invoices if the transaction succeeded with the completed
   * status, and the ledger transaction id that the associated payment
   * method paid at.
   *
   * @param object
   * @return void
   */
  private static function updateInvoices($pending)
  {
    if (!property_exists($pending, 'succeeded'))
    {
      // no payment methods succeeded so we don't have to update any
      // invoices
      return;
    }

    $invoices = $pending->invoices;
    $succeeded = $pending->succeeded;
    $paid = (property_exists($pending, 'paid')) ? $pending->paid : array();

    $ci = &get_instance();
    $invoice = $ci->load->model_temp('Invoice', true);

    // set all completed invoices
    $completed = array();
    foreach ($succeeded as $invoice_id)
    {
      $completed[$invoice_id] = true;
    }

    // set all invoices with payment transaction ids (may overlap with
    // $succeeded)
    foreach ($paid as $payment_method_id => $payment_transaction_id)
    {
      if (isset($invoices[$payment_method_id]))
      {
        foreach ($invoices[$payment_method_id] as $invoice_id)
        {
          // if the payment method id was paid, the element value will
          // be the transaction id where the payment was processed
          $completed[$invoice_id] = $payment_transaction_id;
        }

      }

    }

    // update invoices
    foreach ($completed as $invoice_id => $payment_transaction_id)
    {
      if ((!empty($invoice_id)) && (!empty($payment_transaction_id)))
      {
        $payment_transaction_id = ($payment_transaction_id === true) ? null : $payment_transaction_id;

        $invoice->read($invoice_id);
        $invoice->setModified();
        $invoice->action |= Invoice::$_ACTION['rel_system'];
        $invoice->status = self::$_STATUS['completed'];
        $invoice->payment_transaction_id = $payment_transaction_id;
        $invoice->save();
      }

    }

  }

  /**
   * re-order payment method ids
   *
   * Reorder payment method ids so that the default payment method is
   * first, followed by values ascending or descending.  Sort ascending
   * if $order == true.
   *
   * @param integer
   * @param array
   * @param bool
   * @return array
   */
  private static function reorderPaymentMethods($user_id, $payment_amounts, $order = true)
  {
    $default_payment_method_id = self::paymentMethodId($user_id);

    // take out non-numeric elements and replace them after sorting
    $temp_elements = array();
    foreach ($payment_amounts as $key => $value)
    {
      if (!is_numeric($key))
      {
        $temp_elements[$key] = $value;
        unset($payment_amounts[$key]);
      }

    }

    if (array_key_exists($default_payment_method_id, $payment_amounts))
    {
      $temp = $payment_amounts[$default_payment_method_id];
      unset($payment_amounts[$default_payment_method_id]);

      if ($order)
      {
        arsort($payment_amounts);
      }
      else
      {
        asort($payment_amounts);
      }

      $payment_amounts[$default_payment_method_id] = $temp;
      $payment_amounts = array_reverse($payment_amounts, true);
    }
    else
    {
      if ($order)
      {
        asort($payment_amounts);
      }
      else
      {
        arsort($payment_amounts);
      }

    }

    // replace non-numeric elements
    foreach ($temp_elements as $key => $value)
    {
      $payment_amounts[$key] = $value;
    }

    return $payment_amounts;
  }

  /**
   * re-order payment methods in an xroutes array
   *
   * Sort payment methods in $xroutes so that the default payment method
   * is first.
   *
   * @param array
   * @return array
   */
  private static function reorderXRoutePaymentMethods($xroute)
  {
    foreach ($xroute as $source_user_id => $source_projects)
    {
      foreach ($source_projects as $source_project_id => $target_users)
      {
        foreach ($target_users as $target_user_id => $target_projects)
        {
          foreach ($target_projects as $target_project_id => $payment_methods)
          {
            $xroute[$source_user_id][$source_project_id][$target_user_id][$target_project_id] = self::reorderPaymentMethods($source_user_id, $payment_methods);
          }

        }

      }

    }

    return $xroute;
  }

  /**
   * re-order payment methods in a charges array
   *
   * Sort payment methods in $xroutes so that the default payment method
   * is first.
   *
   * @param array
   * @return array
   */
  private static function reorderChargesPaymentMethods($charges)
  {
    foreach ($charges as $user_id => $payment_methods)
    {
      $charges[$user_id] = self::reorderPaymentMethods($user_id, $charges[$user_id]);
    }

    return $charges;
  }

}
