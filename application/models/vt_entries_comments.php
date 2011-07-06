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

	public function validate()
	{
	
		// add in validation rules
	
		/*$this->load->library('form_validation');
		$this->form_validation->set_rules('id', 'ID', 'is_natural_no_zero');
		...
		return ( $this->form_validation->run() );*/
		
		return true; // delete when validation rules exists
	}
}
?>