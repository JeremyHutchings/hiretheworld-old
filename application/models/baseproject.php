<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the base project model
 *
 * This class manages the table for projects.  It is intended to be used
 * as a wedge between BaseModel and other project-type models (e.g.
 * design contest 'project' and freelance 'job' models).
 *
 * This is an abstract class and is not intended to be independently
 * instantiated.
 *
 * Subclasses will call methods in this class to synchronize the data
 * in this model with their own model data.  This class does not hold
 * any original data, but stores a copy of data existing in a child
 * model, for performance reasons (denormalize database).
 *
 * This class currently does not introduce any db member variables and
 * also does not expose any.
 *
 * @package Application
 * @subpackage Models
 */
abstract class BaseProject extends BaseModel
{
  // NOT db attributes;
  /** @var integer projects id */
  protected $_project_id;
  /** @var integer */
  protected $_project_visible;
  /** @var integer */
  protected $_project_auth_required;
  /** @var integer */
  protected $_project_deleted;
  /** @var integer */
  protected $_project_featured;
  /** @var integer */
  protected $_project_rank;
  /** @var integer */
  protected $_project_display;
  /** @var integer */
  protected $_project_global_status;
  /** @var date */
  protected $_project_modified;
  /** @var date */
  protected $_project_tags_modified;
  /** @var integer */
  protected $_project_subcategory_id;
  /** @var integer */
  protected $_project_subtype;
  /** @var integer */
  protected $_project_job_id;
  /** @var integer */
  protected $_project_owner_id;
  /** @var integer */
  protected $_project_freelancer_id;
  /** @var integer */
  protected $_project_parent_id;
  /** @var integer */
  protected $_project_status;
  /** @var string */
  protected $_project_name;
  /** @var date */
  protected $_project_date;
  /** @var integer */
  protected $_project_duration;
  /** @var integer */
  protected $_project_amount;
  /** @var integer */
  protected $_project_total;
  /** @var integer */
  protected $_project_entries;
  /** @var integer */
  protected $_project_fr_workload;
  /** @var integer */
  protected $_project_has_unverified_funds;
  /** @var integer */
  protected $_project_zoho_id;


  // Any NON-DB Attribute MUST start with _

  // Subclasses MUST set the following variables to match their own
  // specifications.  Leaving a variable null will likely result in an
  // error in the synchronize method.
  /** @var string */
  protected $_project_type; // must be set by subclass, or provided by project_get_type
  /** @var string */
  protected $_project_field_job_id = 'id';
  /** @var string */
  protected $_project_field_owner_id = 'owner_id';
  /** @var string */
  protected $_project_field_freelancer_id = '';
  /** @var string */
  protected $_project_field_parent_id = '';
  /** @var string */
  protected $_project_field_status = 'status';
  /** @var string */
  protected $_project_field_deleted = ''; // optionally set by subclass
  /** @var string */
  protected $_project_field_name; // must be set by subclass

  static $_TAXES = array(
    array('state'=>'AB', 'start_date'=>'2009-01-01', 'end_date'=>'2010-05-31', 'rate'=>0.05),
    array('state'=>'BC', 'start_date'=>'2009-01-01', 'end_date'=>'2010-05-31', 'rate'=>0.05),
    array('state'=>'MB', 'start_date'=>'2009-01-01', 'end_date'=>'2010-05-31', 'rate'=>0.05),
    array('state'=>'NB', 'start_date'=>'2009-01-01', 'end_date'=>'2010-05-31', 'rate'=>0.05),
    array('state'=>'NL', 'start_date'=>'2009-01-01', 'end_date'=>'2010-05-31', 'rate'=>0.05),
    array('state'=>'NS', 'start_date'=>'2009-01-01', 'end_date'=>'2010-05-31', 'rate'=>0.05),
    array('state'=>'NT', 'start_date'=>'2009-01-01', 'end_date'=>'2010-05-31', 'rate'=>0.05),
    array('state'=>'NU', 'start_date'=>'2009-01-01', 'end_date'=>'2010-05-31', 'rate'=>0.05),
    array('state'=>'ON', 'start_date'=>'2009-01-01', 'end_date'=>'2010-05-31', 'rate'=>0.05),
    array('state'=>'PE', 'start_date'=>'2009-01-01', 'end_date'=>'2010-05-31', 'rate'=>0.05),
    array('state'=>'QC', 'start_date'=>'2009-01-01', 'end_date'=>'2010-05-31', 'rate'=>0.05),
    array('state'=>'SK', 'start_date'=>'2009-01-01', 'end_date'=>'2010-05-31', 'rate'=>0.05),
    array('state'=>'YT', 'start_date'=>'2009-01-01', 'end_date'=>'2010-05-31', 'rate'=>0.05),
    array('state'=>'AB', 'start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.05),
    array('state'=>'BC', 'start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.12),
    array('state'=>'MB', 'start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.05),
    array('state'=>'NB', 'start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.13),
    array('state'=>'NL', 'start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.13),
    array('state'=>'NS', 'start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.15),
    array('state'=>'NT', 'start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.05),
    array('state'=>'NU', 'start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.05),
    array('state'=>'ON', 'start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.13),
    array('state'=>'PE', 'start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.05),
    array('state'=>'QC', 'start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.05),
    array('state'=>'SK', 'start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.05),
    array('state'=>'YT', 'start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.05)
  );

  /**
   * Passes the save call up to parent::save().  Intercepts data and
   * saves in its own table to keep synchronized with the descendant
   * class' data.
   *
   * @return boolean true
   */
  public function save()
  {
    $ci = &get_instance();

    // determine the operation type first from exists before save
    // invalidates the result
    $exists = $this->exists();

    if (parent::save())
    {
      // create SystemProject object
      $ci = &get_instance();
      $tempSystemProject = $ci->load->model_temp('SystemProject', true);

      // pull data from descendant class' data
      $this->synchronize();

      // force the project modification time to now
      $this->_project_modified = dbgmtime();

      // If the job already exists, the save sub-function for the
      // SystemProject will be update.  Update needs to have an existing
      // project_id field to update against.
      if ($exists)
      {
        if ($tempSystemProject->read_job($this->_project_type, $this->_project_job_id) === false)
        {
          // if the projects table doesn't have exactly one match for
          // (project type, project job id), we have a table constraint
          // violation.  We should recover by deleting all records with
          // matching type and job id.  This action should not be
          // exposed in the model.
          $ci->db->delete($tempSystemProject->_table, array('project_type' => $this->_project_type, 'project_job_id' => $this->_project_job_id));
        }

      }

      // Pull data from $this into the SystemProject object before
      // saving.
      $status = $tempSystemProject->save_project($this, true);
      if ($status)
      {
        // back-synchronize project id (used for logging)
        $this->_project_id = $tempSystemProject->project_id;

        if (!$exists)
        {
          // save the system project id back into the linked table
          // - only applies to new records because spid is read-only
          // - do a direct update for efficiency
          // - assume the update succeeds
          $this->spid = $this->_project_id;
          $ci->db->set('spid', $this->spid)->where($this->_pk, $this->{$this->_pk})->update($this->_table);
        }

        return $status;
      }

    }

    return false;
  }

  /**
   * when deleting a base project, also delete the associated spid
   *
   * see superclass documentation
   */
  public function delete()
  {
    parent::delete();

    if ($this->spid)
    {
      $ci = &get_instance();

      $tempSystemProject = $ci->load->model_temp('SystemProject', true);
      $ci->db->delete($tempSystemProject->_table, array('project_id' => $this->spid));
    }

    return true;
  }

  /**
   * synchronize data from child classes
   *
   * Calls all the project_get_* methods to load data into the protected
   * $_project_* variables.  These will be used to update the projects
   * table.
   *
   * Subclasses may override this function for better efficiency.
   */
  public function synchronize()
  {
    // A project's type doesn't change once it is known, so once a
    // project's type is set, it will not need to be set again.
    if (is_null($this->_project_type))
    {
      $this->_project_type = $this->project_get_type();
    }

    $this->_project_subtype = $this->project_get_subtype();

    if ($this->_project_field_deleted !== '')
    {
      $this->_project_deleted = $this->{$this->_project_field_deleted};
    }

    $this->_project_featured = $this->project_get_featured();
    $this->_project_rank = $this->project_get_rank();
    $this->_project_display = $this->project_get_display();

    // $this->_project_global_status must be set before
    // self::project_get_visible is called.  See function notes.
    $this->_project_global_status = $this->project_get_global_status();
    $this->_project_visible = $this->project_get_visible();
    $this->_project_auth_required = $this->project_get_auth_required();

    $this->_project_subcategory_id = $this->project_get_subcategory_id();

    if ($this->_project_field_job_id !== '')
    {
      $this->_project_job_id = $this->{$this->_project_field_job_id};
    }

    $this->_project_owner_id = $this->project_get_owner_id();
    $this->_project_freelancer_id = $this->project_get_freelancer_id();
    $this->_project_parent_id = $this->project_get_parent_id();

    if ($this->_project_field_status !== '')
    {
      $this->_project_status = $this->{$this->_project_field_status};
    }

    if ($this->_project_field_name !== '')
    {
      $this->_project_name = $this->{$this->_project_field_name};
    }

    $this->_project_date = $this->project_get_date();
    $this->_project_duration = $this->project_get_duration();
    $this->_project_amount = $this->project_get_amount();
    $this->_project_total = $this->project_get_total();
    $this->_project_entries = $this->project_get_entries();

    // job-specific fields
    $this->_project_fr_workload = $this->project_get_fr_workload();
  }

  /**
   * load the associated system project
   *
   * @return object|false
   */
  public function systemProject()
  {
    static $prevSystemProject = null;
    if (!empty($prevSystemProject) && (!empty($prevSystemProject->project_id)) && ($prevSystemProject->project_id == $this->spid))
    {
      return $prevSystemProject;
    }

    $ci = &get_instance();
    $systemProject = $ci->load->model_temp('SystemProject', true);

    $systemProject->read($this->spid);
    $prevSystemProject = $systemProject;

    return ($systemProject->exists()) ? $systemProject : false;
  }

  /**
   * get project id
   *
   * Special getter for project id that queries for the current project
   * type and job id only if the _project_id variable has not already
   * been set.  Sets the _project_id and returns it.
   *
   * Returns null if system project doens't exist.
   *
   * This function should NOT be used in method synchronize()
   *
   * @return mixed null|integer
   */
  public function project_get_project_id()
  {
    if (!empty($this->spid))
    {
      return $this->spid;
    }

    if (isset($this->_project_id))
    {
      return $this->_project_id;
    }

    $systemProject = $this->systemProject();
    if ($systemProject)
    {
      $this->_project_id = $systemProject->project_id;
    }

    // return whatever _project_id is, even if we don't set it - should
    // be null in that case
    return $this->_project_id;
  }

  /**
   * Subclasses should return the category id.  This is used in
   * global filtering.
   *
   * @return integer
   */
  public function project_get_subcategory_id()
  {
    // category id currently doesn't exist for some jobs
    return 0;
  }

  /**
   * return job type
   *
   * This should be overridden by any subclass that does NOT set the
   * _project_type member variable.
   *
   * @return int
   */
  public function project_get_type()
  {
    // _project_type must always be set, or throw (and don't catch) an
    // error
    return $this->_project_type;
  }

  /**
   * return job subtype
   *
   * This should be overridden by any subclass that defines a job
   * subtype.  Return null if a subtype is not defined.
   *
   * @return mixed int|null
   */
  public function project_get_subtype()
  {
    // _project_type must always be set, or throw (and don't catch) an
    // error
    return null;
  }

  /**
   * return calculated visibility value
   *
   * Visibility may be redefined by subclass, but if it is not, use the
   * standard visibility definition of SystemProject.
   *
   * This function should be called only after the following fields are
   * populated: _project_deleted, _project_global_status.  This
   * restriction is specific to this implementation only, and may not
   * apply to an implementation by a subclass.
   *
   * @return int (0|1)
   */
  public function project_get_visible()
  {
    if ($this->_project_deleted)
    {
      return 0;
    }

    // follow the defintion in SystemProject::$_GLOBAL_STATUS
    switch ($this->_project_global_status)
    {
      case 0:
      case 1:
        return 0;
      default:
        return 1;
    }

  }

  /**
   * return auth_required value
   *
   * This flag should be set for projects that require a logged in user.
   * For projects with search engine exclusion, auth_required is always
   * 1.  For projects with nda, auth_required is 0  while the project
   * is open.
   *
   * This flag only applies to contests and jobs, and not entries and
   * applications.
   *
   * @return int (0|1)
   */
  public function project_get_auth_required()
  {
    return 0;
  }

  /**
   * return deleted flag
   *
   * @return int (0|1)
   */
  public function project_get_deleted()
  {
    return ($this->_project_field_deleted !== '') ? $this->{$this->_project_field_deleted} : 0;
  }

  /**
   * return featured 'flag'
   *
   * The featured 'flag' is sorted descending, so the higher the
   * featured value, the higher in the sort order it will be.  The
   * intended range of this flag is 0|1, but this may be extended in the
   * future (as long as all subclasses can agree on a range of featured
   * values).
   *
   * If a job cannot be featured, fall back to the default of '0' for
   * 'not featured'.
   *
   * @return int
   */
  public function project_get_featured()
  {
    return 0;
  }

  /**
   * return rank value
   *
   * Within a 'featured' class, the rank value sorts jobs according to
   * an arbitrary 'importance' criteria.  Jobs are sorted descending by
   * 'featured', and then descending by 'rank'.  Higher ranked jobs are
   * sorted before lower ranked jobs.
   *
   * If a job does not define a rank, fall back to the default of '0'.
   *
   * @return int
   */
  public function project_get_rank()
  {
    return 0;
  }

  /**
   * return a display options bitfield
   *
   * Display options are stored as a bitfield within the project_display
   * field.
   *
   * Display options are defined in SystemProject::$_DISPLAY_OPTIONS.
   *
   * @return int
   */
  public function project_get_display()
  {
    return 0;
  }

  /**
   * return calculated global status
   *
   * See list of global statuses in SystemProject::_GLOBAL_STATUS.
   *
   * @return int
   */
  abstract public function project_get_global_status();

  /**
   * return job id
   *
   * @return int
   */
  public function project_get_job_id()
  {
    return ($this->_project_field_job_id !== '') ? $this->{$this->_project_field_job_id} : 0;
  }

  /**
   * return owner id
   *
   * @return int
   */
  public function project_get_owner_id()
  {
    return ($this->_project_field_owner_id !== '') ? $this->{$this->_project_field_owner_id} : null;
  }

  /**
   * return freelancer id
   * (only for design entries and freelance assignments)
   *
   * @return int
   */
  public function project_get_freelancer_id()
  {
    return ($this->_project_field_freelancer_id !== '') ? $this->{$this->_project_field_freelancer_id} : null;
  }

  /**
   * return parent (project) id
   * (only for design entries and freelance assignments)
   *
   * @return int
   */
  public function project_get_parent_id()
  {
    return ($this->_project_field_parent_id !== '') ? $this->{$this->_project_field_parent_id} : null;
  }

  /**
   * return status
   *
   * @return int
   */
  public function project_get_status()
  {
    return ($this->_project_field_status !== '') ? $this->{$this->_project_field_status} : 0;
  }

  /**
   * return name/title
   *
   * @return string
   */
  public function project_get_name()
  {
    return ($this->_project_field_name !== '') ? $this->{$this->_project_field_name} : '';
  }

  /**
   * Subclasses should return the date that will be used in the global
   * sort order.
   *
   * @return date
   */
  abstract public function project_get_date();

  /**
   * Return the duration of the job in seconds.  If the job does not
   * have a duration defined, default to 0, which means no duration.
   *
   * @return integer
   */
  public function project_get_duration()
  {
    return 0;
  }

  /**
   * Subclasses should return the job/contest maximum price/prize amount
   * that will be used in the global sort order.
   *
   * @return int
   */
  abstract public function project_get_amount();

  /**
   * Subclasses should return the job/contest price/prize total amount
   * that will be used in the global sort order.
   *
   * @return int
   */
  abstract public function project_get_total();

  /**
   * Subclasses should return the number of entries that will be used in
   * the global sort order.
   *
   * @return int
   */
  abstract public function project_get_entries();

  /**
   * Return the value of the fr_workload enumeration if it is defined.
   * Return null if fr_workload is not defined.
   *
   * @return mixed int|null
   */
  public function project_get_fr_workload()
  {
    return null;
  }

  /**
   * see superclass documentation
   */
  public function logMessage($type, $text = null, $textOnly = false, $customType = false)
  {
    return $this->logMessageEx($this->logGetGlobalClass(), $this->_project_id, $type, $text, $textOnly, $customType);
  }

  /**
   * see superclass documentation
   */
  public function logGetGlobalClass()
  {
    return get_class();
  }

  /**
   * Returns the budget type of the project, or the budget type associated with
   * the name parameter ( if one exists ).
   * On failure (no budget types match the project) the function returns 'false'.
   *
   * @param string $name : if set to null, return the budget type of the current project object
   *
   * @return array|boolean : Array will be one of the entries from $_budget_types
   */
  public function budgetType( $name = null )
  {
    if( is_null( $name ) )
    {
      foreach( $this->_budget_types as $type )
      {
        if( $this->budget_type_id == $type['id'] )
          return $type;
      }
    }
    else
    {
      foreach( $this->_budget_types as $type )
        if( strtolower( $type['code'] ) == strtolower( $name ) )
          return (object)$type;
    }
    return false;
  }

  /**
   * Returns true if a budget type exists (else false).
   *
   * @return boolean
   */
  public function budgetTypeExists($typeId)
  {
    foreach( $this->_budget_types as $type )
    {
      if( $typeId == $type['id'] )
      {
        return true;
      }
    }
    return false;
  }

  /**
   * returns the named feature object
   *
   * $date is in dbdate format.  $code is the name of the featyre code
   * in the features_available table.
   *
   * Return null if a feature is not available.
   *
   * This method shouldn't be here.  It is only here because other
   * 'feature' methods are here...
   *
   * @param string
   * @return object
   */
  public static function getFeatureObj($code, $date = null)
  {
    $ci = &get_instance();

    if (is_numeric($code))
    {
      $ci->db->where('id', $code);
    }
    else
    {
      $ci->db->where('code', $code);
    }

    $date = (empty($date)) ? dbtime() : $date;
    $date = (is_numeric($date)) ? dbtime($date) : $date;

    $ci->db->where('start_date <=', $date);
    $ci->db->order_by('start_date', 'desc');
    $ci->db->limit(1);

    $data = $ci->db->get('features_available')->result();
    return (count($data)) ? $data[0] : null;
  }

  /**
   * Returns the feature array of the project.
   * On failure (no feature match the project) the function returns 'false'.
   *
   * @param {mixed} $feature_param : String (match against feature code) | integer (match against feature id)
   *
   * @return array|boolean : Array will be one of the entries from $_features
   */
  public function feature($feature_param, $return_object = false)
  {
    $return = false;
    foreach ($this->_features as $feature)
    {
      if (is_numeric($feature_param) && ($feature_param == $feature['id']))
      {
        $return = $feature;
      }
      elseif ($feature_param == $feature['code'])
      {
        $return = $feature;
      }

    }

    if ($return && $return_object)
    {
      return (object)$return;
    }
    else
    {
      return $return;
    }

  }

  /**
   * For each features present in the $paid_features or $free_features arrays, they are updated.
   * Update is done by deleting its previous entry, then inserting the feature into projects_features again, with $date.
   * If both $pair_features and $free_features are empty and $date is set, all of this project's features are updated with $date.
   *
   * @param {mixed} $paid_features : Either an array or null
   * @param {mixed} $free_features : Either an array or null
   * @param datetime $date : Used to update the date of the features @todo unsure of type
   */
  public function saveFeatures($site, $paid_features = null, $free_features = null, $date = null )
  {
    $ci = &get_instance();

    if( !is_array($paid_features) and !is_array($free_features) and isset($date) )
      $ci->db->update('projects_features', array('date'=>$date), array('source_id'=>$this->id, 'site'=>$site));
    else
    {
      if( is_null($paid_features) )
        $paid_features = array();
      if( is_null($free_features) )
        $free_features = array();
      $combined_features = $free_features + $paid_features;
      // Delete all the features that are not confirmed yet
      $ci->db->delete('projects_features', array('source_id'=>$this->id, 'date IS NULL'=>null, 'site'=>$site));
      // Delete all the features that are not going to be saved
      if( is_array( $combined_features ) and count( $combined_features ) > 0)
      {
        $ci->db->where( array('source_id'=>$this->id, 'site'=>$site) )->where_in('feature_id', $combined_features);
        $ci->db->delete('projects_features');
      }
    }
    if( is_array($paid_features) )
    {
      foreach( $paid_features as $feature_id )
      {
        $values = array('source_id'=>$this->id, 'feature_id'=>$feature_id, 'feature_type'=>$this->featureType('paid')->id, 'date'=>$date, 'site'=>$site);
        $ci->db->insert('projects_features', $values);
      }
    }
    if( is_array($free_features) )
    {
      foreach( $free_features as $feature_id )
      {
        $values = array('source_id'=>$this->id, 'feature_id'=>$feature_id, 'feature_type'=>$this->featureType('free')->id, 'date'=>$date, 'site'=>$site);
        $ci->db->insert('projects_features', $values);
      }
    }
  }

  /**
  * This function saves a single feature into the database
  */
  public function saveFeature( $site, $feature_id, $feature_type, $date = null )
  {
    $ci = &get_instance();
    $ci->db->delete('projects_features', array('source_id'=>$this->id, 'feature_id'=>$feature_id, 'site'=>$site));
    $ci->db->insert('projects_features', array('source_id'=>$this->id, 'feature_id'=>$feature_id, 'site'=>$site, 'feature_type'=>$feature_type, 'date'=>$date));

  }

  /**
  * This function deletes a single feature from the database
  */
  public function deleteFeature( $site, $feature_id )
  {
    $ci = &get_instance();
    $ci->db->delete('projects_features', array('source_id'=>$this->id, 'feature_id'=>$feature_id, 'site'=>$site));
  }

  /**
   * Returns the feature type of $type.
   *
   * @param string $type : Name of the feature type
   *
   * @return object : Object has attributes 'name' and 'id'
   */
  public function featureType($type)
  {
    foreach( $this->_feature_types as $feature_type )
    {
      if( $feature_type['name'] == $type )
      {
        return (object)$feature_type;
      }
    }

    // NEEDS RETURN
  }

    /**
   * Returns the features that match $type. Date can be specified for 'paid' type features if $date is set.
   *
   * @param string $type : Name of the feature type
   * @param $date @todo type (string or datetime object) unsure
   *
   * @return array : Returning a array of $_FEATURES entries @todo verify
   */
  public function features($type, $site, $date = null)
  {
    $ci = &get_instance();

    $index = '_features_'.$type.'_'.$this->id.'_'.$site;
    if( !isset( $this->_custom_vars[$index] ) )
    {
      $budgetType = $this->budgetType();
      $feature_array = array();
      if( $type == 'paid' )
      {
        if( isset($date) )
          $ci->db->where( array('date'=>$date) );
        $features = $ci->db->where( array('source_id'=>$this->id, 'feature_type'=>$this->featureType('paid')->id, 'site'=>$site) )->get('projects_features')->result();
        foreach( $features as $feature )
        {
          $feature = $this->feature($feature->feature_id);
          $feature_array[] = $feature;
        }
      }
      elseif( $type == 'free' )
      {
        $features = $ci->db->where( array('source_id'=>$this->id, 'feature_type'=>$this->featureType('free')->id, 'site'=>$site) )->get('projects_features')->result();
        foreach( $features as $feature )
        {
          if( is_numeric( $feature_id ) )
          {
            $feature = $this->feature($feature_id);
            $feature_array[] = $feature;
          }
        }
      }
      elseif( $type == 'existing' )
      { // else adding the features from the budget type of this project
        foreach( $budgetType['features'] as $feature_id )
        {
          $feature = $this->feature($feature_id);
          $feature_array[] = $feature;
        }
      }
      elseif( $type == 'not-existing' )
      { // else adding the features that are not in the budget type of this project
        foreach ( $this->_features as $feature )
        {
          if( !in_array($feature['id'], $budgetType['features']) )
            $feature_array[] = $feature;
        }
      }
      $this->$index = $feature_array;
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  /**
   * Returns true if the job has the feature
   *
   * @param string $code: feature code
   */
  public function has( $code, $site )
  {
    $ci = &get_instance();

    $budgetType = $this->budgetType();
    if( is_array($code) )
      $feature = $code;
    else
      $feature = $this->feature( $code );
    $index = '_has_'.$this->id.'_'.$feature['id'];

    if( !isset($this->_custom_vars[$index]) )
    {
      if( $this->exists() )
        $this->_custom_vars[$index] = $ci->db->where( array('source_id'=>$this->id, 'feature_id'=>$feature['id'], 'site'=>$site) )->get('projects_features')->num_rows() == 1;
      elseif( $budgetType and in_array($feature['id'], $budgetType['features']) )
        $this->_custom_vars[$index] = $feature['default'];
      else
        $this->_custom_vars[$index] = false;
    }
    return $this->_custom_vars[$index];
  }

  /**
   * Returns a boolean indicating whether $feature is in the project's budgetType.
   *
   * @param {mixed} $feature : String (match against feature code) | integer
   *
   * @return boolean
   */
  public function inBudgetType( $feature )
  {
    $budgetType = $this->budgetType();
    if( !is_array($feature) )
      $feature = $this->feature( $feature );
    if( $budgetType and in_array($feature['id'], $budgetType['features']) )
      return true;
    return false;
  }

  /**
   * Returns the tax rate for this project.
   *
   * @return float;
   */
  public function taxRate( $date, $state = null )
  {
    if( empty($state) and $this->owner()->address($date)->country()->code == 'CA' )
      $state = $this->owner()->address($date)->state;
    if( !empty( $state ) )
    {
      foreach( self::$_TAXES as $tax )
      {
        if( strtotime($tax['start_date']) <= strtotime($date) and ( is_null($tax['end_date']) or strtotime($tax['end_date']) >= strtotime($date) ) and $tax['state'] == $state )
        {
          return $tax['rate'];
          break;
        }
      }
    }
    else
      return 0;
  }

  /**
   * Returns the admin fee for this job.
   *
   * @return integer
   */
  public function adminFee()
  {
    $budgetType = $this->budgetType();
    return $budgetType['fee'];
  }

  /**
   * Returns the combined features fees from 'paid' features for this job.
   *
   * @return integer
   */
  public function featuresFee()
  {
    $amount = 0;
    foreach( $this->features('paid') as $feature )
      $amount += $feature['price'];
    return $amount;
  }

  /**
   * get the first payment method (from the projects_payment_methods
   * table, ordered by id)
   *
   * Return payment method object or null.
   *
   * @return object
   */
  public function firstPaymentMethod()
  {
    $ci = &get_instance();
    $projectsPaymentMethod = $ci->load->model_temp('ProjectsPaymentMethod', true);
    $paymentMethod = $ci->load->model_temp('PaymentMethod', true);

    if ($projectsPaymentMethod->loadFirstProjectPaymentMethod($this->project_get_project_id()))
    {
      $paymentMethod->read($projectsPaymentMethod->payment_method_id);
      return $paymentMethod;
    }

    return null;
  }

  /**
   * See superclass definition
   * In addition, clear all the fields
   * that start with _project_
   */
  public function clear()
  {
    parent::clear();
    $this->_project_id = null;
  }

  /**
   * Uploads the project to zoho as a potential and assigns the zoho id.
   *
   * @return boolean true if successful, false if not
   */
  public function createZohoPotential()
  {
    if(!$this->exists())
      return false;

    $systemproject = $this->systemProject();

    if(empty($systemproject->project_zoho_id))
    {
      $ci = &get_instance();
      $owner = $ci->load->model_temp('htw_user', true);
      $owner->read($systemproject->project_owner_id);

      if(empty($owner->zoho_id))
      {
        if(!$owner->createZohoContact())
          return false;
      }

      $options["CONTACTID"] = $owner->zoho_id;
      $options["Potential Owner"] = 'andrew.king@hiretheworld.com';
      $options["Project Status"] = $systemproject->getGlobalStatus();
      if(!empty($systemproject->project_name)) $options["Potential Name"] = $systemproject->project_name;
      if(!empty($systemproject->project_date)) $options["Closing Date"] = $systemproject->project_date;

      if(!empty($systemproject->project_type))
      {
        if($systemproject->project_type == config_item('sites')->freelance)
        {
          $project = $systemproject->project_factory();
          $options["Project URL"] = site_url('freelance/jobs/'.$systemproject->project_job_id);
          $options["Payment Type"] = $project->type();
          $options["Project Type"] = "Freelance";
          $options["Amount"] = $systemproject->project_amount*0.1;
          $options["Category"] = $ci->db->select("name")->where("id", $systemproject->project_subcategory_id)->get("categories")->row()->name;
          $skills = $project->skills();
          foreach ($skills as $skill) {
            $skills_string[] = $skill->name;
          }
          if(!empty($skills_string))
            $options["Skills"] = implode(', ', $skills_string);
        }
        elseif($systemproject->project_type == config_item('sites')->designtourney)
        {
          $contest = $systemproject->project_factory();
          $options["Project URL"] = site_url('designtourney/projects/view/'.$systemproject->project_job_id);
          $options["Project Type"] = "Contest";
          $options["Category"] = $ci->db->select("name")->where("id", $systemproject->project_subcategory_id)->get("dt_project_types")->row()->name;
          $options["Amount"] = $contest->tourneyCharge() + $contest->fees();
          $options["Prize"] = $systemproject->project_amount;
        }
      }

      $ci->load->library('zoho');
      $zoho_id = $ci->zoho->insert_potential($options);

      if(!empty($zoho_id))
      {
        $systemproject->project_zoho_id = $zoho_id;
        return $systemproject->save_project();
      }
    }
    return false;
  }

  /**
   * Uploads the project to zoho as a potential and assigns the zoho id.
   *
   * @return boolean true if successful, false if not
   */
  public function updateZohoPotential()
  {
    if(!$this->exists())
      return false;

    $systemproject = $this->systemProject();

    if(!empty($systemproject->project_zoho_id))
    {
      $ci = &get_instance();
      $owner = $ci->load->model_temp('htw_user', true);
      $owner->read($systemproject->project_owner_id);

      $options["Project Status"] = $systemproject->getGlobalStatus();

      if(!empty($systemproject->project_type))
      {
        if($systemproject->project_type == config_item('sites')->freelance)
        {
          $project = $systemproject->project_factory();
          $options["Payment Type"] = $project->type();
          $options["Project Type"] = "Freelance";
          $options["Amount"] = $systemproject->project_amount*0.1;
          $options["Category"] = $ci->db->select("name")->where("id", $systemproject->project_subcategory_id)->get("categories")->row()->name;
          $skills = $project->skills();
          foreach ($skills as $skill) {
            $skills_string[] = $skill->name;
          }
          if(!empty($skills_string))
            $options["Skills"] = implode(', ', $skills_string);
        }
        elseif($systemproject->project_type == config_item('sites')->designtourney)
        {
          $contest = $systemproject->project_factory();
          $options["Project Type"] = "Contest";
          $options["Category"] = $ci->db->select("name")->where("id", $systemproject->project_subcategory_id)->get("dt_project_types")->row()->name;
          $options["Amount"] = $contest->tourneyCharge() + $contest->fees();
          $options["Prize"] = $systemproject->project_amount;
        }
      }

      $ci->load->library('zoho');
      $ci->zoho->update_potential($systemproject->project_zoho_id, $options);

      if($systemproject->project_global_status >= 8)
      {
        $systemproject->project_zoho_closed = 1;
        return $systemproject->save_project();
      }
      elseif($systemproject->project_zoho_closed == 1)
      {
        $systemproject->project_zoho_closed = 0;
        return $systemproject->save_project();
      }
      return true;
    }
    return false;
  }

  /**
   * Returns all undeleted comments since the last visit of $user.
   *
   * If $private is false, refer to column last_seen_public, else refer
   * to last_seen_private.
   *
   * @param user object $user : Used to get the user id
   * @param bool
   *
   * @return array : stdClass (comments)
   */
  public function commentsSinceLastVisit($user, $private = false)
  {
    $ci = &get_instance();

    $commentObj = $ci->load->model_temp('comment', true);
    $project_id = $this->project_get_project_id();

    $last_seen_field = 'last_seen_';
    if (empty($private))
    {
      $last_seen_field .= 'public';
      $ci->db->where('c.freelancer_id', NULL);
    }
    else
    {
      $last_seen_field .= 'private';
      $ci->db->where('c.freelancer_id IS NOT NULL', null, false);
    }

    $ci->db->select('c.id');
    $ci->db->from('projects_watchers AS p');
    $ci->db->join('comments AS c', 'p.system_project_id = c.project_id AND p.user_id != c.user_id');
    $ci->db->join('projects AS s', 's.project_id = p.system_project_id');
    $ci->db->where('c.deleted', 0);
    $ci->db->where('c.date > p.' . $last_seen_field);
    $ci->db->where('(s.project_owner_id = p.user_id OR c.freelancer_id = p.user_id OR c.freelancer_id IS NULL)');
    $ci->db->where('p.system_project_id', $project_id);
    $ci->db->where('p.user_id', $user->id);

    $query = $ci->db->get();
    $comments = array();

    foreach ($query->result() as $row)
    {
      $comments[] = $commentObj->read($row->id);
    }

    return $comments;
  }

}
