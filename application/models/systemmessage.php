<?php
/**
 * SystemMessage 
 * 
 * @uses BaseModel
 * @package HTW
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
      'message' => 'You haven\'t confirmed your email yet! <a href="#" id="confirm-email">Remedy this now!</a>'
    ),
    'payment_method' => array(
      'sticky'  => true,
      'message' => 'You don\'t have a verified payment method yet! <a href="/financials/payments">Verify your credit card.</a>'
    ),
    'complete_profile' => array(
      'sticky' => false,
      'message' => 'Increase the chance of getting an interview by <a href = "/freelancer-profile">Completing your profile</a>'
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
