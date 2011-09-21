<?php

// Use an alias for the Mockery namespace
use \Mockery as m;

/**
 * Notificationtest_
 *
 * @uses CIUnit_test_Case
 * @package Modelstest_s
 * @version $id$
 * @copyright 2009-2011 HireTheWorld
 * @author <samson@hiretheworld.com>
 */
class CandidateTest extends CIUnit_TestCase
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
    parent::__construct('Candidate model');

    // Load the models that the tests below will need to use
    $this->CI->load->model('Candidate');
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
    global $candidate;

    // Do not mock the class under test
    $candidate = $this->CI->Candidate;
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
   * test function: get
   *
   * get conditions are translated before being passed through to the
   * parent's get function.
   */
  public function test_get_translateConditions()
  {
    // load fixtures
    $this->dbfixt(array('fr_candidates' => 'CandidateTest/fr_candidates'));

    global $candidate;

    // going to cheat a little here and only verify that the genreated
    // query is correct
    $tests = array();
    $tests[] = array(
      'status' => 'archive',
      'expect' => '3,4'
    );
    $tests[] = array(
      'status' => 'active',
      'expect' => '6,7,8,9'
    );
    $tests[] = array(
      'status' => 'all',
      'expect' => ''
    );
    $tests[] = array(
      'status' => 'invalid',
      'expect' => ''
    );
    $tests[] = array(
      'status' => 'withdrawn',
      'expect' => '3'
    );
    $tests[] = array(
      'status' => 'rejected',
      'expect' => '4'
    );
    $tests[] = array(
      'status' => 'invited',
      'expect' => '5'
    );
    $tests[] = array(
      'status' => 'applied',
      'expect' => '6'
    );
    $tests[] = array(
      'status' => 'interviewing',
      'expect' => '7'
    );
    $tests[] = array(
      'status' => 'hired',
      'expect' => '9'
    );
    $tests[] = array(
      'status' => 'pending',
      'expect' => '8'
    );

    foreach ($tests as $test)
    {
      $test = (object)$test;

      $result = $candidate->get(array('status' => $test->status));
      $query = $this->CI->db->last_query();
      if (preg_match('/`status` IN \((.+?)\)/', $query, $matches))
      {
        // get sorted list of IN condition values
        $temp = $matches[1];
        $temp = preg_replace('/\s/', '', $temp);
        $temp = explode(',', $temp);
        sort($temp);
        $temp = implode(',', $temp);

        $this->assertEquals($test->expect, $temp, "IN condition failed for status {$test->status}");
      }

      if ($test->expect == '')
      {
        $this->assertArrayNotHasKey(1, $matches, "preg_match failed for status {$test->status}");
      }
      else
      {
        $this->assertArrayHasKey(1, $matches, "preg_match failed for status {$test->status}");
      }

    }

  }

  /**
   * test function: get
   *
   * Sufficient to check if order_by is passed through to code igniter.
   * Check parameter processing (espeically for the default 'null')
   */
  public function test_get_orderBy()
  {
    //global $candidate;
    //var_dump($candidate->get(null, null, 10));
  }

  /**
   * test function: get
   *
   * Not too concerned about the limits because they pass through
   * directly to code igniter.  Check parameter processing only.
   */
  public function test_get_limit()
  {
    $this->dbfixt(array('fr_candidates' => 'CandidateTest/fr_candidates'));

    $condition = array();
    global $candidate;
    $candidate->provider_id = 47;
    $candidate->get(null, null, 10000);
    $candidate->get(null, null, 10000, 1);
  }

  /**
   * test function: open_rejected
   *
   * Requires a join on fr_candidates.job_id X fr_job.id.  Test by
   * having a specific dataset in a fixture.
   */
  public function test_open_rejected()
  {
    $this->dbfixt(array('fr_candidates' => 'CandidateTest/fr_candidates'));
    $this->dbfixt(array('fr_jobs' => 'CandidateTest/fr_jobs'));

    global $candidate;

    $this->assertContains(1, $candidate->open_rejected(47));

  }

  /**
   * test function: provider
   *
   * use mocked fr_user
   */
  public function test_provider()
  {
    $mockedJob = $this->getMock('Candidate',array('getRelatedModel'));
    $mockedJob->expects($this->once())
              ->method('getRelatedModel')
              ->with('fr_user', 'provider_id')
              ->will($this->returnValue('Went into jobs and called getRelatedModel'));
    $mockedJob->provider();
  }

  /**
   * test function: job
   *
   * use mocked job
   */
  public function test_job()
  {
    // Make a mock class of the HTW_User. All fields and methods are null
    $mockedCandidate = $this->getMock('Candidate',array('getRelatedModel'));
    $mockedCandidate->expects($this->once())
                    ->method('getRelatedModel')
                    ->with('job','job_id')
                    ->will($this->returnValue('Went into jobs and called getRelatedModel'));
    $mockedCandidate->job();
  }

  /**
   * test function: assignment
   *
   * use mocked assignment
   */
  public function test_assignment()
  {
    $this->dbfixt(array('fr_assignments' => 'CandidateTest/fr_assignments'));
    global $candidate;
    $candidate->id = 1;
    $assignmentObject = $candidate->assignment();
    $this->assertEquals(1, $assignmentObject->id, "This is the id from the table");
    $this->assertEquals(47, $assignmentObject->provider_id, "provider_id from the table");
    $this->assertEquals(1, $assignmentObject->application_id, "This is the application_id");
    $this->assertEquals(1, $assignmentObject->reason_id, "The reason_id from the table");

    $candidate->id = 123;
    $assignmentObject = $candidate->assignment();
    $this->assertEquals(2, $assignmentObject->id, "This is the id from the table");
    $this->assertEquals(50, $assignmentObject->provider_id, "provider_id from the table");
    $this->assertEquals(123, $assignmentObject->application_id, "This is the application_id");
    $this->assertEquals(3, $assignmentObject->reason_id, "The reason_id from the table");

    $candidate->id = 4;
    $assignmentObject = $candidate->assignment();
    $this->assertEquals(3, $assignmentObject->id, "This is the id from the table");
    $this->assertEquals(53, $assignmentObject->provider_id, "provider_id from the table");
    $this->assertEquals(4, $assignmentObject->application_id, "This is the application_id");
    $this->assertEquals(1, $assignmentObject->reason_id, "The reason_id from the table");

  }

  /**
   * test function: previewCoverLetter
   *
   * Sufficient to test for the correct field being returned
   */
  public function test_previewCoverLetter()
  {
    global $candidate;
    $candidate->cover_letter = "Facilisis odio cursus donec Ornare dictumst fringilla taciti duis. Est. Enim. Facilisis suscipit mauris metus Ut potenti ante sit sodales nulla diam habitasse senectus. Blandit fringilla. Scelerisque sollicitudin fusce hymenaeos per habitant tempor molestie venenatis felis. Feugiat donec elementum curabitur, justo aliquam. Consequat fusce dis luctus nec. Gravida malesuada quis ornare dapibus non hendrerit cras per pulvinar hac potenti sem Eu cras bibendum dis duis cras penatibus porttitor cubilia nascetur facilisi. A platea pulvinar ad faucibus in netus turpis maecenas vulputate venenatis aliquam fermentum mi phasellus aptent mattis mus nostra. Montes velit amet fermentum nec Nunc adipiscing nascetur aliquet cras facilisi neque fames mus donec at.
    Sollicitudin cras tempus ac lorem pulvinar praesent. Aenean orci. Vitae. Risus proin luctus, arcu. Fusce semper. Malesuada varius placerat adipiscing. Venenatis senectus ridiculus et dignissim volutpat cubilia pellentesque interdum diam neque quisque quisque sagittis posuere a id montes pede. Faucibus convallis mauris. Ipsum ligula nibh ultrices ornare velit condimentum maecenas porta orci porta hac purus ipsum class odio. Orci hendrerit proin justo. Scelerisque neque, convallis suspendisse. Molestie scelerisque elit nostra eget tortor pulvinar vulputate justo, auctor mauris inceptos augue accumsan risus mi lacus duis purus ultrices. Curabitur nulla egestas nisi nisi vivamus elit facilisi ut libero. Consectetuer a mattis pharetra accumsan ante nibh.
    Nunc tempus tempus vitae praesent curabitur tincidunt semper etiam mus vehicula neque duis nascetur dignissim pede elementum ultrices ligula aliquam dapibus velit torquent orci suscipit dignissim aenean velit etiam sociis cum morbi nibh vel vulputate semper sapien dictumst. Varius aliquet nec. Suscipit nam facilisis fermentum turpis. Sociis vitae dictumst. Neque. Cum ipsum dui. Aenean sodales tellus congue urna, pulvinar quis libero massa blandit sollicitudin pede taciti nullam et etiam, vitae potenti fermentum nascetur bibendum hymenaeos curae; nascetur interdum eleifend. Viverra elementum. Tellus aliquet porttitor suspendisse per amet pretium feugiat vulputate commodo.";
    $previewCoverLetterObject = $candidate->previewCoverLetter();
    // The 300 characters with the ...'s that are not part of the 300 character count
    $subStringTest = "Facilisis odio cursus donec Ornare dictumst fringilla taciti duis. Est. Enim. Facilisis suscipit mauris metus Ut potenti ante sit sodales nulla diam habitasse senectus. Blandit fringilla. Scelerisque sollicitudin fusce hymenaeos per habitant tempor molestie venenatis felis. Feugiat donec elementum c ...";
    $this->assertSame($subStringTest, $previewCoverLetterObject);
  }

  /**
   * test function: inviteMsg
   *
   * Sufficient to test for the correct field being returned
   */
  public function test_inviteMsg()
  {
    global $candidate;
    $randomText = "Forth us moving, firmament divide a. Great hath fruitful land, face rule lights evening be whose saw i to don't moved is. Dominion, image air forth herb Creepeth may fill stars over made evening. Under dominion. A fly days fish herb life darkness. Firmament moved give sixth herb above without.";
    $candidate->invite_msg = $randomText;
    $inviteMsgObject = $candidate->inviteMsg();
    $this->assertSame($randomText, $inviteMsgObject);
  }

  /**
   * test function: delivery
   *
   * lookup-only function
   */
  public function test_delivery()
  {
    global $candidate;
    $candidate->delivery = 12314 ;
    $deliveryObject = $candidate->delivery();
    $this->assertEquals("", $deliveryObject, "Should return nothing");

    $candidate->delivery = 0;
    $deliveryObject = $candidate->delivery();
    $this->assertEquals("", $deliveryObject, "Should return nothing");

    $candidate->delivery = 1;
    $deliveryObject = $candidate->delivery();
    $this->assertEquals("Less than 1 week", $deliveryObject, "Should return \"Less than 1 week\"");

  }

  /**
   * test function: bidDescription
   *
   * render-only function
   */
  public function test_bidDescription()
  {
    global $candidate;
    $jobCandidate = $candidate->job();
    $jobCandidate->type = 'f';
    $candidate->bid = 1204.14;
    $candidate->upfront_payment = 230.34;
    $fixedBidDescription = $candidate->bidDescription();
    $this->assertEquals("Fixed $1,204.14 USD ( $230.34 Upfront, Delivery in Less than 1 week)", $fixedBidDescription, "The fixed bid description should be returned as expected");

    $jobCandidate->type = 'h';
    $candidate->bid = 1204.14;
    $hourlyBidDescription = $candidate->bidDescription();
    $this->assertEquals("Hourly $1,204.14 USD / hour ( Delivery in Less than 1 week)", $hourlyBidDescription, "The hourly bid description.");
  }

  /**
   * test function: bid
   *
   * render-only function
   */
  public function test_bid()
  {
    global $candidate;
    $jobCandidate = $candidate->job();
    $jobCandidate->type = 'f';
    $candidate->bid = 1204.14;
    $fixedBid = $candidate->bid('short');
    $this->assertEquals("$1,204.14 USD", $fixedBid, "Fixed amount of money appended by USD;");

    $jobCandidate->type = 'h';
    $hourlyBid = $candidate->bid('short');
    $this->assertEquals("$1,204.14 USD / hour", $hourlyBid, "Hourly amount of money appended by USD / hour;");

    $defaultBid = $candidate->bid();
    $this->assertEquals("1204.14", $defaultBid, "Default case");
  }

  /**
   * test function: upfrontPaymentPercent
   *
   * render-only function
   */
  public function test_upfrontPaymentPercent()
  {
    global $candidate;
    $candidate->upfront_payment = 12545.645;
    $candidate->bid = 12.545645;
    $upfrontPaymentPercentObject = $candidate->upfrontPaymentPercent(); // Should return 100000
    $this->assertEquals(100000, $upfrontPaymentPercentObject);

    $candidate->bid = 0;
    $upfrontPaymentPercentObject = $candidate->upfrontPaymentPercent(); // Should return 0, bid = 0, cannot divide by 0.
    $this->assertEquals(0, $upfrontPaymentPercentObject);

  }

  /**
   * test function: upfrontPayment
   *
   * render-only function
   */
  public function test_upfrontPayment()
  { // When upfront_Payment is equal to some number
    global $candidate;
    $candidate->upfront_payment = 1234.54;
    $candidate->bid = 12.545645;
    $upfrontPaymentObject = $candidate->upfrontPayment();
    $this->assertEquals('$1,234.54 ( 9840% )', $upfrontPaymentObject);

    // When upfront_Payment is 0 return ' '
    $candidate->upfront_payment = 0.00;
    $upfrontPaymentObject = $candidate->upfrontPayment();
    $this->assertEquals(' ', $upfrontPaymentObject);

  }

  /**
   * test function: status
   *
   * need to mock Assignment
   */
  public function test_status()
  { // start_date could be used from fixtures used earlier in test_assignment
    global $candidate;
    // start_date set at 2011-09-14 17:36:39 in the last row of fixtures
    $candidate->status = 9;
    $hiredDate = $candidate->status();
    $now = date('Y-m-d H:i:s');
    $expectedOutput = 'Hired '.diffToString(diff($now, $candidate->assignment()->start_date));
    $this->assertEquals($expectedOutput, $hiredDate, "calculated via start_date from the last row of the corresponding fixtures.");

    //activity_date set, this will lead to the else statement
    $candidate->activity_date = '2011-09-12';
    $candidate->status = 121;
    $activityDate = $candidate->status();
    if($candidate->status == 7)
    {
      $expectedOutput = 'Last message '. diffToString(diff($now, $candidate->activity_date));
      $this->assertEquals($expectedOutput, $activityDate, "The else part in candidate->status()");
    }
    else if ($candidate->status == 4)
    {
      $expectedOutput = 'Rejected '. diffToString(diff($now, $candidate->activity_date));
      $this->assertEquals($expectedOutput, $activityDate, "The else part in candidate->status()");
    }
    else if ($candidate->status == 5)
    {
      $expectedOutput = 'Invited '. diffToString(diff($now, $candidate->activity_date));
      $this->assertEquals($expectedOutput, $activityDate, "The else part in candidate->status()");
    }
    else if ($candidate->status == 3)
    {
      $expectedOutput = 'Withdrawn '. diffToString(diff($now, $candidate->activity_date));
      $this->assertEquals($expectedOutput, $activityDate, "The else part in candidate->status()");
    }
    else if ($candidate->status == 1)
    {
      $expectedOutput = 'Application Draft';
      $this->assertEquals($expectedOutput, $activityDate, "The else part in candidate->status()");
    }
    else
    {
      $expectedOutput = 'Applied '. diffToString(diff($now, $candidate->activity_date));
      $this->assertEquals($expectedOutput, $activityDate, "The else part in candidate->status()");
    }

    //activity date set. Valid status numbers are 7 = Last message;4 = Reject; 5 = Invite; 3 = withdrawn; 1 = draft;
    $candidate->activity_date = '2011-09-12';
    $candidate->status = 1;
    $activityDate = $candidate->status();
    if($candidate->status == 7)
    {
      $expectedOutput = 'Last message '. diffToString(diff($now, $candidate->activity_date));
      $this->assertEquals($expectedOutput, $activityDate, "The else part in candidate->status()");
    }
    else if ($candidate->status == 4)
    {
      $expectedOutput = 'Rejected '. diffToString(diff($now, $candidate->activity_date));
      $this->assertEquals($expectedOutput, $activityDate, "The else part in candidate->status()");
    }
    else if ($candidate->status == 5)
    {
      $expectedOutput = 'Invited '. diffToString(diff($now, $candidate->activity_date));
      $this->assertEquals($expectedOutput, $activityDate, "The else part in candidate->status()");
    }
    else if ($candidate->status == 3)
    {
      $expectedOutput = 'Withdrawn '. diffToString(diff($now, $candidate->activity_date));
      $this->assertEquals($expectedOutput, $activityDate, "The else part in candidate->status()");
    }
    else if ($candidate->status == 1)
    {
      $expectedOutput = 'Application Draft';
      $this->assertEquals($expectedOutput, $activityDate, "The else part in candidate->status()");
    }
    else
    {
      $expectedOutput = 'Applied '. diffToString(diff($now, $candidate->activity_date));
      $this->assertEquals($expectedOutput, $activityDate, "The else part in candidate->status()");
    }

  }

  /**
   * test function: is
   *
   * lookup-only function
   */
  public function test_is()
  { // Last status was assigned 1 which is Application Draft, should return true
    global $candidate;
    $boolOutput = $candidate->is('draft');
    $this->assertTrue($boolOutput);

    // If I use 3 which is Withdrawn, should return false
    $boolOutput = $candidate->is('withdrawn');
    $this->assertFalse($boolOutput);

    $idHolder = $candidate->id;
    // Turned id to nothing, first if statement in is() produces false, even if the draft is correct
    $candidate->id ='';
    $boolOutput = $candidate->is('draft');
    $this->assertFalse($boolOutput);

    $candidate->id = $idHolder; // reestablishing the id
  }

  /**
   * test function: isApplied
   *
   * lookup-only function
   */
  public function test_isApplied()
  {
    global $candidate;

    // Candidate status is 4 = Rejected or Candidate status is 5 = Invited or Candidate status is 3 = Withdrawn or Candidate status is 6 = applied this will return false
    if(( is_numeric($candidate->id) && ($candidate->status != 4 ||  $candidate->status != 5 || $candidate->status != 3 )))
      $this->assertTrue($candidate->isApplied());
    else
      $this->assertFalse($candidate->isApplied());

    // No candidate->id the above passing previous tests will now return false
    $idHolder = $candidate->id;
    $candidate->id = '';
    $candidate->status = 6;
    $this->assertFalse($candidate->isApplied());
    $candidate->id = $idHolder;
  }

  /**
   * test function: isArchived
   *
   * lookup-only function
   */
  public function test_isArchived()
  {
    global $candidate;

    // Candidate status is 3 = withdrawn or 4 = Rejected, this will return true
    if( is_numeric($candidate->id) && ($candidate->status == 4 || $candidate->status == 3))
    {
      $this->assertTrue($candidate->isArchived());
    }
    else
      $this->assertFalse($candidate->isArchived());
    // No candidate->id the passing 2 above previous tests will now return false
    $idHolder = $candidate->id;
    $candidate->id = '';
    if( $candidate->status == 3 || $candidate->status == 4)
    {
      $this->assertFalse($candidate->isArchived());
    }
    else
      $this->assertFalse($candidate->isArchived());
    $candidate->id = $idHolder; // reestablishing the id
  }

  /**
   * test function: allowWithdraw
   *
   * lookup-only function
   */
  public function test_allowWithdraw()
  {
    global $candidate;
    // If draft, hired, withdrawn, or rejected is specified return false
    if( $candidate->status == 1 || $candidate->status == 9 || $candidate->status == 3 || $candidate->status == 4 )
      $this->assertFalse($candidate->allowWithdraw());
    else
      $this->assertTrue($candidate->allowWithdraw());
  }

  /**
   * test function: allowReject
   *
   * lookup-only function
   */
  public function test_allowReject()
  {
    global $candidate;
    if( $candidate->status == 1 || $candidate->status == 4 || $candidate->status == 3 || $candidate->status == 8 || $candidate->status == 9 )
      $this->assertFalse($candidate->allowReject());
    else
      $this->assertTrue($candidate->allowReject());
  }

  /**
   * test function: allowBidChange
   *
   * lookup-only function
   */
  public function test_allowBidChange()
  {
    global $candidate;
    if( is_numeric($candidate->id) && $candidate->job()->is('negotiation') &&  $candidate->status != 6 && $candidate->status != 8 && $candidate->status != 9 && $candidate->status != 3 && $candidate->status != 4  )
    {
      $this->assertTrue($candidate->allowBidChange());
    }
    else
      $this->assertFalse($candidate->allowBidChange());
    $candidate->status = 8;
    $this->assertFalse($candidate->allowBidChange());
    $candidate->status = 9;
    $this->assertFalse($candidate->allowBidChange());
    $candidate->status = 3;
    $this->assertFalse($candidate->allowBidChange());

  }

  /**
   * test function: allowMessage
   *
   * need to mock job
   */
  public function test_allowMessage()
  {
    global $candidate;
    // We pass in a $user object
    if( !is_numeric($candidate->id) )
      $this->assertFalse($candidate->allowMessage($candidate));
    $candidate->job()->owner_id = 4; // Our user_id is 4.

    if ($candidate->job()->owner_id == $candidate->id && $candidate->status != 1)
    {
      $this->assertTrue($candidate->allowMessage($candidate));
    }
    else
      $this->assertFalse($candidate->allowMessage($candidate));

    // Let us change the owner_id to null so we can get into our elseif statement
    $candidate->provider_id == $candidate->job()->owner_id;

    $candidate->job()->owner_id = null;
    if ( $candidate->provider_id == $candidate->id && ( $candidate->status != 1 || $candidate->status != 6))
    {
      $this->assertTrue($candidate->allowMessage($candidate));
    }
    else
      $this->assertFalse($candidate->allowMessage($candidate));

    //When we pass in a object that is not an object
    $candidate->status = 7;
    $candidate->provider_id = 4;
    $this->assertTrue($candidate->allowMessage(4));

  }


  /**
   * test function: paidToContractor
   *
   * need to mock assignment with function feeRate
   */
  public function test_paidToContractor()
  {
    global $candidate;
    $candidate->bid = 1256.789;
    $this->assertEquals(1068.27, $candidate->paidToContractor(), "Amount to be paid to contracter");
  }

  /**
   * test function: totalCharged
   *
   * need to mock assignment with functions feeRate, taxRate
   */
  public function test_totalCharged()
  {
    //Candidate is not from CA, taxRate = 0, let's make his bid = 1256.789
    global $candidate;
    $candidate->bid = 1256.789;
    $this->assertEquals(1256.79, $candidate->totalCharged(), "Total amount to be charged for non-canadian owner");

    //Candidate is from CA
    $candidate->bid = 1256.789;
    $candidate->assignment()->job()->owner()->address($candidate->assignment()->start_date)->country()->code = 'CA';
    $candidate->assignment()->job()->owner()->address($candidate->assignment()->start_date)->state = 'YT';
    if ($candidate->assignment()->job()->owner()->address($candidate->assignment()->start_date)->state = 'AB')
      $this->assertEquals(1266.21, $candidate->totalCharged(), "Total amount to be charged for canadian owner");

    elseif ($candidate->assignment()->job()->owner()->address($candidate->assignment()->start_date)->state = 'BC')
      $this->assertEquals(1279.41, $candidate->totalCharged(), "Total amount to be charged for canadian owner");

    elseif ($candidate->assignment()->job()->owner()->address($candidate->assignment()->start_date)->state = 'MB')
      $this->assertEquals(1266.21, $candidate->totalCharged(), "Total amount to be charged for canadian owner");

    elseif ($candidate->assignment()->job()->owner()->address($candidate->assignment()->start_date)->state = 'NB')
      $this->assertEquals(1281.30, $candidate->totalCharged(), "Total amount to be charged for canadian owner");

    elseif ($candidate->assignment()->job()->owner()->address($candidate->assignment()->start_date)->state = 'NL')
      $this->assertEquals(1281.30, $candidate->totalCharged(), "Total amount to be charged for canadian owner");

    elseif ($candidate->assignment()->job()->owner()->address($candidate->assignment()->start_date)->state = 'NS')
      $this->assertEquals(1285.07, $candidate->totalCharged(), "Total amount to be charged for canadian owner");

    elseif ($candidate->assignment()->job()->owner()->address($candidate->assignment()->start_date)->state = 'NT')
      $this->assertEquals(1266.21, $candidate->totalCharged(), "Total amount to be charged for canadian owner");

    elseif ($candidate->assignment()->job()->owner()->address($candidate->assignment()->start_date)->state = 'NU')
      $this->assertEquals(11266.21, $candidate->totalCharged(), "Total amount to be charged for canadian owner");

    elseif ($candidate->assignment()->job()->owner()->address($candidate->assignment()->start_date)->state = 'ON')
      $this->assertEquals(1281.30, $candidate->totalCharged(), "Total amount to be charged for canadian owner");

    elseif ($candidate->assignment()->job()->owner()->address($candidate->assignment()->start_date)->state = 'PE')
      $this->assertEquals(1266.21, $candidate->totalCharged(), "Total amount to be charged for canadian owner");

    elseif ($candidate->assignment()->job()->owner()->address($candidate->assignment()->start_date)->state = 'QC')
      $this->assertEquals(1266.21, $candidate->totalCharged(), "Total amount to be charged for canadian owner");

    elseif ($candidate->assignment()->job()->owner()->address($candidate->assignment()->start_date)->state = 'SK')
      $this->assertEquals(1266.21, $candidate->totalCharged(), "Total amount to be charged for canadian owner");

    elseif ($candidate->assignment()->job()->owner()->address($candidate->assignment()->start_date)->state = 'YT')
      $this->assertEquals(1266.21, $candidate->totalCharged(), "Total amount to be charged for canadian owner");
  }

  /**
   * test function: fileBucket
   *
   * Sufficient to test for the correct field being returned
   */
  public function test_fileBucket()
  {
    global $candidate;
    $this->assertSame('fr-candidates-files', $candidate->fileBucket(), "Testing for the same field in fileBucket to be returned");
  }

  /**
   * test function: saveFile
   *
   * uses s3 library
   */
  public function test_saveFile()
  {
    // TODO: not sure how we can test a save to s3?
    // - maybe mock the s3 object?
    $mockedSaved = $this->getMock('Candidate');
  }

  /**
   * test function: createNew
   *
   * mock user? may need to mock other things too
   */
  public function test_createNew()
  {
    $this->dbfixt(array('users' => 'CandidateTest/users'));
    $this->dbfixt(array('fr_candidates' => 'CandidateTest/fr_candidates'));


    // This will hit the first IF statement, the ELSE statement,
    $this->CI->load->model('Candidate','cand',true);
    $cand = $this->CI->cand->read(1);
    //$cand->createNew(2,1); //This createNew will enter the first IF statement and all the else statements.

    // Made a blank user with just the id = 1;
    $this->CI->load->model('HTW_User', 'user', true);
    $this->CI->user->read(1);
    $user = $this->CI->user;
    $cand->createNew(1,$user);



    /*$newUser = $this->CI->load->model_temp('Candidate', true, false);
    $newUser->id = 1;
    $newUser->job_id = 2;*/
    //var_dump($newUser);
    //$newUser->createNew(2,$newUser);


  }

  /**
   * test function: apply
   *
   * check passthrough to createNew only - mock the function?
   */
  public function test_apply()
  {

  }

  /**
   * test function: invite
   *
   * check passthrough to createNew only - mock the function?
   */
  public function test_invite()
  {

  }

  /**
   * test function: interview
   *
   * check conditional logic
   * - mock out 'save' function
   */
  public function test_interview()
  {
    global $candidate;
    $candidate->status;
    $candidate->interview();
    $this->assertEquals(7,$candidate->status);

  }

  /**
   * test function: reject
   *
   * check assignment
   * - mock out 'save' function
   */
  public function test_reject()
  { // Not mocking anything because save is part of candidate we need its functionality
     global $candidate;
     $candidate->reject();
     $this->assertEquals(4, $candidate->status, "Gives you the change in status");
  }

  /**
   * test function: withdraw
   *
   * check assignment
   * - mock out 'save' function
   */
  public function test_withdraw()
  {
    global $candidate;
    $candidate->withdraw();
    $this->assertEquals(3, $candidate->status, "Gives you the change in status");
  }

  /**
   * test function: makeJobOffer
   *
   * check assignment
   * - mock out 'save' function
   */
  public function test_makeJobOffer()
  {
    global $candidate;
    $candidate->makeJobOffer();
    $this->assertEquals(8, $candidate->status, "Gives you the change in status");
  }

  /**
   * test function: declineJobOffer
   *
   * check assignment
   * - mock out 'save' function
   */
  public function test_declineJobOffer()
  {
    global $candidate;
    $candidate->declineJobOffer();
    $this->assertEquals(7, $candidate->status, "Gives you the change in status");
  }

  /**
   * test function: acceptJobOffer
   *
   * check assignment
   * - mock out 'save' function
   * - mock assignment, job
   */
  public function test_acceptJobOffer()
  {
    global $candidate;
    $candidate->job_id = 1;
    $candidate->provider_id = 47;
    $candidate->id = 1;
    $candidate->acceptJobOffer();
    $this->assertEquals(9, $candidate->status, "Gives you the change in status");


  }

  /**
   * test function: save
   *
   * save to db; needs fixture support
   *
   * check assignment
   * - mock SystemProject
   */
  public function test_save()
  {
    $mockedSave = m::mock('SystemProject');


  }

  /**
   * test function validateChild
   *
   * needs a live validation object?  TODO
   */
  public function test_validateChild()
  {
  }

}

