<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * emails for ledger
 *
 * This really should go into a library of emails, but is put here for
 * now because an email library doesn't currently exist.
 *
 * Handles sending mail to payments@hiretheworld.com OR
 * htw.payments@mailinator.com if not on production.  External payment
 * methods never get emails.
 *
 * Extends Ledger so that we can access ledger protected methods without
 * making those methods public (for now).
 */

class Ledger_email extends Ledger
{
  protected $_ci;
  protected $_user;

  public function __construct()
  {
    parent::__construct();

    $this->_ci = &get_instance();

    $this->_ci->load->helper('email');

    $this->_user = $this->_ci->load->model_temp('HTW_User', true);
    $this->_payment_method = $this->load->model_temp('PaymentMethod', true);
  }

  /**
   * get target email address
   *
   * @return string
   */
  protected function email_address_payment()
  {
    return (ENVIRONMENT == 'production') ? 'payments@hiretheworld.com' : 'htw.payments@mailinator.com';
  }

  /**
   * general success email
   *
   * same parameter set as Ledger::fundUser
   */
  public function success($amount, $user_id, $payment_method = true, $currency = null, $note = null, $invoice_id = null, $parent_id = null)
  {
    if (defined('CIUnit_Version'))
    {
      return;
    }

    if (empty($amount) || (empty($user_id)))
    {
      return;
    }

    $this->_user->read($user_id);
    $payment_method = self::paymentMethodId($user_id, $payment_method);
    $currency = self::currency($currency);

    $this->_payment_method->read($payment_method);
    $payment_method = $this->_payment_method;

    // don't send emails for external payment methods because they never
    // get charged by the ledger
    if ($payment_method->external)
    {
      return;
    }

    $data['user_name'] = $this->_user->user_name;
    $data['amount'] = $amount;
    $data['method'] = $payment_method->cardType();
    $data['currency'] = $currency;
    $data['invoice_id'] = $invoice_id;
    $data['note'] = $note;

    $data['user']->email_address = $this->email_address_payment();
    $data['subject'] = 'user funding accepted (contests/escrow)';
    $data['view'] = 'emails/admin/funduser-success';
    $data['email_type'] = 102;
    sendEmail($data);
  }

  /**
   * general failure email
   *
   * same parameter set as Ledger::fundUser
   */
  public function failure($amount, $user_id, $payment_method = true, $currency = null, $note = null, $invoice_id = null, $parent_id = null)
  {
    if (defined('CIUnit_Version'))
    {
      return;
    }

    if (empty($amount) || (empty($user_id)))
    {
      return;
    }

    $this->_user->read($user_id);
    $payment_method = self::paymentMethodId($user_id, $payment_method);
    $currency = self::currency($currency);

    $this->_payment_method->read($payment_method);
    $payment_method = $this->_payment_method;

    // don't send emails for external payment methods because they never
    // get charged by the ledger
    if ($payment_method->external)
    {
      return;
    }

    $data['user_name'] = $this->_user->user_name;
    $data['amount'] = $amount;

    $data['method'] = $payment_method->cardType();

    $data['currency'] = $currency;
    $data['invoice_id'] = $invoice_id;
    $data['note'] = $note;

    $data['user']->email_address = $this->email_address_payment();
    $data['subject'] = 'ledger funduser failed';
    $data['view'] = 'emails/admin/funduser-fail';
    $data['email_type'] = 103;
    sendEmail($data);
  }

  /**
   * funding recorded email
   *
   * same parameter set as Ledger::fundUser
   */
  public function fundingRecorded($amount, $user_id, $payment_method = true, $currency = null, $note = null, $invoice_id = null, $parent_id = null)
  {
    if (defined('CIUnit_Version'))
    {
      return;
    }

    if (empty($amount) || (empty($user_id)))
    {
      return;
    }

    $this->_user->read($user_id);
    $payment_method = self::paymentMethodId($user_id, $payment_method);
    $currency = self::currency($currency);

    $this->_payment_method->read($payment_method);
    $payment_method = $this->_payment_method;

    $data['user_name'] = $this->_user->user_name;
    $data['amount'] = $amount;
    $data['method'] = $payment_method->cardType();
    $data['currency'] = $currency;
    $data['invoice_id'] = $invoice_id;
    $data['note'] = $note;

    $data['user']->email_address = $this->email_address_payment();
    $data['subject'] = 'funding recorded';
    $data['view'] = 'emails/admin/funding-recorded';
    $data['email_type'] = 104;
    sendEmail($data);
  }

}
