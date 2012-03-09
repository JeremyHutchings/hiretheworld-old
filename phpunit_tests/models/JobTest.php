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
  static $_JOB_STATUS = array(
    'draft'   => 1,
    'closed'  => 2,
    'pending' => 3,
    'open'    => 4
  );

  /**
   * __construct
   *
   * @access public
   * @return void
   */
  public function __construct()
  {
    // Name this test bundle
    parent::__construct('Freelance module: Job model unit test');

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
    Test cases: related models
  *************************************/
  public function testOwner()
  {
    $mockedJob = $this->getMock('Job', array('getRelatedModel'));
    $mockedJob->expects($this->once())
              ->method('getRelatedModel')
              ->with('fr_user', 'owner_id')
              ->will($this->returnValue('Went into jobs and called getRelatedModel'));
    $mockedJob->owner();
  }

  public function testSubcategory()
  {
    $mockedJob = $this->getMock('Job', array('getRelatedModel'));
    $mockedJob->expects($this->once())
              ->method('getRelatedModel')
              ->with('subcategory', 'subcategory_id')
              ->will($this->returnValue('Went into jobs and called getRelatedModel'));
    $mockedJob->subcategory();
  }
  
  /************************************
    Test cases
  *************************************/
  public function testTypeFull() 
  {
    global $job;
    $this->assertEquals('Freelance Project', $job->typeFull());
  }

  public function testName() 
  {
    global $job;
    $job->title = 'The Best Job Ever';
    $this->assertEquals('The Best Job Ever', $job->name(), 'Job::name() method must return job\'s title');
  }

  // Combined test case for budget type rendering functions: 
  // - type()
  // - getTypeIcon()
  public function testType()
  {
    global $job;
    
    $ids = array(null, 1234);
    $types = array(
      array('code' => null, 'name' => 'Undefined',    'icon' => 'icon-job-fixed'),
      array('code' => 'f',  'name' => 'Fixed Budget', 'icon' => 'icon-job-fixed'),
      array('code' => 'h',  'name' => 'Hourly Rate',  'icon' => 'icon-job-hourly'),
      array('code' => 'p',  'name' => 'Per Unit',     'icon' => 'icon-job-per-unit')
    );

    foreach( $ids as $id )
    {
      $job->id = $id;
      foreach( $types as $type )
      {
        $job->type = $type['code'];
        $msg = 'for id = '.$id.' and "'.$type['name'].'" job type';
        $this->assertEquals($type['name'], $job->type(), 'Wrong type name '.$msg);
        $this->assertEquals($type['icon'], $job->getTypeIcon(), 'Wrong icon class '.$msg);
      }
    }
  }

  // Job visibility depends on the value of job's private' flag 
  public function testVisibility()
  {
    global $job;

    $ids = array(null, 1234);

    // Job id doesn't matter
    foreach( $ids as $id )
    {
      $job->id = $id;

      // 1. Public jobs
      $job->private = 0;
      $this->assertEquals('Public', $job->visibility());

      // 2. Private jobs
      $job->private = 1;
      $this->assertEquals('Invite Only', $job->visibility());
    }
  }

  // Combined test case for job status rendering functions: 
  // - status()
  // - getStatusIcon()
  public function testStatus()
  {
    global $job;

    // Non-existing job's status is always 'Draft'
    $job->id = null;
    foreach( self::$_JOB_STATUS as $status )
    {
      for( $deleted = 0; $deleted < 2; $deleted++ )
      {
        for( $private = 0; $private < 2; $private++ )
        {
          $job->status = $status;
          $job->deleted = $deleted;
          $job->private = $private;
          $this->assertEquals('Draft', $job->status());
          $this->assertEquals('icon-status-white', $job->getStatusIcon());
        }
      }
    }

    // Existing deleted jobs have status 'Deleted'
    $job->id = 1234;
    $job->deleted = 1;
    foreach( self::$_JOB_STATUS as $status )
    {
      for( $private = 0; $private < 2; $private++ )
      {
        $job->status = $status;
        $job->private = $private;
        $this->assertEquals('Deleted', $job->status());
        $this->assertEquals('icon-status-red', $job->getStatusIcon());
      }
    }

    // Other jobs' status renders differently
    $job->id = 1234;
    $job->deleted = 0;
    $job->status = 1; // Drafts
    for( $private = 0; $private < 2; $private++ )
    {
      $job->private = $private;
      $this->assertEquals('Draft', $job->status());
      $this->assertEquals('icon-status-white', $job->getStatusIcon());
    }

    $job->status = 2; // Closed Jobs
    for( $private = 0; $private < 2; $private++ )
    {
      $job->private = $private;
      $this->assertEquals('Closed', $job->status());
      $this->assertEquals('icon-status-red', $job->getStatusIcon());
    }

    $job->status = 3; // Pending Jobs (in moderation)
    for( $private = 0; $private < 2; $private++ )
    {
      $job->private = $private;
      $this->assertEquals('Pending', $job->status());
      $this->assertEquals('icon-status-yellow', $job->getStatusIcon());
    }

    $job->status = 4; // Open Jobs
    $job->private = 0;
    $this->assertEquals('Open', $job->status());
    $this->assertEquals('icon-status-green', $job->getStatusIcon());
    $job->private = 1;
    $this->assertEquals('Invite Only', $job->status());
    $this->assertEquals('icon-status-green', $job->getStatusIcon());
  }

  public function testLastActivity()
  {
    global $job;

    $date = date('Y-m-d H:i:s');
    $job->last_change_date = date('Y-m-d H:i:s', strtotime($date. " +2 day"));
    $job->publish_date = date('Y-m-d H:i:s', strtotime($date. " -5 day"));
    $job->close_date = date('Y-m-d H:i:s', strtotime($date. " -30 minutes"));

    // Non-existing job has no activity
    $job->id = null;
    foreach( self::$_JOB_STATUS as $status )
    {
      for( $deleted = 0; $deleted < 2; $deleted++ )
      {
        for( $private = 0; $private < 2; $private++ )
        {
          $job->status = $status;
          $job->deleted = $deleted;
          $job->private = $private;
          $this->assertEquals('No activity', $job->lastActivity());
        }
      }
    }

    // Existing jobs
    $job->id = 1234;
    $job->status = 1; // Drafts
    for( $deleted = 0; $deleted < 2; $deleted++ )
    {
      for( $private = 0; $private < 2; $private++ )
      {
        $job->deleted = $deleted;
        $job->private = $private;
        $this->assertEquals('Saved seconds ago', $job->lastActivity());
      }
    }

    $job->status = 2; // Closed Jobs
    for( $deleted = 0; $deleted < 2; $deleted++ )
    {
      for( $private = 0; $private < 2; $private++ )
      {
        $job->deleted = $deleted;
        $job->private = $private;
        $this->assertEquals('Closed 30 minutes ago', $job->lastActivity());
      }
    }

    $job->status = 3; // Pending Jobs (in moderation)
    for( $deleted = 0; $deleted < 2; $deleted++ )
    {
      for( $private = 0; $private < 2; $private++ )
      {
        $job->deleted = $deleted;
        $job->private = $private;
        $this->assertEquals('Posted 5 days ago', $job->lastActivity());
      }
    }

    $job->status = 4; // Open Jobs
    for( $deleted = 0; $deleted < 2; $deleted++ )
    {
      for( $private = 0; $private < 2; $private++ )
      {
        $job->deleted = $deleted;
        $job->private = $private;
        $this->assertEquals('Published 5 days ago', $job->lastActivity());
      }
    }
  }

  public function testDuration()
  {
    global $job;

    // newly created job should not have a duration
    $this->assertEquals('', $job->duration());

    // Existing jobs
    $job->id = 1234;
    $this->assertEquals('', $job->duration());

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
  }

  public function testWorkload()
  {
    global $job;

    //newly created job should not have a workload defined
    $this->assertEquals('', $job->workload());

    // Existing jobs
    $job->id = 1234;
    $this->assertEquals('', $job->workload());

    // case 1
    $job->workload = 1;
    $this->assertEquals('Less than 10 hours a week', $job->workload());

    // case 2
    $job->workload = 2;
    $this->assertEquals('10 to 30 hours a week', $job->workload());

    // case 3
    $job->workload = 3;
    $this->assertEquals('More than 30 hours a week', $job->workload());
  }

  // Combined test case for 
  // - startDate()
  // - startsImmediately()
  public function testStartDate()
  {
    global $job;

    //newly created job should not have a workload defined
    $this->assertEquals('', $job->startDate());

    // Existing jobs
    $job->id = 1234;
    $this->assertEquals('Immediately after hiring', $job->startDate());
    $this->assertTrue($job->startsImmediately());

    $date = date('Y-m-d H:i:s');
    $job->estimated_start_date = $date;
    $job->publish_date = $date;
    $this->assertEquals('Immediately after hiring', $job->startDate());
    $this->assertTrue($job->startsImmediately());

    $job->publish_date = null;
    $this->assertEquals(date('M d, Y', strtotime($date)), $job->startDate());
    $this->assertFalse($job->startsImmediately());
  }

  // Combined test case for terms/budget rendering and check functions
  // - terms()
  // - budget()
  // - isFixed()
  // - isHourly()
  // - isPerUnit()
  public function testTerms()
  {
    global $job;
    
    $ids = array(null, 1234);
    $types = array(
      array('code' => null, 'name' => 'Undefined',    'icon' => 'icon-job-fixed'),
      array('code' => 'f',  'name' => 'Fixed Budget', 'icon' => 'icon-job-fixed'),
      array('code' => 'h',  'name' => 'Hourly Rate',  'icon' => 'icon-job-hourly'),
      array('code' => 'p',  'name' => 'Per Unit',     'icon' => 'icon-job-per-unit')
    );

    $job->budget = 200;
    foreach( $ids as $id )
    {
      $job->id = $id;

      $job->type = null;
      $this->assertEquals('', $job->terms());
      $this->assertEquals('', $job->budget());

      $job->type = 'f';
      $this->assertEquals('Fixed - $200.00', $job->terms(), 'Wrong terms rendered for a fixed job');
      $this->assertEquals('Fixed - $200.00', $job->budget(), 'Wrong terms rendered for a fixed job');
      $this->assertTrue($job->isFixed(), 'isFixed() returns false for a fixed budget job');
      $this->assertFalse($job->isHourly(), 'isHourly() returns true for a fixed budget job');
      $this->assertFalse($job->isPerUnit(), 'isPerUnit() returns true for a fixed budget job');

      $job->type = 'h';
      $this->assertEquals('$200.00 / hr', $job->terms(), 'Wrong terms rendered for an hourly job');
      $this->assertEquals('$200.00 / hr', $job->budget(), 'Wrong terms rendered for an hourly job');
      $this->assertFalse($job->isFixed(), 'isFixed() returns true for an hourly job');
      $this->assertTrue($job->isHourly(), 'isHourly() returns false for an hourly job');
      $this->assertFalse($job->isPerUnit(), 'isPerUnit() returns true for an hourly job');

      $job->type = 'p';
      $this->assertFalse($job->isFixed(), 'isFixed() returns true for a per-unit job');
      $this->assertFalse($job->isHourly(), 'isHourly() returns true for a per-unit job');
      $this->assertTrue($job->isPerUnit(), 'isPerUnit() returns false for a per-unit job');

      // No unit name
      $job->unit_name = null;
      $this->assertEquals('$200.00 / Unit', $job->terms(), 'Wrong terms rendered for a generic per-unit job');
      $this->assertEquals('$200.00 / Unit', $job->budget(), 'Wrong terms rendered for a generic per-unit job');

      // Unit name is defined
      $job->unit_name = 'design';
      $this->assertEquals('$200.00 / design', $job->terms(), 'Wrong terms rendered for a per-design (per-unit with the unit name set) job');
      $this->assertEquals('$200.00 / design', $job->budget(), 'Wrong terms rendered for a per-design (per-unit with the unit name set) job');
    }
  }

  public function testIs()
  {
    global $job;

    // New jobs
    // - status is null
    $this->assertEquals(null, $job->status);

    // - is() always returns false
    foreach (self::$_JOB_STATUS as $testedStatus)
      $this->assertFalse($job->is($testedStatus));

    // Existing jobs
    $job->id = 1234;
    foreach (self::$_JOB_STATUS as $jobStatus)
    {
      $job->status = $jobStatus;

      foreach (self::$_JOB_STATUS as $testedStatus)
      {
        // for all the statuses except for the current one 'is' function should return false
        if( $jobStatus != $testedStatus )
          $this->assertFalse($job->is($testedStatus));
        else
          $this->assertTrue($job->is($testedStatus));
      }

      // Pending and open jobs are also considered as active
      if( ($jobStatus == 3) or ($jobStatus == 4) )
        $this->assertTrue($job->is('active'), 'An active job doesn\'t pass is(\'active\')');
      else
        $this->assertFalse($job->is('active'), 'A non-active job passes is(\'active\')');
    }
  }

  public function testPublished()
  {
    global $job;

    $job->publish_date = null;
    $job->id = null;
    $this->assertFalse($job->published());
    $job->id = 1234;
    $this->assertFalse($job->published());

    $job->publish_date = date('Y-m-d');
    $job->id = null;
    $this->assertTrue($job->published());
    $job->id = 1234;
    $this->assertTrue($job->published());
  }

  public function testAcceptsApplications()
  {
    global $job;

    // Non-existing jobs don't accept applications
    $job->id = null;
    foreach( self::$_JOB_STATUS as $status )
    {
      for( $deleted = 0; $deleted < 2; $deleted++ )
      {
        for( $private = 0; $private < 2; $private++ )
        {
          $job->status = $status;
          $job->deleted = $deleted;
          $job->private = $private;
          $this->assertFalse($job->acceptsApplications(), 'Non-existing jobs must not accept applications');
        }
      }
    }

    // Existing jobs accept applications anly if they are open and not deleted
    $job->id = 1234;
    foreach( self::$_JOB_STATUS as $status )
    {
      for( $deleted = 0; $deleted < 2; $deleted++ )
      {
        for( $private = 0; $private < 2; $private++ )
        {
          $job->status = $status;
          $job->deleted = $deleted;
          $job->private = $private;
          if( ($status == 4) and ($deleted == 0) )
            $this->assertTrue($job->acceptsApplications(), "This job should accept applications: status = $status; deleted = $deleted");
          else
            $this->assertFalse($job->acceptsApplications(), "This job must not accept applications: status = $status; deleted = $deleted");
        }
      }
    }
  }

  public function testAllowApplication()
  {
    global $job;

    $job->owner_id = 123; // owner id does not matter

    $users = array(
      'owner'         => $this->CI->load->model_temp('HTW_User', true, false),
      'candidate'     => $this->CI->load->model_temp('HTW_User', true, false),
      'user'          => $this->CI->load->model_temp('HTW_User', true, false),
      'nonexist_user' => $this->CI->load->model_temp('HTW_User', true, false)
    );
   
    // init
    $users['owner']->id = $job->owner_id;
    $users['owner_id'] = $job->owner_id;
    $users['user']->id = 111;      // assign a random id to user
    $users['user_id'] = 111;
    $users['candidate']->id = 60;  // match the provider_id
    $users['candidate_id'] = 60;
    $users['nonexist_user']->id = null;
    $users['nonexist_user_id'] = null;

    $this->dbfixt( array('fr_candidates' => 'JobTest/candidates') );

    /*****************
      Non-existing, deleted, draft, pending or closed 
      job should not allow application for any user */
    
    /*****************
      Existing job: any user beside the rejected candidate can apply;
                    applications are allowed only for open jobs
 
      note: we loop through 8 database candidate records each of which has
            a job id equals to a specific candidate status 
    *****************/
    for( $status = 0; $status < 10; $status++ )
    {
      foreach( array( 'deleted' => 1, 'live' => 0 ) as $deleted )
      {
        foreach( array( 'private' => 1, 'public' => 0 ) as $private )
        {
          foreach( $users as $caseName => $user )
          {
            for( $candidateStatus = 0; $candidateStatus <= 20; $candidateStatus++ )
            {
              $job->id = $candidateStatus;
              $job->status = $status;
              $job->deleted = $deleted;
              $job->private = $private;

              // Nobody applies to following jobs
              if( !$job->id or $job->deleted or $job->status != job::$_STATUS['open'] ) 
                $this->assertFalse( $job->allowApplication($user), "User '$caseName' (candidate status: $candidateStatus) is able to apply to job: id = $candidateStatus, deleted = $deleted, status = $status, private = $private" );
              
              // Job owner cannot apply
              elseif( ($caseName == 'owner') or ($caseName == 'owner_id') )
                $this->assertFalse( $job->allowApplication($user), "Job owner (candidate status: $candidateStatus) is able to apply to job: id = $candidateStatus, deleted = $deleted, status = $status, private = $private" );
              
              // Rejected candidates can not apply
              elseif( $candidateStatus == 4 //contract::$_STATUS['rejected'] 
                 and ( ($caseName == 'candidate') or ($caseName == 'candidate_id') ) )
                $this->assertFalse( $job->allowApplication($user), "User '$caseName' (candidate status: $candidateStatus) is able to apply to job: id = $candidateStatus, deleted = $deleted, status = $status, private = $private" );

              // Everyone else can apply
              else
                $this->assertTrue( $job->allowApplication($user), "User '$caseName' (candidate status: $candidateStatus) should be able to apply to job: id = $candidateStatus, deleted = $deleted, status = $status, private = $private" );
            }
          }
        }
      }
    }
  }

  public function testProjectGetVisible()
  { 
    global $job;

    // Private jobs are invisible
    $job->private = 1;
    foreach( self::$_JOB_STATUS as $status )
    {
      for( $deleted = 0; $deleted < 2; $deleted++ )
      {
        foreach( array(null, 1234) as $id )
        {
          $job->id = $id;
          $job->status = $status;
          $job->deleted = $deleted;
          $this->assertEquals(0, $job->project_get_visible());
        }
      }
    }

    // Non-existing jobs are invisible
    $job->id = null;
    foreach( self::$_JOB_STATUS as $status )
    {
      for( $deleted = 0; $deleted < 2; $deleted++ )
      {
        for( $private = 0; $private < 2; $private++ )
        {
          $job->private = $private;
          $job->status = $status;
          $job->deleted = $deleted;
          $this->assertEquals(0, $job->project_get_visible());
        }
      }
    }

    // Deleted jobs are invisible
    $job->deleted = 1;
    foreach( self::$_JOB_STATUS as $status )
    {
      for( $private = 0; $private < 2; $private++ )
      {
        foreach( array(null, 1234) as $id )
        {
          $job->id = $id;
          $job->private = $private;
          $job->status = $status;
          $this->assertEquals(0, $job->project_get_visible());
        }
      }
    }

    // Only existing live open and closed public jobs are visible
    $job->id = 1234;
    $job->deleted = 0;
    $job->private = 0;
    foreach( self::$_JOB_STATUS as $status )
    {
      $job->status = $status;
      if( $status == job::$_STATUS['open'] 
       or $status == job::$_STATUS['closed'] )
        $this->assertEquals( 1, $job->project_get_visible(), "Public live job (status = $status) should be visible" );
      else
        $this->assertEquals( 0, $job->project_get_visible(), "Public live job (status = $status) should not be visible" );
    }
  }

  public function testProjectGetGlobalStatus()
  {
    global $job;
    $job->status = 0;
    $this->assertEquals( 0, $job->project_get_global_status());
    $job->status = 1;
    $this->assertEquals( 1, $job->project_get_global_status());
    $job->status = 2;
    $this->assertEquals( 8, $job->project_get_global_status());
    $job->status = 3;
    $this->assertEquals( 1, $job->project_get_global_status());
    $job->status = 4;
    $this->assertEquals( 4, $job->project_get_global_status());
  }

  public function testProjectGetDate()
  {
    global $job;
    
    $startDate = date('Y-m-d H:i:s');
    $publishDate = date('Y-m-d');

    $job->estimated_start_date = null;
    $job->publish_date = null;
    $this->assertEquals( null, $job->project_get_date() );

    $job->estimated_start_date = $startDate;
    $job->publish_date = null;
    $this->assertEquals( $startDate, $job->project_get_date() );

    $job->estimated_start_date = null;
    $job->publish_date = $publishDate;
    $this->assertEquals( $publishDate, $job->project_get_date() );

    $job->estimated_start_date = $startDate;
    $job->publish_date = $publishDate;
    $this->assertEquals( $publishDate, $job->project_get_date() );
  }

  // public function testDelete()
  // {
  //   global $job;

  //   $job->id = 1;
  //   $job->status = 1;
  //   $job->deleted = 0;
    
  //   $this->assertTrue( $job->delete() );
  //   $this->assertEquals( 1, $job->deleted );
  // }

  // public function testRestore()
  // {
  //   global $job;

  //   $job->id = 1;
  //   $job->status = 1;
  //   $job->deleted = 1;

  //   $this->assertTrue( $job->restore() );
  //   $this->assertEquals( 0, $job->deleted );
  // }

  // public function testOpenRestricted()
  // {

  //   global $job;
  //   $this->dbfixt(array('fr_candidates' => 'JobTest/fr_candidates'));
  //   $this->dbfixt(array('fr_jobs' => 'JobTest/fr_jobs'));
  //   //$this->dbfixt(array('users' => 'JobTest/users'));
  //   $this->CI->load->model('HTW_User','u',true);
  //   $u = $this->CI->u->read(12);
  //   //$job->open_restricted($u);
  // }

  //   // 'active' status alias == 'open' + 'pending'
  //   foreach (self::$_JOB_STATUS as $jobStatus)
  //   {
  //     $job->status = Job::$_STATUS[$jobStatus];
  //     $res = $job->is('active');

  //     if( $jobStatus == 'open' )
  //       $this->assertTrue($res);
  //     elseif( $jobStatus == 'pending' )
  //       $this->assertTrue($res);
  //     else
  //       $this->assertFalse($res);
  //   }
  // }

  // public function testSkills()
  // {
  //   global $job;
  //   $job->skills();
  //   $this->assertEmpty($job->skills());
  //   $this->dbfixt(array('skills' => 'JobTest/skills'));
  //   $this->dbfixt(array('fr_jobs_skills' => 'JobTest/fr_jobs_skills'));

  //   $this->CI->load->model('Job', 'j' ,true);
  //   $job = $this->CI->j->read(1);
  //   $arr = $job->skills();

  //   $this->assertObjectHasAttribute('id', $arr[0]);
  //   $this->assertObjectHasAttribute('name', $arr[0]);
  //   $this->assertObjectHasAttribute('category_id', $arr[0]);
  //   $this->assertObjectHasAttribute('job_id', $arr[0]);
  //   $this->assertObjectHasAttribute('skill_id', $arr[0]);

  // }

  // public function testCandidates()
  // {
  //   global $job;
  //   $job->id = 1;
  //   $arr = $job->candidates(1);

  //   $this->assertObjectHasAttribute('job_id', $arr[0]);
  //   $this->assertObjectHasAttribute('provider_id', $arr[0]);
  //   $this->assertObjectHasAttribute('cover_letter', $arr[0]);
  //   $this->assertObjectHasAttribute('activity_date', $arr[0]);
  //   $this->assertObjectHasAttribute('status', $arr[0]);
  //   $this->assertObjectHasAttribute('invite_msg', $arr[0]);
  //   $this->assertObjectHasAttribute('bid', $arr[0]);
  //   $this->assertObjectHasAttribute('upfront_payment', $arr[0]);
  //   $this->assertObjectHasAttribute('delivery', $arr[0]);
  //   $this->assertObjectHasAttribute('file', $arr[0]);
  //   $this->assertObjectHasAttribute('id', $arr[0]);
  //   $this->assertObjectHasAttribute('provider_title', $arr[0]);
  // }

  // public function testAssignment()
  // {
  //   global $job;
  //   $job->id = 1;
  //   $returnedArray = $job->assignments();
  //   $this->assertObjectHasAttribute('id', $returnedArray[0]);
  //   $this->assertObjectHasAttribute('job_id', $returnedArray[0]);
  //   $this->assertObjectHasAttribute('provider_id', $returnedArray[0]);
  //   $this->assertObjectHasAttribute('start_date', $returnedArray[0]);
  //   $this->assertObjectHasAttribute('end_date', $returnedArray[0]);
  //   $this->assertObjectHasAttribute('reason_id', $returnedArray[0]);
  //   $this->assertObjectHasAttribute('application_id', $returnedArray[0]);
  // }

  // public function testFeedbackScore()
  // {
  //   global $job;

  //   $this->dbfixt(array('fr_jobs' => 'JobTest/fr_jobs'));
  //   $this->assertEquals(0, $job->feedbackScore('pr'));

  //   $this->CI->load->model('Job','j',true);
  //   $job = $this->CI->j->read(2);
  //   $score = $job->feedbackScore('client');
  //   $this->assertEquals(NULL, $score);
  // }

  // public function testSave()
  // {
  //   global $job;
  //   $job->id = 1;
  //   $job->type = 'h';
  //   $job->estimated_start_date = '1981/12/12';
  //   $job->estimated_end_date = '1991/12/12';
  //   $job->save();
  //   $this->assertEquals(NULL, $job->estimated_end_date);
  //   $job->type = 'f';
  //   $job->duration = 1;
  //   $job->workload = 1;
  //   $job->save();
  //   $this->assertEquals(NULL, $job->duration);
  //   $this->assertEquals(NULL, $job->workload);

  // }

  // public function testSaveSkills()
  // {
  //   global $job;
  //   $str = "Flight , fright, fight , nothing";
  //   //$job->saveSkills($str);
  // }

  // public function testApprove()
  // {
  //   global $job;
    
  //   $job->id = null;
  //   for( $status = 1; $status<10; $status++ )
  //   {
  //     $job->status = $status;
  //     $this->assertFalse( $job->approve() );
  //   }

  //   $job->id = 1234;
  //   for( $status = 1; $status<10; $status++ )
  //   {
  //     $job->status = $status;
  //     if( $job->status == job::$_STATUS['pending'] )
  //     {
  //       $this->assertTrue( $job->approve() );
  //       $this->assertEquals( job::$_STATUS['open'], $job->status );
  //       $this->assertTrue( $job->acceptsApplications() );
  //     }
  //     else
  //       $this->assertFalse( $job->approve() );
  //   }
  // }

  // function testOpenPosting()
  // {
  //   global $job;
    
  //   $job->id = null;
  //   $job->deleted = 0;
  //   $this->assertFalse( $job->openPosting() );
  //   $job->deleted = 1;
  //   $this->assertFalse( $job->openPosting() );
  //   $job->id = 1234;
  //   $this->assertFalse( $job->openPosting() );

  //   $job->deleted = 0;
  //   $this->assertTrue( $job->openPosting() );
  //   $this->assertEquals( 1, $job->accept_applications );
  // }

  // function testClosePosting()
  // {
  //   global $job;
    
  //   $job->id = null;
  //   $job->deleted = 0;
  //   $this->assertFalse( $job->closePosting() );
  //   $job->deleted = 1;
  //   $this->assertFalse( $job->closePosting() );
  //   $job->id = 1234;
  //   $this->assertFalse( $job->closePosting() );

  //   $job->deleted = 0;
  //   $this->assertTrue( $job->closePosting() );
  //   $this->assertEquals( 0, $job->accept_applications );
  // }
}
