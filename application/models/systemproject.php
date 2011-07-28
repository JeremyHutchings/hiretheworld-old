<?
/**
 * the system project model
 *
 * This class manages the table for projects.  This is a read-only class
 * with an empty save function.  Data for the source table is updated
 * by the BaseProject class only.
 *
 * @package Application
 * @subpackage Models
 */
class SystemProject extends BaseModel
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
  var $_table;

  /** constructor */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'projects';
    $this->_pk = 'project_id';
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
   * disable delete
   *
   * @return boolean false
   */
  public function delete()
  {
    return false;
  }

  /**
   * Currently always validates because this class doesn't store any
   * original data.  It also can't save.
   *
   * @param boolean returns true
   */
  function validateChild()
  {
    return true;
  }

}
