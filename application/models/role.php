<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the role model
 *
 * This class manages the table for roles.
 *
 * @package HTW
 * @subpackage users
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
    if( !$this->_ov->valid_id_not_required( $this->id ) )
    {
      $this->session->set_validationmsg('Invalid ID');
      $valid = false;
    }
    if( !$this->_ov->required( $this->name) )
    {
      $this->session->set_validationmsg('Name is required');
      $valid = false;
    }
    if( !$this->_ov->max_length( $this->name, 50 ) )
    {
      $this->session->set_validationmsg('Name cannot exceed max length of 50');
      $valid = false;
    }
    return $valid;
	}
}