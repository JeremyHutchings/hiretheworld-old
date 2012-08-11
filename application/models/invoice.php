<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the invoice model
 *
 * Stores invoices by user and project id.
 *
 * Requires the ledger model and operation library to be loaded.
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
  /** @var integer source user account this invoice applies to */
  var $user_id;
  /** @var integer origin user account this invoice comes from */
  var $origin_user_id;
  /** @var integer secondary user account this invoice applies to */
  var $secondary_user_id;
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
  /** @var float project transfer subtotal */
  var $prj_subtotal;
  /** @var float project transfer total */
  var $prj_total;
  /** @var integer status of invoice (follows ledger transaction status) */
  var $status;
  /** @var integer id of associated ledger row containing payment */
  var $payment_transaction_id;
  /** @var integer id of corresponding payment record */
  var $payment_id;
  /** @var datetime when to process if it is a delayed invoice */
  var $trigger_date;
  /** @var integer parent invoice id */
  var $parent_invoice;

  // Any NON-DB Attribute MUST start with _
  var $_table;

  // action that created the invoice
  // - bit positions (0..6 are subsystem-defined):
  //   0  - fr.escrow, dc.payment, payment.parts, system.default
  //   1  - fr.payment, payment.temp, system.htwcredit
  //   2  - system.htwdiscount
  //   3  -
  //   4  -
  //   5  -
  //   6  -
  //   7  -
  //   8  - system.refund type
  //   9  - system.refund type
  //   A  - system.refund type
  //   B  - system.refund type
  //   C  - unverified
  //   D  - unverified cleared
  //   E  - direct payment
  //   F  - failed
  //   0  - disputed
  //   1  - dispute resolved
  //   2  - final payment
  //   3  - final payment released
  //   4  - freelancer initiated
  //   5  - employer initiated
  //   6  - system initiated
  //   7  -
  //   8E - subsystem enumeration:
  //        - 1 : contest
  //        - 2 : freelance
  //        - 7e: payments
  //        - 7f: withdrawals
  static $_ACTION = array(
    'undefined'               => 0x00000000,  // unknown reason for the invoice

    'enumeration_mask'        => 0x7f000000,  // enumeration mask

    // subsystem constants
    'subsystem_dc'            => 0x01000000,  // design contests
    'subsystem_fr'            => 0x02000000,  // freelance
    'subsystem_referral'      => 0x7c000000,  // referrals
    'subsystem_system'        => 0x7d000000,  // system transfers (includes manual transactions by admin)
    'subsystem_payment'       => 0x7e000000,  // payments
    'subsystem_withdrawal'    => 0x7f000000,  // withdrawals

    // relationship constants
    'rel_freelancer'          => 0x00100000,  // freelancer
    'rel_employer'            => 0x00200000,  // employer
    'rel_system'              => 0x00400000,  // system

    // flags
    'flag_unverified'         => 0x00001000,  // an unverified payment method was used to fund this invoice
    'flag_unverified_cleared' => 0x00002000,  // 'cleared' counterpart to flag_unverified
    'flag_direct_payment'     => 0x00004000,  // direct payment (vs. queued)
    'flag_fail'               => 0x00008000,  // invoice failed
    'flag_disputed'           => 0x00010000,  // disputed payment requests
    'flag_resolved'           => 0x00020000,  // dispute resolved
    'flag_final'              => 0x00040000,  // final payment
    'flag_final_released'     => 0x00080000,  // final payment released


    // freelance separated constants
    'fr_escrow'               => 0x00000001,  // escrow
    'fr_payment'              => 0x00000002,  // payment
    'fr_posting'              => 0x00000004,  // job posting
    'fr_autobill'             => 0x00000008,  // autobill
    'fr_autobill_review'      => 0x00000010,  // auto bill invoice in review period
    'fr_autobill_locked'      => 0x00000020,  // auto bill paid to the freelancer
    'fr_autobill_overtime'    => 0x00000040,  // invoice is for autobilled overtime

    // freelance combined constants
    'fr_f_escrow'             => 0x02100001,  // freelancer created escrow request
    'fr_f_payment'            => 0x02100002,  // freelancer created payment request
    'fr_e_escrow'             => 0x02200001,  // employer initiated escrow funding
    'fr_e_payment'            => 0x02200002,  // employer initiated payment
    'fr_final_payment'        => 0x02240002,  // final payment
    'fr_final_released'       => 0x02280002,
    'fr_posting_payment'      => 0x02200004,
    'fr_autobill_in_review'   => 0x02400018,  // system autobill pending
    'fr_autobill_paid'        => 0x02400028,  // system autobill released
    'fr_autobill_ot_in_review'=> 0x02400058,  // system autobill pending

    // design contest constants
    'dc_payment'              => 0x00000001,
    'dc_e_payment'            => 0x01200001,
    'dc_final_released'       => 0x01480000,
    'dc_final_pending'        => 0x01440000,

    // payment separated constants
    'pay_parts'               => 0x00000001,  // payment parts used for ratio verification
    'pay_temp'                => 0x00000002,  // temporary invoice generated during ratio verification

    // system separated constants
    'sys_default'             => 0x00000001,
    'sys_htwcredit'           => 0x00000002,
    'sys_htwdiscount'         => 0x00000004,
    'sys_refund'              => 0x00000008,
    'sys_refund_dc'           => 0x00000100,
    'sys_refund_fr'           => 0x00000200,

    // referral separated constants
    'referral_payment'        => 0x00000001,

    // Charge PM but failed to start project
    'pay_resume'              => 0X7e440001,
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
   * If the status is complete, and the payment_id field is null, create
   * a new payment record
   */
  public function save()
  {
    if
    (
      ($this->status == Ledger::$_STATUS['completed']) &&
      is_null($this->payment_id) &&
      (!$this->isAction('subsystem_withdrawal')) &&
      ((!$this->isAction('flag_final')) || $this->isAction('flag_final_released'))
    )
    {
      $ci = &get_instance();

      $payment = $ci->load->model_temp('payment', true);
      $systemProject = $ci->load->model_temp('SystemProject');

      if
      (
        $this->isAction('fr_payment') ||
        ($this->isAction('fr_escrow') && $this->isAction('flag_final_released'))
      )
      {
        // per-invoice payments
        $assignment = $systemProject->project_factory($this->project_id);

        if (!empty($assignment))
        {
          $payment->clear();
          $payment->source_id = $assignment->id;
          $payment->site = config_item('sites')->freelance;
          $payment->amount = $this->rawTotal();
          $payment->date = $this->created;
          $payment->type = payment::$_TYPES['assignment'];
          $payment->note = 'freelance released payments';
          $payment->funded = 1;
          $payment->in_ledger = 1;

          $payment->save();

          // force funded
          $payment->funded = 1;
          $payment->save();

          $this->payment_id = $payment->id;
          $assignment = null;
        }

      }

      // free memory because we're running in a loop
      $systemProject = null;
      $payment = null;
    }

    return parent::save();
  }

  /**
   * read the ratio verification temporary invoice for
   * $payment_method_id
   *
   * Only read invoices that are not currently failed.
   *
   * @param integer
   * @return object|false
   */
  public function readRatioTemp($payment_method_id)
  {
    $this->clear();

    $ci = &get_instance();

    $payment_method = $ci->load->model_temp('paymentmethod', true);
    $payment_method->read($payment_method_id);
    if (!$payment_method->exists())
    {
      return false;
    }

    // need to join into the ledger to get payment method id
    $data = $ci->db->select('invoices.*')->from($this->_table)->join('ledger', 'invoices.payment_transaction_id=ledger.transaction_id')->where('(invoices.action & ' . (self::$_ACTION['enumeration_mask'] | self::$_ACTION['pay_temp']) . ')=', self::$_ACTION['subsystem_payment'] | self::$_ACTION['pay_temp'])->where('ledger.payment_method_id', $payment_method_id)->get()->result();

    if (count($data))
    {
      $this->load($data[0]);
      return $this;
    }

    return false;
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
      $enumeration = $this->action & self::$_ACTION['enumeration_mask'];
      $action = $this->action & ~self::$_ACTION['enumeration_mask'];

      $action_enum = self::$_ACTION[$type] & self::$_ACTION['enumeration_mask'];
      $action_bits = self::$_ACTION[$type] & ~self::$_ACTION['enumeration_mask'];

      return ($enumeration == $action_enum) || ((($action & $action_bits) == $action_bits) && $action_bits);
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
    $this->created = (empty($this->created)) ? dbtime() : $this->created;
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
    $ci = &get_instance();
    $this->modified = dbtime();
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
    $ci = &get_instance();
    $ci->load->library('operation');
    $amounts = $ci->operation->rawFRAmountParts($assignment, $raw_amount);

    $this->amt_freelancer = $amounts->freelancer;
    $this->amt_htw = $amounts->htw;
    $this->amt_tax = $amounts->tax;
    $this->amt_total = $amounts->total;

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
    $ci = &get_instance();
    $ci->load->library('operation');
    $amounts = $ci->operation->totalFRAmountParts($assignment, $total_amount);
    return $this->setRawAmount($assignment, $amounts->raw, $autoset);
  }

  /**
   * set status and modified at the same time
   *
   * @param integer|string
   * @param bool
   * @return integer
   */
  public function setStatus($status, $save = false)
  {
    $this->setModified();

    if (is_numeric($status))
    {
      $this->status = $status;
    }
    elseif (isset(Ledger::$_STATUS[$status]))
    {
      $this->status = Ledger::$_STATUS[$status];
    }

    if ($save)
    {
      $this->save();
    }

    return $this->status;
  }

  /**
   * set action and modified at the same time
   *
   * @param integer|string
   * @param bool
   * @return integer
   */
  public function setActionFlag($action, $save = false)
  {
    $this->setModified();

    if (is_numeric($action))
    {
      $this->action |= $action;
    }
    elseif (isset(self::$_ACTION[$action]))
    {
      $this->action |= self::$_ACTION[$action];
    }

    if ($save)
    {
      $this->save();
    }

    return $this->action;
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
   * populate with payment
   * (doesn't save)
   */
  public function payment($user_id, $amount, $transaction_id)
  {
    $this->setCreated();
    $this->setModified();

    $this->user_id = null;
    $this->secondary_user_id = $user_id;
    $this->project_id = null;
    $this->action = self::$_ACTION['subsystem_payment'] | self::$_ACTION['rel_system'];
    $this->note = 'Charge to payment method';

    $this->amt_freelancer = $amount;
    $this->amt_htw = 0;
    $this->amt_tax = 0;
    $this->amt_total = $amount;

    $this->status = Ledger::$_STATUS['external'];
    $this->payment_transaction_id = $transaction_id;
    $this->payment_id = 0;
  }

  /**
   * populate with withdrawal
   * (doesn't save)
   */
  public function withdrawal($user_id, $amt_user, $amt_htw = 0, $withdrawal_method_id = null)
  {
    $this->setCreated();
    $this->setModified();

    $this->user_id = $user_id;
    $this->secondary_user_id = null;
    $this->project_id = null;
    $this->action = self::$_ACTION['subsystem_withdrawal'];
    $this->note = 'withdrawal';

    $this->amt_freelancer = $amt_user;
    $this->amt_htw = $amt_htw;
    $this->amt_tax = 0;
    $this->amt_total = $amt_user + $amt_htw;

    $this->status = Ledger::$_STATUS['external'];
    $this->payment_id = $withdrawal_method_id;
  }

  /**
   * populate for system generated invoice
   * (doesn't save)
   *
   * If $type is null, use the 'default' type.  The Subsystem for system
   * invoices is subsystem_system.  If $amount is negative, $user_id
   * will be stored in $user_id, else stored in $secondary_user_id.
   * Status is explicitly set to be 'undefined'.
   *
   * Return immediately if $amount == 0.
   */
  public function systemInvoice($amount, $user_id, $project_id = null, $type = null, $note = null)
  {
    $amount = Ledger::roundExternal($amount);
    if (empty($amount))
    {
      return;
    }

    $this->clear();
    $this->setCreated();
    $this->setModified();

    $this->project_id = $project_id;
    $this->action = self::$_ACTION['subsystem_system'] | self::$_ACTION['rel_system'];
    $this->status = Ledger::$_STATUS['undefined'];

    $this->amt_freelancer = 0;
    $this->amt_htw = 0;
    $this->amt_tax = 0;

    $type_description = '';
    switch ($type)
    {
      case 2 :
      case 'credits' :
      case 'htwcredit' :
        $type_description = 'credit';
        $this->action |= self::$_ACTION['sys_htwcredit'];
        break;
      case 4 :
      case 'discounts' :
      case 'htwdiscount' :
        $type_description = 'discount';
        $this->action |= self::$_ACTION['sys_htwdiscount'];
        break;
      default :
        $type_description = 'cash';
        $this->action |= self::$_ACTION['sys_default'];
    }

    if ($amount < 0)
    {
      $this->user_id = $user_id;
      $this->amt_htw = abs($amount);
      $this->note = (!empty($note)) ? $note : "system-initiated $type_description transfer from user to system";
    }
    else
    {
      $this->secondary_user_id = $user_id;
      $this->amt_freelancer = $amount;
      $this->note = (!empty($note)) ? $note : "system-initiated $type_description transfer from system to user";
    }

    $this->amt_total = $this->amt_freelancer + $this->amt_htw + $this->amt_tax;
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
      $ci->db->order_by('modified DESC, created DESC, id DESC');
    }

    return $ci->db->get($self->_table)->result();
  }

  /**
   * get a list of all autobill invoices for a project
   * @param  integer  $project_id
   * @param  boolean $order_by_date
   * @return array
   */
  public static function projectAutobillInvoices($project_id, $order_by_date = true)
  {
    $self = new self;
    $ci = &get_instance();
    $ci->db->where('project_id', $project_id);
    $ci->db->where('(action & 0x7F400008) = 0x02400008');

    if ($order_by_date)
    {
      $ci->db->order_by('modified DESC, created DESC, id DESC');
    }

    return $ci->db->get($self->_table)->result();
  }

  /**
   * get total temp invoices in invoices_id
   *
   * So far, all the temporary invoices we're interested in have the
   * user_id in the secondary_user_id field (March 15, 2012).
   *
   * Return an object in amountParts format.
   *
   * @param integer
   * @param array
   * @return object
   */
  public static function totalTempInvoices($user_id, $invoice_ids = null)
  {
    $self = new self;
    $ci = &get_instance();

    if (is_numeric($invoice_ids))
    {
      $invoice_ids = array($invoice_ids);
    }

    if ((!empty($invoice_ids)) && is_array($invoice_ids))
    {
      $ci->db->where_in('id', $invoice_ids);
    }

    $ci->db->where('secondary_user_id', $user_id);

    $mask = self::$_ACTION['enumeration_mask'] | self::$_ACTION['pay_temp'] | self::$_ACTION['flag_fail'];
    $ci->db->where("(action & $mask) =", self::$_ACTION['subsystem_payment'] | self::$_ACTION['pay_temp']);

    $ci->db->select_sum('amt_htw');
    $ci->db->select_sum('amt_freelancer');
    $ci->db->select_sum('amt_tax');
    $ci->db->select_sum('amt_total');

    $row = $ci->db->get($self->_table)->row();
    if (empty($row) || is_null($row->amt_total))
    {
      $ci->load->library('operation');
      return $ci->operation->zeroAmountParts();
    }

    // build return object
    return
      (object)array(
        'htw' => Ledger::roundExternal($row->amt_htw),
        'freelancer' => Ledger::roundExternal($row->amt_freelancer),
        'tax' => Ledger::roundExternal($row->amt_tax),
        'total' => Ledger::roundExternal($row->amt_total),
        'raw' => Ledger::roundExternal($row->amt_htw + $row->amt_freelancer),
      );
  }

  /**
   * get total amount on unverified projects associated with invoices in
   * invoice_ids
   *
   * If $project_type is not null, filter by project_type id.
   *
   * Return an object in amountParts format.
   *
   * @param integer
   * @param array
   * @return object
   */
  public static function totalUnverifiedProjects($user_id, $project_type = null, $invoice_ids = null)
  {
    $self = new self;
    $ci = &get_instance();

    if (empty($user_id))
    {
      $ci->db->where('project_owner_id IS NOT NULL');
    }
    else
    {
      $ci->db->where('project_owner_id', $user_id);
    }

    if (!empty($project_type))
    {
      $ci->db->where('project_type', $project_type);
    }

    if (is_numeric($invoice_ids))
    {
      $invoice_ids = array($invoice_ids);
    }

    if ((!empty($invoice_ids)) && is_array($invoice_ids))
    {
      $ci->db->where_in('id', $invoice_ids);
    }

    $ci->db->join('projects', "projects.project_id = {$self->_table}.project_id");
    $ci->db->where('project_has_unverified_funds >', 0);

    $mask = self::$_ACTION['flag_fail'];
    $ci->db->where("(action & $mask) =", 0);

    $ci->db->select_sum('amt_htw');
    $ci->db->select_sum('amt_freelancer');
    $ci->db->select_sum('amt_tax');
    $ci->db->select_sum('amt_total');

    $row = $ci->db->get($self->_table)->row();
    if (empty($row) || is_null($row->amt_total))
    {
      $ci->load->library('operation');
      return $ci->operation->zeroAmountParts();
    }

    // build return object
    return
      (object)array(
        'htw' => Ledger::roundExternal($row->amt_htw),
        'freelancer' => Ledger::roundExternal($row->amt_freelancer),
        'tax' => Ledger::roundExternal($row->amt_tax),
        'total' => Ledger::roundExternal($row->amt_total),
        'raw' => Ledger::roundExternal($row->amt_htw + $row->amt_freelancer),
      );
  }

  /**
   * get the total of all queued invoices in invoice_ids
   *
   * Return an object in amountParts format.
   *
   * @param integer
   * @param array
   * @return object
   */
  public static function totalQueuedInvoices($user_id, $invoice_ids = null)
  {
    $self = new self;
    $ci = &get_instance();

    if (is_numeric($invoice_ids))
    {
      $invoice_ids = array($invoice_ids);
    }

    if ((!empty($invoice_ids)) && is_array($invoice_ids))
    {
      $ci->db->where_in('id', $invoice_ids);
    }

    $ci->db->where('secondary_user_id', $user_id);

    $mask = self::$_ACTION['flag_unverified'] | self::$_ACTION['flag_unverified_cleared'] | self::$_ACTION['flag_fail'];
    $ci->db->where("(action & $mask) =", self::$_ACTION['flag_unverified']);

    $ci->db->select_sum('amt_htw');
    $ci->db->select_sum('amt_freelancer');
    $ci->db->select_sum('amt_tax');
    $ci->db->select_sum('amt_total');

    $row = $ci->db->get($self->_table)->row();
    if (empty($row) || is_null($row->amt_total))
    {
      $ci->load->library('operation');
      return $ci->operation->zeroAmountParts();
    }

    // build return object
    return
      (object)array(
        'htw' => Ledger::roundExternal($row->amt_htw),
        'freelancer' => Ledger::roundExternal($row->amt_freelancer),
        'tax' => Ledger::roundExternal($row->amt_tax),
        'total' => Ledger::roundExternal($row->amt_total),
        'raw' => Ledger::roundExternal($row->amt_htw + $row->amt_freelancer),
      );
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
   * get associated payment method id
   *
   * This may not always return a payment method id if the payment
   * transaction id is not valid, or does not contain a payment method
   * id
   *
   * @return mixed interger|false
   */
  public function paymentMethodId()
  {
    if (empty($this->payment_transaction_id))
    {
      return false;
    }

    $ci = &get_instance();
    $row_1 = $ci->load->model_temp('Ledger', true);
    if ($row_1->readTransaction($this->payment_transaction_id) && (!empty($row_1->payment_method_id)))
    {
      return $row_1->payment_method_id;
    }

    $row_2 = $ci->load->model_temp('Ledger', true);
    if ($row_2->readTransaction($this->payment_transaction_id, false) && (!empty($row_2->payment_method_id)))
    {
      return $row_2->payment_method_id;
    }

    return false;
  }

  /**
   * create an object compatible with amountParts
   *
   * see Operation::rawFRAmountParts
   *
   * @return object
   */
  public function amountParts()
  {
    // build return object
    return
      (object)array(
        'htw' => Ledger::roundExternal($this->amt_htw),
        'freelancer' => Ledger::roundExternal($this->amt_freelancer),
        'tax' => Ledger::roundExternal($this->amt_tax),
        'total' => Ledger::roundExternal($this->amt_htw + $this->amt_tax + $this->amt_freelancer),
        'raw' => Ledger::roundExternal($this->amt_htw + $this->amt_freelancer),
      );
  }

  /**
   * nudge the invoice values to match the target value up to threshold
   *
   * $target is the total invoice amount.
   *
   * Order is amt_htw, amt_tax, amt_freelancer.  Amounts must not go
   * negative.  All amt_* fields must be set before calling this method.
   *
   * Granularity is in cents.
   *
   * Return the amount nudged by, or false on failure.
   *
   * @param float
   * @param float
   * @return float|false
   */
  public function nudge($target, $threshold = 0.01)
  {
    $diff = $target - $this->amt_total;
    return $this->nudgeDiff($diff, $threshold);
  }

  /**
   * nudge the invoice values by $diff
   *
   * See method nudge.
   *
   * @param float
   * @param float
   * @return float|false
   */
  public function nudgeDiff($diff, $threshold = 0.01)
  {
    // all internal working values in this method are in cents
    $threshold = (int)round($threshold * 100);
    $nudge_amount = (int)round($diff * 100);

    if ($nudge_amount == 0)
    {
      return 0;
    }
    elseif (abs($nudge_amount) > $threshold)
    {
      return false;
    }

    // pre-set nudge amounts
    $nudge_htw = (int)($nudge_amount / 3);
    $nudge_tax = $nudge_htw;
    $nudge_freelancer = $nudge_htw;

    $remainder = $nudge_amount - ($nudge_htw * 3);

    if ($remainder < 0)
    {
      if (($this->amt_htw > 0) && ($remainder < 0))
      {
        $nudge_htw -= 1;
        $remainder += 1;
      }

      if (($this->amt_tax > 0) && ($remainder < 0))
      {
        $nudge_tax -= 1;
        $remainder += 1;
      }

      if (($this->amt_freelancer > 0) && ($remainder < 0))
      {
        $nudge_freelancer += $remainder;
        $remainder = 0;
      }

    }
    elseif ($remainder > 0)
    {
      if (($this->amt_htw > 0) && ($remainder > 0))
      {
        $nudge_htw += 1;
        $remainder -= 1;
      }

      if (($this->amt_tax > 0) && ($remainder > 0))
      {
        $nudge_tax += 1;
        $remainder -= 1;
      }

      if (($this->amt_freelancer > 0) && ($remainder > 0))
      {
        $nudge_freelancer += $remainder;
        $remainder = 0;
      }

    }

    // convert working value in cents back to dollars
    $this->amt_htw = Ledger::roundExternal($this->amt_htw + ($nudge_htw / 100));
    $this->amt_tax = Ledger::roundExternal($this->amt_tax + ($nudge_tax / 100));
    $this->amt_freelancer = Ledger::roundExternal($this->amt_freelancer + ($nudge_freelancer / 100));

    $this->amt_total = Ledger::roundExternal($this->amt_htw + $this->amt_tax + $this->amt_freelancer);

    return Ledger::roundExternal($nudge_amount / 100);
  }

  /**
   * nudge an amount parts object to the invoice amount
   *
   * $ext_amount is the external amount we diff the internal amount on.
   * $partsObj is a standard object as returned by amountParts.  This is
   * passed by reference and will be nudged by the difference between
   * $ext_amount and $this->amt_total.
   *
   * Return the amount changed.
   *
   * @param float
   * @param object
   * @param float
   * @return float|false
   */
  public function nudgeAmountParts($ext_amount, &$partsObj, $threshold = 0.01)
  {
    $diff = $ext_amount - $this->amt_total;
    return $this->nudgeAmountPartsDiff($diff, $partsObj, $threshold);
  }

  /**
   * nudge an amount parts object by $diff
   *
   * see method nudgeAmountParts.
   *
   * @param float
   * @param object
   * @param float
   * @return float|false
   */
  public function nudgeAmountPartsDiff($diff, &$partsObj, $threshold = 0.01)
  {
    // all internal working values in this method are in cents
    $threshold = (int)round($threshold * 100);
    $nudge_amount = (int)round($diff * 100);

    if ($nudge_amount == 0)
    {
      return 0;
    }
    elseif (abs($nudge_amount) > $threshold)
    {
      return false;
    }

    // pre-set nudge amounts
    $nudge_htw = (int)($nudge_amount / 3);
    $nudge_tax = $nudge_htw;
    $nudge_freelancer = $nudge_htw;

    $remainder = $nudge_amount - ($nudge_htw * 3);

    if ($remainder < 0)
    {
      if (($partsObj->htw > 0) && ($remainder < 0))
      {
        $nudge_htw -= 1;
        $remainder += 1;
      }

      if (($partsObj->tax > 0) && ($remainder < 0))
      {
        $nudge_tax -= 1;
        $remainder += 1;
      }

      if (($partsObj->freelancer > 0) && ($remainder < 0))
      {
        $nudge_freelancer += $remainder;
        $remainder = 0;
      }

    }
    elseif ($remainder > 0)
    {
      if (($partsObj->htw > 0) && ($remainder > 0))
      {
        $nudge_htw += 1;
        $remainder -= 1;
      }

      if (($partsObj->tax > 0) && ($remainder > 0))
      {
        $nudge_tax += 1;
        $remainder -= 1;
      }

      if (($partsObj->freelancer > 0) && ($remainder > 0))
      {
        $nudge_freelancer += $remainder;
        $remainder = 0;
      }

    }

    // convert working value in cents back to dollars
    $partsObj->htw = Ledger::roundExternal($partsObj->htw + ($nudge_htw / 100));
    $partsObj->tax = Ledger::roundExternal($partsObj->tax + ($nudge_tax / 100));
    $partsObj->freelancer = Ledger::roundExternal($partsObj->freelancer + ($nudge_freelancer / 100));

    $partsObj->total = Ledger::roundExternal($partsObj->htw + $partsObj->tax + $partsObj->freelancer);
    $partsObj->raw = Ledger::roundExternal($partsObj->htw + $partsObj->freelancer);

    return Ledger::roundExternal($nudge_amount / 100);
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

    $ci->db->where('project_id', $project_id)->where('(action & ' . self::$_ACTION['flag_final'] . ') > 0')->where('(action & ' . self::$_ACTION['flag_fail'] . ') = 0');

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
        $self->setStatus('completed');
        $self->setActionFlag('rel_system');
        $self->save();
      }

    }

  }

  /**
   * cancel transactions provided by transaction ids
   *
   * This method should only be called on invoices that have NOT YET
   * been completed, or else kissmetrics will get confused.  Use
   * cancelByInvoiceId to manually cancel invoices and also create
   * balancing reversed invoices.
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
        $self->setStatus('cancelled');
        $self->setActionFlag('rel_system');
        $self->save();
      }
    }
  }

  /**
   * cancel all transactions attached to invoice_ids
   *
   * Read in transaction_ids to abstract out invoice cancellation.  Also
   * creates balancing reversed invoices for all invoices that are in
   * the completed status, for kissmetrics support.  Invoices that are
   * not in the completed status do not need to be reversed because
   * kissmetrics will not have picked them up.
   *
   * If $force is true, then create reversed invoices even if the
   * source invoice is not completed.
   *
   * If $balance is true, then also create balancing invoices.
   *
   * @param array
   * @param boolean
   */
  public static function cancelByInvoiceId($invoice_ids, $force = false, $balance = true)
  {
    if (empty($invoice_ids))
    {
      return;
    }

    $ci = &get_instance();
    $ci->load->model('ledger', 'ledger', true);

    $txids = Ledger::listTransactionIds(false, false, false, false, false, false, $invoice_ids);
    if (empty($txids) && (!$force))
    {
      return;
    }

    $count = Ledger::reverseTransactionIds($txids);
    if ($count || $force)
    {
      if ($balance)
      {
        // also create balancing reversed invoices
        $self = new self;
        foreach ($invoice_ids as $invoice_id)
        {
          // don't negate twice
          if ($self->readFirstRow(array('parent_invoice' => $invoice_id, '(status & ' . Ledger::$_STATUS['reversed'] . ') = ' => Ledger::$_STATUS['reversed'])))
          {
            continue;
          }

          if ($self->read($invoice_id) && ($force || ($self->status == Ledger::$_STATUS['completed'])))
          {
            $self->action |= self::$_ACTION['flag_fail'];
            $self->status |= Ledger::$_STATUS['reversed'];
            $self->parent_invoice = $self->id;
            $self->id = '(null)'; // create a new invoice record

            // negate all amount fields
            $fields = array('amt_freelancer', 'amt_htw', 'amt_tax', 'amt_total', 'prj_subtotal', 'prj_total');
            foreach ($fields as $field)
            {
              $self->$field *= -1;
            }

            $self->save();
          }

        }

      }

      // patch the invoices that were passed in
      if (empty($txids) && ($force))
      {
        $ci->db->query('UPDATE invoices AS I SET I.action = I.action | 0x00008000, I.status = 2 WHERE I.id IN ('. join(',', $invoice_ids) .')');
      }
      elseif (!empty($txids))
      {
        $ci->db->query('UPDATE ledger AS L INNER JOIN invoices AS I ON L.invoice_id = I.id SET I.action = I.action | 0x00008000, I.status = 2 WHERE L.transaction_id IN ('. join(',', $txids) .')');
      }

    }

  }

  /**
   * unfail ratio parts invoices for a payment method id
   *
   * @param integer
   */
  public static function unfailRatioInvoices($payment_method_id)
  {
    $ci = &get_instance();
    return
      $ci->db
        ->set('invoices.action', '(invoices.action & ~' . self::$_ACTION['flag_fail'] . ')', false)
        ->where('(invoices.action & ' . (self::$_ACTION['enumeration_mask'] | self::$_ACTION['pay_parts']) . ')=', self::$_ACTION['subsystem_payment'] | self::$_ACTION['pay_parts'])
        ->where('ledger.payment_method_id', $payment_method_id)
        ->update('(invoices INNER JOIN ledger ON invoices.payment_transaction_id=ledger.transaction_id)');
  }

  /**
   * update invoices in pending
   *
   * Go through all invoices in the pending state and compare states
   * with invoice lines in the ledger.  If the ledger does NOT contain
   * any lines in the pending state that are NOT cancelled, completed,
   * or reversed, then the invoice should be marked as completed.
   *
   * Even though the ledger model's completeTransfer function sets the
   * invoice status to completed if the associated payment method was
   * successfully charged, this method should be retained to handle
   * any unexpected cases.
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
          $self->setStatus('completed');
          $self->save();
        }

      }

    }

  }

  public function getBreakdown()
  {
    $ci = &get_instance();
    $ci->load->library('operation');
    return $ci->operation->invoiceBreakdown($this);
  }

  /**
   * Gets all of invoices that are attached to a user_id
   * conditions:
   *   invoices.user_id           = user_id
   *   invoices.secondary_user_id = user_id
   *
   * @param  Y-m-d H:i:s $start_date
   * @param  Y-m-d H:i:s $end_date
   * @return array
   */
  public static function userInvoices($user_id, $start_date, $end_date)
  {
    $ci = &get_instance();
    $flag_fr_escrow = self::$_ACTION['subsystem_fr'] |  self::$_ACTION['fr_escrow'];
    return $ci->db->where(array('( user_id = \'' . $user_id . '\' OR secondary_user_id = \'' . $user_id . '\' )' => NULL,'created <='=>$end_date, 'created >='=> $start_date))
                  ->where_in('status', array(Ledger::$_STATUS['completed'], Ledger::$_STATUS['undefined'], Ledger::$_STATUS['external']))
                  ->order_by('created desc, id desc')
                  ->get('invoices')->result();
  }

  /**
   * gets the escrow amount from the invoices of a project
   *
   * Return the raw (pre-tax) escrow value.
   *
   * @param integer
   * @return float
   */
  public static function getRawEscrowAmount($project_id, $status = null)
  {
    static $cache = array();
    $index = "_escrowamount_{$project_id}";
    if (isset($cache[$index]))
    {
      return $cache[$index];
    }

    $invoice = new self;

    $ci = &get_instance();
    $ci->load->model_only('Ledger');

    $status = (is_null($status)) ? Ledger::$_STATUS['completed'] : $status;

    $results = $ci->db->where('project_id', $project_id)->where('status', $status)->where('(action & ' . self::$_ACTION['enumeration_mask'] . ') = ' . self::$_ACTION['subsystem_fr'])->where('(action & ' . self::$_ACTION['flag_fail'] . ') = 0')->get($invoice->_table)->result();

    $acc = 0;
    foreach ($results as $row)
    {
      $invoice->load($row);

      if ($invoice->isAction('fr_escrow'))
      {
        $acc += $invoice->amt_htw + $invoice->amt_freelancer;
      }
      elseif ($invoice->isAction('fr_payment'))
      {
        $acc -= $invoice->prj_subtotal;
      }

    }

    // subtract out escrow amount
    $results = $ci->db->where('project_id', $project_id)->where('status', $status)->where('(action & ' . self::$_ACTION['enumeration_mask'] . ') = ' . self::$_ACTION['subsystem_system'])->where('(action & ' . self::$_ACTION['flag_fail'] . ') = 0')->get($invoice->_table)->result();

    foreach ($results as $row)
    {
      $invoice->load($row);

      if ($invoice->isAction('sys_refund'))
      {
        $acc -= $invoice->prj_subtotal;
      }

    }

    $cache[$index] = $acc;
    return $cache[$index];
  }

  /**
   * gets the escrow amount from the invoices of a project
   *
   * Return an array in amountParts format
   *
   * @param integer
   * @return object
   */
  public static function getPaidAmounts($project_id, $status = null)
  {
    static $cache = array();
    $index = "_paidamount_{$project_id}";
    if (isset($cache[$index]))
    {
      return $cache[$index];
    }

    $invoice = new self;

    $ci = &get_instance();
    $ci->load->model_only('Ledger');

    $status = (is_null($status)) ? Ledger::$_STATUS['completed'] : $status;
    $mask = self::$_ACTION['enumeration_mask'] | self::$_ACTION['fr_payment'];

    $ci->db->select_sum('amt_htw');
    $ci->db->select_sum('amt_freelancer');
    $ci->db->select_sum('amt_tax');
    $ci->db->select_sum('amt_total');

    $ci->db->where('project_id', $project_id);
    $ci->db->where('status', $status);
    $ci->db->where("(action & $mask) =", self::$_ACTION['subsystem_fr'] | self::$_ACTION['fr_payment']);
    $ci->db->where('(action & ' . self::$_ACTION['flag_fail'] . ') = 0');

    $row = $ci->db->get($invoice->_table)->row();

    if (empty($row) || is_null($row->amt_total))
    {
      $ci->load->library('operation');
      return $ci->operation->zeroAmountParts();
    }

    // build return object
    $cache[$index] =
      (object)array(
        'htw' => Ledger::roundExternal($row->amt_htw),
        'freelancer' => Ledger::roundExternal($row->amt_freelancer),
        'tax' => Ledger::roundExternal($row->amt_tax),
        'total' => Ledger::roundExternal($row->amt_total),
        'raw' => Ledger::roundExternal($row->amt_htw + $row->amt_freelancer),
      );

    return $cache[$index];
  }

  /**
   * Gets refunded invoices for a project
   *
   * Return an array in amountParts format
   *
   * @param integer
   * @return object
   */
  public static function getRefundAmounts($project_id, $status = null)
  {
    static $cache = array();
    $index = "_refundamount_{$project_id}";
    if (isset($cache[$index]))
    {
      return $cache[$index];
    }

    $invoice = new self;

    $ci = &get_instance();
    $ci->load->model_only('Ledger');

    $status = (is_null($status)) ? Ledger::$_STATUS['completed'] : $status;
    $mask = self::$_ACTION['enumeration_mask'] | self::$_ACTION['sys_refund'];

    $ci->db->select_sum('amt_htw');
    $ci->db->select_sum('amt_freelancer');
    $ci->db->select_sum('amt_tax');
    $ci->db->select_sum('amt_total');

    $ci->db->where('project_id', $project_id);
    $ci->db->where('status', $status);
    $ci->db->where("(action & $mask) =", self::$_ACTION['subsystem_system'] | self::$_ACTION['sys_refund'] );
    $ci->db->where('(action & ' . self::$_ACTION['flag_fail'] . ') = 0');

    $row = $ci->db->get($invoice->_table)->row();

    if (empty($row) || is_null($row->amt_total))
    {
      $ci->load->library('operation');
      return $ci->operation->zeroAmountParts();
    }

    // build return object
    $cache[$index] =
      (object)array(
        'htw' => Ledger::roundExternal($row->amt_htw),
        'freelancer' => Ledger::roundExternal($row->amt_freelancer),
        'tax' => Ledger::roundExternal($row->amt_tax),
        'total' => Ledger::roundExternal($row->amt_total),
        'raw' => Ledger::roundExternal($row->amt_htw + $row->amt_freelancer),
      );

    return $cache[$index];
  }

  /**
   * invoice is an internal model: no need to validate
   */
  public function validateChild()
  {
    return true;
  }

}