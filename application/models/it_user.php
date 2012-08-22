<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the it_user model
 *
 * This class manages the table of it_users.
 *
 * @package Application
 * @subpackage Models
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
    $ci = &get_instance();

    parent::read($id);
    if( $this->exists() )
    {
      $htw_notifications = $this->notifications;
      $this->notifications = null;
      $this->populate( $ci->db->where('user_id = '.$id)->get('it_users')->row_array() );
      $this->notifications = $htw_notifications.$this->notifications;
    }
  }

  /**
   * makes the user interested in design contests
   */
  public function addInterest()
  {
    $ci = &get_instance();

    if( !$ci->db->where('it_users.user_id = '.$this->id)->get('it_users')->num_rows() )
    {
      $ci->db->insert('it_users', array('user_id'=>$this->id));
    }
  }

  public function rated($object, $type = 'user')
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
