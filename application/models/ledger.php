<?php
/**
 * the ledger model
 *
 * This class manages the table for ledger.
 *
 * This table works like a double entry accounting table.  An account is
 * determined by the tuple: (type, user_id, project_id).  All accounts
 * are sub-accounts of a user_id.  The 'attr' field allows the
 * flexibility to distinguish between e.g. a user's default account and
 * their HTW credits account.
 *
 * Transaction times are recorded in the 'modified' field.  This value
 * should not be changed once the transaction record is created.  If a
 * transaction is proposed, it should be accepted or completed.  If a
 * transaction is accepted, it should be completed.  A proposed (or
 * accepted) transaction may also be cancelled.
 *
 * The two normal termination states are completed and cancelled.
 *
 * Moving from one state to the next creates balancing entries for the
 * previous state.  This means that when a state is 'completed', the
 * balance for that state should be 0.  See method transitionHelper for
 * an example of how we move out of the proposed state.
 *
 * The 'transaction_id' field is used to identify transaction pairs.
 * Note that a transaction pair may not necessarily have consecutive
 * row ids.  The first entry in a transaction pair sets the transaction
 * id to its row id (and the second entry in a transaction pair uses the
 * same transaction id).  The first entry will always have a lower row
 * id than the second entry.
 *
 * The 'status' field allows us to record more detail on a transaction
 * pair.  The 'status' field should be set to the completed state for
 * all completed transactions, and only rows with the completed state
 * should be scanned for normal summary queries.  The status field may
 * also be scanned for proposed and pending transactions, but as noted
 * above, transactions in the proposed and pending states should
 * eventually be moved to the completed state.
 *
 * The 'external' termination state is used for funding from external
 * sources, or withdrawals to external targets.  These have a separate
 * state to allow easier filtering (because external accounts are not
 * expected to balance).
 *
 * Debit and credit amounts are currently restricted in the table
 * definition to decimal(8,2) or less than abs 1e6.  If we ever have
 * million dollar transactions, someone can afford to update this limit.
 *
 * Employers are allowed to fund projects with HTW credits.  Freelancers
 * are not allowed to access those credits until there are no pending
 * cash trasactions to the project account containing those HTW credits.
 * HTW credit amounts retain the HTW credit flag until:
 * a) they are transferred to another user's project account
 * b) the project account's proposed and pending transactions are all
 *    cleared
 *
 * Clearing the HTW credit flag should be done right after the periodic
 * task that completes pending transactions.
 *
 * All public methods that return transaction ids will return an array
 * of all transaction ids that have been posted as a result of the
 * method call.  Unless otherwise noted, if a method fails and returns
 * false, it will reverse all the transactions it was responsible for so
 * that the state of the ledger is consistent with the state of the
 * ledger before the method call.
 *
 * @package Application
 * @subpackage Models
 */
class Ledger extends BaseModel
{
  // db attributes;
  /** @var integer ledger id */
  var $id;
  /** @var datetime null in the second half of a transaction pair if the transaction did not complete */
  var $modified;
  /** @var integer each transaction pair has the same transaction id */
  var $transaction_id;
  /** @var integer status of the transaction e.g. proposed, completed, disputed, cancelled... */
  var $status;
  /** @var integer */
  var $type;
  /** @var integer user account this transaction applies to */
  var $user_id;
  /** @var integer system project sub-account this transaction applies to */
  var $project_id;
  /** @var string two letter country code of currency */
  var $currency;
  /** @var float */
  var $credit;
  /** @var float */
  var $debit;
  /** @var integer payment method id */
  var $payment_method_id;
  /** @var integer withdrawal method id */
  var $withdrawal_method_id;
  /** @var integer */
  var $attr;
  /** @var string */
  var $note;
  /** @var integer */
  var $invoice_id;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;

  // First four bits are reserved for the termination states.  Any other
  // states should be a multiple of 16 >= 16.
  /** @var static array */
  static $_STATUS = array(
    'undefined' => 0,
    'completed' => 1,     // termination state
    'cancelled' => 2,     // termination state
    'external'  => 4,     // termination state
    'disputed'  => 16,
    'pending'   => 32,
    'proposed'  => 48,
  );

  // First three bits are reserved for htwcredit, external debits and
  // credits.  Reserve the 4th bit.  Any other types should be a
  // multiple of 16 >= 16.
  /** @var static array */
  static $_TYPE = array(
    'default'     => 0,     // main account
    'htwcredit'   => 1,     // used by the htw credit account only
    'xdebit'      => 2,     // external debits (charged from payment methods)
    'xcredit'     => 4,     // external credits (paid to withdrawal methods)
    'prize'       => 16,    // prizes
    'wage'        => 32,    // payment for jobs
    'fees'        => 1024,  // htw listing and posting fees
    'options'     => 1040,  // optional fees
    'commission'  => 1056,  // htw commission on contracts and contests
    'taxes'       => 16384, // taxes
  );

  /** @var string */
  static $_CURRENCY_DEFAULT = 'us';
  /** @var static array */
  static $_CURRENCY = array(
    'us',
    'ca',
  );

  // The 'reversed' attribute only affects how records are displayed:
  // 'reversed' transactions should not be displayed.  'completed'
  // transactions are balanced in the ledger as normal, but then the
  // 'completed' attribute is set to make finding un'completed' rows
  // easier.  The ledger's math does not require the 'completed'
  // attribute, but the attribute is used to help propagate the 'note'
  // field.
  /** @var static array */
  static $_ATTR = array(
    'undefined'   => 0,     // no attributes
    'default'     => 1,     // normal
    'htwcredit'   => 2,     // htw credit
    'htwdiscount' => 4,     // htw discount

    'completed'   => 16384, // set if a pending transaction has been completed
    'reversed'    => 32768  // set if a transaction has been reversed
  );

  // tolerance when compairng floating point numbers
  /** @var static float */
  protected static $_TOLERANCE = 1e-10;

  /** @var ledger constructor */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'ledger';
  }

  /**
   * get associated ledger row
   *
   * Return the other half of the transaction pair of the currently
   * loaded ledger row.  If there is no other row, or if the current
   * object does not exist, return null.
   *
   * This function returns a new object.  The currently loaded object is
   * not modified.
   *
   * @return object
   */
  public function otherEntry()
  {
    if (!$this->exists() || empty($this->transaction_id))
    {
      return null;
    }

    $obj = new self;
    $obj->read(array('transaction_id' => $this->transaction_id, 'id' => array('neq' => $this->id)));

    if (!$obj)
    {
      return null;
    }

    return $obj;
  }

  /**
   * load ledger row from transaction id
   *
   * If $first is true, load the first entry in a transaction pair.
   * Else load the second entry in the transaction pair.  If the second
   * entry of a transaction pair does not exist, and $first is false,
   * return false to indicate that the read failed.  If the transaction
   * row could not be read, the object is cleared.
   *
   * Enforce the order: debits before credits.
   *
   * Return object if the read was successful or false if not.
   *
   * @param integer
   * @param bool
   * @return mixed object|false
   */
  public function readTransaction($transaction_id, $first = true)
  {
    $ci = &get_instance();
    $result = $ci->db->where('transaction_id', $transaction_id)->order_by('credit')->get($this->_table)->result();

    $this->clear();
    switch (count($result))
    {
      case 1 :
        if (!$first)
        {
          return false;
        }

        $row = $result[0];
        if (($row->debit <= 0) || ($row->credit != 0))
        {
          return false;
        }

        break;
      case 2 :
        if ($first)
        {
          $row = $result[0];
          if (($row->debit <= 0) || ($row->credit != 0))
          {
            return false;
          }

        }
        else
        {
          $row = $result[1];
          if (($row->debit != 0) || ($row->credit <= 0))
          {
            return false;
          }

        }

        break;
      default :
        // invalid transaction id because not exactly 1 or 2 rows
        return false;
    }

    return $this->load($row);
  }

  /**
   * close date of a transaction
   *
   * A transaction is completed only if this method returns a valid
   * date.  This method exists to support partial transactions.  If
   * partial transactions are never used, it is faster to query the
   * 'modified' field instead of using this method.  Alternatively, any
   * transactions that are not complete are not considered closed, so
   * this method may be used to return a valid date only if the
   * transaction is complete.
   *
   * Returns:
   * - close date if transaction is complete
   * - null if transaction is not complete
   * - false if transaction doesn't exist
   *
   * Only consider completed transactions.  A successful refund is
   * considered a completed transaction.
   *
   * @param integer
   * @return mixed date|false
   */
  public static function closeDate($transaction_id)
  {
    $obj = new self;

    // read the second transaction to get the close date
    $obj->readTransaction($transaction_id, false);
    if ($obj->exists())
    {
      return ((int)$obj->status === self::$_STATUS['completed']) ? $obj->modified : null;
    }

    // if object does not exist, we still need to check if a first
    // transaction exists
    $obj->readTransaction($transaction_id, true);
    return ($obj->exists()) ? null : false;
  }

  /**
   * get total credits and debits for an account
   *
   * See method ledgerFilter for parameter definitions.
   *
   * Return summary object, or false on error.
   *
   * @return mixed object|false
   */
  public static function summary($user_id = false, $project_id = false, $type = false, $status = null, $currency = null, $attr = false, $invoice_id = false, $exclude_attr = null)
  {
    $db = self::ledgerFilter($user_id, $project_id, $type, $status, $currency, $attr, $invoice_id, $exclude_attr);
    $summary = self::groupBySummaryHelper($db, null, null, true);

    return (count($summary)) ? $summary[0] : false;
  }

  /**
   * get the total account balance for an account
   *
   * See method summary() for parameter definitions.  Returns the
   * balance part of summary().
   */
  public static function balance($user_id = false, $project_id = false, $type = false, $status = null, $currency = null, $attr = false, $invoice_id = false, $exclude_attr = null)
  {
    $summary = self::summary($user_id, $project_id, $type, $status, $currency, $attr, $invoice_id, $exclude_attr);
    return ($summary === false) ? false : $summary->balance;
  }

  /**
   * get consolidated balance from user's default (and credit) accounts
   *
   * Only completed transactions are considered.  Since $attr defaults
   * to false, userBalance will normally return all attributes.
   *
   * See method summary() for parameter definitions.  Returns the
   * balance part of summary().
   */
  public static function userBalance($user_id, $project_id = null, $currency = null, $attr = false, $invoice_id = false, $exclude_attr = null)
  {
    return self::balance($user_id, $project_id, self::$_TYPE['default'], null, $currency, $attr, $invoice_id, $exclude_attr);
  }

  /**
   * get summaries by project
   *
   * If $zeroBalances is true, include records with zero balances, else
   * only include records with non-zero blanaces.
   *
   * See method summary() for parameter definitions.  Note that since
   * $status defaults to null, this method will normally return balances
   * for completed projects, which should always be zero. Method
   * pendingProjectSummaries calls this method with parameters filtering
   * out pending statuses.
   *
   * See groupBySummaryHelper for return value.
   */
  public static function projectSummaries($user_id = false, $project_id = false, $type = false, $status = null, $currency = null, $attr = false, $invoice_id = false, $exclude_attr = null, $zeroBalances = false, $includeNulls = false)
  {
    $db = self::ledgerFilter($user_id, $project_id, $type, $status, $currency, $attr, $invoice_id, $exclude_attr);
    return self::groupBySummaryHelper($db, 'project_id', $includeNulls, $zeroBalances);
  }

  /**
   * get pending summaries by project
   *
   * See method projectSummaries for parameter definitions.
   *
   * @param bool
   * @param integer
   * @param string
   * @return array
   */
  public static function pendingProjectSummaries($user_id, $project_id = false, $currency = null)
  {
    return self::projectSummaries($user_id, $project_id, false, self::$_STATUS['pending'], $currency, self::$_ATTR['default'], false, null, false, true);
  }

  /**
   * get consolidated summaries by payment method
   *
   * Pass $user_id and $project_id into the ledger filter and group by
   * payment_method.  This will ignore any rows with a null payment
   * method id.
   *
   * The actual query is by user_id and project_id grouped by
   * payment_method_id and project_id.  Because payment_method_id's are
   * balanced when the payment method is charged, users will not get
   * double billed.
   *
   * See method ledgerFilter for parameter definitions.
   *
   * See groupBySummaryHelper for return value.
   */
  public static function paymentMethodSummaries($user_id = false, $project_id = false, $currency = null, $attr = false, $invoice_id = false, $exclude_attr = null, $zeroBalances = false)
  {
    $db = self::ledgerFilter($user_id, $project_id, false, self::$_STATUS['pending'], $currency, $attr, $invoice_id, $exclude_attr);
    return self::groupBySummaryHelper($db, 'payment_method_id, project_id', true, $zeroBalances);
  }

  /**
   * order result of paymentMethodSummaries by balance
   *
   * See method paymentMethodSummaries.  Return array is almost the same
   * as paymentMethodSummaries, except that we also include the balance
   * of each payment method in the 'balance' key.
   *
   * If $defaultLast is an integer, use that as the default payment id
   * value, and make that key value last in order.  If $defaultLast is
   * true, the default payment method (look up from user model) is last
   * only if $user_id is set.
   *
   * @return mixed array|false
   */
  public static function paymentMethodSummariesByBalance($user_id = false, $project_id = false, $currency = null, $attr = false, $invoice_id = false, $exclude_attr = null, $zeroBalances = false, $defaultLast = true, $includeBalances = true)
  {
    $data = self::paymentMethodSummaries($user_id, $project_id, $currency, $attr, $invoice_id, $exclude_attr, $zeroBalances);

    if (isset($data['NULL']))
    {
      unset($data['NULL']);
    }

    if (empty($data))
    {
      return false;
    }

    // calculate aggregate balance of each payment method
    $total = 0;
    $arr = array();
    foreach ($data as $payment_method_id => $project_data)
    {
      $arr[$payment_method_id] = 0;
      foreach ($project_data as $project_id => $balance_data)
      {
        $arr[$payment_method_id] += $balance_data->balance;
        $total += $balance_data->balance;
      }

    }

    asort($arr);

    // move the default payment method to the end of the list
    if (!empty($defaultLast))
    {
      $primaryPaymentMethod = $defaultLast;
      if ($defaultLast === true)
      {
        $ci = &get_instance();
        $user = $ci->load->model_temp('HTW_User', true);

        // get primary payment method id
        $user->read($user_id);
        if ($user->exists())
        {
          $primaryPaymentMethod = $user->primaryPaymentMethod();
          $primaryPaymentMethod = ($primaryPaymentMethod->exists()) ? $primaryPaymentMethod->id : null;
        }

      }

      // move primary payment method id to the end of the list
      if (array_key_exists($primaryPaymentMethod, $arr))
      {
        $temp = $arr[$primaryPaymentMethod];
        unset($arr[$primaryPaymentMethod]);
        $arr[$primaryPaymentMethod] = $temp;
      }

    }

    // populate $ordered by key order of $arr
    $ordered = array();
    foreach ($arr as $key => $value)
    {
      $ordered[$key] = $data[$key];

      if ($includeBalances)
      {
        $ordered[$key]['balance'] = $value;
      }

    }

    if ($includeBalances)
    {
      $ordered['balance'] = $total;
    }

    return $ordered;
  }

  /**
   * get balances to complete transfers by currency
   *
   * Used by method completeTransfer to determine how much to charge
   * each project, and how many credits and project balance amounts to
   * use.
   *
   * Return array format is:
   *
   * project_id => object(
   *   pending (total pending charges because balance is negative)
   *   credits (available to debit),
   *   default (available to debit),
   *   payment_methods => array(
   *     payment_method_id => charge_amount (available amount to charge payment method)
   *   )
   * )
   *
   * 'balance' should be less than 'credits' + 'default' + all the
   * payment_method_id 'charge_amounts'.  Method completeTransfer
   * may not charge each payment_method_id up to the charge_amount, but
   * it should normally completely charge 'credits' and 'default'.
   * The total charges will be 'balance' and that value should be posted
   * to the project account as a credit.
   *
   * @param integer
   * @param integer
   * @param string
   * @param integer|array|null
   * @param integer
   * @param integer|array|null
   * @param bool
   * @param bool
   * @return array
   */
  public static function projectBalances($user_id, $project_id = false, $currency = null, $attr = false, $invoice_id = false, $exclude_attr = null, $zeroBalances = false, $use_credits = true)
  {
    // pending charges
    $pending_balances = self::pendingProjectSummaries($user_id, $project_id, $currency);

    // available credits by project
    $credit_balances = ($use_credits) ? self::projectSummaries($user_id, $project_id, self::$_TYPE['default'], self::$_STATUS['completed'], $currency, self::$_ATTR['htwcredit'], $invoice_id, $exclude_attr, $zeroBalances, true) : array();

    // available discount by project
    $discount_balances = self::projectSummaries($user_id, $project_id, self::$_TYPE['default'], self::$_STATUS['completed'], $currency, self::$_ATTR['htwdiscount'], $invoice_id, $exclude_attr, $zeroBalances, true);

    // available default by project
    $default_balances = self::projectSummaries($user_id, $project_id, self::$_TYPE['default'], self::$_STATUS['completed'], $currency, self::$_ATTR['default'], $invoice_id, $exclude_attr, $zeroBalances, true);

    // payment method summaries
    $payment_method_summaries = self::paymentMethodSummaries($user_id, $project_id, $currency, $attr, $invoice_id, $exclude_attr, $zeroBalances);

    // Loop through pending_balances and populate the return data
    // structure.  If a credit or default balance, or a payment method
    // does not exist, record a value of 0.
    $data = array();
    foreach ($pending_balances as $project_id => $pending_balance)
    {
      // balances and credits
      $obj = new stdClass;

      $obj->pending = $pending_balance->balance;
      $obj->credits = (array_key_exists($project_id, $credit_balances)) ? $credit_balances[$project_id]->balance : 0;
      $obj->discount = (array_key_exists($project_id, $discount_balances)) ? $discount_balances[$project_id]->balance : 0;
      $obj->default = (array_key_exists($project_id, $default_balances)) ? $default_balances[$project_id]->balance : 0;

      // payment methods
      foreach ($payment_method_summaries as $payment_method_id => $project_summaries)
      {
        if (array_key_exists($project_id, $project_summaries))
        {
          $obj->payment_methods[$payment_method_id] = $project_summaries[$project_id]->balance;
        }

      }

      $data[$project_id] = $obj;
    }

    // account for the NULL record
    if (!array_key_exists('NULL', $data))
    {
      $obj = new stdClass;

      $obj->pending = (array_key_exists('NULL', $pending_balances)) ? $pending_balances['NULL']->balance : 0;
      $obj->credits = (array_key_exists('NULL', $credit_balances)) ? $credit_balances['NULL']->balance : 0;
      $obj->discount = (array_key_exists('NULL', $discount_balances)) ? $discount_balances['NULL']->balance : 0;
      $obj->default = (array_key_exists('NULL', $default_balances)) ? $default_balances['NULL']->balance : 0;

      if ($zeroBalances || $obj->pending || $obj->credits || $obj->discount || $obj->default)
      {
        $data['NULL'] = $obj;
      }

    }

    return $data;
  }

  /**
   * get types in use
   *
   * See method ledgerFilter for parameter definitions.  Note that
   * $currency defaults to false (instead of null) to indicate that we
   * intend to include all currencies.
   *
   * Return array of flags of types in use.
   *
   * @return mixed array|false
   */
  public static function types($user_id = false, $project_id = false, $status = null, $currency = false, $attr = false, $invoice_id = false, $exclude_attr = null)
  {
    $db = self::ledgerFilter($user_id, $project_id, false, $status, $currency, $attr, $invoice_id, $exclude_attr);
    $results = $db->distinct()->select('type')->get()->result();

    if (count($results))
    {
      $ci = &get_instance();
      $ci->load->helper('array');

      $values = extract_subelements_from_array($results, 'type');

      // populate flags from array
      $arr = array();
      foreach (self::$_TYPE as $key)
      {
        $arr[$key] = false;
      }

      $arr[self::$_TYPE['default']] = (count($values) == 0);
      foreach ($values as $key)
      {
        $arr[$key] = true;
      }

      return $arr;
    }

    return false;
  }

  /**
   * get currencies in use
   *
   * See method ledgerFilter for parameter definitions.
   *
   * Return simple array of currencies in use.
   *
   * @return mixed array|false
   */
  public static function currencies($user_id = false, $project_id = false, $type = false, $status = null, $attr = false, $invoice_id = false, $exclude_attr = null)
  {
    $db = self::ledgerFilter($user_id, $project_id, $type, $status, false, $attr, $invoice_id, $exclude_attr);
    $results = $db->distinct()->select('currency')->get()->result();

    if (count($results))
    {
      $ci = &get_instance();
      $ci->load->helper('array');

      return extract_subelements_from_array($results, 'currency');
    }

    return false;
  }

  /**
   * get attributes in use
   *
   * See method ledgerFilter for parameter definitions.  Note that
   * $currency defaults to false (instead of null) to indicate that we
   * intend to include all currencies.
   *
   * Return array of flags of attributes in use.
   *
   * @return mixed array|false
   */
  public function attributes($user_id = false, $project_id = false, $type = false, $status = null, $currency = false, $invoice_id = false, $exclude_attr = null)
  {
    $db = self::ledgerFilter($user_id, $project_id, $type, $status, $currency, $invoice_id, $exclude_attr);
    $results = $db->distinct()->select('attr')->get()->result();

    if (count($results))
    {
      $ci = &get_instance();
      $ci->load->helper('array');

      $values = extract_subelements_from_array($results, 'attr');

      // collapse flags into a single bit array
      $arr = array();
      $arr[self::$_ATTR['undefined']] = false;

      $flags = 0;
      foreach ($values as $value)
      {
        $value = (int)$value;
        $flags |= $value;

        if ($value == self::$_ATTR['undefined'])
        {
          $arr[self::$_ATTR['undefined']] = true;
        }

      }

      // populate flags from bit array (skip default because it has
      // already been set)
      foreach (self::$_ATTR as $key)
      {
        if ($key)
        {
          $arr[$key] = (($flags & $key) > 0);
        }

      }

      return $arr;
    }

    return false;
  }

  /**
   * list matching transactions
   *
   * See method ledgerFilter for parameter definitions.
   *
   * Return query result or false if no results.
   *
   * @return mixed array|false
   */
  public static function listTransactions($user_id = false, $project_id = false, $type = false, $status = null, $currency = null, $attr = false, $invoice_id = false, $exclude_attr = null)
  {
    $db = self::ledgerFilter($user_id, $project_id, $type, $status, $currency, $attr, $invoice_id, $exclude_attr);
    $results = $db->get()->result();

    return (count($results)) ? $results : false;
  }

  /**
   * list matching transaction ids
   *
   * See method ledgerFilter for parameter definitions.
   *
   * Like listTransactions, but only returns distinct transaction ids.
   *
   * @return mixed array|false
   */
  public static function listTransactionIds($user_id = false, $project_id = false, $type = false, $status = null, $currency = null, $attr = false, $invoice_id = false, $exclude_attr = null)
  {
    $db = self::ledgerFilter($user_id, $project_id, $type, $status, $currency, $attr, $invoice_id, $exclude_attr);
    $results = $db->distinct()->select('transaction_id')->get()->result();

    if (count($results))
    {
      $ci = &get_instance();
      $ci->load->helper('array');

      return extract_subelements_from_array($results, 'transaction_id');
    }

    return false;
  }

  /**
   * get matching transaction rows
   *
   * Can feed in the output of listTransactionIds to get all matching
   * transaction rows.  A transaction can have one or two rows.
   *
   * Does NOT check that all matching transaction_ids are returned.
   *
   * Transaction rows are ordered by transaction_id, then by id.
   *
   * $transaction_ids may be an array, a single integer, or a comma
   * separated string.
   *
   * @param mixed array|integer
   * @return mixed array|false
   */
  public static function listTransactionRows($transaction_ids)
  {
    if (empty($transaction_ids))
    {
      return false;
    }
    elseif (is_numeric($transaction_ids))
    {
      $transaction_ids = array($transaction_ids);
    }
    elseif (is_string($transaction_ids))
    {
      // split out all strings of numbers (also handles comma separated
      // strings)
      $transaction_ids = preg_split('/\D+/', $transaction_ids, null, PREG_SPLIT_NO_EMPTY);
    }

    if ((!is_array($transaction_ids)) || (count($transaction_ids) == 0))
    {
      return false;
    }

    $self = new self;
    $ci = &get_instance();

    $results = $ci->db->where_in('transaction_id', $transaction_ids)->order_by('transaction_id, id')->get($self->_table)->result();
    return (count($results)) ? $results : false;
  }

  /**
   * get matching transaction rows and batch them into pairs
   *
   * See listTransactionRows for parameter definitions.
   *
   * Return array(transaction_id => array(first part, second part)).  If
   * an unmatched pair is found, return false.
   *
   * @return mixed array|false
   */
  public static function listTransactionPairs($transaction_ids)
  {
    $rows = self::listTransactionRows($transaction_ids);
    if (empty($rows))
    {
      return false;
    }

    // batch transaction pairs into $arr
    $arr = array();

    $last_transaction_id = false;
    $transaction_count = 1;  // pre-initialized value to make unmatched check easier
    foreach ($rows as $row)
    {
      // check for unmatched pairs
      $transaction_count++;
      if ($row->transaction_id !== $last_transaction_id)
      {
        if ($transaction_count != 2)
        {
          return false;
        }

        $last_transaction_id = $row->transaction_id;
        $transaction_count = 0;
      }

      $arr[$row->transaction_id][] = $row;
    }

    return (count($arr[$last_transaction_id]) == 2) ? $arr : false;
  }

  /**
   * undo transactions, but do not mark them as reversed
   *
   * Do not try to reverse any rows that have the 'reversed' attribute.
   * Transactions are sorted in reverse order.  This isn't necessary to
   * get everything to balance out, but it makes the nesting more
   * visible.
   *
   * See method listTransactionRows for parameter definitions.
   * Return the list of new transactions, or false on error.
   *
   * @param mixed integer|string|array
   * @return mixed array|false
   */
  public static function undoTransactionIds($transaction_ids)
  {
    $transaction_pairs = self::listTransactionPairs($transaction_ids);
    if (empty($transaction_pairs))
    {
      return false;
    }

    // store a modified time used for all grouped transactions to keep
    // all modification times in this method the same
    $self = new self;
    $self->setModified();

    $new_transaction_ids = array();

    arsort($transaction_pairs);
    foreach ($transaction_pairs as $transaction_id => $transaction_pair)
    {
      $source = new self;
      $target = new self;

      // source and target are swapped so that the debit row is first
      $source->load($transaction_pair[1]);
      $target->load($transaction_pair[0]);

      // next iteration if the reversed flag is detected in either
      // $source or $target
      if (($source->attr & self::$_ATTR['reversed']) || ($target->attr & self::$_ATTR['reversed']))
      {
        continue;
      }

      // swap debits and credits for each row
      list($source->debit, $source->credit) = array($source->credit, $source->debit);
      list($target->debit, $target->credit) = array($target->credit, $target->debit);

      // write into new rows (must assume that save is always successful
      // for now, or else we need to find a way to reverse a failed
      // reverse)
      $source->id = null;
      $source->modified = $self->modified;
      $source->save();
      $source->transaction_id = $source->id;
      $source->save();

      $target->id = null;
      $target->modified = $source->modified;
      $target->transaction_id = $source->transaction_id;
      $target->save();

      // store new transaction ids in list to update
      $new_transaction_ids[] = $source->transaction_id;
    }

    return $new_transaction_ids;
  }

  /**
   * reverse transactions by id
   *
   * Do not try to reverse any rows that have the 'reversed' attribute.
   * Transactions are sorted in reverse order.  This isn't necessary to
   * get everything to balance out, but it makes the nesting more
   * visible.
   *
   * See method listTransactionRows for parameter definitions.
   * Return the number of transactions successfully reversed.
   *
   * @param mixed integer|string|array
   * @return mixed integer|false
   */
  public static function reverseTransactionIds($transaction_ids)
  {
    $new_transaction_ids = self::undoTransactionIds($transaction_ids);
    if (empty($new_transaction_ids))
    {
      return false;
    }

    // set 'reversed' attribute bit to indicate that we don't want to
    // see these transactions in invoices
    $transaction_ids = array_merge($transaction_ids, $new_transaction_ids);
    $self = new self;

    $ci = &get_instance();
    $status = $ci->db->set('attr', 'attr|' . self::$_ATTR['reversed'], false)->where_in('transaction_id', $transaction_ids)->update($self->_table);

    return ($status) ? count($new_transaction_ids) : false;
  }

  /**
   * reverse matching transactions
   *
   * Calls listTransactionRows and listTransactionIds to get the list of
   * rows to reverse.  After all rows are reversed, update all matching
   * rows with an attribute bit for invalid transaction.
   *
   * $exclude_attr is not available because we must not reverse any
   * transactions with the 'reversed' attribute bit set, so use the
   * $exclude_attr filter internally to filter out that attribute before
   * transaction_ids gets passed through to listTransactionIds.
   *
   * See listTransactionIds for documentation on parameters.
   *
   * Return the number of transactions successfully reversed.
   *
   * @return mixed integer|false
   */
  public static function reverseTransactions($user_id = false, $project_id = false, $type = false, $status = null, $currency = null, $attr = false, $invoice_id = false, $exclude_attr = null)
  {
    // listTransactionIds excludes the reversed attribute by default so
    // the $exclude_attr parameter is not passed in
    $transaction_ids = self::listTransactionIds($user_id, $project_id, $type, $status, $currency, $attr, $invoice_id, $exclude_attr);
    return self::reverseTransactionIds($transaction_ids);
  }

  /**
   * reverse a project
   *
   * Reverse a project by calling reverseTransactions with project_id.
   */
  public static function reverseProjectTransactions($project_id)
  {
    return self::reverseTransactions(false, $project_id, false, false, false);
  }

  /**
   * transfer funds between accounts
   *
   * General transfer function creates a transaction pair and transfers
   * funds from the source account to the target account.  The
   * transaction will be marked complete if the method returns with a
   * non-null value.
   *
   * See method transferHelper for documentation on parameters and
   * return value.
   *
   * @return mixed array|false
   */
  public static function transfer($amount, $source_user_id, $source_project_id, $source_type, $source_attr, $target_user_id, $target_project_id = null, $target_type = null, $target_attr = null, $currency = null, $note = null, $invoice_id = null)
  {
    $transaction_id = self::transferHelper($amount, $source_user_id, $source_project_id, $source_type, $source_attr, $target_user_id, $target_project_id, $target_type, $target_attr, $currency, $note, $invoice_id);
    if ($transaction_id === false)
    {
      return false;
    }

    // patch status to completed
    $self = new self;
    $ci = &get_instance();
    $status = $ci->db->set('status', self::$_STATUS['completed'])->where('transaction_id', $transaction_id)->update($self->_table);

    // ok to return false on fail because the requested transfer will
    // still be 'undefined'
    return ($status) ? array($transaction_id) : false;
  }

  /**
   * add funds into an account from htw credits
   *
   * Add $amount in $currency into the credit account of $user_id.  Set
   * the attr to 'htwcredit' (and don't set the 'default' flag).
   *
   * HTW credits come directly from the system credit account.  This
   * account is tracked like any other account, but no limit should be
   * enforced.
   *
   * Return transaction ids or false on error.
   *
   * @param double
   * @param integer
   * @param string
   * @param string
   * @param integer
   * @return mixed array|false
   */
  public static function addCredits($amount, $user_id, $project_id = null, $currency = null, $note = null, $invoice_id = null)
  {
    return self::transfer($amount, null, null, self::$_TYPE['htwcredit'], self::$_ATTR['htwcredit'], $user_id, $project_id, self::$_TYPE['default'], self::$_ATTR['htwcredit'], $currency, $note, $invoice_id);
  }

  /**
   * use htw credits
   *
   * Use htw credits to pay for something.  This method should be called
   * right before a call to transfer funds into a project account so
   * that the released htw credits can not be withdrawn by the user who
   * is paying with credits.
   *
   * Return transaction ids or false on error.
   *
   * @param double
   * @param integer
   * @param integer
   * @param string
   * @param string
   * @param integer
   * @return mixed array|false
   */
  public static function useCredits($amount, $user_id, $project_id = null, $currency = null, $note = null, $invoice_id = null)
  {
    return self::transfer($amount, $user_id, $project_id, self::$_TYPE['default'], self::$_ATTR['htwcredit'], $user_id, $project_id, null, self::$_ATTR['default'], $currency, $note, $invoice_id);
  }

  /**
   * transfer and replace htw credits
   *
   * Transfer HTW credits and use the transferred amount as replacement
   * for a default amount.  This should be done in preparation for a
   * call to completeTransferConvertPending which will over-credit an
   * account.
   *
   * @param double
   * @param integer
   * @param integer
   * @param integer
   * @param string
   * @param string
   * @param integer
   * @return mixed array|false
   */
  protected static function transferAndReplaceWithCredits($amount, $user_id, $source_project_id = null, $target_project_id = null, $currency = null, $note = null, $invoice_id = null)
  {
    $transaction_ids = self::transfer($amount, $user_id, $source_project_id, self::$_TYPE['default'], self::$_ATTR['htwcredit'], $user_id, $target_project_id, null, null, $currency, $note, $invoice_id);
    if ($transaction_ids === false)
    {
      return false;
    }

    $last_transaction_ids = self::transfer($amount, $user_id, $target_project_id, self::$_TYPE['default'], self::$_ATTR['default'], $user_id, $source_project_id);
    if ($last_transaction_ids === false)
    {
      self::reverseTransactionIds($transaction_ids);
      return false;
    }
    $transaction_ids = array_merge($transaction_ids, $last_transaction_ids);

    return $transaction_ids;
  }

  /**
   * use discount
   *
   * Use discount to pay for something.  This method should be called
   * right before a call to transfer funds into a project account so
   * that the released discount can not be withdrawn by the user who
   * is paying with a discount.
   *
   * Return transaction ids or false on error.
   *
   * @param double
   * @param integer
   * @param integer
   * @param string
   * @param string
   * @param integer
   * @return mixed array|false
   */
  public static function useDiscount($amount, $user_id, $project_id = null, $currency = null, $note = null, $invoice_id = null)
  {
    return self::transfer($amount, $user_id, $project_id, self::$_TYPE['default'], self::$_ATTR['htwdiscount'], $user_id, $project_id, null, self::$_ATTR['default'], $currency, $note, $invoice_id);
  }

  /**
   * add funds into an account to create a discount
   *
   * Add $amount in $currency into $user_id's $project_id account.  Set
   * the 'discount' attribute flag (in addition to the 'default' flag).
   *
   * A $project_id is normally specified to apply a discount to a
   * project account.  A discount is treated as cash - the only
   * difference is that the 'discount' flag will be set to allow the
   * discount class to be identified.  If $project_id isn't specified, a
   * discount into a user's main htw account is treated as cash in that
   * a discount amount is automatically transferred to fund a project as
   * necessary.  However, a discount applied to a project may not be
   * withdrawn from the project by the owner of the discount (see
   * implementation of withdrawProject).
   *
   * @param double
   * @param integer
   * @param integer
   * @param string
   * @param string
   * @param integer
   * @return mixed array|false
   */
  public static function addDiscount($amount, $user_id, $project_id = null, $currency = null, $note = null, $invoice_id = null)
  {
    return self::transfer($amount, null, null, self::$_TYPE['htwcredit'], self::$_ATTR['htwdiscount'], $user_id, $project_id, self::$_TYPE['default'], null, $currency, $note, $invoice_id);
  }

  /**
   * transfer and replace htw Discount
   *
   * Transfer HTW discount and use the transferred amount as replacement
   * for a default amount.  This should be done in preparation for a
   * call to completeTransferConvertPending which will over-credit an
   * account.
   *
   * @param double
   * @param integer
   * @param integer
   * @param integer
   * @param string
   * @param string
   * @param integer
   * @return mixed array|false
   */
  protected static function transferAndReplaceWithDiscount($amount, $user_id, $source_project_id = null, $target_project_id = null, $currency = null, $note = null, $invoice_id = null)
  {
    $transaction_ids = self::transfer($amount, $user_id, $source_project_id, self::$_TYPE['default'], self::$_ATTR['htwdiscount'], $user_id, $target_project_id, null, null, $currency, $note, $invoice_id);
    if ($transaction_ids === false)
    {
      return false;
    }

    $last_transaction_ids = self::transfer($amount, $user_id, $target_project_id, self::$_TYPE['default'], self::$_ATTR['default'], $user_id, $source_project_id);
    if ($last_transaction_ids === false)
    {
      self::reverseTransactionIds($transaction_ids);
      return false;
    }
    $transaction_ids = array_merge($transaction_ids, $last_transaction_ids);

    return $transaction_ids;
  }

  /**
   * add funds into an account from a payment method
   *
   * Add funds into an account.  Note that only accounts with the null
   * project_id may be funded from an external source (i.e. payment
   * method).  In normal usage, only the user's default account should
   * be funded.
   *
   * Add $amount in $currency into default account of the user
   * associated with $payment_method.  Set the type to 'default'.
   *
   * If $payment_method is:
   * - object: assume that the object is a valid payment method
   * - integer: load the payment method with that id
   * - array: call addPaymentMethod for $user_id with $payment_method as
   *     $params (and $amount as the amount)
   *
   * Store the payment method id in the second half of the first
   * transaction, and the first half of the second transaction to form a
   * balanced pair (over two transactions) tagged wih the appropriate
   * payment method id.
   *
   * Return a list of transaction ids or false on error.  Return false
   * if $amount <= 0 or empty($payment_method)
   *
   * @param double
   * @param integer
   * @param mixed object|integer|array
   * @param string
   * @param string
   * @param integer
   * @return mixed array|false
   */
  public static function fundUser($amount, $user_id, $payment_method = true, $currency = null, $note = null, $invoice_id = null)
  {
    $payment_method_id = self::chargePaymentMethod($amount, $user_id, $payment_method);
    if ($payment_method_id === false)
    {
      return false;
    }

    // queue up transaction ids for atomic completion
    $self = new self;
    $transaction_ids = array();

    // post the amount charged as a credit to the user's default
    // account
    // - this is recorded as a credit from htw to the user's xdebit
    //   type, and from the user's xdebit type to the user's default
    //   type
    $transaction_id = self::transferHelper($amount, null, null, self::$_TYPE['xdebit'], self::$_ATTR['default'], $user_id, null, self::$_TYPE['xdebit'], null, $currency, $note, $invoice_id);
    if ($transaction_id === false)
    {
      // @TODO: need to do special handling here if the transfer fails
      // because we've alrady withdrawn something from the payment
      // method
      return false;
    }
    $transaction_ids[] = $transaction_id;

    $self->readTransaction($transaction_id);
    $self->status = self::$_STATUS['external'];
    $self->save();

    $self->readTransaction($transaction_id, false);
    $self->payment_method_id = $payment_method_id;
    $self->save();

    $transaction_id = self::transferHelper($amount, $user_id, null, self::$_TYPE['xdebit'], self::$_ATTR['default'], $user_id, null, self::$_TYPE['default'], null, $currency, null, $invoice_id);
    if ($transaction_id === false)
    {
      // @TODO: need to do special handling here if the transfer fails
      // because we've alrady withdrawn something from the payment
      // method.  It's not as bad here because there was already an
      // initial credit to the user's xdebit type.
    }
    else
    {
      $transaction_ids[] = $transaction_id;
    }

    $self->readTransaction($transaction_id);
    $self->payment_method_id = $payment_method_id;
    $self->save();

    // patch status to completed (unless the status is external)
    $ci = &get_instance();
    $status = $ci->db->set('status', self::$_STATUS['completed'])->where_in('transaction_id', $transaction_ids)->where('status', self::$_STATUS['undefined'])->update($self->_table);
    if (!$status)
    {
      // @TODO: same special handling as above...
      return false;
    }

    return $transaction_ids;
  }

  /**
   * fund sub-account
   *
   * Fund a project sub-account from the default account.  If
   * $use_credits is true, use any amount from the user's credits
   * subaccount first.  If $use_credits is a number, use that value
   * as the credit amount.  Credits are transferred as credits (not as
   * cash).
   *
   * If $autofund is false, check the balance of the user's default
   * account first and return false if there are not enough funds.
   *
   * If $autofund is true, automatically fund any shortfall in the
   * account from the source user's default payment method.  If
   * $autofund is a payment_method object, automatically fund the
   * project with the specified payment method.  If $autofund is an
   * integer, assume that it is a payment method id and load a payment
   * method object.  If no (default) payment method exists, return
   * false.
   *
   * autofund does not do anything if the source user is the system user
   * (the source user is null).  In this case, always return true to
   * indicate successful funding.
   *
   * Return transaction ids or false on error.
   *
   * @param double
   * @param integer
   * @param integer
   * @param string
   * @param string
   * @param integer
   * @param mixed double|bool
   * @param mixed integer|object|bool
   * @return mixed array|false
   */
  public static function fundProject($amount, $user_id, $project_id, $currency = null, $note = null, $invoice_id = null, $use_credits = true, $autofund = true)
  {
    if (is_null($user_id))
    {
      return true;
    }

    // list of transaction ids to return
    $transaction_ids = array();

    // transfer credits, debits, then fund any remainder from a payment
    // method
    $credits_balance = ($use_credits) ? self::userbalance($user_id, null, $currency, self::$_ATTR['htwcredit']) : 0;
    $credits_balance = (is_numeric($use_credits) && ($use_credits < $credits_balance)) ? $use_credits : $credits_balance;
    $discount_balance = self::userbalance($user_id, null, $currency, self::$_ATTR['htwdiscount']);
    $default_balance = self::userbalance($user_id, null, $currency, self::$_ATTR['default']);

    $remaining_amount = $amount;

    // check to see if enough funds are available
    if (($credits_balance + $discount_balance + $default_balance) < $remaining_amount)
    {
      // try to charge payment method
      $segment_amount = $amount - ($credits_balance + $discount_balance + $default_balance);
      $remaining_amount -= $segment_amount;

      // charge payment method so that there is enough in the default
      // account to fund the project account
      $last_transaction_ids = self::fundUser($segment_amount, $user_id, $autofund, $currency, $note, $invoice_id);
      if ($last_transaction_ids === false)
      {
        self::reverseTransactionIds($transaction_ids);
        return false;
      }
      $transaction_ids = array_merge($transaction_ids, $last_transaction_ids);

      // transfer user default into project default
      $last_transaction_ids = self::transfer($segment_amount, $user_id, null, self::$_TYPE['default'], self::$_ATTR['default'], $user_id, $project_id, null, null, $currency, $note, $invoice_id);
      if (!$last_transaction_ids)
      {
        self::reverseTransactionIds($transaction_ids);
        return false;
      }
      $transaction_ids = array_merge($transaction_ids, $last_transaction_ids);
    }

    // use user credits
    if (($credits_balance > self::$_TOLERANCE) && ($remaining_amount > self::$_TOLERANCE))
    {
      $segment_amount = ($credits_balance < $remaining_amount) ? $credits_balance : $remaining_amount;
      $remaining_amount -= $segment_amount;

      // transfer user credits into project credits
      $last_transaction_ids = self::transfer($segment_amount, $user_id, null, self::$_TYPE['default'], self::$_ATTR['htwcredit'], $user_id, $project_id, null, null, $currency, $note, $invoice_id);
      if (!$last_transaction_ids)
      {
        self::reverseTransactionIds($transaction_ids);
        return false;
      }
      $transaction_ids = array_merge($transaction_ids, $last_transaction_ids);
    }

    // use discount
    if (($discount_balance > self::$_TOLERANCE) && ($remaining_amount > self::$_TOLERANCE))
    {
      $segment_amount = ($discount_balance < $remaining_amount) ? $discount_balance : $remaining_amount;
      $remaining_amount -= $segment_amount;

      // transfer user discount into project discount
      $last_transaction_ids = self::transfer($segment_amount, $user_id, null, self::$_TYPE['default'], self::$_ATTR['htwdiscount'], $user_id, $project_id, null, null, $currency, $note, $invoice_id);
      if (!$last_transaction_ids)
      {
        self::reverseTransactionIds($transaction_ids);
        return false;
      }
      $transaction_ids = array_merge($transaction_ids, $last_transaction_ids);
    }

    // use user default
    if (($default_balance > self::$_TOLERANCE) && ($remaining_amount > self::$_TOLERANCE))
    {
      // nothing is happening here, but $remaining_amount should be zero
      // after this
      $segment_amount = ($default_balance < $remaining_amount) ? $default_balance : $remaining_amount;
      $remaining_amount -= $segment_amount;

      // transfer the requested amount from the user's default account
      // to the project account
      $last_transaction_ids = self::transfer($segment_amount, $user_id, null, self::$_TYPE['default'], self::$_ATTR['default'], $user_id, $project_id, null, null, $currency, $note, $invoice_id);
      if (!$last_transaction_ids)
      {
        self::reverseTransactionIds($transaction_ids);
        return false;
      }
      $transaction_ids = array_merge($transaction_ids, $last_transaction_ids);
    }

    // sanity check on remaining amount
    if ($remaining_amount > self::$_TOLERANCE)
    {
      self::reverseTransactionIds($transaction_ids);
      return false;
    }

    return $transaction_ids;
  }

  /**
   * transfer within a project
   *
   * Transfer funds from one user to another user within the same
   * project.  Any credits are transferred last.
   *
   * See method fundProject for a discussion on $autofund.
   *
   * Return transaction ids or false on error.
   *
   * @param integer
   * @param double
   * @param integer
   * @param integer
   * @param string
   * @param string
   * @param integer
   * @param mixed double|bool
   * @param mixed integer|object|bool
   * @return mixed array|false
   */
  public static function transferProject($recipient, $amount, $user_id, $project_id, $currency = null, $note = null, $invoice_id = null, $use_credits = true, $autofund = true)
  {
    // list of transaction ids to return
    $transaction_ids = array();

    // transfer credits, debits, then fund any remainder from a payment
    // method
    $credits_balance = ($use_credits) ? self::userbalance($user_id, $project_id, $currency, self::$_ATTR['htwcredit']) : 0;
    $credits_balance = (is_numeric($use_credits) && ($use_credits < $credits_balance)) ? $use_credits : $credits_balance;
    $discount_balance = self::userbalance($user_id, $project_id, $currency, self::$_ATTR['htwdiscount']);
    $default_balance = self::userbalance($user_id, $project_id, $currency, self::$_ATTR['default']);

    $remaining_amount = $amount;

    // check to see if enough funds are available
    if (($credits_balance + $discount_balance + $default_balance) < $amount)
    {
      // try to fund project first
      $segment_amount = $amount - ($credits_balance + $discount_balance + $default_balance);
      $remaining_amount -= $segment_amount;

      // charge payment method so that there is enough in the default
      // account to transfer to the recipient's project account
      $last_transaction_ids = self::fundProject($segment_amount, $user_id, $project_id, $currency, $note, $invoice_id, $use_credits, $autofund);
      if (!$last_transaction_ids)
      {
        self::reverseTransactionIds($transaction_ids);
        return false;
      }
      $transaction_ids = array_merge($transaction_ids, $last_transaction_ids);

      // Need to re-query credit and discount balances because they
      // might have changed after fundProject.  Increase remaining
      // amounts by differences because we need to 'use' those credits
      // and discounts before transferring them to another user.
      $new_credits_balance = ($use_credits) ? self::userbalance($user_id, $project_id, $currency, self::$_ATTR['htwcredit']) : 0;
      $remaining_amount += $new_credits_balance - $credits_balance;
      $credits_balance = $new_credits_balance;

      $new_discount_balance = self::userbalance($user_id, $project_id, $currency, self::$_ATTR['htwdiscount']);
      $remaining_amount += $new_discount_balance - $discount_balance;
      $discount_balance = $new_discount_balance;
    }

    // use credits
    if (($credits_balance > self::$_TOLERANCE) && ($remaining_amount > self::$_TOLERANCE))
    {
      $segment_amount = ($credits_balance < $remaining_amount) ? $credits_balance : $remaining_amount;
      $remaining_amount -= $segment_amount;

      // convert htw credits to real funds first
      $last_transaction_ids = self::useCredits($segment_amount, $user_id, $project_id, $currency);
      if (!$last_transaction_ids)
      {
        self::reverseTransactionIds($transaction_ids);
        return false;
      }
      $transaction_ids = array_merge($transaction_ids, $last_transaction_ids);
    }

    // use discount
    if (($discount_balance > self::$_TOLERANCE) && ($remaining_amount > self::$_TOLERANCE))
    {
      $segment_amount = ($discount_balance < $remaining_amount) ? $discount_balance : $remaining_amount;
      $remaining_amount -= $segment_amount;

      // convert discount to default funds first
      $last_transaction_ids = self::useDiscount($segment_amount, $user_id, $project_id, $currency);
      if (!$last_transaction_ids)
      {
        self::reverseTransactionIds($transaction_ids);
        return false;
      }
      $transaction_ids = array_merge($transaction_ids, $last_transaction_ids);
    }

    // use user default
    if (($default_balance > self::$_TOLERANCE) && ($remaining_amount > self::$_TOLERANCE))
    {
      // nothing is happening here, but $remaining_amount should be zero
      // after this
      $segment_amount = ($default_balance < $remaining_amount) ? $default_balance : $remaining_amount;
      $remaining_amount -= $segment_amount;
    }

    // sanity check on remaining amount
    if ($remaining_amount > self::$_TOLERANCE)
    {
      self::reverseTransactionIds($transaction_ids);
      return false;
    }

    // transfer the requested amount from the user's project account to
    // the recipient's project account
    $last_transaction_ids = self::transfer($amount, $user_id, $project_id, self::$_TYPE['default'], self::$_ATTR['default'], $recipient, $project_id, null, null, $currency, $note, $invoice_id);
    if (!$last_transaction_ids)
    {
      self::reverseTransactionIds($transaction_ids);
      return false;
    }
    $transaction_ids = array_merge($transaction_ids, $last_transaction_ids);

    return $transaction_ids;
  }

  /**
   * withdraw from a project
   *
   * Transfer funds from a project account to a user's main account.
   * Only balances from completed transactions may be withdrawn.
   * Only default attribute funds may be withdrawn.  Credits and
   * discounts may not be withdrawn.
   *
   * If $amount is true, withdraw the entire amount from the project
   * account.
   *
   * Return transaction ids or false on error.
   *
   * @param double
   * @param integer
   * @param integer
   * @param string
   * @param string
   * @param integer
   * @return mixed array|false
   */
  public static function withdrawProject($amount, $user_id, $project_id, $currency = null, $note = null, $invoice_id = null)
  {
    if (($amount <= 0) || empty($project_id))
    {
      return false;
    }

    $default_balance = self::userBalance($user_id, $project_id, $currency, self::$_ATTR['default'], false, self::$_ATTR['htwcredit'] | self::$_ATTR['htwdiscount']);

    if ($amount === true)
    {
      // withdraw entire amount
      $amount = $default_balance;
      if ($amount <= 0)
      {
        return false;
      }

    }
    elseif (is_numeric($amount))
    {
      // can't withdraw more than the balance
      if ($amount > $default_balance)
      {
        return false;
      }

    }
    else
    {
      return false;
    }

    // transfer from project account to user account
    return self::transfer($amount, $user_id, $project_id, self::$_TYPE['default'], self::$_ATTR['default'], $user_id, null, null, null, $currency, $note, $invoice_id);
  }

  /**
   * withdraw from a user
   *
   * Withdraw funds from a user's main account.  Only cash may be
   * withdrawn (HTW credits may not be withdrawn).  A user withdrawal is
   * implemented as a transfer from the user's main account to the
   * user's external account.  If a user's withdrawal account has a
   * positive balance, we should pay the user through his withdrawal
   * method, and then log that payment to the user by debitting the
   * external account with the amount paid out.
   *
   * If $amount is true, withdraw the entire amount from the user
   * account.
   *
   * Return transaction ids or false on error.
   *
   * @param double
   * @param object
   * @param string
   * @param string
   * @param integer
   * @return mixed array|false
   */
  public static function withdrawUser($amount, $withdrawal_method, $currency = null, $note = null, $invoice_id = null)
  {
    if (($amount <= 0) || empty($withdrawal_method))
    {
      return false;
    }

    $ci = &get_instance();

    if (is_numeric($withdrawal_method))
    {
      $withdrawal_method_id = $withdrawal_method;
      $withdrawal_method = $ci->load->model_temp('WithdrawalMethod', true);
      $withdrawal_method->read($withdrawal_method_id);
    }

    if (!$withdrawal_method->exists())
    {
      return false;
    }

    $user_id = $withdrawal_method->user_id;
    $default_balance = self::userBalance($user_id, null, $currency, self::$_ATTR['default'], false, self::$_ATTR['htwcredit'] | self::$_ATTR['htwdiscount']);

    if ($amount === true)
    {
      // withdraw entire amount
      $amount = $default_balance;
      if ($amount <= 0)
      {
        return false;
      }

    }
    elseif (is_numeric($amount))
    {
      // can't withdraw more than the balance
      if ($amount > $default_balance)
      {
        return false;
      }

    }
    else
    {
      return false;
    }

    // queue up transaction ids for atomic completion
    $self = new self;
    $transaction_ids = array();

    // transfer from user default to user external
    $transaction_id = self::transferHelper($amount, $user_id, null, self::$_TYPE['default'], self::$_ATTR['default'], $user_id, null, self::$_TYPE['xcredit'], null, $currency, $note, $invoice_id);
    if ($transaction_id === false)
    {
      return false;
    }
    $transaction_ids[] = $transaction_id;

    $self->readTransaction($transaction_id, false);
    $self->withdrawal_method_id = $withdrawal_method->id;
    $self->save();

    // transfer from user external to htw external
    $transaction_id = self::transferHelper($amount, $user_id, null, self::$_TYPE['xcredit'], self::$_ATTR['default'], null, null, self::$_TYPE['xcredit'], null, $currency, $note, $invoice_id);
    if ($transaction_id === false)
    {
      return false;
    }
    $transaction_ids[] = $transaction_id;

    $self->readTransaction($transaction_id);
    $self->withdrawal_method_id = $withdrawal_method->id;
    $self->save();

    $self->readTransaction($transaction_id, false);
    $self->status = self::$_STATUS['external'];
    $self->save();

    // Set the status to completed
    $status = $ci->db->set('status', self::$_STATUS['completed'])->where_in('transaction_id', $transaction_ids)->where('status', self::$_STATUS['undefined'])->update($self->_table);

    // ok to return false on fail because the requested transfer will
    // still be 'undefined'
    return ($status) ? $transaction_ids : false;
  }

  /**
   * propose transfer of funds between accounts
   *
   * This function is almost the same as transfer except that the
   * transaction record is in the 'proposed' state.
   *
   * The proposed transfers from a freelancer to an employer should
   * normally be to:
   * - transfer funds into a project account
   * - transfer project account funds into the freelancer's main account
   *
   * See method transferHelper for documentation on parameters and
   * return value.
   *
   * @return mixed array|false
   */
  public static function proposeTransfer($amount, $source_user_id, $source_project_id, $source_type, $target_user_id, $target_project_id = null, $target_type = null, $currency = null, $note = null, $invoice_id = null)
  {
    $transaction_id = self::transferHelper($amount, $source_user_id, $source_project_id, $source_type, self::$_ATTR['default'], $target_user_id, $target_project_id, $target_type, null, $currency, $note, $invoice_id);
    if ($transaction_id === false)
    {
      return false;
    }

    // patch status to proposed
    $self = new self;
    $ci = &get_instance();
    $status = $ci->db->set('status', self::$_STATUS['proposed'])->where('transaction_id', $transaction_id)->update($self->_table);

    // ok to return false on fail because the requested transfer will
    // still be 'undefined'
    return ($status) ? array($transaction_id) : false;
  }

  /**
   * accept a proposed transfer
   *
   * Accept proposed (or pending) transfer with $transaction_id.  If the
   * transaction is in any other state, return false, else return a list
   * of transaction ids on success.  The transaction id must refer to an
   * 'original' transaction proposal (i.e. not a transition
   * transaction).
   *
   * There are two types of proposed transfers:
   *
   * 1) source default --> source project
   * - use user credits
   * - use user cash
   * - fund from payment method
   *
   * 2) source project --> target default
   * - use project credits
   * - use project cash
   * - use user credits
   * - use user cash
   * - fund from payment method
   *
   * For both proposed or pending transfers, if funds are already
   * available, immediately complete the transfer instead of making the
   * transfer pending.
   *
   * If funds are not already available, after a proposed transfer is
   * accepted, immediately create records balancing out the proposed
   * transfer and post a pending transfer matching the proposed
   * transfer.  If the transfer is already pending, rewrite the payment
   * method.
   *
   * See method transitionHelper for documentation on how the proposed
   * transfer transitions to the accepted state, and for return values.
   *
   * See method fundProject for a discussion on $autofund, except for
   * this function, $autofund MUST be either an integer, or a payment
   * method object.
   *
   * @param integer
   * @param bool
   * @param mixed
   * @return mixed array|false
   */
  public static function acceptTransfer($transaction_id, $use_credits = true, $autofund = true)
  {
    // read the transaction id and create records to balance that
    // transaction
    $source = new self;
    if (!$source->readTransaction($transaction_id))
    {
      return false;
    }

    $target = $source->otherEntry();
    if (!$target)
    {
      return false;
    }

    // Make sure that this transaction is an 'original' transaction in
    // the proposed or pending states.
    if
      (
        (
          ($source->status != self::$_STATUS['proposed']) &&
          ($source->status != self::$_STATUS['pending'])
        ) ||
        ($target->status != $source->status)
      )
    {
      return false;
    }

    // list of transaction ids to return
    $transaction_ids = array();

    // payment amount
    $payment_amount = $source->debit;;

    // check to see if enough funds are available in the user's main
    // account, and optionally also check in the credit account
    // - can only use credits from the user's project account if the
    //   source is transferring to a different user id
    $use_project_balance = (($source->user_id != $target->user_id) && (!is_null($source->project_id)));
    $use_project_credits = ($use_credits && $use_project_balance);

    // call transferProject or fundProject and continue if not
    // successful
    if ($use_project_balance)
    {
      $transaction_ids = self::transferProject($target->user_id, $source->debit, $source->user_id, $source->project_id, $source->currency, null, null, $use_credits, false);

      // now that funds are in the project, transfer those funds from
      // the target user's project account to the target user's default
      // account
      if (($transaction_ids !== false) && is_null($target->project_id))
      {
        $last_transaction_ids = self::transfer($source->debit, $target->user_id, $source->project_id, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], $target->user_id, $target->project_id);
        if (!$last_transaction_ids)
        {
          self::reverseTransactionIds($transaction_ids);
          return false;
        }
        $transaction_ids = array_merge($transaction_ids, $last_transaction_ids);
      }

    }
    else
    {
      $transaction_ids = self::fundProject($target->credit, $target->user_id, $target->project_id, $target->currency, null, null, $use_credits, false);
    }

    // funding success
    if ($transaction_ids !== false)
    {
      // reverse pending transfer to balance it out
      $last_transaction_ids = self::undoTransactionIds($transaction_id);
      if (!$last_transaction_ids)
      {
        self::reverseTransactionIds($transaction_ids);
        return false;
      }
      $transaction_ids = array_merge($transaction_ids, $last_transaction_ids);

      return $transaction_ids;
    }

    // if there are not enough funds available:
    $payment_method_id = self::paymentMethodId($source->user_id, $autofund);
    switch ($source->status)
    {
      case self::$_STATUS['proposed'] :
        // if the transaction is proposed, create a pending transaction
        return ($autofund) ? self::transitionHelper($transaction_id, self::$_STATUS['pending'], null, null, null, $payment_method_id) : false;
      case self::$_STATUS['pending'] :
        // if the transaction is already pending, set the payment method
        // if it doesn't already exist
        if (empty($source->payment_method_id))
        {
          $source->payment_method_id = $payment_method_id;
          $source->save();
        }

        // do not return transaction id because we haven't actually done
        // anything...
        return array();
      default :
        // no default
    }

    // unhandled status (shouldn't get here)
    return false;
  }

  /**
   * reject a proposed transfer
   *
   * Reject a proposed transfer by balancing out the proposed transfer
   * with the inverse transaction.  Rejecting a proposal moves the
   * proposal through the proposal lifecycle and creates a new
   * transaction in the cancelled state.
   *
   * See method transitionHelper for documentation on how the proposed
   * transfer transitions to the cancelled state, and for return values.
   *
   * @param integer
   * @param string
   * @return mixed array|false
   */
  public static function rejectTransfer($transaction_id, $note = null)
  {
    // list of transaction ids to return
    $transaction_ids = array();

    // read the transaction id and create records to balance that
    // transaction
    $source = new self;
    if (!$source->readTransaction($transaction_id))
    {
      return false;
    }

    $target = new self;
    if (!$target->readTransaction($transaction_id, false))
    {
      return false;
    }

    $last_transaction_ids = self::transitionHelper($transaction_id, self::$_STATUS['cancelled']);
    if (!$last_transaction_ids)
    {
      self::reverseTransactionIds($transaction_ids);
      return false;
    }
    $transaction_ids = array_merge($transaction_ids, $last_transaction_ids);

    // Transaction has moved out of the proposed state, and into the
    // cancelled state.  Balance the cancelled state to 0.
    $last_transaction_id = self::transferHelper($target->credit, $target->user_id, $target->project_id, $target->type, $target->attr, $source->user_id, $source->project_id, $source->type, $source->attr, $source->currency, $note);
    if (!$last_transaction_id)
    {
      self::reverseTransactionIds($transaction_ids);
      return false;
    }
    $transaction_ids[] = $last_transaction_id;

    // patch status to cancelled
    $ci = &get_instance();
    $status = $ci->db->set('status', self::$_STATUS['cancelled'])->where('transaction_id', $last_transaction_id)->update($source->_table);
    if (!$status)
    {
      self::reverseTransactionIds($transaction_ids);
      return false;
    }

    return $transaction_ids;
  }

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
  public static function completeTransfer($user_id, $project_id = false, $use_credits = true)
  {
    // TODO: need to deal with all currencies later...
    return self::completeTransferByCurrency($user_id, $project_id, null, false, false, null, false, $use_credits);
  }

  /**
   * complete transfer by currency
   *
   * Helper function for completeTransfer
   */
  protected static function completeTransferByCurrency($user_id, $project_id = false, $currency = null, $attr = false, $invoice_id = false, $exclude_attr = null, $zeroBalances = false, $use_credits = true)
  {
    // initialize payment_amounts array
    $payment_method_summaries = self::paymentMethodSummaries($user_id, $project_id, $currency, $attr, $invoice_id, $exclude_attr, true);

    $payment_amounts = array();
    foreach ($payment_method_summaries as $payment_method_id => $payment_method_data)
    {
      $payment_amounts[$payment_method_id] = 0;
    }

    // Go through the list of project balances and add up the charge
    // amounts for each project.  Each charge amount will need to be
    // debitted later.
    $project_balances = self::projectBalances($user_id, $project_id, $currency, $attr, $invoice_id, $exclude_attr, $zeroBalances, $use_credits);

    $default_payment_method = self::paymentMethodId($user_id);

    foreach ($project_balances as $temp_project_id => $project_data)
    {
      if (!$use_credits)
      {
        $project_data->credits = 0;
      }

      // keep track of the original credits, discount and default so
      // that we can figure out how much of each is used
      $project_data->original_credits = $project_data->credits;
      $project_data->original_discount = $project_data->discount;
      $project_data->original_default = $project_data->default;

      // handle negative project default and credit amounts: these are
      // charged to the default payment method
      if ($project_data->credits < 0)
      {
        $payment_amounts[$default_payment_method] += $project_data->credits;
        $project_data->credits = 0;
      }

      if ($project_data->default < 0)
      {
        $payment_amounts[$default_payment_method] += $project_data->default;
        $project_data->default = 0;
      }

      // if we have a negative pending amount (which means that we need
      // to fund the project) use project default and credit amounts
      if ($project_data->pending < 0)
      {
        $amount = $project_data->pending * -1;
        if ($amount <= $project_data->credits)
        {
          $project_data->credits = $amount;
          $project_data->discount = 0;
          $project_data->default = 0;
        }
        elseif ($amount <= ($project_data->credits + $project_data->discount))
        {
          $project_data->discount = $amount - $project_data->credits;
          $project_data->default = 0;
        }
        elseif ($amount <= ($project_data->credits + $project_data->discount + $project_data->default))
        {
          $project_data->default = $amount - $project_data->credits - $project_data->discount;
        }
        else
        {
          // use local credits, discount, default

          // re-order payment_methods so that the default payment method
          // is first so that we can use it to absorb any project
          // default or credit amounts
          if (array_key_exists($default_payment_method, $project_data->payment_methods))
          {
            $temp = $project_data->payment_methods[$default_payment_method];
            unset($project_data->payment_methods[$default_payment_method]);

            arsort($project_data->payment_methods);
            $project_data->payment_methods[$default_payment_method] = $temp;
            $project_data->payment_methods = array_reverse($project_data->payment_methods, true);
          }
          else
          {
            asort($project_data->payment_methods);
          }

          // keep track of the original credits, discount and default so
          // that we can figure out how much of each is used
          $temp_credits = $project_data->credits;
          $temp_discount = $project_data->discount;
          $temp_default = $project_data->default;

          // add up amounts for each payment method id
          // - payment method amounts are negative because they
          //   represent how much can be withdrawn from each payment
          //   method
          foreach ($project_data->payment_methods as $payment_method_id => $payment_method_amount)
          {
            // credits
            if (($temp_credits > 0) && ($payment_method_amount < 0))
            {
              if ($payment_method_amount + $temp_credits >= 0)
              {
                $temp_credits += $payment_method_amount;
                $payment_method_amount = 0;
              }
              else
              {
                $payment_method_amount += $temp_credits;
                $temp_credits = 0;
              }

            }

            // discount
            if (($temp_discount > 0) && ($payment_method_amount < 0))
            {
              if ($payment_method_amount + $temp_discount >= 0)
              {
                $temp_discount += $payment_method_amount;
                $payment_method_amount = 0;
              }
              else
              {
                $payment_method_amount += $temp_discount;
                $temp_discount = 0;
              }

            }

            // default
            if (($temp_default > 0) && ($payment_method_amount < 0))
            {
              if ($payment_method_amount + $temp_default >= 0)
              {
                $temp_default += $payment_method_amount;
                $payment_method_amount = 0;
              }
              else
              {
                $payment_method_amount += $temp_default;
                $temp_default = 0;
              }

            }

            // write-back
            $payment_amounts[$payment_method_id] += $payment_method_amount;
          }

          // track the charge amounts used
          $project_data->credits -= $temp_credits;
          $project_data->discount -= $temp_discount;
          $project_data->default -= $temp_default;
        }

      }

      // write-back because we'll need to transition credit and discount
      // amounts later
      $project_balances[$temp_project_id] = $project_data;
    }

    // offset payment amounts by any global credits, discount, or
    // default available
    if (array_key_exists('NULL', $project_balances))
    {
      $default_balance = $project_balances['NULL'];

      // calculate available amounts to offset
      $temp_credits = ($default_balance->original_credits < 0) ? 0 : $default_balance->original_credits - $default_balance->credits;
      $temp_discount = ($default_balance->original_discount < 0) ? 0 : $default_balance->original_discount - $default_balance->discount;
      $temp_default = ($default_balance->original_default < 0) ? 0 : $default_balance->original_default - $default_balance->default;

      if ($temp_credits || $temp_discount || $temp_default)
      {
        // re-order payment_methods so that the default payment method
        // is first so that we can use it to absorb any project default
        // or credit amounts
        if (array_key_exists($default_payment_method, $payment_amounts))
        {
          $temp = $payment_amounts[$default_payment_method];
          unset($payment_amounts[$default_payment_method]);

          arsort($payment_amounts);
          $payment_amounts[$default_payment_method] = $temp;
          $payment_amounts = array_reverse($payment_amounts, true);
        }
        else
        {
          asort($payment_amounts);
        }

        // payment_method_amount will be negative if it needs to be
        // funded
        foreach ($payment_amounts as $payment_method_id => $payment_method_amount)
        {
          // credits
          if (($temp_credits > 0) && ($payment_method_amount < 0))
          {
            if ($payment_method_amount + $temp_credits >= 0)
            {
              $temp_credits += $payment_method_amount;
              $payment_method_amount = 0;
            }
            else
            {
              $payment_method_amount += $temp_credits;
              $temp_credits = 0;
            }

          }

          // discount
          if (($temp_discount > 0) && ($payment_method_amount < 0))
          {
            if ($payment_method_amount + $temp_discount >= 0)
            {
              $temp_discount += $payment_method_amount;
              $payment_method_amount = 0;
            }
            else
            {
              $payment_method_amount += $temp_discount;
              $temp_discount = 0;
            }

          }

          // default
          if (($temp_default > 0) && ($payment_method_amount < 0))
          {
            if ($payment_method_amount + $temp_default >= 0)
            {
              $temp_default += $payment_method_amount;
              $payment_method_amount = 0;
            }
            else
            {
              $payment_method_amount += $temp_default;
              $temp_default = 0;
            }

          }

          // write-back because we'll be using this value next
          $payment_amounts[$payment_method_id] = $payment_method_amount;
        }

        // write back charge amounts
        $default_balance->credits += ($default_balance->original_credits - $default_balance->credits) - $temp_credits;
        $default_balance->discount += ($default_balance->original_discount - $default_balance->discount) - $temp_discount;
        $default_balance->default += ($default_balance->original_default - $default_balance->default) - $temp_default;
      }

      $project_balances['NULL'] = $default_balance;
    }


    // list of transaction ids to return
    $transaction_ids = array();

    // charge each payment method only if it needs funding
    // - these amounts go into the user's default account
    foreach ($payment_amounts as $payment_method_id => $payment_method_amount)
    {
      if ($payment_method_amount < 0)
      {
        $payment_method_amount *= -1;
        if ($payment_method_amount > self::$_TOLERANCE)
        {
          $last_transaction_ids = self::fundUser($payment_method_amount, $user_id, $payment_method_id, $currency);
          if (!$last_transaction_ids)
          {
            self::reverseTransactionIds($transaction_ids);
            return false;
          }
          $transaction_ids = array_merge($transaction_ids, $last_transaction_ids);
        }

      }

    }

    // post amounts from the user's account into project accounts only
    // if there is a negative pending amount
    foreach ($project_balances as $temp_project_id => $project_data)
    {
      // already called fundUser for null project_id
      if ($temp_project_id == 'NULL')
      {
        continue;
      }

      if ($project_data->pending < 0)
      {
        $amount = $project_data->pending * -1;
        $last_transaction_ids = self::fundProject($amount, $user_id, $temp_project_id, $currency, null, null, $use_credits, false);
        if (!$last_transaction_ids)
        {
          self::reverseTransactionIds($transaction_ids);
          return false;
        }
        $transaction_ids = array_merge($transaction_ids, $last_transaction_ids);
      }

    }

    // apply credits and discounts
    if (array_key_exists('NULL', $project_balances))
    {
      $default_balance = $project_balances['NULL'];
      unset($project_balances['NULL']);

      // sort $project_balances to make things predictable
      ksort($project_balances);
      foreach ($project_balances as $temp_project_id => $project_data)
      {
        // use project credits
        if ($project_data->credits > 0)
        {
          $last_transaction_ids = self::useCredits($project_data->credits, $user_id, $temp_project_id, $currency);
          if (!$last_transaction_ids)
          {
            self::reverseTransactionIds($transaction_ids);
            return false;
          }
          $transaction_ids = array_merge($transaction_ids, $last_transaction_ids);

          $project_data->pending -= $project_data->credits;
        }

        // use project discount
        if ($project_data->discount > 0)
        {
          $last_transaction_ids = self::useDiscount($project_data->discount, $user_id, $temp_project_id, $currency);
          if (!$last_transaction_ids)
          {
            self::reverseTransactionIds($transaction_ids);
            return false;
          }
          $transaction_ids = array_merge($transaction_ids, $last_transaction_ids);

          $project_data->pending -= $project_data->discount;
        }

        // apply global credits (if possible)
        if (($default_balance->credits > 0) && ($project_data->pending > 0))
        {
          $amount = ($default_balance->credits < $project_data->pending) ? $default_balance->credits : $project_data->pending;
          $default_balance->credits -= $amount;
          $project_data->pending -= $amount;

          $last_transaction_ids = self::transferAndReplaceWithCredits($amount, $user_id, null, $temp_project_id, $currency);
          if (!$last_transaction_ids)
          {
            self::reverseTransactionIds($transaction_ids);
            return false;
          }
          $transaction_ids = array_merge($transaction_ids, $last_transaction_ids);
        }

        // apply global discount (if possible)
        if (($default_balance->discount > 0) && ($project_data->pending > 0))
        {
          $amount = ($default_balance->discount < $project_data->pending) ? $default_balance->discount : $project_data->pending;
          $default_balance->discount -= $amount;
          $project_data->pending -= $amount;

          $last_transaction_ids = self::transferAndReplaceWithDiscount($amount, $user_id, null, $temp_project_id, $currency);
          if (!$last_transaction_ids)
          {
            self::reverseTransactionIds($transaction_ids);
            return false;
          }
          $transaction_ids = array_merge($transaction_ids, $last_transaction_ids);
        }

      }

    }

    // convert pending transactions into completed transactions
    $last_transaction_ids = self::completeTransferConvertPending($project_id, $currency);
    if (!$last_transaction_ids)
    {
      self::reverseTransactionIds($transaction_ids);
      return false;
    }
    $transaction_ids = array_merge($transaction_ids, $last_transaction_ids);

    return $transaction_ids;
  }

  /**
   * convert pending to completed transfers
   *
   * Balance 'pending' rows and create analogous 'completed' rows.
   * Payment method ids and notes are copied for the source debit row.
   *
   * @param integer
   * @return array|false
   */
  protected static function completeTransferConvertPending($project_id, $currency = null)
  {
    $transaction_ids = self::listTransactionIds(false, $project_id, false, self::$_STATUS['pending'], $currency, false, false, self::$_ATTR['completed'] | self::$_ATTR['reversed']);
    $transaction_pairs = self::listTransactionPairs($transaction_ids);
    if (empty($transaction_pairs))
    {
      return false;
    }

    $new_transaction_ids = array();
    foreach ($transaction_pairs as $transaction_id => $transaction_pair)
    {
      $source = new self;
      $target = new self;

      if
        (
          (
            ($transaction_pair[0]->status == self::$_STATUS['proposed']) ||
            ($transaction_pair[1]->status == self::$_STATUS['proposed'])
          ) &&
          ($transaction_pair[0]->user_id === $transaction_pair[1]->user_id) &&
          ($transaction_pair[0]->project_id === $transaction_pair[1]->project_id) &&
          ($transaction_pair[0]->type === $transaction_pair[1]->type) &&
          ($transaction_pair[0]->attr === $transaction_pair[1]->attr)
        )
      {
        // handle the case where the row is a status change (from
        // proposed into pending)
        $idx = ($transaction_pair[0]->status == self::$_STATUS['pending']) ? 0 : 1;

        // move from pending to completed, so initialize on the half that
        // contains the pending state
        $source->load($transaction_pair[$idx]);
        $target->load($transaction_pair[$idx]);

        // clear ids so that we can rewrite
        $source->id = null;
        $target->id = null;

        $source->setModified();
        $target->modified = $source->modified;

        // we don't expect half-transactions to fail so we won't check
        // for failures or reverse transactions
        if ($idx == 0)
        {
          $source->status = self::$_STATUS['completed'];
          $source->save();
          $source->transaction_id = $source->id;
          $source->save();

          $target->transaction_id = $source->transaction_id;
          list($target->debit, $target->credit) = array($target->credit, $target->debit);
          $target->payment_method_id = null;
          $target->note = null;
          $target->save();
        }
        else
        {
          list($source->debit, $source->credit) = array($source->credit, $source->debit);
          $source->save();
          $source->transaction_id = $source->id;
          $source->save();

          $target->transaction_id = $source->transaction_id;
          $target->status = self::$_STATUS['completed'];
          $target->save();
        }

        // store new transaction ids in list to update
        $new_transaction_ids[] = $source->transaction_id;
      }
      elseif
        (
          ($transaction_pair[0]->status == self::$_STATUS['proposed']) &&
          ($transaction_pair[1]->status == self::$_STATUS['proposed']) &&
          (
            ($transaction_pair[0]->user_id !== $transaction_pair[1]->user_id) ||
            ($transaction_pair[0]->project_id !== $transaction_pair[1]->project_id) ||
            ($transaction_pair[0]->type !== $transaction_pair[1]->type) ||
            ($transaction_pair[0]->attr !== $transaction_pair[1]->attr)
          )
        )
      {
        // handle the case where the row is a transfer (from one
        // user/project account to another)
        $last_transaction_ids = self::transitionHelper($transaction_pair[0]->transaction_id, self::$_STATUS['completed']);
        if (!$last_transaction_ids)
        {
          self::reverseTransactionIds($new_transaction_ids);
          return false;
        }
        $new_transaction_ids = array_merge($new_transaction_ids, $last_transaction_ids);
      }

    }

    // operate on all affected transaction ids
    $transaction_ids = array_merge($transaction_ids, $new_transaction_ids);

    // set 'completed' attribute bit to indicate that we don't want to
    // process these transactions again
    $ci = &get_instance();
    $status = $ci->db->set('attr', 'attr|' . self::$_ATTR['completed'], false)->where_in('transaction_id', $transaction_ids)->where('status <>', self::$_STATUS['proposed'])->update($source->_table);
    if (!$status)
    {
      self::reverseTransactionIds($new_transaction_ids);
      return false;
    }

    return $new_transaction_ids;
  }

  /**
   * utility function to set the 'modified' field
   *
   * Return date string for 'now'.
   *
   * @return string
   */
  protected function setModified()
  {
    $this->modified = date('Y-m-d H:i:s');
    return $this->modified;
  }

  /**
   * return a valid currency or the default currency if the requested
   * currency is invalid
   *
   * @param string
   * @return string
   */
  protected static function currency($currency = null)
  {
    if (empty($currency))
    {
      return self::$_CURRENCY_DEFAULT;
    }

    $currency = strtolower($currency);
    if (in_array($currency, self::$_CURRENCY))
    {
      return $currency;
    }

    return self::$_CURRENCY_DEFAULT;
  }

  /**
   * prepare standard filter
   *
   * Used by:
   * - summary
   * - balance
   * - currencies
   *
   * In general, for all parameters, if the parameter is false, do not
   * filter by that parameter.  If the parameter is an array, filter
   * using the 'IN' operator.
   *
   * - If user id is false, include all user ids (useful for getting the
   *   balance on a project).  If user is null, get the account balance
   *   for the system.
   * - Filter by project id.  Project id may be null.
   * - Filter by type.
   * - If status is null, include completed transactions only, else
   *   filter by status.
   * - Use default currency if $currency is empty (and not false).  The
   *   default value for this parameter is null (not false), so the
   *   default currency is normally in use.  Currency must be a string
   *   of length 2 (2 letter country code) and may not be an array.
   * - If attr is false, include all attributes.  Else if attr is a
   *   numeric value, match all flags, else if attr is an array, match
   *   any flags.
   *   - if exclude_attr is null, only include non-reversed rows.
   *   - if exclude_attr is false, include all atributes.  Else if
   *     exclude_attr is a numeric value, exclude all flag, else if
   *     exclude_attr is an array, match if any flags are excluded.
   *
   * Returns code igniter db object that has filters attached.
   *
   * @param mixed integer|false
   * @param mixed integer|false
   * @param mixed integer|false
   * @param mixed integer|false
   * @param mixed string|null
   * @param mixed integer|array|false
   * @param mixed integer|false
   * @param mixed integer|array|false|null
   * @return object
   */
  protected static function ledgerFilter($user_id = false, $project_id = false, $type = false, $status = null, $currency = null, $attr = false, $invoice_id = false, $exclude_attr = null)
  {
    $ci = &get_instance();

    if (is_array($user_id))
    {
      $ci->db->where_in('user_id', $user_id);
    }
    elseif ($user_id !== false)
    {
      $ci->db->where('user_id', $user_id);
    }

    if (is_array($project_id))
    {
      $ci->db->where_in('project_id', $project_id);
    }
    elseif ($project_id !== false)
    {
      $ci->db->where('project_id', $project_id);
    }

    if (is_array($type))
    {
      $ci->db->where_in('type', $type);
    }
    elseif ($type !== false)
    {
      $ci->db->where('type', $type);
    }

    $status = (is_null($status)) ? self::$_STATUS['completed'] : $status;
    if (is_array($status))
    {
      $ci->db->where_in('status', $status);
    }
    elseif ($status !== false)
    {
      $ci->db->where('status', $status);
    }

    if ($currency !== false)
    {
      $ci->db->where('currency', self::currency($currency));
    }

    // if $attr is an array, sum up all the attribute flags and see if
    // any of the attributes are set, else match all attributes
    if (is_array($attr))
    {
      $flags = 0;
      foreach ($attr as $flag)
      {
        $flags += is_numeric($flag) ? $flag : self::$_ATTR[$flag];
      }

      $ci->db->where("(attr & $flags) > 0");
    }
    elseif (!empty($attr))
    {
      $attr = (int)$attr;
      $ci->db->where("(attr & $attr) = $attr");
    }

    if ($invoice_id !== false)
    {
      $ci->db->where('invoice_id', $invoice_id);
    }

    // if $exclude_attr is an array, sum up all the attribute flags and
    // see if any of the attributes are not set, else check to see if
    // all attributes are cleared
    if (is_null($exclude_attr))
    {
      $exclude_attr = self::$_ATTR['reversed'];
      $ci->db->where("(attr & $exclude_attr) = 0");
    }
    elseif (is_array($exclude_attr))
    {
      $flags = 0;
      foreach ($attr as $flag)
      {
        $flags += is_numeric($flag) ? $flag : self::$_ATTR[$flag];
      }

      $ci->db->where("(attr & $flags) <> $flags");
    }
    elseif (!empty($exclude_attr))
    {
      $exclude_attr = (int)$exclude_attr;
      $ci->db->where("(attr & $exclude_attr) = 0");
    }

    $self = new self;
    $ci->db->from($self->_table);

    return $ci->db;
  }

  /**
   * helper method used by *Summaries methods that need to group by
   * $group_by
   *
   * $db is a database object returned by self::ledgerFilter.  Do not
   * group if $group_by is null.  If $group_by is an array, group by
   * multiple fields and return an array with the same number of
   * dimensions as the number of elements in the group by field.  A
   * string group by is converted into an array.
   *
   * $group_null works like $group_by except that it includes the null
   * value of a group field.  If $group_null is empty, ignore the null
   * value.  If $group_null is true, include all null values.
   *
   * Returns array of (group_by_field => summary_object).
   *
   * @param object
   * @param mixed string|array
   * @param mixed string|array
   * @param bool
   * @return array
   */
  protected static function groupBySummaryHelper($db, $group_by = null, $group_null = null, $zeroBalances = false)
  {
    // group fields and include grouped fields in query
    if (!empty($group_by))
    {
      if (is_string($group_by))
      {
        $group_by = preg_split('/[\s,]/', $group_by, -1, PREG_SPLIT_NO_EMPTY);
      }

      // handle group_null exclusions
      if (empty($group_null))
      {
        $group_null = array();
      }
      elseif ($group_null === true)
      {
        $group_null = $group_by;
      }
      elseif (is_string($group_null))
      {
        $group_null = preg_split('/[\s,]/', $group_null, -1, PREG_SPLIT_NO_EMPTY);
      }

      foreach ($group_by as $group)
      {
        if (!in_array($group, $group_null))
        {
          $db->where($group . ' IS NOT NULL');
        }

        $db->group_by($group)->select($group);
      }

    }

    // make sure $group_null is initialized because we'll be using it
    // later
    $group_null = (is_array($group_null)) ? $group_null : array();

    $results = $db->select('COUNT(*) AS `count`')->select_sum('debit')->select_sum('credit')->get()->result();

    // construct multi-dimensional return array
    $arr = array();
    foreach ($results as $result)
    {
      $obj = new stdClass();

      $obj->count = (int)$result->count;
      $obj->debit = (empty($result->debit)) ? 0 : (double)$result->debit;
      $obj->credit = (empty($result->credit)) ? 0 : (double)$result->credit;
      $obj->balance = $result->credit - $result->debit;

      if ($zeroBalances || $obj->balance)
      {
        if (empty($group_by))
        {
          $arr[] = $obj;
        }
        else
        {
          // iterate through the list of group-by's to get to the leaf
          // of the multi-dimensional array
          $count = count($group_by);

          $temp = &$arr;
          foreach ($group_by as $group)
          {
            // ignore nulls
            if (empty($result->$group))
            {
              if (!in_array($group, $group_null))
              {
                break;
              }

              // make things easier by using the special string 'NULL'
              // for null
              $result->$group = 'NULL';
            }

            $count--;
            if ($count == 0)
            {
              // set the current leaf node
              $temp[$result->$group] = $obj;
            }
            else
            {
              // iterate to get to the next node, but don't clobber the
              // next node if it already exists
              if (!array_key_exists($result->$group, $temp))
              {
                $temp[$result->$group] = array();
              }

              $temp = &$temp[$result->$group];
            }

          }

        }

      }

    }

    return $arr;
  }

  /**
   * helper function for transfer and proposeTransfer
   *
   * Source and target user and project ids are converted to null if
   * they are empty.  Target project id, type, and attr default to the
   * same project id, type, and attr as the source if they are not
   * specified.
   *
   * If $amount < 0, transferHelper is called with a positive amount and
   * he source and target fields are switched.
   *
   * Does NOT check to see if funds are available.
   *
   * Return transaction ids or false on error.
   *
   * @param double amount
   * @param integer source_user_id
   * @param integer source_project_id
   * @param integer source_type
   * @param integer source_attr
   * @param integer target_user_id
   * @param integer target_project_id
   * @param integer target_type
   * @param integer target_attr
   * @param string currency
   * @param string note
   * @param integer invoice_id
   * @return mixed integer|false
   */
  protected static function transferHelper($amount, $source_user_id, $source_project_id, $source_type, $source_attr, $target_user_id, $target_project_id = null, $target_type = null, $target_attr = null, $currency = null, $note = null, $invoice_id = null)
  {
    // handle empty parameters
    $source_user_id = empty($source_user_id) ? null : $source_user_id;
    $source_project_id = empty($source_project_id) ? null : $source_project_id;
    $source_type = empty($source_type) ? self::$_TYPE['default'] : $source_type;
    $source_attr = empty($source_attr) ? self::$_ATTR['default'] : $source_attr;

    $target_user_id = empty($target_user_id) ? null : $target_user_id;
    $target_project_id = (empty($target_project_id) && (!is_null($target_project_id))) ? $source_project_id : $target_project_id;
    $target_type = is_null($target_type) ? $source_type : $target_type;
    $target_attr = is_null($target_attr) ? $source_attr : $target_attr;

    // handle for negative amounts
    if ($amount < 0)
    {
      return self::transferHelper($amount * -1, $target_user_id, $target_project_id, $target_type, $target_attr, $source_user_id, $source_project_id, $source_type, $source_attr, $currency, $note);
    }

    // source entry
    $source = new self;

    $source->setModified();
    $source->status = self::$_STATUS['undefined'];
    $source->type = $source_type;
    $source->user_id = $source_user_id;
    $source->project_id = $source_project_id;
    $source->currency = self::currency($currency);
    $source->debit = $amount;
    $source->credit = 0;
    $source->attr = $source_attr;
    $source->note = $note;
    $source->invoice_id = $invoice_id;

    if (!$source->save())
    {
      return false;
    }

    // patch transaction_id into $source
    $source->transaction_id = $source->id;

    if (!$source->save())
    {
      return false;
    }

    // target entry
    $target = new self;

    $target->modified = $source->modified;
    $target->transaction_id = $source->transaction_id;
    $target->status = $source->status;
    $target->type = $target_type;
    $target->user_id = $target_user_id;
    $target->project_id = $target_project_id;
    $target->currency = $source->currency;
    $target->debit = 0;
    $target->credit = $amount;
    $target->attr = $target_attr;
    $target->note = null;
    $target->invoice_id = $invoice_id;

    if (!$target->save())
    {
      return false;
    }

    return $source->transaction_id;
  }

  /**
   * helper function to transfer between states
   *
   * Transfer between states by balancing funds across states in a 3
   * step process so that the new state has the same balance as the old
   * state.  The old state is assumed from the $transaction_id, and the
   * new state is $status.
   *
   * If $amount is null, transition the entire amount, else transition
   * $amount only.
   *
   * If $type is null, use the same type as source and target, else use
   * the specified type.
   *
   * $payment_method_id is attached to "*s(2)".  This is useful if the
   * type being transitioned to is 'pending'.  To propagate a note
   * between states, the source note is attached to the "*s(2)" state.
   * This takes care of moving from 'proposed' to 'completed' because
   * the final debit contains the appropriate note.  Moving from
   * 'proposed' to 'pending' puts the note in the 'pending's debit so
   * the note will need to be further propagated to the completed state
   * by method completeTransfer.  The easiest way to do this is to rely
   * on the fact that 'pending' "*s(2)" rows will have an attached
   * transaction id.
   *
   * Return the transaction id of the last balancing transaction or
   * false on error.
   *
   * If $want_all_ids is true, return an array of all transaction ids.
   *
   * The form of the transactions is as follows:
   *
   * Debits | Credits
   * -------+--------+
   *   s(1) | t(1)   | starting state
   * -------+--------+
   *  *s(2) | s(1)   | new transaction records
   *   t(1) | t(2)   |
   * -------+--------+
   *   s(2) | t(2)   | effective end state
   *
   * @param integer transaction_id
   * @param integer status
   * @param double amount
   * @param integer type
   * @param integer payment_method_id
   * @return mixed array|false
   */
  protected static function transitionHelper($transaction_id, $status, $amount = null, $type = null, $attr = null, $payment_method_id = null)
  {
    // read source transaction id
    $source = new self;
    if (!$source->readTransaction($transaction_id))
    {
      return false;
    }

    $target = new self;
    if (!$target->readTransaction($transaction_id, false))
    {
      return false;
    }

    // holds all transaction ids
    $transaction_ids = array();

    // get amount
    $amount = (is_null($amount)) ? $source->debit : $amount;

    // create records to balance that transaction by modifying the
    // existing records
    $temp_status = $source->status;
    $temp_type = $source->type;
    $temp_attr = $source->attr;

    $source->id = null;
    $source->setModified();
    $source->status = $status;
    $source->type = (is_null($type)) ? $source->type : $type;
    $source->attr = (is_null($attr)) ? $source->attr : $attr;
    $source->debit = $amount;
    $source->credit = 0;
    $source->payment_method_id = (is_null($payment_method_id)) ? $source->payment_method_id : $payment_method_id;
    $source->save();
    $source->transaction_id = $source->id;
    $source->save();

    $source->id = null;
    $source->status = $temp_status;
    $source->type = $temp_type;
    $source->attr = $temp_attr;
    $source->debit = 0;
    $source->credit = $amount;
    $source->payment_method_id = null;
    $source->note = null;
    $source->save();

    $transaction_ids[] = $source->transaction_id;

    $target->id = null;
    $target->modified = $source->modified;
    $target->debit = $amount;
    $target->credit = 0;
    $target->save();
    $target->transaction_id = $target->id;
    $target->save();

    $target->id = null;
    $target->status = $status;
    $target->type = (is_null($type)) ? $target->type : $type;
    $target->attr = (is_null($attr)) ? $target->attr : $attr;
    $target->debit = 0;
    $target->credit = $amount;
    $target->save();

    $transaction_ids[] = $target->transaction_id;

    // we don't expect half-transactions to fail so we won't check for
    // failures or reverse transactions
    return $transaction_ids;
  }

  /**
   * get payment method id
   *
   * Get payment method from $payment_method.  $payment_method may be
   * an integer, object, or true.
   *
   * If payment_method doesn't match ther user_id, return null.  For
   * efficiency, only check for a user id match if payment_method is
   * an object (and the data is already available).  Return null on
   * error to indicate that there is no payment method.
   *
   * @param integer
   * @param mixed true|object|integer
   * @return mixed integer|null
   */
  protected static function paymentMethodId($user_id, $payment_method = true)
  {
    if (empty($payment_method))
    {
      return null;
    }
    elseif (is_numeric($payment_method))
    {
      return $payment_method;
    }
    elseif (is_object($payment_method))
    {
      return ($payment_method->user_id == $user_id) ? $payment_method->id : null;
    }

    // get default payment method
    $ci = &get_instance();
    $user = $ci->load->model_temp('HTW_User', true);

    $user->read($user_id);
    if ($user->exists())
    {
      $payment_method = $user->primaryPaymentMethod();
      return ($payment_method->exists()) ? $payment_method->id : null;
    }

    // error...
    return null;
  }

  /**
   * charge a payment method
   *
   * Charge a payment method for $amount (where $amount must be a
   * positive integer.
   *
   * $payment_method may be an integer payment method id, a payment
   * method object, an array to pass into addPaymentMethod, or a boolean
   * value.
   *
   * Return payment method id if the payment method was successfully
   * charged (else return false).
   *
   * For unit testing, do not try to charge any profiles, but
   * immediately return true.  This means that the payment profiles will
   * not be created properly, but that should not affect the ledger test
   * itself.  $payment_method should still be valid in this case.
   *
   * @param double
   * @param integer
   * @param bool|integer|object|array
   * @return integer|false
   */
  protected static function chargePaymentMethod($amount, $user_id, $payment_method = true)
  {
    if (($amount <= 0) || empty($payment_method))
    {
      return false;
    }

    $ci = &get_instance();

    // if $payment_method is an array, load the user with $user_id to
    // add a new payment method, and automatically charge that profile.
    if (is_array($payment_method))
    {
      $user = $ci->load->model_temp('htw_user', true);

      $user->read($user_id);
      if (!$user->exists())
      {
        return false;
      }

      // special exception for unit testing
      if (defined('CIUnit_Version'))
      {
        $payment_method = $ci->load->model_temp('PaymentMethod', true);
        $payment_method->save();
        return $payment_method->id;
      }

      $payment_method = $user->addPaymentMethod($payment_method, $amount);
      $status = $payment_method;
    }
    else
    {
      // load payment method if payment_method is an id
      if ($payment_method === true)
      {
        // get default payment method
        $user = $ci->load->model_temp('HTW_User', true);

        $user->read($user_id);
        if (!$user->exists())
        {
          return false;
        }

        $payment_method = $user->primaryPaymentMethod();
      }
      elseif (is_numeric($payment_method))
      {
        $payment_method_id = $payment_method;
        $payment_method = $ci->load->model_temp('PaymentMethod', true);
        $payment_method->read($payment_method_id);
      }

      if ((!is_object($payment_method)) || (!$payment_method->exists()))
      {
        return false;
      }

      // check for mismatched users
      if ($user_id != $payment_method->user_id)
      {
        return false;
      }

      // special exception for unit testing
      if (defined('CIUnit_Version'))
      {
        return $payment_method->id;
      }

      // charge profile
      $status = $payment_method->chargeProfile($amount);
    }

    return ($status) ? $payment_method->id : false;
  }

  public function validateChild()
  {
    // @TODO: validateChild not implement yet...
    $valid = true;
    return $valid;
  }

}
