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
 * same transaction id).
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
   * return a valid currency or the default currency if the requested
   * currency is invalid
   *
   * @return string
   */
  protected function currency($currency = null)
  {
    return self::$_CURRENCY_DEFAULT;
    if (is_null($currency))
    {
      return self::$_CURRENCY_DEFAULT;
    }

  }

  /**
   * add funds into an account
   *
   * Add funds into an account.  Note that only accounts with the null
   * project_id may be funded from an external source (i.e. payment
   * method).  In normal usage, only the user's default account should
   * be funded.
   *
   * Return the amount actually funded.
   *
   * @return double
   */
  public function addFunds($user_id, $amount, $currency = null)
  {
    echo $this->currency($currency);
  }

  public function validateChild()
  {
    // @TODO: validateChild not implement yet...
    $valid = true;
    return $valid;
  }

}
