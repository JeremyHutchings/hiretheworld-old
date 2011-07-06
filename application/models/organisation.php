<?
/**
 * the organisation model
 *
 * This class manages the table for organisations.
 *
 * @package application
 * @subpackage models
 */
class Organisation extends BaseModel
{
  // db attributes;
  /** @var integer organisations id */
  var $id;
  /** @var string */
  var $name;
  /** @var integer */
  var $location_id;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;

  /** organisation constructor */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'organisations';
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