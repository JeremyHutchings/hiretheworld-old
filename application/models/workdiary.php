<?php if( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * the Work Diary model
 *
 * This class manages contractor's work diary records.
 *
 * @package Freelance
 * @subpackage Contract
 */
class WorkDiary extends BaseModel
{
  // db attributes;
  /** @var integer country id */
  public $id;
  /** @var string */
  public $type;
  /** @var integer */
  public $assignment_id;
  /** @var integer */
  public $provider_id;
  /** @var string */
  public $comment;
  /** @var datetime */
  public $timestamp;
  /** @var string */
  public $screenshot;

  public static $_TYPES = array(
    'manual' => 1,
    'auto'   => 2,
    'system' => 3
  );

  /**
   * calls parent constructor to construct a table named countries
   */
  public function __construct()
  {
    parent::__construct();
    $this->_table = 'work_diary';
  }

  public function validateChild()
  {
    $valid = true;
    return $valid;
  }
}
