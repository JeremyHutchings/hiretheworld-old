<?
/**
 * the it_user model
 *
 * This class manages the table of it_users.
 *
 * @package Application
 * @subpackage Models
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
      $this->notifications = null;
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
    $CI->load->model('notification', 'notification', true);
    return $CI->notification->defaultFor('d');
  }

  /**
   * makes the user interested in design contests
   */
  public function addInterest()
  {
    if( !$this->db->where('it_users.user_id = '.$this->id)->get('it_users')->num_rows() )
    {
      $this->db->insert('it_users', array('user_id'=>$this->id));
      $this->notifications = $this->notifications.$this->defaultNotifications();
      $this->db->update('users', array('notifications'=>$this->notifications), array('id'=>$this->id));
      $this->addDefaultSubscription('IDEA', 'Open Idea Contests');
    }
  }

  public function rated($object, $type = 'user', $site = null)
  {
    return parent::rated($object, $type, 'idea_contests'); 
  }

  public function validateChild()
  {
    $valid = true;
    if( !$this->_ov->required( $this->user_id ) )
    {
      $this->session->set_validationmsg('User is required');
      $valid = false;
    }
    elseif( !$this->_ov->is_natural_no_zero( $this->user_id ) )
    {
      $this->session->set_validationmsg('Invalid user');
      $valid = false;
    }
    return $valid;
  }
}
