<?php

// Use an alias for the Mockery namespace
use \Mockery as m;

/**
 * Assignment_rateSite
 *
 * @uses CIUnit_test_Case
 * @package Modelstest_s
 * @version $id$
 * @copyright 2009-2011 HireTheWorld
 */
class Assignment_rateSite extends CIUnit_TestCase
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
    $job     = m::mock('Job');
    $owner   = m::mock('HTW_User');
    $address = m::mock('Address');
    $country = m::mock('Country');
    $candidate = m::mock('Candidate');
    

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
  
  // @todo
  function testFeedbackScore()
  {
    // global $a, $rating, $job;
    // $a->provider_id = 123;
    
    // $mock_rating = m::mock('alias:rating');
    // echo $a->provider_id;
    // $mock_rating->shouldReceive('score')->with(m::any(), m::any())->andReturn(2.0);
    // $this->assertEquals(2.0,$a->feedbackScore('client'));
    // $this->assertEquals(2.0,$a->feedbackScore('client'));
    // $this->assertEquals(2.0,$a->feedbackScore('client'));
    // $this->assertEquals(2.0,$a->feedbackScore('client'));
  }
  
  // @todo
  function testFeedbackScoreText()
  {
  
  }
  
  //@todo
  function testFeedbackRatings()
  {
  
  }
  
  function testFeedbackCommentsProvider()
  {
    // comment_id in provider_comment has to match id in comments
    global $a;    // freelance site = 3
    $this->dbfixt(array('provider_comments' => 'AssignmentTest_rateSite/provider_comments', 'comments' => 'AssignmentTest_rateSite/comments'));
    
    // @todo: non exisiting assignments
    //$this->assertEquals('', $a->feedbackCommentsProvider());
    
    //regular test
    $a->id = 201; // assignment id has to match the source id in provider_comments
    //echo $this->CI->db->last_query();
    $this->assertEquals('LOVE THE STOCK CLIPART ROSES...GEEESH PEOPLE COME ON BE AN ARTIST AND CREATE YOUR OWN ROSES PATTERNS', $a->feedbackCommentsProvider());
    
    // two of the records match this condition
    // @todo: feedbackcomments() will only retrive the first row's body
    $a->id = 203;
    $this->assertEquals('This\'s gonna be interesting. Clipart is bad for sure.', $a->feedbackCommentsProvider());
    
    // none of the records matches this condition
    $a->id = 123;
    $this->assertEquals('', $a->feedbackCommentsProvider());
    
    // when the _custom_vars is set
    $a->_custom_vars['_provider_comments_123'] = true;
    $this->assertEquals('', $a->feedbackCommentsProvider());
  }
  
  function testFeedbackCommentsClient()
  {
    global $a;    // freelance site = 3   
    $this->dbfixt(array('client_comments' => 'AssignmentTest_rateSite/client_comments', 'comments' => 'AssignmentTest_rateSite/comments'));
    
    // @todo: non exisiting assignments
    //$this->assertEquals('', $a->feedbackCommentsClient());
    
    //regular test
    $a->id = 206; // assignment id has to match the source id in client_comments
    $this->assertEquals('Nice start ;)', $a->feedbackCommentsClient());
    
    // two of the records match this condition
    // @todo: feedbackcomments() will only retrive the first row's body
    $a->id = 207;
    $this->assertEquals('I\'m glad to see another opportunity for all designers...Wish DT all the best for the start.', $a->feedbackCommentsClient());
    
    // none of the records matches this condition
    $a->id = 123;
    $this->assertEquals('', $a->feedbackCommentsClient());
    
    // when the _custom_vars is set
    $a->_custom_vars['_provider_comments_123'] = true;
    $this->assertEquals('', $a->feedbackCommentsClient());
  }
  
  function testComments()
  {
    // @todo: codestyle: we can safely remove the else clause in commenets function
    global $a;
    $user = $this->CI->load->model_temp('HTW_User', true, false);
    $this->dbfixt(array('provider_comments' => 'AssignmentTest_rateSite/provider_comments','client_comments' => 'AssignmentTest_rateSite/client_comments', 'comments' => 'AssignmentTest_rateSite/comments'));
    
    // @todo: non existing user
    //$this->assertEquals('', $a->comments($user));
    
    // user_id != provider_id
    // nothing matchest this client_id in database
    $a->id = 203;
    $a->provider_id = 100;
    $user->id = 102;
    $this->assertEquals('', $a->comments($user));
    //$this->assertEquals('', $a->comments($user->id)); // todo: for all models to be consistent, shouldn't we add user_id to a possible input??
    
    // something matches this client_id in database
    $a->id = 206;
    $this->assertEquals('Nice start ;)', $a->comments($user));
    
    // nothing matches this provider_id in database
    $user->id = $a->provider_id;
    $this->assertEquals('', $a->comments($user));
    
    // something matches the provider_id in database
    $a->id = 201;
    $this->assertEquals('LOVE THE STOCK CLIPART ROSES...GEEESH PEOPLE COME ON BE AN ARTIST AND CREATE YOUR OWN ROSES PATTERNS', $a->comments($user));
  }
  
  // @todo
  function testSave()
  {
    /*global $a, $job;
    $this->CI->load->model('Basemodel');
    $basemodel = m::mock('Basemodel');
    
    // no end dates
    // save() returns true
    $basemodel->shouldReceive('save')->andReturn(true);
    
    $job->shouldReceive('end')->andReturn(true)->once();
    $a->shouldReceive('parent')->andReturn($basemodel);
    echo $a->save();
    
    // $job->shouldReceive('end')->andReturn(false)->once();
    // $this->assertTrue($a->save());
    
    // save() returns false
    // $basemodel->shouldReceive('save')->andReturn(false)->twice();
    // $job->shouldReceive('end')->andReturn(true)->once();
    // $this->assertFalse($a->save());
    
    // $job->shouldReceive('end')->andReturn(false)->once();
    // $this->assertFalse($a->save());
    */
  }
}