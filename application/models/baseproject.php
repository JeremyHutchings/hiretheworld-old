<?
/**
 * the base project model
 *
 * This class manages the table for projects.  It is intended to be used
 * as a wedge between BaseModel and other project-type models (e.g.
 * design contest 'project' and freelance 'job' models).
 *
 * Derrived classes will call methods in this class to synchronize the
 * data in this model with their own model data.  This class does not
 * hold any original data, but stores a copy of data existing in a
 * child model, for performance reasons (denormalize database).
 *
 * The other usage of this class is as a direct interface to the
 * projects table.  If the class is directly created, it will read from
 * the project_id of the project.  This project_id is unique for all
 * projects in the system.
 *
 * @package Application
 * @subpackage Models
 */
class BaseProject extends BaseModel
{
  // db attributes;
  /** @var integer projects id */
  var $project_id;
  /** @var string */
  var $project_type;
  /** @var integer */
  var $project_job_id;
  /** @var integer */
  var $project_status;
  /** @var string */
  var $project_name;
  /** @var date */
  var $project_date;
  /** @var integer */
  var $project_amount;
  /** @var integer */
  var $project_total;
  /** @var integer */
  var $project_entries;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_projects_table;

  /** constructor */
  function __construct()
  {
    parent::__construct();

    // directly access the table if we were created directly, but
    // proxy the child class if we were created as a superclass.
    if ($this->isBaseProjectClass())
    {
      $this->_table = 'projects';
    }
    else
    {
      // do not set the _table property here because descendant classes
      // will need to do that
      $this->_projects_table = 'projects';
    }

  }

  /**
   * Return true if the class calling this function is _this_
   * particular class.  This will return false if called by (or from) a
   * child class.
   *
   * @return boolean
   */
  protected function isBaseProjectClass()
  {
    return (get_class() === get_class($this));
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
    // Data in this object does NOT need to be validated because this
    // object does not store original data.

    if ($this->isBaseProjectClass())
    {
      // currently do not save if we are a project class
    }
    elseif (parent::save())
    {
      // pull data from descendant class' data

    }

  }

  /**
   * Passes the read call up to parent::read().  Load data from the
   * object if read succeeds
   *
   * @param $id integer
   * @return boolean true if object is created, otherwise false
   */
  public function read($id)
  {
    if ($this->isBaseProjectClass())
    {
      parent::read();
    }
    elseif (parent::read())
    {
      // pull data from descendant class' data
    }

  }

  /**
   * Passes the fields call to parent::fields(), but filter out our
   * own fields before returning
   *
   * @return array
   */
  protected function fields()
  {
    $fields = parent::fields();

    if ( ! $this->isBaseProjectClass() )
    {
      // remove our own fields from the field list
    }

    return $fields;
  }

  /**
   * returns names of custom (database) variables
   *
   * @return array
   */
  protected function fields()
  {
    $fields = array();
    foreach($this as $key => $value)
    {
      if( !is_object($value) && substr($key,0,1) != '_' )
      {
        $fields[] = $key;
      }
    }

    return $fields;
  }


}
