<?php

// Use an alias for the Mockery namespace
use \Mockery as m;

/**
 * IPValidationTest
 *
 * @uses CIUnit_TestCase
 * @package LibrariesTests
 * @version $id$
 * @copyright 2009-2011 HireTheWorld
 * @author <samson@hiretheworld.com>
 */
class IPValidationTest extends CIUnit_TestCase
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
    parent::__construct('IP Validation library, all');

    // Load the libraries that the tests below will need to use
    $this->CI->load->library('ip_validation');
  }

  /**
   * setUp is run before every test
   *
   * @access public
   * @return void
   */
  public function setUp()
  {
    parent::setUp();

    // Declare globals so all the test functions below can use them
    global $ip_validation;

    // Do not mock the class under test
    $ip_validation = $this->CI->ip_validation;
    $ip_validation->reset();

$ip_validation->ip_geolocate('198.103.238.30');
print_r($ip_validation);
$ip_validation->reset();
$ip_validation->ip_geolocate('4.2.2.2');
print_r($ip_validation);
exit();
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

  /**
   * test function init
   *
   * Check user id and ip address passthrough only
   */
  public function testInit()
  {
    global $ip_validation;

    $ip_validation->init(1, '192.168.0.1');
    $this->assertEquals(1, $ip_validation->user_id(false), "checking passthrough only");
    $this->assertEquals('192.168.0.1', $ip_validation->ip_addr(), "checking passthrough only");
  }

  /**
   * test function user_id
   */
  public function testUserid()
  {
    global $ip_validation;
    $this->CI->load->model('HTW_User');

    // set invalid id
    $ip_validation->user_id('string');
    $this->assertEquals(null, $ip_validation->user_id(0), "invalid 'set': string");

    $ip_validation->user_id(0);
    $this->assertEquals(null, $ip_validation->user_id(0), "invalid 'set': 0");

    $ip_validation->user_id(-1);
    $this->assertEquals(null, $ip_validation->user_id(0), "invalid 'set': -1");

    // direct setting of user id
    $ip_validation->user_id(2);
    $this->assertEquals(2, $ip_validation->user_id(0), "valid 'set'");

    // trying to set from auth_user: not logged in
    $auth_user = m::mock('HTW_User');
    $this->CI->auth_user = &$auth_user;
    $auth_user->shouldReceive('loggedIn')->andReturn(false);

    $ip_validation->user_id(null);
    $this->assertEquals(2, $ip_validation->user_id(0), "set with null, not logged in");

    // trying to set from auth_user: logged in
    $auth_user = m::mock('HTW_User');
    $this->CI->auth_user = &$auth_user;
    $auth_user->shouldReceive('loggedIn')->andReturn(true);
    $auth_user->id = 3;

    $ip_validation->user_id(null);
    $this->assertEquals(3, $ip_validation->user_id(false), "set with null, logged in");
  }

  /**
   * test function ip_addr
   *
   * Run through a predefined sequence of ip addresses to check internal
   * state machine.
   */
  public function testIpaddr()
  {
    global $ip_validation;

    $ip_addrs = array(
      '192.168.0.2' => true,
      'null' => false,
      '1.2.3.b' => false,
      '0.0.0.0' => true,
      '0' => '0.0.0.0',
      '1.2.3.4' => true,
      '10.0.0.1' => true,
      '127.0.0.0' => true,
      '127.0.0.1' => true,
      '255.255.255.255' => true,
      '-1' => '255.255.255.255',
      '255.255.255.256' => false,
    );

    $last_valid_ip = '';
    foreach ($ip_addrs as $ip_addr => $expected)
    {
      $ip_validation->ip_addr($ip_addr);

      if ($expected)
      {
        $ip_addr = (is_bool($expected)) ? $ip_addr : $expected;

        $this->assertEquals($ip_addr, $ip_validation->ip_addr(), "valid ip address: $ip_addr");
        $last_valid_ip = $ip_addr;
      }
      else
      {
        $this->assertEquals($last_valid_ip, $ip_validation->ip_addr(), "invalid ip address: $ip_addr; last valid: $last_valid_ip");
      }

    }

  }

}