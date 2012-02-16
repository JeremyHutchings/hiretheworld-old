<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
class VideoSpec extends BaseModel
{
  // db attributes;
  var $id;
  var $name;
  var $category_id;

  // Any NON-DB Attribute MUST start with _
  var $_table;

  function __construct()
  {
    parent::__construct();
    $this->_table = 'video_specs';
  }

	public function validateChild()
	{
    $valid = true;
    if( !$this->_ov->valid_id_not_required( $this->id ) )
    {
      $this->session->set_validationmsg('Invalid ID');
      $valid = false;
    }
    if( !$this->_ov->required( $this->category_id ) )
    {
      $this->session->set_validationmsg('Category is required');
      $valid = false;
    }
    elseif( !$this->_ov->is_natural_no_zero( $this->category_id ) )
    {
      $this->session->set_validationmsg('Invalid category');
      $valid = false;
    }
    if( !$this->_ov->required( $this->name ) )
    {
      $this->session->set_validationmsg('Name is required');
      $valid = false;
    }
    elseif( !$this->_ov->max_length( $this->name, 100 ) )
    {
      $this->session->set_validationmsg('Name cannot exceed max length of 100');
      $valid = false;
    }
    return $valid;
	}
}