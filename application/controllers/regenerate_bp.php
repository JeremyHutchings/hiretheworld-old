<?php
/**
 * the Regenerate_BP controller
 *
 * Controller that is ONLY used to regenerate bp_* tables.
 *
 * Access control to the entire class is done in the constructor.
 *
 * @package HTW
 */
class Regenerate_BP extends CI_Controller
{
  // list of tables to be renamed
  var $rename_list = array();

  public function __construct()
  {
    parent::__construct();

    // allow local access
    $SERVER_ADDR = $_SERVER['SERVER_ADDR'];
    $REMOTE_ADDR = $_SERVER['REMOTE_ADDR'];
    if ($SERVER_ADDR != $REMOTE_ADDR)
    {
      // allow keyed access to UPC code of crystal light.
      for ($i = 1; $i <= $this->uri->total_segments(); $i++)
      {
        $verification = $this->uri->segment($i);
        if ($verification === '6810006839')
        {
          // if we don't return, we'll eventually need to call exit()
          // inside the parent conditional
          return;
        }

      }

      // verification not found
      exit();
    }

  }

  public function index()
  {
    // no default handler for now
  }

  /**
   * this is the last public function in this controller: all subsequent
   * functions should be protected or private, and should be run from
   * this function
   */
  public function process($verification = null)
  {
    $this->createTable('bp_winners', '
      SELECT e.designer_id AS user_id, MAX(IF(w.confirmed IS null, e.date, w.confirmed)) AS date, COUNT(e.designer_id) AS count
      FROM dt_projects_winners AS w
      INNER JOIN dt_entries AS e ON w.entry_id = e.id
      INNER JOIN users AS u ON e.designer_id = u.id AND u.private = 0 AND u.banned = 0
      GROUP BY user_id;
    ', 'PRIMARY KEY (user_id)');

    $this->createTable('bp_entered', '
      SELECT e.designer_id AS user_id, MAX(IF(e.date = 0, p.start_date, e.date)) AS date, COUNT(e.designer_id) AS count
      FROM dt_entries AS e
      INNER JOIN dt_projects AS p ON e.project_id = p.id
      INNER JOIN users AS u ON e.designer_id = u.id AND u.private = 0 AND u.banned = 0
      WHERE e.deleted = 0 AND e.withdrawn = 0 AND e.private = 0
      GROUP BY user_id;
    ', 'PRIMARY KEY (user_id)');

    $this->createTable('bp_applicants', '
      SELECT user_id, MAX(date) AS date, COUNT(user_id) AS count
      FROM fr_contract_terms AS t
      INNER JOIN users AS u ON t.user_id = u.id AND u.private = 0 AND u.banned = 0
      WHERE user_id > 0
      GROUP BY user_id;
    ', 'PRIMARY KEY (user_id)');

    $this->createTable('bp_worked', '
      SELECT provider_id AS user_id, MAX(IF(end_date IS NULL, start_date, end_date)) AS date, COUNT(provider_id) AS count
      FROM fr_assignments AS f
      INNER JOIN users AS u ON f.provider_id = u.id AND u.private = 0 AND u.banned = 0
      GROUP BY provider_id;
    ', 'PRIMARY KEY (user_id)');

    $this->createTable('bp_freelancer', '
      SELECT id AS user_id, last_active AS date, 1 AS count
      FROM users
      WHERE user_type_id = 2 AND private = 0 AND banned = 0;
    ', 'PRIMARY KEY (user_id)');

    // list of all freelancers
    $this->createTable('bp_freelancers', '
      SELECT user_id FROM tmp_bp_winners
      UNION
      SELECT user_id FROM tmp_bp_entered
      UNION
      SELECT user_id FROM tmp_bp_applicants
      UNION
      SELECT user_id FROM tmp_bp_worked
      UNION
      SELECT user_id FROM tmp_bp_freelancer;
    ', 'PRIMARY KEY (user_id)');

    // freelancer stats
    $this->createTable('bp_freelancer_stats', '
      SELECT
        freelancers.user_id,
        winners.date AS winners_date,
        winners.count AS winners_count,
        entered.date AS entered_date,
        entered.count AS entered_count,
        applicants.date AS applicants_date,
        applicants.count AS applicants_count,
        worked.date AS worked_date,
        worked.count AS worked_count,
        freelancer.date AS freelancer_date,
        freelancer.count AS freelancer_count
      FROM tmp_bp_freelancers AS freelancers
      LEFT JOIN tmp_bp_winners AS winners ON freelancers.user_id = winners.user_id
      LEFT JOIN tmp_bp_entered AS entered ON freelancers.user_id = entered.user_id
      LEFT JOIN tmp_bp_applicants AS applicants ON freelancers.user_id = applicants.user_id
      LEFT JOIN tmp_bp_worked AS worked ON freelancers.user_id = worked.user_id
      LEFT JOIN tmp_bp_freelancer AS freelancer ON freelancers.user_id = freelancer.user_id;
    ', 'PRIMARY KEY (user_id)');

    // most recent addresses
    $this->createTable('bp_addresses', '
      SELECT a.user_id, a.city, a.state, a.country_id
      FROM tmp_bp_freelancers AS f
      INNER JOIN addresses AS a ON f.user_id = a.user_id
      WHERE a.change_date = (SELECT MAX(change_date) FROM addresses AS a2 WHERE f.user_id = a2.user_id)
      GROUP BY f.user_id;
    ', 'PRIMARY KEY (user_id)');

    // bulk rename temporary tables into real tables
    if (!$this->bulkRename())
    {
      // show grant
      $this->showGrant();
    }

  }

  /**
   * create (temporary)
   *
   * Creates a temporary version of table $name from $sql.  $sql is a
   * standard SELECT statement.
   *
   * If $options is not null, insert that AFTER the CREATE TABLE part of
   * the statement.  This should normally be used to specify the primary
   * key of the table.  For example, "PRIMARY KEY (user_id)".
   *
   * createTable adds $name into $rename_list if it is not already in
   * that array.  If a table with the same name as the temporary tabel
   * that will be created exists, the table will be dropped.
   *
   * Return false if query fails.
   *
   * @param string
   * @param string
   * @param string
   * @return boolean
   */
  protected function createTable($name, $sql, $options = null)
  {
    $name = trim($name);
    $sql = trim($sql);
    $options = trim($options);

    $sql = preg_replace('/([^;])\s*$/', '$1;', $sql);

    // drop table needs to be run separately from create table because
    // query() can only run one command at a time
    $this->db->query("DROP TABLE IF EXISTS tmp_{$name};");

    // wrap sql into a CREATE TABLE call
    $buf = '';
    $buf .= "CREATE TABLE tmp_{$name}";
    $buf .= (empty($options)) ? ' ' : "({$options})";
    $buf .= "ENGINE=MyISAM";
    $buf .= ' ';
    $buf .= $sql;

    // run sql
    if ($this->db->query($buf))
    {
      // keep track of $rename_list: processed at bulkRename()
      $this->rename_list[$name] = true;

      return true;
    }

    return false;
  }

  /**
   * bulk rename
   *
   * Bulk renames everything in the $rename_list.  This should be called
   * at the end of process.
   *
   * Return false on error (probably a privilege error)
   *
   * @return boolean
   */
  protected function bulkRename()
  {
    $rename_buf = array();
    $drop_buf = array();

    // rename * to old_* and tmp_* to *
    // - also create table if not exist
    foreach ($this->rename_list as $key => $value)
    {
      if (!$this->db->query("CREATE TABLE IF NOT EXISTS {$key} LIKE tmp_{$key};"))
      {
        return false;
      }

      $rename_buf[] = "{$key} TO old_{$key}";
      $rename_buf[] = "tmp_{$key} TO {$key}";

      $drop_buf[] = "old_{$key}";
    }

    if (!$this->db->query('RENAME TABLE ' . implode(',', $rename_buf) . ';'))
    {
      return false;
    }

    // drop old_* tables
    if (!$this->db->query('DROP TABLE IF EXISTS ' . implode(',', $drop_buf) . ';'))
    {
      return false;
    }

    return true;
  }

  /**
   * show grant query
   *
   * Show grant query to be run as root to allow current user to drop
   * and alter (temporary) tables
   */
  protected function showGrant()
  {
    // syntax is:
    // GRANT CREATE, DROP, ALTER ON <db>.<table> TO <user>;

    $database = $this->db->database;
    $username = $this->db->username;

    echo "<pre>\n";
    foreach ($this->rename_list as $key => $value)
    {
      echo "GRANT CREATE, DROP, ALTER ON `{$database}`.`{$key}` TO '{$username}'@'localhost';\n";
    }
    echo "</pre>\n";
  }

}
