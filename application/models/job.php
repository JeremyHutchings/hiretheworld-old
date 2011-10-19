<?php
/**
 * the job model
 *
 * This class manages the table for fr_jobs.
 *
 * @package Freelance
 * @subpackage jobs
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
  /** @var integer */
  var $accept_applications;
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

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;
  var $_budget_types;
  var $_feature_types;
  var $_features;
  static $_TYPES = array(
    'f' => 'Fixed Budget',
    'h' => 'Hourly'
  );
  /** @var static string */
  static $_EXPIRY_PERIOD = 14;
  /** @var static string */
  static $_HOURLY_TYPE = 'h';
  /** @var static string */
  static $_FIXED_BUDGET_TYPE = 'f';
  /** @var static string */
  static $_PER_UNIT_TYPE = 'p';
  /** @var static string */
  static $_FILE_BUCKET = 'fr-jobs-files';
  /** @var static array */
  static $_WORK_LOADS = array(
    1 => 'Less than 10 hours a week',
    2 => '10 to 30 hours a week',
    3 => 'More than 30 hours a week'
  );
  /** @var static array */
  static $_STATUS = array(
    'draft'        => 1,   // Visible for the owner only. Owner can edit/delete/publish
    'canceled'     => 2,   // Visible for the owner only. Owner can repost (create another job with the same content)
    'pending'      => 3,   // Awaiting approval (moderation). Owner can edit/close/invite freelancers
    'open'         => 4,   // Visible on the browse page. Owner can close/invite freelancers. Freelancers can apply
    'hired'        => 5,   // The job has started. Visible for the owner only. Owner can close/invite freelancers.
    'ended'        => 6    // Has an assignment finished. Visible on the browse page. Owner can repost (create another job with the same content)
  );
  // All log types for this model
  /** @var static array **/
  static $_LOG_TYPES = array(
    'expiry_date_changed' => 10,     //Type for when the expiry date has changed
    'pending_expiry_message' => 11,  //Type for when the expiry date message is needing to be sent out
    'job_has_expired' => 12          //Type for when job has expired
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
   * checks if a given user object exists and return it's id.
   * If the user doesn't exist - return 0
   *
   * @param {mixed} $user
   */
  protected static function checkUser( $user )
  {
    if( $user instanceof BaseModel )
    {
      if( $user->exists() )
        return $user->getPK();
      else
        return 0;
    }
    elseif( !empty($user) )
      return (int)$user;
    else
      return 0;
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
        if( $status == 'negotiation' )
          return array(self::$_STATUS['pending'], self::$_STATUS['open']);
        elseif( $status == 'active' )
          return array(self::$_STATUS['pending'], self::$_STATUS['open'], self::$_STATUS['hired']);
        elseif( $status == 'archive' )
          return array(self::$_STATUS['canceled'], self::$_STATUS['ended']);
        elseif( isset(self::$_STATUS[$status]) )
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
    if ( isset($conditions['status']) )
    {
      $conditions['fr_jobs.status'] = self::statusFilter($conditions['status']);
      unset($conditions['status']);
    }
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
    else
      return 'Hourly Rate';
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
    else
      return 'icon-job-hourly';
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
    elseif( !$this->accept_applications or $this->is('canceled') )
      return 'Closed';
    elseif( $this->isPrivate() or $this->is('pending') )
      return 'Invite Only';
    else
      return 'Public';
  }

  /**
   * Returns a string indicating the duration of the job.
   * The model may have 1, 2, 3, 4, 5 as possible duration values.
   * Calling the function with any other duration value will return an 'Undefined index' error.
   *
   * @return string|error
   */
  public function duration()
  {
    $this->load->model_only('candidate');
    return candidate::$_DELIVERY[$this->duration];
  }

  /**
   * Returns a string indicating the workload for the job.
   * The model may have 1, 2, 3 as possible duration values.
   * Calling the function with any other duration value will return an 'Undefined index' error.
   *
   * @return string|error
   */
  public function workload()
  {
    return self::$_WORK_LOADS[$this->workload];
  }

  /**
   * Returns 'true' if the job is private.
   *
   * @return boolean
   */
  public function isPrivate()
  {
    return $this->private == 1;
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
    return ($this->type == self:: $_FIXED_BUDGET_TYPE)||(!$this->type);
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
      ->where( array('owner_id' => $ownerId, 'fr_jobs.deleted' => 0, 'fr_jobs.accept_applications' => 1) )
      ->where_in( 'fr_jobs.status', array(3, 4, 5) )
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
   * @return boolean
   */
  public function is($status)
  {
    if( !$this->exists() or $this->deleted ) return false;

    // Special status alias for jobs that are in negotiation process
    if( $status == 'negotiation' )
      return ($this->status == self::$_STATUS['pending']
           or $this->status == self::$_STATUS['open']);

    if( $status == 'active' )
      return ($this->status == self::$_STATUS['pending']
           or $this->status == self::$_STATUS['open']
           or $this->status == self::$_STATUS['hired']);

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
    return $this->db->where('expiry_date <=', date('Y-m-d H:i:s', strtotime("+3 day")))->where('expiry_date >=', date('Y-m-d H:i:s'))->where('close_date', null)->where('accept_applications', 1)->get($this->_table)->result();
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
    return $this->db->where('expiry_date <=', date('Y-m-d H:i:s'))->where('close_date', null)->where('accept_applications', 1)->get($this->_table)->result();
  }
  
  /**
   * describes the job status in a short phrase
   * Returns the status of the job (Open/Posted, Closed, Draft/Not Published).
   *
   * @param {bool} $format : status description format
   *      'full'  - status + time description
   *      'short' - status description only
   *
   * @return string
   */
  public function status($format = 'full')
  {
    if( !$this->exists() ) return 'Undefined';
    if( $this->deleted ) return 'Deleted';
    
    if( $this->status == self::$_STATUS['draft'] )
      return 'Draft';

    elseif( $this->status == self::$_STATUS['pending'] )
      return 'Pending';

    elseif( $this->status == self::$_STATUS['open'] )
      if( $this->accept_applications ) return 'Open';
      else return 'Closed';

    elseif( $this->status == self::$_STATUS['hired'] )
      if( $format == 'short' ) return 'In Progress';
      elseif( $this->accept_applications ) return 'Open';
      else return 'Closed';

    elseif( $this->status == self::$_STATUS['ended'] )
      if( $this->accept_applications ) return 'Open';
      elseif( $format == 'short' ) return 'Completed';
      else return 'Closed';

    elseif( $this->status == self::$_STATUS['canceled'] )
      if( $format == 'short' ) return 'Canceled';
      else return 'Closed';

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
    elseif( $this->status('posting') == 'Open' )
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
      $diff = diffToString(diff($now, $this->last_change_date));
      return 'Created '.$diff;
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
    elseif( $this->status == self::$_STATUS['hired'] )
    {
      $diff = diffToString(diff($now, $this->start_date));
      return 'In Progress';
    }
    elseif( $this->status == self::$_STATUS['ended'] )
    {
      $diff = diffToString(diff($now, $this->close_date));
      return 'Completed '.$diff;
    }
    elseif( $this->status == self::$_STATUS['canceled'] )
    {
      $diff = diffToString(diff($now, $this->close_date));
      return 'Canceled '.$diff;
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
    return( $this->exists() and !$this->deleted and $this->accept_applications
        and !$this->is('draft') and !$this->is('canceled') );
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
    $user_id = self::checkUser($user);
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
    $user_id = self::checkUser($user);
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
    $user_id = self::checkUser($user);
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
    $user_id = self::checkUser($user);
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
      return 'Hourly - '.money($this->budget);
    }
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
        $this->_skills = $this->db->from('skills')->join('fr_jobs_skills', 'fr_jobs_skills.skill_id = skills.id')->where('fr_jobs_skills.job_id = '.$this->id)->get()->result();
      else
        $this->_skills = array();
    }
    return $this->_skills;
  }

  /*
   ATTACHMENTS
   */

  /**
   * Returns the file corresponding to the job. @todo unverified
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

  /**
   * Returns the fileBucket directory of fr_job objects ('fr-jobs-files').
   *
   * @return string
   */
  public function fileBucket()
  {
    return self::$_FILE_BUCKET;
  }

  /**
   * Saves a file associated with this job to Amazon's S3 Simple Storage Service. @todo unsure
   *
   * @param array $file_data: file data to be saved
   *
   * @return bool
   */
  public function saveFile($file_data)
  {
    $CI = &get_instance();
    $CI->load->library('s3');
    $contents = file_get_contents($file_data['full_path']);

    if( $this->s3->putObject($file_data['file_name'], $contents, self::$_FILE_BUCKET, 'authenticated-read', $file_data['file_type'], null, true) )
    {
      $this->file = $file_data['file_name'];
      unlink($file_data['full_path']);
      return true;
    }
    else
    {
      return false;
    }
  }

  /** Delete the file associated with this job from Amazon's S3 Simple Storage Service. @todo unsure */
  public function deleteFile()
  {
    $CI = &get_instance();
    $CI->load->library('s3');
    if( $this->s3->deleteObject($this->file, self::$_FILE_BUCKET) )
    {
      $this->file = '(null)';
      $this->save();
    }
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
    $user_id = self::checkUser($user);
    if( $user_id ) $CI->$index->read( array('provider_id' => $user_id, 'job_id' => $this->id) );

    return $CI->$index;
  }

  /**
   * returns a list of assignments created for this job
   *
   * @return array
   */
  public function assignments()
  {
    if( !$this->exists() ) return false;
    $CI = &get_instance();
    $CI->load->model('assignment', 'assignment', true);
    return $CI->assignment->get( array('job_id' => $this->id) );
  }

  /**
   * returns a number of assignments created for this job
   *
   * @return {integer}
   */
  public function numberOfAssignments()
  {
    if( !$this->exists() ) return false;
    $CI = &get_instance();
    $CI->load->model('assignment', 'assignment', true);
    return $CI->assignment->count( array('job_id' => $this->id) );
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
   * Passes the save call up to parent::save().
   * Sets default values for attributes related to the job type
   *
   * @return boolean
   */
  public function save()
  {
    if( $this->type == self::$_HOURLY_TYPE )
    {
      $this->estimated_end_date = null;
    }
    elseif( $this->type == self::$_FIXED_BUDGET_TYPE )
    {
      $this->duration = null;
      $this->workload = null;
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
    if( trim($skills) != '' )
    {
      $CI = & get_instance();
      $CI->load->model('skill', 'skill', true);
      $skills = explode(', ', $skills);
      foreach( $skills as $skill )
      {
        $skill = trim($skill);
        if( $skill != '')
        {
          $CI->skill->clear();
          $CI->skill->readByName( $skill );
          if( !$CI->skill->exists() )
          {
            $CI->skill->name = $skill;
            $CI->skill->save();
          }
          $this->db->insert('fr_jobs_skills', array('job_id'=>$this->id, 'skill_id'=>$CI->skill->id));
        }
      }
    }
  }

  /**
   * Changes the job status 'pending' to 'open'
   *
   * @return {boolean}
   */
  public function approve()
  {
    if( $this->is('pending') )
    {
      $this->status = self::$_STATUS['open'];
      $this->accept_applications = 1;
      $this->expiry_date = date( 'Y-m-d H:i:s', strtotime('+'.self::$_EXPIRY_PERIOD.' days') );
      return $this->save();
    }
    else return false;
  }

  /**
   * Changes the job status to 'canceled' and sets the close date.
   *
   * @return {boolean}
   */
  public function cancel()
  {
    $this->status = self::$_STATUS['canceled'];
    $this->accept_applications = 0;
    $this->close_date = date('Y-m-d H:i:s');
    return $this->save();
  }

  /**
   * Changes the job status to 'hired' and sets the start date.
   *
   * @return {boolean}
   */
  public function start()
  {
    $this->status = self::$_STATUS['hired'];
    $this->start_date = date('Y-m-d H:i:s');
    return $this->save();
  }

  /**
   * Changes the job status to 'ended' and sets the close date.
   *
   * @return {boolean}
   */
  public function end()
  {
    $this->status = self::$_STATUS['ended'];
    $this->accept_applications = 0;
    $this->close_date = date('Y-m-d H:i:s');
    return $this->save();
  }

  /**
   * Opens the job posting so that the job appears
   * on the browse section and starts accepting applications
   *
   * @return {boolean}
   */
  public function openPosting()
  {
    if( !$this->exists() or $this->deleted or $this->is('draft') or $this->is('canceled') ) return false;

    $this->accept_applications = 1;
    $this->expiry_date = date( 'Y-m-d H:i:s', strtotime('+'.self::$_EXPIRY_PERIOD.' days') );
    $expiry_log = $this->logClassMessage(self::$_LOG_TYPES['expiry_date_changed']);
    //Set this expiry date changed message as the successor to any other expiry related messages
    $job_class = get_class($this);
    $this->log->logSetClassSuccessor($expiry_log->id, self::$_LOG_TYPES['expiry_date_changed']);
    $this->log->logSetClassSuccessor($expiry_log->id, self::$_LOG_TYPES['pending_expiry_message']);
    $this->log->logSetClassSuccessor($expiry_log->id, self::$_LOG_TYPES['job_has_expired']);
    return $this->save();
  }

  /**
   * Closes the job posting
   *
   * @return {boolean}
   */
  public function closePosting()
  {
    if( !$this->exists() or $this->deleted ) return false;

    $this->accept_applications = 0;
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
   * determines HTW fee rate (in %) for a new assignment
   *
   * @return float
   */
  public function feeRate()
  {
    $index = '_proposed_bid_'.$this->id;
    $name = $index.'_model';
    $CI = &get_instance();
    $CI->load->model('assignment', $name, true);
    return $CI->$name->feeRate();
  }

  /**
   * determines HTW fee of new assignment based on job's budget
   *
   * @return float
   */
  public function fee()
  {
    return $this->budget * $this->feeRate();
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
      return( !$this->private and $this->status != self::$_STATUS['canceled'] and $this->accept_applications == 1) ? 1 : 0;
    }

    return 0;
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
      case self::$_STATUS['hired'] :
        if( $this->accept_applications ) return SystemProject::$_GLOBAL_STATUS['open'];
        else return SystemProject::$_GLOBAL_STATUS['close'];
      case self::$_STATUS['canceled'] : return SystemProject::$_GLOBAL_STATUS['close'];
      case self::$_STATUS['ended'] : return SystemProject::$_GLOBAL_STATUS['close'];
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
    if ($this->close_date)
    {
      return $this->close_date;
    }
    //elseif ($this->expiry_date)
    //{
    //  return $this->expiry_date;
    //}
    elseif ($this->publish_date)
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
   * @param $id integer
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
  public function tax($item=null, $state = null)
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
        $job_tax = ( $this->adminFee() + $this->adjustment() ) * $this->taxRate( $state );
        $feature_tax = $this->featuresFee() * $this->taxRate( $state );
      }
    }
    return $job_tax + $feature_tax;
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
}
