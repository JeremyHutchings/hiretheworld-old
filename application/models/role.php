<?
/**
 * the role model
 *
 * This class manages the table for roles.
 *
 * @package application
 * @subpackage models
 */
class Role extends BaseModel
{
  // db attributes;
  /** @var integer roles id */
  var $id;
  /** @var string */
  var $name;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;

  /** @var roles constructor */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'roles';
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