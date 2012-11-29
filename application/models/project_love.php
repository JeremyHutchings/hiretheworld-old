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
 * project_id currently points to the project id in the system projects table.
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
   *
   * Make sure that votes balance after conversion and that the newest
   * vote is reflected even after conversion.
   *
   * Usually, $from is a session id string, and $to is an id from the
   * users table.  $project_id is the id to update.
   *
   * @param string
   * @param string
   * @param integer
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
   * Returns latest like by the user for a project.  If $project_id is
   * an integer, then return the date of the latest like, or false if
   * not liked.  If $project_id is an array, return an array of format
   * (project_id, date|false).
   *
   * $user is a string because it could also be a session id.
   *
   * @param  string
   * @param  integer|array
   * @return (date|false) | array
   */
  public static function statusByProject($user, $project_id)
  {
    if (empty($project_id))
    {
      return self::statusForUser($user);
    }

    $ci = &get_instance();
    $ci->load->helper('session');

    $user = sanitize_rating_user($user);

    $project_ids = sanitize_integer_array($project_id);
    $project_id_list = implode(',', $project_ids);

    $data = $ci->db->query("
      SELECT p.project_id, p.date
      FROM projects_loves AS p
      INNER JOIN
      (
        SELECT MAX(id) AS id
        FROM projects_loves
        WHERE
          user = '{$user}' AND
          project_id IN ({$project_id_list})
        GROUP BY project_id
      ) AS t ON p.id = t.id AND p.value = 1;
    ")->result();

    if (is_array($project_id))
    {
      $data = extract_array_from_array($data, 'project_id', 'date');

      $ret = array();
      foreach ($project_ids as $project_id)
      {
        $ret[$project_id] = (isset($data[$project_id])) ? $data[$project_id] : false;
      }

      return $ret;
    }
    else
    {
      return (count($data)) ? $data[0]->date : false;
    }

  }

  /**
   * return all loves from a user (does not return un-loved)
   *
   * $user is a string because it could also be a session id.  Return an
   * array of (project_id => date) where date is the latest date the
   * value changed.
   *
   * @param  string
   * @return array
   */
  public static function statusForUser($user)
  {
    $ci = &get_instance();

    $ci->load->helper('session');
    $user = sanitize_rating_user($user);

    return $ci->db->query("
      SELECT p.project_id, p.date
      FROM projects_loves AS p
      INNER JOIN
      (
        SELECT MAX(id) AS id
        FROM projects_loves
        WHERE user = '{$user}'
        GROUP BY project_id
      ) AS t ON p.id = t.id AND p.value = 1;
    ")->result();
  }

  /**
   * Returns number of unique likes for a project
   *
   * If an integer is passed in, return an integer.  If an array of
   * projects ids is passed in, return an associative array of project
   * ids and their counts.
   *
   * @param  integer|array $project_id [description]
   * @return integer|array
   */
  public static function countByProject($project_id)
  {
    if (empty($project_id))
    {
      return false;
    }

    $project_ids = sanitize_integer_array($project_id);
    $project_id_list = implode(',', $project_ids);

    $ci = &get_instance();
    $data = $ci->db->query("
      SELECT
        COUNT(*) AS cnt,
        project_id
      FROM projects_loves AS p
      INNER JOIN
      (
        SELECT MAX(id) AS id
        FROM projects_loves
        WHERE project_id IN ({$project_id_list})
        GROUP BY user, project_id
      ) AS t ON p.id = t.id AND p.value = 1
      GROUP BY project_id;
    ")->result();

    if (is_array($project_id))
    {
      $data = extract_array_from_array($data, 'project_id', 'cnt');

      $ret = array();
      foreach ($project_ids as $project_id)
      {
        $ret[$project_id] = (isset($data[$project_id])) ? $data[$project_id] : 0;
      }

      return $ret;
    }
    else
    {
      return (count($data)) ? $data[0]->cnt : 0;
    }

  }

}
