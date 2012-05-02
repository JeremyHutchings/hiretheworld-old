<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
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
  /** @var integer */
  var $system_generated;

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

  /**
  * createDefault
  * Creates a default security question and answer pair
  *
  */
  public function createDefault( $user )
  {
    $this->user_id = $user->id;
    $this->question = 'What is your HiretheWorld password?';
    $this->answer = $user->password;
    $this->date = date('Y-m-d H:i:s');
    $this->deleted = 0;
    $this->system_generated = 1;
    return $this->save();
  }
}
