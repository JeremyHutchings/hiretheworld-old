<?php
// Use an alias for the Mockery namespace
use \Mockery as m;

/**
 * PaymentMethodTest
 *
 * @uses CIUnit_TestCase
 * @package ModelsTests
 * @version $id$
 * @copyright 2009-2011 HireTheWorld
 */
class ProjectsPaymentMethodTest extends CIUnit_TestCase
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
    parent::__construct('ProjectsPaymentMethod model');

    // Load the models that the tests below will need to use
    $this->CI->load->model('ProjectsPaymentMethod');
    $this->CI->load->model('PaymentMethod');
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
    global $projectsPaymentMethod, $paymentMethod, $mockedPaymentMethod;

    // Do not mock the class under test
    $projectsPaymentMethod = $this->CI->ProjectsPaymentMethod;
    $paymentMethod = $this->CI->PaymentMethod;

    $projectsPaymentMethod->clear();
    $paymentMethod->clear();

    // Make a mock class of the PaymentMethod.
    // All fields and methods are null
    $mockedPaymentMethod = m::mock('PaymentMethod');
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
   * test loadByIds
   *
   * Load from preset fixture and verify that the correct record was
   * loaded.
   */
  public function testLoadByIds()
  {
    // load fixtures
    $this->dbfixt(array('projects_payment_methods' => __CLASS__ . '/projects_payment_methods'));

    global $projectsPaymentMethod;

    // load from fixture and verify that the fixture data is present
    $projectsPaymentMethod->clear();
    $projectsPaymentMethod->loadByIds(4, 1);

    $this->assertEquals(41, $projectsPaymentMethod->id, "should load proper ProjectsPaymentMethod record");
    $this->assertEquals(0.95, $projectsPaymentMethod->confidence, "confidence was preset at 0.95");
  }

  /**
   * test calculateConfidence
   *
   * calculate confidence from a mocked PaymentMethod object
   */
  public function testCalculateConfidence()
  {
    global $projectsPaymentMethod, $mockedPaymentMethod;

    $mockedPaymentMethod->ip_addr = ip2long('127.0.0.1');
    $mockedPaymentMethod->ip_lat = 1;
    $mockedPaymentMethod->ip_long = 2;
    $mockedPaymentMethod->geo_lat = 3;
    $mockedPaymentMethod->geo_long = 4;

    // matching ip addresses
    $projectsPaymentMethod->clear();
    $projectsPaymentMethod->calculateConfidence($mockedPaymentMethod, '127.0.0.1');

    $this->assertGreaterThanOrEqual(date("Y-m-d H:i:s", strtotime("-1 second")), $projectsPaymentMethod->ip_date, "modified time out of range");
    $this->assertEquals($mockedPaymentMethod->ip_lat, $projectsPaymentMethod->ip_lat, "ip_lat should be equal");
    $this->assertEquals($mockedPaymentMethod->ip_long, $projectsPaymentMethod->ip_long, "ip_lat should be equal");
    $this->assertEquals(1, $projectsPaymentMethod->confidence, "confidence should be set to 1.0");

    // mis-matched ip addresses
    $projectsPaymentMethod->clear();
    $projectsPaymentMethod->calculateConfidence($mockedPaymentMethod, '127.0.0.2');

    $this->assertGreaterThanOrEqual(date("Y-m-d H:i:s", strtotime("-1 second")), $projectsPaymentMethod->ip_date, "modified time out of range");
    $this->assertNull($projectsPaymentMethod->ip_lat, "ip_lat should be null");
    $this->assertNull($projectsPaymentMethod->ip_long, "ip_lat should be null");
    $this->assertEquals(0, $projectsPaymentMethod->confidence, "confidence should be set to 0.0");
  }

  /**
   * test setConfidence
   *
   * test setConfidence by seeing if it propagates the confidence value
   * to the associated payment method model
   */
  public function testSetConfidence()
  {
    // load fixtures
    $this->dbfixt(array('projects_payment_methods' => __CLASS__ . '/projects_payment_methods'));
    $this->dbfixt(array('payment_methods' => __CLASS__ . '/payment_methods'));

    global $projectsPaymentMethod, $paymentMethod;

    // initial confidence from fixture is 0.80
    $paymentMethod->read(1);
    $this->assertEquals(0.80, $paymentMethod->confidence, "fixture confidence is initialized to 0.80");

    // set confidences and check
    $tests = array(
      array(41, 0.70, 1, 0.80),
      array(41, 0.80, 1, 0.80),
      array(41, 0.85, 1, 0.85),
      array(41, 1.00, 1, 1.00),
    );

    foreach ($tests as $test)
    {
      $projectPaymentMethodId = $test[0];
      $projectPaymentMethodConfidence = $test[1];
      $paymentMethodId = $test[2];
      $paymentMethodConfidence = $test[3];

      $projectsPaymentMethod->read($projectPaymentMethodId);
      $projectsPaymentMethod->setConfidence($projectPaymentMethodConfidence);

      $projectsPaymentMethod->read($projectPaymentMethodId);
      $paymentMethod->read($paymentMethodId);

      $this->assertEquals($projectPaymentMethodConfidence, $projectsPaymentMethod->confidence, "projects payment method confidence should be $projectPaymentMethodConfidence");
      $this->assertEquals($paymentMethodConfidence, $paymentMethod->confidence, "payment method confidence should be $paymentMethodConfidence");
    }

  }

  /**
   * test setConfidences
   *
   * Load fixtures and see if the confidences have actually been set
   * properly.
   */
  public function testSetConfidences()
  {
    // load fixtures
    $this->dbfixt(array('projects_payment_methods' => __CLASS__ . '/projects_payment_methods'));
    $this->dbfixt(array('payment_methods' => __CLASS__ . '/payment_methods'));

    global $projectsPaymentMethod, $paymentMethod;

    $confidences = array(0.80, 0.90, 1.00);
    foreach ($confidences as $confidence)
    {
      $projectsPaymentMethod->setConfidences(4, $confidence);

      $paymentMethod->read(1);
      $this->assertGreaterThanOrEqual($confidence, $paymentMethod->confidence, "confidence should be >= $confidence");
      $paymentMethod->read(2);
      $this->assertGreaterThanOrEqual($confidence, $paymentMethod->confidence, "confidence should be >= $confidence");
    }

  }

}

