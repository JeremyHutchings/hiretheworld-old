<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the referral model
 *
 * This class manages the table for dt_referrals.
 *
 * @package Application
 * @subpackage Models
 */
class Referral extends BaseModel
{
  // db attributes;
  /** @var integer dt_referrals id */
  var $id;
  /** @var string */
  var $name;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;

  /** dt_referrals constructor */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'dt_referrals';
  }

	public function validateChild()
	{
    $valid = true;
    return $valid;
	}
}