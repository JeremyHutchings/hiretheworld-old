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
 * Employers are allowed to fund projects with HTW credits.  These
 * will remain as credits until they are transferred to another user.
 * In general, credits only turn into cash when they are transferred to
 * another user.
 *
 * All public methods that return transaction ids will return an array
 * of all transaction ids that have been posted as a result of the
 * method call.  Unless otherwise noted, if a method fails and returns
 * false, it will reverse all the transactions it was responsible for so
 * that the state of the ledger is consistent with the state of the
 * ledger before the method call.
 *
 * On a call to completeTransfer, all pending transactions attempt to
 * resolve.  Available credits, discounts, and default amounts are used
 * in order.  Any outstanding balance is funded from the specified
 * payment method.
 *
 * Account balances are not recalculated on each charge to a payment
 * method.  This means that a user may not use funds that he is in the
 * process of receiving, so if he needs to transfer $x to another user,
 * that amount will be charged to his payment method even if he will
 * receive the same amount in the same call to completeTransfer.
 *
 * If a charge to a payment method fails, all transactions related to
 * that payment method will not complete, and transactions that use that
 * payment method remain pending.  All other transactions will complete
 * normally.
 *
 * !!! IMPORTANT !!!  Because queued transactions will try to complete
 * immediately if possible, the order of transactions matters!  Debits
 * should be requested against a project account before credits are
 * transferred in.  This will ensure that any credits transferred into a
 * project account will not get used immediately.
 *
 * See the end of this file for expected usage scenarios.
 *
 * Note: use floating point utilities at the end of this class for
 * comparisons to ensure consistent results.
 *
 * methods that begin with x_ work on the self-joined version of the
 * ledger table using the following view:
 *
 * SELECT src.id AS id, src.modified AS modified, src.transaction_id AS transaction_id, src.status AS status, src.type AS src_type, dst.type AS dst_type, src.user_id AS src_user_id, src.project_id AS src_project_id, dst.user_id AS dst_user_id, dst.project_id AS dst_project_id, src.currency AS currency, src.debit AS amount, src.attr AS src_attr, dst.attr AS dst_attr, src.payment_method_id AS payment_method_id, src.note AS note, src.invoice_id AS invoice_id, src.parent_id AS parent_id FROM ledger AS src INNER JOIN ledger AS dst ON src.transaction_id = dst.transaction_id AND src.id <> dst.id AND src.id = src.transaction_id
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
  /** @var integer parent transaction id*/
  var $parent_id;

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

    'external'    => 4096,  // set if this is an external transation that should not normally be reversed
    'cancelled'   => 8192,  // set if a proposed transaction was cancelled
    'completed'   => 16384, // set if a pending transaction has been completed
    'reversed'    => 32768, // set if a transaction has been reversed
  );

  // tolerance when comparing floating point numbers
  /** @var static float */
  protected static $_TOLERANCE = 1e-10;

  // cache of payment method ids
  private static $_PAYMENT_METHOD_ID_CACHE = array();

  // list of payment method ids to fail - unit testing support only
  private static $_PAYMENT_METHOD_FAIL_LIST = array();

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
   * This method returns a new object.  The currently loaded object is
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
   * add null transaction - useful for debugging
   *
   * Return transaction id, but not as an array.
   *
   * @param string
   * @return integer
   */
  public static function nullTransaction($note)
  {
    return self::transferHelperPrimitive(0, null, null, null, null, null, null, null, null, null, $note);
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
  public static function summary($user_id = false, $project_id = false, $type = false, $status = null, $currency = null, $attr = false, $invoice_id = false, $parent_id = false, $exclude_attr = null)
  {
    $db = self::ledgerFilter($user_id, $project_id, $type, $status, $currency, $attr, $invoice_id, $parent_id, $exclude_attr);
    $summary = self::groupBySummaryHelper($db, null, null, true);

    return (count($summary)) ? $summary[0] : false;
  }

  /**
   * get the total account balance for an account
   *
   * See method summary() for parameter definitions.  Returns the
   * balance part of summary().
   */
  public static function balance($user_id = false, $project_id = false, $type = false, $status = null, $currency = null, $attr = false, $invoice_id = false, $parent_id = false, $exclude_attr = null)
  {
    $summary = self::summary($user_id, $project_id, $type, $status, $currency, $attr, $invoice_id, $parent_id, $exclude_attr);
    return ($summary === false) ? false : $summary->balance;
  }

  /**
   * self joined version of balance
   *
   * Note that some combinations of parameters will produce a result
   * that isn't very useful.
   */
  public static function x_balance($src_user_id, $src_project_id, $dst_user_id, $dst_project_id, $src_type = false, $dst_type = false, $status = null, $currency = null, $src_attr = false, $dst_attr = false, $invoice_id = false, $parent_id = false, $exclude_attr = null)
  {
    $db = self::x_ledgerFilter($src_user_id, $src_project_id, $dst_user_id, $dst_project_id, $src_type, $dst_type, $status, $currency, $src_attr, $dst_attr, $invoice_id, $parent_id, $exclude_attr);
    $summary = self::groupBySummaryHelper($db, null, null, true, false, true);

    return (count($summary)) ? $summary[0]->balance : false;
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
  public static function userBalance($user_id, $project_id = null, $currency = null, $attr = false, $invoice_id = false, $parent_id = false, $exclude_attr = null)
  {
    return self::balance($user_id, $project_id, self::$_TYPE['default'], null, $currency, $attr, $invoice_id, $parent_id, $exclude_attr);
  }

  /**
   * get summaries by project
   *
   * If $zero_balances is true, include records with zero balances, else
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
  public static function projectSummaries($user_id = false, $project_id = false, $type = false, $status = null, $currency = null, $attr = false, $invoice_id = false, $parent_id = false, $exclude_attr = null, $zero_balances = false, $include_nulls = false)
  {
    $db = self::ledgerFilter($user_id, $project_id, $type, $status, $currency, $attr, $invoice_id, $parent_id, $exclude_attr);
    return self::groupBySummaryHelper($db, 'project_id', $include_nulls, $zero_balances);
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
    return self::projectSummaries($user_id, $project_id, false, self::$_STATUS['pending'], $currency, self::$_ATTR['default'], false, false, null, false, true);
  }

  /**
   * get completed balances by user, project, and attr
   *
   * Incude the null project, but don't include the null user.
   *
   * See method projectSummaries for parameter definitions.
   *
   * @return array (user, project => balances objct)
   */
  public static function balanceByUserProjectAttr($user_id = false, $project_id = false, $currency = null, $use_credits = true, $zero_balances = false)
  {
    $db = self::ledgerFilter($user_id, $project_id, false, self::$_STATUS['completed'], $currency, false);
    $temp = self::groupBySummaryHelper($db, 'user_id, project_id, attr', true, $zero_balances, true);

    unset($temp['NULL']);

    // name the attributes
    $arr = array();
    foreach ($temp as $temp_user_id => $temp_projects)
    {
      foreach ($temp_projects as $temp_project_id => $temp_attrs)
      {
        $obj = new stdClass;

        $obj->default = 0;
        $obj->credits = 0;
        $obj->discount = 0;

        // need to go through each attribute value separately because an
        // attribute may be in more than one enumerated attribute value
        foreach ($temp_attrs as $temp_attr => $temp_attr_value)
        {
          if ($temp_attr & self::$_ATTR['default'])
          {
            $obj->default += $temp_attr_value;
          }
          elseif ($temp_attr & self::$_ATTR['htwcredit'])
          {
            $obj->credits += $temp_attr_value;
          }
          elseif ($temp_attr & self::$_ATTR['htwdiscount'])
          {
            $obj->discount += $temp_attr_value;
          }

        }

        if (!$use_credits)
        {
          $obj->credits = 0;
        }

        $arr[$temp_user_id][$temp_project_id] = $obj;
      }

    }

    return $arr;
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
  public static function paymentMethodSummaries($user_id = false, $project_id = false, $currency = null, $attr = false, $invoice_id = false, $parent_id = false, $exclude_attr = null, $zero_balances = false)
  {
    $db = self::ledgerFilter($user_id, $project_id, false, self::$_STATUS['pending'], $currency, $attr, $invoice_id, $parent_id, $exclude_attr);
    return self::groupBySummaryHelper($db, 'payment_method_id, project_id', true, $zero_balances);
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
  public static function paymentMethodSummariesByBalance($user_id = false, $project_id = false, $currency = null, $attr = false, $invoice_id = false, $parent_id = false, $exclude_attr = null, $zero_balances = false, $defaultLast = true, $includeBalances = true)
  {
    $data = self::paymentMethodSummaries($user_id, $project_id, $currency, $attr, $invoice_id, $parent_id, $exclude_attr, $zero_balances);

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
      $ordered[$key] = self::roundExternal($data[$key]);

      if ($includeBalances)
      {
        $ordered[$key]['balance'] = self::roundExternal($value);
      }

    }

    if ($includeBalances)
    {
      $ordered['balance'] = self::roundExternal($total);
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
  public static function projectBalances($user_id, $project_id = false, $currency = null, $attr = false, $invoice_id = false, $parent_id = false, $exclude_attr = null, $zero_balances = false, $use_credits = true)
  {
    // pending charges
    $pending_balances = self::pendingProjectSummaries($user_id, $project_id, $currency);

    // available credits by project
    $credit_balances = ($use_credits) ? self::projectSummaries($user_id, $project_id, self::$_TYPE['default'], self::$_STATUS['completed'], $currency, self::$_ATTR['htwcredit'], $invoice_id, $parent_id, $exclude_attr, $zero_balances, true) : array();

    // available discount by project
    $discount_balances = self::projectSummaries($user_id, $project_id, self::$_TYPE['default'], self::$_STATUS['completed'], $currency, self::$_ATTR['htwdiscount'], $invoice_id, $parent_id, $exclude_attr, $zero_balances, true);

    // available default by project
    $default_balances = self::projectSummaries($user_id, $project_id, self::$_TYPE['default'], self::$_STATUS['completed'], $currency, self::$_ATTR['default'], $invoice_id, $parent_id, $exclude_attr, $zero_balances, true);

    // payment method summaries
    $payment_method_summaries = self::paymentMethodSummaries($user_id, $project_id, $currency, $attr, $invoice_id, $parent_id, $exclude_attr, $zero_balances);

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

      if ($zero_balances || $obj->pending || $obj->credits || $obj->discount || $obj->default)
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
  public static function types($user_id = false, $project_id = false, $status = null, $currency = false, $attr = false, $invoice_id = false, $parent_id = false, $exclude_attr = null)
  {
    $db = self::ledgerFilter($user_id, $project_id, false, $status, $currency, $attr, $invoice_id, $parent_id, $exclude_attr);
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
  public static function currencies($user_id = false, $project_id = false, $type = false, $status = null, $attr = false, $invoice_id = false, $parent_id = false, $exclude_attr = null)
  {
    $db = self::ledgerFilter($user_id, $project_id, $type, $status, false, $attr, $invoice_id, $parent_id, $exclude_attr);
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
  public function attributes($user_id = false, $project_id = false, $type = false, $status = null, $currency = false, $invoice_id = false, $parent_id = false, $exclude_attr = null)
  {
    $db = self::ledgerFilter($user_id, $project_id, $type, $status, $currency, $invoice_id, $parent_id, $exclude_attr);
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
  public static function listTransactions($user_id = false, $project_id = false, $type = false, $status = null, $currency = null, $attr = false, $invoice_id = false, $parent_id = false, $exclude_attr = null)
  {
    $db = self::ledgerFilter($user_id, $project_id, $type, $status, $currency, $attr, $invoice_id, $parent_id, $exclude_attr);
    $results = $db->get()->result();

    return (count($results)) ? $results : false;
  }

  /**
   * self joined version of listTransactions
   */
  public static function x_listTransactions($src_user_id = false, $src_project_id = false, $dst_user_id = false, $dst_project_id = false, $src_type = false, $dst_type = false, $status = null, $currency = null, $src_attr = false, $dst_attr = false, $invoice_id = false, $parent_id = false, $exclude_attr = null)
  {
    $db = self::x_ledgerFilter($src_user_id, $src_project_id, $dst_user_id, $dst_project_id, $src_type, $dst_type, $status, $currency, $src_attr, $dst_attr, $invoice_id, $parent_id, $exclude_attr);
    $db = self::x_stdSelect();

    $results = $db->get()->result();

    return (count($results)) ? $results : false;
  }

  /**
   * list matching transaction ids
   *
   * See method ledgerFilter for parameter definitions.
   *
   * Like listTransactions, but only returns distinct transaction ids.
   * Array format is ($key => $key).
   *
   * @return mixed array|false
   */
  public static function listTransactionIds($user_id = false, $project_id = false, $type = false, $status = null, $currency = null, $attr = false, $invoice_id = false, $parent_id = false, $exclude_attr = null)
  {
    $db = self::ledgerFilter($user_id, $project_id, $type, $status, $currency, $attr, $invoice_id, $parent_id, $exclude_attr);
    $results = $db->distinct()->select('transaction_id')->get()->result();

    if (count($results))
    {
      $ci = &get_instance();
      $ci->load->helper('array');

      $temp_ids = extract_subelements_from_array($results, 'transaction_id');
      $transaction_ids = array();
      foreach ($temp_ids as $value)
      {
        $transaction_ids[$value] = $value;
      }

      return $transaction_ids;
    }

    return false;
  }

  /**
   * self joined version of listTransactionIds
   */
  public static function x_listTransactionIds($src_user_id = false, $src_project_id = false, $dst_user_id = false, $dst_project_id = false, $src_type = false, $dst_type = false, $status = null, $currency = null, $src_attr = false, $dst_attr = false, $invoice_id = false, $parent_id = false, $exclude_attr = null)
  {
    $db = self::x_ledgerFilter($src_user_id, $src_project_id, $dst_user_id, $dst_project_id, $src_type, $dst_type, $status, $currency, $src_attr, $dst_attr, $invoice_id, $parent_id, $exclude_attr);
    $db->select('src.transaction_id AS transaction_id');

    $results = $db->get()->result();

    if (count($results))
    {
      $ci = &get_instance();
      $ci->load->helper('array');

      $temp_ids = extract_subelements_from_array($results, 'transaction_id');
      $transaction_ids = array();
      foreach ($temp_ids as $value)
      {
        $transaction_ids[$value] = $value;
      }

      return $transaction_ids;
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
      $transaction_ids = array($transaction_ids => $transaction_ids);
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
   *
   * If $include_externals is true, also reverse transaction marked with
   * the 'external' attribute.
   *
   * Return the list of new transactions, or false on error.
   *
   * @param mixed integer|string|array
   * @param bool
   * @return mixed array|false
   */
  public static function undoTransactionIds($transaction_ids, $include_externals = false)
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

      // if not $include_externals
      if ((!$include_externals) && (($source->attr & self::$_ATTR['external']) || $target->attr & self::$_ATTR['external']))
      {
        continue;
      }

      // swap debits and credits for each row
      list($source->debit, $source->credit) = array($source->credit, $source->debit);
      list($target->debit, $target->credit) = array($target->credit, $target->debit);

      // write into new rows (must assume that save is always successful
      // for now, or else we need to find a way to reverse a failed
      // reverse)
      // - parent transaction id points to the transaction that we are
      //   undoing
      $source->parent_id = $source->transaction_id;
      $target->parent_id = $target->transaction_id;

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
      self::pushTransactions($new_transaction_ids, $source->transaction_id);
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
   *
   * If $include_externals is true, also reverse transaction marked with
   * the 'external' attribute.
   *
   * Return the number of transactions successfully reversed.
   *
   * @param mixed integer|string|array
   * @return mixed integer|false
   */
  public static function reverseTransactionIds($transaction_ids, $include_externals = false)
  {
    $transaction_ids = (is_array($transaction_ids)) ? $transaction_ids : array($transaction_ids => $transaction_ids);

    $new_transaction_ids = self::undoTransactionIds($transaction_ids, $include_externals);
    if (empty($new_transaction_ids))
    {
      return false;
    }

    // set 'reversed' attribute bit to indicate that we don't want to
    // see these transactions in invoices
    self::pushTransactions($transaction_ids, $new_transaction_ids);
    $self = new self;

    $ci = &get_instance();

    if (!$include_externals)
    {
      $ci->db->where('(attr & ' . self::$_ATTR['external'] . ') = 0');
    }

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
  public static function reverseTransactions($user_id = false, $project_id = false, $type = false, $status = null, $currency = null, $attr = false, $invoice_id = false, $parent_id = false, $exclude_attr = null)
  {
    // listTransactionIds excludes the reversed attribute by default so
    // the $exclude_attr parameter is not passed in
    $transaction_ids = self::listTransactionIds($user_id, $project_id, $type, $status, $currency, $attr, $invoice_id, $parent_id, $exclude_attr);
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
   * General transfer method creates a transaction pair and transfers
   * funds from the source account to the target account.  The
   * transaction will be marked complete if the method returns with a
   * non-null value.
   *
   * See method transferHelper for documentation on parameters and
   * return value.
   *
   * Transfers from $source_user_id === null always go through as
   * specified.  If the $source_user_id is an integer, the following
   * rules are applied:
   *
   * - if the type changes, do a transfer to change types, then continue
   *   with the specified transfer
   *
   * @return mixed array|false
   */
  public static function transfer($amount, $source_user_id, $source_project_id, $source_type, $source_attr, $target_user_id, $target_project_id = null, $target_type = null, $target_attr = null, $currency = null, $note = null, $invoice_id = null, $parent_id = null)
  {
    $transaction_ids = array();

    if (is_null($source_user_id))
    {
      // case: transfer from HTW
      $transaction_id = self::transferHelperPrimitive($amount, $source_user_id, $source_project_id, $source_type, $source_attr, $target_user_id, $target_project_id, $target_type, $target_attr, $currency, $note, $invoice_id, $parent_id);
      if (self::pushTransactions($transaction_ids, $transaction_id) === false)
      {
        return false;
      }

    }
    else
    {
      // case: default
      $transaction_id = self::transferHelper($amount, $source_user_id, $source_project_id, $source_type, $source_attr, $target_user_id, $target_project_id, $target_type, $target_attr, $currency, $note, $invoice_id, $parent_id);
      if (self::pushTransactions($transaction_ids, $transaction_id) === false)
      {
        return false;
      }

    }

    // if the transfer doesn't do anything, we don't need to set the
    // status of the transaction rows to complete because there will not
    // be any transaction rows
    if (count($transaction_ids) == 0)
    {
      return array();
    }

    // patch status to completed
    $self = new self;
    $ci = &get_instance();
    $status = $ci->db->set('status', self::$_STATUS['completed'])->where_in('transaction_id', $transaction_ids)->update($self->_table);

    // ok to return false on fail because the requested transfer will
    // still be 'undefined'
    return ($status) ? $transaction_ids : false;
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
  public static function addCredits($amount, $user_id, $project_id = null, $currency = null, $note = null, $invoice_id = null, $parent_id = null)
  {
    return self::transfer($amount, null, null, self::$_TYPE['htwcredit'], self::$_ATTR['htwcredit'], $user_id, $project_id, self::$_TYPE['default'], self::$_ATTR['htwcredit'], $currency, $note, $invoice_id, $parent_id);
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
  public static function useCredits($amount, $user_id, $project_id = null, $currency = null, $note = null, $invoice_id = null, $parent_id = null)
  {
    return self::transfer($amount, $user_id, $project_id, self::$_TYPE['default'], self::$_ATTR['htwcredit'], $user_id, $project_id, null, self::$_ATTR['default'], $currency, $note, $invoice_id, $parent_id);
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
  public static function useDiscount($amount, $user_id, $project_id = null, $currency = null, $note = null, $invoice_id = null, $parent_id = null)
  {
    return self::transfer($amount, $user_id, $project_id, self::$_TYPE['default'], self::$_ATTR['htwdiscount'], $user_id, $project_id, null, self::$_ATTR['default'], $currency, $note, $invoice_id, $parent_id);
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
  public static function addDiscount($amount, $user_id, $project_id = null, $currency = null, $note = null, $invoice_id = null, $parent_id = null)
  {
    return self::transfer($amount, null, null, self::$_TYPE['htwcredit'], self::$_ATTR['htwdiscount'], $user_id, $project_id, self::$_TYPE['default'], null, $currency, $note, $invoice_id, $parent_id);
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
  public static function fundUser($amount, $user_id, $payment_method = true, $currency = null, $note = null, $invoice_id = null, $parent_id = null)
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
    $transaction_id = self::transferHelperPrimitive($amount, null, null, self::$_TYPE['xdebit'], self::$_ATTR['default'] | self::$_ATTR['external'], $user_id, null, self::$_TYPE['xdebit'], null, $currency, $note, $invoice_id, $parent_id);
    if ($transaction_id === false)
    {
      // @TODO: need to do special handling here if the transfer fails
      // because we've alrady withdrawn something from the payment
      // method
      return false;
    }
    self::pushTransactions($transaction_ids, $transaction_id);

    $self->readTransaction($transaction_id);
    $self->status = self::$_STATUS['external'];
    $self->save();

    $self->readTransaction($transaction_id, false);
    $self->payment_method_id = $payment_method_id;
    $self->save();

    $transaction_id = self::transferHelperPrimitive($amount, $user_id, null, self::$_TYPE['xdebit'], self::$_ATTR['default'], $user_id, null, self::$_TYPE['default'], null, $currency, null, $invoice_id, $parent_id);
    if ($transaction_id === false)
    {
      // @TODO: need to do special handling here if the transfer fails
      // because we've alrady withdrawn something from the payment
      // method.  It's not as bad here because there was already an
      // initial credit to the user's xdebit type.
    }
    else
    {
      self::pushTransactions($transaction_ids, $transaction_id);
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
  public static function fundProject($amount, $user_id, $project_id, $currency = null, $note = null, $invoice_id = null, $parent_id = null, $use_credits = true, $autofund = true)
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
    if (self::compareToTolerance($credits_balance + $discount_balance + $default_balance, $remaining_amount) < 0)
    {
      // try to charge payment method
      $segment_amount = $amount - ($credits_balance + $discount_balance + $default_balance);
      $remaining_amount -= $segment_amount;

      // charge payment method so that there is enough in the default
      // account to fund the project account
      $last_transaction_ids = self::fundUser($segment_amount, $user_id, $autofund, $currency, $note, $invoice_id, $parent_id);
      if (self::pushTransactions($transaction_ids, $last_transaction_ids) === false)
      {
        return false;
      }

      // transfer user default into project default
      $last_transaction_ids = self::transfer($segment_amount, $user_id, null, self::$_TYPE['default'], self::$_ATTR['default'], $user_id, $project_id, null, null, $currency, $note, $invoice_id, $parent_id);
      if (self::pushTransactions($transaction_ids, $last_transaction_ids) === false)
      {
        return false;
      }

    }

    // use user credits
    self::roundToTolerance($credits_balance);
    self::roundToTolerance($remaining_amount);
    if (($credits_balance > 0) && ($remaining_amount > 0))
    {
      $segment_amount = ($credits_balance < $remaining_amount) ? $credits_balance : $remaining_amount;
      $remaining_amount -= $segment_amount;

      // transfer user credits into project credits
      $last_transaction_ids = self::transfer($segment_amount, $user_id, null, self::$_TYPE['default'], self::$_ATTR['htwcredit'], $user_id, $project_id, null, null, $currency, $note, $invoice_id, $parent_id);
      if (self::pushTransactions($transaction_ids, $last_transaction_ids) === false)
      {
        return false;
      }

    }

    // use discount
    self::roundToTolerance($discount_balance);
    self::roundToTolerance($remaining_amount);
    if (($discount_balance > 0) && ($remaining_amount > 0))
    {
      $segment_amount = ($discount_balance < $remaining_amount) ? $discount_balance : $remaining_amount;
      $remaining_amount -= $segment_amount;

      // transfer user discount into project discount
      $last_transaction_ids = self::transfer($segment_amount, $user_id, null, self::$_TYPE['default'], self::$_ATTR['htwdiscount'], $user_id, $project_id, null, null, $currency, $note, $invoice_id, $parent_id);
      if (self::pushTransactions($transaction_ids, $last_transaction_ids) === false)
      {
        return false;
      }

    }

    // use user default
    self::roundToTolerance($default_balance);
    self::roundToTolerance($remaining_amount);
    if (($default_balance > 0) && ($remaining_amount > 0))
    {
      // nothing is happening here, but $remaining_amount should be zero
      // after this
      $segment_amount = ($default_balance < $remaining_amount) ? $default_balance : $remaining_amount;
      $remaining_amount -= $segment_amount;

      // transfer the requested amount from the user's default account
      // to the project account
      $last_transaction_ids = self::transfer($segment_amount, $user_id, null, self::$_TYPE['default'], self::$_ATTR['default'], $user_id, $project_id, null, null, $currency, $note, $invoice_id, $parent_id);
      if (self::pushTransactions($transaction_ids, $last_transaction_ids) === false)
      {
        return false;
      }

    }

    // sanity check on remaining amount
    self::roundToTolerance($remaining_amount);
    if ($remaining_amount > 0)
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
   * If $type is not null and not default, also include a type
   * transition, and the end of the transfer sequence will be of $type.
   *
   * See method fundProject for a discussion on $autofund.
   *
   * Return transaction ids or false on error.
   *
   * @param integer
   * @param double
   * @param integer
   * @param integer
   * @param integer
   * @param string
   * @param string
   * @param integer
   * @param mixed double|bool
   * @param mixed integer|object|bool
   * @return mixed array|false
   */
  public static function transferProject($recipient, $amount, $user_id, $project_id, $type = null, $currency = null, $note = null, $invoice_id = null, $parent_id = null, $use_credits = true, $autofund = true)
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
    if (self::compareToTolerance($credits_balance + $discount_balance + $default_balance, $amount) < 0)
    {
      // try to fund project first
      $segment_amount = $amount - ($credits_balance + $discount_balance + $default_balance);
      $remaining_amount -= $segment_amount;

      // charge payment method so that there is enough in the default
      // account to transfer to the recipient's project account
      $last_transaction_ids = self::fundProject($segment_amount, $user_id, $project_id, $currency, $note, $invoice_id, $parent_id, $use_credits, $autofund);
      if (self::pushTransactions($transaction_ids, $last_transaction_ids) === false)
      {
        return false;
      }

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
    self::roundToTolerance($credits_balance);
    self::roundToTolerance($remaining_amount);
    if (($credits_balance > 0) && ($remaining_amount > 0))
    {
      $segment_amount = ($credits_balance < $remaining_amount) ? $credits_balance : $remaining_amount;
      $remaining_amount -= $segment_amount;

      // convert htw credits to real funds first
      $last_transaction_ids = self::useCredits($segment_amount, $user_id, $project_id, $currency);
      if (self::pushTransactions($transaction_ids, $last_transaction_ids) === false)
      {
        return false;
      }

    }

    // use discount
    self::roundToTolerance($discount_balance);
    self::roundToTolerance($remaining_amount);
    if (($discount_balance > 0) && ($remaining_amount > 0))
    {
      $segment_amount = ($discount_balance < $remaining_amount) ? $discount_balance : $remaining_amount;
      $remaining_amount -= $segment_amount;

      // convert discount to default funds first
      $last_transaction_ids = self::useDiscount($segment_amount, $user_id, $project_id, $currency);
      if (self::pushTransactions($transaction_ids, $last_transaction_ids) === false)
      {
        return false;
      }

    }

    // use user default
    self::roundToTolerance($default_balance);
    self::roundToTolerance($remaining_amount);
    if (($default_balance > 0) && ($remaining_amount > 0))
    {
      // nothing is happening here, but $remaining_amount should be zero
      // after this
      $segment_amount = ($default_balance < $remaining_amount) ? $default_balance : $remaining_amount;
      $remaining_amount -= $segment_amount;
    }

    // sanity check on remaining amount
    self::roundToTolerance($remaining_amount);
    if ($remaining_amount > 0)
    {
      self::reverseTransactionIds($transaction_ids);
      return false;
    }

    // do a type transition if necessary
    $type = (is_null($type)) ? self::$_TYPE['default'] : $type;
    if ($type != self::$_TYPE['default'])
    {
      $last_transaction_ids = self::transfer($amount, $user_id, $project_id, self::$_TYPE['default'], self::$_ATTR['default'], $user_id, $project_id, $type, null, $currency);
      if (self::pushTransactions($transaction_ids, $last_transaction_ids) === false)
      {
        return false;
      }

    }

    // transfer the requested amount from the user's project account to
    // the recipient's project account
    $last_transaction_ids = self::transfer($amount, $user_id, $project_id, $type, self::$_ATTR['default'], $recipient, $project_id, null, null, $currency, $note, $invoice_id, $parent_id);
    if (self::pushTransactions($transaction_ids, $last_transaction_ids) === false)
    {
      return false;
    }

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
  public static function withdrawProject($amount, $user_id, $project_id, $currency = null, $note = null, $invoice_id = null, $parent_id = null)
  {
    self::roundToTolerance($amount);
    if (($amount <= 0) || empty($project_id))
    {
      return false;
    }

    $default_balance = self::userBalance($user_id, $project_id, $currency, self::$_ATTR['default'], false, false, self::$_ATTR['htwcredit'] | self::$_ATTR['htwdiscount']);

    if ($amount === true)
    {
      // withdraw entire amount
      $amount = $default_balance;
      self::roundToTolerance($amount);
      if ($amount <= 0)
      {
        return false;
      }

    }
    elseif (is_numeric($amount))
    {
      // can't withdraw more than the balance
      self::roundToTolerance($default_balance);
      self::roundToTolerance($amount);
      if ($default_balance < $amount)
      {
        return false;
      }

    }
    else
    {
      return false;
    }

    // transfer from project account to user account
    return self::transfer($amount, $user_id, $project_id, self::$_TYPE['default'], self::$_ATTR['default'], $user_id, null, null, null, $currency, $note, $invoice_id, $parent_id);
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
  public static function withdrawUser($amount, $withdrawal_method, $currency = null, $note = null, $invoice_id = null, $parent_id = null)
  {
    self::roundToTolerance($amount);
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
    $default_balance = self::userBalance($user_id, null, $currency, self::$_ATTR['default'], false, false, self::$_ATTR['htwcredit'] | self::$_ATTR['htwdiscount']);

    if ($amount === true)
    {
      // withdraw entire amount
      $amount = $default_balance;
      self::roundToTolerance($amount);
      if ($amount <= 0)
      {
        return false;
      }

    }
    elseif (is_numeric($amount))
    {
      // can't withdraw more than the balance
      self::roundToTolerance($default_balance);
      self::roundToTolerance($amount);
      if ($default_balance < $amount)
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
    $transaction_id = self::transferHelperPrimitive($amount, $user_id, null, self::$_TYPE['default'], self::$_ATTR['default'], $user_id, null, self::$_TYPE['xcredit'], null, $currency, $note, $invoice_id, $parent_id);
    if ($transaction_id === false)
    {
      return false;
    }
    self::pushTransactions($transaction_ids, $transaction_id);

    $self->readTransaction($transaction_id, false);
    $self->withdrawal_method_id = $withdrawal_method->id;
    $self->save();

    // transfer from user external to htw external
    $transaction_id = self::transferHelperPrimitive($amount, $user_id, null, self::$_TYPE['xcredit'], self::$_ATTR['default'], null, null, self::$_TYPE['xcredit'], null, $currency, $note, $invoice_id, $parent_id);
    if ($transaction_id === false)
    {
      return false;
    }
    self::pushTransactions($transaction_ids, $transaction_id);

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
   * This method is almost the same as transfer except that the
   * transaction record is in the 'proposed' state.
   *
   * The proposed transfers from a freelancer to an employer should
   * normally be to:
   * - transfer funds into a project account
   * - transfer project account funds into the freelancer's main account
   *
   * If the parent id is supplied, the proposed transfer is tagged with
   * that id.  This may be used to group proposed transactions together.
   *
   * See method transferHelper for documentation on parameters and
   * return value.
   *
   * @return mixed array|false
   */
  public static function proposeTransfer($amount, $source_user_id, $source_project_id, $source_type, $target_user_id, $target_project_id = null, $target_type = null, $currency = null, $note = null, $invoice_id = null, $parent_id = null)
  {
    $transaction_id = self::transferHelperPrimitive($amount, $source_user_id, $source_project_id, $source_type, self::$_ATTR['default'], $target_user_id, $target_project_id, $target_type, null, $currency, $note, $invoice_id, $parent_id);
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
    return ($status) ? array($transaction_id => $transaction_id) : false;
  }

  /**
   * directly create a pending transfer
   *
   * Directly create a pending transfer by effectively doing what
   * proposeTransfer and acceptTransfer do together, except that
   * transfers of status 'proposed' are not created.
   *
   * If $autofund is false and there is not enough in the account to
   * cover the pendingTransfer, reverse any transactions and return
   * false.
   *
   * Type 3 transfers cannot use credits and cannot be autofunded.
   *
   * See method transferHelper for documentation on parameters and
   * return value.
   */
  public static function pendingTransfer($amount, $source_user_id, $source_project_id, $source_type, $target_user_id, $target_project_id = null, $target_type = null, $currency = null, $note = null, $invoice_id = null, $parent_id = null, $use_credits = true, $autofund = true, $force_pending = false)
  {
    $transaction_id = self::transferHelperPrimitive($amount, $source_user_id, $source_project_id, $source_type, self::$_ATTR['default'], $target_user_id, $target_project_id, $target_type, null, $currency, $note, $invoice_id, $parent_id);
    if ($transaction_id === false)
    {
      return false;
    }

    // do not attach payment method to type 3 transfers
    $source = new self;
    if
      (
        $autofund &&
        (($source_user_id != $target_user_id) || (!is_null($target_project_id)))
      )
    {
      $source->readTransaction($transaction_id);
      $source->payment_method_id = self::paymentMethodId($source_user_id, $autofund);
      $source->save();
    }

    // patch status to proposed
    $ci = &get_instance();
    $status = $ci->db->set('status', self::$_STATUS['pending'])->where('transaction_id', $transaction_id)->update($source->_table);

    if (!$status)
    {
      return false;
    }

    // call acceptTransfer to either fund the pendingTransfer directly
    // or leave it in pending
    $transaction_ids = self::acceptTransfer($transaction_id, $use_credits, $autofund, $force_pending);
    if ($transaction_ids === false)
    {
      self::reverseTransactionIds($transaction_id);
      return false;
    }

    // include the original transaction id
    return self::pushTransactions($transaction_id, $transaction_ids);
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
   * There are three types of proposed transfers:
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
   * 3) target project --> target default (user id is the same)
   * - only use user cash
   * - do not fund from payment method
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
   * this method, $autofund MUST be either an integer, or a payment
   * method object.
   *
   * If force_pending is true, acceptTransfer will force the transfer
   * into the pending state even if there are funds available.
   *
   * @param integer
   * @param bool
   * @param mixed
   * @param bool
   * @return mixed array|false
   */
  public static function acceptTransfer($transaction_id, $use_credits = true, $autofund = true, $force_pending = false)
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

    // divert to type 3 transfers if necessary
    if (($source->user_id == $target->user_id) && is_null($target->project_id))
    {
      return self::acceptTransfer_type_3($source, $target, $force_pending);
    }

    return self::acceptTransfer_type_1_2($source, $target, $use_credits, $autofund, $force_pending);
  }

  /**
   * acceptTransfer helper for type 1 and 2 transactions
   *
   * See method acceptTransfer for details
   */
  private static function acceptTransfer_type_1_2($source, $target, $use_credits = true, $autofund = true, $force_pending = false)
  {
    if ($force_pending)
    {
      return self::acceptTransfer_type_1_2_pending($source);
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
      $transaction_ids = self::transferProject($target->user_id, $source->debit, $source->user_id, $source->project_id, $source->type, $source->currency, $source->note, $source->invoice_id, $source->parent_id, $use_credits, false);

      // now that funds are in the project, transfer those funds from
      // the target user's project account to the target user's default
      // account
      if ($transaction_ids !== false)
      {
        if (is_null($target->project_id))
        {
          // Target type changes back to default EXCEPT for the null
          // user's default account.  Because this account is a sink for
          // everything, we keep the type to make extracting type
          // information easier.
          $target_type = (is_null($target->user_id) && is_null($target->project_id)) ? $source->type : self::$_TYPE['default'];

          $last_transaction_ids = self::transfer($source->debit, $target->user_id, $source->project_id, $source->type, self::$_ATTR['default'], $target->user_id, $target->project_id, $target_type, null, null, $source->note, $source->invoice_id, $source->parent_id);
          if (self::pushTransactions($transaction_ids, $last_transaction_ids) === false)
          {
            return false;
          }

        }
        elseif ($target->type != self::$_TYPE['default'])
        {
          $last_transaction_ids = self::transfer($source->debit, $source->user_id, $source->project_id, self::$_TYPE['default'], self::$_ATTR['default'], $target->user_id, $target->project_id, $target->type, null, null, $source->note, $source->invoice_id, $source->parent_id);
          if (self::pushTransactions($transaction_ids, $last_transaction_ids) === false)
          {
            return false;
          }

        }

      }

    }
    else
    {
      // using $target, but $source and $target are the same user
      $transaction_ids = self::fundProject($target->credit, $target->user_id, $target->project_id, $target->currency, null, null, null, $use_credits, false);
      if (($transaction_ids !== false) && ($target->type != self::$_TYPE['default']))
      {
        $last_transaction_ids = self::transfer($source->debit, $target->user_id, $target->project_id, self::$_TYPE['default'], self::$_ATTR['default'], $target->user_id, $target->project_id, $target->type, null, null, $source->note, $source->invoice_id, $source->parent_id);
        if (self::pushTransactions($transaction_ids, $last_transaction_ids) === false)
        {
          return false;
        }

      }

    }

    // funding success
    if ($transaction_ids !== false)
    {
      $batched_transaction_ids = $transaction_ids;

      // undo pending transfer to balance it out
      $last_transaction_ids = self::undoTransactionIds($source->transaction_id);
      if (self::pushTransactions($transaction_ids, $last_transaction_ids) === false)
      {
        return false;
      }

      // set parent transaction id so that we can reference it for
      // reporting later
      if (count($batched_transaction_ids) > 1)
      {
        self::setTransactionParentIds($batched_transaction_ids, $source->transaction_id);
      }
      else
      {
        self::setTransactionParentIds($batched_transaction_ids, $source->transaction_id, array($source, $target));
      }


      // set completed attribute for processed pending transactions
      $completed_transaction_ids = $last_transaction_ids;
      self::pushTransactions($completed_transaction_ids, $source->transaction_id);
      self::setTransactionAttr($completed_transaction_ids, self::$_ATTR['completed']);

      // return the set of transaction ids that we created
      return $transaction_ids;
    }

    // not enough funds at this point, so queue up a pending transfer
    return self::acceptTransfer_type_1_2_pending($source, $autofund);
  }

  /**
   * helper for acceptTransfer_type_3
   * - transitions to the pending state from proposed to pending
   *
   * @param object
   * @return mixed array|false
   */
  private static function acceptTransfer_type_1_2_pending($source, $autofund = true)
  {
    // not enough funds at this point, so queue up a pending transfer
    $payment_method_id = self::paymentMethodId($source->user_id, $autofund);
    if
      (
        ($payment_method_id === false) ||
        (empty($autofund) && empty($payment_method_id))
      )
    {
      return false;
    }

    switch ($source->status)
    {
      case self::$_STATUS['proposed'] :
        // if the transaction is proposed, create a pending transaction
        return ($autofund) ? self::transitionHelper($source->transaction_id, self::$_STATUS['pending'], null, null, null, $payment_method_id) : false;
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
        // error on unhandled status
        return false;
    }

  }

  /**
   * acceptTransfer helper for type 3 transactions
   *
   * See method acceptTransfer for details
   *
   * @param object
   * @param object
   * @param bool
   * @return mixed
   */
  private static function acceptTransfer_type_3($source, $target, $force_pending = false)
  {
    if ($force_pending)
    {
      return self::acceptTransfer_type_3_pending($source);
    }

    $transaction_ids = self::withdrawProject($source->debit, $source->user_id, $source->project_id, $source->currency);
    if ($transaction_ids !== false)
    {
      $batched_transaction_ids = $transaction_ids;

      // funds withdrawn: undo pending transfer to balance it out
      $last_transaction_ids = self::undoTransactionIds($source->transaction_id);
      if (self::pushTransactions($transaction_ids, $last_transaction_ids) === false)
      {
        return false;
      }

      // set parent transaction id so that we can reference it for
      // reporting later
      self::setTransactionParentIds($batched_transaction_ids, $source->transaction_id, array($source, $target));

      // set completed attribute for processed pending transactions
      $completed_transaction_ids = $last_transaction_ids;
      self::pushTransactions($completed_transaction_ids, $source->transaction_id);
      self::setTransactionAttr($completed_transaction_ids, self::$_ATTR['completed']);

      // return the set of transaction ids that we created
      return $transaction_ids;
    }

    // not enough funds at this point, so queue up a pending transfer
    return self::acceptTransfer_type_3_pending($source);
  }

  /**
   * helper for acceptTransfer_type_3
   * - transitions to the pending state from proposed to pending
   *
   * @param object
   * @return mixed array|false
   */
  private static function acceptTransfer_type_3_pending($source)
  {
    // queue up a pending transfer
    switch ($source->status)
    {
      case self::$_STATUS['proposed'] :
        // if the transaction is proposed, create a pending transaction
        $payment_method_id = null;
        return self::transitionHelper($source->transaction_id, self::$_STATUS['pending'], null, null, null, $payment_method_id);
      case self::$_STATUS['pending'] :
        // type 3 transactions have no payment method

        // do not return transaction id because we haven't actually
        // done anything...
        return array();
      default :
        // error on unhandled status
        return false;
    }

  }

  /**
   * mark proposed transfer as completed
   *
   * Mark proposed transfer as completed and add balancing transactions.
   * Return balancing transaction id.
   *
   * @param integer|array
   * @param string
   * @return mixed array|false
   */
  public static function markTransferCompleted($transaction_id, $note = null)
  {
    // array adapter for function
    if (is_array($transaction_id))
    {
      $transaction_ids = array();

      krsort($transaction_id);
      foreach ($transaction_id as $tx_id)
      {
        $transaction_ids += self::markTransferCompleted($tx_id, $note);
      }

      return $transaction_ids;
    }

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

    $last_transaction_id = self::transferHelperPrimitive($target->credit, $target->user_id, $target->project_id, $target->type, $target->attr, $source->user_id, $source->project_id, $source->type, $source->attr, $source->currency, $note, $source->invoice_id, $source->transaction_id);
    if ($last_transaction_id === false)
    {
      return false;
    }

    // patch status to proposed, attribute to completed
    $ci = &get_instance();
    $status = $ci->db->set('status', self::$_STATUS['proposed'])->set('attr', 'attr | ' . Ledger::$_ATTR['completed'], false)->where_in('transaction_id', array($transaction_id, $last_transaction_id))->update($source->_table);
    if (!$status)
    {
      return false;
    }

    return array($last_transaction_id => $last_transaction_id);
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
   * @param integer|array
   * @param string
   * @return mixed array|false
   */
  public static function rejectTransfer($transaction_id, $note = null)
  {
    // array adapter for function
    if (is_array($transaction_id))
    {
      $transaction_ids = array();

      krsort($transaction_id);
      foreach ($transaction_id as $tx_id)
      {
        $transaction_ids += self::rejectTransfer($tx_id, $note);
      }

      return $transaction_ids;
    }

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
    if (self::pushTransactions($transaction_ids, $last_transaction_ids) === false)
    {
      return false;
    }

    // Transaction has moved out of the proposed state, and into the
    // cancelled state.  Balance the cancelled state to 0.
    $last_transaction_id = self::transferHelperPrimitive($target->credit, $target->user_id, $target->project_id, $target->type, $target->attr, $source->user_id, $source->project_id, $source->type, $source->attr, $source->currency, $note, $source->invoice_id, $source->transaction_id);
    if (self::pushTransactions($transaction_ids, $last_transaction_id) === false)
    {
      return false;
    }

    // patch status to cancelled
    $ci = &get_instance();
    $status = $ci->db->set('status', self::$_STATUS['cancelled'])->where('transaction_id', $last_transaction_id)->update($source->_table);
    if (!$status)
    {
      self::reverseTransactionIds($transaction_ids);
      return false;
    }

    // patch parent ids to original transaction id
    $status = $ci->db->set('parent_id', $transaction_id)->where_in('transaction_id', $transaction_ids)->update($source->_table);
    if (!$status)
    {
      self::reverseTransactionIds($transaction_ids);
      return false;
    }

    // patch proposed attribute to cancelled
    $status = $ci->db->set('attr', 'attr | ' . Ledger::$_ATTR['cancelled'], false)->where('status', Ledger::$_STATUS['proposed'])->where_in('transaction_id', $transaction_ids + array($transaction_id => $transaction_id))->update($source->_table);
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
  protected static function completeTransferByCurrency($user_id = false, $project_id = false, $currency = null, $use_credits = true)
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
   * target project id => balance
   */
  protected static function pendingTransferRoutes($user_id = false, $project_id = false, $currency = null)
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

        $xroute[$source->user_id][$source->project_id][$target->user_id][$target->project_id]['payments'][$source->payment_method_id] = $obj;
      }

      $xroute[$source->user_id][$source->project_id][$target->user_id][$target->project_id][$source->payment_method_id] += $source->debit;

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
    }

    return (object)array(
      'pairs' => $transaction_pairs,
      'route' => $xroute,
      'charges' => $charges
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
  protected static function completeTransferProcessTransfer(&$source, &$target, &$diff1, &$diff2)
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
  protected static function completeTransferProcessProjects(&$pending, &$balances)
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
  protected static function completeTransferProcessGlobal($type, &$pending, &$balances)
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
  protected static function completeTransferProcessCharges(&$pending)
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

        $amount = $original_charges[$user_id][$payment_method_id] - $amount;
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
  protected static function completeTransferProcessOverages(&$pending, &$balances)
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
  protected function completeTransferRunCharges(&$pending, $currency = null)
  {
    $transaction_ids = array();

    $xroute = &$pending->route;
    $charges = &$pending->charges;

    foreach ($charges as $user_id => &$payment_methods)
    {
      foreach ($payment_methods as $payment_method_id => &$amount)
      {
        // don't try to run charges if there is nothing to run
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
  protected function completeTransferRunPending(&$pending, &$balances, $currency = null)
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
  protected function completeTransferPendingRouteTransactionIds($pending)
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
   * utility method to set the 'modified' field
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
   * set attributes for transactions ids
   *
   * Set the attribute fields for $transaction_ids with the contents of
   * $set.  Clear any attribute in $clear.
   *
   * $set has precedence over $clear.
   *
   * Return $transaction_ids.
   *
   * @param array
   * @param integer
   * @param integer
   * @return array
   */
  protected static function setTransactionAttr($transaction_ids, $set = false, $clear = false)
  {
    $set = (is_numeric($set)) ? $set : 0;
    $clear = (is_numeric($clear)) ? $clear : 0;

    $self = new self;

    $ci = &get_instance();
    $ci->db->set('attr', "(attr & ~$clear) | $set", false)->where_in('transaction_id', $transaction_ids)->update($self->_table);

    return $transaction_ids;
  }

  /**
   * set parent for transaction ids
   *
   * Return $transaction_ids.  If $transaction_pair is available, then
   * update type, note, and invoice id too.
   *
   * @param array
   * @param integer
   * @param array
   * @return array
   */
  protected static function setTransactionParentIds($transaction_ids, $parent_id, $transaction_pair = null)
  {
    $self = new self;

    $ci = &get_instance();

    if (is_null($transaction_pair))
    {
      $ci->db->set('parent_id', $parent_id)->where_in('transaction_id', $transaction_ids)->update($self->_table);
    }
    else
    {
      $source = $transaction_pair[0];
      $target = $transaction_pair[1];

      $ci->db->set('parent_id', $parent_id)->set('type', $source->type)->set('note', $source->note)->set('invoice_id', $source->invoice_id)->where('id = transaction_id')->where_in('transaction_id', $transaction_ids)->update($self->_table);
      $ci->db->set('parent_id', $parent_id)->set('type', $target->type)->set('note', $target->note)->set('invoice_id', $target->invoice_id)->where('id <> transaction_id')->where_in('transaction_id', $transaction_ids)->update($self->_table);
    }

    return $transaction_ids;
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
  protected static function ledgerFilter($user_id = false, $project_id = false, $type = false, $status = null, $currency = null, $attr = false, $invoice_id = false, $parent_id = false, $exclude_attr = null)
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

    if ($parent_id !== false)
    {
      $ci->db->where('parent_id', $parent_id);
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
      foreach ($exclude_attr as $flag)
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
   * self joined version of ledgerFilter
   */
  protected static function x_ledgerFilter($src_user_id = false, $src_project_id = false, $dst_user_id = false, $dst_project_id = false, $src_type = false, $dst_type = false, $status = null, $currency = null, $src_attr = false, $dst_attr = false, $invoice_id = false, $parent_id = false, $exclude_attr = null)
  {
    $ci = &get_instance();

    if (is_array($src_user_id))
    {
      $ci->db->where_in('src.user_id', $src_user_id);
    }
    elseif ($src_user_id !== false)
    {
      $ci->db->where('src.user_id', $src_user_id);
    }

    if (is_array($src_project_id))
    {
      $ci->db->where_in('src.project_id', $src_project_id);
    }
    elseif ($src_project_id !== false)
    {
      $ci->db->where('src.project_id', $src_project_id);
    }

    if (is_array($dst_user_id))
    {
      $ci->db->where_in('dst.user_id', $dst_user_id);
    }
    elseif ($dst_user_id !== false)
    {
      $ci->db->where('dst.user_id', $dst_user_id);
    }

    if (is_array($dst_project_id))
    {
      $ci->db->where_in('dst.project_id', $dst_project_id);
    }
    elseif ($dst_project_id !== false)
    {
      $ci->db->where('dst.project_id', $dst_project_id);
    }

    if (is_array($src_type))
    {
      $ci->db->where_in('src.type', $src_type);
    }
    elseif ($src_type !== false)
    {
      $ci->db->where('src.type', $src_type);
    }

    if (is_array($dst_type))
    {
      $ci->db->where_in('dst.type', $dst_type);
    }
    elseif ($dst_type !== false)
    {
      $ci->db->where('dst.type', $dst_type);
    }

    $status = (is_null($status)) ? self::$_STATUS['completed'] : $status;
    if (is_array($status))
    {
      $ci->db->where_in('src.status', $status);
    }
    elseif ($status !== false)
    {
      $ci->db->where('src.status', $status);
    }

    if ($currency !== false)
    {
      $ci->db->where('src.currency', self::currency($currency));
    }

    // if $attr is an array, sum up all the attribute flags and see if
    // any of the attributes are set, else match all attributes
    if (is_array($src_attr))
    {
      $flags = 0;
      foreach ($src_attr as $flag)
      {
        $flags += is_numeric($flag) ? $flag : self::$_ATTR[$flag];
      }

      $ci->db->where("(src.attr & $flags) > 0");
    }
    elseif (!empty($src_attr))
    {
      $src_attr = (int)$src_attr;
      $ci->db->where("(src.attr & $src_attr) = $src_attr");
    }

    if (is_array($dst_attr))
    {
      $flags = 0;
      foreach ($dst_attr as $flag)
      {
        $flags += is_numeric($flag) ? $flag : self::$_ATTR[$flag];
      }

      $ci->db->where("(dst.attr & $flags) > 0");
    }
    elseif (!empty($dst_attr))
    {
      $dst_attr = (int)$dst_attr;
      $ci->db->where("(dst.attr & $dst_attr) = $dst_attr");
    }

    if ($invoice_id !== false)
    {
      $ci->db->where('src.invoice_id', $invoice_id);
    }

    if ($parent_id !== false)
    {
      $ci->db->where('src.parent_id', $parent_id);
    }

    // if $exclude_attr is an array, sum up all the attribute flags and
    // see if any of the attributes are not set, else check to see if
    // all attributes are cleared
    if (is_null($exclude_attr))
    {
      $exclude_attr = self::$_ATTR['reversed'];
      $ci->db->where("(src.attr & $exclude_attr) = 0");
      $ci->db->where("(dst.attr & $exclude_attr) = 0");
    }
    elseif (is_array($exclude_attr))
    {
      $flags = 0;
      foreach ($exclude_attr as $flag)
      {
        $flags += is_numeric($flag) ? $flag : self::$_ATTR[$flag];
      }

      $ci->db->where("(src.attr & $flags) <> $flags");
      $ci->db->where("(dst.attr & $flags) <> $flags");
    }
    elseif (!empty($exclude_attr))
    {
      $exclude_attr = (int)$exclude_attr;
      $ci->db->where("(src.attr & $exclude_attr) = 0");
      $ci->db->where("(dst.attr & $exclude_attr) = 0");
    }

    $self = new self;
    $ci->db->from($self->_table . ' AS src')->join($self->_table . ' AS dst', 'src.transaction_id = dst.transaction_id AND src.id <> dst.id AND src.id = src.transaction_id');

    return $ci->db;
  }

  /**
   * standard select for x_ledger methods
   */
  protected static function x_stdSelect()
  {
    $ci = &get_instance();

    $ci->db->select('src.id AS id, src.modified AS modified, src.transaction_id AS transaction_id, src.status AS status, src.type AS src_type, dst.type AS dst_type, src.user_id AS src_user_id, src.project_id AS src_project_id, dst.user_id AS dst_user_id, dst.project_id AS dst_project_id, src.currency AS currency, src.debit AS amount, src.attr AS src_attr, dst.attr AS dst_attr, src.payment_method_id AS payment_method_id, src.note AS note, src.invoice_id AS invoice_id, src.parent_id AS parent_id');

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
   * If $balance_only is true, return the balance value only instead of
   * a summary object.
   *
   * If $xmode is true, summarize the 'amount' field only.
   *
   * Returns array of (group_by_field => summary_object).
   *
   * @param object
   * @param mixed string|array
   * @param mixed string|array
   * @param bool
   * @param bool
   * @param bool
   * @return array
   */
  protected static function groupBySummaryHelper($db, $group_by = null, $group_null = null, $zero_balances = false, $balance_only = false, $xmode = false)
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
    if ($xmode)
    {
      $results = $db->select('COUNT(*) AS `count`')->select_sum('src.debit')->get()->result();
    }
    else
    {
      $results = $db->select('COUNT(*) AS `count`')->select_sum('debit')->select_sum('credit')->get()->result();
    }

    // construct multi-dimensional return array
    $arr = array();
    foreach ($results as $result)
    {
      $obj = new stdClass();

      $obj->count = (int)$result->count;

      if ($xmode)
      {
        $obj->balance = (empty($result->debit)) ? 0 : self::roundExternal($result->debit);
      }
      else
      {
        $obj->debit = (empty($result->debit)) ? 0 : self::roundExternal($result->debit);
        $obj->credit = (empty($result->credit)) ? 0 : self::roundExternal($result->credit);
        $obj->balance = self::roundExternal($obj->credit - $obj->debit);
      }

      $balance = $obj->balance;
      $obj = ($balance_only) ? $balance : $obj;

      if ($zero_balances || $balance)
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
   * helper method for transfer and proposeTransfer
   *
   * Source and target user and project ids are converted to null if
   * they are empty.  Target project id, type, and attr default to the
   * same project id, type, and attr as the source if they are not
   * specified.
   *
   * If this the specified transaction will not result in any change,
   * return an empty array.  A null transaction DOES produce changes.
   *
   * If $amount < 0, transferHelper is called with a positive amount and
   * he source and target fields are switched.
   *
   * Does NOT check to see if funds are available.
   *
   * Creates a separate transaction for changes in project, attr, type,
   * user in this order.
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
   * @param integer parent_id
   * @return mixed integer|array|false
   */
  protected static function transferHelper($amount, $source_user_id, $source_project_id, $source_type, $source_attr, $target_user_id, $target_project_id = null, $target_type = null, $target_attr = null, $currency = null, $note = null, $invoice_id = null, $parent_id = null)
  {
    self::roundToTolerance($amount);

    // if $amount is 0 and we don't have a note, there is probably an
    // error somewhere, so we should log this
    if (($amount == 0) && is_null($note))
    {
      self::nullTransaction(self::stackTrace(5));
    }

    // handle empty parameters
    $source_user_id = empty($source_user_id) ? null : (int)$source_user_id;
    $source_project_id = empty($source_project_id) ? null : (int)$source_project_id;
    $source_type = empty($source_type) ? self::$_TYPE['default'] : (int)$source_type;
    $source_attr = empty($source_attr) ? self::$_ATTR['default'] : (int)$source_attr;

    $target_user_id = empty($target_user_id) ? null : (int)$target_user_id;
    $target_project_id = (empty($target_project_id) && (!is_null($target_project_id))) ? $source_project_id : $target_project_id;
    $target_type = is_null($target_type) ? $source_type : (int)$target_type;
    $target_attr = is_null($target_attr) ? $source_attr : (int)$target_attr;

    $target_project_id = (is_numeric($target_project_id)) ? (int)$target_project_id : null;

    $transaction_ids = array();

    if ($source_project_id !== $target_project_id)
    {
      $transaction_id = self::transferHelperPrimitive($amount, $source_user_id, $source_project_id, $source_type, $source_attr, $source_user_id, $target_project_id, null, null, $currency, $note, $invoice_id, $parent_id);
      if (self::pushTransactions($transaction_ids, $transaction_id) === false)
      {
        return false;
      }

      $source_project_id = $target_project_id;
      $parent_id = ($parent_id === true) ? $transaction_id : $parent_id;
    }

    if ($source_attr !== $target_attr)
    {
      $transaction_id = self::transferHelperPrimitive($amount, $source_user_id, $source_project_id, $source_type, $source_attr, $source_user_id, $target_project_id, null, $target_attr, $currency, $note, $invoice_id, $parent_id);
      if (self::pushTransactions($transaction_ids, $transaction_id) === false)
      {
        return false;
      }

      $source_attr = $target_attr;
      $parent_id = ($parent_id === true) ? $transaction_id : $parent_id;
    }

    if ($source_type !== $target_type)
    {
      $transaction_id = self::transferHelperPrimitive($amount, $source_user_id, $source_project_id, $source_type, $source_attr, $source_user_id, $target_project_id, $target_type, $target_attr, $currency, $note, $invoice_id, $parent_id);
      if (self::pushTransactions($transaction_ids, $transaction_id) === false)
      {
        return false;
      }

      $source_type = $target_type;
      $parent_id = ($parent_id === true) ? $transaction_id : $parent_id;
    }

    if ($source_user_id !== $target_user_id)
    {
      $transaction_id = self::transferHelperPrimitive($amount, $source_user_id, $source_project_id, $source_type, $source_attr, $target_user_id, $target_project_id, $target_type, $target_attr, $currency, $note, $invoice_id, $parent_id);
      if (self::pushTransactions($transaction_ids, $transaction_id) === false)
      {
        return false;
      }

      $source_user_id = $target_user_id;
      $parent_id = ($parent_id === true) ? $transaction_id : $parent_id;
    }

    return $transaction_ids;
  }

  /**
   * transfer helper primitive
   *
   * Primitive for transfer helper creates a transaction pair.
   *
   * Source and target user and project ids are converted to null if
   * they are empty.  Target project id, type, and attr default to the
   * same project id, type, and attr as the source if they are not
   * specified.
   *
   * If this the specified transaction will not result in any change,
   * return an empty array.  A null transaction DOES produce changes.
   *
   * If $amount < 0, transferHelperPrimitive is called with a positive
   * amount and the source and target fields are switched.
   *
   * If $parent_id is true, populate the parent id field with the
   * transaction id.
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
   * @param integer parent_id
   * @return mixed integer|array|false
   */
  private static function transferHelperPrimitive($amount, $source_user_id, $source_project_id, $source_type, $source_attr, $target_user_id, $target_project_id = null, $target_type = null, $target_attr = null, $currency = null, $note = null, $invoice_id = null, $parent_id = null)
  {
    self::roundToTolerance($amount);

    // if $amount is 0 and we don't have a note, there is probably an
    // error somewhere, so we should log this
    if (($amount == 0) && is_null($note))
    {
      self::nullTransaction(self::stackTrace(5));
    }

    // handle empty parameters
    $source_user_id = empty($source_user_id) ? null : (int)$source_user_id;
    $source_project_id = empty($source_project_id) ? null : (int)$source_project_id;
    $source_type = empty($source_type) ? self::$_TYPE['default'] : (int)$source_type;
    $source_attr = empty($source_attr) ? self::$_ATTR['default'] : (int)$source_attr;

    $target_user_id = empty($target_user_id) ? null : (int)$target_user_id;
    $target_project_id = (empty($target_project_id) && (!is_null($target_project_id))) ? $source_project_id : $target_project_id;
    $target_type = is_null($target_type) ? $source_type : (int)$target_type;
    $target_attr = is_null($target_attr) ? $source_attr : (int)$target_attr;

    $target_project_id = (is_numeric($target_project_id)) ? (int)$target_project_id : null;

    // return empty array if this transaction doesn't do anything and it
    // is not a note
    if (($amount != 0) && is_null($note) && ($source_user_id === $target_user_id) && ($source_project_id === $target_project_id) && ($source_type === $target_type) && ($source_attr === $target_attr))
    {
      return array();
    }

    // handle for negative amounts
    if ($amount < 0)
    {
      return self::transferHelperPrimitive($amount * -1, $target_user_id, $target_project_id, $target_type, $target_attr, $source_user_id, $source_project_id, $source_type, $source_attr, $currency, $note);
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
    $source->parent_id = ($parent_id === true) ? $source->id : $parent_id;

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
    $target->invoice_id = $source->invoice_id;
    $target->parent_id = $source->parent_id;

    if (!$target->save())
    {
      return false;
    }

    return $source->transaction_id;
  }

  /**
   * helper method to transfer between states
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
   *   t(1) | s(1)   |
   *  *s(2) | t(2)   | new transaction records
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

    // undo current transaction
    $transaction_ids = self::undoTransactionIds($transaction_id);

    // get amount
    $amount = (is_null($amount)) ? $source->debit : $amount;

    // create new transaction that is a modification of the reversed
    // transaction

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

    $target->id = null;
    $target->status = $status;
    $target->type = (is_null($type)) ? $target->type : $type;
    $target->attr = (is_null($attr)) ? $target->attr : $attr;
    $target->modified = $source->modified;
    $target->debit = 0;
    $target->credit = $amount;
    $target->transaction_id = $source->id;
    $target->save();

    self::pushTransactions($transaction_ids, $source->transaction_id);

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

    if (isset(self::$_PAYMENT_METHOD_ID_CACHE[$user_id]))
    {
      return self::$_PAYMENT_METHOD_ID_CACHE[$user_id];
    }

    // get default payment method
    $ci = &get_instance();
    $user = $ci->load->model_temp('HTW_User', true);

    $user->read($user_id);
    if ($user->exists())
    {
      $payment_method = $user->primaryPaymentMethod();
      self::$_PAYMENT_METHOD_ID_CACHE[$user_id] = ($payment_method->exists()) ? $payment_method->id : null;

      return self::$_PAYMENT_METHOD_ID_CACHE[$user_id];
    }

    // error...
    return null;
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
  protected static function reorderPaymentMethods($user_id, $payment_amounts, $order = true)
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
  protected static function reorderXRoutePaymentMethods($xroute)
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
  protected static function reorderChargesPaymentMethods($charges)
  {
    foreach ($charges as $user_id => $payment_methods)
    {
      $charges[$user_id] = self::reorderPaymentMethods($user_id, $charges[$user_id]);
    }

    return $charges;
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
    self::roundToTolerance($amount);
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
        if (in_array($payment_method->id, self::$_PAYMENT_METHOD_FAIL_LIST))
        {
          return false;
        }

        return $payment_method->id;
      }

      // charge profile
      $status = true;
      //$status = $payment_method->chargeProfile($amount);
    }

    return ($status) ? $payment_method->id : false;
  }

  public function validateChild()
  {
    // @TODO: validateChild not implement yet...
    $valid = true;
    return $valid;
  }

  /**
   * stack transaction ids
   *
   * Stack transaction ids into an associative array of form (id => id).
   *
   * $transaction_ids is an existing array.  If it is not already an
   * array, it is converted into an array if it is a positive integer.
   *
   * $new_transaction_ids is an integer or an array.  If it is an array,
   * the values will be added into $transaction_ids.
   *
   * If $new_transaction_ids is false (or is invalid transaction id),
   * $transaction_ids will be reversed, and pushTransactions will return
   * false.
   *
   * $include_externals is passed into reverseTransactionIds if
   * $new_transaction_ids is false (or invalid).
   *
   * @param array (by reference)
   * @param integer|array|false
   * @param bool
   * @return array
   */
  protected static function pushTransactions(&$transaction_ids, $new_transaction_ids, $include_externals = false)
  {
    if (!is_array($transaction_ids))
    {
      $transaction_ids = (is_numeric($transaction_ids) && ($transaction_ids > 0)) ? array($transaction_ids => $transaction_ids) : array();
    }

    if (is_numeric($new_transaction_ids))
    {
      $transaction_ids[$new_transaction_ids] = $new_transaction_ids;
    }
    elseif (is_array($new_transaction_ids))
    {
      foreach ($new_transaction_ids as $transaction_id)
      {
        $transaction_ids[$transaction_id] = $transaction_id;
      }

    }
    else
    {
      self::reverseTransactionIds($transaction_ids, $include_externals);
      return false;
    }

    return $transaction_ids;
  }

  /**
   * round to tolerance
   *
   * @param float (by reference)
   * @return float
   */
  protected static function roundToTolerance(&$value)
  {
    if (is_numeric($value))
    {
      $value = round($value, 10);
    }

    return $value;
  }

  /**
   * compare to within tolerance
   *
   * return
   *   -1 if x < y
   *    0 if x == y
   *    1 if x > y
   *
   * @param float
   * @param float
   * @return int
   */
  protected static function compareToTolerance($x, $y)
  {
    if (($x == $y) || (abs($x - $y) < self::$_TOLERANCE))
    {
      return 0;
    }
    elseif ($x < $y)
    {
      return -1;
    }
    else
    {
      return 1;
    }

  }

  /**
   * reset static variables
   */
  public static function reset()
  {
    self::$_PAYMENT_METHOD_ID_CACHE = array();
    self::$_PAYMENT_METHOD_FAIL_LIST = array();
  }

  /**
   * Support for unit testing: all payment method ids in the fail list
   * will fail on the chargeProfile step (or right before it).
   */
  public static function chargePaymentMethodForceFail($fail_list)
  {
    if (!defined('CIUnit_Version'))
    {
      echo "DO NOT CALL THIS METHOD IN PRODUCTION CODE: UNIT TESTING SUPPORT ONLY!";
      exit();
    }

    self::$_PAYMENT_METHOD_FAIL_LIST = $fail_list;
  }

  /**
   * external rounding function
   *
   * Rounding function rounds to external precision
   *
   * @param float
   * @return float
   */
  public static function roundExternal($value)
  {
    if (is_numeric($value))
    {
      $value = round($value, 2);
    }

    return $value;
  }

  /**
   * compare to external precision
   *
   * return
   *   -1 if x < y
   *    0 if x == y
   *    1 if x > y
   *
   * @param float
   * @param float
   * @return int
   */
  public static function compareExternal($x, $y)
  {
    $x = self::roundExternal($x);
    $y = self::roundExternal($y);
    if ($x == $y)
    {
      return 0;
    }
    elseif ($x < $y)
    {
      return -1;
    }
    else
    {
      return 1;
    }

  }

  /**
   * equals, to external precision
   *
   * @param float
   * @param float
   * @return bool
   */
  public static function eq($x, $y)
  {
    $x = self::roundExternal($x);
    $y = self::roundExternal($y);
    return ($x == $y);
  }

  /**
   * less than, to external precision
   *
   * @param float
   * @param float
   * @return bool
   */
  public static function lt($x, $y)
  {
    $x = self::roundExternal($x);
    $y = self::roundExternal($y);
    return ($x < $y);
  }

  /**
   * greater than, to external precision
   *
   * @param float
   * @param float
   * @return bool
   */
  public static function gt($x, $y)
  {
    $x = self::roundExternal($x);
    $y = self::roundExternal($y);
    return ($x > $y);
  }

  /**
   * less than or equals, to external precision
   *
   * @param float
   * @param float
   * @return bool
   */
  public static function le($x, $y)
  {
    $x = self::roundExternal($x);
    $y = self::roundExternal($y);
    return ($x <= $y);
  }

  /**
   * greater than or equals, to external precision
   *
   * @param float
   * @param float
   * @return bool
   */
  public static function ge($x, $y)
  {
    $x = self::roundExternal($x);
    $y = self::roundExternal($y);
    return ($x >= $y);
  }

}
/**
 * Expected usage scenarios:
 *
 * - Use nullTransaction for debugging support, and to leave notes in
 *   ledger table.
 *
 * - summary and balance may be used at any time to get the current
 *   state of the ledger.  These methods may optionally be filtered
 *   according to the parameter set in the protected method
 *   ledgerFilter.
 *
 * - listTransactions may be used to get matching transactions.  These
 *   methods are an interface to the ledgerFilter.  listTransactionPairs
 *   should be noted because it returns records grouped by transaction
 *   pair.  This allows the ledger table to be used like a single row
 *   per transaction format table (instead of the double row per
 *   transaction format).
 *
 * - undoTransactionIds and reverseTransactionIds are used to revert
 *   transactions.  Undo leaves the records 'visible' in the ledger,
 *   but reverse marks the affected records as not normally visible.
 *
 * - transfer is the most basic operation in the ledger: it moves an
 *   amount from one user/account/state to another.  E.g., this method
 *   may be used to transfer funds from a user's default account to a
 *   project account, or from a user's project account to another user's
 *   project account.  When using the transfer function, there is only
 *   one parameter for $amount, so that value is enforced to be the same
 *   on both sides of the transaction.  All the other fields may be set
 *   with custom values.  Transfers may be specified in a currency other
 *   than the default (USD), and may include an optional note or invoice
 *   id.
 *
 *   - Add/use credits/discounts are convenience methods that call
 *     transfer.
 *
 * - The set of methods fundUser, fundProject, and transferProject are
 *   immediate in that they attempt to charge a payment method if there
 *   are not enough funds available.  Existing funds are transferred if
 *   they are available.
 *
 *   - fundUser funds a user's default account
 *
 *   - fundProject funds a user's project account through his default
 *     account
 *
 *   - transferProject funds another user's project account through the
 *     source user's project account (which may also be backed by the
 *     source user's default account)
 *
 * - withdrawProject and withdrawUser transfer funds out of a user's
 *   project account to his default account, and from his default
 *   account to his external account (respectively).
 *
 * - The set of methods proposeTransfer, pendingTransfer,
 *   acceptTransfer, rejectTransfer, completeTransfer are used to
 *   queue up transfer requests.
 *
 *   - proposeTransfer queues up transfers that may be accepted or
 *     rejected (using acceptTransfer and rejectTransfer respectively).
 *     When a proposed transfer is accepted, the transfer goes into the
 *     pending state where it will get processed by completeTransfer.
 *
 *   - pendingTransfer queues up a transfer to be processed later by
 *     completeTransfer.
 *
 *   - completeTransfer should be run periodically by a cron job.  This
 *     method will charge payment methods through the payment method
 *     class.  Successful transactions are always recorded in the ledger
 *     so that we always have a record of how much money a user has in
 *     his account.  completeTransfer is implemented by a series of
 *     smaller helper methods.
 *
 * --------------------------------------------------------------------
 *
 * - The reset method is used to reset the internal state of the leger
 *   model's static variables (necessary because most of the ledger
 *   model's functions are static.
 *
 * - The method chargePaymentMethodForceFail is used to force a failure
 *   on a payment method.  This is necessary to support unit testing.
 */
