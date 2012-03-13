<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the badge model
 *
 * This class manages the table for badges.
 *
 * @uses BaseModel
 * @package Application
 * @subpackage Models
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
  public function setBadge($user_id, $badge_id)
  { // user_id and badge_id is a unique index in the database, multiple inserts would fail
    $this->db->insert('users_badges', array('user_id'=>$user_id, 'badge_id'=>$badge_id));
  }

  /**
   * unsets a badge for a user
   * @param integer
   * @param integer
   */
  public function unsetBadge($user_id, $badge_id)
  {
    $this->db->delete('users_badges', array('user_id'=>$user_id, 'badge_id'=>$badge_id));
  }

  public function validateChild()
  {
    $valid = true;
    if( !$this->_ov->valid_id_not_required( $this->id ) )
    {
      $this->session->set_validationmsg('Invalid ID');
      $valid = false;
    }
    if( !$this->_ov->required( $this->name ) )
    {
      $this->session->set_validationmsg('Name is required');
      $valid = false;
    }
    elseif( !$this->_ov->max_length( $this->name, 40 ) )
    {
      $this->session->set_validationmsg('Name cannot exceed max length of 40');
      $valid = false;
    }
    if( !$this->_ov->required( $this->description ) )
    {
      $this->session->set_validationmsg('Description is required');
      $valid = false;
    }
    elseif( !$this->_ov->max_length( $this->description, 200 ) )
    {
      $this->session->set_validationmsg('Description cannot exceed max length of 200');
      $valid = false;
    }
    if( !$this->_ov->required( $this->file_name ) )
    {
      $this->session->set_validationmsg('File name is required');
      $valid = false;
    }
    elseif( !$this->_ov->max_length( $this->file_name, 100 ) )
    {
      $this->session->set_validationmsg('File name cannot exceed max length of 100');
      $valid = false;
    }
    return $valid;
  }
}
