<?php
/**
 * the address model
 *
 * This class manages the table of addresses.
 *
 * @package HTW
 * @subpackage users
 */
class SecurityQuestion extends BaseModel
{
  // db attributes
  /** @var integer address id */
  var $id;
  /** @var integer */
  var $user_id;
  /** @var string */
  var $question;
  /** @var string */
  var $answer;
  /** @var string */
  var $deleted;
  /** @var date */
  var $date;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;

  /**
   * calls parent constructor to construct a table named addresses
   */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'security_questions';
  }

  function validateChild()
  {
    $valid = true;
    return $valid;
  }
}
