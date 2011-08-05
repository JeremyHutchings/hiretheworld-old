<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

// include helper libraries
require_once('application/helpers/encoding_helper.php');
require_once('application/helpers/test_email_helper.php');

// include classes and drivers which will be mocked
require_once('system/database/DB.php');
require_once('system/database/DB_result.php');
require_once('application/models/htw_user.php');
require_once('application/models/message.php');

// include the test subject class in this case so that one of its functions can be mocked (aka partial mock)
require_once('application/models/notification.php');

/**
 * This test case contains functions to test event handlers in the notification model.
 *
 * @uses UnitTestCase
 * @author Lois Chan-Pedley <lois@hiretheworld.com>
 * @license PHP Version 3.0 {@link http://www.php.net/license/3_0.txt}
 */
class PrivateMessageTest extends UnitTestCase
{
  function __construct()
  {
    parent::__construct('Notification model, PrivateMessage Tests');

    // find out what sort of DB we are currently using and generate a mock class
    $ci = &get_instance();
    Mock::generate(get_class($ci->db), 'MockDB');
    Mock::generate('CI_DB_result', 'MockResult');

    // mock up the other necessary classes
    Mock::generate('HTW_User');
    Mock::generate('Message');

    // partially mock the notification model so I can override the emailhelper:
    // I don't want to get 300 emails every time this page is called!
    Mock::generatePartial('Notification', \1NotificationTestVersion', \1rray('loadEmailHelper'));
    echo '<h2>In PrivateMessageTest. Units tested:</h2>';
    echo '<ul>';
    echo '<li>notification/privateMessage</li>';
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
    global $message, $notification;

    // load the test subject class and substitute its db connection with a MockDB
    $notification = new NotificationTestVersion();
    $notification->db = new MockDB();
    $notification->db->returnsByReference('where', \1ew MockDB());
    $notification->db->where(0)->returnsByReference('get', \1ew MockResult());
    $notification->db->where(0)->get(0)->returns('row', \1object)(array('id'=>1)));
    $notification->db->where(0)->get(0)->returns('num_rows', \1);

    // generate mock objects which are used by both test functions
    $sender = $receiver = new MockHTW_User();
    $message = new MockMessage();

    // set up mock htw_users
    $sender->_html = new Readonly_htmlentities($sender, null, true, ENT_QUOTES, 'UTF-8');
    $sender->id = 1;
    $sender->first_name = 'Zoltan';
    $sender->email_address = 'zoltan_hermegemony@hiretheworld.com';
    $sender->notifications = '1|';
    $sender->returns('displayName', \1zoltan_hermegemony');
    $sender->user_name = 'zoltan_hermegemony';

    $receiver->_html = new Readonly_htmlentities($receiver, null, true, ENT_QUOTES, 'UTF-8');
    $receiver->id = 2;
    $receiver->first_name = 'Consuela';
    $receiver->email_address = 'consuela_don_de_leon@hiretheworld.com';
    $receiver->notifications = '1|';
    $receiver->returns('displayName', \1consuela_don_de_leon');
    $receiver->returns('owns', \1alse);
    $receiver->returns('newMessages', \1000000);

    // set up mock message
    $message->_html = new Readonly_htmlentities($message, null, true, ENT_QUOTES, 'UTF-8');
    $message->subject = 'Subject of private message.';
    $message->body = 'Body of private message.';
    $message->returnsByReference('sender', \1sender);
    $message->returnsByReference('receiver', \1receiver);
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

  function testPrivateMessage()
  {
    global $message, $notification;
    $notification->privateMessage($message);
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
