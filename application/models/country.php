<?
/**
 * the country model
 *
 * This class manages the table of countries.
 *
 * @package Application
 * @subpackage Models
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
    $flag = explode(' ', $this->name);
    return strtolower(implode('', $flag).'_small.png');
  }

  /**
   * Reads the values of the database row in based on the country code
   *
   */
  function readByCode($code)
  {
    $this->load( $this->db->where( array('code'=>$code) )->get($this->_table)->row() );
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
      $this->session->set_validationmsg('Name is required');
      $valid = false;
    }
    elseif( !$this->_ov->max_length( $this->name, 60 ) )
    {
      $this->session->set_validationmsg('Name cannot exceed max length of 60');
      $valid = false;
    }
    return $valid;
  }
}