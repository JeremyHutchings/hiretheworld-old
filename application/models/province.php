<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the province model
 *
 * This class manages the table for provinces.
 *
 * @package HTW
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
    $ci = &get_instance();

    $ci->db->where('provinces.country_id = (SELECT id FROM countries WHERE code = \''.$country_code.'\' LIMIT 1)');
    return $ci->db->get('provinces')->result();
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
    $ci = &get_instance();

    $ci->db->where('provinces.country_id = '.$id);
    return $ci->db->get('provinces')->result();
  }

	public function validateChild()
	{
    $valid = true;
    if( !$this->_ov->valid_id_not_required( $this->id ) )
    {
      $this->session->set_validationmsg('Invalid ID');
      $valid = false;
    }
    if( !$this->_ov->required( $this->code ) )
    {
      $this->session->set_validationmsg('Code is required');
      $valid = false;
    }
    elseif( !$this->_ov->max_length( $this->code, 2 ) )
    {
      $this->session->set_validationmsg('Code cannot exceed max length of 2');
      $valid = false;
    }
    if( !$this->_ov->required( $this->name ) )
    {
      $this->session->set_validationmsg('Country name is required');
      $valid = false;
    }
    elseif( !$this->_ov->max_length( $this->name, 25 ) )
    {
      $this->session->set_validationmsg('Country name cannot exceed max length of 25');
      $valid = false;
    }
    if( !$this->_ov->is_natural_no_zero( $this->country_id) )
    {
      $this->session->set_validationmsg('Country ID is required');
      $valid = false;
    }
    return $valid;
	}
}
