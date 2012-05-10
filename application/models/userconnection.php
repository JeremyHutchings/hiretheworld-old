<?php if( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * the User Connections model
 *
 * This class manages connections between users and how they are connected
 *
 *  cases:
 *    User signs up through a email from a referal
 *    User clicks on a refferal link
 *    User signs up on the design jury page
 *
 * @package Application
 * @subpackage Models
 */
class UserConnection extends BaseModel
{
  // db attributes;
  /** @var integer country id */
  public $id;
  /** @var integer user id */
  public $primary_user_id;
  /** @var integer refered user id */
  public $secondary_user_id;
  /** @var integer medium */
  public $medium;
  /** @var datetime created date */
  public $created;

  public static $_MEDIA = array(
    'undefined'     => 0,
    'referred'      => 1,
    'email_contact' => 2,
    'design_jury'   => 3
  );

  var $_table;

  /**
   * calls parent constructor to construct a table named countries
   */
  public function __construct()
  {
    parent::__construct();
    $this->_table = 'users_connections';
  }

  public function setCreated()
  {
    $this->created = date('Y-m-d H:i:s');
  }

  public function save()
  {
    $ci = &get_instance();
    $cnt = $ci->db->select('COUNT(*) cnt')
           ->where('primary_user_id', $this->primary_user_id)
           ->where('secondary_user_id', $this->secondary_user_id)
           ->where('medium', $this->medium)
           ->get('users_connections')->row()->cnt;

    if( $cnt == 0 )
    {
      parent::save();
    }
  }

  public function validateChild()
  {
    $valid = true;
    return $valid;
  }
}
