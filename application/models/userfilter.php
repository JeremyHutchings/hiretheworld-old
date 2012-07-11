<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the filters model
 *
 * This class manages the table of filters.
 *
 * @package Application
 * @subpackage Models
 */
class UserFilter extends BaseModel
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
  var $global_status_mask;
  /** @var integer */
  var $modified_low;
  /** @var integer */
  var $modified_high;
  /** @var string - json object */
  var $subcategory_list_contest;
  /** @var string - json object */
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

  // current category for autofilters
  var $_auto_type;
  var $_auto_category;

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
    $ci->load->helper('encoding');
  }

  /**
   * fix vars before save
   *
   * @return boolean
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
  public static function getStatusGroup($name = null)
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
   * is project_status in the named status group?
   *
   * Calls getStatusGroup to get the (aggregate) status group.  Also
   * return true for the identity status.  This is most useful for
   * 'unset'.  i.e. if $name == 'unset', and $status == 0, return true.
   *
   * @param string
   * @param int
   * @return boolean
   */
  public function inStatusGroup($name = null, $status = null)
  {
    $status = is_null($status) ? $this->global_status_mask : $status;
    $group = self::getStatusGroup($name);
    return (($status === $group) || (bool)($status & $group));
  }

  /**
   * read user filter
   *
   * Load the user filter with name $filter_name.  If the filter name
   * does not exist, try loading the filter name from the default
   * filters.
   *
   * @param string $user_name
   * @param string $filter_name
   */
  public function readUserFilter($user_name = null, $filter_name = null)
  {
    if (is_null($filter_name) || preg_match('/#\/\?/', $filter_name))
    {
      $this->defaultFilter($user_name);
      return;
    }

    $ci = &get_instance();
    $tempUser = $ci->load->model_temp('HTW_User', true);
    if ($tempUser->read(array('user_name' => $user_name)))
    {
      $filter_name = html_entity_decode($filter_name);
      if ($this->read(array('user_id' => $tempUser->id, 'name' => $filter_name)))
      {
        // successful load of a named user filter, so don't fall through
        // to load a default filter
        return;
      }

    }

    // last try: maybe the filter name is the same as a default filter?
    $this->defaultFilter($filter_name);
  }

  /**
   * automatically create a filter based on category/subcategory
   *
   * Recognizes Contest and Freelance categories and subcategories with
   * the following prefix format:
   * - C: contest categories
   *   - c: contest subcategories
   * - F: freelance categories
   *   - f: freelance subcategories
   *
   * @return boolean true if automatic filter was applied
   */
  private function autoFilter($name)
  {
    if (preg_match('/(\w)(\d+)/', $name, $matches))
    {
      $ci = &get_instance();
      $tempCategory = $ci->load->model_temp('Category', true);

      $type = $matches[1];
      $number = (int)$matches[2];

      switch ($type)
      {
        case 'C' :
        {
          if ($tempCategory->read(array('id' => $number, 'fr_ready' => 0)))
          {
            $this->name = $tempCategory->name;
            $this->global_status_mask = self::getStatusGroup('OPEN');
            $this->subcategory_list_contest = json_encode(array($tempCategory->type => array($number => $number)));

            return true;
          }

        };
        break;
        case 'c' :
        {
          $tempSubcategory = $ci->load->model_temp('ProjectType', true);
          if ($tempSubcategory->read($number))
          {
            if ($tempCategory->read(array('id' => $tempSubcategory->category_id, 'fr_ready' => 0)))
            {
              $this->name = $tempCategory->name . ' - ' . $tempSubcategory->name;
              $this->global_status_mask = self::getStatusGroup('OPEN');
              $this->subcategory_list_contest = json_encode(array($tempCategory->type => array($tempCategory->id => array($number => $number))));

              return true;
            }

          }

        };
        break;
        case 'F' :
        {
          if ($tempCategory->read(array('id' => $number, 'fr_ready' => 1)))
          {
            $this->name = $tempCategory->name;
            $this->global_status_mask = self::getStatusGroup('OPEN');

            $this->_auto_type = 'f';
            $this->_auto_category = $number;

            return true;
          }

        };
        break;
        case 'f' :
        {
          $tempSubcategory = $ci->load->model_temp('SubCategory', true);
          if ($tempSubcategory->read(array('id' => $number, 'fr_ready' => 1)))
          {
            if ($tempCategory->read(array('id' => $tempSubcategory->category_id, 'fr_ready' => 1)))
            {
              $this->name = $tempCategory->name . ' - ' . $tempSubcategory->name;
              $this->global_status_mask = self::getStatusGroup('OPEN');

              $this->_auto_type = 'f';
              $this->_auto_category = $tempSubcategory->category_id;

              return true;
            }

          }

        };
        break;

        // add autofilter for default show closed jobs from mkthome4 browse by category links
        // note: does not need subcategories
        case 'M' :
        {
          if ($tempCategory->read(array('id' => $number, 'fr_ready' => 1)))
          {
            $this->name = $tempCategory->name;
            $this->global_status_mask = self::getStatusGroup('OPEN') | self::getStatusGroup('CLOSE');
            $this->subcategory_list_freelance = json_encode(array($number => $number));

            return true;
          }

        };
        break;
      }

    }

    return false;
  }

  /**
   * load default filter settings
   *
   * Default filters can be embedded inside longer strings.  In that
   * case, the default filter name will be enclosed inside parentheses.
   *
   * @param string name of default setting
   */
  public function defaultFilter($name = null)
  {
    // check for an embedded filter
    $name = html_entity_decode($name);
    if (preg_match('/\((.+)\)/', $name, $matches))
    {
      $name = $matches[1];
    }

    // load default setting
    $this->name               = "ALL";
    $this->display_order      = 0;
    $this->sort_order         = "time|amount|total|entries|type";
    $this->global_status_mask = self::getStatusGroup('OPEN') | self::getStatusGroup('CLOSE');
    $this->modified_low       = -1;
    $this->modified_high      = -1;
    $this->subcategory_list_contest   = '';
    $this->subcategory_list_freelance = '';
    $this->time_low           = -1;
    $this->time_high          = -1;
    $this->amount_low         = -1;
    $this->amount_high        = -1;
    $this->total_low          = -1;
    $this->total_high         = -1;
    $this->entries_low        = -1;
    $this->entries_high       = -1;

    // load specified setting
    switch ($name)
    {
      case "ALL" :
        break;
      case "DESIGN" :
      {
        $this->name = $name;
        $this->global_status_mask = self::getStatusGroup('OPEN');

        $type = Category::$_TYPES['dt_project'];
        $this->subcategory_list_contest = json_encode(array($type => $type));
      };
      break;
      case "ALL-DESIGN" :
      {
        $this->name = $name;
        $this->global_status_mask = self::getStatusGroup('OPEN') | self::getStatusGroup('CLOSE');

        $type = Category::$_TYPES['dt_project'];
        $this->subcategory_list_contest = json_encode(array($type => $type));
      };
      break;
      case "IDEA" :
      {
        $this->name = $name;
        $this->global_status_mask = self::getStatusGroup('OPEN');

        $type = Category::$_TYPES['idea_contest'];
        $this->subcategory_list_contest = json_encode(array($type => $type));
      };
      break;
      case "VIDEO" :
      {
        $this->name = $name;
        $this->global_status_mask = self::getStatusGroup('OPEN');

        $type = Category::$_TYPES['video_contest'];
        $this->subcategory_list_contest = json_encode(array($type => $type));
      };
      break;
      case "CONTESTS" :
      {
        $this->name = $name;
        $this->global_status_mask = self::getStatusGroup('OPEN');

        $type = 0;
        $this->subcategory_list_contest = json_encode(array($type => $type));
      };
      break;
      case "FREELANCE" :
      {
        $this->name = $name;
        $this->global_status_mask = self::getStatusGroup('OPEN');

        $type = 0;
        $this->subcategory_list_freelance = json_encode(array($type => $type));
      };
      break;
      case "OPEN" :
      case "CLOSE" :
      {
        $this->name = $name;
        $this->global_status_mask = self::getStatusGroup($name);
      };
      break;
      default :
      {
        // try creating an automatic filter
        if (!$this->autoFilter($name))
        {
          // default is currently the same as all
          $this->name = "DEFAULT";
        }

      }

    }

  }

  /**
   * helper function for populateFromJSON - handles contests
   *
   * Parse the contents of a category list.  Also validate category and
   * subcategory ids.  Don't include invalid ids.
   *
   * Return a json encoded string that can be stored in the database.
   *
   * @param mixed array|object
   * @return array
   */
  private function validateContestCategories($data)
  {
    if (($data === false) || (!count($data)))
    {
      return '';
    }

    // Casting to object works because numerical keys inside $data are
    // really strings.  It won't work if the keys were typed as
    // integers.
    $data = (object)$data;

    // check to see if 'all' has been checked
    if (array_key_exists(0, (array)$data))
    {
      return json_encode((object)array(0 => 0));
    }

    // we'll be validating against the category list
    $ci = &get_instance();
    $tempCategory = $ci->load->model_temp('Category', true);

    // store the validated array in $newData
    $newData = new stdClass();

    foreach ($data as $job_type => $categories)
    {
      // validate job (contest) types
      switch ($job_type)
      {
        case Category::$_TYPES['dt_project'] :
        case Category::$_TYPES['idea_contest'] :
        case Category::$_TYPES['video_contest'] :
          break;
        default :
          continue 2; // invalid type, so go to next foreach
      }

      if (is_numeric($categories))
      {
        // all categories within this job type
        $newData->$job_type = $job_type;
      }
      else
      {
        $allCategories = extract_subelements_from_array($tempCategory->all($job_type), 'id');

        // selected categories within this job type
        $newData->$job_type = new stdClass();
        foreach ($categories as $category_id => $subcategories)
        {
          // invalid category?
          if (!in_array($category_id, $allCategories))
          {
            continue;
          }

          if (is_numeric($subcategories))
          {
            // all subcategories within this category
            $newData->$job_type->$category_id = $category_id;
          }
          else
          {
            $tempCategory->read($category_id);
            $allSubcategories = extract_subelements_from_array($tempCategory->projectTypes(), 'id');

            // selected subcategories within this category
            $newData->$job_type->$category_id = new stdClass();
            foreach ($subcategories as $subcategory_id => $subcategory_value)
            {
              if (in_array($subcategory_id, $allSubcategories))
              {
                $newData->$job_type->$category_id->$subcategory_id = $subcategory_id;
              }

            }

          }

        }

      }

    }

    return json_encode($newData);
  }

  /**
   * helper function for populateFromJSON - handles freelance
   *
   * Parse the contents of a category list.  Also validate category and
   * subcategory ids.  Don't include invalid ids.
   *
   * Return a json encoded string that can be stored in the database.
   *
   * @param mixed array|object
   * @return array
   */
  private function validateFreelanceCategories($data)
  {
    if (($data === false) || (!count($data)))
    {
      return '';
    }

    // Casting to object works because numerical keys inside $data are
    // really strings.  It won't work if the keys were typed as
    // integers.
    $data = (object)$data;

    // check to see if 'all' has been checked
    if (array_key_exists(0, (array)$data))
    {
      return json_encode((object)array(0 => 0));
    }

    // we'll be validating against the category list
    $ci = &get_instance();
    $tempCategory = $ci->load->model_temp('Category', true);

    // store the validated array in $newData
    $newData = new stdClass();

    $allCategories = extract_subelements_from_array($tempCategory->all(category::$_TYPES['category'], true), 'id');

    // selected categories within this job type
    foreach ($data as $category_id => $subcategories)
    {
      // invalid category?
      if (!in_array($category_id, $allCategories))
      {
        continue;
      }

      if (is_numeric($subcategories))
      {
        // all subcategories within this category
        $newData->$category_id = $category_id;
      }
      else
      {
        $tempCategory->read($category_id);
        $allSubcategories = extract_subelements_from_array($tempCategory->subCategories(true), 'id');

        // selected subcategories within this category
        $newData->$category_id = new stdClass();
        foreach ($subcategories as $subcategory_id => $subcategory_value)
        {
          if (in_array($subcategory_id, $allSubcategories))
          {
            $newData->$category_id->$subcategory_id = $subcategory_id;
          }

        }

      }

    }

    return json_encode($newData);
  }

  /**
   * populate from json data
   *
   * Populate this object from json $data.  If $data is a string, run it
   * through json_decode to get an object.  Clear the object only if
   * $data is not invalid or empty.
   *
   * Return true if successful parse.
   *
   * @param mixed string|array|object
   * @return boolean
   */
  public function populateFromJSON($data)
  {
    // convert $data into an object
    if (is_string($data))
    {
      $data = json_decode($data);
    }
    elseif (is_array($data))
    {
      $data = (object)$data;
    }

    if ((!is_object($data)) || (!count((array)$data)))
    {
      return false;
    }

    $this->clear();
    $this->defaultFilter();

    // status: 1=open; 2=close
    $property = getObjProperty($data, 'status', 'is_array', array());
    if (count($property) == 0)
    {
      // display all open jobs by default (even if no status is
      // specified)
      $this->global_status_mask |= self::getStatusGroup();
    }
    else
    {
      $this->global_status_mask = 0;
      foreach ($property as $key => $value)
      {
        // we want all the specified status groups, so make sure to '|='
        $this->global_status_mask |= self::getStatusGroup($value);
      }

    }

    // contest categories
    $property = getObjProperty($data, 'contest_category', 'is_object|is_array');
    $this->subcategory_list_contest = $this->validateContestCategories($property);

    // freelance categories
    $property = getObjProperty($data, 'job_category', 'is_object|is_array');
    $this->subcategory_list_freelance = $this->validateFreelanceCategories($property);

    // modified
    $this->modified_low = -1;
    $this->modified_high = getObjProperty($data, 'posted_since', 'is_numeric', -1);

    // modified in seconds; top should be infinite
    $this->modified_high = ($this->modified_high < 30) ? $this->modified_high * 60 * 60 * 24 : -1;

    // times
    $this->time_low = -1;
    $this->time_high = getObjProperty($data, 'end_date', 'is_numeric', -1);

    // end date in seconds; top should be infinite
    $this->time_high = ($this->time_high < 30) ? $this->time_high * 60 * 60 * 24 : -1;

    // budgets
    $budget_range = getObjProperty($data, 'budget_range', null, '-1, -1');
    $budget_range = preg_split('/\s*,\s*/', $budget_range);

    $this->amount_low = getObjProperty($budget_range, 0, 'is_numeric', -1);
    $this->amount_high = getObjProperty($budget_range, 1, 'is_numeric', -1);

    // bottom end of budget range should be 0
    $this->amount_low = ($this->amount_low > 150) ? $this->amount_low : -1;
    // top end of budget range should be infinite
    $this->amount_high = ($this->amount_high < 5000) ? $this->amount_high : -1;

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
   * Generates a list of contest categories and subcategories with the
   * check state set to false.
   *
   * object format:
   * key_id => label   = string
   *           state   = boolean
   *           sublist = array of objects
   *
   * @param object output of category->all
   * @return array of objects
   */
  private function getContestStatesCategories($categories)
  {
    $data = array();
    foreach ($categories as $category)
    {
      $ci = &get_instance();
      $tempCategory = $ci->load->model_temp('Category', true);

      $tempCategory->read($category->id);
      $subdata = $tempCategory->projectTypes();

      $subcategories = array();
      foreach ($subdata as $subcategory)
      {
        $subcategories[$subcategory->id] = (object)array(
          'label' => _htmltransform($subcategory->name),
          'state' => false,
          'description' => $subcategory->description
        );
      }

      $data[$category->id] = (object)array(
        'label' => _htmltransform($category->name),
        'state' => false,
        'subcategories' => $subcategories
      );
    }

    return $data;
  }

  /**
   * generates a list of contests with the check state of each category
   *
   * object format:
   * key_id => label   = string
   *           state   = boolean
   *           sublist = array of objects
   *
   * @return array of objects
   */
  public function getContestStates()
  {
    $ci = &get_instance();
    $tempCategory = $ci->load->model_temp('Category', true);

    $data = array();

    // populate the 'all' element
    $data[0] = (object)array(
      'label' => "All Contests",
      'state' => false,
      'subcategories' => array()
    );

    $data[Category::$_TYPES['dt_project']] = (object)array(
      'label' => "Design Contests",
      'state' => false,
      'subcategories' => $this->getContestStatesCategories($tempCategory->all(category::$_TYPES['dt_project']))
    );

    /* $data[Category::$_TYPES['video_contest']] = (object)array(
      'label' => "Video Contests",
      'state' => false,
      'subcategories' => array()
    );

       $data[Category::$_TYPES['idea_contest']] = (object)array(
      'label' => "Idea Contests",
      'state' => false,
      'subcategories' => $this->getContestStatesCategories($tempCategory->all(category::$_TYPES['idea_contest']))
    ); */

    // populate check state
    $contest_types = json_decode($this->subcategory_list_contest, true);
    if (!is_array($contest_types))
    {
      // if no freelance jobs are selected as well, we want all contests
      // and all freelance jobs
      if ($this->subcategory_list_freelance == '')
      {
        $data[0]->state = true;
      }

      return $data;
    }

    // handle contest types
    foreach ($contest_types as $contest_type => $categories)
    {
      // don't create new $data elements because any new elements will
      // not be in the database
      if (!array_key_exists($contest_type, $data))
      {
        continue;
      }

      // populate $data[$contest_type]
      if (!is_array($categories))
      {
        $data[$contest_type]->state = true;
        continue;
      }

      // handle categories
      foreach ($categories as $category_id => $subcategories)
      {
        if (!is_array($subcategories))
        {
          $data[$contest_type]->subcategories[$category_id]->state = true;
          continue;
        }

        // handle subcategories
        foreach ($subcategories as $subcategory_id => $subcategory_value)
        {
          $data[$contest_type]->subcategories[$category_id]->subcategories[$subcategory_id]->state = true;
        }

      }

    }

    return $data;
  }

  /**
   * generates a list of jobs with the check state of each category
   *
   * object format:
   * key_id => label   = string
   *           state   = boolean
   *           sublist = array of objects
   *
   * @return array of objects
   */
  public function getFreelanceStates()
  {
    $ci = &get_instance();
    $tempCategory = $ci->load->model_temp('Category', true);

    $data = array();

    // populate the 'all' element
    $data[0] = (object)array(
      'label' => "All Projects",
      'state' => false,
      'subcategories' => array()
    );

    // populate from list of freelance categories
    $categories = $tempCategory->all(category::$_TYPES['category'], true);
    foreach ($categories as $category)
    {
      // handle subcategories
      $tempCategory->read($category->id);
      //$subdata = $tempCategory->subCategories(true);
      $subdata = array();

      $subcategories = array();
      foreach ($subdata as $subcategory)
      {
        $subcategories[$subcategory->id] = (object)array(
          'label' => _htmltransform($subcategory->name),
          'state' => false
        );
      }

      $data[$category->id] = (object)array(
        'label' => _htmltransform($category->name),
        'state' => false,
        'subcategories' => $subcategories
      );
    }

    // populate check state
    $categories = json_decode($this->subcategory_list_freelance, true);
    if (!is_array($categories))
    {
      // if no contest jobs are selected as well, we want all contests
      // and all freelance jobs
      if ($this->subcategory_list_contest == '')
      {
        $data[0]->state = true;
      }

      return $data;
    }

    // handle categories
    foreach ($categories as $category_id => $subcategories)
    {
      // don't create new $data elements because any new elements will
      // not be in the database
      if (!array_key_exists($category_id, $data))
      {
        continue;
      }

      // populate $data[$category_id]
      if (!is_array($subcategories))
      {
        $data[$category_id]->state = true;
        continue;
      }

      // handle subcategories
      foreach ($subcategories as $subcategory_id => $subcategory_value)
      {
        $data[$category_id]->subcategories[$subcategory_id]->state = true;
      }

    }

    return $data;
  }

  /**
   * get list of project types matched in this filter
   *
   * If both subcategory_list_contest and subcategory_list_freelance are
   * blank, we return the empty array so that the caller can detect that
   * and skip an 'IN' query condition.
   *
   * @return array
   */
  public function getJobTypes()
  {
    $list = array();

    // map project model types to category types
    // - mapping found in config[sites] in config.php
    //  'designtourney'   => 2,
    //  'freelance'       => 3,
    //  'idea_contests'   => 4,
    //  'viral_contests'  => 5,
    $project_types = array(
      2 => 3, // design contest
      3 => 1, // freelance
      4 => 8, // idea contest
      5 => 9, // video contests
    );

    // contest
    if ($this->subcategory_list_contest)
    {
      $contest_types = json_decode($this->subcategory_list_contest, true);
      if (isset($contest_types[0]))
      {
        // all contests
        $list = array(2, 4, 5);
      }
      elseif (is_array($contest_types))
      {
        // individual contests
        foreach ($contest_types as $contest_type => $categories)
        {
          $key = array_search($contest_type, $project_types);
          if ($key)
          {
            $list[] = $key;
          }

        }

      }

    }

    // freelance
    if ($this->subcategory_list_freelance)
    {
      $list[] = 3;
    }

    return $list;
  }

  /**
   * get list of all contest subcategories matched in this filter
   *
   * @return array
   */
  public function getContestSubcategories()
  {
    $contest_types = json_decode($this->subcategory_list_contest, true);
    if (!is_array($contest_types))
    {
      // force blank to all if there's nothing in freelance either
      if ($this->subcategory_list_freelance != '')
      {
        return array();
      }

      $contest_types = array(0);
    }

    $ci = &get_instance();
    $tempCategory = $ci->load->model_temp('Category', true);

    if (isset($contest_types[0]))
    {
      // want all types
      $contest_types = array();
      $contest_types[category::$_TYPES['dt_project']]    = category::$_TYPES['dt_project'];
      $contest_types[category::$_TYPES['video_contest']] = category::$_TYPES['video_contest'];
      $contest_types[category::$_TYPES['idea_contest']]  = category::$_TYPES['idea_contest'];
    }

    $list = array();
    foreach ($contest_types as $contest_type => $categories)
    {
      if (!is_array($categories))
      {
        // want all categories
        $categories = array();
        $data = $tempCategory->all($contest_type);
        foreach ($data as $category)
        {
          $categories[$category->id] = $category->id;
        }

      }

      // handle categories
      foreach ($categories as $category_id => $subcategories)
      {
        if (!is_array($subcategories))
        {
          // want all subcategories
          $tempCategory->read($category_id);
          $allSubcategories = $tempCategory->projectTypes();

          $subcategories = array();
          foreach ($allSubcategories as $subcategory)
          {
            $list[] = $subcategory->id;
          }

          continue;
        }

        // handle individual subcategories
        foreach ($subcategories as $subcategory_id => $subcategory_value)
        {
          $list[] = $subcategory_id;
        }

      }

    }

    return $list;
  }

  /**
   * get list of all job subcategories matched in this filter
   *
   * @return array
   */
  public function getFreelanceSubcategories()
  {
    $categories = json_decode($this->subcategory_list_freelance, true);
    if (!is_array($categories))
    {
      // force blank to all if there's nothing in contests either
      if ($this->subcategory_list_contest != '')
      {
        return array();
      }

      $categories = array(0);
    }

    $ci = &get_instance();
    $tempCategory = $ci->load->model_temp('Category', true);

    if (isset($categories[0]))
    {
      // want all categories
      $categories = array();
      $allCategories = $tempCategory->all(category::$_TYPES['category'], true);
      foreach ($allCategories as $category)
      {
        $categories[$category->id] = $category->id;
      }

    }

    // handle categories
    $list = array();
    foreach ($categories as $category_id => $subcategories)
    {
      if (!is_array($subcategories))
      {
        // handle subcategories
        $tempCategory->read($category_id);
        //$subdata = $tempCategory->subCategories(true);
        $subdata = array();

        foreach ($subdata as $subcategory)
        {
          $list[] = $subcategory->id;
        }

        continue;
      }

      // handle individual subcategories
      foreach ($subcategories as $subcategory_id => $subcategory_value)
      {
        $list[] = $subcategory_id;
      }

    }

    return $list;
  }

  /**
   * breadcrumb helper
   *
   * Create an array of objects that holds information necessary to
   * create a breadcrumb trail.
   *
   * Each object in the return array has the following members:
   * - text - text to display
   * - auto - automatic category parameter that can be used in a url
   *
   * The type of job and subcategory id are available from the projects
   * table.
   *
   * @param int - type of job
   * @param int - subcategory id of job
   * @return array
   */
  public static function subcategoryBreadcrumbs($type, $subcategory_id)
  {
    $ci = &get_instance();
    $sites = $ci->config->item('sites');

    $data = array();

    // - mapping found in config[sites] in config.php
    //  'designtourney'   => 2,
    //  'freelance'       => 3,
    //  'idea_contests'   => 4,
    //  'viral_contests'  => 5,
    switch ($type)
    {
      case $sites->designtourney :
      case $sites->idea_contests :
      {
        $data[] = (object)array(
          'text' => 'Contest',
          'auto' => 'All-Contests~(CONTESTS)',
          'url' => 'contest'
        );

        $type_data = new stdClass();
        switch ($type)
        {
          case $sites->designtourney :
            $type_data = (object)array(
              'text' => 'Design Contests',
              'auto' => 'Design-Contests~(DESIGN)',
              'url' => 'DESIGN'
            );
            break;
          case $sites->idea_contests :
            $type_data = (object)array(
              'text' => 'Idea Contests',
              'auto' => 'Idea-Contests~(IDEA)',
              'url' => ''
            );
            break;
        }
        $data[] = $type_data;

        $tempCategory = $ci->load->model_temp('Category', true);
        $tempSubcategory = $ci->load->model_temp('ProjectType', true);

        if ($tempSubcategory->read(array('id' => $subcategory_id)))
        {
          if ($tempCategory->read(array('id' => $tempSubcategory->category_id, 'fr_ready' => 0)))
          {
            $data[] = (object)array(
              'text' => $tempSubcategory->_html->name,
              'auto' => url_title("{$tempSubcategory->name} {$type_data->text}") . "~(c{$tempSubcategory->id})",
              'url' => 'contest-'.$tempSubcategory->type_url
            );

          }

        }

      };
      break;
      case $sites->viral_contests :
      {
        $data[] = (object)array(
          'text' => 'Contest',
          'auto' => 'All-Contests~(CONTESTS)',
          'url' => ''
        );

        $data[] = (object)array(
          'text' => 'Video Contests',
          'auto' => 'Video-Contests~(VIDEO)',
          'url' => ''
        );
      };
      break;
      case $sites->freelance :
      {
        $data[] = (object)array(
          'text' => 'Projects',
          'auto' => 'Freelance-Jobs~(FREELANCE)',
          'url' => 'FREELANCE'
        );

        $tempCategory = $ci->load->model_temp('Category', true);

        if ( $tempCategory->read($subcategory_id) )
        {
          $data[] = (object)array(
            'text' => $tempCategory->_html->name,
            'auto' => url_title($tempCategory->name) . "~(F{$tempCategory->id})",
            'url' => $tempCategory->category_url
          );

        }


      };
      break;
    }

    return $data;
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
    $this->db->set('display_order', 'display_order + 1', false);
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
        case 'time' :
          $lc_order = 'tsdiff';
          $direction = !$direction;
          break;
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

  /**
   * delete filter
   *
   * Delete filter owned by $user_id by $id.  Return true if delete
   * succeeded.
   *
   * When a user filter is deleted, also delete any subscriptions that
   * rely on that filter.
   *
   * @return boolean
   */
  public function delete($user_id, $id)
  {
    $this->read($id);
    if ($this->user_id == $user_id)
    {
      $status = parent::delete();
      if ($status)
      {
        $ci = & get_instance();
        $ci->load->model_only('Subscription');

        Subscription::removeAll(get_class(), true, $id);
      }

      return $status;
    }

    return false;
  }

  /**
   * rename filter
   *
   * Rename filter owned by $user_id.  If $new_name is blank, then
   * delete the filter.  Return true if rename (or delete) succeeded.
   *
   * Succeed, but don't do anything if the new name is the same as the
   * existing name.
   *
   * @return boolean
   */
  public function rename($user_id, $id, $new_name)
  {
    $new_name = trim($new_name);

    $this->read($id);
    if ($this->user_id == $user_id)
    {
      if ($new_name === '')
      {
        return $this->delete($user_id, $id);
      }
      elseif ($this->name != $new_name)
      {
        $this->name = $new_name;
        return $this->save();
      }
      else
      {
        // new name is the same as the existing name
        return true;
      }

    }

    return false;
  }

  /**
   * see superclass documentation
   */
  public function subscriptionIdentifyClass($messageType, $options = null)
  {
    if (!$this->exists())
    {
      return parent::subscriptionIdentifyClass($messageType, $options);
    }

    $reason = '';
    switch ($messageType)
    {
    case 50004:
      $reason = 'new jobs/projects';
      break;
    default: $reason = 'jobs/projects';
    }

    $ci = &get_instance();
    $user = $ci->load->model_temp('HTW_User', true);
    $user->read($this->user_id);

    $username = rawurlencode($user->user_name);
    $filtername = rawurlencode($this->name);

    $options = (is_object($options)) ? $options : new stdClass;
    if (property_exists($options, 'show_reason'))
    {
      return "$reason filtered by \"<a href=\"" . site_url('browsePeople/userfilter-'.$username.'-'.$filtername) . "\">{$this->_html->name}</a>\"";
    }
    elseif (property_exists($options, 'show_name'))
    {
      return $this->_html->name;
    }
    else
    {
      return "\"<a href=\"" . site_url('browsePeople/userfilter-'.$username.'-'.$filtername) . "\">{$this->_html->name}</a>\"";
    }

  }

  /**
   * see superclass documentation
   *
   * Read filter with id $objectKey and apply it to all log entries with
   * $messageType and modified date >= $lastProcessed (and successor is
   * not null).
   */
  public function logMessageList($messageType, $lastProcessed = null, $options = null)
  {
    if (!$this->exists())
    {
      return array();
    }

    $ci = &get_instance();
    $systemProject = $ci->load->model_temp('SystemProject', true);

    $systemProject->createJobFilterQuery($this);

    // add additional db calls to join to system_log table
    $ci->db->select('system_log.*');
    $ci->db->join('system_log', "{$systemProject->_table}.{$systemProject->_pk} = system_log.object_key");
    $ci->db->where('message_type', $messageType);

    if (!is_null($lastProcessed))
    {
      $ci->db->where('modified >=', $lastProcessed);
    }

    $ci->db->where('successor', null);
    return $ci->db->get()->result();
  }

  /**
   * validateChild
   *
   * @access public
   * @return void
   */
  public function validateChild()
  {
    $valid = true;

    if (empty($this->user_id))
    {
      $valid = false;
    }

    $length = strlen($this->name);
    if (($length <= 0) || ($length > 60) || preg_match('/#\/\?/', $this->name))
    {
      $valid = false;
    }

    if ($this->validateSortOrder() === false)
    {
      $valid = false;
    }

    // global status mask currently only goes up to 2^5
    if ($this->global_status_mask >= 32)
    {
      // 2^[1..4] < 2^5
      $valid = false;
    }

    if ($this->invalidPosVal(array('modified_low', 'modified_high')))
    {
      $valid = false;
    }

    // time is always valid

    if ($this->invalidPosVal(array('amount_low', 'amount_high')))
    {
      $valid = false;
    }
    if ($this->invalidPosVal(array('total_low', 'total_high')))
    {
      $valid = false;
    }
    if ($this->invalidPosVal(array('entries_low', 'entries_high')))
    {
      $valid = false;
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
    // filter name may only contain alphanumeric characters
    $this->name = empty($this->name) ? 'default custom filter' : $this->name;
    $this->name = preg_replace('/[#$%\/\?]/', '', $this->name);

    $fixed_sort_order = $this->validateSortOrder();
    $this->sort_order = ($fixed_sort_order !== false) ? implode('|', $fixed_sort_order) : '';

    // global status mask currently only goes up to 2^5
    $this->global_status_mask &= 32 - 1;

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
   * Return positive value (or -1) if $value is not an array, else
   * return null.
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
