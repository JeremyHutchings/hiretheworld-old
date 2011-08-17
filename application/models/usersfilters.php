<?
/**
 * the filters model
 *
 * This class manages the table of filters.
 *
 * @package Application
 * @subpackage Models
 * @todo verification of documentation
 */
class UsersFilters extends BaseModel
{
  // db attributes;
  /** @var integer */
  var $id;
  /** @var integer */
  var $user_id;
  /** @var string */
  var $name;
  /** @var string */
  var $display_order;
  /** @var string: encoded as a string, but should be accessed as an array */
  var $sort_order;
  /** @var integer */
  var $view_notification;
  /** @var integer */
  var $view_email;
  /** @var integer */
  var $view_rss;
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
  var $global_status_mask;
  /** @var integer */
  var $time_low;
  /** @var integer */
  var $time_high;
  /** @var integer */
  var $amount_low;
  /** @var integer */
  var $amount_high;
  /** @var integer */
  var $total_low;
  /** @var integer */
  var $total_high;
  /** @var integer */
  var $entries_low;
  /** @var integer */
  var $entries_high;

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

  /**
   * update display order
   *
   * The display order fields for all filter objects that have the same
   * user_id will be updated so that the currently selected filter
   * object has the lowest display_order value.
   */
  function updateDisplayOrder()
  {
    $this->db->set('display_order', 'display_order + 1', FALSE);
    $this->db->where('user_id', $this->user_id);
    $this->db->update($this->_table);

    $this->db->set('display_order', 1);
    $this->db->where('id', $this->id);
    $this->db->update($this->_table);

    $this->compactDisplayOrder();
  }

  /**
   * compact display order
   *
   * Compact the display order field for all filter objects belonging
   * to the current user id.  This uses a hybrid query that might not
   * work outside of mysql.
   */
  function compactDisplayOrder()
  {
    $sql = '
      UPDATE ' . $this->_table . ' AS u
      INNER JOIN
      (SELECT @rownum := @rownum + 1 AS rank, u.id FROM ' . $this->_table . ' AS u, (SELECT @rownum := 0) AS r ORDER BY display_order) AS t
      ON u.id = t.id
      SET u.display_order = t.rank
      WHERE u.user_id = ' . $this->db->escape($this->user_id);
    $this->db->query($sql);
  }

  /**
   * get sort order list
   *
   * Return the current sort order in an array
   *
   * @return array
   */
  function getSortOrder()
  {
    $order = $this->sort_order;
    $order = preg_replace('/\s/', '', $order);
    $order = preg_replace('/\|+/', '|', $order);
    $order = preg_replace('/^\|/', '', $order);
    $order = preg_replace('/\|$/', '', $order);
    if ($order === '')
    {
      return array();
    }

    return explode('|', $order);
  }

  /**
   * update sort order list
   *
   * The sort order will be rotated so that $first_field becomes first.
   * Valid fields are:
   * - type
   * - time (time left)
   * - amount (prize or price)
   * - total (prize or price)
   * - entries
   *
   * If $first_field is not given, then just return the sort order.
   *
   * @param string
   * @return array (new sort order)
   */
  function updateSortOrder($first_field = null)
  {
    $sort_order = $this->getSortOrder();
    $key = array_search($first_field, $sort_order);

    // if $key is false, we don't need to do anything
    // if $key is 0, we still don't need to do anything because the
    // $first_field is already the first field
    if ($key)
    {
      // remove first field, and prepend it.
      unset($sort_order[$key]);
      array_unshift($sort_order, $first_field);

      // write to database
      $sort_order = implode('|', $sort_order);

      $this->db->set('sort_order', $sort_order);
      $this->db->where('id', $this->id);
      $this->db->update($this->_table);
    }

    return $sort_order;
  }

  public function validateChild()
  {
    $valid = true;

    // valid sort orders:
    // - type
    // - time (time left)
    // - amount (prize or price)
    // - total (prize or price)
    // - entries
    $sort_orders = $this->getSortOrder();
    foreach ($sort_order as $order)
    {
      switch ($order)
      {
        case 'type' :
        case 'time' :
        case 'amount' :
        case 'total' :
        case 'entries' :
          break;
        default :
        {
          // invalid sort order
          $valid = false;
        }

      }

    }

    if ($this->invalidFlag(array('view_notification', 'view_email', 'view_rss')))
    {
      $valid = false;
    }
    if ($this->invalidFlag(array('show_fr', 'show_dc', 'show_ic', 'show_vc', 'show_sc')))
    {
      $valid = false;
    }

    // global status mask currently only goes up to 2^5
    if ($this->global_status_mask >= 64)
    {
      // 2^[1..5] < 2^6
      $valid = false;
    }

    if ($this->invalidPosVal(array('time_low', 'time_high')))
    {
      $value = false;
    }
    if ($this->invalidPosVal(array('amount_low', 'amount_high')))
    {
      $value = false;
    }
    if ($this->invalidPosVal(array('total_low', 'total_high')))
    {
      $value = false;
    }
    if ($this->invalidPosVal(array('entries_low', 'entries_high')))
    {
      $value = false;
    }

    return $valid;
  }

  /**
   * validate flags
   *
   * Flags may be 0|1
   *
   * @param mixed value (value|array of member value names)
   * @return boolean true if (any) invalid
   */
  protected function invalidFlag($value)
  {
    // array handler
    if (is_array($value))
    {
      $me = __FUNCTION__;
      foreach ($value as $val)
      {
        if ($this->$me($this->$val))
        {
          return true;
        }

      }

      return false;
    }

    // function core
    return
      (
        ($value !== 0) && ($value !== 1) &&
        ($value !== '0') && ($value !== '1')
      );
  }

  /**
   * validate value
   *
   * Positive integers must be >= 0, but they may also be -1 to indicate
   * an unset value.
   *
   * @param mixed value (value|array of member value names)
   * @return boolean true if (any) invalid
   */
  protected function invalidPosVal($value)
  {
    // array handler
    if (is_array($value))
    {
      $me = __FUNCTION__;
      foreach ($value as $val)
      {
        if ($this->$me($this->$val))
        {
          return true;
        }

      }

      return false;
    }

    // function core
    return
      (
        (($value < 0) && ($value != -1)) ||
        (!is_numeric($value))
      );
  }

}