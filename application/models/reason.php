<?
/**
 * the reason model
 *
 * This class manages the table for reasons.
 *
 * @package application
 * @subpackage models
 */
class Reason extends BaseModel
{
  // db attributes;
  /** @var integer reasons id */
  var $id;
  /** @var string */
  var $name;
  /** @var integer */
  var $type;
  /** @var integer */
  var $site;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;
  /** @var static array */
  static $_TYPES = array('assignment_termination'=>1);

  /** reasons constructor */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'reasons';
  }

  /**
   * Returns from reasons table entries that are type 'assignment_termination' on the 'freelance' site.
   *
   * @return array : stdClass (reasons)
   */
  public function assignmentTermination()
  {
    return $this->db->where( array('type'=>self::$_TYPES['assignment_termination'],'site'=>config_item('sites')->freelance) )->get($this->_table)->result();
  }

	public function validateChild()
	{
    $valid = true;
    return $valid;
	}
}