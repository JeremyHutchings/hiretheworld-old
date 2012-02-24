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

  /**
   * returns a list of all work diary updates filtered by given parameters
   *
   * @param {array} $conditions : filters
   * @param {array} $order_by : descending order of activity dates by default
   * @param {integer} $limit :  limiting the result set (optional)
   * @param {integer} $start :  starting row for the result set (optional)
   *
   * @return {array}
   */
  public function get( $conditions = null, $order_by = null, $limit = null, $start = null )
  {
    if( !is_null($limit) )
    {
      if( !is_null($start) ) $this->db->limit( $limit, $start );
      else $this->db->limit( $limit );
    }

    return parent::get( $conditions, $order_by, $format );
  }

  public function validateChild()
  {
    $valid = true;
    return $valid;
  }

  public function file()
  {
    $index = '_work_diary_file_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $file = $this->load->model_temp('file', true);
      $file->read( array('source_id' => $this->id, 'type' => $file->type('wdf')->id, 'deleted'=>0) );
      $this->_custom_vars[$index] = $file;
    }
    return $this->_custom_vars[$index];
  }
}
