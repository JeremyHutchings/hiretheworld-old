<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the job posting model
 *
 * This class manages the table for fr_jobs.
 *
 * @package Freelance
 * @subpackage Posting
 */

// job model depends on the BaseProject model
$CI = & get_instance();
$CI->load->model_only('BaseProject');

class Job extends BaseProject
{
  // db attributes;
  /** @var integer fr_job id */
  var $id;
  /** @var int */
  var $budget_type_id;
  /** @var string */
  var $title;
  /** @var string */
  var $description;
  /** @var string */
  var $deliverables;
  /** @var integer */
  var $subcategory_id;
  /** @var string : hourly / fixed budget type */
  var $type;
  /** @var integer */
  var $duration;
  /** @var integer */
  var $workload;
  /** @var string */
  var $unit_name;
  /** @var integer */
  var $budget;
  /** @var datetime */
  var $estimated_start_date;
  /** @var datetime */
  var $estimated_end_date;
  /** @var string */
  var $file;
  /** @var integer */
  var $owner_id;
  /** @var integer */
  var $status;
  /** @var integer */
  var $private;
  /** @var @todo */
  var $hours_billed;
  /** @var string */
  var $english_req;
  /** @var boolean */
  var $deleted;
  /** @var datetime */
  var $publish_date;
  /** @var datetime */
  var $expiry_date;
  /** @var date */
  var $start_date;
  /** @var date */
  var $last_change_date;
  /** @var datetime */
  var $close_date;
  /** @var integer */
  var $hire_me_user_to_invite;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;
  var $_budget_types;
  var $_feature_types;
  var $_features;
  static $_TYPES = array(
    'f' => 'Fixed Budget',
    'h' => 'Hourly',
    'p' => 'Per Unit'
  );
  /** @var static string */
  static $_EXPIRY_PERIOD = 14;
  /** @var static string */
  static $_HOURLY_TYPE = 'h';
  /** @var static string */
  static $_FIXED_BUDGET_TYPE = 'f';
  /** @var static string */
  static $_PER_UNIT_TYPE = 'p';

  /** @var static array */
  static $_WORK_LOADS = array(
    1 => 'Less than 10 hours a week',
    2 => '10 to 30 hours a week',
    3 => 'More than 30 hours a week'
  );

  /** @var static array */
  static $_STATUS = array(
    'draft'   => 1,   // Visible for the owner only. Owner can edit/delete/publish
    'closed'  => 2,   // Visible for the owner only. Owner can repost (reopen)
    'pending' => 3,   // Awaiting approval (moderation). Visible for the owner only. Owner can edit/close/invite freelancers
    'open'    => 4    // Visible on the browse page. Owner can close/invite freelancers. Freelancers can apply
  );

  // All log types for this model
  /** @var static array **/
  static $_LOG_TYPES = array(
    'new_job'                     => 1,     //A new job is created
    'expiry_date_changed'         => 10,    //Type for when the expiry date has changed
    'pending_expiry_message'      => 11,    //Type for when the expiry date message is needing to be sent out
    'job_has_expired'             => 12,    //Type for when job has expired
    'admin_delete'                => 25,    //Admin deleted this job
    'first_draft_job'             => 50,    //User creates their first draft job
    'job_criteria_changed'        => 101,   //The job has been edited
    'job_clarification_activity'  => 103,   //Type for when there has been an activity on the job clarification board
    'job_first_comment'           => 104,
    'new_invitee'                 => 110,   //Someone has been invited to the job. Invitee id in message text
  );

  /** fr_job constructor */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'fr_jobs';
    $this->_project_type = $this->config->item('sites')->freelance;

    $this->_project_field_deleted = 'deleted';
    $this->_project_field_name = 'title';
  }

  /**
   * handles aliases for complex statuses by generating a list of associated IDs
   *
   * @param {mixed} $status : a status to check
   */
  public static function statusFilter( $status )
  {
    if( isset( $status ) and ($status != 'all') )
    {
      if (is_array($status))
      {
        $filter = array();
        foreach ($status as $cur)
        {
          $ret = self::statusFilter($cur);
          if( is_array($ret) ) $filter = array_merge($filter, $ret);
        }
        return $filter;
      }
      else
      {
        if( isset(self::$_STATUS[$status]) )
          return array(self::$_STATUS[$status]);
        elseif (is_numeric($status))
          return array($status);
      }
    }
    return array();
  }

  /**
   * prepares an array of filters for get/count functions
   *
   * @param {array} $conditions : filters
   *
   * @return {array} : a prepared list of filters
   */
  protected function parseConditions($conditions = null)
  {
    if ( !is_array($conditions) ) $conditions = array();

    // Admin portal filters
    if ( isset($conditions['category_id']) )
    {
      $this->db->join('subcategories', 'subcategories.id = fr_jobs.subcategory_id');
      $conditions['subcategories.category_id'] = $conditions['category_id'];
      unset($conditions['category_id']);
    }
    if ( isset($conditions['campaign_id']) )
    {
      $this->db->join('users_campaigns', 'users_campaigns.user_id = fr_jobs.owner_id', 'LEFT');
      $conditions['users_campaigns.campaign_id'] = $conditions['campaign_id'];
      unset($conditions['campaign_id']);
    }

    // Freelancer filters
    if ( isset($conditions['provider_id']) )
    {
      $this->db->join('fr_candidates', 'fr_candidates.job_id = fr_jobs.id');
      $conditions['fr_candidates.provider_id'] = $conditions['provider_id'];
      unset($conditions['provider_id']);

      if ( isset($conditions['application_status']) )
      {
        $this->load->model_only('candidate');
        $conditions['fr_candidates.status'] = candidate::statusFilter($conditions['application_status']);
        unset($conditions['application_status']);
      }
    }

    // Dates and Search
    if ( isset($conditions['date_from']) )
    {
      $conditions['date(fr_jobs.publish_date) >= '] = date('Y-m-d', strtotime($conditions['date_from']));
      unset($conditions['date_from']);
    }
    if ( isset($conditions['date_to']) )
    {
      $conditions['date(fr_jobs.publish_date) <= '] = date('Y-m-d', strtotime($conditions['date_to']));
      unset($conditions['date_to']);
    }
    if ( isset($conditions['search']) )
    {
      $this->db->join('fr_jobs_skills', 'fr_jobs_skills.job_id = fr_jobs.id', 'left')->join('skills', 'skills.id=fr_jobs_skills.skill_id', 'left');
      $keyword = $conditions['search'];
      $conditions["concat(fr_jobs.title, ' ', fr_jobs.description, ' ', skills.name) like"] = "%$keyword%";
      unset($conditions['search']);
    }

    // Status filters
    if ( isset($conditions['active']) )
    {
      $conditions['active_jobs'] = array('sql' => '(exists (select * from fr_candidates where fr_candidates.job_id = fr_jobs.id and fr_candidates.status > 7 and fr_candidates.status < 10))');
      unset($conditions['active']);
    }
    if ( isset($conditions['hired']) )
    {
      $conditions['hired_jobs'] = array('sql' => '(exists (select * from fr_assignments where fr_assignments.job_id = fr_jobs.id and fr_assignments.start_date IS NOT null))');
      unset($conditions['hired']);
      unset($conditions['done']);
    }
    elseif ( isset($conditions['done']) )
    {
      $conditions['done_jobs'] = array('sql' => '(exists (select * from fr_assignments where fr_assignments.job_id = fr_jobs.id and fr_assignments.start_date IS NOT null and fr_assignments.end_date IS not null))');
      unset($conditions['done']);
    }
    if ( isset($conditions['status']) )
    {
      if( $conditions['status'] == 'active' )
        $conditions['active_jobs'] = array('sql' => '((exists (select * from fr_candidates where fr_candidates.job_id = fr_jobs.id and fr_candidates.status > 7 and fr_candidates.status < 10)) or fr_jobs.status in ('.self::$_STATUS['open'].','.self::$_STATUS['pending'].'))');
      elseif( $conditions['status'] == 'archive' )
        $conditions['(not exists (select * from fr_candidates where fr_candidates.job_id = fr_jobs.id and fr_candidates.status > 7 and fr_candidates.status < 10)) and fr_jobs.status = '] = self::$_STATUS['closed'];
      else
        $conditions['fr_jobs.status'] = self::statusFilter($conditions['status']);

      unset($conditions['status']);
    }

    return $conditions;
  }

  /**
   * returns a list of all jobs filtered by given parameters
   *
   * @param {array} $conditions : filters
   * @param {array} $order_by : descending order of publish dates by default
   * @param {integer} $limit :  limiting the result set (optional)
   * @param {integer} $start :  starting row for the result set (optional)
   *
   * @return {array} : a list of jobs satisfying giving filters
   */
  public function get( $conditions = null, $order_by = null, $limit = null, $start = null )
  {
    $conditions = $this->parseConditions($conditions);
    $this->db->group_by($this->_table.'.id');
    if ( is_null($order_by) ) $order_by = array( 'publish_date' => 'DESC' );
    if ( !is_null($limit) )
    {
      if ( !is_null($start) ) $this->db->limit( $limit, $start );
      else $this->db->limit( $limit );
    }
    return parent::get( $conditions, $order_by );
  }

  /**
   * returns the number of jobs filtered by given parameters
   *
   * @param {array} $conditions : filters
   *
   * @return {integer}
   */
  public function count( $conditions = null )
  {
    $conditions = $this->parseConditions(  $conditions );
    return parent::count( $conditions );
  }

  /**
   * Returns the owner of the job.
   *
   * @return fr_user object
   */
  public function owner()
  {
    return $this->getRelatedModel('fr_user', 'owner_id');
  }

  /**
   * Returns a subcategory object matching the job.
   *
   * @return Subcategory object @todo verify
   */
  public function subcategory()
  {
    return $this->getRelatedModel('subcategory', 'subcategory_id');
  }

  /**
   * Returns the job payment type (fixed budget or hourly rate).
   *
   * @return string
   */
  public function type()
  {
    if( !$this->exists() ) return 'Undefined';

    if( $this->type == self::$_FIXED_BUDGET_TYPE )
      return 'Fixed Budget';
    elseif( $this->type == self::$_PER_UNIT_TYPE )
      return 'Per Unit';
    else
      return 'Hourly Rate';
  }

  public function name()
  {
    return 'Freelance Job';
  }

  /**
   * returns a CSS class with a background icon indicating this job's type
   *
   * @return {string}
   */
  public function getTypeIcon()
  {
    if( $this->type == self::$_FIXED_BUDGET_TYPE )
      return 'icon-job-fixed';
    elseif( $this->type == self::$_HOURLY_TYPE )
      return 'icon-job-hourly';
    else
      return 'icon-job-per-unit';
  }

  /**
   * Returns if the job is 'Public' or 'Invite Only'.
   *
   * @return string
   */
  public function visibility()
  {
    if( !$this->exists() ) return 'Undefined';

    if( $this->is('draft') )
      return 'Draft';
    elseif( $this->is('closed') )
      return 'Closed';
    elseif( $this->private == 1 )
      return 'Invite Only';
    else
      return 'Public';
  }

  /**
   * Returns a string indicating the duration of the job.
   *
   * @return string
   */
  public function duration()
  {
    $this->load->model_only('contract_terms');
    if( !$this->exists() or empty($this->duration) or !isset(contract_terms::$_DELIVERY[$this->duration]) ) return '';
    return contract_terms::$_DELIVERY[$this->duration];
  }

  /**
   * Returns a string indicating the workload for the job.
   *
   * @return string
   */
  public function workload()
  {
    if( !$this->exists() or empty($this->workload) or !isset(self::$_WORK_LOADS[$this->workload]) ) return '';
    return self::$_WORK_LOADS[$this->workload];
  }

  /**
   * Returns a string indicating the estimated start date for the job.
   *
   * @return string
   */
  public function startDate()
  {
    if( !$this->exists() ) return '';
    elseif( empty($this->estimated_start_date)
        or (date('Y-m-d', strtotime($this->estimated_start_date)) == date('Y-m-d', strtotime($this->publish_date))) )
      return 'Immediately after hiring';
    else
      return date('Y-m-d', strtotime($this->estimated_start_date));
  }

  /**
   * checks if the given user can view this job
   *
   * @param {mixed} $user: a user object/id to check permissions for. Optional, current authorized user by default
   *
   * @return {boolean}
   */
  public function isVisible($user = null)
  {
    if( is_null($user) ) $user_id = $this->auth_user->id;
    elseif( is_object($user) ) $user_id = $user->id;
    else $user_id = $user;

    return ( ($user_id == $this->owner_id) or $this->candidate($user_id)->exists()
          or (!$this->is('draft') and !$this->is('pending') and !$this->private and !$this->deleted) );
  }
  /**
   * Returns 'true' if the job is paid at an hourly rate.
   *
   * @return boolean
   */
  public function isHourly()
  {
    return ($this->type == self:: $_HOURLY_TYPE);
  }

  /**
   * Returns 'true' if the job is paid by a fixed price.
   *
   * @return boolean
   */
  public function isFixed()
  {
    return ($this->type == self:: $_FIXED_BUDGET_TYPE);
  }

  /**
   * Returns 'true' if the job is paid per unit.
   *
   * @return boolean
   */
  public function isPerUnit()
  {
    return ($this->type == self:: $_PER_UNIT_TYPE);
  }

  /**
   * Returns 'true' if the job type isn't set
   *
   * @return boolean
   */
  public function isNoType()
  {
    return (!$this->type);
  }

  /**
   * Returns a list of exclusions to open jobs owned by a given user
   *
   * this is used to prevent an employer from inviting a candidate who
   * has applied already, is being interviewed with the employer, has been invited already,
   * (has accepted, ) has withdrawn, has been hired,
   * has not accepted a hiring offer from the employer yet, or has not completed registration yet
   *
   * @param {mixed} $owner : Jobs' owner user object or jobs' owner id
   *
   * @return {array} : a list of jobs => array(provider_id) satisfying given filters
   */
  public function open_restricted($owner)
  {
    if (is_object($owner)) $ownerId = $owner->id;
    else $ownerId = $owner;

    if( !$ownerId ) return array();

    $xlist = $this->db
      ->select('fr_candidates.job_id, fr_candidates.provider_id')
      ->where( array('owner_id' => $ownerId, 'fr_jobs.deleted' => 0) )
      ->join('fr_candidates', 'fr_candidates.job_id = fr_jobs.id and fr_candidates.status != 3')
      ->group_by('fr_candidates.job_id, fr_candidates.provider_id')
      ->get($this->_table)->result();

    $arr = array();
    foreach ($xlist as $obj)
    {
      if ( !isset($arr[$obj->job_id]) )
      {
        $arr[$obj->job_id] = array();
      }

      $arr[$obj->job_id][] = $obj->provider_id;
    }

    return $arr;
  }

  /**
   * Returns 'true' if a the job has the given status.
   * If the job doesn't exist it has no status
   *
   * @param {mixed} $status
   *
   * @return {boolean}
   */
  public function is($status)
  {
    if( !$this->exists() or $this->deleted ) return false;

    if( $status == 'active' )
      return ($this->status == self::$_STATUS['pending']
           or $this->status == self::$_STATUS['open']);

    if( isset(self::$_STATUS[$status]) ) $status = self::$_STATUS[$status];
    return ( $this->status == $status );
  }

  /**
   * Returns the list of jobs which will expire in three days or less
   *
   * @return array
   */
  public function soonExpiring(){
    $this->load->model_only('systemlog');
    $message_type = SystemLog::getMessageOffset(get_class($this), self::$_LOG_TYPES['pending_expiry_message']);
    $pending_job_expiry = $this->db->select('system_log.object_key')->from('system_log')->where('message_type', $message_type)->where('successor', null)->get()->result_array(); //Figure out which jobs have had notifications sent already
    $this->load->helper('array');
    $pending_job_ids = extract_subelements_from_array($pending_job_expiry, 'object_key');
    if ( !empty($pending_job_ids) )
    {
      $this->db->where_not_in('id', $pending_job_ids);
    }
    return $this->db->where('expiry_date <=', date('Y-m-d H:i:s', strtotime("+3 day")))->where('expiry_date >=', date('Y-m-d H:i:s'))->where('close_date', null)->where('status', 4)->get($this->_table)->result();
  }


  /**
   * Returns the list of jobs which have expired
   *
   * @return array
   */
  public function hasExpired(){
    $this->load->model_only('systemlog');
    $message_type = SystemLog::getMessageOffset(get_class($this), self::$_LOG_TYPES['job_has_expired']);
    $pending_job_expiry = $this->db->select('system_log.object_key')->from('system_log')->where('message_type', $message_type)->where('successor', null)->get()->result_array(); //Figure out which jobs have had notifications sent already
    $this->load->helper('array');
    $pending_job_ids = extract_subelements_from_array($pending_job_expiry, 'object_key');
    if ( !empty($pending_job_ids) )
    {
      $this->db->where_not_in('id', $pending_job_ids);
    }
    return $this->db->where('expiry_date <=', date('Y-m-d H:i:s'))->where('close_date', null)->where('status', 4)->get($this->_table)->result();
  }

  /**
   * describes the job POSTING status
   *
   * @return {string}
   */
  public function status()
  {
    if( !$this->exists() ) return 'Undefined';
    if( $this->deleted ) return 'Deleted';

    if( $this->status == self::$_STATUS['draft'] )
      return 'Draft';

    elseif( $this->status == self::$_STATUS['pending'] )
      return 'Pending';

    elseif( $this->status == self::$_STATUS['open'] )
      if( $this->private ) return 'Invite Only';
      else return 'Open';

    elseif( $this->status == self::$_STATUS['closed'] )
      return 'Closed';

    return 'Undefined';
  }

  /**
   * returns a CSS class with a background icon indicating this job's status
   *
   * @return {string}
   */
  public function getStatusIcon()
  {
    if( !$this->exists() or $this->deleted ) return 'icon-status-red';

    if( $this->status == self::$_STATUS['draft'] )
      return 'icon-status-white';
    elseif( $this->status == self::$_STATUS['pending'] )
      return 'icon-status-yellow';
    elseif( $this->status == self::$_STATUS['open'] )
      return 'icon-status-green';
    else
      return 'icon-status-red';
  }

  /**
   * Returns the last activitiy of this job
   *
   * @return string
   */
  public function lastActivity()
  {
    if( !$this->exists() ) return 'No activity';

    $now = date('Y-m-d H:i:s');

    if( $this->status == self::$_STATUS['draft'] )
    {
      if( !is_null($this->last_change_date) )
      {
        $diff = diffToString(diff($now, $this->last_change_date));
        return 'Created '.$diff;
      }
      else return '';
    }
    elseif( $this->status == self::$_STATUS['pending'] )
    {
      $diff = diffToString(diff($now, $this->publish_date));
      return 'Posted '.$diff;
    }
   elseif( $this->status == self::$_STATUS['open'] )
    {
        $diff = diffToString(diff($now, $this->publish_date));
        return 'Published '.$diff;
      }
      elseif( $this->status == self::$_STATUS['closed'] )
      {
        $diff = diffToString(diff($now, $this->close_date));
        return 'Closed '.$diff;
    }

    return 'No activity';
  }

  /**
   * Returns true if the job is accepting applicatoins (job posting is open).
   *
   * @return string
   */
  public function acceptsApplications()
  {
    return( $this->exists() and !$this->deleted and $this->is('open') );
  }

  /**
   * checks if the given user can apply for this job.
   * Currently any contractor can apply to any active jobs that accept applications
   * (not draft, not canceled) unless his application was already rejectet
   *
   * @param {mixed} $user
   *
   * @return boolean
   */
  public function allowApplication($user)
  {
    if( !$this->acceptsApplications() ) return false;

    // We should allow non-existing users to apply: they should be redirected to the login/registration page
    $user_id = self::checkId($user);
    if( !$user_id ) return true;

    $candidate = $this->candidate($user_id);
    return( !$candidate->exists() or !$candidate->is('rejected') );
  }

  /**
   * checks if the given user can invite contractors for this job.
   * Currently the job owner is the only person who can invite contractors to work
   * and the invitation can only happen for pending, open and hired jobs that are not deleted
   *
   * @param {mixed} $user
   *
   * @return boolean
   */
  public function allowInvitation($user)
  {
    // The job should exist
    if( !$this->exists() or $this->deleted ) return false;

    // The user should exist
    $user_id = self::checkId($user);
    if( !$user_id ) return false;

    return ($this->owner_id == $user_id
        and $this->is('active'));
  }

  /**
   * checks if the given user can view and contact (interview) applicants for this job.
   * Currently the job owner is the only person who can do this.
   * The applications can be submited for any live non-draft job
   *
   * @param {mixed} $user
   *
   * @return boolean
   */
  public function allowInterview($user)
  {
    // The job should exist
    if( !$this->exists() or $this->deleted ) return false;

    // The user should exist
    $user_id = self::checkId($user);
    if( !$user_id ) return false;

    return ($this->owner_id == $user_id
        and $this->status != self::$_STATUS['draft']);
  }

  /**
   * checks if the given user can post messages on this job.
   *
   * @param {mixed} $user
   *
   * @return boolean
   */
  public function allowMessage($user)
  {
    // The job should exist and should not be in the 'draft' stage
    if( !$this->exists() or $this->deleted or $this->status == self::$_STATUS['draft'] ) return false;

    // The user should exist
    $user_id = self::checkId($user);
    if( !$user_id ) return false;

    // Employers can message on their jobs
    if( $this->owner_id == $user_id ) return true;

    // Contractors can not message on jobs unless:
    // - they are hired for the job, pending or being interviewed
    $candidate = $this->candidate($user_id);
    if( !$candidate->exists() ) return false;
    return ($candidate->is('hired') or $candidate->is('interviewing') or $candidate->is('pending'));
  }

  /**
   * Returns either the fixed price of the job or the hourly rate of the job, depending on the job type.
   *
   * @return string
   */
  public function terms()
  {
    if( $this->isFixed() )
    {
      return 'Fixed - '.money($this->budget);
    }
    elseif( $this->isHourly() )
    {
      return money($this->budget).' / hr';
    }
    elseif( $this->isPerUnit() )
    {
      return money( $this->budget ).' / '. (empty($this->unit_name) ? 'Unit' : $this->unit_name);
    }
  }

  public function budget()
  {
    return $this->terms();
  }

  /**
   * Returns skills listed for this job.
   *
   * @return array : stdClass (skills JOIN fr_jobs_skills)
   */
  public function skills()
  {
    if( !isset($this->_custom_vars['_skills']) )
    {
      $this->_custom_vars['_candidate'] = true;
      if( $this->exists() )
        $this->_skills = $this->db->from('skills_and_subcategories AS skills')->join('fr_jobs_skills', 'fr_jobs_skills.skill_id = skills.id')->where('fr_jobs_skills.job_id = '.$this->id)->get()->result();
      else
        $this->_skills = array();
    }
    return $this->_skills;
  }

  /* ATTACHMENTS */
  /**
   * returns job posting files
   */

  /**
   * Returns the file corresponding to the job.
   * @param takes id of record in files table as parameter in order to delete a file, intially set to null @todo unverified
   *
   * @return $this->_custom_vars[$index] @todo unverified
   */
  public function files()
  {
    // if this job is not a populated object
    // return an empty array
    if( !$this->exists() )
      return array();
    $index = '_file_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $ci = & get_instance();
      $file = $ci->load->model_temp('file');
      $files = $file->get( array('source_id' => $this->id, 'type' => $file->type('fjpf')->id, 'deleted' => 0) );
      $this->_custom_vars[$index] = $files;
    }
    return $this->_custom_vars[$index];
  }

  /*
   APPLICATIONS & ASSIGNMENTS
   */
  /**
   * Returns the candidates for the job, filtered by $status, if set.
   *
   * @param integer $status
   *
   * @return array : stdClass (fr_candidates JOIN fr_users JOIN users)
   */
  public function candidates($status = null)
  {
    $index = '_applications_'.$this->id.'_'.$status;
    if( !isset($this->_custom_vars[$index]) )
    {
      $ci = &get_instance();
      $ci->load->model('candidate', 'application', true);
      $this->_custom_vars[$index] = $ci->application->get( array('job_id' => $this->id, 'status' => $status), array( 'status' => 'DESC', 'activity_date' => 'DESC' ) );
    }
    return $this->_custom_vars[$index];
  }

  /**
   * Returns all the invitations fot this job
   *
   * @return array : stdClass (fr_candidates JOIN fr_users JOIN users)
   */
  public function invitations()
  {
    $index = '_invitations_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $ci = &get_instance();
      $ci->load->model('candidate', 'application', true);
      $this->_custom_vars[$index] = $ci->application->get( array('job_id' => $this->id, 'invited' => true), array( 'status' => 'DESC', 'activity_date' => 'DESC' ) );
    }
    return $this->_custom_vars[$index];
  }

  /**
   * Returns the number of candidates, filtered by $status, if set.
   *
   * $param integer $status
   *
   * @return integer
   */
  public function numberOfCandidates($status = 'active')
  {
    $index = '_number_of_applications_'.$this->id.'_'.$status;
    if( !isset($this->_custom_vars[$index]) )
    {
      $ci = &get_instance();
      $ci->load->model('candidate', 'application', true);
      $this->_custom_vars[$index] = $ci->application->count( array('job_id' => $this->id, 'status' => $status) );
    }
    return $this->_custom_vars[$index];
  }

  /**
   * Returns the number of invited contractors
   *
   * @return integer
   */
  public function numberOfInvitations()
  {
    $index = '_number_of_invitations_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $ci = &get_instance();
      $ci->load->model('candidate', 'application', true);
      $this->_custom_vars[$index] = $ci->application->count( array('job_id' => $this->id, 'invited' => true) );
    }
    return $this->_custom_vars[$index];
  }

  /**
   * Returns a model object for the user's application for this job
   *
   * $param {integer|object} $user
   *
   * @return {object}
   */
  public function candidate($user)
  {
    $CI= & get_instance();
    $index = '_job_application';
    $CI->load->model('candidate', $index, true);

    // The user should exist
    $user_id = self::checkId($user);
    if( $user_id ) $CI->$index->read( array('provider_id' => $user_id, 'job_id' => $this->id) );

    return $CI->$index;
  }

  /**
   * returns a list of assignments created for this job
   *
   * @param {string} $status : assignment status ('completed', or 'in progress', 'all' by default)
   *
   * @return array
   */
  public function assignments($status = 'all')
  {
    if( !$this->exists() ) return false;
    $CI = &get_instance();
    $CI->load->model('assignment', 'assignment', true);

    $filter = array('job_id' => $this->id, 'start_date IS NOT null' => '');

    if( $status == 'completed' )
      $filter['end_date_not_null'] = array('sql' => 'end_date IS NOT null');
    elseif( $status == 'in-progress' )
      $filter['end_date_null'] = array('sql' => 'end_date IS null');

    return $CI->assignment->get( $filter );
  }

  /**
   * returns a number of assignments created for this job
   *
   * @param {string} $status : assignment status ('completed', or 'in progress', 'all' by default)
   *
   * @return {integer}
   */
  public function numberOfAssignments($status = 'all')
  {
    if( !$this->exists() ) return false;
    $CI = &get_instance();
    $CI->load->model('assignment', 'assignment', true);

    $filter = array('job_id' => $this->id, 'start_date' => array('sql' => 'start_date IS NOT null'));

    if( $status == 'completed' )
      $filter['end_date_not_null'] = array('sql' => 'end_date IS NOT null');
    elseif( $status == 'in-progress' )
      $filter['end_date_null'] = array('sql' => 'end_date IS null');

    return $CI->assignment->count( $filter );
  }

  /**
   * returns the feedback score for the given user on the current job
   *
   * @param {string} $userType : 'client' or 'provider'
   *
   * @return float
   */
  public function feedbackScore($userType)
  {
    $CI = &get_instance();
    $CI->load->model('rating', 'rating', true);
    if ($userType == 'client' or $userType == 'cl')
    {
      return rating::score($this->owner_id, 0, $this->id);
    }
    //elseif ($userType == 'provider' or $userType == 'pr')
    //{
    //  return rating::score($this->provider_id, $this->id);
    //}
    else
    {
      return 0;
    }
  }

  /**
   * returns the detailed feedback score for the given user on the current project
   *
   * @param {id} $user_id :
   *
   * @return array
   */
  public function feedback( $user_id, $assignment_id )
  {
    if( !$this->exists() )
      return false;
    $CI = &get_instance();
    $CI->load->model('htw_user', 'htw_user', true);
    $CI->load->model('comment', 'comment', true);
    $CI->load->model('assignment', 'assignment', true);
    $CI->assignment->read($assignment_id);
    $ratings = array();
    if( $this->owner_id == $user_id )
    {
      $user_type = 'client';
      $CI->htw_user->read($CI->assignment->provider_id);
    }
    else
    {
      $user_type = 'provider';
      $CI->htw_user->read($CI->assignment->client()->id);
    }
    $rating->user_name = $CI->htw_user->user_name;

    $rating->score = rating::average(false, $user_id, null, $assignment_id, $this->id);

    $rating->comment = $CI->comment->feedbackComments($assignment_id, $user_type);
    if (is_object($rating->comment))
      $rating->comment = $rating->comment->body; // extracting the comment string from the comment object
    else $rating->comment = null;

    $ratings[] = $rating;
    unset($rating);
    if ( count($ratings) < 1) // If no one has been hired for the job, this brings up an empty feedback display
    {
      $rating->score = 0;
      $ratings[] = $rating;
      unset($rating);
    }
    return $ratings;
  }

  /**
   * Passes the save call up to parent::save().
   * Sets default values for attributes related to the job type
   *
   * @return boolean
   */
  public function save()
  {
    if( $this->type != self::$_FIXED_BUDGET_TYPE )
    {
      $this->estimated_end_date = '(null)';
    }
    if( $this->type != self::$_HOURLY_TYPE )
    {
      $this->duration = '(null)';
      $this->workload = '(null)';
    }
    if( $this->type != self::$_PER_UNIT_TYPE )
    {
      $this->unit_name = '(null)';
    }

    if( $this->estimated_start_date and $this->estimated_start_date != '(null)' )
      $this->estimated_start_date = date('Y-m-d', strtotime($this->estimated_start_date));
    if( $this->estimated_end_date )
      $this->estimated_end_date = date('Y-m-d', strtotime($this->estimated_end_date));

    // Last change date is now
    $this->last_change_date = date('Y-m-d H:i:s');

    return parent::save();
  }

  /**
   * Saves any new skills from $skills to the skills db table.
   *
   * @param string $skills
   */
  public function saveSkills($skills)
  {
    $this->db->delete('fr_jobs_skills', array('job_id'=>$this->id));
    if( count($skills) > 0 )
    {
      $CI = & get_instance();
      $CI->load->model('skill', 'skill', true);
      $addedSkills = array();

      foreach( $skills as $skill )
      {
        $skill = trim($skill);
        if( $skill != '' && !in_array($skill, $addedSkills))
        {
          $CI->skill->clear();
          $CI->skill->readByName( $skill );
          if( !$CI->skill->exists() )
          {
            $CI->skill->name = ucfirst( $skill );
            $CI->skill->save();
          }
          $this->db->insert('fr_jobs_skills', array('job_id'=>$this->id, 'skill_id'=>$CI->skill->id));

          $addedSkills[] = $skill;
        }
      }

      //Free memory
      unset($addedSkills);
    }
  }

  /**
   * Changes the job status 'pending' to 'open'
   * It also approves the payment method that
   * was attached to pay for the job, if there was one
   *
   * @return {boolean}
   */
  public function approve()
  {
    if( $this->is('pending') )
    {
      $this->status = self::$_STATUS['open'];
      // Reset the publish and expiry dates to make up for moderation time
      $this->expiry_date = date( 'Y-m-d H:i:s', strtotime('+'.self::$_EXPIRY_PERIOD.' days') );
      $this->publish_date = date( 'Y-m-d H:i:s' );

      if( $this->save() )
      {
        $ci = & get_instance();

        $ci->load->model('candidate');
        $ci->load->model('job');
        $ci->load->model('notification');

        $invites = $ci->db->select('job_id, id')->from('fr_candidates')->where('invited', '1')->where('job_id', $this->id)->get()->result_array();
        foreach ($invites as $invite)
        {
          $ci->job->read($invite['job_id']);
          $ci->candidate->read($invite['id']);
          $ci->candidate->status = Candidate::$_STATUS['invited'];
          $ci->candidate->save();
          $ci->notification->jobInvitation($ci->job, $ci->candidate);
        }

        // Set owner subscription for job activity
        $ci->load->model(array('Subscription', 'SystemLog'));

        // Subscire to activity and first comment emails
        $ci->Subscription->add($this->owner_id, 'Job', SystemLog::getMessageOffset('Job', self::$_LOG_TYPES['job_clarification_activity']), $this->id, 1);
        $ci->Subscription->add($this->owner_id, 'Job', SystemLog::getMessageOffset('Job', self::$_LOG_TYPES['job_first_comment']), $this->id, 1);

        // Approve Payment Method
        $ci->load->model_only('ProjectsPaymentMethod');

        return ProjectsPaymentMethod::setConfidences($this->project_get_project_id());
      }
    }
    return false;
  }

  /**
   * Opens the job posting so that the job appears
   * on the browse page and starts accepting applications
   */
  public function openPosting()
  {
    if( !$this->exists() or $this->deleted or $this->is('draft') or $this->is('pending') ) return false;

    $this->status = self::$_STATUS['open'];
    $this->expiry_date = date( 'Y-m-d H:i:s', strtotime('+'.self::$_EXPIRY_PERIOD.' days') );
    $this->publish_date = date( 'Y-m-d H:i:s' );
    $this->close_date = '(null)';
    $expiry_log = $this->logClassMessage(self::$_LOG_TYPES['expiry_date_changed']);
    $this->save();

    $this->load->model(array('Subscription', 'SystemLog'));
    //Set this expiry date changed message as the successor to any other expiry related messages
    $this->logSetClassSuccessor($expiry_log->id, self::$_LOG_TYPES['expiry_date_changed']);
    $this->logSetClassSuccessor($expiry_log->id, self::$_LOG_TYPES['pending_expiry_message']);
    $this->logSetClassSuccessor($expiry_log->id, self::$_LOG_TYPES['job_has_expired']);

    $this->Subscription->removeAll('Job', SystemLog::getMessageOffset('Job', self::$_LOG_TYPES['job_has_expired']), $this->id);
    $this->Subscription->removeAll('Job', SystemLog::getMessageOffset('Job', self::$_LOG_TYPES['pending_expiry_message']), $this->id);

    // Add the owner to clarification board activity
    $this->Subscription->add($this->owner_id, 'Job', SystemLog::getMessageOffset('Job', self::$_LOG_TYPES['job_clarification_activity']), $this->id, 1);

    // Re-add first_reply
    $this->load->model('comment');
    $comments = $this->comments();

    $added_users = array();
    $added_users[] = $this->owner_id;

    // if there are no comments just add the owner to first_comment
    if( count($comments) <= 0 )
    {
      $this->Subscription->add($this->owner_id, 'Job', SystemLog::getMessageOffset('Job', self::$_LOG_TYPES['job_first_comment']), $this->id, 1);
    }
    else
    {
      foreach($comments as $comment)
      {

        // Add the user to clarification board and subscribe them to their own comments
        $this->comment->load($comment);
        if( !in_array($this->comment->user_id, $added_users) )
        {
          $this->Subscription->add($this->comment->user_id, 'Job', SystemLog::getMessageOffset('Job', self::$_LOG_TYPES['job_clarification_activity']), $this->id, 1);
          $added_users[] = $this->comment->user_id;
        }

        $this->Subscription->add($this->comment->user_id, 'Comment', SystemLog::getMessageOffset('Comment', Comment::$_LOG_TYPES['comment_reply']), $this->comment->id, 1, true);
      }
    }
  }

  /**
   * Closes the job posting
   *
   * @return {boolean}
   */
  public function closePosting()
  {
    if( !$this->exists() or $this->deleted ) return false;

    $this->status = self::$_STATUS['closed'];
    $this->close_date = date('Y-m-d H:i:s');

    //Remove all the subscriptions to this job
    $this->load->model(array('Subscription', 'SystemLog'));
    $this->Subscription->removeAll('Job', SystemLog::getMessageOffset('Job', self::$_LOG_TYPES['job_clarification_activity']), $this->id);
    $this->Subscription->removeAll('Job', SystemLog::getMessageOffset('Job', self::$_LOG_TYPES['job_first_comment']), $this->id);

    $this->load->model('comment');
    $comments = $this->comments();

    // Remove comment subscriptions for this job
    foreach($comments as $comment)
    {
      $this->comment->load($comment);
      $this->Subscription->removeAll('Comment', SystemLog::getMessageOffset('Comment', Comment::$_LOG_TYPES['comment_reply']), $this->comment->id);
    }

    return $this->save();
  }

  /**
   * soft-delete current job
   */
  public function delete()
  {
    $this->deleted = 1;
    return $this->save();
  }

  /**
   * restore soft-deleted job
   */
  public function restore()
  {
    $this->deleted = 0;
    return $this->save();
  }

  /**
   * Return all top-level (no parents) comments for this job.
   *
   * @return array : stdClass (comments)
   */
  public function comments($isAdmin = false)
  {
    if( !isset($this->_custom_vars['_comments']) )
    {
      $conditions = array('fr_job_comments.job_id'=>$this->id, 'comments.thread_id' => null);
      if (!$isAdmin)
      {
        $conditions['comments.deleted'] = 0;
      }

      $this->_comments = $this->db->select('comments.*, fr_job_comments.anonymous')->from('comments')->join('fr_job_comments', 'fr_job_comments.comment_id=comments.id')->where($conditions)->order_by('comments.date', 'desc')->get()->result();
      $this->_custom_vars['_comments'] = true;
    }
    return $this->_comments;
  }


  public function isCommentAnonymous($comment_id)
  {

    return $this->db->select('anonymous')->where( array('job_id' => $this->id, 'comment_id'=> $comment_id) )->get('fr_job_comments')->row()->anonymous;
  }

  /**
   * Returns number of comments on a project (Does not include replies)
   * @return Integer
   */
  public function numberOfQuestions()
  {
    // make sure we don't count non-approved anonymous comments
    // make sure we don't count owner's posts as "questions"
    $this->load->model_temp('comment', true);
    $this->db->where(array('fr_job_comments.anonymous !='=> Comment::$_ANONYMOUS_COMMENT_STATUS['in_moderation'], 'comments.user_id !=' => $this->owner()->id ));
    $count = count($this->comments());
    $this->db->_reset_select();
    return $count;
  }

  /**
   * Retrieves 6 jobs for the footer display.
   *
   * @return array : stdClass (fr_jobs)
   */
  public function footer_jobs()
  {
    $index = '_footer_jobs';

    if( !isset($this->_custom_vars[$index]) )
    {
      $this->db->limit( 6);
      $this->db->where('fr_jobs.status = '.self::$_STATUS['open']);
      $this->db->where('fr_jobs.private = 0 ');
      $this->db->where('fr_jobs.deleted = 0 ');
      $this->db->group_by('fr_jobs.publish_date DESC');
      $this->$index = $this->db->select('fr_jobs.id, fr_jobs.title')->get('fr_jobs')->result();
      $this->_custom_vars[$index] = true;
      foreach($this->$index as $job)
      {
        if (strlen($job->title)>25)
        {
          $job->title = substr($job->title, 0, 25);
          $job->title .= '...';
        }
      }
    }
    return $this->$index;
  }

  /**
   * See superclass documentation.
   *
   * @return int
   */
  public function project_get_visible()
  {
    $parent_visible = parent::project_get_visible();
    if( $parent_visible )
    {
      // Visibility returns false on private jobs, but we only have to
      // consider private jobs if the job is otherwise visible.
      return( !$this->private and ($this->status == self::$_STATUS['closed'] or $this->status == self::$_STATUS['open']) ) ? 1 : 0;
    }

    return 0;
  }

  public function project_get_name()
  {
    return $this->title;
  }

  /**
   * See superclass documentation.
   *
   * @return int
   */
  public function project_get_global_status()
  {
    $ci = &get_instance();
    $ci->load->model_only('SystemProject');

    switch ((int)$this->status)
    {
      case self::$_STATUS['draft'] : return SystemProject::$_GLOBAL_STATUS['draft'];
      case self::$_STATUS['pending'] : return SystemProject::$_GLOBAL_STATUS['draft'];
      case self::$_STATUS['open'] : return SystemProject::$_GLOBAL_STATUS['open'];
      case self::$_STATUS['closed'] : return SystemProject::$_GLOBAL_STATUS['close'];
      default: return SystemProject::$_GLOBAL_STATUS['unset'];
    }
  }

  /**
   * See superclass documentation.
   *
   * @return int
   */
  public function project_get_subcategory_id()
  {
    return $this->subcategory_id;
  }

  /**
   * See superclass documentation.
   *
   * TODO: until we decide on a sorting order, we will continue to use
   * publish_date instead of expiry_date so that we can implement an
   * absolute difference with 'today' ordering.
   *
   * @return date
   */
  public function project_get_date()
  {
    if ($this->publish_date)
    {
      return $this->publish_date;
    }
    else
    {
      return $this->estimated_start_date;
    }
  }

  /**
   * See superclass documentation.
   *
   * @return int
   */
  public function project_get_amount()
  {
    return $this->budget;
  }

  /**
   * See superclass documentation.
   *
   * @return int
   */
  public function project_get_total()
  {
    return $this->budget;
  }

  /**
   * See superclass documentation.
   *
   * @return int
   */
  public function project_get_entries()
  {
    return $this->numberOfCandidates();
  }

  /**
   * Returns true if the job will have to start immediately after hiring
   *
   *
   */
  Public function startsImmediately()
  {
    return empty( $this->estimated_start_date );
  }

  public function has( $code )
  {
    return parent::has( $code, config_item('sites')->freelance );
  }

  /**
  * Initializes the budget type and the features
  * types for a job
  *
  */
  public function initialize( $budget_type_id = null )
  {
    if( !is_numeric( $budget_type_id ) and !$this->exists() )
    {
      $this->status = self::$_STATUS['draft'];
      $this->expiry_date = date('Y-m-d H:i:s', strtotime( '+ 12 days' ) );
    }
    // init them to empty arrays
    $this->_budget_types = array();
    $this->_feature_types = array();
    $this->_features = array();

    $this->_feature_types = $this->db->query('select id, name from feature_types;')->result_array();

    // If the start date for this job object
    // is not set, then set it to today
    if( isset($this->start_date) )
      $date = $this->start_date;
    else
      $date = date('Y-m-d');

    $this->_features = $this->db
      ->select('features_available.*')
      ->from('features_available')
      ->join('job_budget_types_features', 'job_budget_types_features.feature_id = features_available.id')
      ->join('budget_types', 'budget_types.id = job_budget_types_features.budget_type_id')
      ->where('budget_types.site', config_item('sites')->freelance)
      ->where('features_available.start_date <=', $date)
      ->where(' ( `features_available`.`end_date` > \''.$date.'\' OR `features_available`.`end_date` IS NULL )', null, false)
      ->get()
      ->result_array();

    $budget_types = $this->db
      ->select('budget_types.*')
      ->from('budget_types')
      ->where('site', config_item('sites')->freelance)
      ->where('start_date <=', $date)
      ->where(' ( `budget_types`.`end_date` > \''.$date.'\' OR `budget_types`.`end_date` IS NULL )', null, false )
      ->get()
      ->result_array();

    // Add the free features to the budget types
    foreach ($budget_types as $type)
    {
      $cur_budget_type_features = array();
      $features = $this->db
        ->select('feature_id')
        ->from('job_budget_types_features')
        ->where('budget_type_id', $type['id'])
        ->where('feature_type_id', 1)
        ->get()
        ->result_array();
      foreach ( $features as $feature )
      {
        $cur_budget_type_features[] = $feature['feature_id'];
      }
      $this->_budget_types[] = array('id'=>$type['id'], 'name'=>$type['name'], 'fee'=>$type['fee'], 'deposit'=>$type['deposit'], 'features'=>$cur_budget_type_features, 'min_length'=>$type['min_length'], 'max_length'=>$type['max_length'], 'prize_multiplier'=>$type['prize_multiplier']);
    }
  }

  public function features($type, $date = null)
  {
    return parent::features($type, config_item('sites')->freelance, $date);
  }

  public function saveFeatures($paid_features = null, $free_features = null, $date = null )
  {
    parent::saveFeatures(config_item('sites')->freelance, $paid_features, $free_features, $date);
  }

  /**
   * Overrides the read method from the basemodel and runs initialize() as well
   *
   * @param {integer} $id
   *
   * @return boolean true if object is created, otherwise false
   */
  public function read($id)
  {
    if(parent::read($id))
    {
      $this->initialize($this->budget_type_id);
      return $this;
    }
    return false;
  }

  /**
  * retuns true if the publish_date for this job is set
  *
  */
  public function published()
  {
    return !empty( $this->publish_date);
  }

  /**
   * Returns the total tax for this job.
   *
   */
  public function tax($item = null, $state = null)
  {
    $feature_tax = 0;
    $job_tax = 0;

    if( $this->published() )
      $date = $this->publish_date;
    else
      $date = date('Y-m-d H:i:s');
    if( empty($state) and $this->owner()->address($date)->country()->code == 'CA' )
      $state = $this->owner()->address($date)->state;
    if( !empty( $state ) )
    {
      if( is_null($item) )
      {
        $this->load->model('contract_terms');
        $job_tax = ($this->adminFee() + $this->adjustment() + ($this->deposit() * $this->contract_terms->feeRate())) * $this->taxRate($state);
        $feature_tax = $this->featuresFee() * $this->taxRate($state);
      }

    }

    return $job_tax + $feature_tax;
  }

  /**
  * Call the parent taxRate with the proper date
  *
  */
  public function taxRate( $state = null )
  {
    if( $this->published() )
      $date = $this->publish_date;
    else
      $date = date('Y-m-d H:i:s');

    return parent::taxRate( $date, $state );
  }

  /**
   * Returns the amount of the deposit
   */
  public function deposit()
  {
    if(count( $this->auth_user->paymentMethods('active') ) > 0 || count( $this->auth_user->paymentMethods('inProgress') ) > 0)
      return 0;

    $this->load->model('budget_types', 'budgetType', true);
    $this->budgetType->read( $this->job->budget_type_id );
    return $this->budgetType->deposit;
  }

  /**
   * The total amount of budget on the job, including the administrator fees and feature fees.
   *
   * @param string $include_tax : If true, the total amount also includes tax fees. Default true.
   *
   * @return integer
   */
  public function amount( $include_tax = true, $include_adjustments = true )
  {
    $amount = $this->adminFee() + $this->featuresFee();
    if( $include_tax )
      $amount += $this->tax();
    if( $include_adjustments )
      $amount += $this->adjustment();
    return $amount;
  }

  /**
  * returns the adjustments for this job ( for now there are no adjustments, so return 0 )
  *
  */
  public function adjustment()
  {
    return 0;
  }

  /**
  * Returns 1 if the current job is featured
  * See superclass definition
  *
  */
  public function project_get_featured()
  {
    if( $this->has('f') )
      return 1;
    else
      return 0;
  }

  /**
  * Returns 1 if the current job is highlighted
  * See superclass definition
  *
  */
  public function project_get_display()
  {
    $ci = &get_instance();
    $ci->load->model_only('SystemProject');
    if( $this->has('hl') )
      return systemproject::$_DISPLAY_OPTIONS['highlight'];
    else
      return 0;
  }

  /**
   * Returns a boolean indicating whether $feature is in the project's budgetType.
   *
   * @param {mixed} $feature : String (match against feature code) | integer
   * @param $is_default: Check to make sure the feature is a default option for this budget type
   *
   * @return boolean
   */
  public function inBudgetType( $feature, $is_default = false )
  {
    if( !$is_default )
      return parent::inBudgetType($feature);
    else
    {
      $budgetType = $this->budgetType();
      return $this->db->where('feature_id', $feature['id'])->where('budget_type_id', $budgetType['id'])->where('default', 1)->get('job_budget_types_features')->num_rows == 1;
    }
    return false;
  }


  public function logMessageList($messageType, $lastProcessed = null, $options = null)
  {
    $ci = & get_instance();
    $obj = $ci->load->model_temp('systemlog');
    $table = $obj->_table;

    $objType = SystemLog::getObjectType(get_class($this));

    $conditions['successor'] = null;
    $conditions['object_type'] = $objType;
    $conditions['message_type'] = $messageType;
    if(!is_null($options))
    {
      $filters = $this->prepareFilters( $options );
      $conditions += $filters['filter'];
    }
    if (!is_null($lastProcessed))
    {
      $conditions['modified >='] = $lastProcessed;
    }

    $ci = &get_instance();
    return $ci->db->where($conditions)->get($table)->result();
  }

  public function postJob()
  {
    $ci = & get_instance();
    $conditions['status'] = Job::$_STATUS['open'];
    $count = $ci->auth_user->numberOfJobsStarted($conditions);

    if($this->budget_type_id == 7) // Free job
      $this->status = Job::$_STATUS['pending'];
    else if(count($ci->auth_user->paymentMethods('active')) > 0)
      $this->status = Job::$_STATUS['open'];
    else if(count($ci->auth_user->paymentMethods('inProgress')) > 0 && $count == 0)
      $this->status = Job::$_STATUS['open'];
    else
      $this->status = Job::$_STATUS['pending'];

    return $this->status;
  }

  public function validateChild()
  {
    $valid = true;
    if( !$this->_ov->valid_id_not_required( $this->id ) )
    {
      $this->session->set_validationmsg('Invalid ID');
      $valid = false;
    }
    if( !$this->_ov->max_length( $this->title, 60 ) )
    {
      $this->session->set_validationmsg('Title cannot exceed max length of 60');
      $valid = false;
    }
    if( !$this->_ov->is_natural_no_zero_not_required( $this->subcategory_id ) )
    {
      $this->session->set_validationmsg('Invalid subcategory');
      $valid = false;
    }
    if( !$this->_ov->max_length( $this->type, 1 ) )
    {
      $this->session->set_validationmsg('Invalid type');
      $valid = false;
    }
    if( !$this->_ov->is_natural_no_zero_not_required( $this->duration ) )
    {
      $this->session->set_validationmsg('Invalid duration');
      $valid = false;
    }
    if( !$this->_ov->is_natural_no_zero_not_required( $this->workload ) )
    {
      $this->session->set_validationmsg('Invalid workload');
      $valid = false;
    }
    if( !$this->_ov->valid_positive_money_not_required( $this->budget ) )
    {
      $this->session->set_validationmsg('Invalid budget');
      $valid = false;
    }
    if( !$this->_ov->valid_date_not_required( $this->estimated_start_date ) )
    {
      $this->session->set_validationmsg('Invalid estimated start date');
      $valid = false;
    }
    if( !$this->_ov->valid_date_not_required( $this->estimated_end_date ) )
    {
      $this->session->set_validationmsg('Invalid estimated end date');
      $valid = false;
    }
    if( !$this->_ov->max_length( $this->file, 50 ) )
    {
      $this->session->set_validationmsg('File name cannot exceed max length of 50');
      $valid = false;
    }
    if( !$this->_ov->is_natural_no_zero( $this->owner_id ) )
    {
      $this->session->set_validationmsg('Invalid owner');
      $valid = false;
    }
    if( !$this->_ov->is_natural_not_required( $this->private ) )
    {
      $this->session->set_validationmsg('Invalid privacy status');
      $valid = false;
    }
    if( !$this->_ov->valid_datetime_not_required( $this->publish_date ) )
    {
      $this->session->set_validationmsg('Invalid publish date');
      $valid = false;
    }
    if( !$this->_ov->valid_datetime_not_required( $this->close_date ) )
    {
      $this->session->set_validationmsg('Invalid close date');
      $valid = false;
    }
    if( !$this->_ov->required( $this->status ) )
    {
      $this->session->set_validationmsg('Status is required');
      $valid = false;
    }
    elseif( !$this->_ov->is_natural( $this->status ) )
    {
      $this->session->set_validationmsg('Invalid status');
      $valid = false;
    }
    if( !$this->_ov->is_natural_not_required( $this->english_req ) )
    {
      $this->session->set_validationmsg('Invalid English requirement');
      $valid = false;
    }
    return $valid;
  }

  /*
  * getNiches
  * returns an array of all the niches for a job. Returns 0 if no niches are found to select the 'none' item in the admin mkt panel select box.
  *
  * @return array of niche ids
  */
  public function getNiches()
  {
    $niches = $this->db->select('mkt_metadata_niche_id')->where(array('mkt_metadata_source_id' => $this->id, 'mkt_metadata_type_id' => 2))->get('mkt_metadata_all_niches')->result();
    if(empty($niches))
      return array('0');
    $niche_array = array();
    foreach ($niches as $row) {
      $niche_array[] = $row->mkt_metadata_niche_id;
    }
    return $niche_array;
  }

  /**
   * generateKeywords
   * Generate adwords keywords for this job
   *
   * @param  int $number
   * @return array of keywords
   */
  public function generateKeywords($number = 10)
  {
    $this->load->library('keyword_generator');

    if($this->id == 698)
      return $this->keyword_generator->generateKeywordsFromFile('book-cover', $number);
    if($this->id == 489)
      return $this->keyword_generator->generateKeywordsFromFile('ios-ui', $number);
    if($this->id == 1170)
      return $this->keyword_generator->generateKeywordsFromFile('logo-design', $number);
    if($this->id == 1588)
      return $this->keyword_generator->generateKeywordsFromFile('ios-game', $number);
    if($this->id == 662)
      return $this->keyword_generator->generateKeywordsFromFile('silk-screen', $number);
    if($this->id == 704)
      return $this->keyword_generator->generateKeywordsFromFile('realty', $number);
    return $this->keyword_generator->generateKeywordsForPage($this->title, $this->description, $number, 'job '.$this->subcategory()->category()->name);
  }

  /**
  * getKeywords
  * returns the list of keywords from the database for this job
  *
  * @param int $limit the number of keywords to return
  * @return array of keywords
  */
  public function getKeywords($limit = 12)
  {
    return $this->db->select('seo_keywords.id, seo_keywords.text')->join('seo_keywords', 'seo_parents.keyword_id = seo_keywords.id')->where('seo_parents.parent_id', $this->id)->limit($limit)->get('seo_parents')->result();
  }

  /**
   * Returns the html for a project posting for this job
   *
   * @return  html string
   */
  public function getPosting()
  {
    $subcategory = $this->subcategory();
    $category = $subcategory->category();
    if($this->type == self::$_FIXED_BUDGET_TYPE)
      $this_type = '<img src="'.site_url('application/images').'icon-jobs-fixed.png" alt="'.($this->status == self::$_STATUS['open'] ? 'Open' : 'Closed' ).'Fixed Freelance Project" title="'.($this->status == self::$_STATUS['open'] ? 'Open' : 'Closed' ).'Fixed Freelance Project" class="project-icon">';
    elseif($this->type == self::$_HOURLY_TYPE)
      $this_type = '<img src="'.site_url('application/images').'icon-jobs-hourly.png" alt="'.($this->status == self::$_STATUS['open'] ? 'Open' : 'Closed' ).'Hourly Freelance Project" title="'.($this->status == self::$_STATUS['open'] ? 'Open' : 'Closed' ).'Hourly Freelance Project" class="project-icon">';
    else
      $this_type = '<img src="'.site_url('application/images').'icon-jobs-perunit.png" alt="'.($this->status == self::$_STATUS['open'] ? 'Open' : 'Closed' ).'Per Unit Freelance Project" title="'.($this->status == self::$_STATUS['open'] ? 'Open' : 'Closed' ).'Per Unit Freelance Project" class="project-icon">';

    return
    '<div class="project-posting '.($this->status == self::$_STATUS['open'] ? 'open' : 'closed' ).($this->project_get_display() ? ' highlight' : '' ).'">
            <div>
              <a href="'.site_url('freelance/jobs/view/'.$this->id).'" class="large">'.$this->title.'</a>
              <div class="small">
                <a href="'.site_url('browse/Freelance-Jobs~(FREELANCE)').'">Projects</a> » <a href="'.site_url('browse/'.url_title($category->name).'~(F'.$category->id.')').'">'.$category->name.'</a> » <a href="'.site_url('browse/'.url_title($subcategory->name).'~(f'.$subcategory->id.')').'">'.$subcategory->name.'</a>
              </div>
            </div>
            <div class="prepend-top">
              <div class="span-3 v-divider">
                <div class="small">
                  <img src="http://localhost/application/images/browse-icons-prize.png" alt="">Budget
                </div>
                <div class="giant">
                  '.money($this->budget, true).'
                </div>
              </div>
              <div class="span-4 v-divider">
                <div class="small">
                  <img src="http://localhost/application/images/browse-icons-time.png" alt="">Publish Date
                </div>
                <div class="giant">'.date('M j, Y', strtotime($this->publish_date)).'</div>
              </div>
              <div class="span-2">
                <div class="small">
                  <img src="http://localhost/application/images/browse-icons-entries.png" alt="">Applicants
                </div>
                <div class="giant">'.$this->numberOfCandidates('all').' </div>
              </div>
              <div class="span-2 last">
                '.($this->status == self::$_STATUS['open'] ? '
                  <a href="'.site_url('freelance/applications/create').$this->id.'" class="small action align-right span-1">Apply</a>
                ' : '').'
              </div>
              <div class="prepend-top span-11 last"></div>
              <div class="prepend-top span-11 last hidden public-description" style="display: none; ">
                '.nl2br($this->description).'
                <br/><br/>
              </div>
              <img src="http://localhost/application/images/icon/expand.png" class="description-toggler" alt="">
            </div>
          </div>';
  }
}
