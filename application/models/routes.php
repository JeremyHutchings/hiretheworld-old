<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * db routing table
 *
 * Interface to 'routes' table used for db routing.
 *
 * @package Application
 * @subpackage Models
 */
class Routes extends BaseModel
{
  // db attributes;
  /** @var {integer} route id */
  var $id;
  /** @var {string} uri to match on */
  var $uri;
  /** @var {integer} length of uri field */
  var $uri_length;
  /** @var {integer} priority of rule */
  var $priority;
  /** @var {integer} subsystem to route to */
  var $subsystem;
  /** @var {integer} operation mode */
  var $mode;
  /** @var {string} secondary matching key */
  var $key;
  /** @var {string} target string */
  var $target;
  /** @var {integer} generator id */
  var $auto;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;

  /**
   * routes constructor
   */
  public function __construct()
  {
    parent::__construct();
    $this->_table = 'routes';
  }

  /**
   * override 'save' so that we can update the uri length
   */
  public function save()
  {
    $this->uri_length = strlen($this->uri);
    return parent::save();
  }

  /**
   * get count of matching existing uri's
   *
   * Useful for checking for duplicates.
   *
   * @param string
   * @return integer
   */
  public function countExisting($uri)
  {
    return $this->db->from($this->_table)->where('uri', $uri)->count_all_results();
  }

  public function validateChild()
  {
    // used internally, so always valid
    return true;
  }
}