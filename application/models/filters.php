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
    $row = $this->db->select('sort_order')->from($this->_table)->where('id', $this->id)->get()->row();
    if (count($row))
    {
      $sort_order = $row->sort_order;
      return explode('|', $sort_order);
    }
    else
    {
      return array();
    }

  }

  /**
   * update sort order list
   *
   * The sort order will be rotated so that $first_field becomes first.
   * Valid fields are:
   * - type
   * - time (time left)
   * - amount (prize or price)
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

}