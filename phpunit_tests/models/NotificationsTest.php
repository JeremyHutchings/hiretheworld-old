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
class NotificationTest extends CIUnit_TestCase
{

  public function __construct()
  {
    parent::__construct('Notification model');

    $this->CI->load->helper('encoding');
    $this->CI->load->helper('test_email');

    $this->CI->load->model('HTW_User');
    $this->CI->load->model('Notification');

  }

  public function setUp()
  {
    global $user, $notification;
    $this->tearDown();
    parent::setUp();

    $user = m::mock('HTW_User');
    $notification = m::mock('Notification[loadEmailHelper,save]');
    $notification->shouldReceive('loadEmailHelper')->andReturn(null);
    $notification->shouldReceive('save');

    $user->_html = new Readonly_htmlentities($user, null, true, ENT_QUOTES, 'UTF-8');
    $user->id = 1;
    $user->first_name = 'Zoltan';
    $user->email_address = 'zoltan_hermegemony@hiretheworld.com';
    $user->notifications = '30|31|';
    //$user->expects($this->any())->method('displayName')->will($this->returnValue('zoltan_hermegemony'));
    $user->user_name = 'zoltan_hermegemony';
    $user->shouldReceive('displayName')->andReturn('Zoltan H');
  }

  public function tearDown()
  {
    parent::tearDown();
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

