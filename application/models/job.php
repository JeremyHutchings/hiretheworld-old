<?
/**
 * the job model
 *
 * This class manages the table for fr_jobs.
 *
 * @package application
 * @subpackage models
 */
class Job extends BaseModel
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
  static $_DURATIONS = array(1=>'Less than 1 week',2=>'Less than 1 month',3=>'1 to 3 months',4=>'3 to 6 months',5=>'More than 6 months');
  /** @var static array */
  static $_WORK_LOADS = array(1=>'Less than 10 hours a week',2=>'10 to 30 hours a week',3=>'More than 30 hours a week');
  /** @var static array */
  static $_STATUS = array('open'=>1,'closed'=>2,'draft'=>3,'filled'=>4,'awaitingCompany'=>5,'awaitingEmail'=>6,'awaitingModeration'=>7);

  // All the select filters applicable to this model
  /** @var static array */
  static $_FILTERS = array(
    array(
      'name'    => 'categories',
      "type"    => "checkbox",
      "label"   => "Categories",
      "all"     => "All Categories",
      'multiple'=> 'false'
    ),
    array(
      'name'    => 'subcategories',
      "type"    => "checkbox",
      "label"   => "Subcategories",
      "all"     => "All Subcategories",
      'parent'  => 'categories',
      'multiple'=> 'true'
    )
  );

  /** fr_job constructor */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'fr_jobs';
  }

  /**
   * prepares an application status for the filter
   *
   * @param {mixed} $status null by default
   * @return {integer}
   */
  protected function filterStatus($status)
  {
    if( isset( $status ) and ($status != 'all') )
    {
      if ($status == 'applicable') return 'status in ('.self::$_STATUS['open'].','.self::$_STATUS['filled'].')';
      elseif ($status == 'open') return 'status in ('.self::$_STATUS['open'].','.self::$_STATUS['awaitingEmail'].','.self::$_STATUS['awaitingModeration'].')';
      elseif (!is_numeric($status)) $status = self::$_STATUS[$status];
      if (is_numeric($status)) return 'status = '.$status;
    }
    return '';
  }
  
  /**
   * Returns a list of all jobs owhed by a given user and (optional) having a given status
   *
   * @param {mixed} $owner : Jobs' owner user object or jobs' owner id
   * @param {mixed} $status : Job status to filter a list (could be a numeric ID or a string status alias)
   *
   * @return {array} : a list of jobs satisfying giving filters
   */
  public function all($owner, $status)
  {
    if (is_object($owner))
    {
      if( $owner->exists() )
      {
        $this->db->where( 'owner_id = '.$owner->id);
      }
      else
      {
        return array();
      }
    }
    else
    {
      $this->db->where( 'owner_id = '.$owner);
    }

    $this->db->order_by('publish_date','DESC');

    $where = $this->filterStatus($status);
    if ($where)
    {
      $this->db->where($where);
    }

    return $this->db->from($this->_table)->get()->result();
  }

  /**
   * Returns a list of exclusions to open jobs (including filled jobs that are not closed) owned by a given user
   *
   * this is used to prevent an employer from inviting a candidate who
   * has applied already, is being interviewed with the employer, has been invited already,
   * (has accepted,) has withdrawn, has been hired,
   * has not accepted a hiring offer from the employer yet, or has not completed registration yet
   *
   * @param {mixed} $owner : Jobs' owner user object or jobs' owner id
   *
   * @return {array} : a list of jobs => array(provider_id) satisfying given filters
   */
  public function open_restricted($owner)
  {
    if (is_object($owner))
    {
      if( $owner->exists() )
      {
        $this->db->where( 'owner_id = '.$owner->id);
      }
      else
      {
        return array();
      }
    }
    else
    {
      $this->db->where( 'owner_id = '.$owner);
    }

    $xlist = $this->db
      ->select('fr_candidates.job_id, fr_candidates.provider_id')
      ->from($this->_table)->join('fr_candidates', 'fr_candidates.job_id = fr_jobs.id')
      ->where('(fr_jobs.status = 1 AND (fr_candidates.status <> 3)) OR (fr_jobs.status = 4 AND (fr_candidates.status <> 3))')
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
   * Returns the fr_jobs table, filtered by $condition if set.
   *
   * @param string $condition
   *
   * @return array : stdClass (fr_jobs)
   */
  public function get( $condition = NULL )
  {
    if( isset($condition) )
    {
      $this->db->where( $condition );
    }

    return $this->db->select($this->_table.'.*')->from($this->_table)
      ->join('subcategories','subcategories.id = fr_jobs.subcategory_id')
      ->join('categories','categories.id = subcategories.category_id')
      ->join('fr_jobs_skills','fr_jobs_skills.job_id=fr_jobs.id','left')
      ->join('skills','skills.id=fr_jobs_skills.skill_id','left')
      ->group_by('fr_jobs.id')->get()->result();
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
      $CI->load->model('skill','skill',true);
      $skills = explode(',',$skills);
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
          $this->db->delete('fr_jobs_skills',array('job_id'=>$this->id,'skill_id'=>$CI->skill->id));
          $this->db->insert('fr_jobs_skills',array('job_id'=>$this->id,'skill_id'=>$CI->skill->id));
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

    if( $this->s3->putObject($file_data['file_name'],$contents, self::$_FILE_BUCKET, 'authenticated-read', $file_data['file_type'], NULL, true) )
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
    if( $this->s3->deleteObject($this->file,self::$_FILE_BUCKET) )
    {
      $this->file = '(NULL)';
      $this->save();
    }
  }

  /**
   * Returns the owner of the job.
   *
   * @return fr_user object
   */
  public function owner()
  {
    $index = '_owner_'.$this->owner_id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $name = $index.'_model';
      $CI = & get_instance();
      $CI->load->model('fr_user',$name,true);
      $CI->$name->read($this->owner_id);
      $this->_custom_vars[$index] = true;
      $this->$index = $CI->$name;
    }
    return $this->$index;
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
      $ci->load->model('candidate','candidate',true);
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
      $ci->load->model('candidate','candidate',true);
      $this->_custom_vars[$index] = $ci->candidate->countForJob($this->id, $status);
    }
    return $this->_custom_vars[$index];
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
    else
      return 'Public';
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
    $now = date('Y-m-d H:i:s');
    if( $this->isFilled() )
    {
      $diff = diffToString(diff($now,$this->lastAssignment()->start_date));
      return ($diffOnly)?$diff:'Filled '.$diff;
    }
    elseif( $this->isOpen() )
    {
      $diff = diffToString(diff($now,$this->publish_date));
      return ($diffOnly)?$diff:'Published '.$diff;
    }
    elseif( $this->isClosed() )
    {
      $diff = diffToString(diff($now,$this->close_date));
      return ($diffOnly)?$diff:'Closed '.$diff;
    }
    elseif( $this->isDraft())
      return 'Draft posting. Not published';
    elseif ( $this->isAwaitingEmail() )
    {
      return 'Awaiting <a href="" class="confirm-email">email confirmation</a>';
    }
    else
    {
      return '';
    }
  }

  /**
   * sets a new status for the job
   */
  public function setStatus($id, $status)
  {
    if (!is_numeric($status)) $status = self::$_STATUS[$status];
    $this->db->update($this->_table, array('status'=>$status));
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
      return 'Fixed price - $'.number_format($this->budget,2).' USD. Estimated end date: '.format($this->estimated_end_date,'M j, Y');
    }
    elseif( $this->isHourly() )
    {
      return 'Hourly - '.$this->duration().', '.$this->workload();
    }
  }

  /**
   * Returns a subcategory object matching the job.
   *
   * @return Subcategory object @todo verify
   */
  public function subcategory()
  {
    $index = 'subcategory_'.$this->subcategory_id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $name = $index.'_model';
      $CI = & get_instance();
      $CI->load->model('subcategory',$name,true);
      $CI->$name->read($this->subcategory_id);
      $this->_custom_vars[$index] = true;
      $this->$index = $CI->$name;
    }
    return $this->$index;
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
   * Checks English level requirements for this job.
   * Returns 'true' if the job requires $level level of English skills.
   * For jobs being created returns '1' when $level == job::$_ENGLISH_REQ_DEFAULT
   *
   * @param integer $level
   *
   * @return boolean
   */
  public function requiresEnglish($level)
  {
    $CI = & get_instance();
    $CI->load->model('htw_user','user',true);
    return ($this->english_req == $level) or (!$this->english_req and $level==htw_user::$_ENGLISH_LEVEL['default']);
  }

  /**
   * Returns 'true' if a candidate has been hired for the job.
   *
   * @return boolean
   */
  public function isFilled()
  {
    if( !isset($this->_custom_vars['_isFilled']) )
    {
      $this->_isFilled = $this->db->where('job_id = '.$this->id)->where('(reason_id != 4 OR reason_id IS NULL)')->get('fr_assignments')->num_rows() > 0;
      $this->_custom_vars['_isFilled'] = true;
    }
    return $this->_isFilled;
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
    return ( $this->status == self::$_STATUS['awaitingEmail'] );
  }

  /**
   * Returns 'true' if a the job is an assignment.
   *
   * @return boolean
   */
  public function isAssignment()
  {
    if( !isset($this->_custom_vars['_isAssignment']) )
    {
      $this->_isAssignment =  $this->isFilled();
      $this->_custom_vars['_isAssignment'] = true;
    }
    return $this->_isAssignment;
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
   * Returns the file corresponding to the job. @todo unverified
   *
   * @return $this->_files @todo unverified
   */
  public function file()
  {
    if( !isset($this->_custom_vars['_file']) )
    {
      $result = $this->db->where( array('job_id'=>$this->id) )->get('fr_jobs_files');
      $this->_custom_vars['_files'] = true;
      $this->_files =  $result->result();
    }
    return $this->_files;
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
      $CI->load->model('candidate',$name,true);
      $this->_custom_vars[$index] = true;
      $this->$index =  $this->db->from('fr_candidates')->join('users','users.id = fr_candidates.provider_id')->where('fr_candidates.job_id = '.$this->id.' AND fr_candidates.provider_id = '.$candidate_id)->get()->row();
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
      $CI->load->model('candidate',$name,true);
      $CI->$name->read($user_id,$this->id);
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
      $CI->load->model('assignment',$name,true);
      $this->_custom_vars[$index] = true;
      $this->$index =  $this->db->from('fr_assignments')->where('fr_assignments.job_id = '.$this->id)->order_by('fr_assignments.start_date','DESC')->get()->row();
      $this->$index = $CI->$name->load($this->$index);
    }
    return $this->$index;
  }

  /**
   * Returns assignments for $user, filtered by $status if $status is set. @todo deprecated?
   *
   * @param user object $user : job owner's user object
   * @param string $status
   *
   * @return array : stdClass (fr_assignments JOIN fr_jobs)
   */
  // public function assignments($user,$status=NULL)
  // {
    // $index = 'assignments_'.$this->id.'_'.$user->id.'_'.$status;
    // if( !isset($this->_custom_vars[$index]) )
    // {
      // if( $user->isClient() )
      // {
        // $this->db->where('fr_jobs.owner_id = '.$user->id);
      // }
      // elseif( $user->isProvider() )
      // {
        // $this->db->where('fr_assignments.provider_id = '.$user->id);
      // }
      // if( $status == 'active' )
      // {
        // $this->db->where('fr_assignments.start_date IS NOT NULL AND fr_assignments.end_date IS NULL');
      // }
      // elseif( $status == 'ended' )
      // {
        // $this->db->where('fr_assignments.start_date IS NOT NULL and fr_assignments.end_date IS NOT NULL');
      // }

      // $this->$index = $this->db->select('fr_assignments.*')->from('fr_assignments')->join('fr_jobs','fr_jobs.id = fr_assignments.job_id')->where('job_id = '.$this->id)->order_by('end_date ASC, start_date DESC')->group_by('fr_assignments.id')->get()->result();
      // $this->_custom_vars[$index] = true;
    // }
    // return $this->$index;
  // }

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
        $this->_skills = $this->db->from('skills')->join('fr_jobs_skills','fr_jobs_skills.skill_id = skills.id')->where('fr_jobs_skills.job_id = '.$this->id)->get()->result();
      else
        $this->_skills = array();
    }
    return $this->_skills;
  }

  /** Closes the job, updates the job status to 'closed' and sets the close date. */
  public function close()
  {
    $this->status = self::$_STATUS['closed'];
    $this->close_date = date('Y-m-d H:i:s');
    $this->save();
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
    $CI->load->model('rating','rating',true);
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

  /*
   SEARCH AND FILTERING
   */

  /**
   * Searches for jobs using LIKE operators.
   *
   * @param string $condition
   * @param integer $page
   *
   * @return array : stdClass (fr_jobs)
   */
  public function jobs($condition,$page = NULL)
  {
    $index = '_jobs_'.$condition.'_'.$page;

    if( !isset($this->_custom_vars[$index]) )
    {
      if( is_numeric($page) )
        $this->db->limit( 20,($page - 1) * 20);
      $this->db->where('fr_jobs.status = '.self::$_STATUS['open']);
      $this->db->where('fr_jobs.private = 0 ');
      if( !isNull($condition) )
        $this->db->where($condition,'',false);
      $this->$index =
        $this->db->select('fr_jobs.*')
        ->join('fr_jobs_skills','fr_jobs_skills.job_id = fr_jobs.id','left')
        ->join('subcategories','subcategories.id=fr_jobs.subcategory_id')
        ->join('categories','categories.id=subcategories.category_id')
        ->join('skills','skills.id=fr_jobs_skills.skill_id','left')
        ->group_by('fr_jobs.id')->get('fr_jobs')->result();
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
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
      $this->db->group_by('fr_jobs.publish_date DESC');
      $this->$index = $this->db->select('fr_jobs.id, fr_jobs.title')->get('fr_jobs')->result();
      $this->_custom_vars[$index] = true;
      foreach($this->$index as $job)
      {
        if (strlen($job->title)>25)
        {
          $job->title = substr($job->title,0,25);
          $job->title .= '...';
        }
      }
    }
    return $this->$index;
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
   * Searches for jobs using Zend Lucene Search. note: unfinished; commented out for now
   *
   * @param string $keyword
   * @param {mixed} $category_id
   * @param integer $page
   *
   * @return array : stdClass (fr_jobs)
   */
  public function zend_jobs($keyword = NULL,$category_id = NULL,$page = NULL)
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
   * Returns the number of jobs found using Zend Lucene Search.
   *
   * @param string $keyword
   * @param {mixed} $category_id
   *
   * @return integer
   */
  public function zend_numberOfJobs($keyword = NULL,$category_id = NULL)
  {
    // return count( $this->zend_jobs($keyword,$category_id) );
  }

  /**
   * Returns the number of jobs found using LIKE operators.
   *
   * @param string $condition
   * @param integer $page
   *
   * @return integer
   */
  public function numberOfJobs($condition)
  {
    $index = '_number_of_jobs_'.$condition;
    if( !isset($this->_custom_vars[$index]) )
    {
      $this->db->where('fr_jobs.status = '.self::$_STATUS['open']);
      $this->db->where('fr_jobs.private = 0 ');
      if( !isNull($condition) )
      {
        $this->db->where($condition,'',false);
      }

      $this->$index=
        $this->db->select('count(distinct fr_jobs.id) as num')
        ->join('fr_jobs_skills','fr_jobs_skills.job_id = fr_jobs.id','left')
        ->join('subcategories','subcategories.id=fr_jobs.subcategory_id')
        ->join('categories','categories.id=subcategories.category_id')
        ->join('skills','skills.id=fr_jobs_skills.skill_id','left')
        ->get('fr_jobs')->row()->num;
      $this->_custom_vars[$index] = true;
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
    $CI->load->model('assignment',$name,true);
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
  public static function filterOptions($filter,$params = NULL)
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
          return $ci->db->order_by('name','asc')->where( array('type'=>category::$_TYPES['category'],'fr_ready'=>1) )->get('categories')->result_array();
          break;
        case 'subcategories':
          if( isset($params) )
          {
            return $ci->db->where_in('category_id',$params)->where( array('fr_ready'=>1) )->get('subcategories')->result_array();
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
  public static function optionValue($filter_name,$option_id)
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

}
=======
<?
/**
 * the job model
 *
 * This class manages the table for fr_jobs.
 *
 * @package application
 * @subpackage models
 */
class Job extends BaseModel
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
  static $_DURATIONS = array(1=>'Less than 1 week',2=>'Less than 1 month',3=>'1 to 3 months',4=>'3 to 6 months',5=>'More than 6 months');
  /** @var static array */
  static $_WORK_LOADS = array(1=>'Less than 10 hours a week',2=>'10 to 30 hours a week',3=>'More than 30 hours a week');
  /** @var static array */
  static $_STATUS = array('open'=>1,'closed'=>2,'draft'=>3,'filled'=>4,'awaitingCompany'=>5,'awaitingEmail'=>6,'awaitingModeration'=>7);

  // All the select filters applicable to this model
  /** @var static array */
  static $_FILTERS = array(
    array(
      'name'    => 'categories',
      "type"    => "checkbox",
      "label"   => "Categories",
      "all"     => "All Categories",
      'multiple'=> 'false'
    ),
    array(
      'name'    => 'subcategories',
      "type"    => "checkbox",
      "label"   => "Subcategories",
      "all"     => "All Subcategories",
      'parent'  => 'categories',
      'multiple'=> 'true'
    )
  );

  /** fr_job constructor */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'fr_jobs';
  }

  /**
   * prepares an application status for the filter
   *
   * @param {mixed} $status null by default
   * @return {integer}
   */
  protected function filterStatus($status)
  {
    if( isset( $status ) and ($status != 'all') )
    {
      if ($status == 'applicable') return 'status in ('.self::$_STATUS['open'].','.self::$_STATUS['filled'].')';
      elseif ($status == 'open') return 'status in ('.self::$_STATUS['open'].','.self::$_STATUS['awaitingEmail'].','.self::$_STATUS['awaitingModeration'].')';
      elseif (!is_numeric($status)) $status = self::$_STATUS[$status];
      if (is_numeric($status)) return 'status = '.$status;
    }
    return '';
  }
  
  /**
   * Returns a list of all jobs owhed by a given user and (optional) having a given status
   *
   * @param {mixed} $owner : Jobs' owner user object or jobs' owner id
   * @param {mixed} $status : Job status to filter a list (could be a numeric ID or a string status alias)
   *
   * @return {array} : a list of jobs satisfying giving filters
   */
  public function all($owner, $status)
  {
    if (is_object($owner)) $ownerId = $owner->id;
    else $ownerId = $owner;

    if ($ownerId) $this->db->where( 'owner_id = '.$ownerId);

    $this->db->order_by('publish_date','DESC');

    $where = $this->filterStatus($status);
    if ($where)
    {
      $this->db->where($where);
    }

    return $this->db->from($this->_table)->get()->result();
  }

  /**
   * Returns a list of exclusions to open jobs (including filled jobs that are not closed) owned by a given user
   *
   * this is used to prevent an employer from inviting a candidate who
   * has applied already, is being interviewed with the employer, has been invited already,
   * (has accepted,) has withdrawn, has been hired,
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

    if ($ownerId) $this->db->where( 'owner_id = '.$ownerId);

    $xlist = $this->db
      ->select('fr_candidates.job_id, fr_candidates.provider_id')
      ->from($this->_table)->join('fr_candidates', 'fr_candidates.job_id = fr_jobs.id')
      ->where('(fr_jobs.status = 1 AND (fr_candidates.status <> 3)) OR (fr_jobs.status = 4 AND (fr_candidates.status <> 3))')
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
   * Returns the fr_jobs table, filtered by $condition if set.
   *
   * @param string $condition
   *
   * @return array : stdClass (fr_jobs)
   */
  public function get( $condition = NULL )
  {
    if( isset($condition) )
    {
      $this->db->where( $condition );
    }

    return $this->db->select($this->_table.'.*')->from($this->_table)
      ->join('subcategories','subcategories.id = fr_jobs.subcategory_id')
      ->join('categories','categories.id = subcategories.category_id')
      ->join('fr_jobs_skills','fr_jobs_skills.job_id=fr_jobs.id','left')
      ->join('skills','skills.id=fr_jobs_skills.skill_id','left')
      ->group_by('fr_jobs.id')->get()->result();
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
      $CI->load->model('skill','skill',true);
      $skills = explode(',',$skills);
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
          $this->db->delete('fr_jobs_skills',array('job_id'=>$this->id,'skill_id'=>$CI->skill->id));
          $this->db->insert('fr_jobs_skills',array('job_id'=>$this->id,'skill_id'=>$CI->skill->id));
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

    if( $this->s3->putObject($file_data['file_name'],$contents, self::$_FILE_BUCKET, 'authenticated-read', $file_data['file_type'], NULL, true) )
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
    if( $this->s3->deleteObject($this->file,self::$_FILE_BUCKET) )
    {
      $this->file = '(NULL)';
      $this->save();
    }
  }

  /**
   * Returns the owner of the job.
   *
   * @return fr_user object
   */
  public function owner()
  {
    $index = '_owner_'.$this->owner_id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $name = $index.'_model';
      $CI = & get_instance();
      $CI->load->model('fr_user',$name,true);
      $CI->$name->read($this->owner_id);
      $this->_custom_vars[$index] = true;
      $this->$index = $CI->$name;
    }
    return $this->$index;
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
      $ci->load->model('candidate','candidate',true);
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
      $ci->load->model('candidate','candidate',true);
      $this->_custom_vars[$index] = $ci->candidate->countForJob($this->id, $status);
    }
    return $this->_custom_vars[$index];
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
    else
      return 'Public';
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
    $now = date('Y-m-d H:i:s');
    if( $this->isFilled() )
    {
      $diff = diffToString(diff($now,$this->lastAssignment()->start_date));
      return ($diffOnly)?$diff:'Filled '.$diff;
    }
    elseif( $this->isOpen() )
    {
      $diff = diffToString(diff($now,$this->publish_date));
      return ($diffOnly)?$diff:'Published '.$diff;
    }
    elseif( $this->isClosed() )
    {
      $diff = diffToString(diff($now,$this->close_date));
      return ($diffOnly)?$diff:'Closed '.$diff;
    }
    elseif( $this->isDraft())
      return 'Draft posting. Not published';
    elseif ( $this->isAwaitingEmail() )
    {
      return 'Awaiting <a href="" class="confirm-email">email confirmation</a>';
    }
    else
    {
      return '';
    }
  }

  /**
   * sets a new status for the job
   */
  public function setStatus($id, $status)
  {
    if (!is_numeric($status)) $status = self::$_STATUS[$status];
    $this->db->update($this->_table, array('status'=>$status));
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
      return 'Fixed price - $'.number_format($this->budget,2).' USD. Estimated end date: '.format($this->estimated_end_date,'M j, Y');
    }
    elseif( $this->isHourly() )
    {
      return 'Hourly - '.$this->duration().', '.$this->workload();
    }
  }

  /**
   * Returns a subcategory object matching the job.
   *
   * @return Subcategory object @todo verify
   */
  public function subcategory()
  {
    $index = 'subcategory_'.$this->subcategory_id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $name = $index.'_model';
      $CI = & get_instance();
      $CI->load->model('subcategory',$name,true);
      $CI->$name->read($this->subcategory_id);
      $this->_custom_vars[$index] = true;
      $this->$index = $CI->$name;
    }
    return $this->$index;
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
   * Checks English level requirements for this job.
   * Returns 'true' if the job requires $level level of English skills.
   * For jobs being created returns '1' when $level == job::$_ENGLISH_REQ_DEFAULT
   *
   * @param integer $level
   *
   * @return boolean
   */
  public function requiresEnglish($level)
  {
    $CI = & get_instance();
    $CI->load->model('htw_user','user',true);
    return ($this->english_req == $level) or (!$this->english_req and $level==htw_user::$_ENGLISH_LEVEL['default']);
  }

  /**
   * Returns 'true' if a candidate has been hired for the job.
   *
   * @return boolean
   */
  public function isFilled()
  {
    if( !isset($this->_custom_vars['_isFilled']) )
    {
      $this->_isFilled = $this->db->where('job_id = '.$this->id)->where('(reason_id != 4 OR reason_id IS NULL)')->get('fr_assignments')->num_rows() > 0;
      $this->_custom_vars['_isFilled'] = true;
    }
    return $this->_isFilled;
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
    return ( $this->status == self::$_STATUS['awaitingEmail'] );
  }

  /**
   * Returns 'true' if a the job is an assignment.
   *
   * @return boolean
   */
  public function isAssignment()
  {
    if( !isset($this->_custom_vars['_isAssignment']) )
    {
      $this->_isAssignment =  $this->isFilled();
      $this->_custom_vars['_isAssignment'] = true;
    }
    return $this->_isAssignment;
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
   * Returns the file corresponding to the job. @todo unverified
   *
   * @return $this->_files @todo unverified
   */
  public function file()
  {
    if( !isset($this->_custom_vars['_file']) )
    {
      $result = $this->db->where( array('job_id'=>$this->id) )->get('fr_jobs_files');
      $this->_custom_vars['_files'] = true;
      $this->_files =  $result->result();
    }
    return $this->_files;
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
      $CI->load->model('candidate',$name,true);
      $this->_custom_vars[$index] = true;
      $this->$index =  $this->db->from('fr_candidates')->join('users','users.id = fr_candidates.provider_id')->where('fr_candidates.job_id = '.$this->id.' AND fr_candidates.provider_id = '.$candidate_id)->get()->row();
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
      $CI->load->model('candidate',$name,true);
      $CI->$name->read($user_id,$this->id);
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
      $CI->load->model('assignment',$name,true);
      $this->_custom_vars[$index] = true;
      $this->$index =  $this->db->from('fr_assignments')->where('fr_assignments.job_id = '.$this->id)->order_by('fr_assignments.start_date','DESC')->get()->row();
      $this->$index = $CI->$name->load($this->$index);
    }
    return $this->$index;
  }

  /**
   * Returns assignments for $user, filtered by $status if $status is set. @todo deprecated?
   *
   * @param user object $user : job owner's user object
   * @param string $status
   *
   * @return array : stdClass (fr_assignments JOIN fr_jobs)
   */
  // public function assignments($user,$status=NULL)
  // {
    // $index = 'assignments_'.$this->id.'_'.$user->id.'_'.$status;
    // if( !isset($this->_custom_vars[$index]) )
    // {
      // if( $user->isClient() )
      // {
        // $this->db->where('fr_jobs.owner_id = '.$user->id);
      // }
      // elseif( $user->isProvider() )
      // {
        // $this->db->where('fr_assignments.provider_id = '.$user->id);
      // }
      // if( $status == 'active' )
      // {
        // $this->db->where('fr_assignments.start_date IS NOT NULL AND fr_assignments.end_date IS NULL');
      // }
      // elseif( $status == 'ended' )
      // {
        // $this->db->where('fr_assignments.start_date IS NOT NULL and fr_assignments.end_date IS NOT NULL');
      // }

      // $this->$index = $this->db->select('fr_assignments.*')->from('fr_assignments')->join('fr_jobs','fr_jobs.id = fr_assignments.job_id')->where('job_id = '.$this->id)->order_by('end_date ASC, start_date DESC')->group_by('fr_assignments.id')->get()->result();
      // $this->_custom_vars[$index] = true;
    // }
    // return $this->$index;
  // }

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
        $this->_skills = $this->db->from('skills')->join('fr_jobs_skills','fr_jobs_skills.skill_id = skills.id')->where('fr_jobs_skills.job_id = '.$this->id)->get()->result();
      else
        $this->_skills = array();
    }
    return $this->_skills;
  }

  /** Closes the job, updates the job status to 'closed' and sets the close date. */
  public function close()
  {
    $this->status = self::$_STATUS['closed'];
    $this->close_date = date('Y-m-d H:i:s');
    $this->save();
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
    $CI->load->model('rating','rating',true);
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

  /*
   SEARCH AND FILTERING
   */

  /**
   * Searches for jobs using LIKE operators.
   *
   * @param string $condition
   * @param integer $page
   *
   * @return array : stdClass (fr_jobs)
   */
  public function jobs($condition,$page = NULL)
  {
    $index = '_jobs_'.$condition.'_'.$page;

    if( !isset($this->_custom_vars[$index]) )
    {
      if( is_numeric($page) )
        $this->db->limit( 20,($page - 1) * 20);
      $this->db->where('fr_jobs.status = '.self::$_STATUS['open']);
      $this->db->where('fr_jobs.private = 0 ');
      if( !isNull($condition) )
        $this->db->where($condition,'',false);
      $this->$index =
        $this->db->select('fr_jobs.*')
        ->join('fr_jobs_skills','fr_jobs_skills.job_id = fr_jobs.id','left')
        ->join('subcategories','subcategories.id=fr_jobs.subcategory_id')
        ->join('categories','categories.id=subcategories.category_id')
        ->join('skills','skills.id=fr_jobs_skills.skill_id','left')
        ->group_by('fr_jobs.id')->get('fr_jobs')->result();
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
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
      $this->db->group_by('fr_jobs.publish_date DESC');
      $this->$index = $this->db->select('fr_jobs.id, fr_jobs.title')->get('fr_jobs')->result();
      $this->_custom_vars[$index] = true;
      foreach($this->$index as $job)
      {
        if (strlen($job->title)>25)
        {
          $job->title = substr($job->title,0,25);
          $job->title .= '...';
        }
      }
    }
    return $this->$index;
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
   * Searches for jobs using Zend Lucene Search. note: unfinished; commented out for now
   *
   * @param string $keyword
   * @param {mixed} $category_id
   * @param integer $page
   *
   * @return array : stdClass (fr_jobs)
   */
  public function zend_jobs($keyword = NULL,$category_id = NULL,$page = NULL)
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
   * Returns the number of jobs found using Zend Lucene Search.
   *
   * @param string $keyword
   * @param {mixed} $category_id
   *
   * @return integer
   */
  public function zend_numberOfJobs($keyword = NULL,$category_id = NULL)
  {
    // return count( $this->zend_jobs($keyword,$category_id) );
  }

  /**
   * Returns the number of jobs found using LIKE operators.
   *
   * @param string $condition
   * @param integer $page
   *
   * @return integer
   */
  public function numberOfJobs($condition)
  {
    $index = '_number_of_jobs_'.$condition;
    if( !isset($this->_custom_vars[$index]) )
    {
      $this->db->where('fr_jobs.status = '.self::$_STATUS['open']);
      $this->db->where('fr_jobs.private = 0 ');
      if( !isNull($condition) )
      {
        $this->db->where($condition,'',false);
      }

      $this->$index=
        $this->db->select('count(distinct fr_jobs.id) as num')
        ->join('fr_jobs_skills','fr_jobs_skills.job_id = fr_jobs.id','left')
        ->join('subcategories','subcategories.id=fr_jobs.subcategory_id')
        ->join('categories','categories.id=subcategories.category_id')
        ->join('skills','skills.id=fr_jobs_skills.skill_id','left')
        ->get('fr_jobs')->row()->num;
      $this->_custom_vars[$index] = true;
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
    $CI->load->model('assignment',$name,true);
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
  public static function filterOptions($filter,$params = NULL)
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
          return $ci->db->order_by('name','asc')->where( array('type'=>category::$_TYPES['category'],'fr_ready'=>1) )->get('categories')->result_array();
          break;
        case 'subcategories':
          if( isset($params) )
          {
            return $ci->db->where_in('category_id',$params)->where( array('fr_ready'=>1) )->get('subcategories')->result_array();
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
  public static function optionValue($filter_name,$option_id)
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

	public function validate()
	{
	
		// add in validation rules
	
		/*$this->load->library('form_validation');
		$this->form_validation->set_rules('id', 'ID', 'is_natural_no_zero');
		...
		return ( $this->form_validation->run() );*/
		
		return true; // delete when validation rules exists
	}
}
?>