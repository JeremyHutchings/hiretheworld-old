<?
/**
 * the campaign model
 *
 * This class manages the table of campaigns.
 *
 * @package application
 * @subpackage models
 * @todo verification of documentation
 */
class Campaign extends BaseModel
{
  // db attributes;
  /** @var integer campaign id */
  var $id;
  /** @var string */
  var $name;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;

  /**
   * calls parent constructor to construct a table named campaigns
   */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'campaigns';
  }

  /**
   * gets the row of the specified code from the campaigns table
   *
   * @param string $code
   */
  function readByCode($code)
  {
    $this->load( $this->db->where( array('code'=>$code) )->get('campaigns')->row() );
  }

  /**
   * adds a user's data into the users_campaigns table
   *
   * @param object $user
   */
  function addUser($user)
  {
    $this->db->insert('users_campaigns',array('user_id'=>$user->id,'campaign_id'=>$this->id));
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