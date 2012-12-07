<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * verification functions for security and moderation
 *
 * All verification methods return true on violation, and false on
 * success.  Each result is cached in an internal member variable to
 * make it easier to write out the entire set later.
 *
 * Methods are named according to the sequence in the "verification and
 * moderation" document.
 *
 * Each method takes the following parameters:
 * - entry id (system project id)
 * - modification time
 *
 * The modification time is an optional filter that can be used to limit
 * the check to records that exist before the specified value.  Not all
 * the verification functions will support this parameter.
 *
 * If entry id is not given, the model will use the last values for that
 * parameter.
 *
 * The last set of {entry id, modification time} are written to the
 * database by the save function.
 *
 * @package Application
 * @subpackage Models
 */

class security_checks extends BaseModel
{
  // db attributes;
  /** @var {integer} route id */
  var $id;
  /** @var {datetime} */
  var $checktime;
  /** @var {integer} */
  var $test_count;
  /** @var {integer} */
  var $run_count;
  /** @var {integer} */
  var $pass_count;
  /** @var {float} */
  var $confidence;
  /** @var {integer} */
  var $project_id;
  /** @var {integer} */
  var $entry_id;
  /** @var {datetime} */
  var $modified;
  /** @var {integer} */
  var $c1a;
  /** @var {integer} */
  var $c1b;
  /** @var {integer} */
  var $c1c;
  /** @var {integer} */
  var $c1d;
  /** @var {integer} */
  var $c1e;
  /** @var {integer} */
  var $c1f;
  /** @var {integer} */
  var $c2a;
  /** @var {integer} */
  var $c2b;
  /** @var {integer} */
  var $c2c;
  /** @var {integer} */
  var $c2d;
  /** @var {integer} */
  var $c2e;
  /** @var {integer} */
  var $c2f;
  /** @var {integer} */
  var $c3a;
  /** @var {integer} */
  var $c3b;
  /** @var {integer} */
  var $c3c;
  /** @var {integer} */
  var $c3d;
  /** @var {integer} */
  var $c3e;
  /** @var {integer} */
  var $c3f;
  /** @var {integer} */
  var $c4a1;
  /** @var {integer} */
  var $c4a2;
  /** @var {integer} */
  var $c4b1;
  /** @var {integer} */
  var $c4b2;
  /** @var {integer} */
  var $c5a1;
  /** @var {integer} */
  var $c5a2;
  /** @var {integer} */
  var $c5b1;
  /** @var {integer} */
  var $c5b2;
  /** @var {integer} */
  var $c5c1;
  /** @var {integer} */
  var $c5c2;
  /** @var {integer} */
  var $c5d;
  /** @var {integer} */
  var $c5e;
  /** @var {integer} */
  var $c5f;
  /** @var {integer} */
  var $c5g1;
  /** @var {integer} */
  var $c5g2;
  /** @var {integer} */
  var $c5h1;
  /** @var {integer} */
  var $c5h2;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;

  // cut-off date for iptracking (same as strtotime('2012-07-10'))
  static $_IPTRACK_CUTOFF = 1341903600;

  // test descriptions
  static $_DESCRIPTIONS = array(
    '1a'  => 'Has the designer only submitted entries since the contest went live?',
    '1b'  => 'Has the designer submitted less than [threshold]% entries to this contest?',
    '1c'  => 'Has the designer only submitted entries to this contest?',
    '1d'  => 'Did the designer beat more than [threshold%] "elite" designers?',
    '1e'  => 'Did the designer submit less than the average number of entries before winning?',
    '1f'  => 'Did the designer win before the average time from registration to first win?',
    '2a'  => 'Was the project\'s health status unhealthy?',
    '2b'  => 'Did the contest end early?',
    //'2c'  => 'Did the employer rate less than [threshold %] entries of "elite" designs before the contest ended?',
    //'2d'  => 'Was the maximum rating for "elite" designers who entered less than [threshold] stars?',
    //'2e'  => 'Did the employer respond to less than  [threshold %] comments from "elite" designers?',
    '2f'  => 'Did beanstream return a negative address match on the provided credit card?',
    '3a'  => 'Did the files get uploaded and approved in less than [threshold] hours?',
    //'3b'  => 'Did the contest end without the expected number of entries for the contest type and prize amount?',
    '3c'  => 'Did both employer and freelancer register at around the same time?',
    '3d'  => 'Did the freelancer register within [threshold] hours of the contest ending?',
    '3e'  => 'Did the freelancer submit most of his entries (over all contests) within [threshold] hours of the contest ending?',
    //'3f'  => 'Was the freelancer flagged for copying? (requires that we build a flagging system)',
    '4a1' => 'Is the user more than 150 km from their address? (employer)',
    '4a2' => 'Is the user more than 150 km from their address? (freelancer)',
    //'4b1' => 'Does the user not have a verified email address? (employer)',
    //'4b2' => 'Does the user not have a verified email address? (freelancer)',
    '5a1' => 'Is the designer and employer within 150km of each other (using latest known location at query time)?',
    '5a2' => 'Is the designer and employer within 150km of each other (using oldest known location)?',
    '5b1' => 'Is the user account relatively dynamic geographically? (employer)',
    '5b2' => 'Is the user account relatively dynamic geographically? (freelancer)',
    '5c1' => 'Did the provided address match none of the ip addresses associated with the user? (employer)',
    '5c2' => 'Did the provided address match none of the ip addresses associated with the user? (freelancer)',
    '5d'  => 'Has any other user shared the same ip address with the employer during the contest timeframe?',
    '5e'  => 'Have the employer and freelancer ever shared the same (single) ip address?',
    '5f'  => 'Did the employer and freelancer share the same class C netblock within the contest timeframe?',
    //'5g1' => 'Has the user been detected in more than on location at the same time? (employer)',
    //'5g2' => 'Has the user been detected in more than on location at the same time? (freelancer)',
    //'5h1' => 'Has the user been detected moving too fast? (employer)',
    //'5h2' => 'Has the user been detected moving too fast? (freelancer)',
  );

  // test weigh modifiers
  // - format is (test key => array(pass weight, fail weight))
  static $_WEIGHTS = array(
    '1e'  => array(2, 4),
    '5a2' => array(2, 4),
    '3c'  => array(1, 100),
    '3d'  => array(1, 100),
    '5e'  => array(1, 100),
    '5f'  => array(0, 100),
  );

  // key tuple we'll be working with
  var $_project_id;
  var $_entry_id;
  var $_modified;

  // cached
  var $_project_systemproject;
  var $_project_baseproject;
  var $_entry_systemproject;
  var $_entry_baseproject;

  // static system project
  static $_systemproject = null;

  /**
   * Constructor
   *
   * @access  public
   */
  public function __construct()
  {
    parent::__construct();
    $this->_table = 'security_checks';

    $this->reset();
  }

  /**
   * calls clear, then reset member variables that start with underscore
   */
  public function reset()
  {
    $this->clear();
    $this->id = null;

    $this->_project_id = null;
    $this->_entry_id = null;
    $this->_modified = null;

    $this->_project_systemproject = null;
    $this->_entry_systemproject = null;
    $this->_project_baseproject = null;
    $this->_entry_baseproject = null;

    if (empty(self::$_systemproject))
    {
      self::$_systemproject = $this->load->model_temp('SystemProject', true);
    }

  }

  /**
   * returns the description string for $key
   *
   * @param string
   * @return string
   */
  public static function description($key)
  {
    return (isset($this->_DESCRIPTIONS[$key])) ? $this->_DESCRIPTIONS[$key] : null;
  }

  /**
   * summarize results
   *
   * Returns an array of objects:
   * - test name
   * - test description
   * - fail percentage
   * - pass percentage
   * - run percentage
   * - not run percentage
   * - stuck condition report
   *
   * @return array
   */
  public static function summarize()
  {
    $ci = &get_instance();

    $fields = array();
    foreach (self::$_DESCRIPTIONS as $key => $description)
    {
      $fields[] = "SUM(IF(c{$key} < 0, 1, 0)) / COUNT(*) AS c{$key}_fail";
      $fields[] = "SUM(IF(c{$key} > 0, 1, 0)) / COUNT(*) AS c{$key}_pass";
      $fields[] = "SUM(IF(c{$key} != 0, 1, 0)) / COUNT(*) AS c{$key}_run";
      $fields[] = "SUM(IF(c{$key} = 0, 1, 0)) / COUNT(*) AS c{$key}_notrun";
    }

    $fields[] = "COUNT(*) AS count";

    $query = 'SELECT ' . implode(', ', $fields) . ' FROM security_checks';
    $data = $ci->db->query($query)->row();

    $ret = array();
    foreach (self::$_DESCRIPTIONS as $key => $description)
    {
      $obj = new stdClass;

      $obj->name = $key;
      $obj->description = $description;
      $obj->fail = $data->{"c{$key}_fail"};
      $obj->pass = $data->{"c{$key}_pass"};
      $obj->run = $data->{"c{$key}_run"};
      $obj->notrun = $data->{"c{$key}_notrun"};

      if ($obj->run > 0)
      {
        $obj->fail = $obj->fail / $obj->run;
        $obj->pass = $obj->pass / $obj->run;
      }

      if ($obj->fail == 1)
      {
        $obj->report = 'all failed';
      }
      elseif ($obj->pass == 1)
      {
        $obj->report = 'all passed';
      }
      elseif ($obj->notrun == 1)
      {
        $obj->report = 'not run';
      }
      elseif ($obj->pass < 0.80)
      {
        $obj->report = 'below 80% pass';
      }
      elseif ($obj->pass > 0.99)
      {
        $obj->report = 'above 99% pass';
      }
      elseif ($obj->pass > 0.95)
      {
        $obj->report = 'above 95% pass';
      }
      else
      {
        $obj->report = 'ok';
      }

      // round
      $obj->fail = number_format($obj->fail, 3);
      $obj->pass = number_format($obj->pass, 3);
      $obj->run = number_format($obj->run, 3);
      $obj->notrun = number_format($obj->notrun, 3);

      $ret[] = $obj;
    }

    return $ret;
  }

  /**
   * gets an array of all security reports for a user
   *
   * @param integer
   * @return array
   */
  public static function getUserReports($user_id)
  {
    $user_id = (int)$user_id;
    $query = '
      SELECT
        s.*,
        IF(dc.owner_id = ' . $user_id . ', "e", "f") AS role,
        pc.project_name,
        de.id AS design_entry_id

      FROM security_checks AS s
      INNER JOIN projects AS pc ON s.project_id = pc.project_id
      INNER JOIN dt_projects AS dc ON pc.project_job_id = dc.id
      INNER JOIN projects AS pe ON s.entry_id = pe.project_id
      INNER JOIN dt_entries AS de ON pe.project_job_id = de.id
      WHERE dc.owner_id = ' . $user_id . ' OR de.designer_id = ' . $user_id . '
      ORDER BY s.confidence;
    ';

    $ci = &get_instance();
    return $ci->db->query($query)->result();
  }

  /**
   * counts the number of tests run and passed
   *
   * @return object
   */
  public function count_tests()
  {
    $test_count = 0;
    $run_count = 0;
    $pass_count = 0;

    foreach (self::$_DESCRIPTIONS as $key => $value)
    {
      $test_count++;
      $run_count += ($this->{"c{$key}"}) ? 1 : 0;
      $pass_count += ($this->{"c{$key}"} > 0) ? 1 : 0;
    }

    return (object)array(
      'test' => $test_count,
      'run'  => $run_count,
      'pass' => $pass_count,
    );
  }

  /**
   * return a confidence score based on how many and which tests pass
   *
   * Mode:
   * - 0: calculated confidence according to test weight
   * - 1: score over all tests that have run
   * - 2: score over all possible tests
   *
   * @param mode
   * @return float
   */
  public function confidence($mode = 0)
  {
    switch ($mode)
    {
      case 1 :
        $data = $this->count_tests();
        return ($data->run == 0) ? 0 : ($data->pass / $data->run);
      case 2 :
        $data = $this->count_tests();
        return $data->pass / $data->test;
    }

    // default case
    $score = 0;
    $total = 0;
    foreach (self::$_DESCRIPTIONS as $key => $description)
    {
      $pass_weight = 1;
      $fail_weight = 1;
      if (isset(self::$_WEIGHTS[$key]))
      {
        $pass_weight = self::$_WEIGHTS[$key][0];
        $fail_weight = self::$_WEIGHTS[$key][1];
      }

      $value = (int)$this->{"c{$key}"};
      if ($value < 0)
      {
        $total += $fail_weight;
      }
      elseif ($value > 0)
      {
        $score += $pass_weight;
        $total += $pass_weight;
      }

    }

    return (empty($total)) ? 0 : ($score / $total);
  }

  /**
   * return true if we are confident that this entry is not fraudulent
   *
   * $threshold is set to 0.76 which should pass about 90% of new users.
   * If $threshold >= 1, interpret the number as a percentile such that
   * the current record has to be better than the percentile to pass.
   * The recommended number for percentile mode is 10 to 16.
   *
   * If $refresh is true, recalculate confidence score instead of using
   * the stored value (always recalculate confidence score if the stored
   * value is 0).
   *
   * @param float
   * @param bool
   * @return bool
   */
  public function is_confident($threshold = null, $refresh = false)
  {
    $threshold = (empty($threshold)) ? 0.76 : $threshold;
    $confidence = ($refresh || (empty($this->confidence))) ? $this->confidence() : $this->confidence;

    // use hard-coded threshold
    if ($threshold < 1)
    {
      return ($confidence >= $threshold);
    }

    // dynamically calculate threshold
    return ($confidence >= $this->confidence_at_percentile($threshold / 100));
  }

  /**
   * get a percentile threshold value from the set of all records in the
   * database with modified > $_IPTRACK_CUTOFF
   *
   * @param float
   * @return float
   */
  public function confidence_at_percentile($percentile = 0.10)
  {
    $ci = &get_instance();

    $query = '
      SELECT {{WHAT}}
      FROM security_checks AS s1
      INNER JOIN
      (
        SELECT MIN(s.id) AS id
        FROM security_checks AS s
        INNER JOIN projects AS p ON s.entry_id = p.project_id AND p.project_type = 102
        INNER JOIN dt_entries AS e ON p.project_job_id = e.id
        WHERE s.modified > "' . dbtime(self::$_IPTRACK_CUTOFF) . '"
        GROUP BY e.designer_id
      ) AS s2 ON s1.id = s2.id
      ORDER BY s1.confidence
    ';

    $count = $ci->db->query(str_replace('{{WHAT}}', 'COUNT(*) AS count', $query))->row()->count;
    $lower_limit = (int)($count * $percentile);
    $query .= "LIMIT {$lower_limit}, 1";

    $data = $ci->db->query(str_replace('{{WHAT}}', 'confidence', $query))->row();
    return (empty($data)) ? null : $data->confidence;
  }

  /**
   * load a parameter set
   *
   * Return the results in an object, and populate the internal
   * associated variables as necessary.  $entry_id is a system project
   * id.  $modified may either be an integer or string.
   *
   * If $entry_id is an array, assume it is the output of
   * func_get_args.
   *
   * @param integer|array
   * @param integer
   * @param integer|string
   * @return object
   */
  public function load_params($entry_id = null, $modified = null)
  {
    // sanitize values
    if (is_array($entry_id))
    {
      $modified = $entry_id[1];
      $entry_id = $entry_id[0];
    }

    $entry_id = (empty($entry_id)) ? $this->_entry_id : $entry_id;
    $modified = (empty($modified)) ? $this->_modified : $modified;

    if (empty($entry_id))
    {
      // must not continue without a valid project and entry id pair
      error_log('entry id not provided');
      exit;
    }

    // load objects
    if (empty($this->_entry_systemproject) || ($this->_entry_systemproject->project_id != $entry_id))
    {
      $this->_entry_systemproject = self::$_systemproject->scache_read($entry_id);
      if ($this->_entry_systemproject->project_type != SystemProject::$_PROJECT_MODEL['entry'])
      {
        // invalid entry type
        error_log('invalid entry id');
        exit;
      }

      $this->_entry_baseproject = SystemProject::scache_baseProject($entry_id);
    }

    $project_id = $this->_entry_systemproject->project_parent_id;
    if (empty($this->_project_systemproject) || ($this->_project_systemproject->project_id != $project_id))
    {
      $this->_project_systemproject = self::$_systemproject->scache_read($project_id);
      $this->_project_baseproject = SystemProject::scache_baseProject($project_id);
    }

    $modified = ($modified === true) ? $this->_entry_baseproject->date : $modified;
    $modified = (is_int($modified)) ? $modified : strtotime($modified);
    $modified = ($modified <= 0) ? strtotime($this->_project_baseproject->end_date()) : $modified;
    $modified = (empty($modified)) ? time() : $modified;

    // write back values
    $this->_project_id = $project_id;
    $this->_entry_id = $entry_id;
    $this->_modified = $modified;

    return (object)array(
      'project_id' => $project_id,
      'entry_id' => $entry_id,
      'modified' => $modified,
      'project_systemproject' => $this->_project_systemproject,
      'project_baseproject' => $this->_project_baseproject,
      'entry_systemproject' => $this->_entry_systemproject,
      'entry_baseproject' => $this->_entry_baseproject,
    );
  }

  /**
   * save individual result
   *
   * $method should be the method name as returned by __FUNCTION__.
   * Save result of 1 if pass, -1 if fail.  Default is 0, which means
   * that a test has not been run.
   *
   * Return the saved result.
   *
   * @param string
   * @param int
   */
  protected function save_result($method, $status)
  {
    if (preg_match('/(\d+\w\d?)$/', $method, $matches))
    {
      $method = $matches[1];
    }
    else
    {
      // invalid method name
      return;
    }

    $this->{"c{$method}"} = ($status) ? -1 : 1;
    return $status;
  }

  /**
   * run security checks by group
   *
   * If no group is provided, run all security checks.  Returns the pass
   * percentage of all the tests run.
   *
   * $group may be a single integer, a comma separated list of integers,
   * or an array of integers.
   *
   * Call load_params on $entry_id and $modified.  See method
   * load_params for more details on parameters.
   *
   * @param integer|string|array
   * @param integer
   * @param integer
   * @param integer
   * @return float
   */
  public function run_check($groups = null, $entry_id = null, $modified = null)
  {
    $groups = (empty($groups)) ? '1,2,3,4,5' : $groups;
    $groups = (is_int($groups)) ? array($groups) : $groups;
    $groups = (is_string($groups)) ? preg_split('/[\s,]+/', $groups, null, PREG_SPLIT_NO_EMPTY) : $groups;

    $this->load_params($entry_id, $modified);

    $count = 0;
    $pass = 0;
    foreach ($groups as $group)
    {
      foreach (self::$_DESCRIPTIONS as $key => $description)
      {
        if (preg_match('/^' . $group . '/', $key) && method_exists($this, "c{$key}"))
        {
          $status = $this->{"c{$key}"}();

          $count++;
          $pass += ($status) ? 0 : 1;
        }

      }

    }

    return (empty($count)) ? 0 : ($pass / $count);
  }

  /**
   * re-run security checks on $groups using stored $entry_id and
   * $modified
   *
   * See run_check for parameter and return value descriptions.
   *
   * @param integer|string|array
   * @return float
   */
  public function rerun($groups = null)
  {
    if (!$this->exists())
    {
      return 0;
    }

    return $this->run_check($groups, $this->entry_id, $this->modified);
  }

  /**
   * write back shadow values and then save
   */
  public function save()
  {
    $this->checktime = dbtime();

    $data = $this->count_tests();
    $this->test_count = $data->test;
    $this->run_count = $data->run;
    $this->pass_count = $data->pass;

    $this->confidence = $this->confidence();

    $this->project_id = $this->_project_id;
    $this->entry_id = $this->_entry_id;
    $this->modified = dbtime($this->_modified);

    parent::save();
  }

  /********************************************************************
   * begin internal lookup functions
   ********************************************************************/

  /**
   * get employer id from loaded params
   *
   * @return integer
   */
  protected function employer_id()
  {
    return $this->_project_baseproject->owner_id;
  }

  /**
   * get freelancer id from loaded params
   *
   * @return integer
   */
  protected function freelancer_id()
  {
    return $this->_entry_baseproject->designer_id;
  }

  /**
   * get base project id from loaded params
   *
   * @return integer
   */
  protected function base_project_id()
  {
    return $this->_entry_baseproject->project_id;
  }

  /**
   * get base entry id from loaded params
   *
   * @return integer
   */
  protected function base_entry_id()
  {
    return $this->_entry_baseproject->id;
  }

  /********************************************************************
   * begin utility lookup functions
   * - these should at least be protected static, but are public
   *   dynamic to support unit testing
   ********************************************************************/

  /**
   * earliest entry date for a designer
   *
   * @return string|null
   */
  public function earliest_entry_date($user_id)
  {
    $ci = &get_instance();
    return
      $ci->db
        ->select_min('date')
        ->where('designer_id', $user_id)
        ->where('date !=', '0000-00-00 00:00:00')
        ->where('date IS NOT NULL', null, true)
        ->get('dt_entries')->row()->date;
  }

  /**
   * get entry stats to winner
   *
   * Get the 16th percentile of entries before winning.  We use this as
   * a lower limit of entries before winning.
   *
   * @param integer
   * @return float
   */
  public function lower_limit_entries_to_winner($contest_type = null)
  {
    $ci = &get_instance();
    $contest_type = (int)$contest_type;

    if (!empty($contest_type))
    {
      $ci->db->join('projects AS p', 'b.project_id = p.project_id AND p.project_subcategory_id = ' . $contest_type);
    }
    $count = $ci->db->from('bp_project_entries_to_winner AS b')->count_all_results();
    $lower_limit = (int)($count * 0.16);

    if (!empty($contest_type))
    {
      $ci->db->join('projects AS p', 'b.project_id = p.project_id AND p.project_subcategory_id = ' . $contest_type);
    }
    $data = $ci->db->order_by('percent_winner_entry_count')->limit(1, $lower_limit)->get('bp_project_entries_to_winner AS b')->row();

    return (empty($data)) ? null : $data->percent_winner_entry_count;
  }

  /**
   * get entry stats for entry id
   *
   * What percentage of entries has this designer submitted to the
   * current contest up to the time $entry_id was submitted?
   *
   * $entry_id is a system project id.
   *
   * @param integer
   * @return object
   */
  public function single_contest_user_entry_stats($entry_id)
  {
    $ci = &get_instance();

    // count entries made by this designer up to the current entry id
    $query = '
      SELECT
        SUM(IF(t.designer_id = e.designer_id, 1, 0)) AS entries,
        SUM(IF(t.designer_id = e.designer_id, 1, 0)) / COUNT(*) AS percent,
        COUNT(*) AS total

      FROM
      (
        SELECT e.*
        FROM dt_entries AS e
        INNER JOIN projects AS p ON e.id = p.project_job_id AND p.project_type = 102 AND p.project_id = ' . (int)$entry_id . '
      ) AS t
      INNER JOIN dt_entries AS e ON t.project_id = e.project_id AND t.id >= e.id;
    ';

    $data = $ci->db->query($query)->row();
    return (empty($data->total)) ? null : $data;
  }

  /**
   * elite contest summary stats
   *
   * How many entries (as a percentage) do elite designers submit to
   * contests where an elite designer wins?
   *
   * @param integer
   * @return object
   */
  public function contest_elite_winner_entry_stats($contest_type = null)
  {
    $ci = &get_instance();

    $contest_type = (int)$contest_type;
    if (!empty($contest_type))
    {
      $ci->db->join('projects AS p', 'b.project_id = p.project_id AND p.project_subcategory_id = ' . $contest_type);
    }

    $ci->db->select('SUM(entry_count) / SUM(entry_count / ratio) AS avg, COUNT(*) * STDDEV(entry_count) / SUM(entry_count / ratio) AS stddev');
    $data = $ci->db->get('bp_elite_contest_summary AS b')->row();

    // synthesize upper limit as avg + stddev
    $data->ulp = $data->avg + $data->stddev;

    return $data;
  }

  /**
   * contest stats
   *
   * How many entries have elite designers submitted to the current
   * contest (as a percentage) at or before $modified?
   *
   * @param integer
   * @param integer
   * @return object
   */
  public function single_contest_elite_entry_stats($entry_id, $modified)
  {
    $ci = &get_instance();

    // count entries made by this designer up to the current entry id
    $query = '
      SELECT
        SUM(IF(f.user_id IS NULL, 0, 1)) AS entries,
        SUM(IF(f.user_id IS NULL, 0, 1)) / COUNT(*) AS percent,
        COUNT(*) AS total

      FROM
      (
        SELECT e.*
        FROM dt_entries AS e
        INNER JOIN projects AS p ON e.id = p.project_job_id AND p.project_id = ' . (int)$entry_id . '
      ) AS t

      INNER JOIN dt_entries AS e ON t.project_id = e.project_id AND e.date <= "' . dbtime($modified) . '"
      LEFT JOIN bp_elite_freelancers AS f ON e.designer_id = f.user_id;
    ';

    $data = $ci->db->query($query)->row();
    return (empty($data->total)) ? null : $data;
  }

  /**
   * contest stats
   *
   * Get the 16th percentile of entries before winning.  We use this as
   * a lower limit of entries before winning.
   *
   * @return integer
   */
  public function lower_limit_entries_before_winning()
  {
    $ci = &get_instance();

    $count = $ci->db->from('bp_entries_before_winner')->count_all_results();
    $lower_limit = (int)($count * 0.16);

    return $ci->db->order_by('count')->limit(1, $lower_limit)->get('bp_entries_before_winner')->row()->count;
  }

  /**
   * user stats
   *
   * Get the number of entries this user has submitted to all contests
   * until $modified.  $entry_id is used to determine the user.
   *
   * @param integer
   * @param integer
   * @return integer
   */
  public function total_entries_submitted_by_user($entry_id, $modified)
  {
    $ci = &get_instance();

    // count the number of entries submitted by this user
    $query = '
      SELECT COUNT(*) AS count
      FROM dt_entries AS e
      INNER JOIN
      (
        SELECT designer_id
        FROM dt_entries AS e
        INNER JOIN projects AS p ON e.id = p.project_job_id AND p.project_id = ' . (int)$entry_id . '
      ) AS t ON e.designer_id = t.designer_id AND e.date <= "' . dbtime($modified) . '";
    ';

    return $ci->db->query($query)->row()->count;
  }

  /**
   * user stats
   *
   * Get the 16th percentile time from registration to first won in
   * seconds
   *
   * @return integer
   */
  public function lower_limit_time_before_winning()
  {
    $ci = &get_instance();

    $ci->db->where('time_to_won IS NOT NULL', null, true);
    $count = $ci->db->from('bp_freelancer_stats')->count_all_results();
    $lower_limit = (int)($count * 0.16);

    $ci->db->where('time_to_won IS NOT NULL', null, true);
    $data = $ci->db->order_by('time_to_won')->limit(1, $lower_limit)->get('bp_freelancer_stats')->row();

    return (empty($data)) ? null : $data->time_to_won;
  }

  /**
   * get the time difference between the greater of the entry or
   * $modified time and return the difference in seconds
   *
   * @param integer
   * @param integer
   * @return integer
   */
  public function user_time_before_winning($entry_id, $modified = null)
  {
    $ci = &get_instance();

    // count the number of entries submitted by this user
    $query = '
      SELECT e.date, u.registration_date
      FROM dt_entries AS e
      INNER JOIN projects AS p ON e.id = p.project_job_id AND p.project_id = ' . (int)$entry_id . '
      INNER JOIN users AS u ON e.designer_id = u.id;
    ';

    $data = $ci->db->query($query)->row();

    $registration_time = strtotime($data->registration_date);
    $entry_diff = strtotime($data->date) - $registration_time;

    if (empty($modified))
    {
      return $entry_diff;
    }

    $modified_diff = $modified - $registration_time;

    return ($entry_diff > $modified_diff) ? $entry_diff : $modified_diff;
  }

  /**
   * contest stats
   *
   * Return the average contest health of all elite contests.
   *
   * This function is currently unused because too many contests will
   * go below the average and the standard deviation is big enough to
   * not be useful.  Use lower_limit_contest_health instead.
   *
   * @return integer
   */
  public function average_contest_health()
  {
    $ci = &get_instance();

    $query = '
      SELECT
        AVG(total_health) AS avg,
        STDDEV(total_health) AS stddev

      FROM bp_dt_healthy AS h
      INNER JOIN bp_elite_contests AS p ON h.project_id = p.project_id;
    ';

    return $ci->db->query($query)->row()->avg;
  }

  /**
   * contest stats
   *
   * Get the 16th percentile of contest health.
   *
   * @return float
   */
  public function lower_limit_contest_health()
  {
    $ci = &get_instance();

    $count = $ci->db->from('bp_dt_healthy')->count_all_results();
    $lower_limit = (int)($count * 0.16);

    $data = $ci->db->order_by('total_health')->limit(1, $lower_limit)->get('bp_dt_healthy')->row();
    return (empty($data)) ? null : $data->total_health;
  }

  /**
   * contest stats
   *
   * Return the health of the contest containing this entry
   *
   * @param integer
   * @return float
   */
  public function single_contest_health($entry_id)
  {
    $ci = &get_instance();

    $query = '
      SELECT MAX(total_health) AS total_health
      FROM bp_dt_healthy AS h
      INNER JOIN projects AS p ON h.project_id = p.project_parent_id AND p.project_type = 102 AND p.project_id = ' . (int)$entry_id . ';
    ';

    return $ci->db->query($query)->row()->total_health;
  }

  /**
   * contest stats
   *
   * Get the 16th percentile time from entry submission to file
   * confirmation in seconds.  Return null if the number is negative OR
   * if the file is not yet confirmed.
   *
   * @return integer
   */
  public function lower_limit_entry_to_confirm()
  {
    $ci = &get_instance();

    $ci->db->where('entry_diff IS NOT NULL', null, true);
    $count = $ci->db->count_all_results('bp_project_time_to_confirm');
    $lower_limit = (int)($count * 0.16);

    $ci->db->where('entry_diff IS NOT NULL', null, true);
    return
      $ci->db
        ->order_by('entry_diff')
        ->limit(1, $lower_limit)
        ->get('bp_project_time_to_confirm')->row()->entry_diff;
  }

  /**
   * contest stats
   *
   * Get the 16th percentile time from the contest end time to file
   * confirmation in seconds.  Return null if the number is negative OR
   * if the file is not yet confirmed.
   *
   * @return integer
   */
  public function lower_limit_contest_end_to_confirm()
  {
    $ci = &get_instance();

    $count = $ci->db->where('project_end_diff IS NOT NULL', null, true)->count_all_results('bp_project_time_to_confirm');
    $lower_limit = (int)($count * 0.16);

    return
      $ci->db
        ->where('project_end_diff IS NOT NULL', null, true)
        ->order_by('project_end_diff')
        ->limit(1, $lower_limit)
        ->get('bp_project_time_to_confirm')->row()->project_end_diff;
  }

  /**
   * entry stats
   *
   * Return the time from the entry date to file confirmation in
   * seconds.  Return null if the entry is not a winner or is not
   * confirmed, or if the number is negative.
   *
   * @param integer
   * @return integer
   */
  public function entry_time_to_confirm($entry_id)
  {
    $ci = &get_instance();

    $query = '
      SELECT
        MAX(e.date) AS entry_date,
        MAX(confirmed) AS confirmed,
        TIMESTAMPDIFF(SECOND, MAX(e.date), MAX(w.confirmed)) AS diff

      FROM dt_projects_winners AS w
      INNER JOIN dt_entries AS e ON w.entry_id = e.id
      INNER JOIN projects AS p ON e.id = p.project_job_id AND p.project_type = 102 AND p.project_id = ' . (int)$entry_id . ';
    ';

    $data = $ci->db->query($query)->row();

    // some older projects have identical entry and confirmation dates
    return (empty($data->diff) && ($data->entry_date != $data->confirmed)) ? null : $data->diff;
  }

  /**
   * return bp_geo record
   *
   * Meant for internal use only.  If $modified is empty, do not include
   * a check on the bp_iptrack modififed time.  If $modified is -1, use
   * the earliest known bp_iptrack record.
   *
   * @param integer
   * @param integer
   * @return object
   */
  protected function bp_geo($user_id, $modified)
  {
    $ci = &get_instance();

    $modified_condition = (empty($modified) || ($modified == -1)) ? '' : ' AND t.modified <= "' . dbtime($modified) . '"';
    $order_direction = ((!empty($modified)) && ($modified == -1)) ? 'ASC' : 'DESC';

    $query = '
      SELECT g.*
      FROM bp_iptrack AS t
      INNER JOIN bp_ipgeo AS i ON t.ipgeo_id = i.id AND t.user_id = ' . (int)$user_id . $modified_condition . '
      INNER JOIN bp_geo AS g ON i.geo_id = g.id
      ORDER BY t.modified ' . $order_direction . '
      LIMIT 1;
    ';

    $data = $ci->db->query($query)->row();
    return (empty($data)) ? null : $data;
  }

  /**
   * return an address object for user and modified time
   *
   * Meant for internal use only.
   *
   * @param integer
   * @param integer
   * @return object
   */
  protected function address($user_id, $modified)
  {
    $ci = &get_instance();

    $address = $ci->load->model_temp('address', true);
    $address->readForUser($user_id, dbtime($modified));

    return ($address->exists()) ? $address : null;
  }

  /**
   * return the distance between physical and ip address in meters
   *
   * @param integer
   * @param integer
   * @return integer
   */
  public function distance_to_address($user_id, $modified)
  {
    $ci = &get_instance();

    $data = $this->bp_geo($user_id, $modified);
    if (empty($data))
    {
      return null;
    }

    $address = $this->address($user_id, $modified);
    if (empty($address))
    {
      return null;
    }

    $ci->load->library('ip_validation');
    $this->ip_validation->set_ipgeo($data->lat, $data->long);
    if (!$this->ip_validation->geocode($address->city, null, $address->state, $address->country()->name))
    {
      return null;
    }

    return $this->ip_validation->data_geocode()->distance;
  }

  /**
   * return the distance between resolved ip geolocations of two users
   *
   * @param integer
   * @param integer
   * @param integer
   * @return integer
   */
  public function distance_to_user($user1, $user2, $modified)
  {
    $ci = &get_instance();

    $data1 = $this->bp_geo($user1, $modified);
    if (empty($data1))
    {
      return null;
    }

    $data2 = $this->bp_geo($user2, $modified);
    if (empty($data2))
    {
      return null;
    }

    $ci->load->library('ip_validation');
    $distance = $this->ip_validation->distance($data1->lat, $data1->long, $data2->lat, $data2->long);
    return ($distance === false) ? null : $distance;
  }

  /**
   * only match country with last known ip address
   *
   * Use same ip tracking query as distance_to_address().  Return true on country
   * match.  False on not match, or null on can't match.
   *
   * @param integer
   * @param integer
   * @return bool
   */
  public function country_match($user_id, $modified)
  {
    $ci = &get_instance();

    $data = $this->bp_geo($user_id, $modified);
    if (empty($data))
    {
      return null;
    }

    $address = $this->address($user_id, $modified);
    if (empty($address))
    {
      return null;
    }

    return (strtoupper($data->country) == strtoupper($address->country()->code));
  }

  /**
   * global user dwell stats
   *
   * Return the 16th percentil dwell time in seconds.
   *
   * @return float
   */
   public function lower_limit_geo_dwell()
   {
    $ci = &get_instance();

    // how many free location changes does someone get?
    $count_filter = 2;

    $seconds = $ci->db->from('bp_geo_dwell')->where('geo_count >', $count_filter)->count_all_results();
    $lower_limit = (int)($seconds * 0.16);

    $data = $ci->db->where('geo_count >', $count_filter)->order_by('seconds_per_geo')->limit(1, $lower_limit)->get('bp_geo_dwell')->row();
    return $data->seconds_per_geo;
   }

  /**
   * dwell times for a user
   *
   * Filter by records less than $max_modified, and greater than
   * $min_modified.
   *
   * @param integer
   * @param integer
   * @param integer
   * @return object
   */
  public function user_dwell_stats($user_id, $max_modified = null, $min_modified = null)
  {
    $ci = &get_instance();

    $max_condition = (empty($max_modified)) ? '' : ' AND (t.time_begin <= "' . dbtime($max_modified) . '" OR t.modified <= "' . dbtime($max_modified) . '")';
    $min_condition = (empty($min_modified)) ? '' : ' AND (t.time_begin >= "' . dbtime($min_modified) . '" OR t.modified >= "' . dbtime($max_modified) . '")';

    $query = '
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
      INNER JOIN bp_ipgeo AS i ON t.ipgeo_id = i.id AND i.geo_id IS NOT NULL AND t.user_id = ' . (int)$user_id . $min_condition . $max_condition . ';
    ';

    $data = $ci->db->query($query)->row();
    return (empty($data->user_id)) ? null : $data;
  }

  /**
   * get all the locations the user has been tracked at (up to the
   * $modified time)
   *
   * Should be used by iptrack_match_address only
   *
   * @param integer
   * @param integer
   * @return object
   */
  protected function iptrack_locations($user_id, $modified)
  {
    $ci = &get_instance();

    $modified_condition = (empty($modified)) ? '' : ' AND t.modified <= "' . dbtime($modified) . '"';

    $query = '
      SELECT t.user_id, g.*
      FROM bp_iptrack AS t
      INNER JOIN bp_ipgeo AS i ON t.ipgeo_id = i.id AND t.user_id = ' . (int)$user_id . $modified_condition . '
      INNER JOIN bp_geo AS g ON i.geo_id = g.id
      GROUP BY t.user_id, g.id;
    ';

    return $ci->db->query($query)->result();
  }

  /**
   * compare all tracked locations to the current address for the user
   *
   * Modes:
   * - 1: country match only
   * - 2: match to within 150 km if (1) fails
   * - 3: strict city and country match
   *
   * Return the lowest matched mode, or 0 if no match
   *
   * @param integer
   * @param integer
   * @return integer
   */
  public function iptrack_match_address($user_id, $modified)
  {
    $ci = &get_instance();
    $ci->load->library('ip_validation');

    $mode = 0;

    $address = $this->address($user_id, $modified);
    if (empty($address))
    {
      return null;
    }

    $city = strtoupper($address->city);
    $state = strtoupper($address->state);
    $country = strtoupper($address->country()->name);
    $cc = strtoupper($address->country()->code);

    $locations = $this->iptrack_locations($user_id, $modified);
    foreach ($locations as $location)
    {
      if (($mode < 3) && (!empty($cc)) && (!empty($city)) && (strtoupper($location->country) === $cc) && (strtoupper($location->city) === $city))
      {
        $mode = 3;
        break; // we don't get any higher than mode 3
      }

      // fall back to mode 2
      if (($mode < 2) && (!empty($cc)) && (!empty($city)) && (!empty($location->lat)) && (!empty($location->long)))
      {
        $this->ip_validation->set_ipgeo($location->lat, $location->long);
        if ($this->ip_validation->geocode($city, null, $state, $country))
        {
          $distance = $this->ip_validation->data_geocode()->distance;
          $mode = (($distance !== false) && ($distance <= 150000)) ? 2 : $mode;
        }

      }

      // fall back to mode 1
      if (($mode < 1) && (!empty($cc)) && (strtoupper($location->country) === $cc))
      {
        $mode = 1;
      }

    }

    return $mode;
  }

  /**
   * summary stats for bp_project_entries_to_winner
   *
   * SELECT
   *   COUNT(*) AS count,
   *   AVG(winner_entry_count) AS awc,
   *   STDDEV(winner_entry_count) AS swc,
   *   AVG(percent_winner_entry_count) AS awp,
   *   STDDEV(percent_winner_entry_count) AS swp,
   *   AVG(include_deleted) AS ac,
   *   STDDEV(include_deleted) AS sc,
   *   AVG(percent_include_deleted) AS ap,
   *   STDDEV(percent_include_deleted) AS sp,
   *   AVG(entry_count) AS at,
   *   STDDEV(entry_count) AS st
   *
   * FROM bp_project_entries_to_winner
   */

  /********************************************************************
   * begin individual security checks
   * - see reference document for corresponding check
   ********************************************************************/

  public function c1a($entry_id = null, $modified = null)
  {
    $this->load_params($entry_id, $modified);

    $date = $this->earliest_entry_date($this->freelancer_id());
    if (empty($date) || empty($this->_project_baseproject->start_date))
    {
      return $this->save_result(__FUNCTION__, true);
    }

    return $this->save_result(__FUNCTION__, $date > $this->_project_baseproject->start_date);
  }

  public function c1b($entry_id = null, $modified = null)
  {
    $this->load_params($entry_id, $modified);

    // load contest type stats
    $contest_stats = $this->lower_limit_entries_to_winner($this->_entry_systemproject->project_subcategory_id);

    // load entry stats
    $entry_stats = $this->single_contest_user_entry_stats($this->_entry_id);

    // compare this entry against contest type
    return $this->save_result(__FUNCTION__, $entry_stats->percent < $contest_stats);
  }

  public function c1c($entry_id = null, $modified = null)
  {
    $this->load_params($entry_id, $modified);

    $ci = &get_instance();
    $status = $ci->db
      ->where('project_id !=', $this->base_project_id())
      ->where('designer_id', $this->freelancer_id())
      ->where('date <=', dbtime($this->_modified))
      ->limit(1)
      ->count_all_results('dt_entries');

    // are there any entries outside this contest?
    return $this->save_result(__FUNCTION__, $status == 0);
  }

  public function c1d($entry_id = null, $modified = null)
  {
    $this->load_params($entry_id, $modified);

    // get elite designer stats
    $contest_stats = $this->contest_elite_winner_entry_stats($this->_entry_systemproject->project_subcategory_id);

    // get elite designer entry percentage for this contest
    $entry_stats = $this->single_contest_elite_entry_stats($this->_entry_id, $this->_modified);

    // should an elite designer have won this contest?
    return $this->save_result(__FUNCTION__, empty($entry_stats) || ($entry_stats->percent > $contest_stats->ulp));
  }

  public function c1e($entry_id = null, $modified = null)
  {
    $this->load_params($entry_id, $modified);

    // get the lower limit of entries before winning
    $contest_stats = $this->lower_limit_entries_before_winning();

    // get number of entries for this user across all contests
    $entry_stats = $this->total_entries_submitted_by_user($this->_entry_id, $this->_modified);

    // were there enough entries?
    return $this->save_result(__FUNCTION__, $entry_stats < $contest_stats);
  }

  public function c1f($entry_id = null, $modified = null)
  {
    $this->load_params($entry_id, $modified);

    // get the lower limit of time before winning
    $contest_stats = $this->lower_limit_time_before_winning();

    // get the time from registration for this entry
    $entry_stats = $this->user_time_before_winning($this->_entry_id, $this->_modified);

    // was the registration date long enough ago?
    return $this->save_result(__FUNCTION__, $entry_stats < $contest_stats);
  }

  public function c2a($entry_id = null, $modified = null)
  {
    $this->load_params($entry_id, $modified);

    // get the average health of all elite contests
    $contest_stats = $this->lower_limit_contest_health();

    // get the health of the contest that owns $entry_id
    $entry_stats = $this->single_contest_health($this->_entry_id);

    // was the contest below the average health?
    return $this->save_result(__FUNCTION__, empty($entry_stats) || ($entry_stats < $contest_stats));
  }

  public function c2b($entry_id = null, $modified = null)
  {
    $this->load_params($entry_id, $modified);

    // get contest parameters to see if we ended early (is the
    // calculated contest end date less than $this->_modified?
    if ($this->_project_baseproject->status('Open'))
    {
      return false;
    }

    $end_date = $this->_project_baseproject->end_date();
    $entry_date = dbtime($this->_modified);

    // did this contest end early?
    return $this->save_result(__FUNCTION__, $end_date < $entry_date);
  }

  public function c2f($entry_id = null, $modified = null)
  {
    $this->load_params($entry_id, $modified);

    $ci = &get_instance();
    $payment_method = $ci->load->model_temp('paymentmethod', true);
    $payment_method->readPrimary($this->employer_id());

    // did beanstream return a negative match on the primary payment
    // method?  (note the negation)
    return $this->save_result(__FUNCTION__, (!empty($payment_method)) && (!$payment_method->isVerified()) && (!$payment_method->isExpired()) && (!$payment_method->avsMatch()));
  }

  public function c3a($entry_id = null, $modified = null)
  {
    $this->load_params($entry_id, $modified);

    $contest_stats = $this->lower_limit_entry_to_confirm();
    $entry_stats = $this->entry_time_to_confirm($this->_entry_id);

    // was the time to confirm delay long enough (some older projects
    // have identical entry and confirmation dates)?
    return $this->save_result(__FUNCTION__, ($entry_stats < $contest_stats) && ($entry_stats !== '0'));
  }

  public function c3c($entry_id = null, $modified = null)
  {
    $this->load_params($entry_id, $modified);

    $employer_id = $this->employer_id();
    $freelancer_id = $this->freelancer_id();

    $ci = &get_instance();
    $data = $ci->db
      ->select('registration_date')
      ->where_in('id', array($employer_id, $freelancer_id))
      ->get('users')->result();

    $diff = abs(strtotime($data[0]->registration_date) - strtotime($data[1]->registration_date));

    // did both the employer and freelancer register at about the same
    // time (within 24 hours)?
    return $this->save_result(__FUNCTION__, $diff < (24 * 60 * 60));
  }

  public function c3d($entry_id = null, $modified = null)
  {
    $this->load_params($entry_id, $modified);

    $freelancer_id = $this->freelancer_id();

    $ci = &get_instance();
    $data = $ci->db
      ->select('registration_date')
      ->where('id', $freelancer_id)
      ->get('users')->row();

    $diff = strtotime($this->_project_baseproject->end_date()) - strtotime($data->registration_date);

    // did both the employer and freelancer register at about the same
    // time (within 24 hours)?
    return $this->save_result(__FUNCTION__, $diff < (12 * 60 * 60));
  }

  public function c3e($entry_id = null, $modified = null)
  {
    $this->load_params($entry_id, $modified);

    $threshold_hours = 3;

    // get contest end time
    $end_time = $this->_project_baseproject->end_date();
    $end_time_threshold = dbtime(strtotime($end_time) - ($threshold_hours * 60 * 60));

    $project_id = $this->base_project_id();
    $designer_id = $this->freelancer_id();

    $ci = &get_instance();

    // what percentage of entries did this user submit within threshold
    // hours of the contest end time?
    $count = $ci->db
      ->where('designer_id', $designer_id)
      ->where('date <=', $end_time)
      ->count_all_results('dt_entries');

    // error condition with the dates; test is not applicable
    // - look like pass, but recorded as '0' in the results table
    if ($count == 0)
    {
      return false;
    }

    $count_threshold = $ci->db
      ->where('designer_id', $designer_id)
      ->where('date <=', $end_time_threshold)
      ->count_all_results('dt_entries');

    if (empty($count_threshold))
    {
      $count_bad_dates = $ci->db
        ->where('project_id', $project_id)
        ->where('designer_id', $designer_id)
        ->where('date =', $end_time)
        ->count_all_results('dt_entries');

      // test is not applicable for earlier contests that don't store
      // entry dates properly
      // - look like pass, but recorded as '0' in the results table
      if ($count_bad_dates > 0)
      {
        return false;
      }

    }

    // less than threshold?
    return $this->save_result(__FUNCTION__, ($count_threshold / $count) < 0.90);
  }

  public function c4a1($entry_id = null, $modified = null)
  {
    $this->load_params($entry_id, $modified);

    // test is not applicable to dates < _IPTRACK_CUTOFF
    // - look like pass, but recorded as '0' in the results table
    if ($this->_modified <= self::$_IPTRACK_CUTOFF)
    {
      return false;
    }

    $employer_id = $this->employer_id();
    $distance = $this->distance_to_address($employer_id, $this->_modified);

    // is the employer ip address more than 150 km from the physical
    // addresses?
    return $this->save_result(__FUNCTION__, $distance > 150000);
  }

  public function c4a2($entry_id = null, $modified = null)
  {
    $this->load_params($entry_id, $modified);

    // test is not applicable to dates < _IPTRACK_CUTOFF
    // - look like pass, but recorded as '0' in the results table
    if ($this->_modified <= self::$_IPTRACK_CUTOFF)
    {
      return false;
    }

    $freelancer_id = $this->freelancer_id();
    $distance = $this->distance_to_address($freelancer_id, $this->_modified);
    // freelancers get a second chance on country match
    if ((!empty($distance)) && ($distance <= 150000))
    {
      return $this->save_result(__FUNCTION__, false);
    }

    $country_match = $this->country_match($freelancer_id, $this->_modified);
    return $this->save_result(__FUNCTION__, empty($country_match));
  }

  public function c5a1($entry_id = null, $modified = null)
  {
    $this->load_params($entry_id, $modified);

    // test is not applicable to dates < _IPTRACK_CUTOFF
    // - look like pass, but recorded as '0' in the results table
    if ($this->_modified <= self::$_IPTRACK_CUTOFF)
    {
      return false;
    }

    $employer_id = $this->employer_id();
    $freelancer_id = $this->freelancer_id();
    $distance = $this->distance_to_user($employer_id, $freelancer_id, $this->_modified);

    // is the employer ip address less than 150 km from the freelancer's
    // ip address?
    return $this->save_result(__FUNCTION__, $distance < 150000);
  }

  public function c5a2($entry_id = null, $modified = null)
  {
    $this->load_params($entry_id, $modified);

    // test is not applicable to dates < _IPTRACK_CUTOFF
    // - look like pass, but recorded as '0' in the results table
    if ($this->_modified <= self::$_IPTRACK_CUTOFF)
    {
      return false;
    }

    $employer_id = $this->employer_id();
    $freelancer_id = $this->freelancer_id();
    $distance = $this->distance_to_user($employer_id, $freelancer_id, -1);

    // is the employer ip address less than 150 km from the freelancer's
    // ip address?
    return $this->save_result(__FUNCTION__, $distance < 150000);
  }

  public function c5b1($entry_id = null, $modified = null)
  {
    $this->load_params($entry_id, $modified);

    // test is not applicable to dates < _IPTRACK_CUTOFF
    // - look like pass, but recorded as '0' in the results table
    if ($this->_modified <= self::$_IPTRACK_CUTOFF)
    {
      return false;
    }

    $user_id = $this->employer_id();
    $lower_limit = $this->lower_limit_geo_dwell();
    $geo_dwell = $this->user_dwell_stats($user_id, $this->_modified);

    if (empty($geo_dwell) || empty($geo_dwell->seconds_per_geo))
    {
      return $this->save_result(__FUNCTION__, true);
    }

    if ($geo_dwell->geo_count <= 2)
    {
      return $this->save_result(__FUNCTION__, false);
    }

    // is the user moving around too much?
    return $this->save_result(__FUNCTION__, $geo_dwell->seconds_per_geo < $lower_limit);
  }

  public function c5b2($entry_id = null, $modified = null)
  {
    $this->load_params($entry_id, $modified);

    // test is not applicable to dates < _IPTRACK_CUTOFF
    // - look like pass, but recorded as '0' in the results table
    if ($this->_modified <= self::$_IPTRACK_CUTOFF)
    {
      return false;
    }

    $user_id = $this->freelancer_id();
    $lower_limit = $this->lower_limit_geo_dwell();
    $geo_dwell = $this->user_dwell_stats($user_id, $this->_modified);

    if (empty($geo_dwell) || empty($geo_dwell->seconds_per_geo))
    {
      return $this->save_result(__FUNCTION__, true);
    }

    if ($geo_dwell->geo_count <= 2)
    {
      return $this->save_result(__FUNCTION__, false);
    }

    // is the user moving around too much?
    return $this->save_result(__FUNCTION__, $geo_dwell->seconds_per_geo < $lower_limit);
  }

  public function c5c1($entry_id = null, $modified = null)
  {
    $this->load_params($entry_id, $modified);

    // test is not applicable to dates < _IPTRACK_CUTOFF
    // - look like pass, but recorded as '0' in the results table
    if ($this->_modified <= self::$_IPTRACK_CUTOFF)
    {
      return false;
    }

    $user_id = $this->employer_id();
    $status = $this->iptrack_match_address($user_id, $this->_modified);

    // employers only need to match mode 1
    return $this->save_result(__FUNCTION__, is_null($status) || ($status < 1));
  }

  public function c5c2($entry_id = null, $modified = null)
  {
    $this->load_params($entry_id, $modified);

    // test is not applicable to dates < _IPTRACK_CUTOFF
    // - look like pass, but recorded as '0' in the results table
    if ($this->_modified <= self::$_IPTRACK_CUTOFF)
    {
      return false;
    }

    $user_id = $this->freelancer_id();
    $status = $this->iptrack_match_address($user_id, $this->_modified);

    // freelancers only need to match mode 1
    return $this->save_result(__FUNCTION__, is_null($status) || ($status < 1));
  }

  public function c5d($entry_id = null, $modified = null)
  {
    $this->load_params($entry_id, $modified);

    // test is not applicable to dates < _IPTRACK_CUTOFF
    // - look like pass, but recorded as '0' in the results table
    if ($this->_modified <= self::$_IPTRACK_CUTOFF)
    {
      return false;
    }

    $ci = &get_instance();

    $user_id = $this->employer_id();
    $min_modified = strtotime($this->_project_baseproject->start_date);
    $max_modified = strtotime($this->_project_baseproject->end_date());

    $min_condition = (empty($min_modified)) ? '' : ' AND (time_begin >= "' . dbtime($min_modified) . '" OR modified >= "' . dbtime($max_modified) . '")';
    $max_condition = (empty($max_modified)) ? '' : ' AND (time_begin <= "' . dbtime($max_modified) . '" OR modified <= "' . dbtime($max_modified) . '")';

    $query = '
      SELECT COUNT(*) AS count
      FROM
      (
        SELECT DISTINCT user_id, ip_address
        FROM bp_iptrack
        WHERE user_id = ' . $user_id . $min_condition . $max_condition . '
      ) AS t1
      INNER JOIN
      (
        SELECT DISTINCT user_id, ip_address
        FROM bp_iptrack
        WHERE user_id != ' . $user_id . $min_condition . $max_condition . '
      ) AS t2 ON t1.ip_address = t2.ip_address;
    ';

    $count = $ci->db->query($query)->row()->count;

    // there should be no overlap
    return $this->save_result(__FUNCTION__, !empty($count));
  }

  public function c5e($entry_id = null, $modified = null)
  {
    $this->load_params($entry_id, $modified);

    // test is not applicable to dates < _IPTRACK_CUTOFF
    // - look like pass, but recorded as '0' in the results table
    if ($this->_modified <= self::$_IPTRACK_CUTOFF)
    {
      return false;
    }

    $ci = &get_instance();

    $employer_id = $this->employer_id();
    $freelancer_id = $this->freelancer_id();

    $query = '
      SELECT COUNT(*) AS count
      FROM
      (
        SELECT DISTINCT user_id, ip_address
        FROM bp_iptrack
        WHERE user_id = ' . $employer_id . '
      ) AS t1
      INNER JOIN
      (
        SELECT DISTINCT user_id, ip_address
        FROM bp_iptrack
        WHERE user_id = ' . $freelancer_id . '
      ) AS t2 ON t1.ip_address = t2.ip_address;
    ';

    $count = $ci->db->query($query)->row()->count;

    // there should be no overlap
    return $this->save_result(__FUNCTION__, !empty($count));
  }

  public function c5f($entry_id = null, $modified = null)
  {
    $this->load_params($entry_id, $modified);

    // test is not applicable to dates < _IPTRACK_CUTOFF
    // - look like pass, but recorded as '0' in the results table
    if ($this->_modified <= self::$_IPTRACK_CUTOFF)
    {
      return false;
    }

    $ci = &get_instance();

    $employer_id = $this->employer_id();
    $freelancer_id = $this->freelancer_id();
    $min_modified = strtotime($this->_project_baseproject->start_date);
    $max_modified = strtotime($this->_project_baseproject->end_date());

    $min_condition = (empty($min_modified)) ? '' : ' AND (time_begin >= "' . dbtime($min_modified) . '" OR modified >= "' . dbtime($max_modified) . '")';
    $max_condition = (empty($max_modified)) ? '' : ' AND (time_begin <= "' . dbtime($max_modified) . '" OR modified <= "' . dbtime($max_modified) . '")';

    $query = '
      SELECT COUNT(*) AS count
      FROM
      (
        SELECT DISTINCT user_id, ip_address
        FROM bp_iptrack
        WHERE user_id = ' . $employer_id . $min_condition . $max_condition . '
      ) AS t1
      INNER JOIN
      (
        SELECT DISTINCT user_id, ip_address
        FROM bp_iptrack
        WHERE user_id = ' . $freelancer_id . $min_condition . $max_condition . '
      ) AS t2 ON (t1.ip_address & ~0xff) = (t2.ip_address & ~0xff)
    ';

    $count = $ci->db->query($query)->row()->count;

    // there should be no overlap
    return $this->save_result(__FUNCTION__, !empty($count));
  }

}
