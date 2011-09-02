<?php

// Use an alias for the Mockery namespace
use \Mockery as m;

/**
 * BaseModelObjDiffTest
 *
 * @uses CIUnit_TestCase
 * @package ModelsTests
 * @version $id$
 * @copyright 2009-2011 HireTheWorld
 * @author <samson@hiretheworld.com>
 */
class BaseModelObjDiffTest extends CIUnit_TestCase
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
    parent::__construct('baseModel, objDiff function only');

    // Load the models that the tests below will need to use
    $this->CI->load->model('baseModel');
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
    global $baseModel;

    // Do not mock the class under test
    $baseModel = $this->CI->baseModel;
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
   * objDiff method
   */
  function test_objDiff()
  {
    global $baseModel;
    $compareModel = $this->CI->load->model_temp('baseModel');

    $this->assertFalse($baseModel->objDiff($compareModel), "no differences on empty objects");

    $baseModel->_p1 = 'p1';
    $compareModel->_p2 = 'p2';
    $this->assertFalse($baseModel->objDiff($compareModel), "no differences on ignored fields");

    $baseModel->p3 = 'p3';
    $this->assertTrue($baseModel->objDiff($compareModel), "left difference - boolean mode");
    $this->assertFalse($baseModel->objDiff($compareModel, false, true, false, false), "ignore left - boolean mode");
    $this->assertTrue($baseModel->objDiff($compareModel, false, false, true, false), "ignore right - boolean mode");
    $this->assertTrue($baseModel->objDiff($compareModel, false, false, false, true), "ignore difference - boolean mode");

    $diff = $baseModel->objDiff($compareModel, true);
    $this->assertEquals('p3', $diff->left[0], 'difference on left');
    $this->assertEmpty($diff->right, 'no difference on right');
    $this->assertEmpty($diff->diff, 'no difference on diff');

    $compareModel->p3 = 'p3';
    $this->assertFalse($baseModel->objDiff($compareModel), "no left difference - boolean mode");

    $baseModel->p3 = 'p3.1';
    $this->assertTrue($baseModel->objDiff($compareModel), "difference - boolean mode");
    $this->assertTrue($baseModel->objDiff($compareModel, false, true, false, false), "ignore left - boolean mode");
    $this->assertTrue($baseModel->objDiff($compareModel, false, false, true, false), "ignore right - boolean mode");
    $this->assertFalse($baseModel->objDiff($compareModel, false, false, false, true), "ignore difference - boolean mode");

    $diff = $baseModel->objDiff($compareModel, true);
    $this->assertEmpty($diff->left, 'no difference on left');
    $this->assertEmpty($diff->right, 'no difference on right');
    $this->assertEquals('p3.1', $diff->diff[0]->left, 'difference on diff (left)');
    $this->assertEquals('p3', $diff->diff[0]->right, 'difference on diff (right)');

    $compareModel->p3 = 'p3.1';
    $compareModel->p4 = 'p4';
    $this->assertTrue($baseModel->objDiff($compareModel), "right difference - boolean mode");
    $this->assertTrue($baseModel->objDiff($compareModel, false, true, false, false), "ignore left - boolean mode");
    $this->assertFalse($baseModel->objDiff($compareModel, false, false, true, false), "ignore right - boolean mode");
    $this->assertTrue($baseModel->objDiff($compareModel, false, false, false, true), "ignore difference - boolean mode");

    $diff = $baseModel->objDiff($compareModel, true);
    $this->assertEmpty($diff->left, 'no difference on left');
    $this->assertEquals('p4', $diff->right[0], 'difference on right');
    $this->assertEmpty($diff->diff, 'no difference on diff');
  }

}
