<?
/**
 * the filters model
 *
 * This class manages the table of filters.
 *
 * @package application
 * @subpackage models
 * @todo verification of documentation
 */
class Filters extends BaseModel
{
  // db attributes;
  /** @var integer */
  var $id;
  /** @var integer */
  var $user_id;
  /** @var integer */
  var $notification;
  /** @var string */
  var $name;
  /** @var string */
  var $display_order;
  /** @var string */
  var $sort_order;
  /** @var bool */
  var $show_fr;
  /** @var bool */
  var $show_dc;
  /** @var bool */
  var $show_ic;
  /** @var bool */
  var $show_vc;
  /** @var bool */
  var $show_sc;
  /** @var integer */
  var $time_low;
  /** @var integer */
  var $time_high;
  /** @var bool */
  var $time_active;
  /** @var integer */
  var $amount_low;
  /** @var integer */
  var $amount_high;
  /** @var bool */
  var $amount_active;
  /** @var integer */
  var $entries_low;
  /** @var integer */
  var $entries_high;
  /** @var bool */
  var $entries_active;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;

  /**
   * calls parent constructor to construct a table named expenses
   */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'users_filters';
  }

  public function validateChild()
  {
    $valid = true;
    return $valid;
  }

  /**
   * update display order
   *
   * The display order fields for all filter objects that have the same
   * user_id will be updated so that the currently selected filter
   * object has the lowest display_order value.
   */
  function updateDisplayOrder()
  {
  }

  /**
   * update sort order list
   *
   * The sort order will be rotated so that $first_field becomes first.
   */
  function updateSortOrder($first_field)
  {
  }

}