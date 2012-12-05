<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the project view model
 *
 * @package Application
 * @subpackage Models
 *
 * Each "view" (click) inserts a new row in the `projects_views` table.
 * Since we only want to keep track of one view per project per view the
 * compound key of project_id and user is unique.
 *
 * $project_id is a system project id.
 *
 *  - compound key ordering is (project_id, user) because we don't
 *    really care about each user's view history but will be doing
 *    mostly group by project_id and this way MySQL will be performing
 *    more efficiently.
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
   * Because we want unique project/user pairs we first *try* to update
   * the rows then delete all the ones that have not been updated.  The
   * rows that have not been updated will be a duplicate record for the
   * new project/user pair.
   *
   * Usually, $from is a session id string, and $to is an id from the
   * users table.
   *
   * @param string
   * @param string
   */
  public static function convert($from, $to)
  {
    $ci = &get_instance();

    $ci->load->helper('session');
    $to = sanitize_rating_user($to);
    $from = sanitize_rating_user($from);

    // because this is an update ignore, it will keep the record
    // associated with $to (this is usually the earlier date)
    $ci->db->query("
      UPDATE IGNORE projects_views SET `user` = '{$to}'
      WHERE `user` = '{$from}'
      ");

    // If we have any rows with the old user attached to, there has been
    // a duplicate
    $ci->db->query("DELETE FROM projects_views WHERE `user` = '{$from}'");
  }

  /**
   * Add a new view for the user project pair
   *
   * $user may be null because it is passed into sanitize_rating_user.
   *
   * @param string
   * @param int
   */
  public static function add($user, $project_id)
  {
    $ci = &get_instance();

    $ci->load->helper('session');
    $user = sanitize_rating_user($user);

    // because this is an insert ignore, it will keep the earlier date
    // if the same (project_id, user) pair is inserted again
    $time = dbtime();
    $ci->db->query("
      INSERT IGNORE INTO projects_views (`project_id`, `user`, `date`)
      VALUES ('{$project_id}', '{$user}', '{$time}')
    ");
  }

  /**
   * Returns the view date for a project
   *
   * Returns the view date for a project.  If $project_id is an integer,
   * then return the view date, or false if not viewed.  If $project_id
   * is an array, return an array of format (project_id => date|false).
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
        FROM projects_views AS p
        WHERE
          user = '{$user}' AND
          project_id IN ({$project_id_list});
      ")->result();

      $project_ids = is_array($project_id) ? $project_ids : (int)$project_id;
      return build_property_array_from_array($project_ids, $data, 'project_id', 'date');
    }, func_get_args());
  }

  /**
   * return all views from a user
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
        FROM projects_views AS p
        WHERE user = '{$user}';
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
        FROM projects_views
        WHERE project_id IN ({$project_id_list})
        GROUP BY project_id;
      ")->result();

      $project_ids = is_array($project_id) ? $project_ids : (int)$project_id;
      return build_property_array_from_array($project_ids, $data, 'project_id', 'cnt', 0);
    }, func_get_args());
  }

  /**
   * Returns number of unique views for a user over types:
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
        SELECT COUNT(*) AS value
        FROM projects_views AS c
        INNER JOIN projects AS p ON c.project_id = p.project_id AND p.project_type IN (2, 81, 82, 99) AND p.project_owner_id = {$user_id};
      ";

      $ci = &get_instance();
      return $ci->db->query($query)->row()->value;
    }, func_get_args());
  }

}
