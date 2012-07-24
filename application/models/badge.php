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

  // pre-defined badges
  static $_BADGE = array(
    'htw-approved'      => 1,
    'has-paid'          => 2,
    'verified-payment'  => 3,
  );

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
    $ci = &get_instance();

    return $ci->db->get($this->_table)->result_array();
  }

  /**
   * returns an individual badge type
   *
   * If $badge_id exists, return a badge object with that id, else
   * return null.
   *
   * @param integer|string
   * @return object|null
   */
  public static function getBadgeObject($badge_id)
  {
    $badge_id = self::getBadgeId($badge_id);
    if (empty($badge_id))
    {
      return null;
    }

    $badge = new self();
    $badge->read($badge_id);

    return ($badge->exists()) ? $badge : null;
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

  /**
   * gets the badge for a user
   *
   * @param integer
   * @param integer|string
   * @return object|null
   */
  public static function getBadge($user_id, $badge_id)
  {
    $badge_id = self::getBadgeId($badge_id);
    if (empty($badge_id))
    {
      return null;
    }

    $ci = &get_instance();
    if (count($ci->db->where(array('user_id' => $user_id, 'badge_id' => $badge_id))->limit(1)->get('users_badges')->result()))
    {
      return self::getBadgeObject($badge_id);
    }

    return null;
  }

  /**
   * sets the badge for a user
   *
   * @param integer
   * @param integer|string
   * @return bool
   */
  public static function setBadge($user_id, $badge_id)
  {
    $badge_id = self::getBadgeId($badge_id);
    if (empty($badge_id))
    {
      return false;
    }

    // user_id and badge_id is a unique index in the database, multiple inserts would fail
    $ci = &get_instance();
    $ci->db->insert('users_badges', array('user_id' => $user_id, 'badge_id' => $badge_id));
    return true;
  }

  /**
   * unsets a badge for a user
   *
   * @param integer
   * @param integer|string
   * @return bool
   */
  public static function unsetBadge($user_id, $badge_id)
  {
    $badge_id = self::getBadgeId($badge_id);
    if (empty($badge_id))
    {
      return false;
    }

    $ci = &get_instance();
    $ci->db->delete('users_badges', array('user_id' => $user_id, 'badge_id' => $badge_id));
    return true;
  }

  /**
   * get badge id
   *
   * Get a badge id if $badge_id is a badge name, or pass through
   * $badge_id if it is numeric.
   *
   * Return false if badge id does not exist
   *
   * @param integer|string
   * @return integer|false
   */
  public static function getBadgeId($badge_id)
  {
    if (is_numeric($badge_id))
    {
      return $badge_id;
    }

    if (isset(self::$_BADGE[$badge_id]))
    {
      return self::$_BADGE[$badge_id];
    }

    // we could do a database lookup at this stage, but probably not
    // necessary for now (March 13, 2012)

    return false;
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
