<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the reason model
 *
 * This class manages the table for reasons.
 *
 * @package Application
 * @subpackage Models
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
    $ci = &get_instance();

    return $ci->db->where( array('type'=>self::$_TYPES['assignment_termination'], 'site'=>config_item('sites')->freelance) )->get($this->_table)->result();
  }

	public function validateChild()
	{
    $valid = true;
    if( !$this->_ov->valid_id_not_required( $this->id ) )
    {
      $this->session->set_validationmsg('Invalid ID');
      $valid = false;
    }
    if( !$this->_ov->required( $this->name ) )
    {
      $this->session->set_validationmsg('Name is required');
      $valid = false;
    }
    elseif( !$this->_ov->max_length( $this->name, 100) )
    {
      $this->session->set_validationmsg('Name cannot exceed max length of 100');
      $valid = false;
    }
    if( !$this->_ov->is_natural_no_zero( $this->type) )
    {
      $this->session->set_validationmsg('Type bit is required');
      $valid = false;
    }
    if( !$this->_ov->is_natural_no_zero( $this->site) )
    {
      $this->session->set_validationmsg('Site bit is required');
      $valid = false;
    }
    return $valid;
	}
}