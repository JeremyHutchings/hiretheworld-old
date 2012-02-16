<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
class VT_Entries_Comments extends BaseModel
{
  // db attributes;
  var $id;
  var $comment_id;
  var $entry_id;
  // Any NON-DB Attribute MUST start with _
  var $_table;

  function __construct()
  {
    parent::__construct();
    $this->_table = 'vt_entries_comments';
  }

  public function comments()
  {
    // NEEDS RETURN
  }

	public function validateChild()
	{
    $valid = true;
    if( !$this->_ov->valid_id_not_required( $this->id ) )
    {
      $this->session->set_validationmsg('Invalid ID');
      $valid = false;
    }
    if( !$this->_ov->is_natural_no_zero( $this->comment_id ) )
    {
      $this->session->set_validationmsg('Invalid comment ID');
      $valid = false;
    }
    if( !$this->_ov->is_natural_no_zero( $this->entry_id ) )
    {
      $this->session->set_validationmsg('Invalid entry ID');
      $valid = false;
    }    
    return $valid;
	}
}