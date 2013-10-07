<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * the Regenerate_BP controller
 *
 * Controller that is ONLY used to regenerate bp_* tables.
 *
 * See google doc 'browse people scope document' for documentation on
 * each table.
 *
 * Script authentication by script_auth helper in constructor.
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

    $this->load->helper('script_auth');
    script_auth();

    // disable session batch write because we make echo a lot in this
    // controller, this controller isn't meant for normal users
    $ci->session->batch_write = false;
  }

  public function index()
  {
    // no default handler for now
  }

  /**
   * process table for online? queries
   *
   * Online users are defined as active within the last 5 minutes.
   */
  public function process_online($verification = null)
  {
    // bp_online is optimized to only consider the last 24 hours of
    // session_length.  The sub-select exists to let mysql create a
    // smaller temporary table using the index on 'modified'.
    // ** This is a MEMORY table! **
    $this->createTable('bp_online', '
      SELECT
        t.user_id,
        MAX(t.modified) AS modified,
        TIMESTAMPDIFF(SECOND, MAX(t.modified), \''.dbtime().'\') AS atdf,
        IF(TIMESTAMPDIFF(SECOND, MAX(t.modified), \''.dbtime().'\') < (5 * 60), 1, 0) AS online

      FROM
      (
        SELECT * FROM session_length where modified > TIMESTAMPADD(HOUR, -24, \''.dbtime().'\')
      ) AS t

      GROUP BY t.user_id;
    ', 'PRIMARY KEY (user_id)', 'MEMORY');

    // bulk rename temporary tables into real tables
    if (!$this->bulkRename())
    {
      // show grant
      $this->showGrant();
    }

  }

  /**
   * process table to track users by ip address
   *
   * Go through sessions table to extract user_id's, last_activity, and
   * ip_address'es.  Only make a list of user_id's associated with
   * ip_address'es.  ipgeo_id will be populated by another handler.
   */
  public function process_iptracking($verification = null)
  {
    // last modified time from bp_iptrack
    $modified = $this->db->select_max('modified')->get('bp_iptrack')->row()->modified;
    $modified = (empty($modified)) ? 0 : strtotime($modified);

    // maximum modified date within last 30 minutes
    $iptrack_results = $this->db->select('user_id, ip_address')->select_max('id')->select_max('modified')->where('modified >', dbtime(time() - (30 * 60)))->group_by('user_id, ip_address')->get('bp_iptrack')->result();

    // consolidate ip tracks for easier lookup
    $iptracks = array();
    foreach ($iptrack_results as $iptrack)
    {
      $iptracks[$iptrack->user_id][$iptrack->ip_address] = (object)array('id' => $iptrack->id, 'modified' => $iptrack->modified);
    }

    // data to insert into bp_iptrack
    $iptrack_insert = array();

    // query from session table where last_activity > $modified
    // - if we need more speed, we can store the ip address in the
    //   session_length table and query off that instead
    // - currently, we don't do that to keep the session_length table as
    //   small as possible
    $sessions = $this->db->select('ip_address, last_activity, user_data')->like('user_data', 'auth_user_id')->where('last_activity >', $modified)->get('sessions')->result();
    foreach ($sessions as $session)
    {
      $userdata = unserialize($session->user_data);

      // exclude admin logged in as
      if (!empty($userdata['admin_id']))
      {
        continue;
      }

      $user_id = (int)$userdata['auth_user_id'];
      $modified = dbtime($session->last_activity);
      $ip_address = ip2long($session->ip_address);

      if (isset($iptracks[$user_id][$ip_address]))
      {
        if ($iptracks[$user_id][$ip_address]->modified < $modified)
        {
          // immediate update
          $this->db->where('id', $iptracks[$user_id][$ip_address]->id)->update('bp_iptrack', array('modified' => $modified));
        }

      }
      else
      {
        // buffer batch inserts
        $iptrack_insert[] = array(
          'user_id' => $user_id,
          'time_begin' => $modified,
          'modified' => $modified,
          'ip_address' => $ip_address,
        );
      }

    }

    // batch insert
    if (!empty($iptrack_insert))
    {
      $this->db->insert_batch('bp_iptrack', $iptrack_insert);
    }

  }

  /**
   * populate ipgeo_id column of bp_iptrack
   *
   * Go through all rows in bp_iptrack with ip_geo is null and populate
   * them by calling geolocation on the ip_address.  We should limit to
   * maybe 50 addresses per call because our provider doesn't give us
   * that many calls per day.
   *
   * The current working limit is 10 lookups per call, but this function
   * is expected to be called once a minute.
   */
  public function process_ipgeo($verification = null)
  {
    // how many times we should do a geolocation lookup per call
    $geo_lookup_count = 10;

    $this->load->library('ip_validation');

    $results = $this->db->where('ipgeo_id', null)->limit($geo_lookup_count)->get('bp_iptrack')->result();
    foreach ($results as $result)
    {
      $ip_address = $result->ip_address;

      // lookup ip address to see if a recent lookup exists
      // - 'recent' == 1 week because ip addreses don't change that
      //   frequently
      $cached_ip_address = $this->db->where('ip_address', $ip_address)->where('modified >', dbtime(time() - (7 * 24 * 60 * 60)))->order_by('modified DESC')->limit(1)->get('bp_ipgeo')->row();
      if (empty($cached_ip_address))
      {
        // lookup new ip address
        $ipgeo_id = null;
        if ($this->ip_validation->ip_geolocate($ip_address))
        {
          $data = $this->ip_validation->data_ipgeo();

          // search bp_geo to find a match
          $this->db->where('ip_address', $ip_address)->where('city', $data->city)->where('region', $data->region)->where('country', $data->country);
          $this->db->from('bp_geo')->join('bp_ipgeo', 'bp_ipgeo.id = bp_geo.id');
          $this->db->order_by('bp_ipgeo.modified DESC')->limit(1);
          $row = $this->db->select('bp_ipgeo.id')->get()->row();

          if (empty($row))
          {
            // create a new bp_ipgeo row

            // find a match with an existing bp_geo or create a new
            // bp_geo row
            $this->db->where('city', $data->city)->where('region', $data->region)->where('country', $data->country);
            $this->db->order_by('modified DESC')->limit(1);
            $row = $this->db->get('bp_geo')->row();

            if (empty($row))
            {
              // need to create a new bp_geo row
              $this->db->insert('bp_geo', array(
                'modified' => dbtime(),
                'city' => $data->city,
                'region' => $data->region,
                'country' => $data->country,
                'lat' => $data->lat,
                'long' => $data->long,
              ));

              $geo_id = $this->db->insert_id();
            }
            else
            {
              // get index to existing bp_geo row
              $geo_id = $row->id;
            }

            $this->db->insert('bp_ipgeo', array(
              'ip_address' => $ip_address,
              'modified' => dbtime(),
              'geo_id' => $geo_id,
            ));

            $ipgeo_id = $this->db->insert_id();
          }
          else
          {
            // a bp_ipgeo row exists
            $this->db->where('id', $row->id)->update('bp_ipgeo', array('modified' => time()));
            $ipgeo_id = $row->id;
          }

        }

      }
      else
      {
        // attach existing ip address
        $ipgeo_id = $cached_ip_address->id;
      }

      if (!empty($ipgeo_id))
      {
        $this->db->where('id', $result->id)->update('bp_iptrack', array('ipgeo_id' => $ipgeo_id));
      }

    }

  }

  /**
   * create summary stats for elite designers
   *
   * Only needs to be run about once per day since these numbers should
   * not change much.
   *
   */
  public function process_elite($verification = null)
  {
    // Elite designers are currently defined as meeting at least one of:
    // - has won at least 4 times
    // - has won at least $1000
    // - has at least 30 entries rated >= 4
    $this->createTable('bp_elite_freelancers', '
    SELECT user_id, MIN(level) AS level
    FROM
    (
      SELECT user_id, 1 AS level
      FROM bp_earned
      WHERE dt_count >= 4

      UNION ALL

      SELECT user_id, 2 AS level
      FROM bp_earned
      WHERE dt_amount >= 1000

      UNION ALL

      SELECT user_id, 3 AS level
      FROM bp_ch_summary
      WHERE g4_count >= 30
    ) as t
    GROUP BY t.user_id;
    ', 'PRIMARY KEY (user_id)', null, 'bp_earned, bp_ch_summary');

    // list of contests won by elite designers
    $this->createTable('bp_elite_contests', '
      SELECT DISTINCT p.project_id
      FROM dt_entries AS e
      INNER JOIN bp_elite_freelancers AS f on e.designer_id = f.user_id
      INNER JOIN projects AS p ON e.project_id = p.project_job_id AND p.project_type = 2 AND p.project_deleted = 0 AND p.project_fraud = 0
      WHERE is_winner = 1;
    ', 'PRIMARY KEY (project_id)');

    // raw entry data for elite users
    $this->createTable('bp_elite_entries', '
      SELECT t1.user_id, t1.project_id, t1.count, t1.count / t2.count AS ratio
      FROM
      (
        SELECT p.project_id, f.user_id, COUNT(*) AS count
        FROM dt_entries AS e
        INNER JOIN bp_elite_freelancers AS f ON e.designer_id = f.user_id
        INNER JOIN projects AS p ON e.project_id = p.project_job_id AND p.project_type = 2 AND p.project_deleted = 0 AND p.project_fraud = 0
        GROUP BY p.project_id, f.user_id
      ) AS t1
      INNER JOIN
      (
        SELECT p.project_id, COUNT(*) AS count
        FROM dt_entries AS e
        INNER JOIN projects AS p ON e.project_id = p.project_job_id AND p.project_type = 2 AND p.project_deleted = 0 AND p.project_fraud = 0
        GROUP BY p.project_id
      ) AS t2 ON t1.project_id = t2.project_id;
    ', 'PRIMARY KEY (project_id, user_id)');


    // how many entries does it take elite designers to win a contest
    // for the contests they compete in?
    $this->createTable('bp_elite_contest_summary', '
      SELECT * FROM
      (
        SELECT
          e.project_id,
          COUNT(user_id) AS freelancer_count,
          SUM(count) as entry_count,
          SUM(ratio) AS ratio,
          1 AS elite_winner

        FROM bp_elite_entries AS e
        INNER JOIN bp_elite_contests AS c on e.project_id = c.project_id
        GROUP BY e.project_id

        UNION

        SELECT
          e.project_id,
          COUNT(user_id) AS freelancer_count,
          SUM(count) as entry_count,
          SUM(ratio) AS ratio,
          0 AS elite_winner

        FROM bp_elite_entries AS e
        INNER JOIN projects AS p ON e.project_id = p.project_id AND p.project_deleted = 0 AND p.project_fraud = 0
        LEFT JOIN bp_elite_contests AS c on e.project_id = c.project_id
        WHERE c.project_id IS NULL
        GROUP BY e.project_id
      ) AS t
      ORDER by t.project_id;
    ', 'PRIMARY KEY (project_id)');

    // use the following query to find the overall ratio of entries for
    // contests where elite designers win:
    // SELECT SUM(entry_count) / SUM(entry_count / ratio) FROM bp_elite_contest_summary WHERE elite_winner = 1

    // bulk rename temporary tables into real tables
    if (!$this->bulkRename())
    {
      // show grant
      $this->showGrant();
    }

  }

  /**
   * This is the last public function in this controller: all subsequent
   * functions should be protected or private, and should be run from
   * this function.
   *
   * Remember to refer to bp_* tables as tmp_bp_* because these tables
   * have not been renamed yet.
   */
  public function process($verification = null)
  {
    // create tables
    $this->process_counters();
    $this->process_earned();
    $this->process_comments();
    $this->process_ratings();
    $this->process_entries();
    $this->process_social();
    $this->process_skills();
    $this->process_session();
    $this->process_payments();
    $this->process_misc();

    $this->process_search();
    $this->process_project_stats();

    // bulk rename temporary tables into real tables
    if (!$this->bulkRename())
    {
      // show grant
      $this->showGrant();
    }

  }

  /**
   * counters
   * - must be run first because this is where we create the list of all
   *   freelancers in the system
   */
  protected function process_counters()
  {
    $this->createTable('bp_winners', '
      SELECT
        e.designer_id AS user_id,
        MIN(IF(e.date = "0000-00-00 00:00:00", w.confirmed, COALESCE(e.date, w.confirmed))) AS mdate,
        MAX(COALESCE(w.confirmed, e.date)) AS date,
        COUNT(e.designer_id) AS count

      FROM dt_projects_winners AS w
      INNER JOIN dt_entries AS e ON w.entry_id = e.id
      INNER JOIN users AS u ON e.designer_id = u.id AND u.private = 0 AND u.banned = 0 AND u.exclude_from_analytics = 0
      GROUP BY user_id;
    ', 'PRIMARY KEY (user_id)');

    $this->createTable('bp_entered', '
      SELECT
        e.designer_id AS user_id,
        CASE
          WHEN p.start_date = "0000-00-00 00:00:00" THEN GREATEST(e.date, u.registration_date)
          WHEN e.date = "0000-00-00 00:00:00" THEN GREATEST(p.start_date, u.registration_date)
          WHEN p.start_date < u.registration_date THEN GREATEST(e.date, u.registration_date)
          ELSE GREATEST(LEAST(e.date, p.start_date), u.registration_date)
        END AS mdate,
        MAX(GREATEST(e.date, p.start_date, u.registration_date)) AS date,
        COUNT(e.designer_id) AS count,
        COUNT(DISTINCT e.project_id) AS contest_count

      FROM dt_entries AS e
      INNER JOIN dt_projects AS p ON e.project_id = p.id
      INNER JOIN users AS u ON e.designer_id = u.id AND u.private = 0 AND u.banned = 0 AND u.exclude_from_analytics = 0
      WHERE e.deleted = 0 AND e.withdrawn = 0 AND e.private = 0
      GROUP BY user_id;
    ', 'PRIMARY KEY (user_id)');

    $this->createTable('bp_applicants', '
      SELECT
        user_id,
        MIN(date) AS mdate,
        MAX(date) AS date,
        COUNT(user_id) AS count

      FROM fr_contract_terms AS t
      INNER JOIN users AS u ON t.user_id = u.id AND u.private = 0 AND u.banned = 0 AND u.exclude_from_analytics = 0
      WHERE user_id > 0
      GROUP BY user_id;
    ', 'PRIMARY KEY (user_id)');

    $this->createTable('bp_worked', '
      SELECT provider_id AS user_id,
        CAST(IF(u.vo_last_update IS NULL, MIN(COALESCE(start_date, end_date)), LEAST(MIN(COALESCE(start_date, end_date)), u.vo_last_update)) AS DATETIME) AS mdate,
        CAST(IF(u.vo_last_update IS NULL, MAX(COALESCE(end_date, start_date)), GREATEST(MAX(COALESCE(end_date, start_date)), u.vo_last_update)) AS DATETIME) AS date,
        COUNT(provider_id) AS count

      FROM fr_assignments AS f
      INNER JOIN users AS u ON f.provider_id = u.id AND u.private = 0 AND u.banned = 0 AND u.exclude_from_analytics = 0
      GROUP BY provider_id;
    ', 'PRIMARY KEY (user_id)');

    // list of invited users
    $this->createTable('bp_invited', '
      SELECT
        t.freelancer_id AS user_id,
        MIN(t.date) AS mdate,
        MAX(t.date) AS date,
        COUNT(*) AS count,
        SUM(t.count) AS total_invites

      FROM
      (
        SELECT c.provider_id AS freelancer_id, j.owner_id AS employer_id, COUNT(*) AS count, MAX(activity_date) AS date
        FROM fr_jobs AS j
        INNER JOIN fr_candidates AS c ON j.id = c.job_id
        INNER JOIN users AS u ON c.provider_id = u.id
        WHERE c.invited != 0 AND u.private = 0 AND u.banned = 0 AND u.exclude_from_analytics = 0
        GROUP BY c.provider_id, j.owner_id
      ) AS t

      GROUP BY t.freelancer_id;
    ', 'PRIMARY KEY (user_id)');

    $this->createTable('bp_freelancer', '
      SELECT
        id AS user_id,
        last_active AS date,
        1 AS count

      FROM users
      WHERE user_type_id = 2 AND private = 0 AND banned = 0 AND exclude_from_analytics = 0;
    ', 'PRIMARY KEY (user_id)');

    // list of all freelancers
    $this->createTable('bp_freelancers', '
      SELECT user_id FROM bp_winners
      UNION
      SELECT user_id FROM bp_entered
      UNION
      SELECT user_id FROM bp_applicants
      UNION
      SELECT user_id FROM bp_worked
      UNION
      SELECT user_id FROM bp_invited
      UNION
      SELECT user_id FROM bp_freelancer;
    ', 'PRIMARY KEY (user_id)');

    // number of entries before winning
    $this->createTable('bp_entries_before_winner', '
      SELECT e.designer_id AS user_id, COUNT(*) AS count

      FROM dt_entries AS e
      INNER JOIN
      (
        SELECT
          e.designer_id AS user_id,
          MIN(entry_id) AS entry_id

        FROM dt_projects_winners AS w
        INNER JOIN dt_entries AS e ON w.entry_id = e.id
        INNER JOIN users AS u ON e.designer_id = u.id
        INNER JOIN projects AS p ON e.project_id = p.project_job_id AND p.project_type = 2 AND p.project_fraud = 0
        WHERE e.deleted = 0 AND u.private = 0 AND u.banned = 0 AND u.exclude_from_analytics = 0
        GROUP BY e.designer_id
      ) AS t ON e.designer_id = t.user_id AND e.id <= t.entry_id

      GROUP BY e.designer_id;
    ', 'PRIMARY KEY (user_id)');

    // freelancer stats
    $this->createTable('bp_freelancer_stats', '
      SELECT
        freelancers.user_id,
        winners.mdate AS winners_mdate,
        winners.date AS winners_date,
        winners.count AS winners_count,
        entered.mdate AS entered_mdate,
        entered.date AS entered_date,
        entered.count AS entered_count,
        entered.contest_count AS entered_contest_count,
        applicants.mdate AS applicants_mdate,
        applicants.date AS applicants_date,
        applicants.count AS applicants_count,
        worked.mdate AS worked_mdate,
        worked.date AS worked_date,
        worked.count AS worked_count,
        invited.mdate AS invited_mdate,
        invited.date AS invited_date,
        invited.count AS invited_count,
        invited.total_invites AS invited_total,
        freelancer.last_active AS last_active_date,
        freelancer.registration_date AS registration_date,
        CASE
          WHEN entered.mdate IS NULL AND applicants.mdate IS NULL THEN NULL
          WHEN entered.mdate IS NULL THEN ABS(TIMESTAMPDIFF(SECOND, freelancer.registration_date, applicants.mdate))
          WHEN applicants.mdate IS NULL THEN ABS(TIMESTAMPDIFF(SECOND, freelancer.registration_date, entered.mdate))
          ELSE ABS(TIMESTAMPDIFF(SECOND, freelancer.registration_date, LEAST(entered.mdate, applicants.mdate)))
        END AS time_to_entered,
        CASE
          WHEN winners.mdate IS NULL AND worked.mdate IS NULL THEN NULL
          WHEN winners.mdate IS NULL THEN ABS(TIMESTAMPDIFF(SECOND, freelancer.registration_date, worked.mdate))
          WHEN worked.mdate IS NULL THEN ABS(TIMESTAMPDIFF(SECOND, freelancer.registration_date, winners.mdate))
          ELSE ABS(TIMESTAMPDIFF(SECOND, freelancer.registration_date, LEAST(winners.mdate, worked.mdate)))
        END AS time_to_worked,
        CASE
          WHEN winners.mdate IS NULL THEN NULL
          ELSE ABS(TIMESTAMPDIFF(SECOND, freelancer.registration_date, winners.mdate))
        END AS time_to_won,
        entries_before_winner.count AS entries_before_winner,
        CASE
          WHEN entered.count IS NULL OR winners.count IS NULL THEN NULL
          ELSE entered.count / winners.count
        END AS entries_per_winner

      FROM bp_freelancers AS freelancers
      LEFT JOIN bp_winners AS winners ON freelancers.user_id = winners.user_id
      LEFT JOIN bp_entered AS entered ON freelancers.user_id = entered.user_id
      LEFT JOIN bp_applicants AS applicants ON freelancers.user_id = applicants.user_id
      LEFT JOIN bp_worked AS worked ON freelancers.user_id = worked.user_id
      LEFT JOIN bp_invited AS invited ON freelancers.user_id = invited.user_id
      LEFT JOIN bp_entries_before_winner AS entries_before_winner ON freelancers.user_id = entries_before_winner.user_id
      LEFT JOIN users AS freelancer ON freelancers.user_id = freelancer.id;
    ', 'PRIMARY KEY (user_id)');

    $this->createAbsTimeDiff('bp_freelancer_stats', 'user_id', array(
      'winners_date',
      'entered_date',
      'applicants_date',
      'worked_date',
      'invited_date',
      'last_active_date',
      'registration_date',
    ));

    $this->createUserNormalizedFields('bp_freelancer_stats', 'user_id', array(
      'winners_count',
      'entered_count',
      'applicants_count',
      'worked_count',
      'invited_count',
      'time_to_entered',
      'time_to_worked',
      'time_to_won',
      'entries_before_winner',
      'entries_per_winner',
    ));

    // employers
    $this->createTable('bp_employer_jobs', '
      SELECT t.*

      FROM
      (
        SELECT d.owner_id AS user_id, p.project_id, COALESCE(p.project_modified, p.project_date) AS date, "c" AS type, d.mkt_material_checked, d.show_in_wrapup
        FROM dt_projects AS d
        INNER JOIN projects AS p ON d.id = p.project_job_id AND p.project_type = 2 AND p.project_deleted = 0 AND p.project_fraud = 0
        WHERE d.start_date IS NOT NULL AND d.deleted = 0 AND d.refunded = 0 AND d.status IN (3, 4)

        UNION

        SELECT d.owner_id AS user_id, p.project_id, COALESCE(p.project_modified, p.project_date) AS date, "d" AS type, d.mkt_material_checked, d.show_in_wrapup
        FROM dt_projects AS d
        INNER JOIN projects AS p ON d.id = p.project_job_id AND p.project_type = 2 AND p.project_deleted = 0 AND p.project_fraud = 0
        WHERE d.start_date IS NOT NULL AND d.deleted = 0 AND d.refunded = 0 AND d.status IN (2, 3, 4)

        UNION

        SELECT j.owner_id AS user_id, p.project_id, COALESCE(p.project_modified, p.project_date) AS date, "j" AS type, 0 AS mkt_material_checked, 0 AS show_in_wrapup
        FROM fr_jobs AS j
        INNER JOIN projects AS p ON j.id = p.project_job_id AND p.project_type = 3 AND p.project_deleted = 0 AND p.project_fraud = 0
        WHERE j.deleted = 0 AND j.approved = 1 AND j.status IN (2, 4)
        HAVING date IS NOT NULL

        UNION

        SELECT j.owner_id AS user_id, p.project_id, COALESCE(p.project_modified, p.project_date) AS date, "a" AS type, 0 AS mkt_material_checked, 0 AS show_in_wrapup
        FROM fr_assignments AS f
        INNER JOIN fr_jobs AS j ON f.job_id = j.id
        INNER JOIN projects AS p ON j.id = p.project_job_id AND p.project_type = 3 AND p.project_deleted = 0 AND p.project_fraud = 0
      ) AS t

      INNER JOIN users AS u ON t.user_id = u.id
      WHERE u.private = 0 AND u.banned = 0 AND u.exclude_from_analytics = 0;
    ', 'KEY (user_id), KEY (project_id)');

    $this->createTable('bp_employer_stats', '
      SELECT
        e.user_id AS user_id,
        c.count AS c_count,
        c.mdate AS c_mdate,
        c.date AS c_date,
        c.mcount AS c_mcount,
        c.wcount AS c_wcount,
        d.count AS d_count,
        d.mdate AS d_mdate,
        d.date AS d_date,
        d.mcount AS d_mcount,
        d.wcount AS d_wcount,
        j.count AS j_count,
        j.mdate AS j_mdate,
        j.date AS j_date,
        a.count AS a_count,
        a.mdate AS a_mdate,
        a.date AS a_date,
        COALESCE(d.count, 0) + COALESCE(jc.count, 0) AS count,
        e.mdate AS mdate,
        e.date AS date,
        e.last_active AS last_active_date,
        e.registration_date,
        TIMESTAMPDIFF(SECOND, e.registration_date, e.mdate) AS time_to_hire

      FROM
      (
        SELECT user_id, COUNT(*) AS count, MIN(date) AS mdate, MAX(date) AS date, MAX(registration_date) AS registration_date, MAX(last_active) AS last_active
        FROM bp_employer_jobs AS e
        INNER JOIN users AS u ON e.user_id = u.id
        GROUP BY user_id
      ) AS e

      LEFT JOIN
      (
        SELECT user_id, COUNT(*) AS count, MIN(date) AS mdate, MAX(date) AS date, SUM(mkt_material_checked) AS mcount, SUM(show_in_wrapup) AS wcount
        FROM bp_employer_jobs
        WHERE type = "c"
        GROUP BY user_id
      ) AS c ON e.user_id = c.user_id

      LEFT JOIN
      (
        SELECT user_id, COUNT(*) AS count, MIN(date) AS mdate, MAX(date) AS date, SUM(mkt_material_checked) AS mcount, SUM(show_in_wrapup) AS wcount
        FROM bp_employer_jobs
        WHERE type = "d"
        GROUP BY user_id
      ) AS d ON e.user_id = d.user_id

      LEFT JOIN
      (
        SELECT user_id, COUNT(*) AS count, MIN(date) AS mdate, MAX(date) AS date
        FROM bp_employer_jobs
        WHERE type = "j"
        GROUP BY user_id
      ) AS j ON e.user_id = j.user_id

      LEFT JOIN
      (
        SELECT user_id, COUNT(*) AS count, MIN(date) AS mdate, MAX(date) AS date
        FROM bp_employer_jobs
        WHERE type = "a"
        GROUP BY user_id
      ) AS a ON e.user_id = a.user_id

      LEFT JOIN
      (
        SELECT t.user_id, COUNT(*) AS count, MIN(date) AS mdate, MAX(date) AS date
        FROM
        (
          SELECT user_id, project_id, COUNT(*) AS count, MIN(date) AS mdate, MAX(date) AS date FROM bp_employer_jobs
          WHERE type IN ("j", "a")
          GROUP BY user_id, project_id
        ) AS t
        GROUP BY t.user_id
      ) AS jc ON e.user_id = jc.user_id;
    ', 'PRIMARY KEY (user_id)');

    $this->createAbsTimeDiff('bp_employer_stats', 'user_id', array(
      'c_date',
      'd_date',
      'j_date',
      'a_date',
      'date',
      'last_active_date',
      'registration_date',
    ));

    $this->createUserNormalizedFields('bp_employer_stats', 'user_id', array(
      'c_count',
      'd_count',
      'j_count',
      'a_count',
      'count',
      'time_to_hire',
    ));
  }

  /**
   * earned
   */
  protected function process_earned()
  {
    // total earned per contract
    $this->createTable('bp_fr_earned', '
      SELECT p.project_owner_id AS employer_id, a.provider_id AS freelancer_id, p.project_id, SUM(IF(l.attr = 4, -1, 1) * l.debit) AS amount, MAX(l.modified) AS date
      FROM ledger AS l
      INNER JOIN projects AS p ON l.project_id = p.project_id AND p.project_deleted = 0 AND p.project_fraud = 0
      INNER JOIN fr_assignments AS a ON p.project_job_id = a.id
      INNER JOIN bp_freelancers AS f ON a.provider_id = f.user_id
      WHERE (l.attr & 32768 = 0)
        AND l.status = 1
        AND ((l.attr = 4 AND l.project_id = l.x_project_id AND l.user_id = l.x_user_id) OR ((l.x_user_id IS NULL OR l.user_id != l.x_user_id) AND l.x_project_id IS NOT NULL))
        AND p.project_type = 101
        AND l.type IN (0, 1056)
      GROUP BY p.project_id, a.provider_id;
    ', 'KEY (employer_id), KEY (freelancer_id), KEY (project_id)');

    // total earned per contest
    $this->createTable('bp_dt_earned', '
      SELECT d.owner_id AS employer_id, e.designer_id AS freelancer_id, p.project_id, SUM(z.amount) AS amount, MAX(w.confirmed) AS date
      FROM dt_projects_winners AS w
      INNER JOIN dt_projects AS d ON w.project_id = d.id
      INNER JOIN dt_entries AS e ON w.entry_id = e.id
      INNER JOIN dt_prizes AS z ON w.project_id = z.project_id AND w.prize_rank = z.prize_rank
      INNER JOIN projects AS p ON w.project_id = p.project_job_id AND p.project_type = 2 AND p.project_deleted = 0 AND p.project_fraud = 0
      INNER JOIN bp_freelancers AS f ON e.designer_id = f.user_id
      WHERE w.confirmed IS NOT NULL
      GROUP BY d.id, d.owner_id, e.designer_id;
    ', 'KEY (employer_id), KEY (freelancer_id), KEY (project_id)');

    // total earned per contest
    $this->createTable('bp_earned_employer', '
      SELECT e.freelancer_id, e.employer_id, COUNT(*) AS count, SUM(e.amount) AS amount, MAX(e.date) AS date, MAX(e.type) AS type
      FROM
      (
        SELECT *, "f" AS type FROM bp_fr_earned
        UNION
        SELECT *, "d" AS type FROM bp_dt_earned
      ) AS e
      GROUP BY e.freelancer_id, e.employer_id
    ', 'KEY (employer_id), KEY (freelancer_id)');

    // total earned by freelancer
    $this->createTable('bp_earned', '
      SELECT
        a.user_id,
        tf.date AS fr_date,
        tf.count AS fr_count,
        tf.amount AS fr_amount,
        td.date AS dt_date,
        td.count AS dt_count,
        td.amount AS dt_amount,
        single.date AS single_date,
        single.count AS single_count,
        single.amount AS single_amount,
        multiple.date AS multiple_date,
        multiple.count AS multiple_count,
        multiple.amount AS multiple_amount,
        GREATEST(COALESCE(tf.date, 0), COALESCE(td.date, 0)) AS earned_date,
        COALESCE(tf.count, 0) + COALESCE(td.count, 0) AS earned_count,
        COALESCE(tf.amount, 0) + COALESCE(td.amount, 0) AS earned_amount,
        IF(multiple.count IS NULL, NULL, multiple.count / (COALESCE(single.count, 0) + multiple.count)) AS repeats,
        IF(multiple.count IS NULL, NULL, (multiple.count * multiple.amount) / (IF(single.count IS NULL, 0, single.count * single.amount) + (multiple.count * multiple.amount))) AS weighted_repeats

      FROM bp_freelancers AS a

      LEFT JOIN
      (
        SELECT freelancer_id AS user_id, MAX(date) AS date, COUNT(*) AS count, SUM(amount) AS amount
        FROM bp_fr_earned
        GROUP BY freelancer_id
      ) AS tf ON a.user_id = tf.user_id

      LEFT JOIN
      (
        SELECT freelancer_id AS user_id, MAX(date) AS date, COUNT(*) AS count, SUM(amount) AS amount
        FROM bp_dt_earned
        GROUP BY freelancer_id
      ) AS td ON a.user_id = td.user_id

      LEFT JOIN
      (
        SELECT freelancer_id AS user_id, MAX(date) AS date, COUNT(*) AS count, SUM(amount) AS amount
        FROM bp_earned_employer
        WHERE count = 1
        GROUP BY freelancer_id
      ) AS single ON a.user_id = single.user_id

      LEFT JOIN
      (
        SELECT freelancer_id AS user_id, MAX(date) AS date, COUNT(*) AS count, SUM(amount) AS amount
        FROM bp_earned_employer
        WHERE count > 1
        GROUP BY freelancer_id
      ) AS multiple ON a.user_id = multiple.user_id

      WHERE tf.user_id IS NOT NULL OR td.user_id IS NOT NULL;
    ', 'PRIMARY KEY (user_id)');

    $this->createAbsTimeDiff('bp_earned', 'user_id', array(
      'fr_date',
      'dt_date',
      'single_date',
      'multiple_date',
      'earned_date',
    ));

    $this->createUserNormalizedFields('bp_earned', 'user_id', array(
      'fr_count',
      'fr_amount',
      'dt_count',
      'dt_amount',
      'single_count',
      'single_amount',
      'multiple_count',
      'multiple_amount',
      'earned_count',
      'earned_amount',
      'repeats',
      'weighted_repeats'
    ));
  }

  /**
   * comments
   */
  protected function process_comments()
  {
    // cover letter stats
    $this->createTable('bp_application_stats', '
      SELECT
        c.provider_id AS user_id,
        SUM(IF(c.cover_letter IS NOT NULL AND c.cover_letter != "", 1, 0)) AS cl_count,
        MAX(IF(c.cover_letter IS NOT NULL AND c.cover_letter != "", c.application_date, NULL)) AS cl_date,
        SUM(IF(c.activity_date > c.application_date, 1, 0)) AS activity_count,
        MAX(IF(c.activity_date > c.application_date, c.activity_date, NULL)) AS activity_date,
        SUM(c.invited) AS invite_count,
        MAX(IF(c.invited > 0, COALESCE(c.application_date, c.activity_date), NULL)) AS invite_date,
        SUM(IF(c.status = 12, 1, 0)) AS decline_count,
        MAX(IF(c.status = 12, c.activity_date, NULL)) AS decline_date,
        SUM(IF(c.invited > 0 AND c.application_date != c.activity_date, 1, 0)) AS accept_count,
        MAX(IF(c.invited > 0 AND c.application_date != c.activity_date, c.activity_date, NULL)) AS accept_date,
        SUM(IF(c.status IN (8, 9, 10, 11), 1, 0)) AS hire_count,
        MAX(IF(c.status IN (8, 9, 10, 11), c.activity_date, NULL)) AS hire_date

      FROM bp_freelancers AS a
      INNER JOIN fr_candidates AS c ON a.user_id = c.provider_id
      WHERE c.provider_id > 0 AND c.application_date IS NOT NULL
      GROUP BY c.provider_id
      HAVING cl_count > 0 OR activity_count > 0 OR invite_count > 0 OR decline_count > 0 OR accept_count > 0 OR hire_count > 0;
    ', 'PRIMARY KEY (user_id)');

    // duplicate cover letters (not counting invited applications)
    $this->createTable('bp_duplicate_coverletters', '
      SELECT t.provider_id AS user_id, MAX(t.date) AS date, SUM(t.cnt) AS dup, SUM(t.cnt * t.cnt) AS sqdup
      FROM
      (
        SELECT COUNT(*) AS cnt, c.provider_id, MAX(c.application_date) AS date
        FROM bp_freelancers AS a
        INNER JOIN fr_candidates AS c ON a.user_id = c.provider_id
        WHERE c.provider_id != 0 AND c.cover_letter != "" AND c.invited = 0 AND c.activity_date = c.application_date
        GROUP BY c.provider_id, c.cover_letter
        HAVING cnt > 1
      ) AS t
      GROUP BY t.provider_id;
    ', 'PRIMARY KEY (user_id)');

    // combined version of application stats and duplicate cover letters
    $this->createTable('bp_application_summary', '
      SELECT a.*, c.dup AS cl_dup_count, c.sqdup AS cl_sqdup_count, c.date AS cl_dup_date
      FROM bp_application_stats AS a
      LEFT JOIN bp_duplicate_coverletters AS c ON a.user_id = c.user_id
    ', 'PRIMARY KEY (user_id)');

    $this->createAbsTimeDiff('bp_application_summary', 'user_id', array(
      'cl_date',
      'activity_date',
      'invite_date',
      'decline_date',
      'accept_date',
      'hire_date',
      'cl_dup_date',
    ));

    $this->createUserNormalizedFields('bp_application_summary', 'user_id', array(
      'cl_count',
      'activity_count',
      'invite_count',
      'decline_count',
      'accept_count',
      'hire_count',
      'cl_dup_count',
      'cl_sqdup_count',
    ));

    // temporary (partially digested) comments
    $this->createTable('bp_hash_comments', '
      SELECT id, user_id, MD5(body) AS hash, date
      FROM comments
      WHERE user_id > 0 AND deleted = 0 AND body != "";
    ', 'PRIMARY KEY (id), KEY (hash)');

    // duplicate comments
    $this->createTable('bp_duplicate_comments', '
      SELECT hash, COUNT(*) AS count
      FROM bp_hash_comments
      GROUP BY hash
      HAVING count > 1;
    ', 'PRIMARY KEY (hash)');

    // comment times for each user
    $this->createTable('bp_comment_time', '
      SELECT m.*

      FROM
      (
        SELECT user_id, date, MAX(id) AS id
        FROM bp_hash_comments
        GROUP BY user_id, date
      ) AS m

      INNER JOIN
      (
        SELECT t.user_id
        FROM
        (
          SELECT user_id, date, MAX(id) AS id
          FROM bp_hash_comments
          GROUP BY user_id, date
        ) AS t
        GROUP BY t.user_id
        HAVING COUNT(*) > 1
      ) AS t ON m.user_id = t.user_id
    ', 'KEY (user_id), KEY (date)');

    // temporary table that is useful for making time diff calculations
    // go O(n(log(n))) instead of O(n^2)
    // - WARNING! This query depends on mysql NOT re-ordering the
    //   assignment of @prev, and @curr
    // - if we have problems with this method, try adding an auto-
    //   increment primary key to bp_comment_time to use in place of
    //   @curr and @prev (using a join on a.pk_id = b.pk_id + 1)
    $this->createTable('bp_comment_time_tmp', '
      SELECT
        c.*,
        @prev := @curr AS prev_id,
        @curr := c.id AS tmp_id
      FROM bp_comment_time AS c,
      (SELECT @curr := 0, @prev := 0) AS v
      ORDER BY c.user_id, c.date;
    ', 'id INTEGER NOT NULL, prev_id INTEGER NOT NULL, tmp_id INTEGER NOT NULL, KEY (user_id), UNIQUE KEY (id), UNIQUE KEY (prev_id)');

    // comment time differences
    $this->createTable('bp_comment_time_diff', '
      SELECT
        a.user_id,
        a.date AS date1, b.date AS date2, TIMESTAMPDIFF(SECOND, a.date, b.date) AS seconds
      FROM bp_comment_time_tmp AS a
      INNER JOIN bp_comment_time_tmp AS b ON a.user_id = b.user_id AND a.id = b.prev_id;
    ', 'KEY (user_id)');

    // old O(n^2) method
    //$this->createTable('bp_comment_time_diff', '
    //  SELECT
    //    a.user_id,
    //    a.date AS date1, MIN(b.date) AS date2
    //  FROM bp_comment_time AS a
    //  INNER JOIN bp_comment_time b ON a.user_id = b.user_id AND a.date < b.date
    //  GROUP BY a.user_id, a.date;
    //', 'KEY (user_id)');
    //
    //$this->createRatingColumns('bp_comment_time_diff', array(
    //  'seconds' => 'TIMESTAMPDIFF(SECOND, date1, date2)'
    //));

    // comment time stats
    $this->createTable('bp_comment_time_stats', '
      SELECT
        user_id,
        COUNT(*) AS count,
        AVG(seconds) AS average,
        MAX(date2) AS date
      FROM bp_comment_time_diff
      GROUP BY user_id
    ', 'PRIMARY KEY (user_id)');

    // update with bayesian average
    $row = $this->select('
      SELECT
        AVG(count) AS C,
        SUM(count * average) / SUM(count) AS m
      FROM bp_comment_time_stats;
    ')->row();
    $C = $row->C;
    $m = $row->m;

    // add columns to comment time stats table
    $this->createRatingColumns('bp_comment_time_stats', array(
      'bayes' => "(($C * $m) + (count * average)) / ($C + count)"
    ));

    // calculate expected wait time from now until next comment is
    // posted
    // - this is the absolute value of the difference between now and
    //   the last comment time + the bayesian average

    // add columns to comment time stats table
    $this->createRatingColumns('bp_comment_time_stats', array(
      'bayes_next' => "ABS(TIMESTAMPDIFF(SECOND, TIMESTAMPADD(SECOND, bayes, date), '".dbtime()."')"
    ));

    $this->createAbsTimeDiff('bp_comment_time_stats', 'user_id', array(
      'date',
    ));

    $this->createUserNormalizedFields('bp_comment_time_stats', 'user_id', array(
      'count',
      'average',
      'bayes',
      'bayes_next',
    ));

    // freelance comments per job
    $this->createTable('bp_fr_comments', '
      SELECT f.user_id, p.project_job_id, COUNT(*) AS count, MAX(c.date) AS date
      FROM comments AS c
      INNER JOIN projects AS p ON c.project_id = p.project_id AND p.project_type = 3 AND c.freelancer_id IS NOT NULL
      INNER JOIN bp_freelancers AS f ON c.user_id = f.user_id
      WHERE c.feedback = 0 AND c.deleted = 0
      GROUP BY f.user_id, p.project_job_id;
    ', 'KEY (user_id)');

    $this->createTable('bp_fr_comment_stats', '
      SELECT
        t.user_id,
        t.count,
        t.total,
        t.date,
        d.count AS dcount,
        d.total AS dtotal,
        d.date AS ddate

      FROM
      (
        SELECT user_id, COUNT(*) AS count, SUM(count) AS total, MAX(date) AS date
        FROM bp_fr_comments AS c
        GROUP BY user_id
      ) AS t

      LEFT JOIN
      (
        SELECT f.user_id, COUNT(*) AS count, SUM(dup.count) - COUNT(dup.count) AS total, MAX(c.date) AS date
        FROM comments AS t
        INNER JOIN projects AS p ON t.project_id = p.project_id AND p.project_type = 3 AND t.freelancer_id IS NOT NULL
        INNER JOIN bp_hash_comments AS c ON t.id = c.id
        INNER JOIN bp_freelancers AS f ON c.user_id = f.user_id
        INNER JOIN bp_duplicate_comments AS dup ON c.hash = dup.hash
        WHERE t.feedback = 0 AND t.deleted = 0
        GROUP BY f.user_id
      ) AS d ON t.user_id = d.user_id;
    ', 'PRIMARY KEY (user_id)');

    // design contest public comments
    $this->createTable('bp_dt_pub_comments', '
      SELECT f.user_id, p.project_id, COUNT(*) AS count, MAX(c.date) AS date
      FROM comments AS c
      INNER JOIN projects AS p ON c.project_id = p.project_id AND p.project_type = 2 AND c.freelancer_id IS NULL
      INNER JOIN bp_freelancers AS f ON c.user_id = f.user_id
      WHERE c.feedback = 0 AND c.deleted = 0
      GROUP BY f.user_id, p.project_id;
    ', 'KEY (user_id)');

    $this->createTable('bp_dt_pub_comment_stats', '
      SELECT
        t.user_id,
        t.count,
        t.total,
        t.date,
        d.count AS dcount,
        d.total AS dtotal,
        d.date AS ddate

      FROM
      (
        SELECT user_id, COUNT(*) AS count, SUM(count) AS total, MAX(date) AS date
        FROM bp_dt_pub_comments AS c
        GROUP BY user_id
      ) AS t

      LEFT JOIN
      (
        SELECT f.user_id, COUNT(*) AS count, SUM(dup.count) - COUNT(dup.count) AS total, MAX(c.date) AS date
        FROM comments AS t
        INNER JOIN projects AS p ON t.project_id = p.project_id AND p.project_id = 2 AND t.freelancer_id IS NULL
        INNER JOIN bp_hash_comments AS c ON t.id = c.id
        INNER JOIN bp_freelancers AS f ON c.user_id = f.user_id
        INNER JOIN bp_duplicate_comments AS dup ON c.hash = dup.hash
        WHERE t.feedback = 0 AND t.deleted = 0
        GROUP BY f.user_id
      ) AS d ON t.user_id = d.user_id;
    ', 'PRIMARY KEY (user_id)');

    // design contest private comments
    $this->createTable('bp_dt_pri_comments', '
      SELECT f.user_id, c.project_id, COUNT(*) AS count, MAX(c.date) AS date
      FROM comments AS c
      INNER JOIN projects AS p ON c.project_id = p.project_id AND p.project_type = 2
      INNER JOIN bp_freelancers AS f ON c.user_id = f.user_id AND c.freelancer_id IS NOT NULL
      WHERE c.feedback = 0 AND c.deleted = 0
      GROUP BY f.user_id, c.project_id;
    ', 'KEY (user_id)');

    $this->createTable('bp_dt_pri_comment_stats', '
      SELECT
        t.user_id,
        t.count,
        t.total,
        t.date,
        d.count AS dcount,
        d.total AS dtotal,
        d.date AS ddate

      FROM
      (
        SELECT user_id, COUNT(*) AS count, SUM(count) AS total, MAX(date) AS date
        FROM bp_dt_pri_comments AS c
        GROUP BY user_id
      ) AS t

      LEFT JOIN
      (
        SELECT f.user_id, COUNT(*) AS count, SUM(dup.count) - COUNT(dup.count) AS total, MAX(c.date) AS date
        FROM comments AS t
        INNER JOIN projects AS p ON t.project_id = p.project_id AND p.project_id = 2 AND t.freelancer_id IS NOT NULL
        INNER JOIN bp_hash_comments AS c ON t.id = c.id
        INNER JOIN bp_freelancers AS f ON c.user_id = f.user_id
        INNER JOIN bp_duplicate_comments AS dup ON c.hash = dup.hash
        WHERE t.feedback = 0 AND t.deleted = 0
        GROUP BY f.user_id
      ) AS d ON t.user_id = d.user_id;
    ', 'PRIMARY KEY (user_id)');

    // summary table for comments
    $this->createTable('bp_comments', '
      SELECT
        a.user_id,
        fr.count AS fr_count, fr.total AS fr_total, fr.date AS fr_date, fr.dcount AS fr_dcount, fr.dtotal AS fr_dtotal, fr.ddate AS fr_ddate,
        dtpub.count AS dtpub_count, dtpub.total AS dtpub_total, dtpub.date AS dtpub_date, dtpub.dcount AS dtpub_dcount, dtpub.dtotal AS dtpub_dtotal, dtpub.ddate AS dtpub_ddate,
        dtpri.count AS dtpri_count, dtpri.total AS dtpri_total, dtpri.date AS dtpri_date, dtpri.dcount AS dtpri_dcount, dtpri.dtotal AS dtpri_dtotal, dtpri.ddate AS dtpri_ddate,
        COALESCE(fr.count, 0) + COALESCE(dtpub.count, 0) + COALESCE(dtpri.count, 0) AS comment_count,
        COALESCE(fr.total, 0) + COALESCE(dtpub.total, 0) + COALESCE(dtpri.total, 0) AS comment_total,
        CAST(GREATEST(COALESCE(fr.date, 0), COALESCE(dtpub.date, 0), COALESCE(dtpri.date, 0)) AS DATETIME) AS comment_date,
        COALESCE(fr.dcount, 0) + COALESCE(dtpub.dcount, 0) + COALESCE(dtpri.dcount, 0) AS comment_dcount,
        COALESCE(fr.dtotal, 0) + COALESCE(dtpub.dtotal, 0) + COALESCE(dtpri.dtotal, 0) AS comment_dtotal,
        CAST(IF(fr.ddate IS NULL AND dtpub.ddate IS NULL AND dtpri.ddate IS NULL, NULL, GREATEST(COALESCE(fr.ddate, 0), COALESCE(dtpub.ddate, 0), COALESCE(dtpri.ddate, 0))) AS DATETIME) AS comment_ddate

      FROM bp_freelancers AS a
      LEFT JOIN bp_fr_comment_stats AS fr ON a.user_id = fr.user_id
      LEFT JOIN bp_dt_pub_comment_stats AS dtpub ON a.user_id = dtpub.user_id
      LEFT JOIN bp_dt_pri_comment_stats AS dtpri ON a.user_id = dtpri.user_id
      WHERE fr.user_id IS NOT NULL OR dtpub.user_id IS NOT NULL OR dtpri.user_id IS NOT NULL;
    ', 'PRIMARY KEY (user_id)');

    $this->createAbsTimeDiff('bp_comments', 'user_id', array(
      'fr_date',
      'fr_ddate',
      'dtpub_date',
      'dtpub_ddate',
      'dtpri_date',
      'dtpri_ddate',
      'comment_date',
      'comment_ddate',
    ));

    $this->createUserNormalizedFields('bp_comments', 'user_id', array(
      'fr_count',
      'fr_total',
      'fr_dcount',
      'fr_dtotal',
      'dtpub_count',
      'dtpub_total',
      'dtpub_dcount',
      'dtpub_dtotal',
      'dtpri_count',
      'dtpri_total',
      'dtpri_dcount',
      'dtpri_dtotal',
      'comment_count',
      'comment_total',
      'comment_dcount',
      'comment_dtotal',
    ));
  }

  /**
   * ratings
   */
  protected function process_ratings()
  {
    // freelance and contest ratings
    $this->createTable('bp_f_ratings', '
      SELECT a.user_id, p.project_id, r.rating_id, r.value, r.date, e.amount, "f" AS type
      FROM provider_ratings AS r
      INNER JOIN fr_assignments AS j ON r.source_id = j.id
      INNER JOIN projects AS p ON j.id = p.project_job_id AND p.project_type = 101 AND p.project_deleted = 0 AND p.project_fraud = 0
      INNER JOIN bp_fr_earned AS e ON j.provider_id = e.freelancer_id AND p.project_id = e.project_id
      INNER JOIN bp_freelancers AS a ON j.provider_id = a.user_id
      WHERE r.site = 3

      UNION

      SELECT a.user_id, p.project_id, r.rating_id, r.value, r.date, e.amount, "d" AS type
      FROM provider_ratings AS r
      INNER JOIN dt_projects_winners AS w ON r.source_id = w.id
      INNER JOIN dt_entries AS d ON w.entry_id = d.id
      INNER JOIN projects AS p ON w.project_id = p.project_job_id AND p.project_type = 2 AND p.project_deleted = 0 AND p.project_fraud = 0
      INNER JOIN bp_dt_earned AS e ON d.designer_id = e.freelancer_id AND p.project_id = e.project_id
      INNER JOIN bp_freelancers AS a ON d.designer_id = a.user_id
      WHERE r.site = 2;
    ', 'KEY (user_id, project_id)');

    // transposed ratings
    $this->createTable('bp_f_ratings_transpose', '
      SELECT
        sa.user_id,
        sa.project_id,
        s1.value AS r1,
        s2.value AS r2,
        s3.value AS r3,
        s4.value AS r4,
        s5.value AS r5,
        sa.value AS ra,
        sa.date,
        sa.amount,
        sa.type

      FROM
      (
        SELECT r.user_id, r.project_id, AVG(value) AS value, MAX(date) AS date, MAX(amount) AS amount, MAX(type) AS type
        FROM bp_f_ratings AS r
        GROUP BY user_id, project_id
      ) AS sa

      LEFT JOIN
      (
        SELECT r.user_id, r.project_id, r.value
        FROM bp_f_ratings AS r
        WHERE rating_id = 1
      ) AS s1 ON sa.user_id = s1.user_id AND sa.project_id = s1.project_id

      LEFT JOIN
      (
        SELECT r.user_id, r.project_id, r.value
        FROM bp_f_ratings AS r
        WHERE rating_id = 2
      ) AS s2 ON sa.user_id = s2.user_id AND sa.project_id = s2.project_id

      LEFT JOIN
      (
        SELECT r.user_id, r.project_id, r.value
        FROM bp_f_ratings AS r
        WHERE rating_id = 3
      ) AS s3 ON sa.user_id = s3.user_id AND sa.project_id = s3.project_id

      LEFT JOIN
      (
        SELECT r.user_id, r.project_id, r.value
        FROM bp_f_ratings AS r
        WHERE rating_id = 4
      ) AS s4 ON sa.user_id = s4.user_id AND sa.project_id = s4.project_id

      LEFT JOIN
      (
        SELECT r.user_id, r.project_id, r.value
        FROM bp_f_ratings AS r
        WHERE rating_id = 5
      ) AS s5 ON sa.user_id = s5.user_id AND sa.project_id = s5.project_id;
    ', 'PRIMARY KEY (user_id, project_id)');

    // rating summaries
    $this->createTable('bp_f_ratings_summary', '
      SELECT
        sa.user_id,
        fr.count AS fr_count,
        fr.ra AS fr_ra,
        fr.r1 AS fr_r1,
        fr.r2 AS fr_r2,
        fr.r3 AS fr_r3,
        fr.r4 AS fr_r4,
        fr.r5 AS fr_r5,
        fr.date AS fr_date,
        fr.amount AS fr_amount,
        dt.count AS dt_count,
        dt.ra AS dt_ra,
        dt.r1 AS dt_r1,
        dt.r2 AS dt_r2,
        dt.r3 AS dt_r3,
        dt.r4 AS dt_r4,
        dt.r5 AS dt_r5,
        dt.date AS dt_date,
        dt.amount AS dt_amount,
        sa.count AS count,
        sa.ra AS ra,
        sa.r1 AS r1,
        sa.r2 AS r2,
        sa.r3 AS r3,
        sa.r4 AS r4,
        sa.r5 AS r5,
        sa.date AS date,
        sa.amount AS amount

      FROM
      (
        SELECT
          t.user_id,
          COUNT(*) AS count,
          AVG(t.ra) AS ra,
          AVG(t.r1) AS r1,
          AVG(t.r2) AS r2,
          AVG(t.r3) AS r3,
          AVG(t.r4) AS r4,
          AVG(t.r5) AS r5,
          MAX(t.date) AS date,
          SUM(t.amount) AS amount

        FROM bp_f_ratings_transpose AS t
        GROUP BY t.user_id
      ) AS sa

      LEFT JOIN
      (
        SELECT
          t.user_id,
          COUNT(*) AS count,
          AVG(t.ra) AS ra,
          AVG(t.r1) AS r1,
          AVG(t.r2) AS r2,
          AVG(t.r3) AS r3,
          AVG(t.r4) AS r4,
          AVG(t.r5) AS r5,
          MAX(t.date) AS date,
          SUM(t.amount) AS amount

        FROM bp_f_ratings_transpose AS t
        WHERE t.type = "f"
        GROUP BY t.user_id
      ) AS fr ON sa.user_id = fr.user_id

      LEFT JOIN
      (
        SELECT
          t.user_id,
          COUNT(*) AS count,
          AVG(t.ra) AS ra,
          AVG(t.r1) AS r1,
          AVG(t.r2) AS r2,
          AVG(t.r3) AS r3,
          AVG(t.r4) AS r4,
          AVG(t.r5) AS r5,
          MAX(t.date) AS date,
          SUM(t.amount) AS amount

        FROM bp_f_ratings_transpose AS t
        WHERE t.type = "d"
        GROUP BY t.user_id
      ) AS dt ON sa.user_id = dt.user_id;
    ', 'PRIMARY KEY (user_id)');

    // update with wilson and bayesian ratings
    $this->ratingSummaryWilsonBayesian('bp_f_ratings_summary', 1, 5);

    $this->createAbsTimeDiff('bp_f_ratings_summary', 'user_id', array(
      'fr_date',
      'dt_date',
      'date',
    ));

    $this->createUserNormalizedFields('bp_f_ratings_summary', 'user_id', array(
      'fr_count',
      'fr_ra',
      'fr_amount',
      'fr_wa',
      'fr_ba',
      'dt_count',
      'dt_ra',
      'dt_amount',
      'dt_wa',
      'dt_ba',
      'count',
      'ra',
      'amount',
      'wa',
      'ba',
    ));

    $this->createTable('bp_e_ratings', '
      SELECT p.project_owner_id AS user_id, p.project_id, j.provider_id AS freelancer_id, r.rating_id, r.value, r.date, e.amount, "f" AS type
      FROM client_ratings AS r
      INNER JOIN fr_assignments AS j ON r.source_id = j.id
      INNER JOIN projects AS p ON j.id = p.project_job_id AND p.project_type = 101 AND p.project_deleted = 0 AND p.project_fraud = 0
      INNER JOIN bp_fr_earned AS e ON j.provider_id = e.freelancer_id AND p.project_id = e.project_id
      WHERE r.site = 3

      UNION

      SELECT p.project_owner_id AS user_id, p.project_id, d.designer_id AS freelancer_id, r.rating_id, r.value, r.date, e.amount, "d" AS type
      FROM client_ratings AS r
      INNER JOIN dt_projects_winners AS w ON r.source_id = w.id
      INNER JOIN dt_entries AS d ON w.entry_id = d.id
      INNER JOIN projects AS p ON w.project_id = p.project_job_id AND p.project_type = 2 AND p.project_deleted = 0 AND p.project_fraud = 0
      INNER JOIN bp_dt_earned AS e ON d.designer_id = e.freelancer_id AND p.project_id = e.project_id
      WHERE r.site = 2;
    ', 'KEY (user_id, project_id, freelancer_id)');

    // transposed ratings
    $this->createTable('bp_e_ratings_transpose', '
      SELECT
        sa.user_id,
        sa.project_id,
        sa.freelancer_id,
        s8.value AS r8,
        s9.value AS r9,
        s10.value AS r10,
        s11.value AS r11,
        s12.value AS r12,
        sa.value AS ra,
        sa.date,
        sa.amount,
        sa.type

      FROM
      (
        SELECT r.user_id, r.project_id, r.freelancer_id, AVG(value) AS value, MAX(date) AS date, MAX(amount) AS amount, MAX(type) AS type
        FROM bp_e_ratings AS r
        GROUP BY user_id, project_id, freelancer_id
      ) AS sa

      LEFT JOIN
      (
        SELECT r.user_id, r.project_id, r.value, r.freelancer_id
        FROM bp_e_ratings AS r
        WHERE rating_id = 8
      ) AS s8 ON sa.user_id = s8.user_id AND sa.project_id = s8.project_id AND sa.freelancer_id = s8.freelancer_id

      LEFT JOIN
      (
        SELECT r.user_id, r.project_id, r.value, r.freelancer_id
        FROM bp_e_ratings AS r
        WHERE rating_id = 9
      ) AS s9 ON sa.user_id = s9.user_id AND sa.project_id = s9.project_id AND sa.freelancer_id = s9.freelancer_id

      LEFT JOIN
      (
        SELECT r.user_id, r.project_id, r.value, r.freelancer_id
        FROM bp_e_ratings AS r
        WHERE rating_id = 10
      ) AS s10 ON sa.user_id = s10.user_id AND sa.project_id = s10.project_id AND sa.freelancer_id = s10.freelancer_id

      LEFT JOIN
      (
        SELECT r.user_id, r.project_id, r.value, r.freelancer_id
        FROM bp_e_ratings AS r
        WHERE rating_id = 11
      ) AS s11 ON sa.user_id = s11.user_id AND sa.project_id = s11.project_id AND sa.freelancer_id = s11.freelancer_id

      LEFT JOIN
      (
        SELECT r.user_id, r.project_id, r.value, r.freelancer_id
        FROM bp_e_ratings AS r
        WHERE rating_id = 12
      ) AS s12 ON sa.user_id = s12.user_id AND sa.project_id = s12.project_id AND sa.freelancer_id = s12.freelancer_id;
    ', 'PRIMARY KEY (user_id, project_id, freelancer_id)');

    // rating summaries
    $this->createTable('bp_e_ratings_summary', '
      SELECT
        sa.user_id,
        fr.count AS fr_count,
        fr.ra AS fr_ra,
        fr.r8 AS fr_r8,
        fr.r8 AS fr_r9,
        fr.r10 AS fr_r10,
        fr.r11 AS fr_r11,
        fr.r12 AS fr_r12,
        fr.date AS fr_date,
        fr.amount AS fr_amount,
        dt.count AS dt_count,
        dt.ra AS dt_ra,
        dt.r8 AS dt_r8,
        dt.r9 AS dt_r9,
        dt.r10 AS dt_r10,
        dt.r11 AS dt_r11,
        dt.r12 AS dt_r12,
        dt.date AS dt_date,
        dt.amount AS dt_amount,
        sa.count AS count,
        sa.ra AS ra,
        sa.r8 AS r8,
        sa.r9 AS r9,
        sa.r10 AS r10,
        sa.r11 AS r11,
        sa.r12 AS r12,
        sa.date AS date,
        sa.amount AS amount

      FROM
      (
        SELECT
          t.user_id,
          COUNT(*) AS count,
          AVG(t.ra) AS ra,
          AVG(t.r8) AS r8,
          AVG(t.r9) AS r9,
          AVG(t.r10) AS r10,
          AVG(t.r11) AS r11,
          AVG(t.r12) AS r12,
          MAX(t.date) AS date,
          SUM(t.amount) AS amount

        FROM bp_e_ratings_transpose AS t
        GROUP BY t.user_id
      ) AS sa

      LEFT JOIN
      (
        SELECT
          t.user_id,
          COUNT(*) AS count,
          AVG(t.ra) AS ra,
          AVG(t.r8) AS r8,
          AVG(t.r9) AS r9,
          AVG(t.r10) AS r10,
          AVG(t.r11) AS r11,
          AVG(t.r12) AS r12,
          MAX(t.date) AS date,
          SUM(t.amount) AS amount

        FROM bp_e_ratings_transpose AS t
        WHERE t.type = "f"
        GROUP BY t.user_id
      ) AS fr ON sa.user_id = fr.user_id

      LEFT JOIN
      (
        SELECT
          t.user_id,
          COUNT(*) AS count,
          AVG(t.ra) AS ra,
          AVG(t.r8) AS r8,
          AVG(t.r9) AS r9,
          AVG(t.r10) AS r10,
          AVG(t.r11) AS r11,
          AVG(t.r12) AS r12,
          MAX(t.date) AS date,
          SUM(t.amount) AS amount

        FROM bp_e_ratings_transpose AS t
        WHERE t.type = "d"
        GROUP BY t.user_id
      ) AS dt ON sa.user_id = dt.user_id;
    ', 'PRIMARY KEY (user_id)');

    // update with wilson and bayesian ratings
    $this->ratingSummaryWilsonBayesian('bp_e_ratings_summary', 8, 12);

    $this->createAbsTimeDiff('bp_e_ratings_summary', 'user_id', array(
      'fr_date',
      'dt_date',
      'date',
    ));

    $this->createUserNormalizedFields('bp_e_ratings_summary', 'user_id', array(
      'fr_count',
      'fr_ra',
      'fr_amount',
      'fr_wa',
      'fr_ba',
      'dt_count',
      'dt_ra',
      'dt_amount',
      'dt_wa',
      'dt_ba',
      'count',
      'ra',
      'amount',
      'wa',
      'ba',
    ));
  }

  /**
   * contest entries
   */
  protected function process_entries()
  {
    // hot or not summary
    $this->createTable('bp_hn_summary', '
      SELECT t.user_id, COUNT(*) AS project_count, SUM(t.entry_count) AS entry_count, SUM(t.rating_count) AS rating_count, SUM(t.rating_count * t.rating) / SUM(t.rating_count) AS rating, MAX(t.date) AS date
      FROM
      (
        SELECT t.user_id, t.project_id, COUNT(*) AS entry_count, SUM(t.count) AS rating_count, SUM(t.count * t.rating) / SUM(t.count) AS rating, MAX(t.date) AS date
        FROM
        (
          SELECT e.designer_id AS user_id, e.project_id, e.id AS entry_id, COUNT(*) AS count, AVG(h.rating) AS rating, MAX(modified) AS date
          FROM dt_hot_or_not AS h
          INNER JOIN dt_entries AS e ON h.entry_id = e.id
          WHERE e.deleted = 0 AND e.withdrawn = 0 AND e.old_withdrawn = 0 AND e.private = 0 AND e.rating > 0
          GROUP BY e.designer_id, e.project_id, e.id
        ) AS t
        GROUP BY t.user_id, t.project_id
      ) AS t
      GROUP BY t.user_id;
    ', 'PRIMARY KEY (user_id)');

    // update with wilson and bayesian ratings
    $z = self::pnormaldist_z();
    $z2 = $z * $z;
    $mul = 10;

    $row = $this->select('
      SELECT
        AVG(rating_count) AS C,
        SUM(rating_count * rating) / SUM(rating_count) AS m
      FROM bp_hn_summary;
    ')->row();
    $C = $row->C;
    $m = $row->m;

    // add columns to summary rating table
    $this->createRatingColumns('bp_hn_summary', array(
      'wilson_rating' => "$mul * ( (rating / $mul) + ($z2 / (2 * rating_count)) - ($z * sqrt( ( ((rating / $mul) * (1 - (rating / $mul))) + ($z2 / (4 * rating_count)) ) / rating_count )) ) / (1 + ($z2 / rating_count))",
      'bayes_rating' => "(($C * $m) + (rating_count * rating)) / ($C + rating_count)"
    ));

    // entries summary (from contest holder)
    $this->createTable('bp_ch_summary', '
      SELECT
        t.user_id,
        COUNT(*) AS project_count,
        SUM(t.entry_count) AS entry_count,
        SUM(t.r1_count) AS r1_count,
        SUM(t.r2_count) AS r2_count,
        SUM(t.r3_count) AS r3_count,
        SUM(t.r4_count) AS r4_count,
        SUM(t.r5_count) AS r5_count,
        SUM(t.g1_count) AS g1_count,
        SUM(t.g2_count) AS g2_count,
        SUM(t.g3_count) AS g3_count,
        SUM(t.g4_count) AS g4_count,
        SUM(t.g5_count) AS g5_count,
        SUM(t.entry_count * t.rating) / SUM(t.entry_count) AS rating,
        MAX(t.date) AS date

      FROM
      (
        SELECT
          e.designer_id AS user_id,
          e.project_id,
          COUNT(*) AS entry_count,
          SUM(IF(e.rating = 1, 1, 0)) AS r1_count,
          SUM(IF(e.rating = 2, 1, 0)) AS r2_count,
          SUM(IF(e.rating = 3, 1, 0)) AS r3_count,
          SUM(IF(e.rating = 4, 1, 0)) AS r4_count,
          SUM(IF(e.rating = 5, 1, 0)) AS r5_count,
          SUM(IF(e.rating >= 1, 1, 0)) AS g1_count,
          SUM(IF(e.rating >= 2, 1, 0)) AS g2_count,
          SUM(IF(e.rating >= 3, 1, 0)) AS g3_count,
          SUM(IF(e.rating >= 4, 1, 0)) AS g4_count,
          SUM(IF(e.rating >= 5, 1, 0)) AS g5_count,
          AVG(e.rating) AS rating,
          MAX(e.date) AS date

        FROM dt_entries AS e
        WHERE e.rating > 0
        GROUP BY e.designer_id, e.project_id
      ) AS t
      GROUP BY t.user_id;
    ', 'PRIMARY KEY (user_id)');

    // update with wilson and bayesian ratings
    $z = self::pnormaldist_z();
    $z2 = $z * $z;
    $mul = 5;

    $row = $this->select('
      SELECT
        AVG(entry_count) AS C,
        SUM(entry_count * rating) / SUM(entry_count) AS m
      FROM bp_ch_summary;
    ')->row();
    $C = $row->C;
    $m = $row->m;

    // add columns to summary rating table
    $this->createRatingColumns('bp_ch_summary', array(
      'wilson_rating' => "$mul * ( (rating / $mul) + ($z2 / (2 * entry_count)) - ($z * sqrt( ( ((rating / $mul) * (1 - (rating / $mul))) + ($z2 / (4 * entry_count)) ) / entry_count )) ) / (1 + ($z2 / entry_count))",
      'bayes_rating' => "(($C * $m) + (entry_count * rating)) / ($C + entry_count)"
    ));

    // combined summary from hot-or-not and contest holder
    $this->createTable('bp_de_summary', '
      SELECT
        ch.user_id,
        ch.project_count AS ch_project_count,
        ch.entry_count AS ch_entry_count,
        ch.rating AS ch_rating,
        ch.date AS ch_date,
        ch.wilson_rating as ch_wilson,
        ch.bayes_rating as ch_bayes,
        hn.project_count AS hn_project_count,
        hn.entry_count AS hn_entry_count,
        hn.rating_count AS hn_rating_count,
        hn.rating AS hn_rating,
        hn.date AS hn_date,
        hn.wilson_rating as hn_wilson,
        hn.bayes_rating as hn_bayes

      FROM bp_ch_summary AS ch
      LEFT JOIN bp_hn_summary AS hn ON ch.user_id = hn.user_id;
    ', 'PRIMARY KEY (user_id)');

    $this->createAbsTimeDiff('bp_de_summary', 'user_id', array(
      'ch_date',
      'hn_date',
    ));

    $this->createUserNormalizedFields('bp_de_summary', 'user_id', array(
      'ch_project_count',
      'ch_entry_count',
      'ch_rating',
      'ch_wilson',
      'ch_bayes',
      'hn_project_count',
      'hn_entry_count',
      'hn_rating',
      'hn_wilson',
      'hn_bayes',
    ));
  }

  /**
   * social
   */
  protected function process_social()
  {
    // social clicks (both clicker and receiver)
    $this->createTable('bp_social', '
      SELECT
        s.clicker_id AS user_id,
        s.page,
        s.source_id,
        MAX(created) AS date,
        COUNT(*) AS count,
        "c" AS type
      FROM social_clicks AS s
      WHERE s.deleted = 0 AND s.clicker_id IS NOT NULL AND s.clicker_id != 0
      GROUP BY s.clicker_id, s.page, s.source_id

      UNION

      SELECT
        s.receiver_id AS user_id,
        s.page,
        s.source_id,
        MAX(created) AS date,
        COUNT(*) AS count,
        "r" AS type
      FROM social_clicks AS s
      WHERE s.deleted = 0 AND s.receiver_id IS NOT NULL AND s.receiver_id != 0
      GROUP BY s.receiver_id, s.page, s.source_id;
    ', 'KEY (user_id, page, source_id)');

    // social clicks by page type
    $this->createTable('bp_social_pages', '
      SELECT s.user_id, s.page, MAX(date) AS date, COUNT(*) AS count, SUM(count) AS total_clicks, s.type
      FROM bp_social AS s
      GROUP BY s.user_id, s.page, s.type;
    ', 'KEY (user_id, page)');

    // social clicks by type
    $this->createTable('bp_social_page_types', '
      SELECT s.user_id, MAX(date) AS date, COUNT(*) AS count, SUM(count) AS total_pages, SUM(total_clicks) AS total_clicks, s.type
      FROM bp_social_pages AS s
      GROUP BY s.user_id, s.type;
    ', 'KEY (user_id)');

    // social clicks summary
    $this->createTable('bp_social_summary', '
      SELECT
        s.user_id,
        c.date AS c_date,
        c.count AS c_count,
        c.total_types AS c_total_types,
        c.total_pages AS c_total_pages,
        c.total_clicks AS c_total_clicks,
        r.date AS r_date,
        r.count AS r_count,
        r.total_types AS r_total_types,
        r.total_pages AS r_total_pages,
        r.total_clicks AS r_total_clicks,
        s.date AS date,
        s.count AS count,
        s.total_types AS total_types,
        s.total_pages AS total_pages,
        s.total_clicks AS total_clicks

      FROM
      (
        SELECT s.user_id, MAX(date) AS date, count(*) AS count, SUM(count) AS total_types, SUM(total_pages) AS total_pages, SUM(total_clicks) AS total_clicks
        FROM bp_social_page_types AS s
        GROUP BY s.user_id
      ) AS s

      LEFT JOIN
      (
        SELECT s.user_id, MAX(date) AS date, count(*) AS count, SUM(count) AS total_types, SUM(total_pages) AS total_pages, SUM(total_clicks) AS total_clicks
        FROM bp_social_page_types AS s
        WHERE s.type = "c"
        GROUP BY s.user_id
      ) AS c ON s.user_id = c.user_id

      LEFT JOIN
      (
        SELECT s.user_id, MAX(date) AS date, count(*) AS count, SUM(count) AS total_types, SUM(total_pages) AS total_pages, SUM(total_clicks) AS total_clicks
        FROM bp_social_page_types AS s
        WHERE s.type = "r"
        GROUP BY s.user_id
      ) AS r ON s.user_id = r.user_id
    ', 'PRIMARY KEY (user_id)');

    $this->createAbsTimeDiff('bp_social_summary', 'user_id', array(
      'c_date',
      'r_date',
      'date',
    ));

    $this->createUserNormalizedFields('bp_social_summary', 'user_id', array(
      'c_count',
      'c_total_types',
      'c_total_pages',
      'c_total_clicks',
      'r_count',
      'r_total_types',
      'r_total_pages',
      'r_total_clicks',
      'count',
      'total_types',
      'total_pages',
      'total_clicks',
    ));

    // social connections
    $this->createTable('bp_social_connections', '
      SELECT user_id, created, "f" AS type
      FROM users_tokens
      WHERE type IN (1) AND deleted = 0

      UNION

      SELECT user_id, MAX(created) AS created, "t" AS type
      FROM users_tokens
      WHERE type IN (2,3) AND deleted = 0
      GROUP BY user_id

      UNION

      SELECT user_id, MAX(created) AS created, "l" AS type
      FROM users_tokens
      WHERE type IN (4,5) AND deleted = 0
      GROUP BY user_id;
    ', 'KEY (user_id)');

    $this->createTable('bp_social_connection_summary', '
      SELECT
        u.id AS user_id,
        fb.created AS fb,
        tw.created AS tw,
        li.created AS li,
        s.count,
        s.mdate,
        s.date

      FROM users AS u

      LEFT JOIN
      (
        SELECT user_id, created
        FROM bp_social_connections
        WHERE type = "f"
      ) AS fb ON u.id = fb.user_id

      LEFT JOIN
      (
        SELECT user_id, created
        FROM bp_social_connections
        WHERE type = "t"
      ) AS tw ON u.id = tw.user_id

      LEFT JOIN
      (
        SELECT user_id, created
        FROM bp_social_connections
        WHERE type = "l"
      ) AS li ON u.id = li.user_id

      LEFT JOIN
      (
        SELECT user_id, COUNT(*) AS count, MIN(created) AS mdate, MAX(created) AS date
        FROM bp_social_connections
        GROUP BY user_id
      ) AS s ON u.id = s.user_id

      HAVING count > 0;
    ', 'PRIMARY KEY (user_id)');

    $this->createAbsTimeDiff('bp_social_connection_summary', 'user_id', array(
      'fb',
      'tw',
      'li',
      'mdate',
      'date',
    ));
  }

  /**
   * skills
   */
  protected function process_skills()
  {
    $this->createTable('bp_paid_skills', '
      SELECT p.project_id, e.employer_id, e.freelancer_id, e.amount, s.skill_id, "f" AS type
      FROM fr_jobs AS j
      INNER JOIN fr_jobs_skills AS s ON j.id = s.job_id
      INNER JOIN fr_assignments AS a ON j.id = a.job_id
      INNER JOIN projects AS p ON a.id = p.project_job_id AND p.project_type = 101 AND p.project_deleted = 0 AND p.project_fraud = 0
      INNER JOIN bp_fr_earned AS e ON p.project_id = e.project_id

      UNION

      SELECT p.project_id, e.employer_id, e.freelancer_id, e.amount, s.skill_id, "d" as type
      FROM dt_projects AS c
      INNER JOIN dt_project_types AS t ON c.project_type_id = t.id
      INNER JOIN dt_project_types_skills AS s ON t.id = s.project_type_id
      INNER JOIN projects AS p ON c.id = p.project_job_id AND p.project_type = 2 AND p.project_deleted = 0 AND p.project_fraud = 0
      INNER JOIN bp_dt_earned AS e ON p.project_id = e.project_id;
    ', 'KEY (project_id), KEY (employer_id), KEY (freelancer_id), KEY (skill_id)');

    $this->createTable('bp_freelancer_paid_skill_summary', '
      SELECT
        s.freelancer_id AS user_id,
        s.skill_id,
        COUNT(*) AS count,
        SUM(s.amount) AS amount,
        SUM(s.amount / t.count) AS samount

      FROM bp_paid_skills AS s
      INNER JOIN
      (
        SELECT project_id, COUNT(*) AS count
        FROM bp_paid_skills
        GROUP BY project_id
      ) AS t ON s.project_id = t.project_id
      GROUP BY s.freelancer_id, s.skill_id;
    ', 'KEY (user_id), KEY (skill_id)');

    $this->createNormalizedFields('bp_freelancer_paid_skill_summary', array(
      'amount',
      'samount',
    ));

    // track user-declared skills against paid skills
    $this->createTable('bp_freelancer_paid_skills', '
      SELECT
        t.user_id,
        t.skill_id,
        CAST(t.user_flag AS DECIMAL(1,0)) AS user_flag,
        CAST(t.user_featured AS DECIMAL(1,0)) AS user_featured,
        CAST(t.paid_flag AS DECIMAL(1,0)) AS paid_flag,
        t.paid_count,
        t.paid_amount,
        CAST(t.both_flag AS DECIMAL(1,0)) AS both_flag

      FROM
      (
        SELECT
          f.user_id,
          COALESCE(usk.skill_id, psk.skill_id) AS skill_id,
          IF(usk.skill_id IS NULL, 0, 1) AS user_flag,
          usk.featured AS user_featured,
          IF(psk.skill_id IS NULL, 0, 1) AS paid_flag,
          COALESCE(psk.count, 0) AS paid_count,
          COALESCE(psk.amount, 0) AS paid_amount,
          IF(usk.skill_id IS NULL OR psk.skill_id IS NULL, 0, 1) AS both_flag

        FROM bp_freelancers AS f
        LEFT JOIN users_skills AS usk ON f.user_id = usk.user_id
        LEFT JOIN bp_freelancer_paid_skill_summary AS psk ON f.user_id = psk.user_id AND usk.skill_id = psk.skill_id
        WHERE (usk.skill_id IS NOT NULL OR psk.skill_id IS NOT NULL)

        UNION

        SELECT
          f.user_id,
          psk.skill_id AS skill_id,
          0 AS user_flag,
          0 AS user_featured,
          1 AS paid_flag,
          psk.count AS paid_count,
          psk.amount AS paid_amount,
          0 AS both_flag

        FROM bp_freelancers AS f
        INNER JOIN bp_freelancer_paid_skill_summary AS psk ON f.user_id = psk.user_id
        LEFT JOIN users_skills AS usk ON f.user_id = usk.user_id AND psk.skill_id = usk.skill_id
        WHERE usk.skill_id IS NULL
      ) AS t
      ORDER BY t.user_id, t.skill_id;
    ', 'PRIMARY KEY (user_id, skill_id), KEY (user_id), KEY (skill_id)');

    // users skills and categories
    $this->createTable('bp_categories', '
      SELECT a.user_id, s.category_id, COUNT(*) AS count
      FROM bp_freelancers AS a
      INNER JOIN users_skills AS u ON a.user_id = u.user_id
      INNER JOIN skills_and_subcategories AS s ON u.skill_id = s.id
      GROUP BY a.user_id, s.category_id;
    ', 'KEY (user_id), KEY (category_id)');

    // users by skills
    $this->createTable('bp_category_summary', '
      SELECT
        a.user_id,
        c1.count AS c1,
        c4.count AS c4,
        c5.count AS c5,
        c6.count AS c6,
        c8.count AS c8,
        c9.count AS c9,
        c25.count AS c25,
        c41.count AS c41,
        t.total AS total,
        t.count AS count

      FROM
        bp_freelancers AS a

      LEFT JOIN
      (
        SELECT user_id, count FROM bp_categories WHERE category_id = 1
      ) AS c1 ON a.user_id = c1.user_id

      LEFT JOIN
      (
        SELECT user_id, count FROM bp_categories WHERE category_id = 4
      ) AS c4 ON a.user_id = c4.user_id

      LEFT JOIN
      (
        SELECT user_id, count FROM bp_categories WHERE category_id = 5
      ) AS c5 ON a.user_id = c5.user_id

      LEFT JOIN
      (
        SELECT user_id, count FROM bp_categories WHERE category_id = 6
      ) AS c6 ON a.user_id = c6.user_id

      LEFT JOIN
      (
        SELECT user_id, count FROM bp_categories WHERE category_id = 8
      ) AS c8 ON a.user_id = c8.user_id

      LEFT JOIN
      (
        SELECT user_id, count FROM bp_categories WHERE category_id = 9
      ) AS c9 ON a.user_id = c9.user_id

      LEFT JOIN
      (
        SELECT user_id, count FROM bp_categories WHERE category_id = 25
      ) AS c25 ON a.user_id = c25.user_id

      LEFT JOIN
      (
        SELECT user_id, count FROM bp_categories WHERE category_id = 41
      ) AS c41 ON a.user_id = c41.user_id

      LEFT JOIN
      (
        SELECT user_id, SUM(count) AS total, COUNT(*) AS count FROM bp_categories
        WHERE category_id IN (1,4,5,6,8,9,25,41)
        GROUP BY user_id
      ) AS t ON a.user_id = t.user_id

      WHERE t.user_id IS NOT NULL;
    ', 'PRIMARY KEY (user_id)');

    $this->createUserNormalizedFields('bp_category_summary', 'user_id', array(
      'c1',
      'c4',
      'c5',
      'c6',
      'c8',
      'c9',
      'c25',
      'c41',
      'total',
      'count',
    ));

    // paid categories by user
    $this->createTable('bp_paid_categories', '
      SELECT
        p.user_id,
        s.category_id,
        COUNT(*) AS count,
        SUM(user_flag) AS user_flag,
        SUM(user_featured) AS user_featured,
        SUM(paid_flag) AS paid_flag,
        SUM(paid_count) AS paid_count,
        SUM(paid_amount) AS paid_amount,
        SUM(both_flag) AS both_flag

      FROM bp_freelancer_paid_skills AS p
      INNER JOIN skills_and_subcategories AS s ON p.skill_id = s.id
      WHERE s.category_id IS NOT NULL
      GROUP BY p.user_id, s.category_id
      HAVING paid_amount > 0
      ORDER BY p.user_id, s.category_id;
    ', 'PRIMARY KEY (user_id, category_id), KEY (user_id), KEY (category_id)');

    $this->createTable('bp_paid_category_summary', '
      SELECT
        a.user_id,
        c1.count AS c1,
        c4.count AS c4,
        c5.count AS c5,
        c6.count AS c6,
        c8.count AS c8,
        c9.count AS c9,
        c25.count AS c25,
        c41.count AS c41,
        t.total AS total,
        t.count AS count

      FROM
        bp_freelancers AS a

      LEFT JOIN
      (
        SELECT user_id, count FROM bp_paid_categories WHERE category_id = 1
      ) AS c1 ON a.user_id = c1.user_id

      LEFT JOIN
      (
        SELECT user_id, count FROM bp_paid_categories WHERE category_id = 4
      ) AS c4 ON a.user_id = c4.user_id

      LEFT JOIN
      (
        SELECT user_id, count FROM bp_paid_categories WHERE category_id = 5
      ) AS c5 ON a.user_id = c5.user_id

      LEFT JOIN
      (
        SELECT user_id, count FROM bp_paid_categories WHERE category_id = 6
      ) AS c6 ON a.user_id = c6.user_id

      LEFT JOIN
      (
        SELECT user_id, count FROM bp_paid_categories WHERE category_id = 8
      ) AS c8 ON a.user_id = c8.user_id

      LEFT JOIN
      (
        SELECT user_id, count FROM bp_paid_categories WHERE category_id = 9
      ) AS c9 ON a.user_id = c9.user_id

      LEFT JOIN
      (
        SELECT user_id, count FROM bp_paid_categories WHERE category_id = 25
      ) AS c25 ON a.user_id = c25.user_id

      LEFT JOIN
      (
        SELECT user_id, count FROM bp_paid_categories WHERE category_id = 41
      ) AS c41 ON a.user_id = c41.user_id

      LEFT JOIN
      (
        SELECT user_id, SUM(count) AS total, COUNT(*) AS count FROM bp_paid_categories
        WHERE category_id IN (1,4,5,6,8,9,25,41)
        GROUP BY user_id
      ) AS t ON a.user_id = t.user_id

      WHERE t.user_id IS NOT NULL;
    ', 'PRIMARY KEY (user_id)');

    $this->createUserNormalizedFields('bp_paid_category_summary', 'user_id', array(
      'c1',
      'c4',
      'c5',
      'c6',
      'c8',
      'c9',
      'c25',
      'c41',
      'total',
      'count',
    ));
  }

  /**
   * user session lengths
   */
  protected function process_session()
  {
    // last modified time for each user
    $this->createTable('bp_session_modified', '
      SELECT
        user_id,
        MAX(modified) AS modified

      FROM session_length
      GROUP BY user_id;
    ', 'PRIMARY KEY (user_id)');

    // session time for each user
    $this->createTable('bp_session_time', '
      SELECT s.*, TIMESTAMPDIFF(SECOND, time_begin, s.modified) AS duration
      FROM session_length AS s;
    ', 'PRIMARY KEY (id), KEY (user_id)');

    // session time for each user
    $this->createTable('bp_session_length', '
      SELECT
        NULL AS id,
        s.user_id,
        s.time_begin,
        s.modified

      FROM session_length AS s

      INNER JOIN
      (
        SELECT user_id
        FROM session_length
        GROUP BY user_id
        HAVING COUNT(*) > 1
      ) AS t ON s.user_id = t.user_id

      ORDER BY s.user_id, s.time_begin;
    ', 'id INTEGER NOT NULL AUTO_INCREMENT, PRIMARY KEY (id), KEY (user_id)');

    // session time diff (between sessions)
    $this->createTable('bp_session_diff', '
      SELECT a.user_id, a.time_begin, a.modified, TIMESTAMPDIFF(SECOND, a.modified, b.time_begin) AS seconds
      FROM bp_session_length AS a
      INNER JOIN bp_session_length AS b ON a.user_id = b.user_id AND a.id = b.id - 1;
    ', 'KEY (user_id)');

    // session time diff (between sessions)
    $this->createTable('bp_session_stats', '
      SELECT
        t.*,
        d.count AS dcount,
        d.average AS daverage,
        d.max AS dmax

      FROM
      (
        SELECT
          t.user_id,
          MAX(t.time_begin) AS time_begin,
          MAX(t.modified) AS modified,
          AVG(t.update_count) AS avg_updates,
          MAX(t.update_count) AS max_updates,
          AVG(t.duration) AS avg_duration,
          MAX(t.duration) AS max_duration,
          COUNT(*) AS count
        FROM bp_session_time AS t
        GROUP BY t.user_id
      ) AS t

      LEFT JOIN
      (
        SELECT
          d.user_id,
          COUNT(*) AS count,
          AVG(seconds) AS average,
          MAX(seconds) AS max
        FROM bp_session_diff AS d
        GROUP BY d.user_id
      ) AS d ON t.user_id = d.user_id
    ', 'PRIMARY KEY (user_id)');

    // update with bayesian average
    $row = $this->select('
      SELECT
        AVG(count) AS C,
        SUM(count * avg_updates) / SUM(count) AS m_updates,
        SUM(count * avg_duration) / SUM(count) AS m_duration,
        AVG(dcount) AS Cd,
        SUM(dcount * daverage) / SUM(dcount) AS md
      FROM bp_session_stats;
    ')->row();
    $C = $row->C;
    $m_updates = $row->m_updates;
    $m_duration = $row->m_duration;
    $Cd = $row->Cd;
    $md = $row->md;

    // add columns to comment time stats table
    $this->createRatingColumns('bp_session_stats', array(
      'bayes_updates' => "(($C * $m_updates) + (count * avg_updates)) / ($C + count)",
      'bayes_duration' => "(($C * $m_duration) + (count * avg_duration)) / ($C + count)",
      'bayes_diff' => "(($Cd * $md) + (dcount * daverage)) / ($Cd + dcount)",
    ));

    // calculate expected wait time from now until next login
    // - this is the absolute value of the difference between now and
    //   the last modified time + the bayesian average, unless the
    //   difference between now and modified is less

    // add columns to comment time stats table
    $this->createRatingColumns('bp_session_stats', array(
      'bayes_next' => "IF((bayes_diff IS NULL) OR (TIMESTAMPDIFF(SECOND, modified, '".dbtime()."') < ABS(TIMESTAMPDIFF(SECOND, TIMESTAMPADD(SECOND, bayes_diff, modified), '".dbtime()."'))), TIMESTAMPDIFF(SECOND, modified, '".dbtime()."'), ABS(TIMESTAMPDIFF(SECOND, TIMESTAMPADD(SECOND, bayes_diff, modified), '".dbtime()."')))"
    ));

    $this->createAbsTimeDiff('bp_session_stats', 'user_id', array(
      'time_begin',
      'modified',
    ));

    $this->createUserNormalizedFields('bp_session_stats', 'user_id', array(
      'avg_updates',
      'max_updates',
      'avg_duration',
      'max_duration',
      'count',
      'dcount',
      'daverage',
      'dmax',
      'bayes_updates',
      'bayes_duration',
      'bayes_diff',
      'bayes_next',
    ));
  }

  /**
   * payments
   */
  protected function process_payments()
  {
    // payment activity
    $this->createTable('bp_payment_activity', '
      SELECT
        a.provider_id AS freelancer_id,
        p.project_owner_id AS employer_id,
        p.project_id,
        COUNT(*) AS count,
        MIN(inv.created) AS mdate,
        MAX(inv.modified) AS date,
        MIN(inv.amt_total - inv.amt_tax) AS mamount,
        MAX(inv.amt_total - inv.amt_tax) AS amount,
        AVG(inv.amt_total - inv.amt_tax) AS aamount,
        "f" AS type

      FROM invoices AS inv
      INNER JOIN projects AS p ON inv.project_id = p.project_id AND p.project_deleted = 0 AND p.project_fraud = 0
      INNER JOIN fr_assignments AS a ON p.project_job_id = a.id AND p.project_type = 101
      WHERE inv.status = 1 AND ((inv.action & 0xff000002) = 0x02000002 OR (inv.action & 0xff000008) = 0x02000008)
      GROUP BY p.project_id, p.project_owner_id, a.provider_id

      UNION

      SELECT
        e.designer_id AS freelancer_id,
        p.project_owner_id AS employer_id,
        p.project_id,
        1 AS count,
        COALESCE(MIN(w.confirmed), MIN(e.date)) AS mdate,
        COALESCE(MAX(w.confirmed), MAX(e.date)) AS date,
        SUM(z.amount) AS mamount,
        SUM(z.amount) AS amount,
        SUM(z.amount) AS aamount,
        "d" AS type

      FROM dt_projects_winners AS w
      INNER JOIN dt_prizes AS z ON w.project_id = z.project_id AND w.prize_rank = z.prize_rank
      INNER JOIN dt_entries AS e ON w.entry_id = e.id
      INNER JOIN projects AS p ON w.project_id = p.project_job_id AND p.project_type = 2 AND p.project_deleted = 0 AND p.project_fraud = 0
      GROUP BY p.project_id, p.project_owner_id, e.designer_id;
    ', 'KEY (project_id), KEY (freelancer_id), KEY (employer_id)');

    // payments to freelancers
    $this->createTable('bp_payment_to_freelancers', '
      SELECT
        freelancer_id AS user_id,
        employer_id,
        COUNT(*) AS count,
        MIN(mdate) AS mdate,
        MAX(date) AS date,
        MIN(mamount) AS mamount,
        MAX(amount) AS amount,
        SUM(count * aamount) AS total,
        SUM(count * aamount) / SUM(count) AS average,
        SUM(count) AS acount

      FROM bp_payment_activity
      GROUP BY freelancer_id, employer_id;
    ', 'KEY (user_id), KEY (employer_id)');

    $this->createTable('bp_payment_to_freelancer_summary', '
      SELECT
        user_id,
        COUNT(*) AS employer_count,
        MIN(mdate) AS mdate,
        MAX(date) AS date,
        MIN(mamount) AS mamount,
        MAX(amount) AS amount,
        SUM(total) AS total,
        SUM(total) / SUM(acount) AS average,
        SUM(acount) AS payment_count

      FROM bp_payment_to_freelancers
      GROUP BY user_id;
    ', 'PRIMARY KEY (user_id)');

    // payments from employers
    $this->createTable('bp_payment_from_employers', '
      SELECT
        employer_id AS user_id,
        freelancer_id,
        COUNT(*) AS count,
        MIN(mdate) AS mdate,
        MAX(date) AS date,
        MIN(mamount) AS mamount,
        MAX(amount) AS amount,
        SUM(count * aamount) AS total,
        SUM(count * aamount) / SUM(count) AS average,
        SUM(count) AS acount

      FROM bp_payment_activity
      GROUP BY employer_id, freelancer_id;
    ', 'KEY (user_id), KEY (freelancer_id)');

    $this->createTable('bp_payment_from_employer_summary', '
      SELECT
        user_id,
        COUNT(*) AS freelancer_count,
        MIN(mdate) AS mdate,
        MAX(date) AS date,
        MIN(mamount) AS mamount,
        MAX(amount) AS amount,
        SUM(total) AS total,
        SUM(total) / SUM(acount) AS average,
        SUM(acount) AS payment_count

      FROM bp_payment_from_employers
      GROUP BY user_id;
    ', 'PRIMARY KEY (user_id)');

    // payments by project
    $this->createTable('bp_payment_by_project', '
      SELECT
        project_id,
        COUNT(*) AS count,
        MIN(mdate) AS mdate,
        MAX(date) AS date,
        MIN(mamount) AS mamount,
        MAX(amount) AS amount,
        SUM(count * aamount) / SUM(count) AS aamount,
        SUM(count) AS acount

      FROM bp_payment_activity
      GROUP BY project_id;
    ', 'PRIMARY KEY (project_id)');

    // payments gone to the htw account
    $this->createTable('bp_payment_fees', '
        SELECT
          employer_id,
          project_id,
          COUNT(amount) AS count,
          MAX(date) AS date,
          SUM(amount) AS amount,
          AVG(amount) as aamount,
          type
        FROM
        (
          SELECT
            ledger.user_id AS employer_id,
            ledger.project_id AS project_id,
            ledger.debit AS amount,
            ledger.modified AS date,
            ledger.type AS ltype,
            IF(projects.project_type = 3, "f", "d") AS type
          FROM ledger
          JOIN projects ON projects.project_id = ledger.project_id
          WHERE ledger.credit = 0
            AND ledger.status = 1
            AND ledger.x_user_id IS null
            AND ledger.x_project_id IS NOT NULL
            AND ledger.type NOT IN (16384, 16)
            AND (ledger.attr & 32768 = 0)
            AND project_type IN (3,2)
            AND project_fraud = 0
          ORDER BY project_id
        ) AS t
        GROUP BY employer_id, project_id, type
    ', 'KEY (employer_id), KEY(project_id)');
  }

  /**
   * misc
   */
  protected function process_misc()
  {
    // most recent addresses
    $this->createTable('bp_addresses', '
      SELECT a.user_id, a.city, a.state, a.country_id
      FROM bp_freelancers AS f
      INNER JOIN addresses AS a ON f.user_id = a.user_id
      WHERE a.change_date = (SELECT MAX(change_date) FROM addresses AS a2 WHERE f.user_id = a2.user_id)
      GROUP BY f.user_id;
    ', 'PRIMARY KEY (user_id)');

    // different types of employer counts per user
    $this->createTable('bp_employer_count', '
      SELECT
        a.user_id,
        my.count AS my,
        fr_single.count AS fr_single,
        fr_multiple.count AS fr_multiple,
        dt_single.count AS dt_single,
        fr_multiple.count AS dt_multiple,
        single.count AS single,
        multiple.count AS multiple

      FROM bp_freelancers AS a

      LEFT JOIN
      (
        SELECT u.freelancer_id AS user_id, COUNT(*) AS count
        FROM users_my_freelancers AS u
        WHERE u.deleted = 0
        GROUP BY u.freelancer_id
      ) AS my ON a.user_id = my.user_id

      LEFT JOIN
      (
        SELECT freelancer_id AS user_id, COUNT(*) AS count
        FROM bp_earned_employer
        WHERE count = 1 AND type = "f"
        GROUP BY freelancer_id
      ) AS fr_single ON a.user_id = fr_single.user_id

      LEFT JOIN
      (
        SELECT freelancer_id AS user_id, COUNT(*) AS count
        FROM bp_earned_employer
        WHERE count > 1 AND type = "f"
        GROUP BY freelancer_id
      ) AS fr_multiple ON a.user_id = fr_multiple.user_id

      LEFT JOIN
      (
        SELECT freelancer_id AS user_id, COUNT(*) AS count
        FROM bp_earned_employer
        WHERE count = 1 AND type = "d"
        GROUP BY freelancer_id
      ) AS dt_single ON a.user_id = dt_single.user_id

      LEFT JOIN
      (
        SELECT freelancer_id AS user_id, COUNT(*) AS count
        FROM bp_earned_employer
        WHERE count > 1 AND type = "d"
        GROUP BY freelancer_id
      ) AS dt_multiple ON a.user_id = dt_multiple.user_id

      LEFT JOIN
      (
        SELECT freelancer_id AS user_id, COUNT(*) AS count
        FROM bp_earned_employer
        WHERE count = 1
        GROUP BY freelancer_id
      ) AS single ON a.user_id = single.user_id

      LEFT JOIN
      (
        SELECT freelancer_id AS user_id, COUNT(*) AS count
        FROM bp_earned_employer
        WHERE count > 1
        GROUP BY freelancer_id
      ) AS multiple ON a.user_id = multiple.user_id

      WHERE
        my.user_id IS NOT NULL OR
        fr_single.user_id IS NOT NULL OR
        fr_multiple.user_id IS NOT NULL OR
        dt_single.user_id IS NOT NULL OR
        dt_multiple.user_id IS NOT NULL OR
        single.user_id IS NOT NULL OR
        multiple.user_id IS NOT NULL
    ', 'PRIMARY KEY (user_id)');

    $this->createUserNormalizedFields('bp_employer_count', 'user_id', array(
      'my',
      'fr_single',
      'fr_multiple',
      'dt_single',
      'dt_multiple',
      'single',
      'multiple',
    ));

    // user profile
    $this->createTable('bp_user_stats', '
      SELECT
        u.id AS user_id,
        IF(a.user_id IS NULL, 0, 1) AS freelancer,
        m.modified AS last_online,
        IF(u.hourly_rate < 1, NULL, u.hourly_rate) AS hourly_rate,
        COALESCE(u.availability, 0) AS availability,
        u.profile_completeness,
        u.avatar_type,
        CASE
          WHEN u.avatar_type = 2 THEN 1
          WHEN u.avatar_custom = 1 THEN 1
          ELSE 0
        END AS has_avatar,
        IF((u.about IS NULL OR TRIM(u.about) = "") AND (u.keyword_description IS NULL OR TRIM(u.keyword_description) = ""), 0, 1) AS has_blurb,
        IF(b1.badge_id IS NULL, 0, 1) AS b1

      FROM users AS u
      LEFT JOIN bp_freelancers AS a ON u.id = a.user_id
      LEFT JOIN bp_session_modified AS m ON u.id = m.user_id
      LEFT JOIN users_badges AS b1 ON u.id = b1.user_id AND b1.badge_id = 1;
    ', 'PRIMARY KEY (user_id)');

    $this->createAbsTimeDiff('bp_user_stats', 'user_id', array(
      'last_online',
    ));

    $this->createUserNormalizedFields('bp_user_stats', 'user_id', array(
      'hourly_rate',
      'availability',
      'profile_completeness',
    ));

    // how many users per skill
    $this->createTable('bp_skill_user_count', '
      SELECT
        f.skill_id,
        f.count AS count,
        a.count AS avatar_count,
        b.count AS blurb_count,
        c.count AS avatar_blurb_count

      FROM
      (
        SELECT s.skill_id, COUNT(*) AS count
        FROM users_skills AS s
        INNER JOIN bp_user_stats AS u ON s.user_id = u.user_id AND u.freelancer = 1
        GROUP BY s.skill_id
      ) AS f

      LEFT JOIN
      (
        SELECT s.skill_id, COUNT(*) AS count
        FROM users_skills AS s
        INNER JOIN bp_user_stats AS u ON s.user_id = u.user_id AND u.has_avatar = 1 AND u.freelancer = 1
        GROUP BY s.skill_id
      ) AS a ON f.skill_id = a.skill_id

      LEFT JOIN
      (
        SELECT s.skill_id, COUNT(*) AS count
        FROM users_skills AS s
        INNER JOIN bp_user_stats AS u ON s.user_id = u.user_id AND u.has_blurb = 1 AND u.freelancer = 1
        GROUP BY s.skill_id
      ) AS b ON f.skill_id = b.skill_id

      LEFT JOIN
      (
        SELECT s.skill_id, COUNT(*) AS count
        FROM users_skills AS s
        INNER JOIN bp_user_stats AS u ON s.user_id = u.user_id AND u.has_avatar = 1 AND u.has_blurb = 1 AND u.freelancer = 1
        GROUP BY s.skill_id
      ) AS c ON f.skill_id = c.skill_id
    ', 'PRIMARY KEY (skill_id)');

    // dwell stats per user
    $this->createTable('bp_geo_dwell', '
      SELECT
        t.user_id,
        MIN(t.time_begin) AS time_begin,
        MAX(t.modified) AS modified,
        TIMESTAMPDIFF(SECOND, MIN(t.time_begin), MAX(t.modified)) AS seconds,
        COUNT(DISTINCT t.ip_address) AS ip_count,
        TIMESTAMPDIFF(SECOND, MIN(t.time_begin), MAX(t.modified)) / COUNT(DISTINCT t.ip_address) AS seconds_per_ip,
        COUNT(DISTINCT i.geo_id) AS geo_count,
        TIMESTAMPDIFF(SECOND, MIN(t.time_begin), MAX(t.modified)) / COUNT(DISTINCT i.geo_id) AS seconds_per_geo

      FROM bp_iptrack AS t
      INNER JOIN bp_ipgeo AS i ON t.ipgeo_id = i.id AND i.geo_id IS NOT NULL
      GROUP BY t.user_id;
    ', 'PRIMARY KEY (user_id)', null, 'bp_iptrack, bp_ipgeo');
  }

  /**
   * Creates a table of search terms for each user as a giant string so
   * we can run where 'like' statements on it.  This will result in full
   * table scan (because of the 'like' statements) every time, but is
   * probably the best simple implementation.  A faster implementation
   * would be based indexed trigram matches, but that is more complex.
   *
   * Browse people search currently spans:
   * - user_names, first_name, last_name
   * - countries
   * - user skills
   */
  public function process_search()
  {
    $this->db->query('SET group_concat_max_len=2048;');

    $this->createTable('bp_search_terms', '
      SELECT
        f.user_id AS user_id,
        CONCAT_WS(" ", u.user_name, u.first_name, u.last_name, c.name, GROUP_CONCAT(ss.name SEPARATOR " ")) AS search_terms

      FROM bp_freelancers AS f
      INNER JOIN users AS u ON f.user_id = u.id
      LEFT JOIN users_skills AS us ON f.user_id = us.user_id
      LEFT JOIN skills_and_subcategories AS ss ON us.skill_id = ss.id AND ss.category_id = 25
      LEFT JOIN bp_addresses AS a ON f.user_id = a.user_id
      LEFT JOIN countries AS c ON a.country_id = c.id
      GROUP BY f.user_id;
    ', 'search_terms TEXT NOT NULL, PRIMARY KEY (user_id)');
  }

  /**
   * project-related data
   */
  public function process_project_stats()
  {
    $this->createTable('bp_project_entries_per_project', '
      SELECT p.project_id, COUNT(*) AS count
      FROM dt_entries AS e
      INNER JOIN projects AS p ON e.project_id = p.project_job_id AND p.project_type = 2
      WHERE e.project_id > 0
      GROUP BY p.project_id;
    ', 'KEY (project_id)');

    $this->createTable('bp_project_time_to_entry', '
      SELECT
        e.id AS entry_id,
        p.project_id,
        e.designer_id AS user_id,
        e.date,
        d.start_date,
        CASE
          WHEN e.date < d.start_date THEN d.length * 24 * 60 * 60
          ELSE TIMESTAMPDIFF(SECOND, d.start_date, e.date)
        END AS time_to_entry,
        CASE
          WHEN e.date < d.start_date THEN 1
          ELSE TIMESTAMPDIFF(SECOND, d.start_date, e.date) / (d.length * 24 * 60 * 60)
        END AS percent_time_to_entry

      FROM dt_entries AS e
      INNER JOIN dt_projects AS d ON e.project_id = d.id AND d.start_date IS NOT NULL
      INNER JOIN projects AS p ON d.id = p.project_job_id AND p.project_type = 2
      WHERE e.deleted = 0 AND e.withdrawn = 0 AND e.old_withdrawn = 0;
    ', 'KEY (project_id)');

    $this->createTable('bp_project_time_to_designer', '
      SELECT project_id, user_id, MIN(date) AS date, MIN(start_date) AS start_date, MIN(time_to_entry) AS time_to_entry, MIN(percent_time_to_entry) AS percent_time_to_entry
      FROM bp_project_time_to_entry
      GROUP BY project_id, user_id;
    ', 'KEY (project_id)');

    $this->createTable('bp_project_entries_to_winner', '
      SELECT
        pc.project_id,
        pe.project_id AS entry_id,
        t1.designer_id,
        SUM(IF(t1.designer_id = e.designer_id, 1, 0)) AS winner_entry_count,
        SUM(IF(t1.designer_id = e.designer_id, 1, 0)) / COUNT(*) AS percent_winner_entry_count,
        SUM(IF(e.deleted = 0 or e.withdrawn = 0 or e.old_withdrawn = 0, 1, 0)) AS exclude_deleted,
        SUM(IF(e.deleted = 0 or e.withdrawn = 0 or e.old_withdrawn = 0, 1, 0)) / t1.entry_count AS percent_exclude_deleted,
        COUNT(*) AS include_deleted,
        COUNT(*) / t1.entry_count AS percent_include_deleted,
        t1.entry_count,
        t1.winner_count,
        p.start_date AS project_date,
        e.date AS entry_date,
        TIMESTAMPDIFF(SECOND, p.start_date, e.date) AS time_to_winner,
        TIMESTAMPDIFF(SECOND, p.start_date, e.date) / (p.length * 24 * 60 * 60) AS percent_time_to_winner

      FROM
      (
        SELECT
          ts.*,
          te.designer_id

        FROM
        (
          SELECT
            project_id,
            MIN(IF(is_winner = 1, id, NULL)) AS entry_id,
            count(*) AS entry_count,
            SUM(is_winner) AS winner_count

          FROM dt_entries
          GROUP BY project_id
        ) AS ts
        INNER JOIN dt_entries AS te ON ts.entry_id = te.id
      ) AS t1

      INNER JOIN dt_entries AS e ON t1.project_id = e.project_id AND t1.entry_id >= e.id
      INNER JOIN dt_projects AS p ON t1.project_id = p.id AND p.deleted = 0
      INNER JOIN projects AS pc ON t1.project_id = pc.project_job_id AND pc.project_type = 2 AND pc.project_fraud = 0
      INNER JOIN projects AS pe ON t1.entry_id = pe.project_job_id AND pe.project_type = 102 AND pe.project_fraud = 0

      GROUP BY e.project_id;
    ', 'KEY (project_id)');

    $this->createTable('bp_project_time_to_confirm', '
      SELECT
        pc.project_id AS project_id,
        pe.project_id AS entry_id,
        project_end_date,
        IF(project_end_diff <= 0, NULL, project_end_diff) AS project_end_diff,
        entry_date,
        IF(entry_diff <= 0, NULL, entry_diff) AS entry_diff,
        confirmed

      FROM
      (
        SELECT
          w.id,
          w.project_id,
          w.entry_id,
          TIMESTAMPADD(DAY, p.length, p.start_date) AS project_end_date,
          TIMESTAMPDIFF(SECOND, TIMESTAMPADD(DAY, p.length, p.start_date), w.confirmed) AS project_end_diff,
          e.date AS entry_date,
          TIMESTAMPDIFF(SECOND, e.date, w.confirmed) AS entry_diff,
          w.confirmed

        FROM dt_projects_winners AS w
        INNER JOIN dt_projects AS p ON w.project_id = p.id
        INNER JOIN dt_entries AS e ON w.entry_id = e.id
        WHERE w.confirmed IS NOT NULL AND w.prize_rank = 1
        GROUP BY project_id
      ) AS t
      INNER JOIN projects AS pc ON t.project_id = pc.project_job_id AND pc.project_type = 2
      INNER JOIN projects AS pe ON t.entry_id = pe.project_job_id AND pe.project_type = 102
    ', 'KEY (project_id), KEY (project_end_diff), KEY (entry_diff)');

    $this->createTable('bp_dt_healthy', '
      SELECT
        p.project_id,
        p.project_owner_id AS owner_id,
        c.contest_cmnt_cnt,
        e.entry_cmnt_cnt,
        e.designer_cmnt_cnt,
        r.num_rated,
        n.num_entries,
        n.num_designers,
        o.last_online,
        o.atdf_last_online,
        d.last_rated,
        LEAST(((num_rated * 100 * 100 ) / (num_entries * 70)), 100) * 0.50 AS a,
        LEAST(((designer_cmnt_cnt * 100 * 100 ) / (num_designers * 50)), 100) * 0.10 AS b,
        LEAST((contest_cmnt_cnt / 5) * 100, 100) * 0.36 AS c,
        LEAST(TIMESTAMPDIFF(SECOND, d.last_rated, \''.dbtime().'\') / (2 * 60 * 60) * 100, 100) * 0.02 as d,
        LEAST(ABS(TIMESTAMPDIFF(SECOND, LEAST(\''.dbtime().'\', DATE_ADD(d.start_date, INTERVAL d.length DAY)), last_online)) / (1 * 60 * 60) * 100, 100) * 0.02 as e

      FROM projects AS p
      INNER JOIN dt_projects AS d ON p.project_job_id = d.id AND p.project_type = 2

      -- public comments by contest holder
      LEFT JOIN
      (
        SELECT
          p.project_id,
          COUNT(*) AS contest_cmnt_cnt

        FROM comments AS c
        INNER JOIN projects AS p ON c.freelancer_id IS NULL AND c.user_id = p.project_owner_id AND c.project_id = p.project_id AND p.project_type = 2
        INNER JOIN dt_projects AS d ON p.project_job_id = d.id
        GROUP BY p.project_id
      ) AS c ON p.project_id = c.project_id

      -- private comments by contest holder and number of designers that have contest holder comments
      LEFT JOIN
      (
        SELECT
          p.project_id,
          COUNT(*) AS entry_cmnt_cnt,
          COUNT(DISTINCT c.freelancer_id) AS designer_cmnt_cnt

        FROM comments AS c
        INNER JOIN projects AS p ON c.freelancer_id IS NOT NULL AND c.user_id = p.project_owner_id AND c.project_id = p.project_id AND p.project_type = 2
        GROUP BY p.project_id
      ) AS e ON p.project_id = e.project_id

      -- number of rated entries per project
      LEFT JOIN
      (
        SELECT
          p.project_id,
          COUNT(*) AS num_rated

        FROM dt_entries AS de
        INNER JOIN projects AS p ON de.rating > 0 AND de.project_id = p.project_job_id AND p.project_type = 2
        GROUP BY p.project_id
      ) AS r ON p.project_id = r.project_id

      -- number of entries and designers per project
      LEFT JOIN
      (
        SELECT
          p.project_id,
          COUNT(*) AS num_entries,
          COUNT(DISTINCT de.designer_id) AS num_designers

        FROM dt_entries AS de
        INNER JOIN projects AS p ON de.project_id = p.project_job_id AND p.project_type = 2
        GROUP BY p.project_id
      ) AS n ON p.project_id = n.project_id

      LEFT JOIN bp_user_stats AS o ON p.project_owner_id = o.user_id

      HAVING
        a IS NOT NULL OR
        b IS NOT NULL OR
        c IS NOT NULL OR
        d IS NOT NULL OR
        e IS NOT NULL;
    ', 'PRIMARY KEY (project_id)');

    $this->createAbsTimeDiff('bp_dt_healthy', 'project_id', 'last_rated');
    $this->addRatingColumns('bp_dt_healthy', 'total_health');
    $this->updateColumns('bp_dt_healthy', array(
      'total_health' => 'COALESCE(a, 0) + COALESCE(b, 0) + COALESCE(c, 0) + COALESCE(d, 0) + COALESCE(e, 0)'
    ));
  }

  /**
   * Creates the bp_project_visibility table
   *
   * This method is meant to be run frequently (every 15 minutes)
   *
   * Rules:
   * - if a project id has a parent, and the parent has:
   *   - auth_required = 1, force to 1
   *   - visible = 0, force to 0
   *   - deleted = 1, force to 1
   *
   * Otherwise, take the flags from the projects table.
   *
   * Do additional processing for sets with contest ids because those
   * sets should treat the linked contest as a parent.
   */
  public function process_project_visibility()
  {
    $this->createTable('bp_project_visibility', '
      SELECT
        project_id,
        project_auth_required,
        project_visible,
        project_deleted,
        project_type

      FROM projects
      WHERE project_date IS NOT NULL AND project_date != "0000-00-00 00:00:00";
    ', 'PRIMARY KEY (project_id)');

    // ignore invalid portfolio items
    $this->query('
      DELETE p.*
      FROM bp_project_visibility AS p
      INNER JOIN portfolio_items AS pi ON p.project_id = pi.spid
      WHERE pi.set_id IS NULL;
    ');

    // remove all jobs and assignments
    // - in the future, remove jobs and assignments that don't belong to
    //   the logo store

    $this->query('
      DELETE p.*
      FROM bp_project_visibility AS p
      INNER JOIN fr_jobs AS j ON p.project_id = j.spid;
    ');

    $this->query('
      DELETE p.*
      FROM bp_project_visibility AS p
      INNER JOIN fr_assignments AS a ON p.project_id = a.spid;
    ');

    // contests act as parent to portfolio sets
    $this->query('
      UPDATE portfolio_sets AS ps
      INNER JOIN dt_projects AS c ON ps.contest_id = c.id
      INNER JOIN bp_project_visibility AS vs ON c.spid = vs.project_id
      INNER JOIN bp_project_visibility AS vt ON ps.spid = vt.project_id
      SET
        vt.project_auth_required = GREATEST(vs.project_auth_required, vt.project_auth_required),
        vt.project_visible = LEAST(vs.project_visible, vt.project_visible),
        vt.project_deleted = GREATEST(vs.project_deleted, vt.project_deleted);
    ');

    // users act as parent to:
    // - portfolio_sets
    // - portfolio_items
    // - dt_projects
    // - dt_entries
    // - fr_jobs
    // - fr_assignments

    $this->query('
      UPDATE portfolio_sets AS ps
      INNER JOIN users AS u ON ps.user_id = u.id
      INNER JOIN bp_project_visibility AS vs ON u.spid = vs.project_id
      INNER JOIN bp_project_visibility AS vt ON ps.spid = vt.project_id
      SET
        vt.project_auth_required = GREATEST(vs.project_auth_required, vt.project_auth_required),
        vt.project_visible = LEAST(vs.project_visible, vt.project_visible),
        vt.project_deleted = GREATEST(vs.project_deleted, vt.project_deleted);
    ');

    $this->query('
      UPDATE portfolio_items AS pi
      INNER JOIN users AS u ON pi.user_id = u.id
      INNER JOIN bp_project_visibility AS vs ON u.spid = vs.project_id
      INNER JOIN bp_project_visibility AS vt ON pi.spid = vt.project_id
      SET
        vt.project_auth_required = GREATEST(vs.project_auth_required, vt.project_auth_required),
        vt.project_visible = LEAST(vs.project_visible, vt.project_visible),
        vt.project_deleted = GREATEST(vs.project_deleted, vt.project_deleted);
    ');

    $this->query('
      UPDATE dt_projects AS c
      INNER JOIN users AS u ON c.owner_id = u.id
      INNER JOIN bp_project_visibility AS vs ON u.spid = vs.project_id
      INNER JOIN bp_project_visibility AS vt ON c.spid = vt.project_id
      SET
        vt.project_auth_required = GREATEST(vs.project_auth_required, vt.project_auth_required),
        vt.project_visible = LEAST(vs.project_visible, vt.project_visible),
        vt.project_deleted = GREATEST(vs.project_deleted, vt.project_deleted);
    ');

    $this->query('
      UPDATE dt_entries AS e
      INNER JOIN users AS u ON e.designer_id = u.id
      INNER JOIN bp_project_visibility AS vs ON u.spid = vs.project_id
      INNER JOIN bp_project_visibility AS vt ON e.spid = vt.project_id
      SET
        vt.project_auth_required = GREATEST(vs.project_auth_required, vt.project_auth_required),
        vt.project_visible = LEAST(vs.project_visible, vt.project_visible),
        vt.project_deleted = GREATEST(vs.project_deleted, vt.project_deleted);
    ');

    $this->query('
      UPDATE fr_jobs AS j
      INNER JOIN users AS u ON j.owner_id = u.id
      INNER JOIN bp_project_visibility AS vs ON u.spid = vs.project_id
      INNER JOIN bp_project_visibility AS vt ON j.spid = vt.project_id
      SET
        vt.project_auth_required = GREATEST(vs.project_auth_required, vt.project_auth_required),
        vt.project_visible = LEAST(vs.project_visible, vt.project_visible),
        vt.project_deleted = GREATEST(vs.project_deleted, vt.project_deleted);
    ');

    $this->query('
      UPDATE fr_assignments AS a
      INNER JOIN users AS u ON a.provider_id = u.id
      INNER JOIN bp_project_visibility AS vs ON u.spid = vs.project_id
      INNER JOIN bp_project_visibility AS vt ON a.spid = vt.project_id
      SET
        vt.project_auth_required = GREATEST(vs.project_auth_required, vt.project_auth_required),
        vt.project_visible = LEAST(vs.project_visible, vt.project_visible),
        vt.project_deleted = GREATEST(vs.project_deleted, vt.project_deleted);
    ');

    // update from internal parent links
    $this->query('
      UPDATE projects AS ps
      INNER JOIN projects AS pt ON ps.project_parent_id = pt.project_id
      INNER JOIN bp_project_visibility AS vs ON ps.project_id = vs.project_id
      INNER JOIN bp_project_visibility AS vt ON pt.project_id = vt.project_id
      SET
        vs.project_auth_required = GREATEST(vs.project_auth_required, vt.project_auth_required),
        vs.project_visible = LEAST(vs.project_visible, vt.project_visible),
        vs.project_deleted = GREATEST(vs.project_deleted, vt.project_deleted);
    ');

    // remove all entries because they will have been duplicated by
    // portfolio items already

    $this->query('
      DELETE p.*
      FROM bp_project_visibility AS p
      INNER JOIN dt_entries AS e ON p.project_id = e.spid;
    ');

    // bulk rename temporary tables into real tables
    if (!$this->bulkRename())
    {
      // show grant
      $this->showGrant();
    }

  }

  /**
   * Creates the bp_project_tags table
   *
   * If a project has a parent, take the parent's tags.  If a project
   * has a child, take the child's tags.
   *
   * Do additional processing for sets with contest ids and treat the
   * containing contest as a parent.
   */
  public function process_project_tags()
  {
    $this->createTable('bp_project_tags', '
      -- base tag links
      SELECT tl.project_id, tl.tag_id
      FROM tag_links AS tl
      INNER JOIN tags AS t ON tl.tag_id = t.id AND t.tag_url IS NOT NULL AND t.tag_url != ""
      INNER JOIN bp_project_visibility AS v ON tl.project_id = v.project_id;
    ', 'PRIMARY KEY (project_id, tag_id), KEY (tag_id, project_id)', null, 'bp_project_visibility');

    // add type and industry tags to contests
    $this->query('
      INSERT IGNORE INTO bp_project_tags

      SELECT DISTINCT p.project_id, t.id AS tag_id
      FROM categories AS c
      INNER JOIN dt_project_types AS pt ON pt.category_id = c.id
      INNER JOIN dt_projects AS pc ON pc.project_type_id = pt.id
      INNER JOIN tags AS t ON t.tag_name = pt.name AND t.tag_url IS NOT NULL AND t.tag_url != ""
      INNER JOIN projects AS p ON pc.spid = p.project_id
      INNER JOIN bp_project_visibility AS v ON p.project_id = v.project_id;
    ', 'bp_project_visibility');

    $this->query('
      INSERT IGNORE INTO bp_project_tags

      SELECT DISTINCT pc.spid AS project_id, t.id AS tag_id
      FROM mkt_metadata_niches AS mn
      INNER JOIN mkt_metadata_all_niches AS man ON mn.id = man.mkt_metadata_niche_id AND man.mkt_metadata_type_id = 1
      INNER JOIN tags AS t ON mn.niche_name = t.tag_name AND t.tag_type = 2 AND t.tag_url IS NOT NULL AND t.tag_url != ""
      INNER JOIN dt_projects AS pc ON man.mkt_metadata_source_id = pc.id
      INNER JOIN bp_project_visibility AS v ON pc.spid = v.project_id;
    ', 'bp_project_visibility');

    // transfer contest tags to portfolio sets
    $this->query('
      INSERT IGNORE INTO bp_project_tags

      SELECT DISTINCT ps.spid AS project_id, tl.tag_id
      FROM dt_projects AS c
      INNER JOIN portfolio_sets AS ps ON c.id = ps.contest_id
      INNER JOIN tag_links AS tl ON c.spid = tl.project_id
      INNER JOIN tags AS t ON tl.tag_id = t.id AND t.tag_url IS NOT NULL AND t.tag_url != ""
      INNER JOIN bp_project_visibility AS v ON ps.spid = v.project_id;
    ', 'bp_project_visibility');

    // transfer entry tags to portfolio items
    $this->query('
      INSERT IGNORE INTO bp_project_tags

      SELECT DISTINCT pi.spid AS project_id, tl.tag_id
      FROM portfolio_items AS pi
      INNER JOIN files AS f ON pi.file_id = f.id AND f.type = 13
      INNER JOIN dt_entries AS e ON f.source_id = e.id
      INNER JOIN tag_links AS tl ON e.spid = tl.project_id
      INNER JOIN tags AS t ON tl.tag_id = t.id AND t.tag_url IS NOT NULL AND t.tag_url != ""
      INNER JOIN bp_project_visibility AS v ON pi.spid = v.project_id;
    ', 'bp_project_visibility');

    // process parent/child relationships
    $this->query('
      INSERT IGNORE INTO bp_project_tags

      -- child nodes get tags for parents
      SELECT DISTINCT p.project_id, tl.tag_id
      FROM projects AS p
      INNER JOIN projects AS pp ON p.project_parent_id = pp.project_id
      INNER JOIN bp_project_tags AS tl ON pp.project_id = tl.project_id
      INNER JOIN bp_project_visibility AS v ON p.project_id = v.project_id

      UNION

      -- parent nodes get tags for children
      SELECT DISTINCT pp.project_id, tl.tag_id
      FROM projects AS p
      INNER JOIN projects AS pp ON p.project_parent_id = pp.project_id
      INNER JOIN bp_project_tags AS tl ON p.project_id = tl.project_id
      INNER JOIN bp_project_visibility AS v ON pp.project_id = v.project_id;
    ', 'bp_project_visibility');

    // make a list of all available tags
    $this->createTable('bp_project_tags_available', '
      SELECT t.*
      FROM tags AS t
      INNER JOIN
      (
        SELECT DISTINCT tag_id from bp_project_tags
      ) AS tmp ON t.id = tmp.tag_id;
    ', 'PRIMARY KEY (id), KEY (tag_url)');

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
   * Replace all instances of [space]bp_[character] in $sql with
   * tmp_bp_* to make it easier to transfer constructed queries into
   * this class.  All bp_* tables should be constructed as tmp_bp_*
   * tables until the rename phase.
   *
   * Un-rename table names if they exactly matches something in the list
   * of $excludes.  $excludes must only contain alpha-numeric characters
   * (i.e. don't need to be escaped).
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
   * @param array
   * @return boolean
   */
  protected function createTable($name, $sql, $options = null, $engine = null, $excludes = null)
  {
    $name = trim($name);
    if (empty($name))
    {
      return false;
    }

    $sql = trim($sql);
    if (empty($sql))
    {
      return false;
    }

    $options = trim($options);
    $engine = (empty($engine)) ? 'MyISAM' : trim($engine);
    $exclude = (empty($exclude)) ? array() : $exclude;

    $sql = preg_replace('/([^;])\s*$/', '$1;', $sql);
    $sql = preg_replace('/([\W])(bp_\w)/', '$1tmp_$2', $sql);

    if (!empty($excludes))
    {
      $excludes = (is_string($excludes)) ? preg_split('/,\s/', $excludes, null, PREG_SPLIT_NO_EMPTY) : $excludes;

      // generate a preg_replace expression for exclude because we want
      // to make sure that a space precedes the string
      foreach ($excludes as $exclude)
      {
        $sql = preg_replace('/([\W])tmp_(' . $exclude . ')([\W])/', '$1$2$3', $sql);
      }

    }

    // drop table needs to be run separately from create table because
    // query() can only run one command at a time
    $this->db->query("DROP TABLE IF EXISTS tmp_{$name};");

    // wrap sql into a CREATE TABLE call
    $buf = '';
    $buf .= "CREATE TABLE tmp_{$name}";
    $buf .= (empty($options)) ? ' ' : "({$options})";
    $buf .= "ENGINE=$engine";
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
   * run alter table queries
   *
   * We could use codeigniter's dbforge, but since we're doing so much
   * raw sql in this class already, we may as well do alter table
   * directly.
   *
   * $name is changed to tmp_$name if it exists in the $rename_list.
   *
   * @param string
   * @param string
   * @return boolean
   */
  protected function alterTable($name, $sql)
  {
    $name = trim($name);
    $sql = preg_replace('/([^;])\s*$/', '$1;', $sql);

    $name =  (isset($this->rename_list[$name])) ? 'tmp_' . $name : $name;

    $buf = "ALTER TABLE `{$name}`\n";
    $buf .= $sql;

    return $this->db->query($buf);
  }

  /**
   * run general queries
   *
   * Use renaming like createTable.
   *
   * Return false if query fails.
   *
   * @param string
   * @param array
   * @return boolean
   */
  protected function query($sql, $excludes = null)
  {
    $sql = trim($sql);
    if (empty($sql))
    {
      return false;
    }

    $exclude = (empty($exclude)) ? array() : $exclude;

    $sql = preg_replace('/([^;])\s*$/', '$1;', $sql);
    $sql = preg_replace('/([\W])(bp_\w)/', '$1tmp_$2', $sql);

    if (!empty($excludes))
    {
      $excludes = (is_string($excludes)) ? preg_split('/,\s/', $excludes, null, PREG_SPLIT_NO_EMPTY) : $excludes;

      // generate a preg_replace expression for exclude because we want
      // to make sure that a space precedes the string
      foreach ($excludes as $exclude)
      {
        $sql = preg_replace('/([\W])tmp_(' . $exclude . ')([\W])/', '$1$2$3', $sql);
      }

    }

    // run sql
    return $this->db->query($sql);
  }

  /**
   * add ratings columns
   *
   * Ratings columns are always FLOAT DEFAULT NULL, so we only need to
   * specify their names.  $columns is either an array or a comma-
   * delimited string.
   *
   * @param string
   * @param string|array
   * @return boolean
   */
  protected function addRatingColumns($name, $columns)
  {
    if (is_string($columns))
    {
      $columns = preg_split('/[\s,]+/', $columns);
    }

    if (!is_array($columns) || empty($columns))
    {
      return false;
    }

    $buf = array();
    foreach ($columns as $column)
    {
      $buf[] = "ADD COLUMN `{$column}` FLOAT DEFAULT NULL";
    }

    return $this->alterTable($name, implode(',', $buf));
  }

  /**
   * update columns
   *
   * Do an sql update on table tmp_$name (where name is handled the same
   * way as alterTable()).  $sql is an array of column_name => sql
   * expression.
   *
   * @param string
   * @param array
   * @return boolean
   */
  protected function updateColumns($name, $sql)
  {
    if (!is_array($sql) || empty($sql))
    {
      return false;
    }

    $name = trim($name);
    $name =  (isset($this->rename_list[$name])) ? 'tmp_' . $name : $name;

    $buf = array();
    foreach ($sql AS $column => $expr)
    {
      $buf[] = "`{$column}` = ({$expr})\n";
    }

    return $this->db->query("UPDATE `{$name}` SET\n" . implode(",\n", $buf) . ';');
  }

  /**
   * add rating column and calculate
   *
   * Call addRatingColumns with array_keys($buf), and updateColumns with
   * $buf.
   *
   * @param stirng
   * @param array
   * @return boolean
   */
  protected function createRatingColumns($name, $buf)
  {
    if (!$this->addRatingColumns($name, array_keys($buf)))
    {
      return false;
    }

    return $this->updateColumns($name, $buf);
  }

  /**
   * standard select
   *
   * Runs $sql as a query ($sql is expected to be a SELECT), and remap
   * table names if necessary.
   *
   * Returns codeigniter query object.
   *
   * @param string
   * @return object
   */
  protected function select($sql)
  {
    $sql = preg_replace('/([^;])\s*$/', '$1;', $sql);
    $sql = preg_replace('/(\s)(bp_\w)/', '$1tmp_$2', $sql);

    return $this->db->query($sql);
  }

  /**
   * add the absolute time difference between now and a date field
   *
   * Difference is in seconds.  Adds a new field prefixed with atdf_.
   * If $normalize is true, also create normalized fields.
   *
   * @param string
   * @param string|array
   * @param bool
   */
  protected function createAbsTimeDiff($table, $join_field, $field, $normalize = true)
  {
    // array adapter
    if (is_array($field))
    {
      foreach ($field AS $f)
      {
        $this->{__FUNCTION__}($table, $join_field, $f, $normalize);
      }

      return;
    }

    // normal function start
    $this->createRatingColumns($table, array(
      "atdf_$field" => "ABS(TIMESTAMPDIFF(SECOND, '".dbtime()."', $field))"
    ));

    if( $normalize )
      $this->createUserNormalizedFields($table, $join_field, "atdf_$field");
  }

  /**
   * add generic normalized fields to table
   *
   * Only works with numeric fields (not dates).  For date support, we
   * need to convert date columns into numerics first.
   *
   * prefix with
   * - nl: normalize linear
   *
   * @param string
   * @param string|array
   */
  protected function createNormalizedFields($table, $field)
  {
    // array adapter
    if (is_array($field))
    {
      foreach ($field AS $f)
      {
        $this->{__FUNCTION__}($table, $f);
      }

      return;
    }

    // normal function start
    $table = trim($table);
    $tmp_bp_table =  (isset($this->rename_list[$table])) ? 'tmp_' . $table : $table;

    // get max and count of $field
    $row = $this->db->query("
      SELECT
        COUNT($field) AS count,
        MAX($field) AS max
      FROM $tmp_bp_table;
    ")->row();
    $count = $row->count;
    $max = $row->max;

    // no data in this field
    if (($count == 0) || ($max == 0))
    {
      return;
    }

    // update source table
    $this->addRatingColumns($table, "nl_$field");
    $this->db->query("
      UPDATE $tmp_bp_table
      SET
        nl_$field = $field / $max
    ");
  }

  /**
   * add normalized fields to table
   *
   * user_id MUST be a unique key in $table
   *
   * Only works with numeric fields (not dates).  For date support, we
   * need to convert date columns into numerics first.
   *
   * prefix with
   * - nl: normalize linear
   * - np: normalize percentile
   *
   * Percentile is based on the sort order which uses user_id as the
   * final arbiter.
   *
   * Use the auto-increment id in the generated temporary table to
   * calculate percentile.
   *
   * @param string
   * @param string|array
   */
  protected function createUserNormalizedFields($table, $join_field, $field)
  {
    // array adapter
    if (is_array($field))
    {
      foreach ($field AS $f)
      {
        $this->{__FUNCTION__}($table, $join_field, $f);
      }

      return;
    }

    // normal function start
    $table = trim($table);
    $tmp_bp_table =  (isset($this->rename_list[$table])) ? 'tmp_' . $table : $table;

    // Create a name for the temporary table we'll be using.  The name
    // doesn't really matter too much as long as two tables of the same
    // name do not exist for the same instance.
    $temp_table = 'bp_tmp_calc_' . substr(md5($table . $field . microtime()), 0, 8);

    // drop table if it exists - too bad for anyone we collided with...
    $this->db->query("DROP TEMPORARY TABLE IF EXISTS $temp_table;");

    // create temporary table
    $buf = "
      CREATE TEMPORARY TABLE $temp_table
      (
        tmp_id INTEGER NOT NULL AUTO_INCREMENT,
        $join_field INTEGER NOT NULL,
        amt FLOAT NOT NULL,
        tmp_nl FLOAT NOT NULL DEFAULT 0,
        tmp_np FLOAT NOT NULL DEFAULT 0,
        PRIMARY KEY (tmp_id),
        UNIQUE KEY $join_field ($join_field)
      ) ENGINE=MyISAM";
    $buf .= ' ';

    // extract $field from $table into $temp_table
    $buf .= "
      SELECT
        NULL AS tmp_id,
        $join_field,
        $field AS amt
      FROM $tmp_bp_table
      WHERE $field IS NOT NULL
      ORDER BY $field, $join_field";

    $this->db->query($buf);

    // get max and count of $field
    $row = $this->db->query("
      SELECT
        COUNT(amt) AS count,
        MAX(amt) AS max
      FROM $temp_table;
    ")->row();
    $count = $row->count;
    $max = $row->max;

    // no data in this field
    if (($count == 0) || ($max == 0))
    {
      // clean up - should be unnecessary, but it doesn't hurt
      $this->db->query("DROP TEMPORARY TABLE IF EXISTS $temp_table;");

      return;
    }

    // update table with normalized values
    $this->db->query("
      UPDATE $temp_table
      SET
        tmp_nl = amt / $max,
        tmp_np = tmp_id / $count;
    ");

    // join the results back into the source table
    $this->addRatingColumns($table, "nl_$field, np_$field");
    $this->db->query("
      UPDATE $tmp_bp_table AS b
      INNER JOIN $temp_table AS t ON b.$join_field = t.$join_field
      SET
        b.nl_$field = t.tmp_nl,
        b.np_$field = t.tmp_np
    ");

    // clean up - should be unnecessary, but it doesn't hurt
    $this->db->query("DROP TEMPORARY TABLE IF EXISTS $temp_table;");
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

  /**
   * internal function to calculate wilson and bayesian scores for an
   * array of columns
   *
   * Calculate wilson and bayesian ratings from $i0 to $i1 for $table.
   * E.g. for rating columns 1..5, use $i0 = 1, and $i1 = 5.
   *
   * @param string
   * @param integer
   * @param integer
   */
  private function ratingSummaryWilsonBayesian($table, $i0, $i1)
  {
    // update with wilson and bayesian ratings
    $z = self::pnormaldist_z();
    $z2 = $z * $z;
    $mul = 5;

    $fbuf = array();
    $dbuf = array();
    $ubuf = array();
    for ($i = $i0 - 1; $i <= $i1; $i++)
    {
      $x = ($i == ($i0 - 1)) ? 'a' : $i;

      $fbuf[] = "SUM(fr_count * fr_r$x) / SUM(fr_count) AS mf$x";
      $dbuf[] = "SUM(dt_count * dt_r$x) / SUM(dt_count) AS md$x";
      $ubuf[] = "SUM(count * r$x) / SUM(count) AS m$x";
    }

    $row = $this->select('
      SELECT
        AVG(fr_count) AS Cf,
        ' . implode(',', $fbuf) . ',
        AVG(dt_count) AS Cd,
        ' . implode(',', $dbuf) . ',
        AVG(count) AS C,
        ' . implode(',', $ubuf) . '
      FROM ' . $table . ';
    ')->row();

    // add columns to summary rating table
    $buf = array();
    for ($i = $i0 - 1; $i <= $i1; $i++)
    {
      $x = ($i == ($i0 - 1)) ? 'a' : $i;

      $buf["fr_w$x"] = "$mul * ( (fr_r$x / $mul) + ($z2 / (2 * fr_count)) - ($z * sqrt( ( ((fr_r$x / $mul) * (1 - (fr_r$x / $mul))) + ($z2 / (4 * fr_count)) ) / fr_count )) ) / (1 + ($z2 / fr_count))";
      $buf["dt_w$x"] = "$mul * ( (dt_r$x / $mul) + ($z2 / (2 * dt_count)) - ($z * sqrt( ( ((dt_r$x / $mul) * (1 - (dt_r$x / $mul))) + ($z2 / (4 * dt_count)) ) / dt_count )) ) / (1 + ($z2 / dt_count))";
      $buf["w$x"] = "$mul * ( (r$x / $mul) + ($z2 / (2 * count)) - ($z * sqrt( ( ((r$x / $mul) * (1 - (r$x / $mul))) + ($z2 / (4 * count)) ) / count )) ) / (1 + ($z2 / count))";

      $buf["fr_b$x"] = "(({$row->Cf} * {$row->{"mf$x"}}) + (fr_count * fr_r$x)) / ({$row->Cf} + fr_count)";
      $buf["dt_b$x"] = "(({$row->Cd} * {$row->{"md$x"}}) + (dt_count * dt_r$x)) / ({$row->Cd} + dt_count)";
      $buf["b$x"] = "(({$row->C} * {$row->{"m$x"}}) + (count * r$x)) / ({$row->C} + count)";
    }

    $this->createRatingColumns($table, $buf);
  }

  /**
   * copied from the rating model
   *
   * which copied it from:
   * http://www.derivante.com/2009/09/01/php-content-rating-confidence/
   */
  public static function pnormaldist($qn)
  {
    $b = array(
      1.570796288, 0.03706987906, -0.8364353589e-3,
      -0.2250947176e-3, 0.6841218299e-5, 0.5824238515e-5,
      -0.104527497e-5, 0.8360937017e-7, -0.3231081277e-8,
      0.3657763036e-10, 0.6936233982e-12);

    if ($qn < 0.0 || 1.0 < $qn)
      return 0.0;

    if ($qn == 0.5)
      return 0.0;

    $w1 = $qn;

    if ($qn > 0.5)
      $w1 = 1.0 - $w1;

    $w3 = - log(4.0 * $w1 * (1.0 - $w1));
    $w1 = $b[0];

    for ($i = 1;$i <= 10; $i++)
      $w1 += $b[$i] * pow($w3, $i);

    if ($qn > 0.5)
      return sqrt($w1 * $w3);

    return - sqrt($w1 * $w3);
  }

  /**
   * return the z value of the pnormal distribution with parameter power
   *
   * Default to 0.25 for now.
   */
  public static function pnormaldist_z($power = 0.25)
  {
    return self::pnormaldist(1 - ($power / 2));
  }

}
