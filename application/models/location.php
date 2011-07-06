<?
/**
 * the location model
 *
 * This class manages the table for locations.
 *
 * @package application
 * @subpackage models
 */
class Location extends BaseModel
{
  // db attributes;
  /** @var integer locations id */
  var $id;
  /** @var string */
  var $name;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;

  /** locations constructor */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'locations';
  }

  /**
   * Returns a list of organisations at this location.
   *
   * @return array : stdClass (organisations)
   */
  function organisations()
  {
    $index = '_organisations_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $this->_custom_vars[$index] = true;
      $this->$index = $this->db->where( array('location_id'=>$this->id,'default'=>1) )->order_by('name','asc')->get('organisations')->result();
    }
    return $this->$index;
  }

  /**
   * Returns the number of organisations.
   *
   * @return integer
   */
  function numberOfOrganisations()
  {
    $index = '_number_of_organisations_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $this->_custom_vars[$index] = true;
      $this->$index = $this->db->where( array('location_id'=>$this->id,'default'=>1) )->count_all_results('organisations');
    }
    return $this->$index;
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