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
  var $created;
  /** @var datetime modification time of invoice */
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
  /** @var integer id of corresponding payment record */
  var $payment_id;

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
  //   6  - disputed
  //   7  - final payment
  //   8  - freelancer initiated
  //   9  - employer initiated
  //   A  - system initiated
  //   B  -
  //   CF - subsystem enumeration:
  //        - 1: contest
  //        - 2: freelance
  static $_ACTION = array(
    'undefined'       => 0x0000,  // unknown reason for the invoice

    // subsystem constants
    'subsystem_dc'      => 0x1000,  // design contests
    'subsystem_fr'      => 0x2000,  // freelance

    // relationship constants
    'rel_freelancer'    => 0x0100,  // freelancer
    'rel_employer'      => 0x0200,  // employer
    'rel_system'        => 0x0400,  // system

    // freelance separated constants
    'fr_escrow'         => 0x0001,  // escrow
    'fr_payment'        => 0x0002,  // payment
    'fr_disputed'       => 0x0040,  // disputed payment requests
    'fr_final'          => 0x0080,  // final - should be used with payment

    // freelance combined constants
    'fr_f_escrow'       => 0x2101,  // freelancer created escrow request
    'fr_f_payment'      => 0x2102,  // freelancer created payment request
    'fr_e_escrow'       => 0x2201,  // employer initiated escrow funding
    'fr_e payment'      => 0x2202,  // employer initiated payment
    'fr_final_payment'  => 0x2282,  // final payment
  );

  /**
   * standard constructor
   */
  public function __construct()
  {
    parent::__construct();
    $this->_table = 'invoices';
  }

  /**
   * override save method
   *
   * If there the status is complete, and the payment_id field is null,
   * create a new payment record
   */
  public function save()
  {
    if (($this->status == Ledger::$_STATUS['completed']) && is_null($this->payment_id))
    {
      $ci = &get_instance();

      $payment = $ci->load->model_temp('payment', true);
      $systemProject = $ci->load->model_temp('SystemProject');

      if ($this->isAction('fr_payment'))
      {
        // per-invoice payments
        $assignment = $systemProject->project_factory($this->project_id);

        $payment->clear();
        $payment->source_id = $assignment->id;
        $payment->site = config_item('sites')->freelance;
        $payment->amount = $this->rawTotal();
        $payment->date = $this->created;
        $payment->type = payment::$_TYPES['assignment'];
        $payment->note = 'freelance released payments';
        $payment->funded = 1;

        $payment->save();

        // force funded
        $payment->funded = 1;
        $payment->save();

        $this->payment_id = $payment->id;
        $assignment = null;
      }

      // free memory because we're running in a loop
      $systemProject = null;
      $payment = null;
    }

    return parent::save();
  }

  /**
   * returns true if action is a constant
   *
   * @param string
   * @return bool
   */
  public function isAction($type)
  {
    if (isset(self::$_ACTION[$type]))
    {
      return (($this->action & self::$_ACTION[$type]) == self::$_ACTION[$type]);
    }

    return false;
  }

  /**
   * utility method to set the 'created' field
   *
   * Return date string for the creation time.
   *
   * @return string
   */
  public function setCreated()
  {
    $this->created = (empty($this->created)) ? date('Y-m-d H:i:s') : $this->created;
    return $this->created;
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
      $this->setCreated();
      $this->setModified();

      $this->user_id = $assignment->client()->id;
      $this->project_id = $assignment->project_get_project_id();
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
   * get a list of all invoices for a project
   *
   * @param integer project id
   * @param bool
   * @return array
   */
  public static function projectInvoices($project_id, $order_by_date = true)
  {
    $self = new self;
    $ci = &get_instance();

    $ci->db->where('project_id', $project_id);

    if ($order_by_date)
    {
      $ci->db->order_by('modified DESC, created DESC');
    }

    return $ci->db->get($self->_table)->result();
  }

  /**
   * get associated transaction id
   *
   * For proposed transactions, get associated transaction id.  Else
   * return false.
   *
   * @return mixed false|integer
   */
  public function proposedTransactionId()
  {
    if ($this->status == Ledger::$_STATUS['proposed'])
    {
      $transaction_ids = Ledger::listTransactionIds(false, false, false, Ledger::$_STATUS['proposed'], null, false, $this->id);
      return ($transaction_ids === false) ? false : key($transaction_ids);
    }

    return false;
  }

  /**
   * get final invoice for project_id
   *
   * Return final invoice object or null if the final invoice doesn't
   * exist.
   *
   * @param integer
   * @return object|null
   */
  public static function finalInvoice($project_id)
  {
    $ci = &get_instance();
    $self = $ci->load->model_temp('Invoice', true);

    $ci->db->where('project_id', $project_id)->where('(action & ' . self::$_ACTION['fr_final'] . ') > 0');

    $result = $ci->db->get($self->_table)->result();
    if (count($result))
    {
      $self->load($result[0]);
      return $self;
    }

    return null;
  }

  /**
   * get list of invoice ids from transaction ids
   *
   * @param array
   * @return array
   */
  public static function transactionInvoices($transaction_ids)
  {
    // get list of transaction ids
    $pairs = Ledger::listTransactionPairs($transaction_ids);
    if ($pairs === false)
    {
      return array();
    }

    // pull out list of invoice ids, ignoring null
    $invoice_ids = array();
    foreach ($pairs as $pair)
    {
      $invoice_id = $pair[0]->invoice_id;
      if (is_null($invoice_id))
      {
        continue;
      }

      $invoice_ids[$invoice_id] = $invoice_id;
    }

    return $invoice_ids;
  }

  /**
   * complete transactions provided by transaction ids
   *
   * @param array
   */
  public static function completeByTransactionId($transaction_ids)
  {
    $self = new self;

    $invoice_ids = self::transactionInvoices($transaction_ids);
    foreach ($invoice_ids as $invoice_id)
    {
      if ($self->read($invoice_id))
      {
        $self->setStatus(Ledger::$_STATUS['completed']);
        $self->action |= self::$_ACTION['rel_system'];
        $self->save();
      }

    }

  }

  /**
   * cancel transactions provided by transaction ids
   *
   * @param array
   */
  public static function cancelByTransactionId($transaction_ids)
  {
    $self = new self;

    $invoice_ids = self::transactionInvoices($transaction_ids);
    foreach ($invoice_ids as $invoice_id)
    {
      if ($self->read($invoice_id))
      {
        $self->setStatus(Ledger::$_STATUS['cancelled']);
        $self->action |= self::$_ACTION['rel_system'];
        $self->save();
      }

    }

  }

  /**
   * update invoices in pending
   *
   * Go through all invoices in the pending state and compare states
   * with invoice lines in the ledger.  If the ledger does NOT contain
   * any lines in the pending state that are NOT cancelled, completed,
   * or reversed, then the invoice should be marked as completed.
   */
  public static function refreshPending()
  {
    $self = new self;

    $ci = &get_instance();
    $invoices = $ci->db->where('status', Ledger::$_STATUS['pending'])->get($self->_table)->result();
    foreach ($invoices as $invoice)
    {
      $transaction_ids = Ledger::listTransactionIds(false, false, false, Ledger::$_STATUS['pending'], null, false, $invoice->id, false, Ledger::$_ATTR['cancelled'] | Ledger::$_ATTR['completed'] | Ledger::$_ATTR['reversed']);

      // no pending transactions means that the pending transaction is completed
      if ($transaction_ids === false)
      {
        if ($self->read($invoice->id))
        {
          $self->setStatus(Ledger::$_STATUS['completed']);
          $self->save();
        }

      }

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