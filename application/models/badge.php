<?
/**
 * the badge model
 *
 * This class manages the table for badges.
 *
 * @package BaseModel
 * @subpackage models
 */
class Badge extends BaseModel
{
  // db attributes;
  /** @var integer */
  var $id;
  /** @var string */
  var $name;
  /** @var string */
  var $description;
  /** @var string */
  var $file_name;

  // Any NON-DB Attribute MUST start with _
  var $_table;

  function __construct()
  {
    parent::__construct();
    $this->_table = 'badges';
  }

  /**
   * returns an array of all badges
   *
   * @return array: badge object
   */
  public function all()
  {
    return $this->db->get($this->_table)->result_array();
  }

  /**
   * returns an individual badge type
   *
   * @param integer $badge_id
   * @return badge object
   */
  public function get($badge_id)
  {
    return $this->db->get_where($this->_table, array('id' => $badge_id))->row();
  }

  /** returns the image's url for the badge
    * @return string
    */
  public function url()
  {
    return site_url('application/images/badges/'.$this->file_name.'.png');
  }

  /** returns the image's url for the small version of the badge
    * @return string
    */
  public function small_url()
  {
    return site_url('application/images/badges/'.$this->file_name.'-small.png');
  }

  /** sets the badge for a user
    * @param integer $user_id
    * @param integer $badge_id
    */
  private function setBadge($user_id, $badge_id)
  { // user_id and badge_id is a unique index in the database, multiple inserts would fail
    $this->db->insert('users_badges', array('user_id'=>$user_id, 'badge_id'=>$badge_id));
  }
	
	public function validateChild()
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