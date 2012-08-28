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
    $this->_ci->load->library('beanstream');

    $this->_user = $this->_ci->load->model_temp('HTW_User', true);
    $this->_payment_method = $this->_ci->load->model_temp('PaymentMethod', true);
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
    $data['method'] = $payment_method->cardType() . " ending in " . $payment_method->identifier;
    $data['currency'] = $currency;
    $data['invoice_id'] = $invoice_id;
    $data['note'] = $note;
    $data['user_fullname'] = trim($this->_user->first_name.' '.$this->_user->last_name);

    // Get Project Details
    $invoice = $this->_ci->load->model_temp('invoice', true);
    $invoice->read($invoice_id);

    $freelancer = $this->_ci->load->model_temp('htw_user', true);
    $freelancer->read($invoice->secondary_user_id);
    $data['freelancer_name'] = $freelancer->user_name;
    $data['freelancer_fullname'] = trim($freelancer->first_name.' '.$freelancer->last_name);

    $systemProject = $this->_ci->load->model_temp('SystemProject', true);
    $systemProject->read($invoice->project_id);
    $project = $systemProject->project_factory();

    if(!empty($project) &&  $project->exists())
    {
      // Freelance Job or Assignment
      if($systemProject->project_type == 3 || $systemProject->project_type == 101)
      {
        // Freelance Job
        if($systemProject->project_type == 3)
        {
          $data['project_url'] = createFreelanceJobURL($project);
        }
        else // Assignment
        {
          $data['project_url'] = site_url('freelance/assignments/view/'.$systemProject->project_job_id);
        }

        $data['project_title'] = $project->title;
      }
      else // Contests
      {
        $data['project_title'] = $project->name;
        $data['project_url'] = createProjectURL($project);
      }
    }

    $data['user'] = new stdClass;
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
      $this->_payment_method_id = self::paymentMethodId($user_id, $payment_method);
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

    // add preRatio to $note if in status
    if ($payment_method->status == PaymentMethod::$_STATUSES['preRatio'])
    {
      $note = (empty($note)) ? '' : $note . '; ';
      $note .= 'payment method is in status preRatio (half of ratio verification failed): payment method was not charged';
    }

    $beanstream = $this->_ci->beanstream;

    $data['user_name'] = $this->_user->user_name;
    $data['amount'] = $amount;
    $identifier = empty($beanstream->error_card_identifier) ? $payment_method->identifier : $beanstream->error_card_identifier;
    $cardType = empty($beanstream->error_card_type) ? $payment_method->cardType() : $beanstream->error_card_type;
    $data['method'] = $cardType . " ending in " . $identifier;
    $data['currency'] = $currency;
    $data['invoice_id'] = $invoice_id;
    $data['note'] = $note;

    $invoice = $this->_ci->load->model_temp('invoice', true);
    $invoice->read($invoice_id);

    $systemProject = $this->_ci->load->model_temp('SystemProject', true);
    $systemProject->read($invoice->project_id);
    $project = $systemProject->project_factory();

    if(!empty($project) && $project->exists())
    {
      if($systemProject->project_type == 3 || $systemProject->project_type == 101)
      {
        if($systemProject->project_type == 3)
        {
          $data['project_url'] = createFreelanceJobURL($project);
        }
        else
        {
          $data['project_url'] = site_url('freelance/assignments/view/'.$systemProject->project_job_id);
        }

        $data['project_title'] = $project->title;
      }
      else
      {
        $data['project_title'] = $project->name;
        $data['project_url'] = createProjectURL($project);
      }
    }

    $data['beanstream_error_id'] = $beanstream->error_id;
    $data['beanstream_error_messages'] = $beanstream->error_messages;

    $data['user'] = new stdClass;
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
