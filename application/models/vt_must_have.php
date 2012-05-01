<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the vt_musthave model
 *
 * This class manages the table of countries.
 *
 * @package Application
 * @subpackage Models
 * @todo verification of documentation
 */
class VT_Must_Have extends BaseModel
{
  // db attributes;
  /** @var integer country id */
  var $id;
  /** @var string */
  var $name;
  /** @var string */
  var $default;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;

  /**
   * calls parent constructor to construct a table named countries
   */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'vt_must_haves';
  }

  public function validateChild()
  {
    $valid = true;
    return $valid;
  }
}
