<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the project loves model
 *
 *
 * @package Application
 * @subpackage Models
 *
 * Each "view" (click) inserts a new row in the `projects_views` table. Since we
 * only want to keep track of one view per project per view the compound key of project_id
 * and user is unique.
 *
 *  - compound key ordering is (project_id, user) because we don't really care about
 *    each user's view history but will be doing mostly group by project_id and this
 *    way MySQL will be performing more efficiently.
 *
 */
class Project_View extends BaseModel
{
  // db attributes;
  /** @var integer project id from projects table*/
  public $project_id;
  /** @var string session_id || user_id */
  public $user;
  /** @var datetime **/
  public $date;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;

  /** @var ledger constructor */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'projects_views';
  }

  /**
   * Converts all views from a user to a new user
   *
   * Because we want unique project/user pairs we first *try* to update the rows
   * then delete all the ones that have not been updated ( meaning there is a
   * duplicate record for the new project/user pair )
   */
  public static function convert($from, $to)
  {
    $ci = &get_instance();

    $ci->load->helper('session');
    $to = sanitize_rating_user($to);
    $from = sanitize_rating_user($from);

    $ci->db->query("
      UPDATE IGNORE projects_views SET `user` = '" . $to . "'
      WHERE `user` = '" . $from . "'
      ");

    // If we have any rows with the old user attached to, there has been a duplicate
    $ci->db->query("DELETE FROM projects_views WHERE `user` = '" . $from . "'");
  }

  /**
   * [addView description]
   * @param [type] $project_id [description]
   * @param [type] $user       [description]
   */
  public static function addView($project_id, $user)
  {
    $ci = &get_instance();

    $ci->load->helper('session');
    $user = sanitize_rating_user($user);

    $ci->db->query("
      INSERT IGNORE INTO projects_views (`project_id`,`user`,`date`)
      VALUES ('" . $project_id . "', '" . $user . "', '" . dbtime() . "')
    ");
  }

  /**
   * Returns number of unique likes for a project
   * @param  integer|array $project_id [description]
   */
  public static function projectViews($project_id)
  {
    $ci = &get_instance();

    if( empty($project_id) )
      return false;

    if( !is_array($project_id) )
      $project_id = array($project_id);

    $project_ids = implode(',', sanitize_integer_array($project_id));

    return $ci->db->query("
      SELECT
        COUNT(*) AS cnt,
        project_id
      FROM projects_views
      WHERE project_id IN ({$project_ids})
      GROUP BY project_id;
    ")->result();
  }

}
