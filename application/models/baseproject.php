<?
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
  protected $_project_job_id;
  /** @var integer */
  protected $_project_status;
  /** @var string */
  protected $_project_name;
  /** @var date */
  protected $_project_date;
  /** @var integer */
  protected $_project_amount;
  /** @var integer */
  protected $_project_total;
  /** @var integer */
  protected $_project_entries;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_projects_table;

  // Subclasses MUST set the following variables to match their
  // own specifications.
  /** @var string */
  protected $_project_type; // must be set by subclass
  /** @var string */
  protected $_project_field_job_id = 'id';
  /** @var string */
  protected $_project_field_status = 'status';
  /** @var string */
  protected $_project_field_name; // must be set by subclass

  /** constructor */
  function __construct()
  {
    parent::__construct();

    // do not set the _table property here because descendant classes
    // will need to do that
    $this->_projects_table = 'projects';
  }

  /**
   * Passes the save call up to parent::save().  Intercepts data and
   * saves in its own table to keep synchronized with the descendant
   * class' data.
   *
   * @return boolean true
   */
  public function save()
  {
    // determine the operation type first from exists before save
    // invalidates the result
    $exists = $this->exists();

    if (parent::save())
    {
      // create SystemProject object
      $ci = &get_instance();
      $ci->load->model('SystemProject');

      // pull data from descendant class' data
      $this->synchronize();

      // If the job already exists, the save sub-function for the
      // SystemProject will be update.  Update needs to have an existing
      // project_id field to update against.
      if ($exists)
      {
        $ci->SystemProject->read_job($this->_project_type, $this->_project_job_id);
      }

      // Pull data from $this into the SystemProject object before
      // saving.
      $ci->SystemProject->save_project($this, true);
    }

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
    if ($this->_project_field_job_id !== '')
    {
      $this->_project_job_id = $this->{$this->_project_field_job_id};
    }

    if ($this->_project_field_status !== '')
    {
      $this->_project_status = $this->{$this->_project_field_status};
    }

    if ($this->_project_field_name !== '')
    {
      $this->_project_name = $this->{$this->_project_field_name};
    }

    $this->_project_date = $this->project_get_date();
    $this->_project_amount = $this->project_get_amount();
    $this->_project_total = $this->project_get_total();
    $this->_project_entries = $this->project_get_entries();
  }

  /**
   * return job id
   *
   * @return int
   */
  public function project_get_job_id()
  {
    return $this->{$this->_project_field_job_id};
  }

  /**
   * return status
   *
   * @return int
   */
  public function project_get_status()
  {
    return $this->{$this->_project_field_status};
  }

  /**
   * return name/title
   *
   * @return string
   */
  public function project_get_name()
  {
    return $this->{$this->_project_field_name};
  }

  /**
   * Subclasses should return the date that will be used in the global
   * sort order.
   *
   * @return date
   */
  abstract public function project_get_date();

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
}
