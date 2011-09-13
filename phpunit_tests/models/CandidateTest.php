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
  }

  /**
   * test function: get
   *
   * Not too concerned about the limits because they pass through
   * directly to code igniter.  Check parameter processing only.
   */
  public function test_get_limit()
  {
  }

  /**
   * test function: open_rejected
   *
   * Requires a join on fr_candidates.job_id X fr_job.id.  Test by
   * having a specific dataset in a fixture.
   */
  public function test_open_rejected()
  {
  }

  /**
   * test function: provider
   *
   * use mocked fr_user
   */
  public function test_provider()
  {
  }

  /**
   * test function: job
   *
   * use mocked job
   */
  public function test_job()
  {
  }

  /**
   * test function: assignment
   *
   * use mocked assignment
   */
  public function test_assignment()
  {
  }

  /**
   * test function: previewCoverLetter
   *
   * Sufficient to test for the correct field being returned
   */
  public function test_previewCoverLetter()
  {
  }

  /**
   * test function: inviteMsg
   *
   * Sufficient to test for the correct field being returned
   */
  public function test_inviteMsg()
  {
  }

  /**
   * test function: delivery
   *
   * lookup-only function
   */
  public function test_delivery()
  {
  }

  /**
   * test function: bidDescription
   *
   * render-only function
   */
  public function test_bidDescription()
  {
  }

  /**
   * test function: bid
   *
   * render-only function
   */
  public function test_bid()
  {
  }

  /**
   * test function: upfrontPaymentPercent
   *
   * render-only function
   */
  public function test_upfrontPaymentPercent()
  {
  }

  /**
   * test function: upfrontPayment
   *
   * render-only function
   */
  public function test_upfrontPayment()
  {
  }

  /**
   * test function: status
   *
   * need to mock Assignment
   */
  public function test_status()
  {
  }

  /**
   * test function: is
   *
   * lookup-only function
   */
  public function test_is()
  {
  }

  /**
   * test function: isApplied
   *
   * lookup-only function
   */
  public function test_isApplied()
  {
  }

  /**
   * test function: isArchived
   *
   * lookup-only function
   */
  public function test_isArchived()
  {
  }

  /**
   * test function: allowWithdraw
   *
   * lookup-only function
   */
  public function test_allowWithdraw()
  {
  }

  /**
   * test function: allowReject
   *
   * lookup-only function
   */
  public function test_allowReject()
  {
  }

  /**
   * test function: allowBidChange
   *
   * lookup-only function
   */
  public function test_allowBidChange()
  {
  }

  /**
   * test function: allowMessage
   *
   * need to mock job
   */
  public function test_allowMessage()
  {
  }

  /**
   * test function: paidToContractor
   *
   * need to mock assignment with function feeRate
   */
  public function test_paidToContractor()
  {
  }

  /**
   * test function: totalCharged
   *
   * need to mock assignment with functions feeRate, taxRate
   */
  public function test_totalCharged()
  {
  }

  /**
   * test function: fileBucket
   *
   * Sufficient to test for the correct field being returned
   */
  public function test_fileBucket()
  {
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
  }

  /**
   * test function: createNew
   *
   * mock user? may need to mock other things too
   */
  public function test_createNew()
  {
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
  }

  /**
   * test function: reject
   *
   * check assignment
   * - mock out 'save' function
   */
  public function test_reject()
  {
  }

  /**
   * test function: withdraw
   *
   * check assignment
   * - mock out 'save' function
   */
  public function test_withdraw()
  {
  }

  /**
   * test function: makeJobOffer
   *
   * check assignment
   * - mock out 'save' function
   */
  public function test_makeJobOffer()
  {
  }

  /**
   * test function: declineJobOffer
   *
   * check assignment
   * - mock out 'save' function
   */
  public function test_declineJobOffer()
  {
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

