<<<<<<< HEAD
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
  /** @var string */
  var $title;
  /** @var string */
  var $description;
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
  /** @var datetime */
  var $publish_date;
  /** @var datetime */
  var $close_date;
  /** @var @todo */
  var $hours_billed;
  /** @var string */
  var $english_req;
  /** @var boolean */
  var $deleted;
  /** @var boolean */
  var $notification_sent;
  /** @var integer */
  var $approved;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;
  /** @var static string */
  static $_HOURLY_TYPE = 'h';
  /** @var static string */
  static $_FIXED_BUDGET_TYPE = 'f';
  /** @var static string */
  static $_FILE_BUCKET = 'fr-jobs-files';
  /** @var static array */
  static $_DURATIONS = array(1=>'Less than 1 week', 2=>'Less than 1 month', 3=>'1 to 3 months', 4=>'3 to 6 months', 5=>'More than 6 months');
  /** @var static array */
  static $_WORK_LOADS = array(1=>'Less than 10 hours a week', 2=>'10 to 30 hours a week', 3=>'More than 30 hours a week');
  /** @var static array */
  static $_STATUS = array('open'=>1, 'closed'=>2, 'draft'=>3, 'filled'=>4, 'awaitingCompany'=>5, 'awaitingEmail'=>6);

  // All the select filters applicable to this model
  /** @var static array */
  static $_FILTERS = array(
    array(
      'name' => 'categories',
      "type" => "checkbox",
      "label" => "Categories",
      "all" => "All Categories",
      'multiple' => 'false'
    ),
    array(
      'name' => 'subcategories',
      "type" => "checkbox",
      "label" => "Subcategories",
      "all" => "All Subcategories",
      'parent' => 'categories',
      'multiple' => 'true'
    )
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
  protected static function statusFilter( $status )
  {
    if( isset( $status ) and ($status != 'all') )
    {
      if (is_array($status))
      {
        $filter = array();
        foreach ($status as $cur)
        {
          $ret = self::statusFilter($cur);
          $filter = array_merge($filter, $ret);
        }
        return $filter;
      }
      else
      {
        if ($status == 'applicable')
          return array(self::$_STATUS['open'], self::$_STATUS['awaitingEmail'], self::$_STATUS['filled']);
        elseif ($status == 'open')
          return array(self::$_STATUS['open'], self::$_STATUS['awaitingEmail']);
        elseif (isset(self::$_STATUS[$status]))
          return array(self::$_STATUS[$status]);
        elseif (is_numeric($status))
          return array($status);
      }
    }
    return null;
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
      $this->db->join('users_campaigns', 'users_campaigns.user_id = fr_jobs.owner_id');
      $conditions['users_campaigns.campaign_id'] = $conditions['campaign_id'];
      unset($conditions['campaign_id']);
    }
    if ( isset($conditions['status']) )
      $conditions['status'] = self::statusFilter($conditions['status']);
    if ( isset($conditions['date_from']) )
    {
      $conditions['date(fr_jobs.publish_date) >= '] = date('Y-m-d',strtotime($conditions['date_from']));
      unset($conditions['date_from']);
    }
    if ( isset($conditions['date_to']) )
    {
      $conditions['date(fr_jobs.publish_date) <= '] = date('Y-m-d',strtotime($conditions['date_to']));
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
   * @return {array} : a list of jobs satisfying giving filters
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
    if( $this->type == self::$_FIXED_BUDGET_TYPE )
      return 'Fixed Budget';
    else
      return 'Hourly';
  }

  /**
   * Returns if the job is 'Public' or 'Invite Only'.
   *
   * @return string
   */
  public function visibility()
  {
    if( $this->isPrivate() )
      return 'Invite Only';
    else if ($this->isAwaitingModeration() )
      return 'Awaiting Approval';
    else
      return 'Public';
  }

  /**
   * Returns a list of exclusions to open jobs (including filled jobs that are not closed) owned by a given user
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

    if ($ownerId) $this->db->where( 'owner_id = '.$ownerId );

    $xlist = $this->db
      ->select('fr_candidates.job_id, fr_candidates.provider_id')
      ->from($this->_table)->join('fr_candidates', 'fr_candidates.job_id = fr_jobs.id')
      ->where('(fr_jobs.deleted = 0 and fr_jobs.status = 1 AND (fr_candidates.status <> 3)) OR (fr_jobs.status = 4 AND (fr_candidates.status <> 3)) or fr_candidates.status=4') // or the status is invited already
      ->group_by('fr_candidates.job_id, fr_candidates.provider_id')
      ->get()->result();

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
   * Saves any new skills from $skills to the skills db table.
   *
   * @param string $skills
   */
  public function saveSkills($skills)
  {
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
          $this->db->delete('fr_jobs_skills', array('job_id'=>$this->id, 'skill_id'=>$CI->skill->id));
          $this->db->insert('fr_jobs_skills', array('job_id'=>$this->id, 'skill_id'=>$CI->skill->id));
        }
      }
    }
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

  /**
   * Returns the candidates for the job, filtered by $status, if set.
   *
   * @param integer $status
   *
   * @return array : stdClass (fr_candidates JOIN fr_users JOIN users)
   */
  public function candidates($status = null)
  {
    $index = '_candidates_'.$this->id.'_'.$status;
    if( !isset($this->_custom_vars[$index]) )
    {
      $ci = &get_instance();
      $ci->load->model('candidate', 'candidate', true);
      $this->_custom_vars[$index] = $ci->candidate->allForJob($this->id, $status);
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
    $index = '_number_of_candidates_'.$this->id.'_'.$status;
    if( !isset($this->_custom_vars[$index]) )
    {
      $ci = &get_instance();
      $ci->load->model('candidate', 'candidate', true);
      $this->_custom_vars[$index] = $ci->candidate->countForJob($this->id, $status);
    }
    return $this->_custom_vars[$index];
  }

  /**
   * Returns the status of the job (Filled, Open/Posted, Closed, Draft/Not Published).
   *
   * @param {bool} $diffOnly : if true the function will omit a status description
   *
   * @return string
   */
  public function status($diffOnly = false)
  {
    if ($this->auth_user->isAdministrator() and substr($_SERVER['REQUEST_URI'], 1, 5) == 'admin')
    {
      if ($this->isDraft()) return 'Draft';
      else if ($this->isClosed()) return 'Closed';
      else if ($this->isFilled()) return 'Filled';
      else if ($this->isInterviewing()) return 'Interviewing';
      else if ($this->isOpen()) return 'Open';
    }
    else
    {
      $now = date('Y-m-d H:i:s');
      if( $this->isFilled() )
      {
        $diff = diffToString(diff($now, $this->lastAssignment()->start_date));
        return ($diffOnly)?$diff:'Filled '.$diff;
      }
      elseif( $this->isOpen() )
      {
        $diff = diffToString(diff($now, $this->publish_date));
        return ($diffOnly)?$diff:'Published '.$diff;
      }
      elseif ( $this->isAwaitingModeration() )
      {
        return 'Awaiting moderator confirmation';
      }
      elseif( $this->isClosed() )
      {
        $diff = diffToString(diff($now, $this->close_date));
        return ($diffOnly)?$diff:'Closed '.$diff;
      }
      elseif( $this->isDraft())
        return 'Draft posting. Not published';
      elseif ( $this->isAwaitingEmail() )
      {
        return 'Awaiting <a href="" class="confirm-email">email confirmation</a>';
      }
      elseif ( $this->isAwaitingConfirmation() )
      {
        return '<a href="' . site_url('freelance/jobs/edit/' . $this->id ) . '">Ready to publish?</a>';
      }
      else
      {
        return '';
      }
    }
  }

  public function numberOfInterviews()
  {
    return $this->db->select('count(fr_candidates.id) as num')->from('fr_candidates')->where('fr_candidates.status = 2 and fr_candidates.job_id = '.$this->id)->get()->row()->num;
  }

  /** Closes the job, updates the job status to 'closed' and sets the close date. */
  public function close()
  {
    $this->status = self::$_STATUS['closed'];
    $this->close_date = date('Y-m-d H:i:s');
    $this->save();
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
   * Updates the job status to 'open' from 'awaitingModeration'
   */
  public function mod_approve()
  {
    $this->approved = 1;
    $this->save();
    return true;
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
      return 'Fixed price - $'.number_format($this->budget, 2).' USD. Estimated end date: '.format($this->estimated_end_date, 'M j, Y');
    }
    elseif( $this->isHourly() )
    {
      return 'Hourly - '.$this->duration().', '.$this->workload();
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

  /**
   * Returns a string indicating the duration of the job.
   * The model may have 1, 2, 3, 4, 5 as possible duration values.
   * Calling the function with any other duration value will return an 'Undefined index' error.
   *
   * @return string|error
   */
  public function duration()
  {
    return self:: $_DURATIONS[$this->duration];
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
    return self:: $_WORK_LOADS[$this->workload];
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
   * Returns 'true' if a candidate has been hired for the job.
   *
   * @return boolean
   */
  public function isFilled()
  {

    $index = '_is_filled_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $this->$index = $this->db->where('job_id = '.$this->id)->where('(reason_id != 4 OR reason_id IS null)')->get('fr_assignments')->num_rows() > 0;
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;

  }

  /**
   * Returns 'true' if a the job posting is currently interviewing.
   *
   * @return boolean
   */
  public function isInterviewing()
  {
    return $this->db->select('count(fr_candidates.id) as num')->from('fr_candidates')->where('fr_candidates.status = 2 and fr_candidates.job_id = '.$this->id)->get()->row()->num > 0;
  }

  /**
   * Returns 'true' if a the job posting is still open (no candidates hired).
   *
   * @return boolean
   */
  public function isOpen()
  {
    return ( $this->status == self::$_STATUS['open'] );
  }

  /**
   * Returns 'true' if a the job posting was closed without hiring a candidate.
   *
   * @return boolean
   */
  public function isClosed()
  {
    return ($this->status == self::$_STATUS['closed']);
  }

  /**
   * Returns 'true' if a the job has been published.
   *
   * @return boolean
   */
  public function isDraft()
  {
    return ( $this->status == self::$_STATUS['draft'] );
  }

  /**
   * Returns 'true' if a the job is pending confirmation of the owner's email.
   *
   * @return boolean
   */
  public function isAwaitingEmail()
  {
    return ( $this->status == self::$_STATUS['awaitingEmail'] && $this->owner()->confirmed == 0 );
  }

  /**
   * Returns 'true' if a job was stopped from publishing because the user's email was not confirmed but now really is confirmed
   *
   * @return boolean
   */

  public function isAwaitingConfirmation()
  {

    return ( $this->status == self::$_STATUS['awaitingEmail'] && $this->owner()->confirmed == 1 );
  }

  /**
   * Returns 'true' if a the job has not been approved by the moderators.
   *
   * @return boolean
   */
  public function isAwaitingModeration()
  {
    return ( $this->approved == 0 );
  }

  /**
   * Returns the file corresponding to the job. @todo unverified
   *
   * @return $this->_files @todo unverified
   */
  public function file()
  {
    $index = '_file_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $result = $this->db->where( array('job_id'=>$this->id) )->get('fr_jobs_files');
      $this->$index = $result->result();
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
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

  /*
   APPLICATIONS & ASSIGNMENTS
   */

  /**
   * Returns the a candidate of this job with $candidate_id.
   *
   * @param integer $candidate_id
   *
   * @return array : stdClass (fr_candidates JOIN users)
   */
  public function candidate($candidate_id)
  {
    $index = '_candidate_'.$this->id.'_'.$candidate_id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $name = $index.'_model';
      $CI = &get_instance();
      $CI->load->model('candidate', $name, true);
      $this->_custom_vars[$index] = true;
      $this->$index = $this->db->from('fr_candidates')->join('users', 'users.id = fr_candidates.provider_id')->where('fr_candidates.job_id = '.$this->id.' AND fr_candidates.provider_id = '.$candidate_id)->get()->row();
      $this->$index = $CI->$name->load($this->$index);
    }
    return $this->$index;
  }

  /**
   * Returns the a status code of the user's application for this job
   *
   * $param integer|object $user
   *
   * @return integer
   */
  public function applicationStatus($user)
  {
    if (is_object($user)) $user_id = $user->id; else $user_id = $user;
    $index = '_app_status_'.$this->id.'_'.$user_id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $name = $index.'_model';
      $CI = &get_instance();
      $CI->load->model('candidate', $name, true);
      $CI->$name->read($user_id, $this->id);
      $this->_custom_vars[$index] = $CI->$name->status;
    }
    return $this->_custom_vars[$index];
  }

  /** @todo
   *
   * @return @todo
   */
  public function lastAssignment()
  {
    $index = 'last_assignment_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $name = $index.'_model';
      $CI = &get_instance();
      $CI->load->model('assignment', $name, true);
      $this->_custom_vars[$index] = true;
      $this->$index = $this->db->from('fr_assignments')->where('fr_assignments.job_id = '.$this->id)->order_by('fr_assignments.start_date', 'DESC')->get()->row();
      $this->$index = $CI->$name->load($this->$index);
    }
    return $this->$index;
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
  public function proposedFee()
  {
    return $this->budget * $this->feeRate();
  }

  /**
   * determines max bid that employer can afford
   *
   * @return float
   */
  public function proposedBid()
  {
    return $this->budget - $this->proposedFee();
  }

  /**
   * Sets the filter options, checkboxes and names for categories or subcategories, using $filter and $params.
   *
   * @param array $filter : one of the entries of the static $_FILTERS arrays in this class' variables
   * @param array $params : set when filtering subcategories; it is set to the category id
   *
   * @return array : stdClass (categories OR subcategories)
   */
  public static function filterOptions($filter, $params = null)
  {
    if( isset($filter['options']) )
    {
      return $filter['options'];
    }
    else
    {
      $ci = &get_instance();
      switch( strtolower( $filter['name'] ) )
      {
        case 'categories':
          $ci->load->model('category');
          return $ci->db->order_by('name', 'asc')->where( array('type'=>category::$_TYPES['category'], 'fr_ready'=>1) )->get('categories')->result_array();
          break;
        case 'subcategories':
          if( isset($params) )
          {
            return $ci->db->where_in('category_id', $params)->where( array('fr_ready'=>1) )->get('subcategories')->result_array();
          }
          else
          {
            return array();
          }
          break;
      }

      // NEEDS RETURN (unless $filter['name'] can only be categories or subcategories)
    }
  }

  /** @todo
   *
   * @param string $filter_name
   * @param integer $option_id
   *
   * @return @todo
   */
  public static function optionValue($filter_name, $option_id)
  {
    $ci = &get_instance();
    foreach( self::$_FILTERS as $filter )
    {
      if( $filter['name'] == $filter_name )
      {
        foreach( self::filterOptions($filter) as $option )
        {
          if( $option['id'] == $option_id )
          {
            return $option['value'];
          }
        }
      }
    }
    return false;
  }

  /**
   * Checks $query for illegal search syntax, strips off illegal syntax and return.
   *
   * @param string $query
   *
   * @return string $result
   */
  public function strip_query($query)
  {
    $result = '';
    $keywords = explode(' ', $query);
    foreach ($keywords as $keyword)
    {
      $i = 0; // wildcard conflict resolution
      while ($keyword[$i] == '*' || $keyword[$i] == '?')
      {
        // removing leading wildcards
        $keyword = substr($keyword, $i+1);
      }

      $keyword_filter = str_replace('?', '', $keyword); // removing all wildcard characters
      $keyword_filter = str_replace('*', '', $keyword_filter);
      $keyword_filter = str_replace('~', '', $keyword_filter);

      if (strlen($keyword_filter) < 3)
      {
        // if less than 3 non-wildcard characters, cannot use wildcard
        $keyword = $keyword_filter;
      }
      else
      {
        // $keyword .= '~'; // attach one in case there are no wildcards
        for ($i=0;$i<strlen($keyword);$i++)
        {
          if ($keyword[$i] == '?' || $keyword[$i] == '*')
          {
            str_replace('~', '', $keyword);
          }
        }
      }
      $result .= ' '.$keyword;
    }
    return $result;
  }

  /**
   * Returns the number of jobs found using Zend Lucene Search.
   *
   * @param string $keyword
   * @param {mixed} $category_id
   *
   * @return integer
   */
  public function zend_numberOfJobs($keyword = null, $category_id = null)
  {
    // return count( $this->zend_jobs($keyword, $category_id) );
  }

  /**
   * Searches for jobs using Zend Lucene Search. note: unfinished; commented out for now
   *
   * @param string $keyword
   * @param {mixed} $category_id
   * @param integer $page
   *
   * @return array : stdClass (fr_jobs)
   */
  public function zend_jobs($keyword = null, $category_id = null, $page = null)
  {
    // $this->load->library('zend');
    // $this->zend->load('Zend/Search/Lucene');
    // $this->indexPath = APPPATH.'search/index';
    // $index = Zend_Search_Lucene::open($this->indexPath.'/fr_jobs');
    //
    // $query = '';
    //
    // if( !isNull($keyword) && is_string($keyword) && strlen($keyword) ) { // filter by keyword
    // $keyword = $this->strip_query($keyword); // query conflict resolution
    // $query .= "(title:".$keyword." OR description:".$keyword." OR skills:".$keyword.") ";
    // }
    // if ( sizeof($category_id) ) {
    // if (is_array($category_id)) { // filtering by subcategory
    // $query .= "(";
    // foreach($category_id as $subcategory_id) {
    // $query .= "subcategory_id:".$subcategory_id." OR ";
    // }
    // $query = substr($query, 0, -4); // getting rid of the OR at the end
    // $query .= ") ";
    // } else // filtering by category
    // $query .= " category_id:".$category_id." ";
    // }
    // if (strlen($query)<1) { // return all (done via the categories id)
    // $categories = $this->db->from('categories')->select_max('id')->get()->result_array();
    // for ($i=1; $i<=$categories[0]['id']; $i++) {
    // $query .= "AND (category_id:".$i.") ";
    // }
    // }
    // $jobs = array();
    // $result = $index->find($query);
    //
    // foreach ($result as $i => $item) { // converting from zend queryhit object to std object
    // $jobs[$i] = new stdClass();
    // $doc = $item->getDocument();
    // foreach($doc->getFieldNames() as $field){
    // if (!strcmp($field, 'job_id')) // resolving index id; the actual fr_jobs.id is stored as job_id
    // $jobs[$i]->{'id'} = $item->{$field};
    // else if (strcmp($field, 'id'))
    // $jobs[$i]->{$field} = $item->{$field};
    // }
    // }
    // if( is_numeric($page) ) { // pagination
    // for ($i = ( ($page - 1) * 20 ); $i < ( ($page - 1) * 20 ) + 20; $i++) {
    // if (count($jobs) > $i)
    // $limited_jobs[] = $jobs[$i];
    // }
    // if (count($jobs) > 0)
    // return $limited_jobs;
    // }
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

    if (!$this->approved)
    {
      return SystemProject::$_GLOBAL_STATUS['draft'];
    }

    switch ((int)$this->status)
    {
      case self::$_STATUS['open'] : return SystemProject::$_GLOBAL_STATUS['open'];
      case self::$_STATUS['closed'] : return SystemProject::$_GLOBAL_STATUS['close'];
      case self::$_STATUS['draft'] : return SystemProject::$_GLOBAL_STATUS['draft'];
      case self::$_STATUS['filled'] : return SystemProject::$_GLOBAL_STATUS['open'];
      case self::$_STATUS['awaitingCompany'] : return SystemProject::$_GLOBAL_STATUS['draft'];
      case self::$_STATUS['awaitingEmail'] : return SystemProject::$_GLOBAL_STATUS['open'];
      default: return SystemProject::$_GLOBAL_STATUS['unset'];
    }

  }

  /**
   * See superclass documentation.
   *
   * @return date
   */
  public function project_get_date()
  {
    if ($this->close_date)
    {
      return $this->close_date;
    }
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
      $this->session->set_validationmsg('File cannot exceed max length of 50');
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
?>
=======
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
  /** @var string */
  var $title;
  /** @var string */
  var $description;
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
  /** @var datetime */
  var $publish_date;
  /** @var datetime */
  var $close_date;
  /** @var @todo */
  var $hours_billed;
  /** @var string */
  var $english_req;
  /** @var boolean */
  var $deleted;
  /** @var boolean */
  var $notification_sent;
  /** @var integer */
  var $approved;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;
  static $_TYPES = array(
    'f' => 'Fixed Budget',
    'h' => 'Hourly'
  );
  /** @var static string */
  static $_HOURLY_TYPE = 'h';
  /** @var static string */
  static $_FIXED_BUDGET_TYPE = 'f';
  /** @var static string */
  static $_FILE_BUCKET = 'fr-jobs-files';
  /** @var static array */
  static $_DURATIONS = array(1=>'Less than 1 week', 2=>'Less than 1 month', 3=>'1 to 3 months', 4=>'3 to 6 months', 5=>'More than 6 months');
  /** @var static array */
  static $_WORK_LOADS = array(1=>'Less than 10 hours a week', 2=>'10 to 30 hours a week', 3=>'More than 30 hours a week');
  /** @var static array */
  static $_STATUS = array('open'=>1, 'closed'=>2, 'draft'=>3, 'filled'=>4, 'awaitingCompany'=>5, 'awaitingEmail'=>6);

  // All the select filters applicable to this model
  /** @var static array */
  static $_FILTERS = array(
    array(
      'name' => 'categories',
      "type" => "checkbox",
      "label" => "Categories",
      "all" => "All Categories",
      'multiple' => 'false'
    ),
    array(
      'name' => 'subcategories',
      "type" => "checkbox",
      "label" => "Subcategories",
      "all" => "All Subcategories",
      'parent' => 'categories',
      'multiple' => 'true'
    )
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
  protected static function statusFilter( $status )
  {
    if( isset( $status ) and ($status != 'all') )
    {
      if (is_array($status))
      {
        $filter = array();
        foreach ($status as $cur)
        {
          $ret = self::statusFilter($cur);
          $filter = array_merge($filter, $ret);
        }
        return $filter;
      }
      else
      {
        if ($status == 'applicable')
          return array(self::$_STATUS['open'], self::$_STATUS['awaitingEmail'], self::$_STATUS['filled']);
        elseif ($status == 'open')
          return array(self::$_STATUS['open'], self::$_STATUS['awaitingEmail']);
        elseif (isset(self::$_STATUS[$status]))
          return array(self::$_STATUS[$status]);
        elseif (is_numeric($status))
          return array($status);
      }
    }
    return null;
  }

  /**
   * Prepares an array of filters for get/count functions
   *
   * @param {mixed} $owner : jobs' owner object (user) or jobs' owner id
   * @param {mixed} $status : job status (could be a numeric ID or a string status alias)
   * @param {mixed} $category : an object, a single id or an array of subcategory IDs for filtering
   * @param {mixed} $subcategory : an object, a single id or an array of subcategory IDs for filtering
   * @param {boolean} $includePrivate : set this flag to 'true' if you want private jobs to be in the list
   *
   * @return {array} : a list of jobs satisfying giving filters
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
    if ( isset($conditions['status']) )
      $conditions['status'] = self::statusFilter($conditions['status']);
    if ( isset($conditions['date_from']) )
    {
      $conditions['date(fr_jobs.publish_date) >= '] = date('Y-m-d',strtotime($conditions['date_from']));
      unset($conditions['date_from']);
    }
    if ( isset($conditions['date_to']) )
    {
      $conditions['date(fr_jobs.publish_date) <= '] = date('Y-m-d',strtotime($conditions['date_to']));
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
   * Returns a list of all jobs filtered by given parameters
   *
   * @param {array} $conditions : filters
   * @param {array} $order_by ascending order of id's by default
   * @param {string} $return_type 'object' (by default) or 'array'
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
   * Returns the number of jobs owhed by a given user and filtered by given parameters
   *
   * @param {array} $conditions : filters
   *
   * @return {array} : a list of jobs satisfying giving filters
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
    if( $this->type == self::$_FIXED_BUDGET_TYPE )
      return 'Fixed Budget';
    else
      return 'Hourly';
  }

  /**
   * Returns if the job is 'Public' or 'Invite Only'.
   *
   * @return string
   */
  public function visibility()
  {
    if( $this->isPrivate() )
      return 'Invite Only';
    else if ($this->isAwaitingModeration() )
      return 'Awaiting Approval';
    else
      return 'Public';
  }

  /**
   * Returns a list of exclusions to open jobs (including filled jobs that are not closed) owned by a given user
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

    if ($ownerId) $this->db->where( 'owner_id = '.$ownerId );

    $xlist = $this->db
      ->select('fr_candidates.job_id, fr_candidates.provider_id')
      ->from($this->_table)->join('fr_candidates', 'fr_candidates.job_id = fr_jobs.id')
      ->where('(fr_jobs.deleted = 0 and fr_jobs.status = 1 AND (fr_candidates.status <> 3)) OR (fr_jobs.status = 4 AND (fr_candidates.status <> 3)) or fr_candidates.status=4') // or the status is invited already
      ->group_by('fr_candidates.job_id, fr_candidates.provider_id')
      ->get()->result();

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
   * Saves any new skills from $skills to the skills db table.
   *
   * @param string $skills
   */
  public function saveSkills($skills)
  {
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
          $this->db->delete('fr_jobs_skills', array('job_id'=>$this->id, 'skill_id'=>$CI->skill->id));
          $this->db->insert('fr_jobs_skills', array('job_id'=>$this->id, 'skill_id'=>$CI->skill->id));
        }
      }
    }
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

  /**
   * Returns the candidates for the job, filtered by $status, if set.
   *
   * @param integer $status
   *
   * @return array : stdClass (fr_candidates JOIN fr_users JOIN users)
   */
  public function candidates($status = null)
  {
    $index = '_candidates_'.$this->id.'_'.$status;
    if( !isset($this->_custom_vars[$index]) )
    {
      $ci = &get_instance();
      $ci->load->model('candidate', 'candidate', true);
      $this->_custom_vars[$index] = $ci->candidate->allForJob($this->id, $status);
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
    $index = '_number_of_candidates_'.$this->id.'_'.$status;
    if( !isset($this->_custom_vars[$index]) )
    {
      $ci = &get_instance();
      $ci->load->model('candidate', 'candidate', true);
      $this->_custom_vars[$index] = $ci->candidate->countForJob($this->id, $status);
    }
    return $this->_custom_vars[$index];
  }

  /**
   * Returns the status of the job (Filled, Open/Posted, Closed, Draft/Not Published).
   *
   * @param {bool} $diffOnly : if true the function will omit a status description
   *
   * @return string
   */
  public function status($diffOnly = false)
  {
    if ($this->auth_user->isAdministrator() and substr($_SERVER['REQUEST_URI'], 1, 5) == 'admin')
    {
      if ($this->isDraft()) return 'Draft';
      else if ($this->isClosed()) return 'Closed';
      else if ($this->isFilled()) return 'Filled';
      else if ($this->isInterviewing()) return 'Interviewing';
      else if ($this->isOpen()) return 'Open';
    }
    else
    {
      $now = date('Y-m-d H:i:s');
      if( $this->isFilled() )
      {
        $diff = diffToString(diff($now, $this->lastAssignment()->start_date));
        return ($diffOnly)?$diff:'Filled '.$diff;
      }
      elseif( $this->isOpen() )
      {
        $diff = diffToString(diff($now, $this->publish_date));
        return ($diffOnly)?$diff:'Published '.$diff;
      }
      elseif ( $this->isAwaitingModeration() )
      {
        return 'Awaiting moderator confirmation';
      }
      elseif( $this->isClosed() )
      {
        $diff = diffToString(diff($now, $this->close_date));
        return ($diffOnly)?$diff:'Closed '.$diff;
      }
      elseif( $this->isDraft())
        return 'Draft posting. Not published';
      elseif ( $this->isAwaitingEmail() )
      {
        return 'Awaiting <a href="" class="confirm-email">email confirmation</a>';
      }
      elseif ( $this->isAwaitingConfirmation() )
      {
        return '<a href="' . site_url('freelance/jobs/edit/' . $this->id ) . '">Ready to publish?</a>';
      }
      else
      {
        return '';
      }
    }
  }

  public function numberOfInterviews()
  {
    return $this->db->select('count(fr_candidates.id) as num')->from('fr_candidates')->where('fr_candidates.status = 2 and fr_candidates.job_id = '.$this->id)->get()->row()->num;
  }

  /** Closes the job, updates the job status to 'closed' and sets the close date. */
  public function close()
  {
    $this->status = self::$_STATUS['closed'];
    $this->close_date = date('Y-m-d H:i:s');
    $this->save();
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
   * Updates the job status to 'open' from 'awaitingModeration'
   */
  public function mod_approve()
  {
    $this->approved = 1;
    $this->save();
    return true;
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
      return 'Fixed price - $'.number_format($this->budget, 2).' USD. Estimated end date: '.format($this->estimated_end_date, 'M j, Y');
    }
    elseif( $this->isHourly() )
    {
      return 'Hourly - '.$this->duration().', '.$this->workload();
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

  /**
   * Returns a string indicating the duration of the job.
   * The model may have 1, 2, 3, 4, 5 as possible duration values.
   * Calling the function with any other duration value will return an 'Undefined index' error.
   *
   * @return string|error
   */
  public function duration()
  {
    return self:: $_DURATIONS[$this->duration];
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
    return self:: $_WORK_LOADS[$this->workload];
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
   * Returns 'true' if a candidate has been hired for the job.
   *
   * @return boolean
   */
  public function isFilled()
  {

    $index = '_is_filled_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $this->$index = $this->db->where('job_id = '.$this->id)->where('(reason_id != 4 OR reason_id IS null)')->get('fr_assignments')->num_rows() > 0;
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;

  }

  /**
   * Returns 'true' if a the job posting is currently interviewing.
   *
   * @return boolean
   */
  public function isInterviewing()
  {
    return $this->db->select('count(fr_candidates.id) as num')->from('fr_candidates')->where('fr_candidates.status = 2 and fr_candidates.job_id = '.$this->id)->get()->row()->num > 0;
  }

  /**
   * Returns 'true' if a the job posting is still open (no candidates hired).
   *
   * @return boolean
   */
  public function isOpen()
  {
    return ( $this->status == self::$_STATUS['open'] );
  }

  /**
   * Returns 'true' if a the job posting was closed without hiring a candidate.
   *
   * @return boolean
   */
  public function isClosed()
  {
    return ($this->status == self::$_STATUS['closed']);
  }

  /**
   * Returns 'true' if a the job has been published.
   *
   * @return boolean
   */
  public function isDraft()
  {
    return ( $this->status == self::$_STATUS['draft'] );
  }

  /**
   * Returns 'true' if a the job is pending confirmation of the owner's email.
   *
   * @return boolean
   */
  public function isAwaitingEmail()
  {
    return ( $this->status == self::$_STATUS['awaitingEmail'] && $this->owner()->confirmed == 0 );
  }

  /**
   * Returns 'true' if a job was stopped from publishing because the user's email was not confirmed but now really is confirmed
   *
   * @return boolean
   */
  public function isAwaitingConfirmation()
  {
    return ( $this->status == self::$_STATUS['awaitingEmail'] && $this->owner()->confirmed == 1 );
  }

  /**
   * Returns 'true' if a the job has not been approved by the moderators.
   *
   * @return boolean
   */
  public function isAwaitingModeration()
  {
    return ( $this->approved == 0 );
  }

  /**
   * Returns the file corresponding to the job. @todo unverified
   *
   * @return $this->_files @todo unverified
   */
  public function file()
  {
    $index = '_file_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $result = $this->db->where( array('job_id'=>$this->id) )->get('fr_jobs_files');
      $this->$index = $result->result();
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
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

  /*
   APPLICATIONS & ASSIGNMENTS
   */

  /**
   * Returns the a candidate of this job with $candidate_id.
   *
   * @param integer $candidate_id
   *
   * @return array : stdClass (fr_candidates JOIN users)
   */
  public function candidate($candidate_id)
  {
    $index = '_candidate_'.$this->id.'_'.$candidate_id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $name = $index.'_model';
      $CI = &get_instance();
      $CI->load->model('candidate', $name, true);
      $this->_custom_vars[$index] = true;
      $this->$index = $this->db->from('fr_candidates')->join('users', 'users.id = fr_candidates.provider_id')->where('fr_candidates.job_id = '.$this->id.' AND fr_candidates.provider_id = '.$candidate_id)->get()->row();
      $this->$index = $CI->$name->load($this->$index);
    }
    return $this->$index;
  }

  /**
   * Returns the a status code of the user's application for this job
   *
   * $param integer|object $user
   *
   * @return integer
   */
  public function applicationStatus($user)
  {
    if (is_object($user)) $user_id = $user->id; else $user_id = $user;
    $index = '_app_status_'.$this->id.'_'.$user_id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $name = $index.'_model';
      $CI = &get_instance();
      $CI->load->model('candidate', $name, true);
      $CI->$name->read($user_id, $this->id);
      $this->_custom_vars[$index] = $CI->$name->status;
    }
    return $this->_custom_vars[$index];
  }

  /** @todo
   *
   * @return @todo
   */
  public function lastAssignment()
  {
    $index = 'last_assignment_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $name = $index.'_model';
      $CI = &get_instance();
      $CI->load->model('assignment', $name, true);
      $this->_custom_vars[$index] = true;
      $this->$index = $this->db->from('fr_assignments')->where('fr_assignments.job_id = '.$this->id)->order_by('fr_assignments.start_date', 'DESC')->get()->row();
      $this->$index = $CI->$name->load($this->$index);
    }
    return $this->$index;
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
   * Sets the filter options, checkboxes and names for categories or subcategories, using $filter and $params.
   *
   * @param array $filter : one of the entries of the static $_FILTERS arrays in this class' variables
   * @param array $params : set when filtering subcategories; it is set to the category id
   *
   * @return array : stdClass (categories OR subcategories)
   */
  public static function filterOptions($filter, $params = null)
  {
    if( isset($filter['options']) )
    {
      return $filter['options'];
    }
    else
    {
      $ci = &get_instance();
      switch( strtolower( $filter['name'] ) )
      {
        case 'categories':
          $ci->load->model('category');
          return $ci->db->order_by('name', 'asc')->where( array('type'=>category::$_TYPES['category'], 'fr_ready'=>1) )->get('categories')->result_array();
          break;
        case 'subcategories':
          if( isset($params) )
          {
            return $ci->db->where_in('category_id', $params)->where( array('fr_ready'=>1) )->get('subcategories')->result_array();
          }
          else
          {
            return array();
          }
          break;
      }

      // NEEDS RETURN (unless $filter['name'] can only be categories or subcategories)
    }
  }

  /** @todo
   *
   * @param string $filter_name
   * @param integer $option_id
   *
   * @return @todo
   */
  public static function optionValue($filter_name, $option_id)
  {
    $ci = &get_instance();
    foreach( self::$_FILTERS as $filter )
    {
      if( $filter['name'] == $filter_name )
      {
        foreach( self::filterOptions($filter) as $option )
        {
          if( $option['id'] == $option_id )
          {
            return $option['value'];
          }
        }
      }
    }
    return false;
  }

  /**
   * Checks $query for illegal search syntax, strips off illegal syntax and return.
   *
   * @param string $query
   *
   * @return string $result
   */
  public function strip_query($query)
  {
    $result = '';
    $keywords = explode(' ', $query);
    foreach ($keywords as $keyword)
    {
      $i = 0; // wildcard conflict resolution
      while ($keyword[$i] == '*' || $keyword[$i] == '?')
      {
        // removing leading wildcards
        $keyword = substr($keyword, $i+1);
      }

      $keyword_filter = str_replace('?', '', $keyword); // removing all wildcard characters
      $keyword_filter = str_replace('*', '', $keyword_filter);
      $keyword_filter = str_replace('~', '', $keyword_filter);

      if (strlen($keyword_filter) < 3)
      {
        // if less than 3 non-wildcard characters, cannot use wildcard
        $keyword = $keyword_filter;
      }
      else
      {
        // $keyword .= '~'; // attach one in case there are no wildcards
        for ($i=0;$i<strlen($keyword);$i++)
        {
          if ($keyword[$i] == '?' || $keyword[$i] == '*')
          {
            str_replace('~', '', $keyword);
          }
        }
      }
      $result .= ' '.$keyword;
    }
    return $result;
  }

  /**
   * Returns the number of jobs found using Zend Lucene Search.
   *
   * @param string $keyword
   * @param {mixed} $category_id
   *
   * @return integer
   */
  public function zend_numberOfJobs($keyword = null, $category_id = null)
  {
    // return count( $this->zend_jobs($keyword, $category_id) );
  }

  /**
   * Searches for jobs using Zend Lucene Search. note: unfinished; commented out for now
   *
   * @param string $keyword
   * @param {mixed} $category_id
   * @param integer $page
   *
   * @return array : stdClass (fr_jobs)
   */
  public function zend_jobs($keyword = null, $category_id = null, $page = null)
  {
    // $this->load->library('zend');
    // $this->zend->load('Zend/Search/Lucene');
    // $this->indexPath = APPPATH.'search/index';
    // $index = Zend_Search_Lucene::open($this->indexPath.'/fr_jobs');
    //
    // $query = '';
    //
    // if( !isNull($keyword) && is_string($keyword) && strlen($keyword) ) { // filter by keyword
    // $keyword = $this->strip_query($keyword); // query conflict resolution
    // $query .= "(title:".$keyword." OR description:".$keyword." OR skills:".$keyword.") ";
    // }
    // if ( sizeof($category_id) ) {
    // if (is_array($category_id)) { // filtering by subcategory
    // $query .= "(";
    // foreach($category_id as $subcategory_id) {
    // $query .= "subcategory_id:".$subcategory_id." OR ";
    // }
    // $query = substr($query, 0, -4); // getting rid of the OR at the end
    // $query .= ") ";
    // } else // filtering by category
    // $query .= " category_id:".$category_id." ";
    // }
    // if (strlen($query)<1) { // return all (done via the categories id)
    // $categories = $this->db->from('categories')->select_max('id')->get()->result_array();
    // for ($i=1; $i<=$categories[0]['id']; $i++) {
    // $query .= "AND (category_id:".$i.") ";
    // }
    // }
    // $jobs = array();
    // $result = $index->find($query);
    //
    // foreach ($result as $i => $item) { // converting from zend queryhit object to std object
    // $jobs[$i] = new stdClass();
    // $doc = $item->getDocument();
    // foreach($doc->getFieldNames() as $field){
    // if (!strcmp($field, 'job_id')) // resolving index id; the actual fr_jobs.id is stored as job_id
    // $jobs[$i]->{'id'} = $item->{$field};
    // else if (strcmp($field, 'id'))
    // $jobs[$i]->{$field} = $item->{$field};
    // }
    // }
    // if( is_numeric($page) ) { // pagination
    // for ($i = ( ($page - 1) * 20 ); $i < ( ($page - 1) * 20 ) + 20; $i++) {
    // if (count($jobs) > $i)
    // $limited_jobs[] = $jobs[$i];
    // }
    // if (count($jobs) > 0)
    // return $limited_jobs;
    // }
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

    if (!$this->approved)
    {
      return SystemProject::$_GLOBAL_STATUS['draft'];
    }

    switch ((int)$this->status)
    {
      case self::$_STATUS['open'] : return SystemProject::$_GLOBAL_STATUS['open'];
      case self::$_STATUS['closed'] : return SystemProject::$_GLOBAL_STATUS['close'];
      case self::$_STATUS['draft'] : return SystemProject::$_GLOBAL_STATUS['draft'];
      case self::$_STATUS['filled'] : return SystemProject::$_GLOBAL_STATUS['open'];
      case self::$_STATUS['awaitingCompany'] : return SystemProject::$_GLOBAL_STATUS['draft'];
      case self::$_STATUS['awaitingEmail'] : return SystemProject::$_GLOBAL_STATUS['open'];
      default: return SystemProject::$_GLOBAL_STATUS['unset'];
    }

  }

  /**
   * See superclass documentation.
   *
   * @return date
   */
  public function project_get_date()
  {
    if ($this->close_date)
    {
      return $this->close_date;
    }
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
      $this->session->set_validationmsg('File cannot exceed max length of 50');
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
?>
>>>>>>> e2412faab4a07226ec466aec01567657e52c5e7e
