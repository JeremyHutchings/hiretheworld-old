<?
/**
 * the job model
 *
 * This class manages the table for st_users.
 *
 * @package application
 * @subpackage models
 */
class ST_User extends HTW_User
{
  /** ST_User constructor */
  function __construct()
  {
    parent::__construct();
  }

  /**
   * Reads the st_user with user id $id. @todo verify
   *
   * @param integer $id
   */
  function read($id)
  {
    parent::read($id);
    if( $this->exists() )
    {
      $htw_notifications = $this->notifications;
      $this->populate( $this->db->where('user_id = '.$id)->get('st_users')->row_array() );
      $this->notifications = $htw_notifications;
    }
  }

  /**
   * makes the user interested in sound contests
   */
  public function addInterest()
  {
    if( !$this->db->where('st_users.user_id = '.$this->id)->get('st_users')->num_rows() )
      $this->db->insert('st_users',array('user_id'=>$this->id));
  }

  /**
   * Returns default notifications settings for a new user interested in sound contests
   */
  function defaultNotifications()
  {
    return '';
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