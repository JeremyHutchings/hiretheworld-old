<?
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
    return $valid;
	}
}