<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

// include helper libraries
require_once('application/helpers/encoding_helper.php');
require_once('application/helpers/test_email_helper.php');

// include classes and drivers which will be mocked
require_once('system/database/DB.php');
require_once('application/models/assignment.php');
require_once('application/models/comment.php');
require_once('application/models/htw_user.php');
require_once('application/models/job.php');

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
class CommentOnContractTest extends UnitTestCase
{
  function __construct()
  {
    parent::__construct('Notification model, AssignmentInvitation Tests');

    // find out what sort of DB we are currently using and generate a mock class
    $ci = &get_instance();
    Mock::generate(get_class($ci->db), 'MockDB');

    // mock up the other necessary classes
    Mock::generate('Assignment');
    Mock::generate('Comment');
    Mock::generate('HTW_User');
    Mock::generate('Job');

    // partially mock the notification model so I can override the emailhelper:
    // I don't want to get 300 emails every time this page is called!
    Mock::generatePartial('Notification','NotificationTestVersion',array('loadEmailHelper'));
    echo '<h2>In CommentOnContractTest. Units tested:</h2>';
    echo '<ul>';
    echo '<li>notification/commentOnContract</li>';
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
    global $author, $provider, $client, $assignment, $comment, $notification;

    // load the test subject class and substitute its db connection with a MockDB
    $notification = new NotificationTestVersion();
    $notification->db = new MockDB();

    // generate mock objects which are used by both test functions
    $author    = new MockHTW_User();
    $client    = new MockHTW_User();
    $provider  = new MockHTW_User();
    $job       = new MockJob();
    $assignment = new MockAssignment();
    $comment   = new MockComment();

    // set up mock htw_users
    $client->_html = new Readonly_htmlentities($client, null, true, ENT_QUOTES, 'UTF-8');
    $client->id = 1;
    $client->first_name = 'Zoltan';
    $client->email_address = 'zoltan_hermegemony@hiretheworld.com';
    $client->notifications = '19|';
    $client->returns('displayName','zoltan_hermegemony');
    $client->returns('owns',true);

    $provider->_html = new Readonly_htmlentities($provider, null, true, ENT_QUOTES, 'UTF-8');
    $provider->id = 2;
    $provider->first_name = 'Consuela';
    $provider->email_address = 'consuela_don_de_leon@hiretheworld.com';
    $provider->notifications = '19|';
    $provider->returns('displayName','consuela_don_de_leon');

    // set up mock job
    $job->_html = new Readonly_htmlentities($job, null, true, ENT_QUOTES, 'UTF-8');
    $job->id = 123;
    $job->title = 'Bland Job Title';
    $job->returnsByReference('owner',$client);

    // set up mock assignment
    $assignment->_html = new Readonly_htmlentities($assignment, null, true, ENT_QUOTES, 'UTF-8');
    $assignment->id = 123;
    $assignment->title = 'Bland Assignment Title';
    $assignment->returnsByReference('job',$job);
    $assignment->returnsByReference('provider',$provider);
    $assignment->returnsByReference('client',$client);

    // set up mock comment
    $comment->_html = new Readonly_htmlentities($comment, null, true, ENT_QUOTES, 'UTF-8');
    $comment->body = 'I have some comments for the contract.';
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
   * Tests the commentOnContract function in the notification model, with a comment by the provider.
   *
   * @access public
   * @return void
   */
  function testCommentOnContractByProvider()
  {
    global $assignment, $provider, $comment, $notification;
    $comment->returnsByReference('author',$provider);
    $notification->commentOnContract($comment, $assignment);
  }

  /**
   * Tests the commentOnContract function in the notification model, with a comment by the client.
   *
   * @access public
   * @return void
   */
  function testCommentOnContractByClient()
  {
    global $assignment, $client, $comment, $notification;
    $comment->returnsByReference('author',$client);
    $notification->commentOnContract($comment, $assignment);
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
