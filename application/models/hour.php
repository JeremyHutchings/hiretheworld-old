<?
/**
 * the hour model
 *
 * This class manages the table of hours.
 *
 * @package application
 * @subpackage models
 * @todo verification of documentation
 */
class Hour extends BaseModel
{
  // db attributes;
  /** @var integer hour id */
  var $id;
  /** @var integer */
  var $amount;
  /** @var string */
  var $date;
  /** @var integer */
  var $assignment_id;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;

  /**
   * calls parent constructor to construct a table named fr_hours
   */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'fr_hours';
  }

}
?>