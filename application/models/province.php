<?
/**
 * the province model
 *
 * This class manages the table for provinces.
 *
 * @package application
 * @subpackage models
 */
class Province extends BaseModel
{
  // db attributes;
  /** @var integer provinces id */
  var $id;
  /** @var string */
  var $name;
  /** @var string */
  var $code;
  /** @var integer */
  var $country_id;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;

  /** provinces constructor */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'provinces';
  }

  /**
   * Returns a province by using its country code.
   *
   * @param string $country_code : The country code used to match the country
   *
   * @return {array} : stdClass (provinces)
   */
  function getByCountryCode($country_code)
  {
    $this->db->where('provinces.country_id = (SELECT id FROM countries WHERE code = \''.$country_code.'\')');
    return $this->db->get('provinces')->result();
  }

  /**
   * Returns a province by using its country id.
   *
   * @param string $id : The country id used to match the country
   *
   * @return {array} : stdClass (provinces)
   */
  function getByCountryId($id)
  {
    $this->db->where('provinces.country_id = '.$id);
    return $this->db->get('provinces')->result();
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