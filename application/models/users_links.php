<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the users links model
 *
 * This class manages the table for user links.
 *
 * @uses BaseModel
 * @package Application
 * @subpackage Models
 */
class Users_Links extends BaseModel
{
  // db attributes;
  /** @var integer */
  var $id;
  /** @var int */
  var $user_id;
  /** @var string */
  var $link_name;
  /** @var string */
  var $url;
  /** @var int */
  var $about_me;

  // Any NON-DB Attribute MUST start with _
  var $_table;

  function __construct()
  {
    parent::__construct();
    $this->_table = 'users_links';
  }

  /**
   * returns an array of all users links for a given user id
   *
   * @param integer $user_id
   * @return array: users links object
   */
  public function all($user_id)
  {
    $ci = &get_instance();

    return $ci->db->get_where($this->_table, array('user_id' => $user_id))->result_array();
  }

  /**
   * returns an individual users link row
   *
   * @param integer $users_links_id
   * @return users links object
   */
  public function get($users_links_id)
  {
    $ci = &get_instance();

    return $ci->db->get_where($this->_table, array('id' => $users_links_id))->row();
  }

  public function validateChild()
  {
    $valid = true;
    if( !$this->_ov->valid_id_not_required( $this->id ) )
    {
      $this->session->set_validationmsg('Invalid ID');
      $valid = false;
    }
    if( !$this->_ov->required( $this->link_name ) )
    {
      $this->session->set_validationmsg('Link Name is required');
      $valid = false;
    }
    elseif( !$this->_ov->max_length( $this->link_name, 255 ) )
    {
      $this->session->set_validationmsg('Link Name cannot exceed max length of 255');
      $valid = false;
    }
    if( !$this->_ov->required( $this->url) )
    {
      $this->session->set_validationmsg('Url is required');
      $valid = false;
    }
    return $valid;
  }
}
