<?
/**
 * the ledger model
 *
 * This class manages the table for ledger.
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
  /** @var float */
  var $credit;
  /** @var float */
  var $debit;
  /** @var string */
  var $note;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;

  /** @var ledger constructor */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'ledger';
  }

  public function validateChild()
  {
    // @TODO: validateChild not implement yet...
    $valid = true;
    return $valid;
  }

}
