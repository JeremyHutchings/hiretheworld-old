<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

echo '<p style="color: red;">This test case overrides the default sendEmail() function in the HTW_email_helper in order to display the email on screen.</p>';
echo '<p style="color: red;">All test functions pass automatically (no asserts yet) -- please check actual email output manually. (Sorry.)</p>';

// include helper libraries
require_once('application/helpers/encoding_helper.php');
require_once('application/helpers/test_email_helper.php');

// include classes and drivers which will be mocked
require_once('system/database/DB.php');
require_once('application/models/assignment.php');
require_once('application/models/htw_user.php');
require_once('application/models/job.php');
require_once('application/models/reason.php');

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
class AssignmentStartEndTest extends UnitTestCase
{
  function __construct()
  {
    parent::__construct('Notification model, AssignmentStartEnd Tests');

    // find out what sort of DB we are currently using and generate a mock class
    $ci = get_instance();
    Mock::generate(get_class($ci->db), 'MockDB');

    // mock up the other necessary classes
    Mock::generate('HTW_User');
    Mock::generate('Job');
    Mock::generate('Reason');
    Mock::generate('Assignment');

    // partially mock the notification model so I can override the emailhelper:
    // I don't want to get 300 emails every time this page is called!
    Mock::generatePartial('Notification','NotificationTestVersion',array('loadEmailHelper'));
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
    global $assignment, $notification;

    // load the test subject class and substitute its db connection with a MockDB
    $notification = new NotificationTestVersion();
    $notification->db = new MockDB();

    // generate mock objects which are used by both test functions
    $client   = new MockHTW_User();
    $provider = new MockHTW_User();
    $job      = new MockJob();
    $assignment = new MockAssignment();

    // set up mock htw_users
    $client->_html = new Readonly_htmlentities($client, null, true, ENT_QUOTES, 'UTF-8');
    $client->id = 1;
    $client->first_name = 'Zoltan';
    $client->email_address = 'zoltan_hermegemony@hiretheworld.com';
    $client->notifications = '13|14|';
    $client->returns('displayName','zoltan_hermegemony');
    $client->returns('owns',true);

    $provider->_html = new Readonly_htmlentities($provider, null, true, ENT_QUOTES, 'UTF-8');
    $provider->id = 2;
    $provider->first_name = 'Consuela';
    $provider->email_address = 'consuela_don_de_leon@hiretheworld.com';
    $provider->notifications = '13|14|';
    $provider->returns('displayName','consuela_don_de_leon');
    $provider->returns('owns',false);

    // set up mock job
    $job->_html = new Readonly_htmlentities($job, null, true, ENT_QUOTES, 'UTF-8');
    $job->id = 123;
    $job->title = 'Bland Job Title';
    $job->returnsByReference('owner',$provider);

    // set up mock assignment object
    $assignment->_html = new Readonly_htmlentities($assignment, null, true, ENT_QUOTES, 'UTF-8');
    $assignment->id = 777;
    $assignment->provider_title = 'Wee-a-boo';
    $assignment->returnsByReference('client',$client);
    $assignment->returnsByReference('provider',$provider);
    $assignment->returnsByReference('job',$job);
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
   * Tests the assignmentEnded() function in the notification model.
   *
   * @access public
   * @return void
   */
  function testAssignmentEnded()
  {
    global $assignment, $notification;

    // set up mock reason
    $reason   = new MockReason();
    $reason->_html = new Readonly_htmlentities($reason, null, true, ENT_QUOTES, 'UTF-8');
    $reason->name = 'Dummy reason';
    $assignment->returnsByReference('reason',$reason);

    // the format of the feedback/ratings array is reverse-engineered and may change
    $assignment->returns('feedbackRatings', array(
      (object)array('name'=>'rating metric 1', 'value'=>1),
      (object)array('name'=>'rating metric 2','value'=>2)));

    $notification->assignmentEnded($assignment, 'Comments from client for the provider');
  }

  /**
   * Tests the assignmentStarted() function in the notification model.
   *
   * @access public
   * @return void
   */
  function testAssignmentStarted()
  {
    global $assignment, $notification;

    $notification->assignmentStarted($assignment);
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
