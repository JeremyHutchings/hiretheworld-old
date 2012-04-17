<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
class VT_Rating extends BaseModel
{
  // db attributes;
  var $id;
  var $rating;

  // Any NON-DB Attribute MUST start with _
  var $_table;
  function __construct()
  {
    parent::__construct();
    $this->_table = 'vt_ratings';
  }

	public function validateChild()
	{
    $valid = true;
    if( !$this->_ov->valid_id_not_required( $this->id ) )
    {
      $this->session->set_validationmsg('Invalid ID');
      $valid = false;
    }
    if( !$this->_ov->max_length( $this->rating, 420 ) )
    {
      $this->session->set_validationmsg('Rating cannot exceed max length of 420');
      $valid = false;
    }
    return $valid;
	}
}