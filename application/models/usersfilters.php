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
  var $modified_low;
  /** @var integer */
  var $modified_high;
  /** @var string */
  var $subcategory_list_contest;
  /** @var string */
  var $subcategory_list_freelance;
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
  public function __construct()
  {
    parent::__construct();
    $this->_table = 'users_filters';

    // need constants from the SystemProject class
    $ci = &get_instance();
    $ci->load->model_only(array('Category', 'SystemProject'));
    $ci->load->helper('array');
  }

  /**
   * fix vars before save
   */
  public function save()
  {
    $this->fixVars();
    return parent::save();
  }

  /**
   * get status group value for $name
   *
   * If $name is a key in $_GLOBAL_STATUS, return the global status
   * value, else match with a pre-defined group.  Pre-defined groups are
   * named by a number, OR by an upper-case string.
   *
   * Note: SystemProject class must be available before this function is
   * called.
   *
   * Return the 'OPEN' group by default.
   *
   * @param string $name
   * @return integer
   */
  private function getStatusGroup($name)
  {
    if (isset(SystemProject::$_GLOBAL_STATUS[$name]))
    {
      return SystemProject::$_GLOBAL_STATUS[$name];
    }

    switch ($name)
    {
      case 2       :
      case 'CLOSE' : return SystemProject::$_GLOBAL_STATUS['close'] + SystemProject::$_GLOBAL_STATUS['archive'];
      case 1       :
      case 'OPEN'  :
      default      : return SystemProject::$_GLOBAL_STATUS['stage'] + SystemProject::$_GLOBAL_STATUS['open'];
    }

  }

  /**
   * read user filter
   *
   * Load the user filter with name $filter_name.  If the filter name
   * does not exist, try loading the filter name from the default
   * filters.
   *
   * @param integer
   * @param string
   */
  public function readUserFilter($user_id, $filter_name)
  {
    if (!$this->read(array('user_id' => $user_id, 'name' => $filter_name)))
    {
      $this->defaultFilter($filter_name);
    }

  }

  /**
   * load default filter settings
   *
   * @param string name of default setting
   */
  public function defaultFilter($name = null)
  {
    // load default setting
    $this->name = "default_all";
    $this->display_order = 0;
    $this->sort_order = "time|amount|total|entries|type";
    $this->view_notification = 0;
    $this->view_email = 0;
    $this->view_rss = 0;
    $this->show_fr = 1;
    $this->show_dc = 1;
    $this->show_ic = 1;
    $this->show_vc = 1;
    $this->show_sc = 1;
    $this->global_status_mask = pow(2, 6) - 1;
    $this->modified_low = -1;
    $this->modified_high = -1;
    $this->time_low = -1;
    $this->time_high = -1;
    $this->amount_low = -1;
    $this->amount_high = -1;
    $this->total_low = -1;
    $this->total_high = -1;
    $this->entries_low = -1;
    $this->entries_high = -1;

    // load specified setting
    switch ($name)
    {
      case "default_open" :
      {
        $this->name = $name;
        $this->global_status_mask = $this->getStatusGroup('OPEN');
      }; break;
      case "default_close" :
      {
        $this->name = $name;
        $this->global_status_mask = $this->getStatusGroup('CLOSE');
      }; break;

    }

  }

  /**
   * populate from json data
   *
   * Populate this object from json $data.  If $data is a string, run it
   * through json_decode to get an object.  Clear the object even if the
   * decode is not successful.
   *
   * Return true if successful parse.
   *
   * @param mixed string|object
   * @return boolean
   */
  public function populateFromJSON($data)
  {
    $this->clear();

    if (is_string($data))
    {
      $data = json_decode($data);
    }

    if (!is_object($data))
    {
      return false;
    }

    // status: 1=open; 2=close
    $property = getObjProperty($data, 'status', 'is_array', array());
    if (count($property) == 0)
    {
      // display all open jobs by default (even if no status is
      // specified)
      $this->global_status_mask |= $this->getStatusGroup();
    }
    else
    {
      foreach ($property as $key => $value)
      {
        // we want all the specified status groups, so make sure to '|='
        $this->global_status_mask |= $this->getStatusGroup($value);
      }

    }

    // category and subcategory list
    // - categories are prefixed with 'c'
    $this->subcategory_list_contest = array();

    $property = getObjProperty($data, 'contest_category', 'is_object', array());
    if (count($property))
    {
      // contest types
      foreach ($property as $key => $value)
      {
        if (!is_array($value))
        {
          switch ($value)
          {
            case 0 :
            {
              $this->show_dc = 1;
              $this->show_ic = 1;
              $this->show_sc = 1;
              $this->show_vc = 1;
            }; break;
            case Category::$_TYPES['dt_project'] : $this->show_dc = 1; break;
            case Category::$_TYPES['idea_contest'] : $this->show_ic = 1; break;
            case Category::$_TYPES['video_contest'] : $this->show_vc = 1; break;
          }

        }

      }

    }

    foreach (array('dt', 'it') as $type)
    {
      // design and idea contest categories
      $property = getObjProperty($data, "${type}_category", 'is_array', array());
      if (count($property))
      {
        foreach ($property as $key => $value)
        {
          $this->subcategory_list_contest[] = "c$value";
        }

      }

      // design and idea contest subcategories
      $property = getObjProperty($data, "${type}_project_type", 'is_array', array());
      if (count($property))
      {
        foreach ($property as $key => $value)
        {
          $this->subcategory_list_contest[] = $value;
        }

      }

    }

    // finalize contest categories
    $this->subcategory_list_contest = implode('|', $this->subcategory_list_contest);

    // modified
    $this->modified_low = -1;
    $this->modified_high = getObjProperty($data, 'posted_since', 'is_numeric', -1);

    // top end date should be infinite
    $this->modified_high = ($this->modified_high < 30) ? $this->modified_high : -1;

    // times
    $this->time_low = -1;
    $this->time_high = getObjProperty($data, 'end_date', 'is_numeric', -1);

    // top end date should be infinite
    $this->time_high = ($this->time_high < 30) ? $this->time_high : -1;

    // budgets
    $budget_range = getObjProperty($data, 'budget_range', null, '-1,-1');
    $budget_range = explode(',', $budget_range);

    $this->amount_low = getObjProperty($budget_range, 0, 'is_numeric', -1);
    $this->amount_high = getObjProperty($budget_range, 1, 'is_numeric', -1);

    // top end of budget range should be infinite
    $this->amount_high = ($this->amount_high < 500) ? $this->amount_high : -1;

    // ignore totals for now
    $this->total_low = -1;
    $this->total_high = -1;

    // ignore number of entries for now
    $this->entries_low = -1;
    $this->entries_high = -1;

    // run a 'fix' just in case
    $this->fixVars();

    return true;
  }

  /**
   * update display order
   *
   * The display order fields for all filter objects that have the same
   * user_id will be updated so that the currently selected filter
   * object has the lowest display_order value.
   */
  public function updateDisplayOrder()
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
  public function compactDisplayOrder()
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
  public function getSortOrder()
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
   * get SQL ORDER BY
   *
   * Returns a string suitable for an SQL statement's ORDER BY, but does
   * not include the ORDER BY keywords.  This is specific to the
   * SystemProject object
   *
   * Sort ASC if upper case, and DESC if lower case
   *
   * @returns mixed string or bool(false) if no sort order
   */
  public function getSQLOrder()
  {
    $sort_orders = $this->validateSortOrder();
    if ($sort_orders === false)
    {
      return false;
    }

    $sort_array = array();
    foreach ($sort_orders as $order)
    {
      $lc_order = strtolower($order);
      $direction = ($order === $lc_order);

      // remapping
      switch ($lc_order)
      {
        case 'time' : $lc_order = 'date'; $direction = !$direction; break;
      }

      $direction = ($direction) ? 'DESC' : 'ASC';
      $sort_array[] = "project_$lc_order $direction";
    }

    return implode(',', $sort_array);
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
  public function updateSortOrder($first_field = null)
  {
    // check valid first field
    $first_field_lower = strtolower($first_field);
    switch ($first_field_lower)
    {
      case 'type' :
      case 'modified' :
      case 'time' :
      case 'amount' :
      case 'total' :
      case 'entries' :
        $first_field = ($first_field === $first_field_lower) ? $first_field : strtoupper($first_field);
        break;
      default :
      {
        // invalid sort order
        return $this->sort_order;
      }

    }

    // remove existing item from list
    $order = str_ireplace($first_field, '', $this->sort_order);

    // prepend to list
    $order = "$first_field|$order";

    // fix pipes
    $order = preg_replace('/\|+/', '|', $order);
    $order = preg_replace('/\|$/', '', $order);

    // write back into object before returning
    $this->sort_order = $order;
    return $this->sort_order;
  }

  public function validateChild()
  {
    $valid = true;

    if ($this->validateSortOrder() === false)
    {
      $valid = false;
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

    if ($this->invalidPosVal(array('modified_low', 'modified_high')))
    {
      $value = false;
    }

    // time is always valid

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
   * validate sort order
   *
   * Return false if invalid order elements, or sort order if all sort
   * order elements are valid.
   *
   * @return mixed
   */
  protected function validateSortOrder()
  {
    // valid sort orders:
    // - type
    // - time (time left)
    // - amount (prize or price)
    // - total (prize or price)
    // - entries
    $sort_orders = $this->getSortOrder();
    foreach ($sort_orders as $order)
    {
      switch (strtolower($order))
      {
        case 'type' :
        case 'modified' :
        case 'time' :
        case 'amount' :
        case 'total' :
        case 'entries' :
          break;
        default :
        {
          // invalid sort order
          return false;
        }

      }

    }

    return $sort_orders;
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
      foreach ($value as $val)
      {
        if ($this->{__FUNCTION__}($this->$val))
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
      foreach ($value as $val)
      {
        if ($this->{__FUNCTION__}($this->$val))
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

  /**
   * fix member variables before save
   *
   * Fix as many member variables as possible before save so that the
   * object can validate properly.  Mostly does things like force flags
   * to 0|1.
   */
  public function fixVars()
  {
    $fixed_sort_order = $this->validateSortOrder();
    $this->sort_order = ($fixed_sort_order !== false) ? implode('|', $fixed_sort_order) : '';

    $this->fixFlag(array('view_notification', 'view_email', 'view_rss'));
    $this->fixFlag(array('show_fr', 'show_dc', 'show_ic', 'show_vc', 'show_sc'));

    // global status mask currently only goes up to 2^5
    $this->global_status_mask &= 64 - 1;

    // time is always valid

    $this->fixPosVal(array(
      'modified_low', 'modified_high',
      'amount_low', 'amount_high',
      'total_low', 'total_high',
      'entries_low', 'entries_high',
    ));
  }

  /**
   * force flags to 0|1
   *
   * Return 0|1 if $value is not an array, else return null.
   *
   * @param mixed value (value|array of member value names)
   * @return integer 0|1 or null
   */
  protected function fixFlag($value)
  {
    // array handler
    if (is_array($value))
    {
      foreach ($value as $val)
      {
        $this->$val = $this->{__FUNCTION__}($this->$val);
      }

      return null;
    }

    // function core
    return $value ? 1 : 0;
  }

  /**
   * force to positive values or -1
   *
   * Return positive value (or -1) if $value is not an array, else return null.
   *
   * @param mixed value (value|array of member value names)
   * @return integer -1 or positive integer or null
   */
  protected function fixPosVal($value)
  {
    // array handler
    if (is_array($value))
    {
      foreach ($value as $val)
      {
        $this->$val = $this->{__FUNCTION__}($this->$val);
      }

      return null;
    }

    // function core
    if (!is_numeric($value))
    {
      return -1;
    }

    return ($value < 0) ? -1 : $value;
  }

}