<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
class Client_System_Message extends BaseModel
{
  /**
   * @var {integer} unique message id
   * @access public
   */
  public $id;

  /**
   * @var {string} message title
   * @access public
   */
  public $messageTitle;

  /**
   * @var {string} message
   * @access public
   */
  public $message;

  /**
   * @var {integer} interval
   * The number of seconds to wait before showing the message again
   * @access public
   */
  public $interval;

  /**
   * @var {datetime} startTime
   * The time to start showing this message to the user
   * @access public
   */
  public $startTime;

  /**
   * @var {datetime} endTime
   * The time to stop showing this message to the user
   * @access public
   */
  public $endTime;

  /**
   * @var {string} minimum_version
   * the minimum version of Virtual Office which should display this message
   * @access public
   */
  public $minimum_version;

  /**
   * @var {string} maximum_version
   * the maximum version of Virtual Office which should display this message
   * @access public
   */
  public $maximum_version;

  /**
   * @var {string} users
   * a comma seperated list of users to receive the message
   * @access public
   */
  public $users;


  // API metadata
  // Map model's fields to API request's fields
  public static $_API_FIELDS = array(
    'id'              => 'id',
    'messageTitle'    => 'messageTitle',
    'message'         => 'message',
    'interval'        => '`interval`',
    'UNIX_TIMESTAMP(startTime)*1000'       => 'startTime',
    'UNIX_TIMESTAMP(endTime)*1000'         => 'endTime'
  );

  /**
   * calls parent constructor to construct a table named client_system_messages
   */
  public function __construct()
  {
    parent::__construct();
    $this->_table = 'client_system_messages';
  }

  /**
   * returns the id of the latest message in the db
   *
   * @return {integer}
   */
  public function apiLastID()
  {
    $ci = &get_instance();

    $ci->db->select_max('id');
    $query = $ci->db->get($this->_table);
    return $query->row()->id;
  }

  /**
   * returns the name of the class on the client side
   *
   * @return {string}
   */
  public function apiClassName()
  {
    return 'SystemMessage';
  }

  /**
   * reads messages based on the conditions if the user can access it:
   * the user must be in the list of users or the users field must be null
   *
   * @param {mixed} $user : user object or ID
   * @param {array} $conditions : list of db conditions for the select
   *
   * @return {mixed}
   */
  public function apiGet( $user, $conditions = array() )
  {
    $userId = self::checkId($user);
    if( !$userId ) return array();

    $condition = array('user_id' => $userId);

    if(isset($conditions['lastMessageID']))
    {
      $condition['id >'] =  $conditions['lastMessageID'];
      unset($conditions['lastMessageID']);
    }

    $conditions = array_merge($conditions, $condition);

    $ret = $this->get($conditions, null, null, null, 'array', self::$_API_FIELDS);

    return $ret;
  }

  /**
   * returns a list of all messages filtered by given parameters
   *
   * @param {array} $conditions : filters
   * @param {array} $order_by : descending order of id by default
   * @param {integer} $limit :  limiting the result set (optional)
   * @param {integer} $start :  starting row for the result set (optional)
   *
   * @return {array} : a list of applications satisfying giving filters
   */
  public function get( $conditions = null, $order_by = null, $limit = null, $start = null, $format = 'object', $fields = null )
  {
    $ci = &get_instance();

    if(isset($conditions['version']))
    {
      $ci->db->where('("'.$ci->db->escape_str($conditions['version']).'" >= minimum_version OR minimum_version IS NULL) AND ("'.$ci->db->escape_str($conditions['version']).'" <= maximum_version OR maximum_version IS NULL)');
      unset($conditions['version']);
    }
    else
    {
      $ci->db->where('minimum_version IS NULL AND maximum_version IS NULL');
    }

    if(isset($conditions['user_id']))
    {
      $ci->db->where('(users IS NULL OR users LIKE "%'.$ci->db->escape_like_str($conditions['user_id']).'%")');
      unset($conditions['user_id']);
    }

    if ( is_null($order_by) ) $order_by = array( 'id' => 'DESC' );
    if ( !is_null($limit) )
    {
      if ( !is_null($start) ) $ci->db->limit( $limit, $start );
      else $ci->db->limit( $limit );
    }
    return parent::get( $conditions, $order_by, $format, $fields );
  }

}
