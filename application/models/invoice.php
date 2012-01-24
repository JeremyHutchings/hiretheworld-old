<?php
/**
 * the invoice model
 *
 * Stores invoices by user and project id.
 *
 * Requires the ledger model to be loaded.
 *
 * @package Application
 * @subpackage Models
 */
class Invoice extends BaseModel
{
  // db attributes;
  /** @var integer invoice id */
  var $id;
  /** @var datetime creation time of invoice */
  var $modified;
  /** @var integer user account this invoice applies to */
  var $user_id;
  /** @var integer system project sub-account this invoice applies to */
  var $project_id;
  /** @var integer action description */
  var $action;
  /** @var string */
  var $note;
  /** @var float amount to freelancer */
  var $amt_freelancer;
  /** @var float amount to freelancer */
  var $amt_htw;
  /** @var float amount to freelancer */
  var $amt_tax;
  /** @var float amount to freelancer */
  var $amt_total;
  /** @var integer status of invoice (follows ledger transaction status) */
  var $status;

  // Any NON-DB Attribute MUST start with _
  var $_table;

  // action that created the invoice
  // - bit positions (0..6 are subsystem-defined):
  //   0  - escrow
  //   1  - payment
  //   2  -
  //   3  -
  //   4  -
  //   5  -
  //   6  -
  //   7  - final payment
  //   8  - freelancer initiated
  //   9  - employer initiated
  //   A  - system initiated
  //   B  -
  //   CF - subsystem enumeration:
  //        - 1: contest
  //        - 2: freelance
  static $_ACTION = array(
    'undefined'     => 0x0000,  // unknown reason for the invoice
    'fr_f_escrow'   => 0x2101,  // freelancer created escrow request
    'fr_f_payment'  => 0x2102,  // freelancer created payment request
    'fr_e_escrow'   => 0x2201,  // employer initiated escrow funding
    'fr_e payment'  => 0x2202,  // employer initiated payment
    'fr_final'      => 0x2282,  // final payment
  );

  public function __construct()
  {
    parent::__construct();
    $this->_table = 'invoices';
  }

  /**
   * utility method to set the 'modified' field
   *
   * Return date string for 'now'.
   *
   * @return string
   */
  public function setModified()
  {
    $this->modified = date('Y-m-d H:i:s');
    return $this->modified;
  }

  /**
   * populate the amt_* fields from assignment model and amount
   *
   * Break down a raw amount into escrow, fee, and taxes.  If $autoset
   * is true, also set other fields from the assignment object.
   *
   * @param object
   * @param double
   * @parm bool
   */
  public function setRawAmount($assignment, $raw_amount, $autoset = true)
  {
    // split raw amount into:
    // - amount for htw
    // - amount that goes into escrow
    // - tax
    $raw_amount = Ledger::roundExternal($raw_amount);
    $htw_percentage = $assignment->feeRate();
    $tax_rate = $assignment->taxRate();

    $htw_amount = Ledger::roundExternal($htw_percentage * $raw_amount);
    $escrow_amount = Ledger::roundExternal($raw_amount - $htw_amount);
    $tax = Ledger::roundExternal($htw_amount * $tax_rate);
    $total_amount = Ledger::roundExternal($htw_amount + $escrow_amount + $tax);

    $this->amt_freelancer = $escrow_amount;
    $this->amt_htw = $htw_amount;
    $this->amt_tax = $tax;
    $this->amt_total = $total_amount;

    if ($autoset)
    {
      $this->setModified();

      $this->user_id = $this->assignment->client()->id;
      $this->project_id = $this->assignment->project_get_project_id();
    }

  }

  /**
   * populate the amt_* fields from assignment model and amount
   *
   * Break down a total amount into escrow, fee, and taxes.  If $autoset
   * is true, also set other fields from the assignment object.
   *
   * @param object
   * @param double
   * @parm bool
   */
  public function setTotalAmount($assignment, $total_amount, $autoset = true)
  {
    $htw_percentage = $assignment->feeRate();
    $tax_rate = $assignment->taxRate();

    $raw_amount = $total_amount / (1 + ($tax_rate * $htw_percentage));
    return $this->setRawAmount($assignment, $raw_amount, $autoset);
  }

  /**
   * set status and modified at the same time
   */
  public function setStatus($status)
  {
    $this->setModified();
    $this->status = $status;
  }

  /**
   * get the raw total amount (total before taxes)
   */
  public function rawTotal()
  {
    if (empty($this->amt_total))
    {
      return $this->amt_freelancer + $this->amt_htw;
    }
    else
    {
      return $this->amt_total - $this->amt_tax;
    }

  }

  /**
   * invoice is an internal model: no need to validate
   */
  public function validateChild()
  {
    return true;
  }

}