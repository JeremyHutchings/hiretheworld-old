<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

// include helper libraries
require_once('application/helpers/encoding_helper.php');
require_once('application/helpers/test_email_helper.php');

// include classes and drivers which will be mocked
require_once('system/database/DB.php');
require_once('system/database/DB_result.php');
require_once('application/models/htw_user.php');
require_once('application/models/vt_contest.php');
require_once('application/models/pitch.php');

// include the test subject class in this case so that one of its functions can be mocked (aka partial mock)
require_once('application/models/notification.php');

/**
 * This test case contains functions to test assignmentStarted() and
 * assignmentEnded() event handlers in the notification model.
 *
 * @uses UnitTestCase
 * @author Lois Chan-Pedley <lois@hiretheworld.com>
 * @license PHP Version 3.0 {@link http://www.php.net/license/3_0.txt}
 */
class VTPitchesTest extends UnitTestCase
{
  function __construct()
  {
    parent::__construct('Notification model, VT Pitches Tests');

    // find out what sort of DB we are currently using and generate a mock class
    $ci = &get_instance();
    Mock::generate(get_class($ci->db), 'MockDB');
    Mock::generate('CI_DB_result');

    // mock up the other necessary classes
    Mock::generate('HTW_User');
    Mock::generate('VT_Contest');
    Mock::generate('Pitch');

    // partially mock the notification model so I can override the emailhelper:
    // I don't want to get 300 emails every time this page is called!
    Mock::generatePartial('Notification','NotificationTestVersion',array('loadEmailHelper'));
    echo '<h2>In VTPitchesTest. Units tested:</h2>';
    echo '<ul>';
    echo '<li>notification/pitchSubmitted</li>';
    echo '<li>notification/pitchReplied</li>';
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
    global $pitch, $contest, $notification;

    // load the test subject class and substitute its db connection with a MockDB
    // also mock its return values since notification/event() does stuff with them
    $notification = new NotificationTestVersion();
    $notification->db = $mock_where = new MockDB();
    $notification->db->returnsByReference('where',$mock_where);
    $mock_result = new MockCI_DB_result();
    $mock_result->returns('num_rows',1); // this is an important row
    $mock_row->id = 9999; // this is also an important row
    $mock_result->returnsByReference('row',$mock_row);
    $notification->db->returnsByReference('get',$mock_result);

    // generate mock objects which are used by both test functions
    $client    = new MockHTW_User();
    $provider  = new MockHTW_User();
    $contest   = new MockVT_Contest();
    $pitch     = new MockPitch();

    // set up mock htw_users
    $client->_html = new Readonly_htmlentities($client, null, true, ENT_QUOTES, 'UTF-8');
    $client->id = 9999;
    $client->first_name = 'Zoltan';
    $client->email_address = 'zoltan_hermegemony@hiretheworld.com';
    $client->notifications = '42|44|';
    $client->returns('displayName','zoltan_hermegemony');
    $client->returns('owns',true);

    $provider->_html = new Readonly_htmlentities($provider, null, true, ENT_QUOTES, 'UTF-8');
    $provider->id = 8888;
    $provider->first_name = 'Consuela';
    $provider->email_address = 'consuela_don_de_leon@hiretheworld.com';
    $provider->notifications = '42|44|';
    $provider->returns('displayName','consuela_don_de_leon');
    $provider->returns('owns',false);

    // set up mock contest
    $contest->_html = new Readonly_htmlentities($contest, null, true, ENT_QUOTES, 'UTF-8');
    $contest->returns('numberOfVideos',5000);
    $contest->returnsByReference('owner',$client);

    // set up mock pitch
    $pitch->_html = new Readonly_htmlentities($pitch, null, true, ENT_QUOTES, 'UTF-8');
    $pitch->id = 123;
    $pitch->contest_id = 123456789;
    $pitch->title = 'Bland Viral Contest Pitch Title';
    $pitch->returnsByReference('contest',$contest);
    $pitch->returnsByReference('user',$provider);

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

  /**
   * Tests the pitchSubmitted() function in the notification model.
   *
   * @access public
   * @return void
   */
  function testPitchSubmitted()
  {
    global $pitch, $notification;
    $notification->pitchSubmitted($pitch);
  }

  /**
   * Tests the pitchReplied function in the notification model.
   *
   * @access public
   * @return void
   */
  function testPitchReplied()
  {
    global $pitch, $notification;
    $notification->pitchReplied($pitch);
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
