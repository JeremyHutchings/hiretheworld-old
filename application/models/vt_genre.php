<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
class VT_Genre extends BaseModel
{
  // db attributes;
  var $id;
  var $name;

  // Any NON-DB Attribute MUST start with _
  var $_table;
  function __construct()
  {
    parent::__construct();
    $this->_table = 'vt_genres';
  }

	public function validateChild()
	{
    $valid = true;
    if( !$this->_ov->valid_id_not_required( $this->id ) )
    {
      $this->session->set_validationmsg('Invalid ID');
      $valid = false;
    }
    if( !$this->_ov->max_length( $this->name, 420 ) )
    {
      $this->session->set_validationmsg('Name cannot exceed max length of 420');
      $valid = false;
    }
    return $valid;
	}
}