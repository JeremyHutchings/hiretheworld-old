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
  public function get()
  {
    if($this->auth_user->loggedIn())
    {
      if($this->auth_user->isProvider() && !$this->auth_user->isClient())
       $this->db->where('target = '.Ad::$_TARGET['freelancer'].' OR '.'target = '.Ad::$_TARGET['all']);
      elseif($this->auth_user->isClient() && !$this->auth_user->isProvider())
        $this->db->where('target = '.Ad::$_TARGET['employer'].' OR '.'target = '.Ad::$_TARGET['all']);
    }

  	return $this->db->where('disabled', 0)->get($this->_table)->result();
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
    if(empty($location))
  	  $this->db->insert('in_product_ads_interactions', array('ad_id' => $this->id, 'user_id' => $user_id, 'type' => $type, 'date' => date('Y-m-d H:i:s')));
    else
      $this->db->insert('in_product_ads_interactions', array('ad_id' => $this->id, 'user_id' => $user_id, 'type' => $type, 'location' => $location, 'date' => date('Y-m-d H:i:s')));
  }
}