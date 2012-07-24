<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
class Tag extends BaseModel
{
  // db attributes;
  var $id;
  var $name;
  var $type;

  // Any NON-DB Attribute MUST start with _
  var $_table;
  static $_TYPES = array('video'=>1);

  function __construct()
  {
    parent::__construct();
    $this->_table = 'tags';
  }

  /** Loads the category object based on the name field.
   * @param string $name
   */
  public function readByName($name)
  {
    $ci = &get_instance();

    $this->load( $ci->db->where( array('name'=>$name) )->get($this->_table)->row() );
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
    if( !$this->_ov->max_length( $this->name, 25 ) )
    {
      $this->session->set_validationmsg('Name cannot exceed max length of 25');
      $valid = false;
    }
    if( !$this->_ov->is_natural_no_zero( $this->type ) )
    {
      $this->session->set_validationmsg('Invalid type');
      $valid = false;
    }
    return $valid;
  }
}