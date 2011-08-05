<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

// include helper libraries
require_once('application/helpers/encoding_helper.php');
require_once('application/helpers/test_email_helper.php');

// include classes and drivers which will be mocked
require_once('system/database/DB.php');
require_once('application/models/htw_user.php');

// include the test subject class in this case so that one of its functions can be mocked (aka partial mock)
require_once('application/models/notification.php');

/**
 * This test case contains functions to test event handlers in the notification model.
 *
 * @uses UnitTestCase
 * @author Lois Chan-Pedley <lois@hiretheworld.com>
 * @license PHP Version 3.0 {@link http://www.php.net/license/3_0.txt}
 */
class PasswordsTest extends UnitTestCase
{
  function __construct()
  {
    parent::__construct('Notification model, Passwords Tests');

    // find out what sort of DB we are currently using and generate a mock class
    $ci = &get_instance();
    Mock::generate(get_class($ci->db), 'MockDB');

    // mock up the other necessary classes
    Mock::generate('HTW_User');

    // partially mock the notification model so I can override the emailhelper:
    // I don't want to get 300 emails every time this page is called!
    Mock::generatePartial('Notification', \1NotificationTestVersion', \1rray('loadEmailHelper'));
    echo '<h2>In PasswordsTests. Units tested:</h2>';
    echo '<ul>';
    echo '<li>notification/passwordChange</li>';
    echo '<li>notification/passwordReset</li>';
    echo '</ul>';
  }

  /**
   * setUp is called once before every test function.
   *
   * @access public
   * @return void
   */
  function setUp()
  {
    // use globals for the assignment and notification mock objects so they
    // can be used in the test functions
    global $user, $notification;

    // load the test subject class and substitute its db connection with a MockDB
    $notification = new NotificationTestVersion();
    $notification->db = new MockDB();

    // generate mock objects which are used by both test functions
    $user = new MockHTW_User();

    // set up mock htw_users
    $user->_html = new Readonly_htmlentities($user, null, true, ENT_QUOTES, 'UTF-8');
    $user->id = 1;
    $user->first_name = 'Zoltan';
    $user->email_address = 'zoltan_hermegemony@hiretheworld.com';
    $user->notifications = '30|31|';
    $user->returns('displayName', \1zoltan_hermegemony');
    $user->user_name = 'zoltan_hermegemony';

  }

  /**
   * tearDown is called once after every test function.
   *
   * @access public
   * @return void
   */
  function tearDown()
  {
  }

  ///// All functions starting with "test" will be tested /////

  function testPasswordChange()
  {
    global $user, $notification;
    $notification->passwordChange($user, '\/3ry $3cu|^e p45$w0rd');
  }

  function testPasswordReset()
  {
    global $user, $notification;
    $user->_password = '\/3ry $3cu|^e p45$w0rd';
    $notification->passwordReset($user);
  }

}

// Full documentation at http://simpletest.org/en/overview.html

/*
assertTrue($x)                    // Fail if $x is false
assertFalse($x)                   // Fail if $x is true
assertNull($x)                    // Fail if $x is set
assertNotNull($x)                 // Fail if $x not set
assertIsA($x, $t)                 // Fail if $x is not the class or type $t
assertNotA($x, $t)                // Fail if $x is of the class or type $t
assertEqual($x, $y)               // Fail if $x == $y is false
assertNotEqual($x, $y)            // Fail if $x == $y is true
assertWithinMargin($x, $y, $m)    // Fail if abs($x - $y) < $m is false
assertOutsideMargin($x, $y, $m)   // Fail if abs($x - $y) < $m is true
assertIdentical($x, $y)           // Fail if $x == $y is false or a type mismatch
assertNotIdentical($x, $y)        // Fail if $x == $y is true and types match
assertReference($x, $y)           // Fail unless $x and $y are the same variable
assertClone($x, $y)               // Fail unless $x and $y are identical copies
assertPattern($p, $x)             // Fail unless the regex $p matches $x
assertNoPattern($p, $x)           // Fail if the regex $p matches $x
expectError($x)                   // Swallows any upcoming matching error
assert($e)                        // Fail on failed expectation object $e
 */

/*
setReturnValue($method, $returns, $expectedArgs)
setReturnValueAt($callOrder, $method, $returns, $expectedArgs)
setReturnReference($method, $returns, $expectedArgs)
setReturnReferenceAt($callOrder, $method, $returns, $expectedArgs)
 */

/*
Expectation

expect($method, $args)
expectAt($timing, $method, $args)
expectCallCount($method, $count)
expectMaximumCallCount($method, $count)
expectMinimumCallCount($method, $count)
expectNever($method)
expectOnce($method, $args)
expectAtLeastOnce($method, $args)
 */
