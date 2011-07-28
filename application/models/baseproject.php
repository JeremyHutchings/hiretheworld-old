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
 * Derived classes will call methods in this class to synchronize the
 * data in this model with their own model data.  This class does not
 * hold any original data, but stores a copy of data existing in a
 * child model, for performance reasons (denormalize database).
 *
 * This class currently does not introduce any db member variables and
 * also does not expose any.
 *
 * @package Application
 * @subpackage Models
 */
class BaseProject extends BaseModel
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

  // Derived classes MUST set the following variables to match their
  // own specifications.
  /** @var string */
  protected $_project_type;
  /** @var string */
  protected $_project_field_job_id = 'id';
  /** @var string */
  protected $_project_field_status = 'status';
  /** @var string */
  protected $_project_field_name = 'title';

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
    if (parent::save())
    {
      // pull data from descendant class' data
    }

  }

  /**
   * synchronize data from child classes
   *
   * Calls all the project_get_* methods to load data into the protected
   * $_project_* variables.  These will be used to update the projects
   * table.
   *
   * Derived classes may override this function for better efficiency.
   */
  public function synchronize()
  {
  }

  /**
   * Derived classes should return the date that will be used in the
   * global sort order.
   */
  abstract public function project_get_date();


}
