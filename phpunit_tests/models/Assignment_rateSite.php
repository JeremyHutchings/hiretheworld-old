<?php

// Use an alias for the Mockery namespace
use \Mockery as m;

/**
 * AssignmentPaymentStuffTest
 *
 * @uses CIUnit_test_Case
 * @package Modelstest_s
 * @version $id$
 * @copyright 2009-2011 HireTheWorld
 */
class AssignmentPaymentStuffTest extends CIUnit_TestCase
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
    parent::__construct('Assignment model');
  }

  public function setUp() {
    parent::setUp();
    global $a, $job, $owner, $address, $country, $payment, $candidate, $rating;

    // Load the models that the tests below will need to use

    $this->CI->load->model('Assignment');

    // create a partial mock object of assignment so that fake jobs, owners,
    // addresses and countries and codes can be returned
    $a = m::mock('Assignment[job, client, provider, application]');

    // create a series of full or partial mocks
    $this->CI->load->model('Job');
    $this->CI->load->model('HTW_User');
    $this->CI->load->model('Address');
    $this->CI->load->model('Country');
    $this->CI->load->model('Candidate');
    $this->CI->load->model('Rating');
    $job     = m::mock('Job');
    $owner   = m::mock('HTW_User');
    $address = m::mock('Address');
    $country = m::mock('Country');
    $candidate = m::mock('Candidate');
    $rating = m::mock('Rating');

    // ...and chain them back to $a!
    $a->shouldReceive('application')->andReturn($candidate);
    $address->shouldReceive('country')->andReturn($country);
    $owner->shouldReceive('address')->andReturn($address);
    $job->shouldReceive('owner')->andReturn($owner);
    $a->shouldReceive('job')->andReturn($job);
    
    
  }

  public function tearDown()
  {
  }
  
  function testRateSite()
  {
    $this->dbfixt(array('site_ratings' => 'AssignmentTest_rateSite/site_ratings'));
    
  }
  
  function testTerms()
  {
    global $a, $candidate, $job;
    $user = $this->CI->load->model_temp('HTW_User', true, false);
    
    $job->shouldReceive('isFixed')->andReturn(true)->once();
    $job->shouldReceive('isHourly')->andReturn(false);
    
    $candidate->shouldReceive('bidDescription')->andReturn('full USD');
    $candidate->shouldReceive('bid')->with('money')->andReturn('money USD');
    $candidate->shouldReceive('bid')->with('short')->andReturn('money USD')->once();
    $candidate->shouldReceive('bid')->andReturn('number USD')->once();
    
    $this->assertEquals('full USD', $a->terms($user, 'full'));
    $this->assertEquals('money USD', $a->terms($user, 'money'));
    $this->assertEquals('number USD', $a->terms($user, 'number'));
    $candidate->shouldReceive('bid')->with('short')->andReturn('short');
    $this->assertEquals('Fixed price - short', $a->terms($user));
    
    $job->shouldReceive('isFixed')->andReturn(false);
    $this->assertEquals('', $a->terms($user));
  }
  
  function testHoursBilled(){
    global $a;
    $this->dbfixt(array('fr_hours' => 'AssignmentTest_rateSite/fr_hours'));
    $temp_a = $this->CI->load->model_temp('Assignment', true, false);
    
    $a->id = 3; // reads all the assignment_id = 3
    $this->assertEquals(120, $a->hoursBilled());
    
    $temp_a->id = 123; //random number
    $this->assertEquals(0, $temp_a->hoursBilled());
    
    // float number
    $temp_a = $this->CI->load->model_temp('Assignment', true, false);
    $temp_a->id = 4;
    $this->assertEquals(2.3456, $temp_a->hoursBilled());
  }
  
  function testFeedbackScore()
  {
    global $a, $rating, $job;
    $a->provider_id = 123;
    
    //echo $a->provider_id;
    $rating->shouldReceive('score')->with(m::any(), m::any())->andReturn(2.0);
    $this->assertEquals(2.0,$a->feedbackScore('client'));
    $this->assertEquals(2.0,$a->feedbackScore('client'));
    $this->assertEquals(2.0,$a->feedbackScore('client'));
    $this->assertEquals(2.0,$a->feedbackScore('client'));
  }
}