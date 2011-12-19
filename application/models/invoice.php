<?php
/**
 * the invoice model
 *
 * Stores invoices by user and project id
 *
 * @package Application
 * @subpackage Models
 */
class Invoice extends BaseModel
{
  // db attributes;
  /** @var integer invoice id */
  var $id;
  /** @var datetime creation time of invoice */
  var $modified;
  /** @var integer user account this invoice applies to */
  var $user_id;
  /** @var integer system project sub-account this invoice applies to */
  var $project_id;
  /** @var string */
  var $note;

  // Any NON-DB Attribute MUST start with _
  var $_table;

  function __construct()
  {
    parent::__construct();
    $this->_table = 'invoices';
  }

  /**
   * invoice is an internal model: no need to validate
   */
  public function validateChild()
  {
    return true;
  }

}