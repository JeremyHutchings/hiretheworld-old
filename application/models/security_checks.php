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
 * Each method takes the following 3 parameters:
 * - project id (system project id)
 * - entry id (system project id)
 * - modification time
 *
 * The modification time is an optional filter that can be used to limit
 * the check to records that exist before the specified value.  Not all
 * the verification functions will support this parameter.
 *
 * If project id or entry id are not given, the model will use the last
 * values for those parameters.
 *
 * The last set of {project id, entry id, modification time} are written
 * to the database by the save function.
 *
 * @package Application
 * @subpackage Models
 */

class security_checks extends BaseModel
{
  // db attributes;
  /** @var {integer} route id */
  var $id;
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
  var $c5a;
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

  // test descriptions
  static $_DESCRIPTIONS = array(
    '1a'  => 'Has the designer submitted an entry any time before this contest went live?',
    '1b'  => 'Has the designer submitted more than [threshold] entries since the contest went live?',
    '1c'  => 'Has the designer only submitted entries to this contest?',
    '1d'  => 'Did the designer beat more than [threshold%] "elite" designers?',
    '1e'  => 'Did the designer submit less than the average number of entries before winning?',
    '1f'  => 'Did the designer win before the average time from registration to first win?',
    '2a'  => 'Was the project\'s health status unhealthy?',
    '2b'  => 'Did the contest end early?',
    '2c'  => 'Did the employer rate less than [threshold %] entries of "elite" designs before the contest ended?',
    '2d'  => 'Was the maximum rating for "elite" designers who entered less than [threshold] stars?',
    '2e'  => 'Did the employer respond to less than  [threshold %] comments from "elite" designers?',
    '2f'  => 'Did beanstream return a negative address match on the provided credit card?',
    '3a'  => 'Did the files get uploaded and approved in less than [threshold] hours?',
    '3b'  => 'Did the contest end without the expected number of entries for the contest type and prize amount?',
    '3c'  => 'Did both employer and freelancer register at around the same time?',
    '3d'  => 'Did the freelancer register within [threshold] hours of the contest ending?',
    '3e'  => 'Did the freelancer submit most of his entries (over all contests) within [threshold] hours of the contest ending?',
    '3f'  => 'Was the freelancer flagged for copying? (requires that we build a flagging system)',
    '4a1' => 'Is the user more than 150 km from their address? (employer)',
    '4a2' => 'Is the user more than 150 km from their address? (freelancer)',
    '4b1' => 'Does the user not have a verified email address? (employer)',
    '4b2' => 'Does the user not have a verified email address? (freelancer)',
    '5a'  => 'Is the designer and employer within 150km of each other?',
    '5b1' => 'Is the user account relatively dynamic geographically? (employer)',
    '5b2' => 'Is the user account relatively dynamic geographically? (freelancer)',
    '5c1' => 'Did the provided address match none of the ip addresses associated with the user? (employer)',
    '5c2' => 'Did the provided address match none of the ip addresses associated with the user? (freelancer)',
    '5d'  => 'Has any other user shared the same ip address with the employer during the contest timeframe?',
    '5e'  => 'Have the employer and freelancer ever shared the same (single) ip address?',
    '5f'  => 'Did the employer and freelancer share the same class C netblock within the contest timeframe?',
    '5g1' => 'Has the user been detected in more than on location at the same time? (employer)',
    '5g2' => 'Has the user been detected in more than on location at the same time? (freelancer)',
    '5h1' => 'Has the user been detected moving too fast? (employer)',
    '5h2' => 'Has the user been detected moving too fast? (freelancer)',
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

    $this->project_systemproject = null;
    $this->entry_systemproject = null;
    $this->project_baseproject = null;
    $this->entry_baseproject = null;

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
   * return a confidence score based on how many and which tests pass
   *
   * @return float
   */
  public function confidence()
  {
    $count = 0;
    foreach ($this->_DESCRIPTIONS as $key => $value)
    {
      $count += ($this->{"c{$key}"}) ? 0 : 1;
    }

    return $count / count($this->_DESCRIPTIONS);
  }

  /**
   * load a parameter set
   *
   * Return the results in an object, and populate the internal
   * associated variables as necessary.  Both $project_id and $entry_id
   * are system project id's.  $modified may either be an integer or
   * string.
   *
   * If $project_id is an array, assume it is the output of
   * func_get_args.
   *
   * @param integer|array
   * @param integer
   * @param integer|string
   * @return object
   */
  public function load_params($project_id = null, $entry_id = null, $modified = null)
  {
    // sanitize values
    if (is_array($project_id))
    {
      $modified = $project_id[2];
      $entry_id = $project_id[1];
      $project_id = $project_id[0];
    }

    $project_id = (empty($project_id)) ? $this->_project_id : $project_id;
    $entry_id = (empty($entry_id)) ? $this->_entry_id : $entry_id;
    $modified = (empty($modified)) ? $this->_modified : $modified;

    if (empty($project_id) || empty($entry_id))
    {
      // must not continue without a valid project and entry id pair
      error_log('project and entry id not provided');
      exit;
    }

    $modified = (is_int($modified)) ? $modified : strtotime($modified);
    $modified = (empty($modified)) ? time() : $modified;

    // write back values
    $this->_project_id = $project_id;
    $this->_entry_id = $entry_id;
    $this->_modified = $modified;

    if (empty($this->_project_systemproject) || ($this->_project_systemproject->project_id != $project_id))
    {
      $this->_project_systemproject = self::$_systemproject->scache_read($project_id);
      $this->_project_baseproject = SystemProject::scache_baseProject($project_id);
    }

    if (empty($this->_entry_systemproject) || ($this->_entry_systemproject->project_id != $project_id))
    {
      $this->_entry_systemproject = self::$_systemproject->scache_read($entry_id);
      $this->_entry_baseproject = SystemProject::scache_baseProject($entry_id);
    }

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
   *
   * @param string
   * @param bool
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

    $this->{"c{$method}"} = $status;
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
   * Call load_params on $project_id, $ntry_id, and $modified.  See
   * method load_params for more details on parameters.
   *
   * @param integer|string|array
   * @param integer
   * @param integer
   * @param integer
   * @return float
   */
  public function run_check($groups = null, $project_id = null, $entry_id = null, $modified = null)
  {
    $groups = (empty($groups)) ? '1,2,3,4,5' : $groups;
    $groups = (is_int($groups)) ? array($groups) : $groups;
    $groups = (is_string($groups)) ? preg_split('/,\s/', $groups, null, PREG_SPLIT_NO_EMPTY) : $groups;

    $this->load_params($project_id, $entry_id, $modified);

    $count = 0;
    $pass = 0;
    foreach ($groups as $group)
    {
      foreach ($this->_DESCRIPTIONS as $key => $description)
      {
        if (preg_match('/^c' . $group . '/', $key) && method_exists($this, ${"c{$key}"}))
        {
          $status = $this->{"c{$key}"}();

          $count++;
          $pass += ($status) ? 0 : 1;
        }

      }

    }

    return (empty($count)) ? 0 : ($pass / $count);
  }

  /********************************************************************
   * begin utility lookup functions
   * - these should at least be protected, but are public to support
   *   unit testing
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

  /********************************************************************
   * begin individual security checks
   * - see reference document for corresponding check
   ********************************************************************/

  public function c1a($project_id = null, $entry_id = null, $modified = null)
  {
    $this->load_params($project_id, $entry_id, $modified);

    $date = $this->earliest_entry_date($this->_entry_baseproject->designer_id);
    if (empty($date) || empty($this->_project_baseproject->start_date))
    {
      return $this->save_result(__FUNCTION__, true);
    }

    return $this->save_result(__FUNCTION__, $date > $this->_project_baseproject->start_date);
  }

}
