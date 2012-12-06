<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the project loves model
 *
 * @package Application
 * @subpackage Models
 *
 * The projects_loves table keeps track of "likes" a person makes on a
 * project_id.
 *
 * $project_id is a system project id.
 *
 * We are allowing a single like per person per project. However, the
 * check is done on the client/view side rather than the backend. For
 * every click on the like button a new row is created. This way we can
 * track the user's interaction with the like button as they like /
 * un-like contests/entries/projects.
 *
 * The value field holds the value of the action.
 *   NULL => not rated
 *   1    => Like
 *   -1   => UnLike
 *
 * 'UnLikes' balance out 'Likes' so if we sum over the value column, we
 * should get the number of likes the project id received.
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
   * vote is reflected even after conversion.  Do this by deleting the
   * earlier vote if it is 1, and if there is also a later vote.  By
   * doing this, we are cancelling the earlier vote.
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
    $self = new self();
    $table = $self->_table;

    $ci = &get_instance();

    $to = sanitize_rating_user($to);
    $from = sanitize_rating_user($from);

    if (empty($project_id))
    {
      $query = "
        DELETE loves.*
        FROM `{$table}` AS loves
        INNER JOIN
        (
          SELECT loved.id
          FROM `{$table}` as loved
          INNER JOIN
          (
            SELECT LEAST(t1.id, t2.id) AS id
            FROM
            (
              SELECT user, project_id, MAX(id) AS id
              FROM `{$table}`
              WHERE user = '{$from}'
              GROUP BY project_id
            ) AS t1
            INNER JOIN
            (
              SELECT user, project_id, MAX(id) AS id
              FROM `{$table}`
              WHERE user = '{$to}'
              GROUP BY project_id
            ) AS t2 ON t1.project_id = t2.project_id
          ) AS t ON loved.id = t.id AND loved.value = 1
        ) AS t ON loves.id = t.id;
      ";

      $ci->db->query($query);

      return
        $ci->db
          ->where('user', $from)
          ->set('user', $to)
          ->update($table);
    }
    else
    {
      $project_id = (int)$project_id;

      $query = "
        DELETE loves.*
        FROM `{$table}` AS loves
        INNER JOIN
        (
          SELECT loved.id
          FROM `{$table}` as loved
          INNER JOIN
          (
            SELECT LEAST(t1.id, t2.id) AS id
            FROM
            (
              SELECT user, project_id, MAX(id) AS id
              FROM `{$table}`
              WHERE user = '{$from}' AND project_id = '{$project_id}'
            ) AS t1
            INNER JOIN
            (
              SELECT user, project_id, MAX(id) AS id
              FROM `{$table}`
              WHERE user = '{$to}' AND project_id = '{$project_id}'
            ) AS t2 ON t1.project_id = t2.project_id
          ) AS t ON loved.id = t.id AND loved.value = 1
        ) AS t ON loves.id = t.id;
      ";

      $ci->db->query($query);

      return
        $ci->db
          ->where('user', $from)
          ->where('project_id', $project_id)
          ->set('user', $to)
          ->update($table);
    }

  }

  /**
   * get the last state of the ($user, $project_id) pair
   *
   * $user may be null because it is passed into sanitize_rating_user.
   *
   * Return one of -1, 0, 1.
   *
   * @param string
   * @param int
   * @return int
   */
  public static function last($user, $project_id)
  {
    $ci = &get_instance();
    $ci->load->helper('session');

    $user = sanitize_rating_user($user);
    $project_id = (int)$project_id;

    $data = $ci->db->query("
      SELECT *
      FROM projects_loves AS p
      INNER JOIN
      (
        SELECT MAX(id) AS id
        FROM projects_loves
        WHERE
          user = '{$user}' AND
          project_id = '{$project_id}'
        GROUP BY project_id
      ) AS t ON p.id = t.id;
    ")->result();

    return (count($data)) ? (int)$data[0]->value : 0;
  }

  /**
   * Add a new vote for the user project pair
   *
   * Enforce that the new state is different from the last state.  If
   * the new state is the same, don't record it, but return true anyway
   * for compatibility with existing behavior.
   *
   * $user may be null because it is passed into sanitize_rating_user.
   *
   * @param string
   * @param int
   * @param bool
   * @return bool
   */
  public static function add($user, $project_id, $unlike = false)
  {
    $state = ($unlike) ? -1 : 1;
    $last_state = self::last($user, $project_id);
    if ($last_state == $state)
    {
      return true;
    }

    $ci = &get_instance();
    $ci->load->helper('session');

    $self = new self;
    $self->user = sanitize_rating_user($user);
    $self->project_id = (int)$project_id;
    $self->value = $state;
    $self->date = dbtime();

    return $self->save();
  }

  /**
   * getLove  ( :D )
   *
   * Returns latest like by the user for a project.  If $project_id is
   * an integer, then return the date of the latest like, or false if
   * not liked.  If $project_id is an array, return an array of format
   * (project_id => date|false).
   *
   * $user is a string because it could also be a session id.
   * $user may be null because it is passed into sanitize_rating_user.
   *
   * @param  string
   * @param  integer|array
   * @return (date|false) | array
   */
  public static function statusByProject($user, $project_id)
  {
    $self = new self;
    return self::scache(__METHOD__, function($user, $project_id) use ($self) {
      if (empty($project_id))
      {
        return $self::statusForUser($user);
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

      $project_ids = is_array($project_id) ? $project_ids : (int)$project_id;
      return build_property_array_from_array($project_ids, $data, 'project_id', 'date');
    }, func_get_args());
  }

  /**
   * return all loves from a user (does not return un-loved)
   *
   * $user is a string because it could also be a session id.  Return an
   * array of (project_id => date) where date is the latest date the
   * value changed.
   *
   * $user may be null because it is passed into sanitize_rating_user.
   *
   * @param  string
   * @return array
   */
  public static function statusForUser($user)
  {
    return self::scache(__METHOD__, function($user) {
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
    }, func_get_args());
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
    return self::scache(__METHOD__, function($project_id) {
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

      $project_ids = is_array($project_id) ? $project_ids : (int)$project_id;
      return build_property_array_from_array($project_ids, $data, 'project_id', 'cnt', 0);
    }, func_get_args());
  }

  /**
   * Returns number of unique likes for a user over types:
   * - 2, 81, 82, 99
   *
   * @param  integer
   * @return integer
   */
  public static function countForUser($user_id)
  {
    return self::scache(__METHOD__, function($user_id) {
      $user_id = (is_object($user_id) && ($user_id instanceof HTW_User)) ? $user_id->id : (int)$user_id;
      if (empty($user_id))
      {
        return 0;
      }

      $query = "
        SELECT SUM(value) AS value
        FROM projects_loves AS c
        INNER JOIN projects AS p ON c.project_id = p.project_id AND p.project_type IN (2, 81, 82, 99) AND p.project_owner_id = {$user_id};
      ";

      $ci = &get_instance();
      $loves = $ci->db->query($query)->row()->value;
      return (!is_numeric($loves) ? 0 : $loves);
    }, func_get_args());
  }

}
