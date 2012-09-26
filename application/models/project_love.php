<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the project loves model
 *
 *
 * @package Application
 * @subpackage Models
 *
 *
 * The projects_loves table keeps track of "likes" a person makes on a project_id
 * project_id currently points to the project id in the system projects table, we
 * can modify this to add a type so anything can be "liked" (e.g. individual entries )
 *
 *  - Samson suggested that we can add a new column "entry_id" if we ever want to
 *    implement the like system for individual entries.
 *
 *  - All the queries would have to check for "where project_id IS NULL" because
 *    every row belongs to a project or an entry. not both.
 *
 * We are allowing a single like per person per project. However, the check is done
 * on the client/view side rather than the backend. For every click on the like button
 * a new row is created. This way we can track the user's interaction with the like
 * button as they like/un-like contests/entries/projects.
 *
 * The value field holds the value of the action.
 *   NULL => not rated
 *   1    => Like
 *   0    => UnLike
 */
class Project_Love extends BaseModel
{
  // db attributes;
  /** @var integer */
  public $id;
  /** @var integer project id from projects table*/
  public $project_id;
  /** @var string session_id || user_id */
  public $user;
  /** @var int value of the action **/
  public $value;
  /** @var datetime **/
  public $date;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;

  /** @var ledger constructor */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'projects_loves';
  }

  /**
   * Converts all votes from a user to a new user
   */
  public static function convert($from, $to, $project_id = null)
  {
    $m = new self();
    $ci = &get_instance();

    if( $project_id != null )
      $ci->db->where('project_id', $project_id);

    return $ci->db->where('user', $from)
                  ->set('user', $to)
                  ->update($m->_table);
  }

  /**
   * getLove  ( :D )
   *
   * Returns Latest Like by the user for a project
   * @param  int $project_id
   * @param  string $user
   */
  public static function getLove($project_id, $user)
  {
    $ci = &get_instance();

    if( empty($project_id) )
      return false;

    if( !is_array($project_id) )
      $project_id = array($project_id);

    $ci->load->helper('session');
    $user = sanitize_rating_user($user);
    $project_ids = implode(',', sanitize_integer_array($project_id));

    return $ci->db->query("
      SELECT p.*
      FROM projects_loves AS p
      INNER JOIN
      (
        SELECT MAX(id) AS id
        FROM projects_loves
        WHERE
          user = '{$user}' AND
          project_id IN ({$project_ids})
        GROUP BY project_id
      ) AS t ON p.id = t.id;
    ")->result();
  }

  public static function userLoves($user)
  {
    $ci = &get_instance();

    $ci->load->helper('session');
    $user = sanitize_rating_user($user);

    return $ci->db->query("
      SELECT p.*
      FROM projects_loves AS p
      INNER JOIN
      (
        SELECT MAX(id) AS id
        FROM projects_loves
        WHERE user = '{$user}'
        GROUP BY project_id
      ) AS t ON p.id = t.id;
    ")->result();
  }

  /**
   * Returns number of unique likes for a project
   * @param  integer|array $project_id [description]
   */
  public static function projectLoves($project_id)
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
      FROM projects_loves AS p
      INNER JOIN
      (
        SELECT MAX(id) AS id
        FROM projects_loves
        WHERE project_id IN ({$project_ids})
        GROUP BY user, project_id
      ) AS t ON p.id = t.id
      WHERE value = 1
      GROUP BY project_id;
    ")->result();
  }

}
