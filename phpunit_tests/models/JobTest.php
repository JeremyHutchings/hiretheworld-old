<?php

// Use an alias for the Mockery namespace
use \Mockery as m;

/**
 * JobTest
 *
 * @uses CIUnit_TestCase
 * @package ModelsTests
 * @version $id$
 * @copyright 2009-2011 HireTheWorld
 * @author Lois Chan-Pedley <lois@hiretheworld.com>
 */
class JobTest extends CIUnit_TestCase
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
    parent::__construct('jobModel, isPrivate, isHourly, and isFixed functions only');
  }

  public function setUp() 
  {
    parent::setUp();

    global $job;

    // Load the models that the tests below will need to use
    // create a detached temporary model so that its state is destroyed in between tests
    $job = $this->CI->load->model_temp('Job', true, false);
  }

  
  public function tearDown()
  {
  
  }
  
  function testIsPrivate(){
  
    // private jobs == 1
    global $job;
    
    // newly created job should not be private
    $this->assertFalse($job->isPrivate());
    
    // private jobs should be private
    $job->private = 1;
    $this->assertTrue($job->isPrivate());
    
    // settting the job to public and recheck
    $job->private = 0;
    $this->assertFalse($job->isPrivate());
  }
  
  function testIsHourly()
  {
    global $job;
    
    // default job should be fixed rate
    $this->assertFalse($job->isHourly());
    
    $jobStatus = 
      array(
        'draft',
        'canceled',
        'pending',
        'open',
        'hired',
        'ended'
      );
    
    // no matter what status this job has, unless the type is changed manually
    // the job type should always be fixed
    foreach ($jobStatus as $status)
    {
      $job->status = $status;
      $this->assertFalse($job->isHourly());
    }
    
    // manually set the job to hourly rate
    // this job should be hourly
    $job->type = 'h';
    $this->assertTrue($job->isHourly());
    
    // manually set the job back to fixed rate
    // this job should not be hourly
    $job->type = 'f';
    $this->assertFalse($job->isHourly());
    
  }
  
  function testIsFixed()
  {
    global $job;
    
    // default job should be fixed rate
    $this->assertTrue($job->isFixed());
    
    $jobStatus = 
        array(
          'draft',
          'canceled',
          'pending',
          'open',
          'hired',
          'ended'
        );
    
    // no matter what status this job has, unless the type is changed manually
    // the job type should always be fixed
    foreach ($jobStatus as $status)
    {
      $job->status = $status;
      $this->assertTrue($job->isFixed());
    }
    
    // manually set the job to hourly rate
    // this job should not be fixed rate
    $job->type = 'h';
    $this->assertFalse($job->isFixed());
    
    // manually set the job to fixed rate
    // this job should be fixed rate
    $job->type = 'f';
    $this->assertTrue($job->isFixed());
    
  }
}