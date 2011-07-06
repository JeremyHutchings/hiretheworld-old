<?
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

  public function readByName($name)
  {
    $this->load( $this->db->where( array('name'=>$name) )->get($this->_table)->row() );
  }

  public function save()
  {
    $this->readByName($this->name);
    parent::save();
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