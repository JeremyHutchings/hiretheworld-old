<?
class Genre extends BaseModel
{
  // db attributes;
  var $id;
  var $name;
  var $public_description;
  var $logo;

  // Any NON-DB Attribute MUST start with _
  var $_table;

  static $_LOGOS_BUCKET = 'vt-contests-logos';

  function __construct()
  {
    parent::__construct();
    $this->_table = 'vt_contests';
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