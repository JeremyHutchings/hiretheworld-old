<?
/**
 * the role model
 *
 * This class manages the table for roles.
 *
 * @package application
 * @subpackage models
 */
class Role extends BaseModel
{
  // db attributes;
  /** @var integer roles id */
  var $id;
  /** @var string */
  var $name;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;

  /** @var roles constructor */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'roles';
  }

	public function validateChild()
	{
    $valid = true;
    return $valid;
	}
}