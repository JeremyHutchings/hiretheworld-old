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
  public $id;
  /** @var int */
  public $budget_type_id;
  /** @var string */
  public $title;
  /** @var string */
  public $description;
  /** @var string */
  public $deliverables;
  /** @var integer */
  public $subcategory_id;
  /** @var string : hourly / fixed budget type */
  public $type;
  /** @var integer */
  public $duration;
  /** @var integer */
  public $workload;
  /** @var string */
  public $unit_name;
  /** @var integer */
  public $budget;
  /** @var datetime */
  public $estimated_start_date;
  /** @var datetime */
  public $estimated_end_date;
  /** @var string */
  public $file;
  /** @var integer */
  public $owner_id;
  /** @var integer */
  public $status;
  /** @var integer */
  public $private;
  /** @var @todo */
  public $hours_billed;
  /** @var string */
  public $english_req;
  /** @var boolean */
  public $deleted;
  /** @var datetime */
  public $publish_date;
  /** @var datetime */
  public $expiry_date;
  /** @var date */
  public $start_date;
  /** @var date */
  public $last_change_date;
  /** @var datetime */
  public $close_date;
  /** @var integer */
  public $hire_me_user_to_invite;
  /** @var integer */
  public $project_timeline;
  /** @var ingeger */
  public $interval;
  /** @var integer */
  public $reviewed;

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
    'job_into_moderation'         => 60,    //Job is put into moderation
    'job_outof_moderation'        => 61,    //Job is taken out of moderation
    'created_draft_job'           => 62,    //User has created a draft job
    'created_job'                 => 63,    //User has created a job
    'job_reviewed'                => 70,    //An admin reviews a job
    'job_criteria_changed'        => 101,   //The job has been edited
    'job_clarification_activity'  => 103,   //Type for when there has been an activity on the job clarification board
    'job_first_comment'           => 104,
    'new_invitee'                 => 110,   //Someone has been invited to the job. Invitee id in message text
  );

  // API metadata
  // Map model's fields to API request's fields
  public static $_API_FIELDS = array(
    'fr_jobs.id'              => 'id',
    'fr_jobs.title'           => 'name',
    'fr_jobs.owner_id'        => 'owner_id'
  );

  /** fr_job constructor */
  public function __construct()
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
   * @param {mixed} $status : a status code, name or alias to translate into status codes
   *
   * @return {array} : a set of status codes representing the given alias
   */
  protected static function statusFilter( $status )
  {
    if( isset( $status ) and ($status != 'all') )
    {
      if( is_array($status) )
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
        elseif( is_numeric($status) )
          return array($status);
      }
    }
    return array();
  }

  /**
  * prepares an array of filters for get/count functions
  *
  * @param {array} $conditions : filters
  * @return {array} : a prepared list of filters
  */
  protected static function parseConditions($conditions = null)
  {
    if ( !is_array($conditions) ) $conditions = array();

    $ci = &get_instance();

    // Admin portal filters
    if ( isset($conditions['category_id']) )
    {
      $ci->db->join('subcategories', 'subcategories.id = fr_jobs.subcategory_id');
      $conditions['subcategories.category_id'] = $conditions['category_id'];
      unset($conditions['category_id']);
    }
    if ( isset($conditions['campaign_id']) )
    {
      $ci->db->join('users_campaigns', 'users_campaigns.user_id = fr_jobs.owner_id', 'LEFT');
      $conditions['users_campaigns.campaign_id'] = $conditions['campaign_id'];
      unset($conditions['campaign_id']);
    }

    // Freelancer filters
    if ( isset($conditions['provider_id']) )
    {
      $ci->db->join('fr_candidates', 'fr_candidates.job_id = fr_jobs.id');
      $conditions['fr_candidates.provider_id'] = $conditions['provider_id'];
      unset($conditions['provider_id']);

      if ( isset($conditions['application_status']) )
      {
        $ci->load->model_only('contract');
        $conditions['fr_candidates.status'] = contract::statusFilter($conditions['application_status']);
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
      $ci->db->join('fr_jobs_skills', 'fr_jobs_skills.job_id = fr_jobs.id', 'left')
             ->join('skills', 'skills.id=fr_jobs_skills.skill_id', 'left')
             ->join('users', 'users.id = fr_jobs.owner_id');
      $keyword = $conditions['search'];
      $conditions["concat(fr_jobs.title, ' ', fr_jobs.description, ' ', skills.name, ' ', users.user_name, ' ', users.email_address) like"] = "%$keyword%";
      unset($conditions['search']);
    }

    // Status filters
    if ( isset($conditions['active']) )
    {
      $conditions['active_jobs'] = array('sql' => '(exists (select * from fr_candidates where fr_candidates.job_id = fr_jobs.id and fr_candidates.status IN(8,9) ))');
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
        $conditions['active_jobs'] = array('sql' => '((exists (select * from fr_candidates where fr_candidates.job_id = fr_jobs.id and fr_candidates.status IN(8,9) )) or fr_jobs.status in ('.self::$_STATUS['open'].','.self::$_STATUS['pending'].'))');
      elseif( $conditions['status'] == 'archive' )
        $conditions['(not exists (select * from fr_candidates where fr_candidates.job_id = fr_jobs.id and fr_candidates.status IN(8,9) )) and fr_jobs.status = '] = self::$_STATUS['closed'];
      else
        $conditions['fr_jobs.status'] = self::statusFilter($conditions['status']);

      unset($conditions['status']);
    }

    if( isset($conditions['funnel']['stage']) )
    {
      switch($conditions['funnel']['stage'])
      {
        case 'drafts':
        {
          $query = '(exists (select f.id from fr_jobs as f where status IN (1,3) and date(last_change_date) >= date_sub(curdate(), interval 7 day) and deleted = 0 and f.id = fr_jobs.id))';
          break;
        }
        case 'posted':
        {
          $query = '(exists ( SELECT j.id from fr_jobs j LEFT JOIN fr_candidates a ON a.job_id = j.id where j.status = 4 and date(j.expiry_date) >= curdate() and j.deleted = 0 and a.provider_id IS NULL and j.id = fr_jobs.id))';
          break;
        }
        case 'applicants':
        {
          $query = '(exists ( SELECT jj.id from fr_jobs jj join ( SELECT count(c.id) as c_cnt, j.id from fr_jobs j JOIN fr_candidates a ON a.job_id = j.id JOIN fr_candidates_comments cc ON cc.job_id = j.id JOIN comments c ON cc.comment_id = c.id where j.status IN (2,4) and a.status IN (6,8) and c.user_id = a.provider_id and j.deleted = 0 and j.publish_date >= date_sub(curdate(), interval 30 day) group by j.id ) as i on jj.id = i.id where i.c_cnt = 1 and jj.id = fr_jobs.id ))';
          break;
        }
        case 'message':
        {
          $query = '(exists ( SELECT jj.id from fr_jobs jj join ( SELECT count(c.id) as c_cnt, j.id from fr_jobs j JOIN fr_candidates a ON a.job_id = j.id JOIN fr_candidates_comments cc ON cc.job_id = j.id JOIN comments c ON cc.comment_id = c.id where j.status IN (2,4) and a.status IN (6,8) and c.user_id != a.provider_id and j.deleted = 0 and j.publish_date >= date_sub(curdate(), interval 30 day) group by j.id ) as i on jj.id = i.id where i.c_cnt >= 1 and jj.id = fr_jobs.id ))';
          break;
        }
        case 'projects_only_escrow':
        {
          $query = '(exists (
              select s.project_id, s.project_job_id from
                  (select distinct p1.project_job_id, p1.project_id from projects as p1
                    join ledger as l2 on l2.project_id = p1.project_id
                    where p1.project_type = 101
                  ) as s

                  left join (
                    select distinct p2.project_job_id from projects as p2
                    join (
                      SELECT distinct l.project_id FROM ledger as l
                      where l.user_id IS NOT NULL
                      and l.project_id is not null
                      and l.x_user_id is not null
                      and l.x_project_id is null
                      and l.transaction_id = l.id
                      and l.status = 1
                      and l.user_id = l.x_user_id
                      and l.attr & 32768 = 0
                    ) as le on le.project_id = p2.project_id
                    where p2.project_type = 101
                  ) as q on s.project_job_id = q.project_job_id
                 join fr_assignments fr on s.project_job_id = fr.id
            where q.project_job_id is null
            and fr.job_id = fr_jobs.id
           ))';
          break;
        }
        case 'projects_with_payment' :
        {
          $query = '(exists (
            select distinct p2.project_id, p2.project_job_id from projects as p2
              join (
                SELECT distinct l.project_id FROM ledger as l
                where l.user_id IS NOT NULL
                  and l.project_id is not null
                  and l.x_user_id is not null
                  and l.x_project_id is null
                  and l.transaction_id = l.id
                  and l.status = 1
                  and l.user_id = l.x_user_id
                  and l.attr & 32768 = 0
              ) as le on le.project_id = p2.project_id
              join fr_assignments fr on p2.project_job_id = fr.id
              where p2.project_type = 101
                and fr.end_date is null
                and fr.job_id = fr_jobs.id
            ))';
          break;
        }
      }

      $conditions['funnel_query'] = array('sql' => $query);
      unset($conditions['funnel']);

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
  public function get( $conditions = null, $order_by = null, $limit = null, $start = null, $format = 'object', $fields = null )
  {
    $conditions = self::parseConditions($conditions);
    $this->db->group_by($this->_table.'.id');
    if ( is_null($order_by) ) $order_by = array( 'publish_date' => 'DESC' );
    if ( !is_null($limit) )
    {
      if ( !is_null($start) ) $this->db->limit( $limit, $start );
      else $this->db->limit( $limit );
    }
    return parent::get( $conditions, $order_by, $format, $fields );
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
    $conditions = self::parseConditions(  $conditions );
    return parent::count( $conditions );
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

    $this->load->model_only('contract');

    $xlist = $this->db
      ->select('fr_candidates.job_id, fr_candidates.provider_id')
      ->where( array('owner_id' => $ownerId, 'fr_jobs.deleted' => 0, 'fr_jobs.status' => 4) )
      ->join('fr_candidates', 'fr_candidates.job_id = fr_jobs.id and fr_candidates.status NOT IN (' . implode(',', array(contract::$_STATUS['withdrawn'], contract::$_STATUS['invitation_declined'])) . ')')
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
   * Returns the list of jobs which will expire in three days or less
   *
   * @return array
   */
  public function soonExpiring()
  {
    $this->load->model_only('systemlog');

    $message_type = SystemLog::getMessageOffset(get_class($this), self::$_LOG_TYPES['pending_expiry_message']);
    $pending_job_expiry = $this->db->select('system_log.object_key')->from('system_log')->where('message_type', $message_type)->where('successor', null)->get()->result_array(); //Figure out which jobs have had notifications sent already

    $pending_job_ids = extract_subelements_from_array($pending_job_expiry, 'object_key');
    if( !empty($pending_job_ids) )
      $this->db->where_not_in('id', $pending_job_ids);

    return $this->db->where('expiry_date <=', date('Y-m-d H:i:s', strtotime("+3 day")))->where('expiry_date >=', date('Y-m-d H:i:s'))->where('close_date', null)->where('status', 4)->get($this->_table)->result();
  }


  /**
   * Returns the list of jobs which have expired
   *
   * @return array
   */
  public function hasExpired()
  {
    $this->load->model_only('systemlog');

    $message_type = SystemLog::getMessageOffset(get_class($this), self::$_LOG_TYPES['job_has_expired']);
    $pending_job_expiry = $this->db->select('system_log.object_key')->from('system_log')->where('message_type', $message_type)->where('successor', null)->get()->result_array(); //Figure out which jobs have had notifications sent already

    $pending_job_ids = extract_subelements_from_array($pending_job_expiry, 'object_key');
    if( !empty($pending_job_ids) )
      $this->db->where_not_in('id', $pending_job_ids);

    return $this->db->where('expiry_date <=', date('Y-m-d H:i:s'))->where('close_date', null)->where('status', 4)->get($this->_table)->result();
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

  /*******************************************************************
   * API
   *******************************************************************/
  /**
   * reads job based on the given ID if the user can access it:
   * the user must be a contractor working on this job's assignment.
   *
   * @param {mixed} $user : user object or ID
   * @param {integer} $id : job ID
   *
   * @return {boolean}
   */
  public function apiGet( $user, $conditions = array() )
  {
    $userId = self::checkId($user);
    if( !$userId ) return array();

    $condition = array(
      'provider_' => array('sql' => '(exists (select * from fr_assignments where fr_assignments.job_id = fr_jobs.id and fr_assignments.provider_id = '.$userId.'))')
    );

    $conditions = array_merge($conditions, $condition);

    $ret = $this->get($conditions, null, null, null, 'array', self::$_API_FIELDS);

    return $ret;
  }

  /*******************************************************************
   * RELATED MODELS
   *******************************************************************/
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
   * Returns skills listed for this job.
   *
   * @return array : stdClass (skills JOIN fr_jobs_skills)
   */
  public function skills()
  {
    if( !$this->exists() ) return array();

    $index = '_skills_job_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $this->_custom_vars[$index] = $this->db
        ->from('skills_and_subcategories AS skills')
        ->join('fr_jobs_skills', 'fr_jobs_skills.skill_id = skills.id')
        ->where(array('fr_jobs_skills.job_id' => $this->id))
        ->get()->result();
    }

    return $this->_custom_vars[$index];
  }

  /* FILES */
  /**
   * returns files attached to the job posting
   *
   * @return {array} an array of standard objects representing file model records
   */
  public function files()
  {
    // if this job is not a populated object return an empty array
    if( !$this->exists() ) return array();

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
   * Returns the candidates for the job, filtered by status, if set.
   *
   * @param {integer} $status
   *
   * @return {array}
   */
  public function candidates($status = null)
  {
    if( !$this->exists() ) return array();

    $index = '_applications_'.$this->id.'_'.implode('_', (array)$status);
    if( !isset($this->_custom_vars[$index]) )
    {
      $ci = &get_instance();
      $ci->load->model('contract', 'application', true);
      $this->_custom_vars[$index] = $ci->application->get( array('job_id' => $this->id, 'status' => $status), array( 'status' => 'DESC', 'activity_date' => 'DESC' ) );
    }
    return $this->_custom_vars[$index];
  }

  /**
   * Returns the number of candidates, filtered by status, if set.
   *
   * $param integer $status
   *
   * @return integer
   */
  public function numberOfCandidates($status = 'application')
  {
    if( !$this->exists() ) return 0;

    $index = '_number_of_applications_'.$this->id.'_'.implode('_', (array)$status);
    if( !isset($this->_custom_vars[$index]) )
    {
      $ci = &get_instance();
      $ci->load->model('contract', 'application', true);
      $this->_custom_vars[$index] = $ci->application->count( array('job_id' => $this->id, 'status' => $status) );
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
    if( !$this->exists() ) return array();

    $index = '_invitations_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $ci = &get_instance();
      $ci->load->model('contract', 'application', true);
      $this->_custom_vars[$index] = $ci->application->get( array('job_id' => $this->id, 'invited' => true), array( 'status' => 'DESC', 'activity_date' => 'DESC' ) );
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
    if( !$this->exists() ) return 0;

    $index = '_number_of_invitations_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $ci = &get_instance();
      $ci->load->model('contract', 'application', true);
      $this->_custom_vars[$index] = $ci->application->count( array('job_id' => $this->id, 'invited' => true) );
    }
    return $this->_custom_vars[$index];
  }

  /**
   * Returns a model object for the user's application for this job
   *
   * @param {integer|object} $user
   *
   * @return {object}
   */
  public function candidate($user)
  {
    $user_id = self::checkId($user);
    $index = '_job_application_'.$this->id.'_'.$user_id;

    $CI= & get_instance();
    $CI->load->model('contract', $index, true);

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
    if( !$this->exists() ) return array();

    $index = '_assignments_'.$this->id . '_' . $status;
    if( !isset($this->_custom_vars[$index]) )
    {
      $CI = &get_instance();
      $CI->load->model('assignment', 'assignment', true);
      $this->_custom_vars[$index] = $CI->assignment->get(array('job_id' => $this->id, 'status' => $status));
    }

    return $this->_custom_vars[$index];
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
    if( !$this->exists() ) return 0;

    $index = '_number_of_assignments_'.$this->id . '_' . $status;
    if( !isset($this->_custom_vars[$index]) )
    {
      $CI = &get_instance();
      $CI->load->model('assignment', 'assignment', true);
      $this->_custom_vars[$index] = $CI->assignment->count(array('job_id' => $this->id, 'status' => $status));
    }

    return $this->_custom_vars[$index];
  }

  /*******************************************************************
   * FIELD RENDERING
   *******************************************************************/
  /**
   * returns user friendly class name for this model
   *
   * @return {string}
   */
  public function typeFull()
  {
    return 'Freelance Project';
  }

  /**
   * conventional function to get the object's name
   *
   * @return [type]
   */
  public function name()
  {
    return $this->title;
  }

  /**
   * Returns the job budget type (fixed/hourly/per unit).
   *
   * @return string
   */
  public function type()
  {
    if( $this->type == self::$_FIXED_BUDGET_TYPE )
      return 'Fixed Budget';
    elseif( $this->type == self::$_PER_UNIT_TYPE )
      return 'Per Unit';
    elseif( $this->type == self::$_HOURLY_TYPE )
      return 'Hourly Rate';
    else
      return 'Undefined';
  }

  /**
   * returns a CSS class with a background icon indicating this job's type
   *
   * @return {string}
   */
  public function getTypeIcon()
  {
    if( $this->type == self::$_PER_UNIT_TYPE )
      return 'icon-job-per-unit';
    elseif( $this->type == self::$_HOURLY_TYPE )
      return 'icon-job-hourly';
    else
      return 'icon-job-fixed';
  }

  /**
   * Returns if the published job is 'Public' or 'Invite Only'.
   *
   * @return string
   */
  public function visibility()
  {
    if( $this->private == 1 )
      return 'Invite Only';
    else
      return 'Public';
  }

  /**
   * describes the job posting status
   *
   * @return {string}
   */
  public function status()
  {
    if( !$this->exists() )
      return 'Draft';

    elseif( $this->deleted )
      return 'Deleted';

    elseif( $this->status == self::$_STATUS['draft'] )
      return 'Draft';

    elseif( $this->status == self::$_STATUS['pending'] )
      return 'Pending';

    elseif( $this->status == self::$_STATUS['open'] )
      if( $this->private ) return 'Invite Only';
      else return 'Open';

    elseif( $this->status == self::$_STATUS['closed'] )
      return 'Closed';

    else
      return 'Undefined';
  }

  /**
   * returns a CSS class with a background icon indicating this job's status
   *
   * @return {string}
   */
  public function getStatusIcon()
  {
    if( !$this->exists() )
      return 'icon-status-white';

    elseif( $this->deleted )
      return 'icon-status-red';

    elseif( $this->status == self::$_STATUS['draft'] )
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
      $diff = diffToString(diff($now, $this->last_change_date));
      return 'Saved '.$diff;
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
   * Returns a string indicating the duration of the job.
   *
   * @return string
   */
  public function duration()
  {
    if( !$this->exists() or empty($this->duration) ) return '';

    $this->load->model_only('contract_terms');
    if( !isset(contract_terms::$_DELIVERY[$this->duration]) ) return '';

    return contract_terms::$_DELIVERY[$this->duration];
  }

  /**
   * Returns a string indicating the workload for the job.
   *
   * @return string
   */
  public function workload()
  {
    if( !$this->exists() or empty($this->workload)
     or !isset(self::$_WORK_LOADS[$this->workload]) ) return '';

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

    elseif( $this->startsImmediately() )
      return 'Immediately after hiring';

    else
    {
      $ci = &get_instance();
      $ci->load->helper('date');
      return dateShort($this->estimated_start_date);
    }
  }

  /**
   * Returns either the fixed price of the job or the hourly rate of the job,
   * depending on the job type.
   *
   * @return string
   */
  public function terms($include_budget = true)
  {
    if( $this->isFixed() )
      return 'Fixed' . ($include_budget ? ' - ' . money($this->budget) : '');

    elseif( $this->isHourly() )
      return ($include_budget ? money($this->budget) : '' ) . ' / hr';

    elseif( $this->isPerUnit() )
      return ($include_budget ? money($this->budget) : '' ) . ' / '. (empty($this->unit_name) ? 'Unit' : $this->unit_name);

    else
      return '';

  }

  /**
   * synonym for terms()
   *
   * @return {string}
   */
  public function budget()
  {
    return $this->terms();
  }

  /**
   * Returns the total tax for this job.
   */
  public function tax($item=null, $state = null)
  {
    $fee_tax = 0;
    $deposit_tax = 0;
    $feature_tax = 0;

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
        $ci = &get_instance();
        $ct = $ci->load->model_temp('contract_terms');
        $fee_tax = ( $this->adminFee() + $this->adjustment() ) * $this->taxRate( $state  );
        $deposit_tax = $this->deposit() * $ct->feeRate() *  $this->taxRate( $state );
        $feature_tax = $this->featuresFee() * $this->taxRate( $state );
      }
    }

    return $fee_tax + $deposit_tax + $feature_tax;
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

  /*******************************************************************
   * CHECKS
   *******************************************************************/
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

    return( ($user_id == $this->owner_id) or $this->candidate($user_id)->exists()
          or (!$this->is('draft') and !$this->is('pending')
            and !$this->private and !$this->deleted) );
  }

  /**
  * retuns true if the publish_date for this job is set
  *
  * @return {boolean}
  */
  public function published()
  {
    return( !empty($this->publish_date) );
  }

  /**
   * Returns 'true' if the job is paid at an hourly rate.
   *
   * @return {boolean}
   */
  public function isHourly()
  {
    return( $this->type == self:: $_HOURLY_TYPE );
  }

  /**
   * Returns 'true' if the job is paid by a fixed price.
   *
   * @return {boolean}
   */
  public function isFixed()
  {
    return( $this->type == self:: $_FIXED_BUDGET_TYPE );
  }

  /**
   * Returns 'true' if the job is paid per unit.
   *
   * @return {boolean}
   */
  public function isPerUnit()
  {
    return( $this->type == self:: $_PER_UNIT_TYPE );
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
   * Returns true if the job will have to start immediately after hiring
   */
  public function startsImmediately()
  {
    return( empty( $this->estimated_start_date ) or (date('Y-m-d', strtotime($this->estimated_start_date)) == date('Y-m-d', strtotime($this->publish_date))) );
  }

  /**
   * checks if the given user can apply for this job.
   * Currently any contractor can apply to any active jobs that accept applications
   * (live open job) unless his application was already rejectet
   *
   * @param {mixed} $user
   *
   * @return {boolean}
   */
  public function allowApplication($user)
  {
    if( !$this->acceptsApplications() ) return false;

    // We always allow non-existing users to apply:
    // they will be prompted to register/login on the application page
    $user_id = self::checkId($user);
    if( !$user_id ) return true;

    // Job owner cannot apply
    if( $user_id == $this->owner_id ) return false;

    // Existing users can apply if their application wasn't rejected by the employer
    $candidate = $this->candidate($user_id);
    return( !$candidate->exists() or !$candidate->is('rejected') );
  }

  /*******************************************************************
   * FEEDBACK AND RATINGS
   *******************************************************************/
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
    if( $userType == 'client' or $userType == 'cl' )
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
    $rating = new stdClass();
    $rating->user_name = $CI->htw_user->user_name;

    $rating->score = rating::average(false, $user_id, null, $assignment_id, $this->id);

    $rating->comment = $CI->comment->feedbackComments($assignment_id, config_item('sites')->freelance, $user_type);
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

  /*******************************************************************
   * ACTIONS
   *******************************************************************/
  /**
   * Overrides the read method from the basemodel and runs initialize() as well
   *
   * @param {integer} $id
   *
   * @return boolean true if object is created, otherwise false
   */
  public function read($id)
  {
    if( parent::read($id) )
    {
      $this->initialize($this->budget_type_id);
      return $this;
    }
    return false;
  }

  /**
   * Passes the save call up to parent::save().
   * Sets default values for attributes related to the job type
   *
   * @return boolean
   */
  public function save()
  {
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
          $existingSkill = $this->db->where('skill_url', Skill::generateURL($skill))->get('skills_and_subcategories')->row();

          if(!empty($existingSkill->name))
            $skill = $existingSkill->name;

          $CI->skill->readByName( $skill );
          if( !$CI->skill->exists() )
          {
            $CI->skill->name = ucfirst( $skill );
            $CI->skill->setSkillURL();
            $CI->skill->save();
          }
          $existingSkill = $this->db->select('skill_id')->where(array('skill_id' => $CI->skill->id, 'job_id' => $this->id))->get('fr_jobs_skills')->row();
          if(empty($existingSkill->skill_id))
          {
            $this->db->insert('fr_jobs_skills', array('job_id'=>$this->id, 'skill_id'=>$CI->skill->id));

            $addedSkills[] = $skill;
          }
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
      $this->reviewed =  1;
      // Reset the publish and expiry dates to make up for moderation time
      $this->expiry_date = date( 'Y-m-d H:i:s', strtotime('+'.self::$_EXPIRY_PERIOD.' days') );
      $this->publish_date = date( 'Y-m-d H:i:s' );

      if( $this->save() )
      {
        $ci = & get_instance();

        $ci->load->model('contract');
        $ci->load->model('job');
        $ci->load->model('notification');

        $invites = $ci->db->select('job_id, id')->from('fr_candidates')->where('invited', '1')->where('job_id', $this->id)->get()->result_array();
        foreach ($invites as $invite)
        {
          $ci->job->read($invite['job_id']);
          $ci->contract->read($invite['id']);
          $ci->contract->status = Contract::$_STATUS['invited'];
          $ci->contract->save();
          $ci->notification->jobInvitation($ci->job, $ci->contract);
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
   * Changes the job reviewed status to 1
   *
   * @return {boolean}
   */
  public function reviewed()
  {
      $this->reviewed =  1;
      return $this->save();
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

  /****************************************************************
   * BaseProject FUNCTIONALITY
   ****************************************************************/
  /**
   * See superclass documentation.
   *
   * @return int
   */
  public function project_get_visible()
  {
    // Non-existing, deleted and private jobs are invisible on the browse page
    if( !$this->exists() or $this->deleted or $this->private ) return 0;

    // Draft and pending jobs are also invisible
    if( $this->status == self::$_STATUS['closed']
     or $this->status == self::$_STATUS['open'] )
      return 1;
    else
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
    if( $this->publish_date )
    {
      return $this->publish_date;
    }
    else
    {
      return $this->estimated_start_date;
    }
  }

  /**
   * Returns the amount of the deposit
   */
  public function deposit()
  {
    if(count( $this->owner()->paymentMethods('active') ) > 0 || count( $this->owner()->paymentMethods('inProgress') ) > 0)
      return 0;

    $budgetType = $this->load->model_temp('budget_types', true);
    $budgetType->read( $this->budget_type_id );
    return $budgetType->deposit;
  }

  /**
   * The total amount of budget on the job, including the administrator fees and feature fees.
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
  * Returns 1 if the current job is featured
  * See superclass definition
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
    else if((count($ci->auth_user->paymentMethods('inProgress')) > 0 || count($ci->auth_user->paymentMethods('active')) > 0) && $count == 0)
      $this->status = Job::$_STATUS['open'];
    else
      $this->status = Job::$_STATUS['pending'];

    return $this->status;
  }


  /****************************************************************
   * BACK-END VALIDATION
   ****************************************************************/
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


    $keywords = $this->keyword_generator->generateKeywordsFromFile($this->id, $number);

    //$other_keywords = $this->description;
    // foreach ($this->skills() as $skill) {
    //   $other_keywords.= ' '.$skill->name;
    // }

    //if(empty($keywords))
      //$keywords = $this->keyword_generator->generateKeywordsForPage($this->title, $other_keywords, $number, $job->subcategory()->name);

    return $keywords;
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
  * Return social clicks for this
  * job given the parameters. parameters
  * could be an optional array of option.
  */
  public function socialClicks( $params = array() )
  {
    $ci = &get_instance();
    $sc = $ci->load->model_temp('socialClick');
    $sc_params = array();
    $sc_params['clicker_id'] = $this->owner_id;

    // Do we need to group by network ( i.e. facebook, twitter etc )?
    if( !empty($params['by_network']) )
    {
      $sc_params['group_by_network'] = true;
    }
    // Do we to get clicks after a certain date?
    if( !empty($params['start_date']) )
    {
      $sc_params['start_date'] = $params['start_date'];
    }
    return socialclick::clicks( $sc_params );
  }

  /**
  * Returns true if this job has
  * already received a social
  * incentive
  */
  public function hasIncentive()
  {
    // If job doesn't exist return false
    if( !$this->exists() )
      return false;
    $ci = &get_instance();
    $ci->load->model_only('socialincentive');
    return count( socialincentive::forJob($this) ) > 0;
  }

  /**
   * Returns the html for a project posting for this job
   * Todo: load view instead of outputting html
   *
   * @return  html string
   */
  public function getPosting($showStatus = true)
  {
    $subcategory = $this->subcategory();
    $category = $subcategory->category();
    if($this->type == self::$_FIXED_BUDGET_TYPE)
      $this_type = '<img src="'.site_url('application/images').'icon-jobs-fixed.png" alt="'.($showStatus ? ($this->status == self::$_STATUS['open'] ? 'Open' : 'Closed' ): '').' Fixed Freelance Project" title="'.($showStatus ? ($this->status == self::$_STATUS['open'] ? 'Open' : 'Closed' ): '').' Fixed Freelance Project" class="project-icon">';
    elseif($this->type == self::$_HOURLY_TYPE)
      $this_type = '<img src="'.site_url('application/images').'icon-jobs-hourly.png" alt="'.($showStatus ? ($this->status == self::$_STATUS['open'] ? 'Open' : 'Closed' ): '').' Hourly Freelance Project" title="'.($showStatus ? ($this->status == self::$_STATUS['open'] ? 'Open' : 'Closed' ): '').' Hourly Freelance Project" class="project-icon">';
    else
      $this_type = '<img src="'.site_url('application/images').'icon-jobs-perunit.png" alt="'.($showStatus ? ($this->status == self::$_STATUS['open'] ? 'Open' : 'Closed' ): '').' Per Unit Freelance Project" title="'.($showStatus ? ($this->status == self::$_STATUS['open'] ? 'Open' : 'Closed' ): '').' Per Unit Freelance Project" class="project-icon">';

    if( $this->budget == null )
    {
      $budget_html = 'Flexible';
    }
    else
    {
      $budget_html = money($this->budget, true) . ($this->type == self::$_HOURLY_TYPE ? '<span class="hourly">/hr</span>' : '' ).($this->type == self::$_PER_UNIT_TYPE ? '<span class="hourly">/unit</span>' : '' );
    }

    return
    '<div class="project-posting '.($showStatus ? ($this->status == self::$_STATUS['open'] ? 'open' : 'closed' ) : '').($this->project_get_display() && $this->status == self::$_STATUS['open'] ? ' highlight' : '' ).'">
            <div class="title-box">'
              .$this_type.
              '<a href="'.createFreelanceJobURL($this).'" class="large">'.$this->title.'</a>
              <div class="small">
                <a href="'.site_url('browse/Freelance-Jobs~(FREELANCE)').'">Projects</a> &raquo; <a href="'.site_url('browse/'.url_title($category->name).'~(F'.$category->id.')').'">'.$category->name.'</a> &raquo; <a href="'.site_url('browse/'.url_title($subcategory->name).'~(f'.$subcategory->id.')').'">'.$subcategory->name.'</a>
              </div>
            </div>
            <div class="prepend-top">
              <div class="span-3 v-divider">
                <div class="small">
                  <img src="'.site_url('application/images').'browse-icons-prize.png'.'" alt="">Budget
                </div>
                <div class="giant">
                  ' . $budget_html . '
                </div>
              </div>
              <div class="span-4 v-divider">
                <div class="small">
                  <img src="'.site_url('application/images').'browse-icons-time.png'.'" alt="">Publish Date
                </div>
                <div class="giant">'.date('M j, Y', strtotime($this->publish_date)).'</div>
              </div>
              <div class="span-2">
                <div class="small">
                  <img src="'.site_url('application/images').'browse-icons-entries.png'.'" alt="">Applicants
                </div>
                <div class="giant">'.$this->numberOfCandidates('all').' </div>
              </div>
              <div class="span-2 last">
                '.($showStatus ? ($this->status == self::$_STATUS['open'] ? '
                  <a href="'.site_url('freelance/applications/create').$this->id.'" class="small action-right">Apply</a>
                ' : ''): '').'
              </div>
              <div class="prepend-top span-11 last"></div>
              <div class="prepend-top span-11 last hidden public-description" style="display: none; ">
                '.nl2br($this->description).'
                <br/><br/>
              </div>
              <img src="'.site_url('application/images/icon').'expand.png'.'" class="description-toggler" alt="">
            </div>
          </div>';
  }
}
