<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

echo '<p style="color: red;">All tests pass automatically (no asserts) -- please check actual email output. (Sorry.)</p>';

// include helper libraries
require_once('application/helpers/encoding_helper.php');

// include classes and drivers which will be mocked
require_once('system/database/DB.php');
require_once('application/models/assignment.php');
require_once('application/models/htw_user.php');
require_once('application/models/job.php');
require_once('application/models/reason.php');

require_once('application/models/notification.php');

function sendEmail($data)
{
  echo '<strong>Subject: '.$data['subject'].'</strong><br/>';
  echo 'To: '.$data['user']->email_address.'<br/>';
  $ci = get_instance();
  echo $ci->load->view('emails/email',$data,true);
  echo '<hr />';
}

class EventHandlersTest extends UnitTestCase
{
  function __construct()
  {
    parent::__construct('Notification/Event Handler tests');

    global $ci;
    $ci = get_instance();
    Mock::generate(get_class($ci->db), 'MockDB');

    Mock::generate('Assignment');
    Mock::generate('HTW_User');
    Mock::generate('Job');
    Mock::generate('Reason');

    Mock::generatePartial('Notification','NotificationTestVersion',array('loadEmailHelper'));
  }

  // Always called before every test function
  function setUp()
  {
    global $assignment, $ci, $notification;

    // load the test subject class and substitute its db connection with a MockDB
    //$ci->load->model('notification');
    //$ci->notification->db = new MockDB();
    $notification = new NotificationTestVersion();
    $notification->db = new MockDB();

    // generate mock objects
    $client   = new MockHTW_User();
    $provider = new MockHTW_User();
    $job      = new MockJob();
    $reason   = new MockReason();
    $assignment = new MockAssignment();

    // set up mock htw_users
    $client->_html = new Readonly_htmlentities($client, null, true, ENT_QUOTES, 'UTF-8');
    $client->id = 1;
    $client->first_name = 'Zoltan';
    $client->email_address = 'lois+zoltan_hermegemony@hiretheworld.com';
    $client->notifications = '13|14|';
    $client->returns('displayName','zoltan_hermegemony');
    $client->returns('owns',true);

    $provider->_html = new Readonly_htmlentities($provider, null, true, ENT_QUOTES, 'UTF-8');
    $provider->id = 2;
    $provider->first_name = 'Consuela';
    $provider->email_address = 'lois+consuela_don_de_leon@hiretheworld.com';
    $provider->notifications = '13|14|';
    $provider->returns('displayName','consuela_don_de_leon');
    $provider->returns('owns',false);

    // set up mock job
    $job->_html = new Readonly_htmlentities($job, null, true, ENT_QUOTES, 'UTF-8');
    $job->id = 123;
    $job->title = 'Bland Job Title';
    $job->returnsByReference('owner',$provider);

    // set up mock reason
    $reason->_html = new Readonly_htmlentities($reason, null, true, ENT_QUOTES, 'UTF-8');
    $reason->name = 'Dummy reason';

    // set up mock assignment object
    $assignment->_html = new Readonly_htmlentities($assignment, null, true, ENT_QUOTES, 'UTF-8');
    $assignment->id = 777;
    $assignment->provider_title = 'Wee-a-boo';
    $assignment->returns('feedbackRatings', array(
      (object)array('name'=>'rating metric 1', 'value'=>1), 
      (object)array('name'=>'rating metric 2','value'=>2)));
    $assignment->returnsByReference('client',$client);
    $assignment->returnsByReference('provider',$provider);
    $assignment->returnsByReference('job',$job);
    $assignment->returnsByReference('reason',$reason);
  }

  // Always called after every test function
  function tearDown()
  {
  }

  ///// All functions starting with "test" will be tested /////

  function testAssignmentEnded()
  {
    global $assignment, $ci, $notification;
    //$ci->notification->assignmentEnded($assignment, 'Comments from the client for the provider');
    $notification->assignmentEnded($assignment, 'Comments from client for the provider');
  }

  function testAssignmentStarted()
  {
    global $assignment, $ci, $notification;
    // $ci->notification->assignmentStarted($assignment);
    $notification->assignmentStarted($assignment);
  }

  function testCommentForDesigner()
  {
  }

  function testCommentForOwner()
  {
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
Expectation                              Needs tally()

expect($method, $args)                   No
expectAt($timing, $method, $args)        No 
expectCallCount($method, $count)         Yes 
expectMaximumCallCount($method, $count)  No 
expectMinimumCallCount($method, $count)  Yes 
expectNever($method)                     No
expectOnce($method, $args)               Yes
expectAtLeastOnce($method, $args)        Yes
 */
