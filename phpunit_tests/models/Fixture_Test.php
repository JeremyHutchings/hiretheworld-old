<?php

// Use an alias for the Mockery namespace
use \Mockery as m;

/**
 * FixtureTest
 *
 * @uses CIUnit_TestCase
 * @package ModelsTests
 * @version $id$
 * @copyright 2009-2011 HireTheWorld
 * @author <samson@hiretheworld.com>
 */
class FixtureTest extends CIUnit_TestCase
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
    parent::__construct('test for fixtures');

    // testing fixtures to see how they work
    // - this doesn't actually test anything to do with the app
  }

  /**
   * setUp is run before every test
   *
   * @access public
   * @return void
   */
  public function setUp()
  {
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

  public function testCategoriesTable()
  {
    return;

    $this->dbfixt(array('categories' => 'categories'));

    $query = $this->CI->db->where('id >', 100)->get('categories');
    echo $this->CI->db->last_query();
    foreach ($query->result() as $row)
    {
      echo "{$row->id}, {$row->name}, {$row->type}, {$row->fr_ready}\n";
    }

  }

  public function testUsersTable()
  {
    return;

    $this->dbfixt(array('users' => 'users'));

    $query = $this->CI->db->where('id >', 100)->get('users', 10);
    echo $this->CI->db->last_query();
    foreach ($query->result() as $row)
    {
      echo "{$row->id}, {$row->user_name}, {$row->first_name}, {$row->last_name}\n";
    }

  }

}

