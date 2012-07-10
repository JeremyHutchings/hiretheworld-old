<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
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
    // not used
    'email' => array(
      'id' => 1,
      'sticky'  => true,
      'message' => 'We\'ve been sending you emails.  Have you been receiving them?   <a href="#"> Yes</a> / <a href="#">No</a> '
    ),
    // not used
    'payment_method' => array(
      'id' => 2,
      'sticky'  => true,
      'message' => 'You don\'t have a verified payment method yet! <a href="/financials/payments/add">Add a payment method</a>.'
    ),
    'complete_profile' => array(
      'id' => 3,
      'sticky' => false,
      'message' => 'Increase the chance of getting an interview by <a href = "/profile">Completing your profile</a>'
    ),
    // check if user has completed the path to freelance on dashboard
    // 4 is a bad number, skip it!
    'complete_subscription' => array(
      'id' => 5,
      'sticky' => false
    ),
    // check if user has released job applications queued up awaiting email confirmation
    // 6 is a bad number as well, skip it!
    'release_drafts' => array(
      'id' => 7,
      'sticky' => false
    ),
    'heard_about_us' => array(
      'id' => 8,
      'sticky' => false,
      'message' => 'How did you hear about us?'
    ),
    // not used
    'verify_payment_method' => array(
      'id' => 9,
      'sticky' => true,
      'message' => 'Please <a href="/financials/payments/">verify</a> your newly added payment method'
    ),
    // This message gets recorded when a new user clicks 'Start Hiring'
    // or 'Start Working' on the new user's dashboard.
    // Acion field values have different meanings for this system message message:
    //  0 - none
    //  1 - I'm an Employer (Start Hiring)
    //  2 - I'm a Freelancer (Start Working)
    'destiny_page' => array(
      'id' => 10,
      'sticky' => false
    ),
    // Notify the employer that there is a HoN feature
    'hot_or_not_unlocked' => array(
      'id' => 11,
      'sticky' => false
    ),
    // Show Social Connect help by default
    'social_connect_help' => array(
      'id' => 12,
      'sticky' => false
    ),
    'expectations' => array(
      'id' => 13,
      'sticky' => false
    ),
    // Those that need to see the Changes page.
    'changes' => array(
      'id' => 14,
      'sticky' => false
    )
  );
  static $_ACTIONS = array(
    'none' => 0,
    'close' => 1,
    'confirm' => 2,
    'relevant_action' => 3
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
