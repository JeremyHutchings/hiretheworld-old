<?
/**
 * the it_user model
 *
 * This class manages the table of it_users.
 *
 * @package application
 * @subpackage models
 * @todo verification of documentation; check the saveNotifications function (it doesn't make sense)
 */
class IT_User extends DT_User
{
  /**
   * calls parent constructor to construct a table named it_users
   */
  function __construct()
  {
    parent::__construct();
  }

  /**
   * reads row based on id, and creates an object from it
   *
   * @param integer $id
   */
  function read($id)
  {
    parent::read($id);
    if( $this->exists() )
    {
      $htw_notifications = $this->notifications;
      $this->notifications = NULL;
      $this->populate( $this->db->where('user_id = '.$id)->get('it_users')->row_array() );
      $this->notifications = $htw_notifications.$this->notifications;
    }
  }

  /**
   * Returns default notifications settings for a new user interested in idea contests
   */
  function defaultNotifications()
  {
    $CI = &get_instance();
    $CI->load->model('notification','notification',true);
    return $CI->notification->defaultFor('d');
  }

  /**
   * makes the user interested in design contests
   */
  public function addInterest()
  {
    if( !$this->db->where('it_users.user_id = '.$this->id)->get('it_users')->num_rows() )
    {
      $this->db->insert('it_users',array('user_id'=>$this->id));
      $this->notifications = $this->notifications.$this->defaultNotifications();
      $this->db->update('users',array('notifications'=>$this->notifications),array('id'=>$this->id));
    }
  }

  public function rated($object, $type = 'user', $site = NULL)
  {
    return parent::rated($object,$type,'idea-contests'); 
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
  
  public function entriesPerProject ( $project ) {
    return $this->db
      ->where( array( 'designer_id' => $this->id, 
                      'project_id' => $project->id, 
                      'deleted' => 0) )
        ->count_all_results('dt_entries');
  }

}
?>
