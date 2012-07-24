<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the in product ads model
 *
 * @package Application
 * @subpackage Models
 */
class Ad extends BaseModel
{
	// db attributes
  /** @var integer ad id */
  var $id;
  /** @var string */
  var $view;
  /** @var integer */
  var $target;
  /** @var boolean */
  var $disabled;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;

  /** @var static array */
  static $_TARGET = array(
  	'all' => 0,
    'employer'=> 1,
    'freelancer'  => 2
  );

  /** @var static array */
  static $_INTERACTION_TYPES = array(
    'impression'=> 1,
    'click'  => 2
  );

  /** @var static array */
  static $_LOCATION = array(
    'dashboard' => 1,
    'browse-projects' => 2
  );

  /**
   * calls parent constructor to construct a table named in_product_ads
   */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'in_product_ads';
  }

  /**
   * returns a list of all ads depending on the currently logged in user
   *
   * @return {array} : a list of ads for this user
   */
  public function get($user)
  {
    $ci = &get_instance();

    if(empty($user))
      return false;

    if($user->loggedIn())
    {
      if($user->isProvider() && !$user->isClient())
       $ci->db->where('target = '.Ad::$_TARGET['freelancer'].' OR '.'target = '.Ad::$_TARGET['all']);
      elseif($user->isClient() && !$user->isProvider())
        $ci->db->where('target = '.Ad::$_TARGET['employer'].' OR '.'target = '.Ad::$_TARGET['all']);
    }

  	return $ci->db->where('disabled', 0)->get($this->_table)->result();
  }

  /**
  * Inserts an interaction record into the database
  *
  * @param $user_id the user who interacted with the ad, may be null if user is not logged in
  * @param $type the type of interaction, see $_INTERACTION_TYPES
  * @param $location the location of the ad, see $_LOCATION
  */
  public function processInteraction($user_id, $type, $location)
  {
    $ci = &get_instance();

    if(empty($location))
  	  $ci->db->insert('in_product_ads_interactions', array('ad_id' => $this->id, 'user_id' => $user_id, 'type' => $type, 'date' => dbtime()));
    else
      $ci->db->insert('in_product_ads_interactions', array('ad_id' => $this->id, 'user_id' => $user_id, 'type' => $type, 'location' => $location, 'date' => dbtime()));
  }
}