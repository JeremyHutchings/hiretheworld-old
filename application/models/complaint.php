<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the complaint model
 *
 * This class manages the table of complaints.
 *
 * @package HTW
 * @todo verification of documentation
 */
class Complaint extends BaseModel
{
  // db attributes;
  var $id;
  var $reported_by;
  var $orig_entry_id;
  var $copied_entry_id;
  var $orig_entry_url;
  var $orig_designer_comment;
  var $accused_designer_comment;
  var $orig_comment_date;
  var $accused_comment_date;
  var $resolved;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;

  /**
   * calls parent constructor to construct a table named countries
   */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'complaints';
  }

  /**
  * This function returns the original
  * entry filed in this complaint
  */
  public function origEntry()
  {
    return $this->getRelatedModel('entry', 'orig_entry_id');
  }

  /**
  * This function returns the original
  * entry filed in this complaint
  */
  public function copiedEntry()
  {
    return $this->getRelatedModel('entry', 'copied_entry_id');
  }

  /**
  * This function returns the reporter
  * of this complaint
  */
  public function reporter()
  {
    return $this->getRelatedModel('htw_user', 'reported_by');
  }

}
