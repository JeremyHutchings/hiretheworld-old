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

    $this->CI->load->model('Job');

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

  /************************************
    Test cases
  *************************************/
  public function testIsPrivate()
  {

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

  public function testOwner()
  {
    $mockedJob = $this->getMock('Job',array('getRelatedModel'));
    $mockedJob->expects($this->once())
              ->method('getRelatedModel')
              ->with('fr_user', 'owner_id')
              ->will($this->returnValue('Went into jobs and called getRelatedModel'));
    $mockedJob->owner();
  }

  public function testSubcategory()
  {
    $mockedJob = $this->getMock('Job',array('getRelatedModel'));
    $mockedJob->expects($this->once())
              ->method('getRelatedModel')
              ->with('subcategory', 'subcategory_id')
              ->will($this->returnValue('Went into jobs and called getRelatedModel'));
    $mockedJob->subcategory();
  }
  
  public function testType()
  {
    global $job;
    
    $job->id = null;
    $job->type = null;
    $this->assertEquals('Undefined', $job->type());
    $job->type = 'h';
    $this->assertEquals('Undefined', $job->type());
    $job->type = 'f';
    $this->assertEquals('Undefined', $job->type());

    $job->id = 1234;
    $job->type = null;
    $this->assertEquals('Hourly Rate', $job->type());
    $job->type = 'h';
    $this->assertEquals('Hourly Rate', $job->type());
    $job->type = 'f';
    $this->assertEquals('Fixed Budget', $job->type());
  }

  public function testIsHourly()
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

  public function testIsFixed()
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

  public function testOpenRestricted()
  {

    global $job;
    $this->dbfixt(array('fr_candidates' => 'JobTest/fr_candidates'));
    $this->dbfixt(array('fr_jobs' => 'JobTest/fr_jobs'));
    //$this->dbfixt(array('users' => 'JobTest/users'));
    $this->CI->load->model('HTW_User','u',true);
    $u = $this->CI->u->read(12);
    //$job->open_restricted($u);


  }

  public function testVisibility()
  {
    global $job;

    // Job visibility depends on the job existance, job status, 
    // the value of job's private' flag and the job posting status 

    // Non-existing job's visibility should always be 'Undefined'
    $job->id = null;
    for( $status = 0; $status < 10; $status++ ) 
    {
      $job->status = $status;

      // 1. Public, accepting applications
      $job->private = 0;
      $job->accept_applications = 1;
      $this->assertEquals('Undefined', $job->visibility());

      // 2. Private, accepting applications
      $job->private = 1;
      $job->accept_applications = 1;
      $this->assertEquals('Undefined', $job->visibility());

      // 3. Public, not accepting applications
      $job->private = 0;
      $job->accept_applications = 0;
      $this->assertEquals('Undefined', $job->visibility());

      // 4. Private, not accepting applications
      $job->private = 1;
      $job->accept_applications = 0;
      $this->assertEquals('Undefined', $job->visibility());
   }

    // Existing job's visibility depends on other conditions
    $job->id = 1234;

    // 1. Public, accepting applications
    $job->private = 0;
    $job->accept_applications = 1;
    for( $status = 0; $status < 10; $status++ ) 
    {
      $job->status = $status;
      if( $job->status == Job::$_STATUS['draft'] or $job->status == Job::$_STATUS['canceled'] )
        $this->assertEquals('Not Active', $job->visibility());
      elseif( $job->status == Job::$_STATUS['pending'] )
        $this->assertEquals('Invite Only', $job->visibility());
      else 
        $this->assertEquals('Public', $job->visibility());
    }

    // 2. Private, accepting applications
    $job->private = 1;
    $job->accept_applications = 1;
    for( $status = 0; $status < 10; $status++ ) 
    {
      $job->status = $status;
      if( $job->status == Job::$_STATUS['draft'] or $job->status == Job::$_STATUS['canceled'] )
        $this->assertEquals('Not Active', $job->visibility());
      else
        $this->assertEquals('Invite Only', $job->visibility());
    }

    // 3. Public, not accepting applications
    $job->private = 0;
    $job->accept_applications = 0;
    for( $status = 0; $status < 10; $status++ ) 
    {
      $job->status = $status;
      if( $job->status == Job::$_STATUS['draft'] or $job->status == Job::$_STATUS['canceled'] )
        $this->assertEquals('Not Active', $job->visibility());
      else
        $this->assertEquals('Closed', $job->visibility());
    }

    // 4. Private, not accepting applications
    $job->private = 1;
    $job->accept_applications = 0;
    for( $status = 0; $status < 10; $status++ ) 
    {
      $job->status = $status;
      if( $job->status == Job::$_STATUS['draft'] or $job->status == Job::$_STATUS['canceled'] )
        $this->assertEquals('Not Active', $job->visibility());
      else
        $this->assertEquals('Closed', $job->visibility());
    }
  }

  public function testDuration()
  {
    global $job;

    // new created job should not have a duration
    //$this->assertEquals(null, $job->duration());

    // case 1
    $job->duration = 1;
    $this->assertEquals('Less than 1 week', $job->duration());

    // case 2
    $job->duration = 2;
    $this->assertEquals('Less than 1 month', $job->duration());

    // case 3
    $job->duration = 3;
    $this->assertEquals('1 to 3 months', $job->duration());

    // case 4
    $job->duration = 4;
    $this->assertEquals('3 to 6 months', $job->duration());

    // case 5
    $job->duration = 5;
    $this->assertEquals('More than 6 months', $job->duration());

    // undefined durations should return null
    // try{
      // $job->duration = 0;
    // }catch(Exception $e){
      // $this->assertEquals(null, $job->duration());
    // }
    // try{
      // $job->duration = 'a';
    // }catch(Exception $e){
      // $this->assertEquals(null, $job->duration());
    // }
  }

  public function testWorkload()
  {
    global $job;

    //newly created job should not have a workload defined
    //$this->assertEquals(null, $job->workload());

    // case 1
    $job->workload = 1;
    $this->assertEquals('Less than 10 hours a week', $job->workload());

    // case 2
    $job->workload = 2;
    $this->assertEquals('10 to 30 hours a week', $job->workload());

    // case 3
    $job->workload = 3;
    $this->assertEquals('More than 30 hours a week', $job->workload());

    // undefined workload should return null
    // try{
      // $job->duration = -1;
    // }catch(Exception $e){
      // $this->assertEquals(null, $job->workload());
    // }
    // try{
      // $job->duration = 'a';
    // }catch(Exception $e){
      // $this->assertEquals(null, $job->workload());
    // }
  }

  public function testIs()
  {
    global $job;

    $job->id = 1234;  // assigning a PK to the job so it will get around exists()

    // newly created job has null status
    $this->assertEquals(null, $job->status);

    // draft
    $job->status = Job::$_STATUS['draft'];
    $this->assertTrue($job->exists());
    $this->assertTrue($job->is('draft'));
    $jobStatus =
        array(
          //'draft',
          'canceled',
          'pending',
          'open',
          'hired',
          'ended'
        );

    foreach ($jobStatus as $status){
      $this->assertFalse($job->is($status));
    }

    // canceled
    $job->status = Job::$_STATUS['canceled'];
    $this->assertTrue($job->is('canceled'));
    $jobStatus =
        array(
          'draft',
          //'canceled',
          'pending',
          'open',
          'hired',
          'ended'
        );

    foreach ($jobStatus as $status){
      $this->assertFalse($job->is($status));
    }

    // pending
    $job->status = Job::$_STATUS['pending'];
    $this->assertTrue($job->is('pending'));
    $jobStatus =
        array(
          'draft',
          'canceled',
          //'pending',
          'open',
          'hired',
          'ended'
        );

    foreach ($jobStatus as $status){
      $this->assertFalse($job->is($status));
    }

    // open
    $job->status = Job::$_STATUS['open'];
    $this->assertTrue($job->is('open'));
    $jobStatus =
        array(
          'draft',
          'canceled',
          'pending',
          //'open',
          'hired',
          'ended'
        );

    foreach ($jobStatus as $status){
      $this->assertFalse($job->is($status));
    }

    // hired
    $job->status = Job::$_STATUS['hired'];
    $this->assertTrue($job->is('hired'));
    $jobStatus =
        array(
          'draft',
          'canceled',
          'pending',
          'open',
          //'hired',
          'ended'
        );

    foreach ($jobStatus as $status){
      $this->assertFalse($job->is($status));
    }

    // ended
    $job->status = Job::$_STATUS['ended'];
    $this->assertTrue($job->is('ended'));
    $jobStatus =
        array(
          'draft',
          'canceled',
          'pending',
          'open',
          'hired',
          //'ended'
        );

    foreach ($jobStatus as $status){
      $this->assertFalse($job->is($status));
    }

    // negotiation
    $job->status = 3; //pending
    $this->assertTrue($job->is('negotiation'));
    $job->status = 4; //open
    $this->assertTrue($job->is('negotiation'));
  }

  public function testStatus()
  {
    global $job;

    // assigning a PK to this job so it will get around exists()
    $job->id = 1234;

    /***************    5 days ago       **************/
    $date = date('Y-m-d H:i:s');
    $before = strtotime(date("Y-m-d H:i:s", strtotime($date)) . " -5 day");

    // draft
    $job->status = Job::$_STATUS['draft'];
    $job->last_change_date = date('Y-m-d H:i:s', $before);
    $this->assertEquals('Draft Created 5 days ago', $job->status());

    //pending
    $job->status = Job::$_STATUS['pending'];
    $job->publish_date = date('Y-m-d H:i:s', $before);
    $this->assertEquals('Awaiting Approval. Posted 5 days ago', $job->status());

    //open
    $job->status = Job::$_STATUS['open'];
    $job->publish_date = date('Y-m-d H:i:s', $before);
    $this->assertEquals('Open. Published 5 days ago', $job->status());

    //hired
    $job->status = Job::$_STATUS['hired'];
    $job->start_date = date('Y-m-d H:i:s', $before);
    $this->assertEquals('In Progress. Started 5 days ago', $job->status());

    //ended
    $job->status = Job::$_STATUS['ended'];
    $job->close_date = date('Y-m-d H:i:s', $before);
    $this->assertEquals('Completed 5 days ago', $job->status());

    //canceled
    $job->status = Job::$_STATUS['canceled'];
    $job->close_date = date('Y-m-d H:i:s', $before);
    $this->assertEquals('Canceled 5 days ago', $job->status());

    /***************     seconds ago       **************/
    // seconds ago
    $before = strtotime(date("Y-m-d H:i:s", strtotime($date)) . " -49 second");
    $job->status = Job::$_STATUS['canceled'];
    $job->close_date = date('Y-m-d H:i:s', $before);
    $this->assertEquals('Canceled seconds ago', $job->status());

    /***************    (hours converted into days)       **************/
    $before = strtotime(date("Y-m-d H:i:s", strtotime($date)) . " -96 hour");
    $job->status = Job::$_STATUS['canceled'];
    $job->close_date = date('Y-m-d H:i:s', $before);
    $this->assertEquals('Canceled 4 days ago', $job->status());

    /***************    cannot go beyond now       **************/
    $before = strtotime(date("Y-m-d H:i:s", strtotime($date)) . " +96 hour");
    $job->status = Job::$_STATUS['canceled'];
    $job->close_date = date('Y-m-d H:i:s', $before);
    $this->assertEquals('Canceled seconds ago', $job->status());

    /***************    round off      **************/
    $before = strtotime(date("Y-m-d H:i:s", strtotime($date)) . " -1 day 5 minute");
    $job->status = Job::$_STATUS['canceled'];
    $job->close_date = date('Y-m-d H:i:s', $before);
    $this->assertEquals('Canceled 23 hours ago', $job->status());

    /***************    Last elseif statement in funciton      **************/
    $this->assertEquals('23 hours ago', $job->status('time'));

  }

  public function testAllowInvitation()
  {
    global $job;
    $user = $this->CI->load->model_temp('HTW_User', true, false);
    $owner = $this->CI->load->model_temp('HTW_User', true, false);
    $nonexist_user = $this->CI->load->model_temp('HTW_User', true, false);

    $job->owner_id = 1234;
    $owner->id = $job->owner_id;
    $user->id = 123;

    // non existing job should not allow invitation
    $job->status = Job::$_STATUS['open'];
    $this->assertFalse($job->allowInvitation($job->owner_id));
    $this->assertFalse($job->allowInvitation($owner));

    // assigning PK to the job
    $job->id = 12;

    // user is the owner but job's status is still not in negotiation should not be able to invite
    $jobStatus = array('draft', 'canceled', 'ended');
    foreach ($jobStatus as $status)
    {
      $job->status = Job::$_STATUS[$status];
      $this->assertFalse($job->allowInvitation($user));
      $this->assertFalse($job->allowInvitation($user->id));
      $this->assertFalse($job->allowInvitation($owner));
      $this->assertFalse($job->allowInvitation($owner->id));
      $this->assertFalse($job->allowInvitation($nonexist_user));
      $this->assertFalse($job->allowInvitation($nonexist_user->id));
    }
    // @todo: what is active status in function is($status)??
    // open job, and owner should be able to invite
    $job->status = Job::$_STATUS['open'];
    $this->assertTrue($job->allowInvitation($owner));
    $this->assertTrue($job->allowInvitation($owner->id));

    // owners can also invite others to pending jobs
    $job->status = Job::$_STATUS['pending'];
    $this->assertTrue($job->allowInvitation($owner));
    $this->assertTrue($job->allowInvitation($owner->id));

    // users that are not owner should not be able to invite to open or pending jobs
    $this->assertFalse($job->allowInvitation($user));
    $this->assertFalse($job->allowInvitation($user->id));

    // non exist users
    $this->assertFalse($job->allowInvitation($nonexist_user));
    $this->assertFalse($job->allowInvitation($nonexist_user->id));
  }

  public function testAllowInterview()
  {
    global $job;
    $user = $this->CI->load->model_temp('HTW_User', true, false);
    $owner = $this->CI->load->model_temp('HTW_User', true, false);
    $nonexist_user = $this->CI->load->model_temp('HTW_User', true, false);

    // init
    $job->owner_id = 123;
    $user->id = 111;
    $owner->id = $job->owner_id;


    // non-existing job should not allow interview
    $job->status = Job::$_STATUS['open']; // open the job
    $this->assertFalse($job->allowInterview($owner->id));
    $this->assertFalse($job->allowInterview($owner));

    // assign PK to the job
    $job->id = 12;

    // check every job status except draft
    $jobStatus = array('canceled', 'open', 'hired', 'ended');
    foreach($jobStatus as $status)
    {
      $job->status = Job::$_STATUS[$status];
      $this->assertTrue($job->allowInterview($owner));
      $this->assertTrue($job->allowInterview($owner->id));
      $this->assertFalse($job->allowInterview($user));
      $this->assertFalse($job->allowInterview($user->id));
      $this->assertFalse($job->allowInterview($nonexist_user));
      $this->assertFalse($job->allowInterview($nonexist_user->id));
    }

    $job->status = Job::$_STATUS['draft'];
    $this->assertFalse($job->allowInterview($owner));
    $this->assertFalse($job->allowInterview($owner->id));
    $this->assertFalse($job->allowInterview($user));
    $this->assertFalse($job->allowInterview($user->id));
    $this->assertFalse($job->allowInterview($nonexist_user));
    $this->assertFalse($job->allowInterview($nonexist_user->id));
  }

  public function testAllowMessage()
  {

    global $job;
    $user = $this->CI->load->model_temp('HTW_User', true, false);
    $owner = $this->CI->load->model_temp('HTW_User', true, false);
    $candidate = $this->CI->load->model_temp('HTW_User', true, false);
    $nonexist_user = $this->CI->load->model_temp('HTW_User', true, false);
    $this->dbfixt(array('fr_candidates' => 'JobTest/candidates'));

    // init
    $job->owner_id = 123; // owner id does not matter
    $user->id = 111;      // assign a random id to user
    $candidate->id = 60;  // candidate id has to match the provider_id
    $owner->id = $job->owner_id;


    // non-existing job should not allow messaging
    $job->status = Job::$_STATUS['open'];
    //$this->assertFalse($job->allowMessage($owner->id));
    //$this->assertFalse($job->allowMessage($owner));

    // assign PK to the job
    // $job->id has to match the job_id in fixture file

    // owner can always message on hired, ended, and canceled job
    // candidates that are hired, interviewing, or pending should be able to message
    $jobStatus = array('hired', 'ended', 'canceled');
    foreach($jobStatus as $status)
    {
      /*****************
        (job_id) = (candidate status):
        1 = draft
        2 = withdrawn
        3 = rejected
        4 = invited
        5 = applied
        6 = interviewing
        7 = pending
        8 = hired
      *****************/
      $job->status = Job::$_STATUS[$status];
      for( $i = 1; $i <= 5; $i++ ){
        $job->id = $i;
        $this->assertTrue($job->allowMessage($owner));
        $this->assertTrue($job->allowMessage($owner->id));
        $this->assertFalse($job->allowMessage($user));
        $this->assertFalse($job->allowMessage($user->id));
        $this->assertFalse($job->allowMessage($candidate));
        $this->assertFalse($job->allowMessage($candidate->id));
        $this->assertFalse($job->allowMessage($nonexist_user));
        $this->assertFalse($job->allowMessage($nonexist_user->id));
      }

      // interviewing, pending, or hired should be able to message when job is not draft or canceled
      for( $i = 6; $i <= 8; $i++ ){
        $job->id = $i;
        $this->assertTrue($job->allowMessage($owner));
        $this->assertTrue($job->allowMessage($owner->id));
        $this->assertFalse($job->allowMessage($user));
        $this->assertFalse($job->allowMessage($user->id));
        $this->assertTrue($job->allowMessage($candidate));
        $this->assertTrue($job->allowMessage($candidate->id));
        $this->assertFalse($job->allowMessage($nonexist_user));
        $this->assertFalse($job->allowMessage($nonexist_user->id));
      }
    }

    // candidate should be able to message on pending and open jobs
    // if they are hired or interviewed
    // other user should not be able to message at all
    $jobStatus2 = array('pending', 'open');
    foreach($jobStatus2 as $j_status)
    {
      $job->status =  $job->status = Job::$_STATUS[$j_status];
      for( $i = 1; $i <= 5; $i++ ){
        $job->id = $i;
        $this->assertTrue($job->allowMessage($owner));
        $this->assertTrue($job->allowMessage($owner->id));
        $this->assertFalse($job->allowMessage($user));
        $this->assertFalse($job->allowMessage($user->id));
        $this->assertFalse($job->allowMessage($candidate));
        $this->assertFalse($job->allowMessage($candidate->id));
        $this->assertFalse($job->allowMessage($nonexist_user));
        $this->assertFalse($job->allowMessage($nonexist_user->id));
      }
      for( $i = 6; $i <= 8; $i++ ){
        $job->id = $i;
        $this->assertTrue($job->allowMessage($owner));
        $this->assertTrue($job->allowMessage($owner->id));
        $this->assertFalse($job->allowMessage($user));
        $this->assertFalse($job->allowMessage($user->id));
        $this->assertTrue($job->allowMessage($candidate));
        $this->assertTrue($job->allowMessage($candidate->id));
        $this->assertFalse($job->allowMessage($nonexist_user));
        $this->assertFalse($job->allowMessage($nonexist_user->id));
      }
    }

    // no one can message on draft job
    $job->status = Job::$_STATUS['draft'];
    $this->assertFalse($job->allowMessage($owner));
    $this->assertFalse($job->allowMessage($owner->id));
    $this->assertFalse($job->allowMessage($user));
    $this->assertFalse($job->allowMessage($user->id));
    $this->assertFalse($job->allowMessage($candidate));
    $this->assertFalse($job->allowMessage($candidate->id));
    $this->assertFalse($job->allowMessage($nonexist_user));
    $this->assertFalse($job->allowMessage($nonexist_user->id));
  }

  public function testAllowApplication()
  {
    global $job;

    $job->owner_id = 123; // owner id does not matter

    $jobID = array( 'not existing' => null, 'existing' => 1234 );
    $deleted = array( 'deleted' => 1, 'live' => 0 );
    $acceptApplications = array( 'yes' => 1, 'no' => 0 );

    $users = array(
      'owner'     => $this->CI->load->model_temp('HTW_User', true, false),
      'candidate' => $this->CI->load->model_temp('HTW_User', true, false),
      'user'      => $this->CI->load->model_temp('HTW_User', true, false),
      'nonexist_user' => $this->CI->load->model_temp('HTW_User', true, false)
    );
   
    // init
    $users['owner']->id = $job->owner_id;
    $users['owner_id'] = $users['owner']->id;
    $users['user']->id = 111;      // assign a random id to user
    $users['user_id'] = $users['user']->id;
    $users['candidate']->id = 60;  // match the provider_id
    $users['candidate_id'] = $users['candidate']->id;
    $users['nonexist_user']->id = null;
    $users['nonexist_user_id'] = null;

    $this->dbfixt( array('fr_candidates' => 'JobTest/candidates') );

    // non existing job, deleted job, job with the accept_applications flag
    // set to 0 should not allow application
    for( $status = 0; $status < 10; $status++ )
    {
      foreach( $jobID as $id )
        foreach( $deleted as $del )
          foreach( $acceptApplications as $acc )
          {
            $job->id = $id;
            $job->deleted = $del;
            $job->accept_applications = $acc;
            $job->status = $status;
            
            if( !is_null($id) and !$job->deleted and $job->accept_applications ) continue;
             
            foreach( $users as $user )
              $this->assertFalse( $job->allowApplication($user) );
          }
    }

    /*****************
      Existing job: any contractor beside the rejected candidate can apply;
                    no application should be allowed for draft and canceled jobs
 
      note: we loop through 8 database candidate records each of which has
            a job id equals to a specific candidate status from the following list

      1 = draft
      2 = withdrawn
      3 = rejected
      4 = invited
      5 = applied
      6 = interviewing
      7 = pending
      8 = hired

      @todo Actually, the owner should not be able to apply
    *****************/
    $job->accept_applications = 1;
    $job->deleted = 0;
    for( $jobStatus = 1; $jobStatus < 10; $jobStatus++ )
    {
      $job->status = $jobStatus;

      for( $candidateStatus = 1; $candidateStatus <= 8; $candidateStatus++ )
      {
        $job->id = $candidateStatus;

        foreach( $users as $name => $user )
        {
          if( $job->status == job::$_STATUS['draft']
           or $job->status == job::$_STATUS['canceled'] )
             $this->assertFalse( $job->allowApplication($user) );
          elseif( $name == 'nonexist_user' or $name == 'nonexist_user_id' )
            $this->assertFalse( $job->allowApplication($user) );
          elseif( $candidateStatus == 3 and ($name == 'candidate' or $name == 'candidate_id') )
            $this->assertFalse( $job->allowApplication($user) );
          else
            $this->assertTrue( $job->allowApplication($user) );
        }
      }
    }
  }

  public function testTerms()
  {
    global $job;
    $job->budget = 2412.213;
    $job->duration = 1; // Less than 1 week
    $job->workload = 1; // Less than 10 hours a week
    $job->type = 'f';
    $this->assertEquals('Fixed budget - $2,412.21 USD.', $job->terms());
    $job->type = 'h';
    $this->assertEquals('Hourly - $2,412.21 USD per hour. Estimated duration: Less than 1 week, Less than 10 hours a week',$job->terms());
  }

  public function testSkills()
  {
    global $job;
    $job->skills();
    $this->assertEmpty($job->skills());
    $this->dbfixt(array('skills' => 'JobTest/skills'));
    $this->dbfixt(array('fr_jobs_skills' => 'JobTest/fr_jobs_skills'));

    $this->CI->load->model('Job', 'j' ,true);
    $job = $this->CI->j->read(1);
    $arr = $job->skills();

    $this->assertObjectHasAttribute('id', $arr[0]);
    $this->assertObjectHasAttribute('name', $arr[0]);
    $this->assertObjectHasAttribute('category_id', $arr[0]);
    $this->assertObjectHasAttribute('job_id', $arr[0]);
    $this->assertObjectHasAttribute('skill_id', $arr[0]);

  }
  public function testFile()
  {
    global $job;
    // fr_jobs_files currently has nothing in it, if there will be content in that file in the future, maybe uncomment the fixture?
    // $this->dbfixt(array('fr_jobs_files' => 'JobTest/fr_jobs_files'));
    // $this->CI->load->model('Job','j',true);
    // $job = $this->CI->j->read(1);

    $job->id = 1;
    $temp = $job->file();
    $this->assertEmpty($temp);
    // $this->assertContains( job_id , $temp); // Uncomment this lines when the fixtures/database file actually contain data and comment out assertEmpty above
    // $this->assertContains( file, $temp); // Uncomment this lines when the fixtures/database file actually contain data and comment out assertEmpty above
    // If above contains an object use assertObjectHasAttribute
  }
  public function testFileBucket()
  {
    global $job;
    $this->assertSame('fr-jobs-files', $job->fileBucket(), "Testing for the same field in fileBucket to be returned");
  }

  public function testCandidates()
  {
    global $job;
    $job->id = 1;
    $arr = $job->candidates(1);

    $this->assertObjectHasAttribute('job_id', $arr[0]);
    $this->assertObjectHasAttribute('provider_id', $arr[0]);
    $this->assertObjectHasAttribute('cover_letter', $arr[0]);
    $this->assertObjectHasAttribute('activity_date', $arr[0]);
    $this->assertObjectHasAttribute('status', $arr[0]);
    $this->assertObjectHasAttribute('invite_msg', $arr[0]);
    $this->assertObjectHasAttribute('bid', $arr[0]);
    $this->assertObjectHasAttribute('upfront_payment', $arr[0]);
    $this->assertObjectHasAttribute('delivery', $arr[0]);
    $this->assertObjectHasAttribute('file', $arr[0]);
    $this->assertObjectHasAttribute('id', $arr[0]);
    $this->assertObjectHasAttribute('provider_title', $arr[0]);
  }

  public function testAssignment()
  {
    global $job;
    $job->id = 1;
    $returnedArray = $job->assignments();
    $this->assertObjectHasAttribute('id', $returnedArray[0]);
    $this->assertObjectHasAttribute('job_id', $returnedArray[0]);
    $this->assertObjectHasAttribute('provider_id', $returnedArray[0]);
    $this->assertObjectHasAttribute('start_date', $returnedArray[0]);
    $this->assertObjectHasAttribute('end_date', $returnedArray[0]);
    $this->assertObjectHasAttribute('reason_id', $returnedArray[0]);
    $this->assertObjectHasAttribute('application_id', $returnedArray[0]);
  }

  public function testFeedbackScore()
  {
    global $job;

    $this->dbfixt(array('fr_jobs' => 'JobTest/fr_jobs'));
    $this->assertEquals(0, $job->feedbackScore('pr'));

    $this->CI->load->model('Job','j',true);
    $job = $this->CI->j->read(2);
    $score = $job->feedbackScore('client');
    $this->assertEquals(NULL, $score);
  }

  public function testSave()
  {
    global $job;
    $job->id = 1;
    $job->type = 'h';
    $job->estimated_start_date = '1981/12/12';
    $job->estimated_end_date = '1991/12/12';
    $job->save();
    $this->assertEquals(NULL, $job->estimated_end_date);
    $job->type = 'f';
    $job->duration = 1;
    $job->workload = 1;
    $job->save();
    $this->assertEquals(NULL, $job->duration);
    $this->assertEquals(NULL, $job->workload);

  }

  public function testSaveSkills()
  {
    global $job;
    $str = "Flight , fright, fight , nothing";
    //$job->saveSkills($str);
  }

  public function testApprove()
  {
    global $job;
    
    $job->id = null;
    for( $status = 1; $status<10; $status++ )
    {
      $job->status = $status;
      $this->assertFalse( $job->approve() );
    }

    $job->id = 1234;
    for( $status = 1; $status<10; $status++ )
    {
      $job->status = $status;
      if( $job->status == job::$_STATUS['pending'] )
      {
        $this->assertTrue( $job->approve() );
        $this->assertEquals( job::$_STATUS['open'], $job->status );
        $this->assertTrue( $job->acceptsApplications() );
      }
      else
        $this->assertFalse( $job->approve() );
    }
  }

  public function testCancel()
  {
    global $job;
    $job->id = 1;
    $job->status = 1;
    $test = $job->cancel();
    $this->assertTrue($test);
    $this->assertEquals(2, $job->status);
  }

  public function testStart()
  {
    global $job;
    $job->id = 1;
    $job->status = 1;
    $test = $job->start();
    $this->assertTrue($test);
    $this->assertEquals(5, $job->status);
  }

  public function testEnd()
  {
    global $job;
    $job->id = 1;
    $job->status = 1;
    $test = $job->end();
    $this->assertTrue($test);
    $this->assertEquals(6, $job->status);
  }

  public function testDelete()
  {
    global $job;
    $job->id = 1;
    $job->status = 1;
    $job->deleted = FALSE;
    $test = $job->delete();
    $this->assertEquals( 1, $job->deleted );
    $this->assertTrue($test);
  }

  public function testRestore()
  {
    global $job;
    $job->id = 1;
    $job->status = 1;
    $job->deleted = TRUE;
    $test = $job->restore();
    $this->assertEquals( 0, $job->deleted );
    $this->assertTrue($test);
  }

  function testOpenPosting()
  {
    global $job;
    
    $job->id = null;
    $job->deleted = 0;
    $this->assertFalse( $job->openPosting() );
    $job->deleted = 1;
    $this->assertFalse( $job->openPosting() );
    $job->id = 1234;
    $this->assertFalse( $job->openPosting() );

    $job->deleted = 0;
    $this->assertTrue( $job->openPosting() );
    $this->assertEquals( 1, $job->accept_applications );
  }

  function testClosePosting()
  {
    global $job;
    
    $job->id = null;
    $job->deleted = 0;
    $this->assertFalse( $job->closePosting() );
    $job->deleted = 1;
    $this->assertFalse( $job->closePosting() );
    $job->id = 1234;
    $this->assertFalse( $job->closePosting() );

    $job->deleted = 0;
    $this->assertTrue( $job->closePosting() );
    $this->assertEquals( 0, $job->accept_applications );
  }


  public function testFooter_Jobs()
  {
    global $job;
    //Get back to this
  }

  public function testFeeRate()
  {
    global $job;
    $job->id = 1;
    $this->assertEquals( 0.15, $job->feeRate() );
  }

  public function testFee()
  {
    global $job;
    $job->budget = 12345.978;
    $calculatedFee = $job->budget * $job->feeRate();
    $this->assertEquals($calculatedFee, $job->fee());
  }

  public function testFilterOptions()
  {
    global $job;
    //Get back to this
  }

  public function testOptionValue()
  {
    global $job;

  }

  public function testProjectGetVisible()
  { 
    global $job;

    $job->id = 1234;
    $job->deleted = 0;
    $job->private = 0;
    for( $status = 0; $status < 10; $status++ )
    {
      $job->status = $status;
      $job->synchronize();
      if( $status == job::$_STATUS['open'] 
       or $status == job::$_STATUS['hired']
       or $status == job::$_STATUS['ended'] )
        $this->assertEquals( 1, $job->project_get_visible() );
      else
        $this->assertEquals( 0, $job->project_get_visible() );
    }

    $job->private = 1;
    for( $status = 0; $status < 10; $status++ )
    {
      $job->status = $status;
      $job->synchronize();
      $this->assertEquals( 0, $job->project_get_visible() );
    }
  }

  public function testProjectGetGlobalStatus()
  {
    global $job;
    $job->status = 1;
    if( $job->status == 5 || $job->status == 2 || $job->status == 6 )
      $this->assertEquals( 8, $job->project_get_global_status());
    elseif( $job->status == 1 )
      $this->assertEquals( 1, $job->project_get_global_status());
    elseif( $job->status == 3 )
      $this->assertEquals( 2, $job->project_get_global_status());
    elseif( $job->status == 4 )
      $this->assertEquals( 4, $job->project_get_global_status());
  }

  public function testProjectGetDate()
  {
    global $job;
    $job->close_date = '1991/12/12';
    $this->assertEquals( '1991/12/12', $job->project_get_date() );
    $job->close_date = NULL;
    $job->publish_date = '1992/12/1';
    $this->assertEquals( '1992/12/1', $job->project_get_date() );
    $job->publish_date = NULL;
    $job->estimated_start_date = '2011/09/20';
    $this->assertEquals( '2011/09/20', $job->project_get_date() );
  }

  public function testGet()
  {
    global $job;

    $condition = array();
    $condition['owner_id'] = 48;
    $this->dbfixt(array('fr_jobs' => 'JobTest/fr_jobs'));

    $query = $job->get( $condition, array('id' => 'ASC'), null, 1);
    foreach($query as $row)
    {
      $this->assertEquals(48, $row->owner_id);
    }
    $this->assertEquals(1, count($query));
    $this->assertEquals(4, count($job->get()));
    $this->assertEquals(4, count($job->get(null,null,0,null)));

    $query = $job->get( null, null , 10, 1);
    $this->assertEquals(4, count($query));

  }

  public function testCount()
  {
    global $job;
    $condition = array();
    $condition['owner_id'] = 48;
    $this->assertEquals(1, count($condition));
  }
}
