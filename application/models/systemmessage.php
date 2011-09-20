<?php
/**
 * SystemMessage 
 * 
 * @uses BaseModel
 * @package Application
 * @copyright 2009-2011 HiretheWorld Enterprises
 * @license PHP Version 3.0 {@link http://www.php.net/license/3_0.txt}
 */
class SystemMessage extends BaseModel
{
  // db attributes;

  // Any NON-DB Attribute MUST start with _
  var $_table;
  static $_TYPES = array(
    'email' => array(
      'sticky'  => true,
      'message' => 'You have not verified your email yet!'
    ),
    'payment_method' => array(
      'sticky'  => true,
      'message' => 'You don\'t have a verified payment method yet!'
    )
  );

  function __construct()
  {
    parent::__construct();
    // we don't have to go to the db for anything at this point
    //$this->_table = '';
  }

	public function validateChild()
	{
    $valid = true;
    return $valid;
	}
}
