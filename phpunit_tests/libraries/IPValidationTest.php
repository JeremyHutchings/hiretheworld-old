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

  /**
   * test ip_geolocate
   *
   * Should only test for one ip address at a time because each run of
   * this test either uses a rate-limited service, or a cost per query
   * service.
   */
  public function testIpGeolocate()
  {
    global $ip_validation;

    $ip_addrs = array(
      //'198.103.238.30' => array(45.42, -75.70),  // canada.gc.ca @ ottawa
      //'204.244.192.235' => array(49.25, -123.13),  // rysk-1.ryskmanagement.com @ 1 alexander st.
    );

    foreach ($ip_addrs as $ip_addr => $location)
    {
      $ip_validation->reset();
      $ip_validation->ip_geolocate($ip_addr);
      $ipgeo_data = $ip_validation->data_ipgeo();

      // check ip geolocated data within 0.5 degrees of stored data
      $lat = $location[0];
      $long = $location[1];

      $this->assertGreaterThanOrEqual($lat - 0.5, $ipgeo_data->lat, "latitude within 0.5 degrees for $ip_addr");
      $this->assertLessThanOrEqual($lat + 0.5, $ipgeo_data->lat, "latitude within 0.5 degrees for $ip_addr");
      $this->assertGreaterThanOrEqual($long - 0.5, $ipgeo_data->long, "longitude within 0.5 degrees for $ip_addr");
      $this->assertLessThanOrEqual($long + 0.5, $ipgeo_data->long, "longitude within 0.5 degrees for $ip_addr");
    }

  }

  /**
   * test geocoding
   *
   * Test a set of cities, postal codes, countries
   */
  public function testGeocode()
  {
    global $ip_validation;

    $locations = array(
      array('vancouver', null, 'ca', 49.25, -123.13),
      array(null, 'V6A 1B2', 'ca', 49.25, -123.13),
      array(null, 'v6a1b2', 'ca', 49.25, -123.13),
      array('rome', null, 'it', 41.9, 12.5),
    );

    foreach ($locations as $location)
    {
      $city = $location[0];
      $postalcode = $location[1];
      $country = $location[2];
      $lat = $location[3];
      $long = $location[4];

      $ip_validation->reset();
      $ip_validation->geocode($city, $postalcode, null, $country);
      $geocode_data = $ip_validation->data_geocode();

      $this->assertGreaterThanOrEqual($lat - 0.5, $geocode_data->lat, "latitude within 0.5 degrees for $city, $postalcode, $country");
      $this->assertLessThanOrEqual($lat + 0.5, $geocode_data->lat, "latitude within 0.5 degrees for $city, $postalcode, $country");
      $this->assertGreaterThanOrEqual($long - 0.5, $geocode_data->long, "longitude within 0.5 degrees for $city, $postalcode, $country");
      $this->assertLessThanOrEqual($long + 0.5, $geocode_data->long, "longitude within 0.5 degrees for $city, $postalcode, $country");
    }

  }

  /**
   * test confidence
   *
   * Confidence calls ip_geolocate, so we should test only one ip
   * address at a time.  Confidence should be within 5.
   */
  public function testConfidence()
  {
    global $ip_validation;

    $tests = array(
      //array('204.244.192.235', null, 'v6a1b2', 'ca', 1.00),  // rysk-1.ryskmanagement.com vs. 1 alexander st.
      //array('142.58.102.68',   null, 'v6a1b2', 'ca', 1.00),  // www.sfu.ca vs. 1 alexander st.
      //array('207.194.125.100', null, 'v6a1b2', 'ca', 0.96),  // www.chilliwack.com vs. 1 alexander st.
      //array('198.162.157.161', null, 'v6a1b2', 'ca', 0.79),  // www.kamloops.ca vs. 1 alexander st.
      //array('208.98.229.39',   null, 'v6a1b2', 'ca', 0.37),  // www.calgary.ca vs. 1 alexander st.
      //array('198.103.238.30',  null, 'v6a1b2', 'ca', 0.00),  // www.gc.ca vs. 1 alexander st.

      array('204.244.192.235', null, 'V6A 1B2', 'ca', 1.00),  // rysk-1.ryskmanagement.com vs. 1 alexander st.
      array('204.244.192.235', null, 'V5A 1S6', 'ca', 1.00),  // rysk-1.ryskmanagement.com vs. sfu
      array('204.244.192.235', null, 'V2P 1C3', 'ca', 0.96),  // rysk-1.ryskmanagement.com vs. city of chilliwack
      array('204.244.192.235', null, 'V2C 1A2', 'ca', 0.79),  // rysk-1.ryskmanagement.com vs. city of kamloops
      array('204.244.192.235', null, 'T2P 2M5', 'ca', 0.37),  // rysk-1.ryskmanagement.com vs. city of calgary
      array('204.244.192.235', null, 'K1A 0A9', 'ca', 0.00),  // rysk-1.ryskmanagement.com vs. www.gc.ca @ ottawa
    );

    foreach ($tests as $test)
    {
      $ip_addr = $test[0];
      $city = $test[1];
      $postalcode = $test[2];
      $country = $test[3];
      $expected_confidence = $test[4];

      $confidence = $ip_validation->confidence($ip_addr, $city, $postalcode, null, $country);
      $this->assertGreaterThanOrEqual($expected_confidence - 0.05, $confidence, "confidence within 5% for $ip_addr, $city, $postalcode, $country");
      $this->assertLessThanOrEqual($expected_confidence + 0.05, $confidence, "confidence within 5% for $ip_addr, $city, $postalcode, $country");
    }

  }

  /**
   * test confidence_coordinates
   *
   * confidence_coordinates calls ip_geolocate, so we should test only
   * one ip address at a time.  Confidence should be within 5.
   */
  public function testConfidenceCoordinates()
  {
    global $ip_validation;

    $tests = array(
      array('204.244.192.235', 1.00, 49.2769, -123.0891),  // rysk-1.ryskmanagement.com vs. 1 alexander st.
      array('204.244.192.235', 1.00, 49.2675, -122.9296),  // rysk-1.ryskmanagement.com vs. sfu
      array('204.244.192.235', 0.96, 49.1757, -121.9301),  // rysk-1.ryskmanagement.com vs. city of chilliwack
      array('204.244.192.235', 0.79, 50.6697, -120.3253),  // rysk-1.ryskmanagement.com vs. city of kamloops
      array('204.244.192.235', 0.37, 51.0519, -114.0838),  // rysk-1.ryskmanagement.com vs. city of calgary
      array('204.244.192.235', 0.00, 45.4168,  -75.7002),  // rysk-1.ryskmanagement.com vs. www.gc.ca @ ottawa
    );

    foreach ($tests as $test)
    {
      $ip_addr = $test[0];
      $expected_confidence = $test[1];
      $geocode_lat = $test[2];
      $geocode_long = $test[3];

      $confidence = $ip_validation->confidence_coordinates($ip_addr, $geocode_lat, $geocode_long);

      $this->assertGreaterThanOrEqual($expected_confidence - 0.05, $confidence, "confidence within 5% for $ip_addr, $geocode_lat, $geocode_long");
      $this->assertLessThanOrEqual($expected_confidence + 0.05, $confidence, "confidence within 5% for $ip_addr, $geocode_lat, $geocode_long");
    }

  }

  /**
   * test data_confidence
   *
   * Test the data_confidence method by feeding it a known ip and postal
   * code, and checking to see if the expected data is returned.
   */
  public function testDataConfidence()
  {
    global $ip_validation;

    $tests = array(
      array('204.244.192.235', 'V6A 1B2', 'ca', 49.28349, -123.10372, 1.00, 49.2769, -123.0891),  // rysk-1.ryskmanagement.com vs. 1 alexander st.
      array('204.244.192.235', 'V5A 1S6', 'ca', 49.28349, -123.10372, 1.00, 49.2675, -122.9296),  // rysk-1.ryskmanagement.com vs. sfu
      array('204.244.192.235', 'V2P 1C3', 'ca', 49.28349, -123.10372, 0.96, 49.1757, -121.9301),  // rysk-1.ryskmanagement.com vs. city of chilliwack
      array('204.244.192.235', 'V2C 1A2', 'ca', 49.28349, -123.10372, 0.79, 50.6697, -120.3253),  // rysk-1.ryskmanagement.com vs. city of kamloops
      array('204.244.192.235', 'T2P 2M5', 'ca', 49.28349, -123.10372, 0.37, 51.0519, -114.0838),  // rysk-1.ryskmanagement.com vs. city of calgary
      array('204.244.192.235', 'K1A 0A9', 'ca', 49.28349, -123.10372, 0.00, 45.4168,  -75.7002),  // rysk-1.ryskmanagement.com vs. www.gc.ca @ ottawa
    );

    foreach ($tests as $test)
    {
      $ip_addr = $test[0];
      $postalcode = $test[1];
      $country = $test[2];
      $ipgeo_lat = $test[3];
      $ipgeo_long = $test[4];
      $confidence = $test[5];
      $geocode_lat = $test[6];
      $geocode_long = $test[7];

      $ip_validation->confidence($ip_addr, null, $postalcode, null, $country);
      $data = $ip_validation->data_confidence();

      $this->assertEquals($ip_addr, $data->ip_addr, "ip addresses should match for $ip_addr, $postalcode");

      $this->assertGreaterThanOrEqual($ipgeo_lat - 0.5, $data->ip_lat, "latitude within 0.5 degrees for $ip_addr, $postalcode");
      $this->assertLessThanOrEqual($ipgeo_lat + 0.5, $data->ip_lat, "latitude within 0.5 degrees for $ip_addr, $postalcode");
      $this->assertGreaterThanOrEqual($ipgeo_long - 0.5, $data->ip_long, "longitude within 0.5 degrees for $ip_addr, $postalcode");
      $this->assertLessThanOrEqual($ipgeo_long + 0.5, $data->ip_long, "longitude within 0.5 degrees for $ip_addr, $postalcode");

      $this->assertGreaterThanOrEqual($confidence - 0.05, $data->confidence, "confidence within 5% for $ip_addr, $postalcode");
      $this->assertLessThanOrEqual($confidence + 0.05, $data->confidence, "confidence within 5% for $ip_addr, $postalcode");

      $this->assertGreaterThanOrEqual($geocode_lat - 0.5, $data->geo_lat, "latitude within 0.5 degrees for $ip_addr, $postalcode");
      $this->assertLessThanOrEqual($geocode_lat + 0.5, $data->geo_lat, "latitude within 0.5 degrees for $ip_addr, $postalcode");
      $this->assertGreaterThanOrEqual($geocode_long - 0.5, $data->geo_long, "longitude within 0.5 degrees for $ip_addr, $postalcode");
      $this->assertLessThanOrEqual($geocode_long + 0.5, $data->geo_long, "longitude within 0.5 degrees for $ip_addr, $postalcode");
    }

  }

  /**
   * test distance
   *
   * Test the distance function by feeding it known coordinates and
   * checking against known distances.
   */
  public function testDistance()
  {
    global $ip_validation;

    $tests = array(
      array(49.28349, -123.10372, 49.2675, -122.9296, 12.8),  // 1 alexander st. vs. sfu
      array(49.28349, -123.10372, 49.1757, -121.9301, 86.1),  // 1 alexander st. vs. city of chilliwack
      array(49.28349, -123.10372, 50.6697, -120.3253, 251),   // 1 alexander st. vs. city of kamloops
      array(49.28349, -123.10372, 51.0519, -114.0838, 672),   // 1 alexander st. vs. city of calgary
      array(49.28349, -123.10372, 45.4168,  -75.7002, 3539),  // 1 alexander st. vs. www.gc.ca @ ottawa
    );

    foreach ($tests as $test)
    {
      $latA = $test[0];
      $longA = $test[1];
      $latB = $test[2];
      $longB = $test[3];
      $expected_distance = $test[4];

      $distance = $ip_validation->distance($latA, $longA, $latB, $longB);
      $distance /= 1000;

      $this->assertGreaterThanOrEqual($expected_distance * 0.99, $distance, "distance should be within 1%: $latA, $longA, $latB, $longB");
      $this->assertLessThanOrEqual($expected_distance * 1.01, $distance, "distance should be within 1%: $latA, $longA, $latB, $longB");
    }

  }

}