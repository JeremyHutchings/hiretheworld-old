<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * db routing table
 *
 * Interface to 'routes' table used for db routing.
 *
 * Use init_* to pre-populate fields.  init_* methods do NOT call save.
 * The save handler calculates uri_length, so there is no need to do it
 * manually.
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

  /**
   * initialization function for contractor browse by category
   */
  public function init_contractor_browse($uri, $id)
  {
    $this->id = '(null)';
    $this->uri = $this->trim($uri);
    $this->priority = 0;
    $this->subsystem = 0;
    $this->mode = '(null)';
    $this->key = '(null)';
    $this->target = "users/browse/subcategories/$id";
    $this->auto = 1;
  }

  /**
   * initialization function for s3
   * - authenticated variant
   */
  public function init_s3_auth($uri, $container, $resource)
  {
    $this->id = '(null)';
    $this->uri = $this->trim($uri);
    $this->priority = 0;
    $this->subsystem = 0;
    $this->mode = 307;
    $this->key = '(null)';
    $this->target = ":s3:auth:{$container}:{$resource}";
    $this->auto = 32768;
  }

  /**
   * initialization function for s3
   * - non-authenticated variant
   */
  public function init_s3_noauth($uri, $container, $resource)
  {
    $this->id = '(null)';
    $this->uri = $this->trim($uri);
    $this->priority = 0;
    $this->subsystem = 0;
    $this->mode = 307;
    $this->key = '(null)';
    $this->target = ":s3:noauth:{$container}:{$resource}";
    $this->auto = 32769;
  }

  /**
   * initialization function for campaigns
   */
  public function init_campaign($uri, $target)
  {
    $this->id = '(null)';
    $this->uri = $this->trim($uri);
    $this->priority = 0;
    $this->subsystem = 0;
    $this->mode = 301;
    $this->key = '(null)';
    $this->target = $target;
    $this->auto = 65536;
  }

  /**
   * strip slashes from both the beginning and end of string
   *
   * @param string
   * @return string
   */
  protected function trim($str)
  {
    // running trim twice so that the first time it can trim the default
    // charlist
    return trim(trim($str), '/');
  }

  public function validateChild()
  {
    // used internally, so always valid
    return true;
  }

}