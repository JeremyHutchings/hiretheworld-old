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
   * returns a list of all jobs filtered by given parameters
   *
   * @param string $target : the type of ads to get
   * @return {array} : a list of jobs satisfying giving filters
   */
  public function get()
  {

    if(!$this->auth_user->loggedIn() || ($this->auth_user->isProvider() && $this->auth_user->isClient()))
      $data['announcements'] = $this->ad->get();
    elseif($this->auth_user->isProvider())
      $data['announcements'] = $this->ad->get('freelancer');
    elseif($this->auth_user->isClient())
      $data['announcements'] = $this->ad->get('employer');


    $this->db->where('disabled', 0);
  	switch ($target) {
  		case 'employer':
  			$this->db->where('target = '.Ad::$_TARGET['employer'].' OR '.'target = '.Ad::$_TARGET['all']);
  			break;

  		case 'freelancer':
  			$this->db->where('target = '.Ad::$_TARGET['freelancer'].' OR '.'target = '.Ad::$_TARGET['all']);
  			break;
  		
  		default:
  		  //no filtering
  			break;
  	}
  	return $this->db->where('disabled', 0)->get($this->_table)->result();
  }

  public function processInteraction($user_id, $type)
  {
  	$this->db->insert('in_product_ads_interactions', array('ad_id' => $this->id, 'user_id' => $user_id, 'type' => $type, 'date' => date('Y-m-d H:i:s')));
  }
}