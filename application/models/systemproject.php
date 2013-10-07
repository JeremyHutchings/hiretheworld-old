<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the system project model
 *
 * This class manages the table for projects.  This is a read-only class
 * with an empty[*] save function.  Data for the source table is updated
 * by the BaseProject class only.
 *
 * [*] The BaseProject model calls the save_project function which
 * passes the call up to parent::save.  The same happens with the delete
 * function with delete_project calling parent::save.
 *
 * The factory methods create instances of 'job' classes.  A 'job' is
 * a class that inherits from the BaseProject class.
 *
 * @package Application
 * @subpackage Models
 */
class SystemProject extends BaseModel
{
  // db attributes;
  /** @var integer projects id */
  var $project_id;
  /** @var integer */
  var $project_visible;
  /** @var integer */
  var $project_auth_required;
  /** @var integer */
  var $project_deleted;
  /** @var integer */
  var $project_featured;
  /** @var integer */
  var $project_rank;
  /** @var integer */
  var $project_display;
  /** @var integer */
  var $project_global_status;
  /** @var date */
  var $project_modified;
  /** @var date */
  var $project_tags_modified;
  /** @var integer */
  var $project_subcategory_id;
  /** @var integer */
  var $project_type;
  /** @var integer */
  var $project_subtype;
  /** @var integer */
  var $project_job_id;
  /** @var integer */
  var $project_owner_id;
  /** @var integer */
  var $project_freelancer_id;
  /** @var integer */
  var $project_parent_id;
  /** @var integer */
  var $project_status;
  /** @var string */
  var $project_name;
  /** @var date */
  var $project_date;
  /** @var integer */
  var $project_duration;
  /** @var integer */
  var $project_amount;
  /** @var integer */
  var $project_total;
  /** @var integer */
  var $project_entries;
  /** @var integer */
  var $project_fr_workload;
  /** @var integer */
  var $project_has_unverified_funds;
  /** @var integer */
  var $project_zoho_id;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;

  // classes associated with project type codes
  // - mapping found in config[sites] in config.php (below 10)
  static $_PROJECT_MODEL =
    array
    (
      // string --> id
      'designtourney'   => 2,
      'freelance'       => 3,
      'idea_contests'   => 4,
      'viral_contests'  => 5,

      'assignment'      => 101,
      'entry'           => 102,

      'portfolioset'    => 81,
      'portfolioitem'   => 82,
      'htw_user'        => 99,

      // id --> string
      2   => 'project',
      3   => 'job',
      4   => 'project',
      5   => 'vt_contest',

      101 => 'assignment',
      102 => 'entry',

      81  => 'portfolioset',
      82  => 'portfolioitem',
      99  => 'htw_user',
    );

  // display bitfield values
  static $_DISPLAY_OPTIONS =
    array
    (
      'unset'     => 0,  // undefined / unset - display normally
      'highlight' => 1,  // highlight entry
    );

  // global project status states (goes in project_global_status)
  // - job models should slot themsevles in one of the following states
  // - each state is a bit
  static $_GLOBAL_STATUS =
    array
    (
      'unset'   => 0,   // undefined / unset - should not be visible
      'draft'   => 1,   // draft - should not be visible
      'stage'   => 2,   // ready to start - not accepting entries
      'open'    => 4,   // started - accepting entries
      'close'   => 8,   // finished - not accepting entries
      'archive' => 16,  // lifecycle completed - should be frozen
    );

  /** @var array - message types (belongs to superclass project model) */
  static $_BASE_LOG_TYPES =
    array(
      1   => 'transition to draft',
      2   => 'transition to stage',
      4   => 'transition to open',
      8   => 'transition to close',
      16  => 'transition to archive',
    );

  /** constructor */
  public function __construct()
  {
    parent::__construct();
    $this->_table = 'projects';
    $this->_pk = 'project_id';
  }

  /**
   * get type id from string
   *
   * @param string
   * @return integer|false
   */
  public static function type_id($type)
  {
    if (is_numeric($type) && isset(self::$_PROJECT_MODEL[$type]))
    {
      return $type;
    }
    elseif ((!is_numeric($type)) && isset(self::$_PROJECT_MODEL[$type]))
    {
      return self::$_PROJECT_MODEL[$type];
    }

    // invalid type
    return false;
  }

  /**
   * get type name from string
   *
   * @param string
   * @return string|false
   */
  public static function type_name($type)
  {
    return (empty($type)) ? false : self::$_PROJECT_MODEL[$type];
  }

  /**
   * return the system project id of a ($type, $id) pair
   *
   * @param string|integer
   * @param integer
   * @return integer
   */
  public static function scache_project_id($type, $id)
  {
    return self::scache(__METHOD__, function($type, $id) {
      $type = SystemProject::type_id($type);

      $ci = &get_instance();
      $row = $ci->db
        ->select('project_id')
        ->where('project_type', $type)
        ->where('project_job_id', $id)
        ->get('projects')->row();

      return (empty($row)) ? null : $row->project_id;
    }, func_get_args());
  }

  /**
   * alternate version of read loads by project type and job id
   *
   * @param string|integer
   * @param integer
   * @return boolean
   */
  public function read_job($type, $id)
  {
    $conditions['project_type'] = $type;
    $conditions['project_job_id'] = $id;

    return $this->read($conditions);
  }

  /**
   * populate from BaseProject object
   *
   * $project is a BaseProject object.
   *
   * @param object
   * @return void
   */
  public function populate_project($project)
  {
    if (is_null($project))
    {
      return;
    }

    $fields = $this->fields();
    foreach ($fields as $field)
    {
      $project_field = '_' . $field;
      $this->$field = $project->$project_field;
    }

  }

  /**
   * create url
   *
   * Maps to helper functions: create(x)URL.
   *
   * @param integer|object
   * @return string
   */
  public function createURL($objInput = null)
  {
    // not tested
    return '';

    // get url for current object
    if (empty($objInput))
    {
      if ($this->exists())
      {
        return $this->createURL($this->project_factory());
      }

      return '';
    }
    // get url for record with $objInput as project id
    elseif (is_numeric($objInput))
    {
      $self = new self;
      $self->read($objInput);

      return $this->createURL($self);
    }

    // make sure that we have a valid project object
    if ((!$objInput->exists()) || (!$objInput instanceof SystemProject))
    {
      return '';
    }

    // switch to different create(x)URL functions according to the type
    // of object
    switch ($objInput->project_type)
    {
      case self::$_PROJECT_MODEL['designtourney']:
        return createProjectURL($objInput->project_job_id);
      case self::$_PROJECT_MODEL['freelance']:
        return createFreelanceJobURL($objInput->project_job_id);
      //case self::$_PROJECT_MODEL['assignment']:
      //  return ($objInput->project_job_id);
      case self::$_PROJECT_MODEL['entry']:
        return createEntryURL($objInput->project_job_id);
      case self::$_PROJECT_MODEL['portfolioset']:
        return createPortfolioURL($objInput->project_job_id);
      //case self::$_PROJECT_MODEL['portfolioitem']:
      //  return ($objInput->project_job_id);
      case self::$_PROJECT_MODEL['htw_user']:
        return createUserURL($objInput->project_job_id);
    }

    return '';
  }

  /**
   * disable save
   *
   * @return boolean false
   */
  public function save()
  {
    return false;
  }

  /**
   * Alternate save function should only be called by the BaseProject
   * model.  The exception is for models like candidate which need to
   * modify project information, but are not job models.
   *
   * Pass $project into populate_project first.  populate_project will
   * ignore a null argument.
   *
   * If $project is not null, but $project->_project_id is null, and
   * $force_update is true, we will retain a copy of the project id
   * before saving to force an update.
   *
   * @param object
   * @param bool
   * @return boolean
   */
  public function save_project($project = null, $force_update = false)
  {
    // store pre-save state for logging
    $global_status = (int)$this->project_global_status;

    // normal save activities
    $current_project_id = false;
    if ($force_update && (!is_null($this->{$this->_pk})))
    {
      $current_project_id = $this->{$this->_pk};
    }

    $this->populate_project($project);
    if ($force_update && $current_project_id)
    {
      $this->{$this->_pk} = $current_project_id;
    }

    $exists = $this->exists();
    $status = parent::save();
    if ($status)
    {
      // log record creation for all jobs that inherit from this class
      if (!$exists)
      {
        $this->logMessage(1);
      }

      // log global_status transition
      if ($global_status !== (int)$this->project_global_status)
      {
        switch ((int)$this->project_global_status)
        {
          case self::$_GLOBAL_STATUS['open'] :
            // succeed any 'open' message after posting a new message
            $logObj = $this->logClassMessage($this->project_global_status);
            $this->logSetClassSuccessor($logObj->id, $this->project_global_status);
            break;
        }

      }

    }

    return $status;
  }

  /**
   * performs a read-modify-save cycle
   *
   * Read from the table's primary key to load from the database, update
   * only the keys given in the update list, and then save.  Does not
   * change the value associated with a key if the key does not exist
   * in the update list.
   *
   * The update list may NOT modify the primary key.
   *
   * returns the result of the save
   *
   * @param read conditions
   * @param mixed (array|object) update list
   * @return boolean
   */
  protected function read_modify_save_project($conditions, $update_list)
  {
    if ($this->read($conditions))
    {
      if (is_array($update_list) || is_object($update_list))
      {
        foreach ($update_list as $key => $value)
        {
          if ($key !== $this->_pk)
          {
            $this->$key = $value;
          }

        }

        // force the project to update to make sure that the loaded row
        // does not get duplicated
        return $this->save_project(null, true);
      }

    }

    return false;
  }

  /**
   * disable delete
   *
   * @return boolean false
   */
  public function delete()
  {
    return false;
  }

  /**
   * Alternate delete function should only be called by the BaseProject
   * model.
   *
   * @return boolean
   */
  public function delete_project()
  {
    return parent::delete();
  }

  /**
   * Special function to update the number of entries for a job.  This
   * is because the job entry count is often changed outside of a job
   * model (and inside of an entry model).
   *
   * Returns the save status, or false on read error.
   *
   * @param integer type as defined in config
   * @param integer id - the job model's id (not the project model's id)
   * @param integer entries - update value
   * @return boolean
   */
  public static function update_job_entries($type, $id, $entries)
  {
    $temp = new self;
    return $temp->read_modify_save_project(
      array('project_type' => $type, 'project_job_id' => $id),
      array('project_entries' => $entries)
    );
  }

  /**
   * Currently always validates because this class doesn't store any
   * original data.  It also can't save.
   *
   * @param boolean returns true
   */
  public function validateChild()
  {
    return true;
  }

  /**
   * return a name string based on a project id
   *
   * This is static so that external code can get a reference.
   *
   * @param int
   * @return string
   */
  public static function project_object_name($id)
  {
    return "project_{$id}";
  }

  /**
   * return a name string based on job type and id
   *
   * This is static so that external code can get a reference.
   *
   * @param string
   * @param int
   * @return string
   */
  public static function job_object_name($type, $id)
  {
    return "project_{$type}_{$id}";
  }

  /**
   * Create an instance of the 'job' object associated with the project.
   * If $id is null, use the currently loaded project.
   *
   * $id is the project_id field in the projects table.
   *
   * $name is passed into directly into factory method, unless it is
   * true.
   * See factory method's documentation.
   * - if true, call project_object_name
   *
   * @param int
   * @param string
   * @return object or false
   */
  public function &project_factory($id = null, $name = null)
  {
    if ( ! is_null($id) )
    {
      $temp = new SystemProject();
      if ( ! $temp->read($id) )
      {
        $temp = false;
        return $temp;
      }

      $job_type = $temp->project_type;
      $job_id = $temp->project_job_id;
    }
    elseif ( ! $this->exists() )
    {
      $temp = false;
      return $temp;
    }
    else
    {
      $job_type = $this->project_type;
      $job_id = $this->project_job_id;
    }

    $name = ($name === true) ? $this->project_object_name($job_id) : $name;
    return $this->factory($job_type, $job_id, $name);
  }

  /**
   * Create an instance of the 'job' object with $type and $id.  This
   * method is called by the factory method, but can also be accessed
   * directly.
   *
   * $type is the type character as found in the projects table.
   *
   * $id is the id of the job as found in a job table.
   *
   * $name is passed into load->model to name the instance of the model
   * being loaded.
   * - if true, call job_object_name
   * - if false, use the default instance name, which is the same as the
   *   model name, and read directly into the instance at $ci->instance.
   * - if null, use the default instance name, but create a new object
   *   that is not attached to the $ci instance.
   *
   * @param string
   * @param int
   * @return object or false
   */
  public static function &factory($type, $id, $name = null)
  {
    $type = self::type_id($type);
    if (empty($type))
    {
      $temp = false;
      return $temp;
    }

    $model_name = self::type_name($type);
    if (empty($model_name))
    {
      return false;
    }

    // get $instance_name from $name
    $instance_name = $name;
    if ($name === true)
    {
      $instance_name = $this->job_object_name($type, $id);
    }
    elseif (($name === false) || (is_null($name)))
    {
      $instance_name = $model_name;
    }

    // Load model here, even if $name is null, because we want to go
    // through code igniter's loader.
    $ci = &get_instance();
    $ci->load->model($model_name, $instance_name, true);

    // $temp will be returned by reference
    if (is_null($name))
    {
      $temp = new $model_name();
    }
    else
    {
      $temp = &$ci->$instance_name;
    }

    if ( ! $temp->read($id) )
    {
      $temp = false;
    }

    return $temp;
  }

  /**
   * create a new cached baseProject type object using project_factory
   *
   * @param integer
   * @return object
   */
  public static function scache_baseProject($id)
  {
    $self = new self;
    return self::scache(__METHOD__, function($id) use ($self) {
      $new_self = $self->scache_read($id);
      return $new_self->project_factory(null, true);
    }, func_get_args());
  }

  /**
   * create job filter query
   *
   * Modifies $ci->db directly; mainly adds where conditions.
   *
   * @param object filter object
   * @return void
   */
  public function createJobFilterQuery($filter, $search_term = null)
  {
    $ci = &get_instance();

    // Need to load subcategory lists first because they interfere with
    // $ci->db.

    // filter by categories
    $contest_subcategories = $filter->getContestSubcategories();
    $freelance_subcategories = $filter->getFreelanceSubcategories();

    // create query from filter data
    $global_status_mask = (int)$filter->global_status_mask;

    $ci->db->from($this->_table);

    // job types
    $job_types = $filter->getJobTypes();
    if (count($job_types))
    {
      $ci->db->where_in('project_type', $job_types);
    }

    // project subcategories are implemented as an IN condition to avoid a join
    if (isset($filter->_auto_category))
    {
      $ci->db->where('project_subcategory_id', $filter->_auto_category);
      switch ($filter->_auto_type)
      {
        case 'c' :
          $ci->db->where_in('project_type', array(2, 4, 5));
          break;
        case 'f' :
          $ci->db->where_in('project_type', array(3));
          break;
      }

    }
    elseif (count($contest_subcategories) && count($freelance_subcategories))
    {
      // the numbers are taken from config.php $config['sites']
      $where  = '((`project_subcategory_id` IN (' . implode(',', $contest_subcategories) . ')) AND (`project_type` IN (' . implode(',', array(2, 4, 5)) . ')))';
      $where .= ' OR ';
      $where .= '((`project_subcategory_id` IN (' . implode(',', $freelance_subcategories) . ')) AND (`project_type` IN (' . implode(',', array(3)) . ')))';

      // enclosing parentheses are important because of the 'OR'!
      $ci->db->where("($where)");
    }
    elseif (count($contest_subcategories))
    {
      $ci->db->where_in('project_subcategory_id', $contest_subcategories);
      $ci->db->where_in('project_type', array(2, 4, 5));
    }
    elseif (count($freelance_subcategories))
    {
      $ci->db->where_in('project_subcategory_id', $freelance_subcategories);
      $ci->db->where_in('project_type', array(3));
    }

    $ci->db
      ->where('project_visible', 1)
      ->where('project_deleted', 0)
      ->where("(project_global_status & $global_status_mask) > 0");

    // project date should not be null
    $ci->db->where('project_date IS NOT NULL');

    if ($filter->modified_low != -1)
    {
      $ci->db->where('project_modified >=', dbtime(time() + $filter->modified_low));
    }
    if ($filter->modified_high != -1)
    {
      $ci->db->where('project_modified <=', dbtime(time() + $filter->modified_high));
    }

    // sorting on calculated absolute time difference: original code below
    //$ci->db->where('project_date >=', dbtime(time() + $filter->time_low));
    //$ci->db->where('project_date <=', dbtime(time() + $filter->time_high));
    if ($filter->time_low != -1)
    {
      $ci->db->where('ABS(TIMESTAMPDIFF(SECOND, project_date, \''.dbtime().'\')) >=', $filter->time_low, false);
    }
    if ($filter->time_high != -1)
    {
      $ci->db->where('ABS(TIMESTAMPDIFF(SECOND, project_date, \''.dbtime().'\')) <=', $filter->time_high, false);
    }

    if ($filter->amount_low != -1)
    {
      $ci->db->where("(project_amount IS NULL OR project_amount >=" . (int)$filter->amount_low . ")", false);
    }
    if ($filter->amount_high != -1)
    {
      $ci->db->where("(project_amount IS NULL OR project_amount <=" . (int)$filter->amount_high . ")", false);
    }

    if ($filter->total_low != -1)
    {
      $ci->db->where("(project_total IS NULL OR project_total >=" . (int)$filter->total_low . ")", false);
    }
    if ($filter->total_high != -1)
    {
      $ci->db->where("(project_total IS NULL OR project_total <=" . (int)$filter->total_high . ")", false);
    }

    if ($filter->entries_low != -1)
    {
      $ci->db->where('project_entries >=', $filter->entries_low, false);
    }
    if ($filter->entries_high != -1)
    {
      $ci->db->where('project_entries <=', $filter->entries_high, false);
    }
    if( !empty( $search_term ) )
    {
      $ci->db->like('project_name', $search_term);
    }

    return $ci->db;
  }

  /**
   * loads jobs that match $filter
   *
   * @param object filter object
   * @return array - code igniter db result array
   */
  public function loadJobsByFilter($filter, $limit_count = null, $limit_offset = null, $search_term = null)
  {
    $ci = &get_instance();

    $this->createJobFilterQuery($filter, $search_term);

    // process order
    $sort_order = $filter->getSQLOrder();
    if ($sort_order)
    {
      $sort_order = 'project_global_status,project_featured DESC,project_rank DESC,' . $sort_order;
      $ci->db->order_by($sort_order);

      // if we order-by, we also want to calculate ts_diff
      $ci->db->select('*, ABS(TIMESTAMPDIFF(SECOND, project_date, \''.dbtime().'\')) AS project_tsdiff');
    }
    else
    {
      $ci->db->order_by('project_global_status,project_featured DESC,project_rank DESC');
    }

    // pass limits directly into query
    if (!isnull($limit_count))
    {
      $limit_count = (int)$limit_count;
      $limit_offset = (!is_null($limit_offset)) ? (int)$limit_offset : '';

      $ci->db->limit($limit_count, $limit_offset);
    }

    return $ci->db->get()->result_array();
  }

  /**
   * count jobs that match $filter
   *
   * @param object filter object
   * @return int
   */
  public function countJobsByFilter($filter, $search_term = null)
  {
    $ci = &get_instance();

    $this->createJobFilterQuery($filter, $search_term);

    $ci->db->select('COUNT(*) AS num_rows, ABS(TIMESTAMPDIFF(SECOND, project_date, \''.dbtime().'\')) AS project_tsdiff');

    // this should actually be the num_rows property (and not the
    // num_rows() function
    return (int)$ci->db->get()->row()->num_rows;
  }

  /**
  * Saves a new record into the projects_payment_methods table.
  *
  * The table is used to keep track of the payment method that's used
  * to pay for a project ( contest or freelance job ).
  *
  * Log the ip address of the client.  If the ip address is the same as
  * the ip address stored in the payment method table (with the same
  * payment method id), we have probably just created the payment method
  * so we don't need to do another ip geolocation.  If the ip addresses
  * are different, do an ip geolocation and log the results into the
  * projects_payment_methods table.
  *
  * Return the confidence of the payment.  This is the confidence of the
  * payment method multiplied by the confidence of this transaction.
  *
  * ********************************************************************
  * If paymentMethod does not have an ip_addr, populate the ip_addr
  * field for the paymentMethod and save the payment method.  This will
  * happen for old payment methods that were created before the ip
  * validation code was introduced.
  * ********************************************************************
  *
  * @access public
  * @param object paymentMethod model
  * @return float
  */
  public function savePaymentMethod($paymentMethod)
  {
    $paymentMethod->setIpValidationIfNull();

    $ci = &get_instance();
    $projectsPaymentMethod = $ci->load->model_temp('ProjectsPaymentMethod', true);

    $projectsPaymentMethod->loadByIds($this->{$this->_pk}, $paymentMethod->id);
    if (!$projectsPaymentMethod->exists())
    {
      $projectsPaymentMethod->project_id = $this->{$this->_pk};
      $projectsPaymentMethod->payment_method_id = $paymentMethod->id;

      $projectsPaymentMethod->calculateConfidence($paymentMethod);

      if (!$projectsPaymentMethod->save())
      {
        return 0;
      }

    }

    return $paymentMethod->confidence * $projectsPaymentMethod->confidence;
  }

  /**
   * Returns payment confidence based on transaction ids and project
   *
   * If $recalculate_confidence is true, recalculate the payment
   * confidence score instead of using the return value from
   * savePaymentMethod.
   *
   * @param  integer $project_id
   * @param  array[integer] $transaction_ids
   * @param  bool
   * @return bool
   */
  public function paymentConfidenceFromLedger($project_id, $transaction_ids, $recalculate_confidence = false)
  {
    $ci = &get_instance();
    $query = $ci->db->where_in('transaction_id', $transaction_ids)
                  ->where('payment_method_id IS NOT NULL', null)
                  ->limit(1)
                  ->get('ledger');

    if( $query->num_rows() == 1 )
    {
      $paymentmethod = $ci->load->model_temp('paymentmethod');
      $paymentmethod->read($query->row()->payment_method_id);

      if( $paymentmethod->exists() and $paymentmethod->type()->code != 'PP' )
      {
        // Read the systemProject based on the child id and the project type
        // In order to understand this bit, you need to know how the project
        // hierarchy works ( or talk to Samson, because he's awesome ).
        $paymentConfidence = $this->read($project_id)->savePaymentMethod($paymentmethod);

        if ($recalculate_confidence)
        {
          $projectsPaymentMethod = $ci->load->model_temp('ProjectsPaymentMethod', true);

          $projectsPaymentMethod->loadByIds($this->{$this->_pk}, $paymentmethod->id);
          $projectsPaymentMethod->calculateConfidence($paymentmethod);

          $paymentConfidence = $paymentmethod->calculateConfidence($paymentmethod->ip_addr) * $projectsPaymentMethod->confidence;
        }

        return ($paymentConfidence > 0.80);
      }
      // If paypal then the payment is confident
      else
      {
        return true;
      }

    }
    else
    {
      return false;
    }

  }

  /**
  * Retrieves a specific paymentMethod associated with this project.
  *
  * @access public
  * @param string $type
  * @return paymentmethod $paymentMethod
  */
  public function paymentMethod( $type, $include_external = true )
  {
    $ci = &get_instance();
    $temp_paymentmethod = $ci->load->model_temp('paymentmethod', true);

    switch( $type )
    {
      // if we want the paymentMethod that was used to start a project,
      // then we need to look up the oldest credit card that was associated
      // with this project.
      case 'initial':
        if( !$include_external )
          $ci->db->where('payment_methods.external', 0);

        $result =
          $ci->db
          ->select('payment_methods.*')
          ->join('payment_methods', 'payment_methods.id = projects_payment_methods.payment_method_id')
          ->where('projects_payment_methods.project_id', $this->{$this->_pk})
          ->limit(1)
          ->order_by('id', 'asc')
          ->get('projects_payment_methods')
          ->row();
        $temp_paymentmethod->load( $result );
      break;
    }

    return $temp_paymentmethod;
  }

  /**
   * clear project_has_unverified_funds field
   *
   * The project_has_unverified_funds fields holds the id of the owner
   * of the project.  Once a user has verified all his payment methods,
   * this method should be called to clear the flag for all affected
   * projects so that the unverified funds warning doesn't show up for
   * that project anymore.
   *
   * @param integer
   * @return bool
   */
  public static function clear_project_has_unverified_funds($owner_id)
  {
    $ci = &get_instance();
    return $ci->db->where('project_has_unverified_funds', $owner_id)->set('project_has_unverified_funds', 0)->update('projects');
  }

  public function getContestTotals()
  {
    $ci = &get_instance();

    return $ci->db->query('SELECT SUM(project_total) AS prize_total, COUNT(*) AS project_count FROM projects
      WHERE project_type = 2 AND project_global_status = 4 AND project_visible = 1 AND project_deleted = 0 AND project_date IS NOT NULL')->row();
  }

  /**
  * Returns a string of the global project status
  *
  * @return string
  */
  public function getGlobalStatus()
  {
    switch ($this->project_global_status) {
      case 1:
        return 'Draft';
        break;
      case 2:
        return 'Moderation';
        break;
      case 4:
        return 'Open';
        break;
      case 8:
        return 'Closed';
        break;
      case 16:
        return 'Archive';
        break;
      default:
        return 'Unknown';
        break;
    }
  }
}
