<?
/**
 * the country model
 *
 * This class manages the table of countries.
 *
 * @package application
 * @subpackage models
 * @todo verification of documentation
 */
class Country extends BaseModel
{
  // db attributes;
  /** @var integer country id */
  var $id;
  /** @var string */
  var $name;
  /** @var string */
  var $code;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;

  /**
   * calls parent constructor to construct a table named countries
   */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'countries';
  }

  /**
   * returns the country flag image file name
   *
   * @return string
   */
  function flag()
  {
    $flag = explode(' ',$this->name);
    return strtolower(implode('',$flag).'_small.png');
  }

  /**
   * Reads the values of the database row in based on the country code
   *
   */
  function readByCode($code)
  {
    $this->load( $this->db->where( array('code'=>$code) )->get($this->_table)->row() );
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