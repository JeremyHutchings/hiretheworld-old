<?php

// Use an alias for the Mockery namespace
use \Mockery as m;

/**
 * NotificationTest
 *
 * @uses CIUnit_TestCase
 * @package ModelsTests
 * @version $id$
 * @copyright 2009-2011 HireTheWorld
 * @author Lois Chan-Pedley <lois@hiretheworld.com>
 */
class NotificationPasswordsTest extends CIUnit_TestCase
{

  /**
   * __construct
   *
   * @access public
   * @return void
   */
  public function __construct()
  {
    // Name this test bundle
    parent::__construct('Notification model, event handlers relating to passwords');

    // Load the helpers. Encoding is needed to get the utf8 straight in the
    // text of the email; test_email is for displaying the text of the emails
    // on screen rather than actually sending them
    $this->CI->load->helper('encoding');
    $this->CI->load->helper('test_email');

    // Load the models that the tests below will need to use
    $this->CI->load->model('HTW_User');
    $this->CI->load->model('Notification');

  }

  /**
   * setUp is run before every test
   *
   * @access public
   * @return void
   */
  public function setUp()
  {
    // Declare globals so all the test functions below can use them
    global $user, $notification;
    $this->tearDown();
    parent::setUp();

    // Make a mock class of the HTW_User. All fields and methods are null
    $user = m::mock('HTW_User');
    // Make a partially mocked class of Notification:
    // Only loadEmailHelper() and save() are made to return null; everything
    // else behaves as a normal notification object would.
    $notification = m::mock('Notification[loadEmailHelper,save]');
    // Set up mocked functions to do nothing
    $notification->shouldReceive('loadEmailHelper');
    $notification->shouldReceive('save');

    // Set up the necessary fields for the user object
    $user->_html = new Readonly_htmlentities($user, null, true, ENT_QUOTES, 'UTF-8');
    $user->id = 1;
    $user->first_name = 'Zoltan';
    $user->email_address = 'zoltan_hermegemony@hiretheworld.com';
    $user->notifications = '30|31|';
    $user->user_name = 'zoltan_hermegemony';
    $user->shouldReceive('displayName')->andReturn('Zoltan H');
  }

  /**
   * tearDown is run after every test
   *
   * @access public
   * @return void
   */
  public function tearDown()
  {
  }

  public function testPasswordChange()
  {
    global $user, $notification;
    $notification->passwordChange($user, '\/3ry $3cu|^e p45$w0rd');
  }

  public function testPasswordReset()
  {
    global $user, $notification;
    $user->_password = '\/3ry $3cu|^e p45$w0rd';
    $notification->passwordReset($user);
  }

}

