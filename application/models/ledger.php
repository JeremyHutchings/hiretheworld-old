<?
/**
 * the ledger model
 *
 * This class manages the table for ledger.
 *
 * This table works like a double entry accounting table.  An account is
 * determined by the tuple: (type, user_id, project_id).  All accounts
 * are sub-accounts of a user_id.  The 'type' field allows the
 * flexibility to distinguish between e.g. a user's default account and
 * their HTW credits account.
 *
 * Transaction times are recorded in the 'modified' field.  This value
 * should not be changed once the transaction record is created.  A
 * transaction is in the 'proposed' state if the second entry in a
 * transaction pair has a null 'modified' value.  Completed transactions
 * will always have two valid 'modified' values.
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
 * should be scanned for normal summary queries.
 *
 * Debit and credit amounts are currently restricted in the table
 * definition to decimal(8,2) or less than abs 1e6.  If we ever have
 * million dollar transactions, someone can afford to update this limit.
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
  /** @var integer each transaction pair has the same transaction id*/
  var $transaction_id;
  /** @var integer status of the transaction e.g. proposed, completed, disputed, rejected... */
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
  /** @var string */
  var $note;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;

  /** @var static array */
  static $_STATUS = array(
    'undefined' => 0,
    'completed' => 1,
    'proposed'  => 2,
    'disputed'  => 3,
    'rejected'  => 4,
  );

  /** @var static array */
  static $_TYPE = array(
    'default'   => 0,
    'credits'   => 1,
  );

  /** @var string */
  static $_CURRENCY_DEFAULT = 'us';
  /** @var static array */
  static $_CURRENCY = array(
    'us',
    'ca',
  );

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
   * Return object if the read was successful or false if not.
   *
   * @param integer
   * @param bool
   * @return mixed object|false
   */
  public function readTransaction($transaction_id, $first = true)
  {
    $ci = &get_instance();
    $result = $ci->db->where('transaction_id', $transaction_id)->get($this->_table)->result();

    switch (count($result))
    {
      case 1 :
        if (!$first)
        {
          $this->clear();
          return false;
        }

        $row = $result[0];
        break;
      case 2 :
        $row = ($first) ? $result[0] : $result[1];
        break;
      default :
        // invalid transaction id because not exactly 1 or 2 rows
        $this->clear();
        return false;
    }

    return $this->load($row);
  }

  /**
   * close date of a transaction
   *
   * A transaction is completed only if this function returns a valid
   * date.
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
   * - If status is false, include completed transactions only, else
   *   filter by status.
   * - Use default currency if $currency is empty (and not false).  The
   *   default value for this parameter is null (not false), so the
   *   default currency is normally in use.  Currency must be a string
   *   of length 2 (2 letter country code) and may not be an array.
   *
   * Returns code igniter db object that has filters attached.
   *
   * @param mixed integer|false
   * @param mixed integer|false
   * @param mixed integer|false
   * @param mixed integer|false
   * @param mixed string|null
   * @return object
   */
  protected static function ledgerFilter($user_id = false, $project_id = false, $type = false, $status = false, $currency = null)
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

    $status = ($status === false) ? self::$_STATUS['completed'] : $status;
    if (is_array($status))
    {
      $ci->db->where_in('status', $status);
    }
    else
    {
      $ci->db->where('status', $status);
    }

    if ($currency !== false)
    {
      $ci->db->where('currency', self::currency($currency));
    }

    $self = new self;
    $ci->db->from($self->_table);

    return $ci->db;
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
  public static function summary($user_id = false, $project_id = false, $type = false, $status = false, $currency = null)
  {
    $db = self::ledgerFilter($user_id, $project_id, $type, $status, $currency);
    $result = $db->select('COUNT(*) AS `count`')->select_sum('debit')->select_sum('credit')->get()->row();
    if ($result)
    {
      $result->count = (int)$result->count;
      $result->debit = (empty($result->debit)) ? 0 : (double)$result->debit;
      $result->credit = (empty($result->credit)) ? 0 : (double)$result->credit;
      $result->balance = $result->credit - $result->debit;

      return $result;
    }

    return false;
  }

  /**
   * get the total account balance for an account
   *
   * See method summary() for parameter definitions.  Returns the
   * balance part of summary().
   */
  public static function balance($user_id = false, $project_id = false, $type = false, $status = false, $currency = null)
  {
    $summary = self::summary($user_id, $project_id, $type, $status, $currency);
    return ($summary === false) ? false : $summary->balance;
  }

  /**
   * get consolidated balance from user's default and credit accounts
   *
   * Only completed transactions are considered.
   *
   * @param mixed integer|null
   * @param mixed
   * @return mixed double|false
   */
  public static function userBalance($user_id, $project_id = null, $currency = null)
  {
    return self::balance($user_id, $project_id, array(self::$_TYPE['default'], self::$_TYPE['credits']), false, $currency);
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
  public static function currencies($user_id = false, $project_id = false, $type = false, $status = false)
  {
    $db = self::ledgerFilter($user_id, $project_id, $type, $status, false);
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
   * list matching transactions
   *
   * See method ledgerFilter for parameter definitions.
   *
   * Return query result or false if no results.
   *
   * @return mixed array|false
   */
  public static function listTransactions($user_id = false, $project_id = false, $type = false, $status = false, $currency = null)
  {
    $db = self::ledgerFilter($user_id, $project_id, $type, $status, $currency);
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
  public static function listTransactionIds($user_id = false, $project_id = false, $type = false, $status = false, $currency = null)
  {
    $db = self::ledgerFilter($user_id, $project_id, $type, $status, $currency);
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
    if (is_numeric($transaction_ids))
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
   * transfer funds between accounts
   *
   * General transfer function creates a transaction pair and transfers
   * funds from the source account to the target account.  The
   * transaction will be marked complete if the method returns with a
   * value greater than 0.
   *
   * Source and target user and project ids are converted to null if
   * they are empty.  Target project id and type default to the same
   * project id and type as the source if they are not specified.
   *
   * Does NOT check to see if funds are available.
   *
   * Return the transaction id or null on error.
   *
   * @param double amount
   * @param integer source_user_id
   * @param integer source_project_id
   * @param integer source_type
   * @param integer target_user_id
   * @param integer target_project_id
   * @param integer target_type
   * @param string currency
   * @param string note
   * @return integer
   */
  public static function transfer($amount, $source_user_id, $source_project_id, $source_type, $target_user_id, $target_project_id = null, $target_type = null, $currency = null, $note = null)
  {
    // handle empty parameters
    $source_user_id = empty($source_user_id) ? null : $source_user_id;
    $source_project_id = empty($source_project_id) ? null : $source_project_id;
    $source_type = empty($source_type) ? self::$_TYPE : $source_type;

    $target_user_id = empty($target_user_id) ? null : $target_user_id;
    $target_project_id = empty($target_project_id) ? $source_project_id : $target_project_id;
    $target_type = empty($target_type) ? $source_type : $target_type;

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
    $source->note = $note;

    if (!$source->save())
    {
      return 0;
    }

    // patch transaction_id into $source
    $source->transaction_id = $source->id;

    if (!$source->save())
    {
      return 0;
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
    $target->note = null;

    if (!$target->save())
    {
      return 0;
    }

    // both transactions were successful, so patch the status to
    // completed
    $ci = &get_instance();
    $ci->db->set('status', self::$_STATUS['completed'])->where('transaction_id', $source->transaction_id)->update($source->_table);

    return $source->transaction_id;
  }

  /**
   * add funds into an account from htw credits
   *
   * Add $amount in $currency into the credit account of $user_id.  Set
   * the type to 1.
   *
   * HTW credits come directly from the system credit account.  This
   * account is tracked like any other account, but no limit should be
   * enforced.
   *
   * Return the transaction id or null on error.
   *
   * @param double
   * @param integer
   * @param string
   * @return integer
   */
  public static function addCredits($amount, $user_id, $project_id = null, $currency = null, $note = null)
  {
    return self::transfer($amount, null, null, self::$_TYPE['credits'], $user_id, $project_id, self::$_TYPE['credits'], $currency, $note);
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
   * associated with $payment_method.  Set the type to 0.
   *
   * Return the transaction id or null on error.
   *
   * @param double
   * @param object
   * @param string
   * @param string
   * @return integer
   */
  public static function fundUser($amount, $payment_method, $currency = null, $note = null)
  {
    $currency = self::currency($currency);
  }

  /**
   * fund sub-account
   *
   * Fund a project sub-account from the default account.  If
   * $use_credits is true, use any amount from the user's credits
   * subaccount first.
   *
   * This checks the balance of the user's default account first and
   * returns an error if there are not enough funds.
   *
   * Return the transaction id or null on error.
   *
   * @param double
   * @param integer
   * @param integer
   * @param string
   * @param string
   * @param bool
   * @return integer
   */
  public static function fundProject($amount, $user_id, $project_id, $currency = null, $note = null, $use_credits = true)
  {
  }

  /**
   * transfer within a project
   *
   * Transfer funds from one user to another user within the same
   * project.  Any credits are transferred last.
   *
   * This checks the balance of the user's default account first and
   * returns an error if there are not enough funds.
   *
   * Return the transaction id or null on error.
   *
   * @param integer
   * @param double
   * @param integer
   * @param integer
   * @param string
   * @param string
   * @param bool
   * @return integer
   */
  public static function transferProject($recipient, $amount, $user_id, $project_id, $currency = null, $note = null, $use_credits = true)
  {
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
    if (is_null($currency))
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

  public function validateChild()
  {
    // @TODO: validateChild not implement yet...
    $valid = true;
    return $valid;
  }

}
