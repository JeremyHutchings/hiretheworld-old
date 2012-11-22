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
  var $orig_entry_id;
  var $copied_entry_id;
  var $copied_entry_url;
  var $orig_designer_comment;
  var $accused_designer_comment;
  var $orig_comment_date;
  var $accused_comment_date;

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

}
