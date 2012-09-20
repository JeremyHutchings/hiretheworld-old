<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the freelance contract/application model
 *
 * This class manages contracts between employers and freelancers
 * from the time the contract is proposed (application) to the comtract's end.
 *
 * Each freelancer can only have one contract per job.
 *
 * @package Freelance
 * @subpackage Contract
 */
class Contract extends BaseModel
{
  /**
   * @var {integer} unique contract id
   * @access public
   */
  public $id;

  /**
   * @var {integer} job id
   * @access public
   */
  public $job_id;

  /**
   * @var {integer} job owner id
   * @access public
   */
  public $employer_id;

  /**
   * @var {integer} freelancer id
   * @access public
   */
  public $provider_id;

  /**
   * @var {integer} id of the latest proposed contract terms.
   * Use this variable to avoid range scans when read contract terms from the database
   * @access public
   */
  public $terms_id;

  /**
   * @var {string} freelancer's cover letter
   * @access public
   */
  public $cover_letter;

  /**
   * @var {datetime} date the application was submitted
   * @access  public
   */
  public $application_date;

  /**
   * @var {string} employer's invitation message
   * @access public
   */
  public $invite_msg;

  /**
   * @var @var {boolean} sets true if the candidate was invited to apply for this job
   * @access public
   */
  public $invited;

  /**
   * @var {string} postion title for this contract
   * @access public
   */
  public $provider_title;

  /**
   * @var {date} last activity date
   * @access public
   */
  public $activity_date;

  /**
   * @var {integer} current contract status
   * @access public
   */
  public $status;

  /**
   * @var {datetime} contract expiry date
   * @access  public
   */
  public $expiry_date;

  /** @var {array} all the possible application statuses */
  static $_STATUS = array(
    'draft'          => 1,  // A draft application visible only for the freelancer
    'queued'         => 2,  // The user has been invited to a job in moderation
    'withdrawn'      => 3,  // An application has been withdrawn before the end of the interview process
    'rejected'       => 4,  // Declined by the employer
    'invited'        => 5,  // Freelancer was invited by the job owner, but hasn't replied yet
    'applied'        => 6,  // An application was submitted or an invitation was accepted by the freelancer
    'interviewing'   => 7,  // An interview process has started.
    'pending'        => 8,  // Job offer was made by the employer (usually after a successful interview)
    'hired'          => 9,  // Job offer was accepted, contract started
    'completed'      => 10, // The contract is completed. A freelancer needs to provide feedback
    'finalized'      => 11,  // Feedback is provided by both sides
    'invitation_declined' => 12, // Freelancer declined the invitation
    'invited_draft' => 13 // The freelancer was invited and created a draft
  );

  static $_LOG_TYPES = array(
    'invitation_accepted'     => 120,   //An invitation has been accepted. Check message text for job id
    'first_application'       => 125,   //This is the freelancer's first applicaton
    'new_candidate'           => 130,   //A new candidate has arrived. Check message text for job id.
    'chat_message'            => 140,   //A chat message has been sent. Check message text for job id and sender user name.
    'job_bid_changed'         => 141,   //A candidate has changed their bid. Check message text for job id.
    'job_offer_sent'          => 150,   //A contract offer has been sent. Check message text for job id.
    'application_declined'    => 151,   //An application has been declined. Check message text for job id.
    'application_restored'    => 152,   //An application has been restored. Check message text for job id.
    'job_offer_declined'      => 161,   //A job offer has been declined. Check message text for job id.
    'file_uploaded'           => 170,   //A new file has been uploaded.
    'counter_offer'           => 180,   //A counter Offer to the latest contract terms has been made
  );

  // API metadata
  // Map model's fields to API request's fields
  public static $_API_FIELDS = array(
    'fr_candidates.id'              => 'id',
    'fr_candidates.job_id'          => 'job_id',
    'fr_candidates.provider_title'  => 'name',
    'fr_candidates.terms_id'        => 'terms_id',
    'fr_contract_terms.interval'    => 'update_interval',
    'fr_contract_terms.project_timeline'    => 'project_timeline',
    'fr_contract_terms.workload'    => 'workload'
  );

  /**
   * calls parent constructor to construct a table named fr_candidates
   */
  public function __construct()
  {
    parent::__construct();
    $this->_table = 'fr_candidates';
  }

  /**
   * prepares an application status for the filter
   *
   * @param {mixed} $status null by default
   *
   * @return {array}
   */
  public static function statusFilter( $status )
  {
    if( $status == 'archive' )
      return array(self::$_STATUS['withdrawn'], self::$_STATUS['rejected']);
    elseif( $status == 'application' )
      return array(self::$_STATUS['withdrawn'], self::$_STATUS['rejected'], self::$_STATUS['applied'], self::$_STATUS['interviewing'], self::$_STATUS['pending'], self::$_STATUS['hired'], self::$_STATUS['completed'], self::$_STATUS['finalized']);
    elseif( $status == 'active' )
      return array(self::$_STATUS['applied'], self::$_STATUS['interviewing'], self::$_STATUS['pending'], self::$_STATUS['hired'], self::$_STATUS['completed'], self::$_STATUS['finalized']);
    elseif( $status == 'open' )
      return array(self::$_STATUS['invited'], self::$_STATUS['applied'], self::$_STATUS['interviewing']);
    elseif( $status == 'candidate' )
      return array( self::$_STATUS['applied'], self::$_STATUS['interviewing']);
    elseif( isset( $status ) and ($status != 'all') )
    {
      if( is_array($status) )
      {
        $filter = array();
        foreach( $status as $cur )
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
   * reads contract based on the given ID if the user can access it:
   * the user must be a provider for this contract
   *
   * @param {mixed} $user : user object or ID
   * @param {integer} $id : job ID
   *
   * @return {boolean}
   */
  public function apiGet( $user, $conditions = array() )
  {
    $ci = &get_instance();

    $userId = self::checkId($user);
    if( !$userId ) return array();

    $ci->db->join('fr_contract_terms', 'fr_candidates.terms_id = fr_contract_terms.id');
    $condition = array('provider_id' => $userId);
    $conditions = array_merge($conditions, $condition);
    $ret = $this->get($conditions, null, null, null, 'array', self::$_API_FIELDS);

    return $ret;
  }

  /**
   * returns a list of all applications filtered by given parameters
   *
   * @param {array} $conditions : filters
   * @param {array} $order_by : descending order of activity dates by default
   * @param {integer} $limit :  limiting the result set (optional)
   * @param {integer} $start :  starting row for the result set (optional)
   *
   * @return {array} : a list of applications satisfying giving filters
   */
  public function get( $conditions = null, $order_by = null, $limit = null, $start = null, $format = 'object', $fields = null )
  {
    $ci = &get_instance();

    if ( isset($conditions['status']) )
      $conditions['status'] = self::statusFilter($conditions['status']);

    if ( is_null($order_by) ) $order_by = array( 'activity_date' => 'DESC' );
    if ( !is_null($limit) )
    {
      if ( !is_null($start) ) $ci->db->limit( $limit, $start );
      else $ci->db->limit( $limit );
    }
    return parent::get( $conditions, $order_by, $format, $fields );
  }

  public function logMessageList($messageType, $lastProcessed = null, $options = null)
  {
    $ci = &get_instance();
    $obj = $ci->load->model_temp('systemlog');
    $table = $obj->_table;

    $objType = SystemLog::getObjectType($this->getClass());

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

  /**
   * returns the number of applications filtered by given parameters
   *
   * @param {array} $conditions : filters
   *
   * @return {integer}
   */
  public function count( $conditions = null )
  {
    if ( isset($conditions['status']) )
      $conditions['status'] = self::statusFilter($conditions['status']);

    return parent::count( $conditions, null, true );
  }

  /**
   * Returns a list of rejected (open) jobs for the current user
   *
   * @param integer $provider_id
   *
   * @return {array} : a list of jobs satisfying given filters
   */
  public function open_rejected($provider_id)
  {
    $ci = &get_instance();

    $xlist = $ci->db
      ->select('fr_candidates.job_id')
      ->from('fr_candidates')->join('fr_jobs', 'fr_candidates.job_id = fr_jobs.id')
      ->where('fr_jobs.deleted = 0 AND fr_jobs.status = 1 AND fr_candidates.status IN (3,12) AND fr_candidates.provider_id = ' . $provider_id)
      ->get()->result();

    $arr = array();
    foreach ($xlist as $obj)
    {
      $arr[] = $obj->job_id;
    }
    return $arr;
  }

  /**
   * Returns the freelancer of the application
   *
   * @return fr_user object
   */
  public function provider()
  {
    return $this->getRelatedModel('fr_user', 'provider_id');
  }

  /**
   * Returns the position title for this freelancer from the terms
   *
   * @return string
   */
  public function provider_title()
  {
    if( !$this->exists() )
      return '';

    return $this->terms()->position_title;
  }

  /**
   * returns an instance of the job model object for the candidate's job
   *
   * @return object
   */
  public function job()
  {
    return $this->getRelatedModel('job', 'job_id');
  }

  /**
   *
   * @param  {integer} $revision how many revisions to look for
   * @param  {string}  $side     which side of the contract {'all', 'freelacner', 'employer'}
   * @return {object}
   */
  public function terms($revision = 0, $side = 'all', $nonAutoOnly = false, $refresh = false)
  {
    $ci = &get_instance();

    $conditions = array();

    if( $side == 'freelancer' )
    {
      $conditions['user_id'] = $this->provider_id;
    }
    else if( $side == 'employer' )
    {
      $conditions['user_id'] = $this->employer_id;
    }

    if ($nonAutoOnly)
    {
      $conditions['auto'] = '0';
    }

    $conditions['application_id'] = $this->id;
    $order_by = array('date'=>'DESC');

    $index = $this->createIndex($conditions, $order_by, $revision, $side, $nonAutoOnly);
    if ($refresh || (!isset( $this->_custom_vars[$index])))
    {
      $ci->db->where($conditions);

      if( $revision >= 0)
      {
        $ci->db->limit(1, $revision);
        $ci->db->order_by('date', 'DESC');
      }
      else if( $revision == -1 || $revision === false)
      {
        $ci->db->limit(1);
        $ci->db->order_by('date', 'ASC');
      }

      $ci->db->order_by('id', 'desc');
      $terms = $ci->db->get('fr_contract_terms');

      // Create a new contract term object and load it
      $contract_terms = $ci->load->model_temp('contract_terms', true);
      $result = ( $terms->num_rows() > 0 ) ? current($terms->result()) : null;
      $contract_terms->load($result);

      $this->_custom_vars[$index] = $contract_terms;
    }

    return $this->_custom_vars[$index];
  }

  /**
   * Returns an array with date and term id
   * @return [type] [description]
   */
  public function getTermsRevisions()
  {
    $ci = &get_instance();

    $conditions = array();
    $conditions['application_id'] = $this->id;

    $index = $this->createIndex('revisions', $conditions, 'DESC');
    if( !isset( $this->_custom_vars[$index] ) )
    {
      $terms = $ci->db->where($conditions)->order_by('date','DESC')->order_by('id', 'desc')->get('fr_contract_terms')->result();
      $last_user_id = null;
      $revisions = array();
      $ci->load->model('HTW_user', 'htw_user');

      foreach( $terms as $term )
      {
        if($last_user_id === null || $term->user_id !== $last_user_id)
        {
          $this->htw_user->read($term->user_id);

          $revisions[] = array(
            'id'    => $term->id,
            'date'  => $term->date,
            'side'  => ($term->user_id == $this->employer_id) ? 'employer' : 'freelancer',
            'name'  => $this->htw_user->_html->displayName(false)
            );
        }

        $last_user_id = $term->user_id;
      }

      $this->_custom_vars[$index] = $revisions;
    }

    return $this->_custom_vars[$index];
  }

  /**
   * Returns the job (position) title
   *
   * @return {string}
   */
  public function title()
  {
    if( !empty($this->provider_title) ) return $this->provider_title;
    else return $this->job()->title;
  }

  /**
   * returns an instance of the assignment model object for the
   * candidate's assignment
   *
   * We are NOT calling getRelatedModel because $this->id is not the
   * primary key of the assignment model.  (TODO)
   *
   * @return object
   */
  public function assignment()
  {
    if( !$this->exists() ) return false;
    $name = '_assignment_for_'.$this->id;
    $ci = &get_instance();
    $ci->load->model('assignment', $name, true);
    $ci->$name->read( array('application_id' => $this->id) );
    return $ci->$name;
  }

  /**
   * returns a preview (the first 300 characters) of the cover letter
   *
   * @return string
   */
  public function previewCoverLetter()
  {
    return substr($this->cover_letter, 0, 300).' ...';
  }

  public function saveCoverLetter($coverletter)
  {
    $this->cover_letter = $coverletter;
    $this->save();
  }

  /**
   * returns the employer's additional message when s/he invited the freelancer
   *
   * @return string
   */
  public function inviteMsg()
  {
    return $this->invite_msg;
  }


  /**
   * returns the delivery time if the key exists, otherwise an empty string
   *
   * @return string
   */
  public function delivery()
  {
    return $this->terms()->delivery();
  }

  /**
   * returns the bid description.
   *
   * @param string $type "number" by default
   *
   * @return string
   */
  public function bid($type='number')
  {
    return $this->terms()->bid($type);
  }

  /**
   * returns the upfront payment percent
   *
   * @return {float}
   */
  public function upfrontPaymentPercent()
  {
    return $this->terms()->upfrontPaymentPercent();
  }

  /**
   * returns the upfront payment amount
   *
   * @return {float}
   */
  public function upfrontPayment()
  {
    return $this->terms()->upfrontPayment();
  }

  /**
   * returns the candidate's status and status' length of time
   *
   * @return integer
   */
  public function status()
  {
    if( !$this->exists() ) return 'Undefined';

    if( $this->status == self::$_STATUS['hired'] or $this->status == self::$_STATUS['completed'] or $this->status == self::$_STATUS['finalized'] )
      return 'Hired';
    elseif( $this->status == self::$_STATUS['rejected'] )
      return 'Declined';
    elseif( $this->status == self::$_STATUS['withdrawn'] )
      return 'Withdrawn';
    elseif($this->status == self::$_STATUS['pending'])
      return 'Pending';

    elseif(!$this->job()->acceptsApplications())
      return 'Closed';


    elseif( $this->status == self::$_STATUS['interviewing'] )
      return 'Interviewing';

    elseif( $this->status == self::$_STATUS['invited'] )
      return 'Invited';

    elseif( ($this->status == self::$_STATUS['draft']) )
      return 'Draft';
    else
      return 'Applied';
  }

  /**
   * returns a CSS class with a background icon indicating this application's status
   *
   * @return {string}
   */
  public function getStatusIcon()
  {
    if( !$this->exists()) return 'icon-status-red';

    if( $this->status == self::$_STATUS['withdrawn'] or $this->status == self::$_STATUS['rejected'] or $this->status == self::$_STATUS['finalized'] )
      return 'icon-status-red';

    elseif( $this->status == self::$_STATUS['pending'] or $this->status == self::$_STATUS['hired'] or $this->status == self::$_STATUS['completed'] )
      return 'icon-status-green';

    elseif( !$this->job()->acceptsApplications() )
      return 'icon-status-red';

    elseif( ($this->status == self::$_STATUS['applied']) or ($this->status == self::$_STATUS['interviewing']) )
      return 'icon-status-yellow';

    else
      return 'icon-status-white';
  }

 /**
   * Returns the last activitiy of this application
   *
   * @return string
   */
  public function lastActivity()
  {
    if( !$this->exists() ) return 'No activity';

    $now = dbtime();
    if( $this->status == self::$_STATUS['hired'] )
    {
      $diff = diffToString(diff($now, $this->assignment()->start_date));
      return 'Work started '.$diff;
    }
    elseif( ($this->status == self::$_STATUS['completed']) or ($this->status == self::$_STATUS['finalized']) )
    {
      $diff = diffToString(diff($now, $this->assignment()->end_date));
      return 'Work completed '.$diff;
    }
    else
    {
      $diff = diffToString(diff($now, $this->activity_date));
      if( $this->status == self::$_STATUS['interviewing'] )
        return 'Last message '.$diff;

      elseif( $this->status == self::$_STATUS['rejected'] )
        return 'Declined '.$diff;

      elseif( $this->status == self::$_STATUS['invited'] )
        return 'Invited '.$diff;

      elseif( $this->status == self::$_STATUS['withdrawn'] )
        return 'Withdrawn '.$diff;

      elseif( ($this->status == self::$_STATUS['draft'] ) || ($this->status == self::$_STATUS['invited_draft'] ) )
        return 'Draft';

      elseif( $this->status == self::$_STATUS['applied'] )
        return 'Applied '.$diff;

      elseif( $this->status == self::$_STATUS['pending'])
        return '<b>Job Offered '.$diff.'</b>';
    }

    return 'No activity';
  }

  /**
   * Returns 'true' if a the application has the given status.
   * If the applcation doesn't exist it has no status
   *
   * @param {mixed} $status
   *
   * @return boolean
   */
  public function is($status)
  {
    if( !$this->exists() or empty($this->status) )
    {
      return false;
    }

    $status = $this->statusFilter($status);
    foreach( $status as $cur )
    {
      if( isset(self::$_STATUS[$cur]) )
        $cur = self::$_STATUS[$cur];

      if( $this->status == $cur ) return true;
      if($cur == self::$_STATUS['draft'] && $this->status == self::$_STATUS['invited_draft']) return true;
    }

    return false;
  }

  public function canView($user)
  {
    if( !$this->exists() ) return false;

    $user_id = self::checkId($user);

    if( !$user_id ) return false;

    return ( $this->provider_id == $user_id || $this->employer_id == $user_id );
  }

  /**
   * Checks if this application can be withdrawn.
   * Draft, withdrawn, rejected and hired applications cannot be withdrawn
   *
   * @return boolean
   */
  public function allowWithdraw()
  {
    return ($this->exists()
        and $this->status != self::$_STATUS['hired']
        and $this->status != self::$_STATUS['withdrawn']
        and $this->status != self::$_STATUS['rejected']
        and $this->status != self::$_STATUS['completed']
        and $this->status != self::$_STATUS['finalized']);
  }

  /**
   * Checks if this application can be rejected.
   * Only applications in 'applied' and 'interviewing' states can be rejected
   *
   * @return boolean
   */
  public function allowReject()
  {
    return ($this->exists()
        and ($this->status == self::$_STATUS['applied']
         or $this->status == self::$_STATUS['interviewing']));
  }

  /**
   * Checks if the bid for this application can be changed.
   * Only applications in 'draft', 'applied' and 'interviewing' states can be rejected
   *
   * @return boolean
   */
  public function allowBidChange()
  {
    return ($this->exists()
        and ($this->status == self::$_STATUS['draft']
         or $this->status == self::$_STATUS['applied']
         or $this->status == self::$_STATUS['interviewing']));
  }

  /**
   * Checks if the user can send messages on this application.
   * Employers can send messages on every stage of the application process except for the 'draft' status.
   * Contractors cannot send messages on 'draft' and 'applied' applications
   *
   * @return boolean
   */
  public function allowMessage($user)
  {
    if( !$this->exists() ) return false;

    if( $this->status == self::$_STATUS['draft'] ) return false;

    if( is_object($user) ) $userId = $user->id;
    else $userId = $user;

    if( $this->provider_id ==  $userId )
      return ($this->status != self::$_STATUS['withdrawn']
          and (($this->status != self::$_STATUS['applied']) or ($this->terms(0, 'employer', true)->exists()))
          and $this->status != self::$_STATUS['rejected']);
    else
      return false;
  }

  public function newMessages($user_id)
  {
    $ci = &get_instance();

    $index = '_application_new_messages_' . $this->id . '_' . $user_id;
    if( !isset( $this->_custom_vars[$index] ) )
    {
      $comment = $ci->load->model_temp('comment');
      $this->_custom_vars[$index] = $comment->newApplicationMessages($this, $user_id);
    }

    return $this->_custom_vars[$index];
  }

  /**
   * returns job posting brief files
   */
  public function files()
  {
    $index = '_application_files_'.$this->id;
    if( !isset( $this->_custom_vars[$index] ) )
    {
      $ci = &get_instance();
      $ci->load->model('file');
      if( $this->exists() )
        $this->_custom_vars[$index] = $ci->file->get( array('source_id'=>$this->id, 'type'=>$ci->file->type('fjaf')->id, 'deleted'=>0) );
      else
        $this->_custom_vars[$index] = array();
    }
    return $this->_custom_vars[$index];
  }

  /**
   * returns files related to cover letters (or the first comment on an application).
   */
  public function coverLetterFiles()
  {
    $arr = array();

    if ($this->exists())
    {
      $ci = &get_instance();
      $comment = $ci->load->model_temp('comment');

      $comments = $comment->application($this, array('comments.date'=>'desc'), array('comments.user_id'=> $this->auth_user->id), 1);

      if(count($comments) > 0)
      {
        $comment->load($comments[0]);
        $arr = $comment->files();
      }
    }

    return $arr;
  }

  /**
   * changeTerms
   *
   * creates a new contract terms record for current application.
   *
   * @param {array} $newTerms : an array containing new contract terms
   * @param {mixed} $comment : an object/id of the comment that is submitted with the terms change
   */
  public function changeTerms($newTerms, $comment = null)
  {
    $terms_id = $this->terms()->set($newTerms, $this->id, $comment);
    if( $this->terms_id != $terms_id )
    {
      $this->terms_id = $terms_id;
      $this->save();
      return true;
    }
    return false;
  } // changeTerms

  /**
   * saveDraft
   *
   * creates a new application for a given user and a given job.
   * A newly created application is a DRAFT by default. It has to be released
   * explicitly by the apply() function
   *
   * @param {integer} $jobId : a job ID
   * @param {mixed} $user : a model objec or an ID of the user who applies for a job
   * @param {string} $coverLetter : cover letter text
   * @param {array} $terms : proposed contract terms
   *
   * @return {object}
   */
  public function saveDraft($jobId, $user, $coverLetter, $terms)
  {
    $ci = &get_instance();

    if( empty($jobId) )
      return false;

    if( is_object($user) ) $userId = $user->getPK();
    else $userId = $user;

    if( empty($userId) )
      return false;

    // We don't support multiple applications for the same contractor for now,
    // so whenever a new application  is created, if there is a previous
    // application for the same user and the same job,  we use that one
    // and rewrite it's content.
    $currentApplication = $ci->db->where( array('provider_id' => $userId, 'job_id' => $jobId) )->get($this->_table);
    if( $currentApplication->num_rows() >= 1 )
    {
      $app_id = $currentApplication->row()->id;
      $this->read($app_id);
    }

    // IDs should be set explicitly. No real reason, though... Just in case
    $this->job_id = $jobId;
    $this->provider_id = $userId;
    $this->cover_letter = $coverLetter;
    $this->setStatusDraft();
    $this->save();

    // If this is the first time saving the terms
    // create an initial term with job specifications
    if( !$this->terms(false)->exists() )
    {
      $job = $this->job();
      $this->terms()->set(array(
        'user_id'         => $job->owner_id,
        'bid'             => $job->budget,
        'upfront_payment' => $terms['upfront_payment'], // employer does not set an upfront payment value
        'delivery'        => $job->duration,
        'expiry_date'     => dbtime(strtotime('+10 years')),
        'interval'        => $job->interval,
        'job_type'        => $job->type,
        'workload'        => $job->workload,
        'project_timeline' => $job->project_timeline,
        'estimated_end_date' => $job->estimated_end_date,
        'position_title'  => $job->title,
        'unit_name'       => $job->unit_name,
        'auto'            => '1'
      ), $this->id, null);
    }

    // If any contract terms were proposed - save them.
    // This will also save current record once again.
    $terms['user_id'] = $userId;
    $terms['auto'] = 0;
    if( count($terms) > 0 ) $this->changeTerms($terms);

    return $this;
  } // saveDraft

  /**
   * Sets the application status to 'applied'.
   * Subscribes the applicant to clarification board notification emails for this job.
   */
  public function apply()
  {
    $this->status = self::$_STATUS['applied'];
    $this->application_date = dbtime();
    $this->save();

    // Trigger the 'new applicant' event
    $ci = &get_instance();
    $ci->load->model('notification', 'notification', true);
    if( $this->invited )
      $ci->notification->invitationAccepted($this);
    else
      $ci->notification->newCandidate($this);

    //subscribe the user to periodic job update
    $ci->load->model(array('Subscription','SystemLog'));
    $ci->load->model('htw_user', 'user', true);

    $ci->Subscription->add($this->provider_id, 'Job', SystemLog::getMessageOffset('Job', Job::$_LOG_TYPES['job_clarification_activity']), $this->job_id, 1);
    $ci->user->read($this->provider_id);

    $ci->user->subscribe('33'); //New clarification is posted
    $ci->user->subscribe('34'); //New question is posted
  }

  /**
   * invites freelancer to work
   *
   * @param {integer} $jobId : a job ID
   * @param {mixed} $user : a model objec or an ID of the user who applies for a job
   * @param {string} $msg : an optional invitation message from the employer
   */
  public function invite($jobId, $user, $msg = '')
  {
    $ci = &get_instance();

    if(!$msg) $msg = '';
    if( is_object($user) ) $userId = $user->getPK();
    else $userId = $user;

    // We don't support multiple applications for the same contractor for now, so whenever a new application
    // is created, if there is a previous application for the same user and the same job,
    // we use that one and rewrite it's content.
    $currentApplication = $ci->db->where( array('provider_id' => $userId, 'job_id' => $jobId) )->get($this->_table);
    if( $currentApplication->num_rows() == 1 )
      $this->read($currentApplication->row()->id);

    // IDs should be set explicitly. No real reason, though... Just in case
    $this->job_id = $jobId;
    $this->provider_id = $userId;
    $this->invite_msg = $msg;
    $this->invited = 1;

    $ci->load->model('job');
    $this->job->read($jobId);

    if($this->job->is('open'))
      $this->status = self::$_STATUS['invited'];
    else
      $this->status = self::$_STATUS['queued'];

    // Save the record here to get an id if it is new
    $this->save();
  }

  /**
   * updates the status of this aplication to "interviewing"
   */
  public function interview()
  {
    if( !$this->is('hired') and !$this->is('pending') and !$this->is('completed') and !$this->is('finalized') )
      $this->status = self::$_STATUS['interviewing'];
    $this->save();
  }

  /**
   * Will update the activity date of the application. Only calls the save function
   * because the save is overwritten and updates the dates.
   */
  public function saveActivity()
  {
    $this->save();
  }

  public function restore()
  {
    $ci = &get_instance();
    if( $this->is('rejected') )
      $this->status = self::$_STATUS['applied'];
    $this->save();

    // Subscribe to the job
    $ci->load->model(array('Subscription','SystemLog'));
    $this->Subscription->add($this->provider_id, 'Job', SystemLog::getMessageOffset('Job', Job::$_LOG_TYPES['job_clarification_activity']), $this->job_id, 1, true);
  }

  /**
   * updates the status of this aplication to "rejected"
   */
  public function reject()
  {
    $ci = &get_instance();
    $this->status = self::$_STATUS['rejected'];
    $this->save();

    // Unsubscribe from the job
    $ci->load->model(array('Subscription','SystemLog'));
    $ci->Subscription->removeSubscription($this->provider_id, 'Job',  SystemLog::getMessageOffset('Job', Job::$_LOG_TYPES['job_clarification_activity']), $this->job_id);
  }

  /**
   * updates the status of this aplication to "withdrawn"
   */
  public function withdraw()
  {
    $this->status = self::$_STATUS['withdrawn'];
    $this->save();


    // Remove subscription to this job
    $ci = &get_instance();
    $ci->load->model(array('Subscription','SystemLog'));

    $ci->Subscription->removeSubscription($this->provider_id, 'Job',  SystemLog::getMessageOffset('Job', Job::$_LOG_TYPES['job_clarification_activity']), $this->job_id);
  }

  /**
   * updates the status of this aplication to "invitation_declined"
   */
  public function declineInvitation()
  {
    $this->status = self::$_STATUS['invitation_declined'];
    $this->save();
  }

  /**
   * updates the status of this aplication to "pending"
   */
  public function makeJobOffer()
  {
    $this->status = self::$_STATUS['pending'];
    $this->save();
  }

  /**
   * changes the application status from 'pending' back to 'interviewing'.
   * It happens when a contractor decides not to accept the job offer
   */
  public function declineJobOffer()
  {
    $this->status = self::$_STATUS['interviewing'];
    $this->save();
  }

  /**
   * updates the status of this aplication to 'hired';
   * creates an assignment for this applictaion's provider and job;
   * changes the job status to 'started'
   */
  public function acceptJobOffer()
  {
    $this->status = self::$_STATUS['hired'];
    $this->save();

    $assignment = $this->assignment();
    $assignment->job_id = $this->job_id;
    $assignment->provider_id = $this->provider_id;
    $assignment->application_id = $this->id;
    $assignment->start_date = dbtime();
    $assignment->end_date = null;
    $assignment->save();
  }

  /**
   * changes the application status from 'hired' to 'completed'.
   * It happens when a related assignment gets done
   */
  public function end()
  {
    $this->status = self::$_STATUS['completed'];
    $this->save();
  }

  /**
   * changes the application status from 'completed' to 'finalized'.
   * It happens when the contractor provides feedback on a completed assignment
   */
  public function finalize()
  {
    $this->status = self::$_STATUS['finalized'];
    $this->save();
  }

  // Set the status as draft.
  public function setStatusDraft()
  {
    if($this->status == self::$_STATUS['invited'] || $this->status == self::$_STATUS['invited_draft'])
    {
      $this->status = self::$_STATUS['invited_draft'];
    }
    else
    {
      $this->status = self::$_STATUS['draft'];
    }
    $this->save();
  }

  /**
   * Passes the save call up to parent::save().
   *
   * Because the candidate model is independent of the job model and
   * does its own updates to the database, we need to hook onto the
   * places where it does updates to also update the SystemProject model
   * too.
   *
   * @return boolean
   */
  public function save()
  {
    // Last activity date is now
    $this->activity_date = dbtime();

    $this->employer_id = $this->job()->owner_id;

    // Save the record
    $ret = parent::save();

    // update SystemProject model whenever the candidate model changes
    $entries = $this->count( array('job_id' => $this->job_id, 'status' => 'active') );

    $ci = &get_instance();
    $ci->load->model_only('SystemProject');
    SystemProject::update_job_entries($ci->config->item('sites')->freelance, $this->job_id, $entries);

    return $ret;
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
    if( !$this->_ov->is_natural_no_zero( $this->job_id) )
    {
      $this->session->set_validationmsg('Project ID is required');
      $valid = false;
    }
    if( !$this->_ov->is_natural_no_zero( $this->provider_id) )
    {
      $this->session->set_validationmsg('Provider ID is required');
      $valid = false;
    }
    // no validation for cover_letter
    if( !$this->_ov->required( $this->activity_date ) )
    {
      $this->session->set_validationmsg('Activity date is required');
      $valid = false;
    }
    if( !$this->_ov->valid_datetime( $this->activity_date) )
    {
      $this->session->set_validationmsg('Invalid activity date');
      $valid = false;
    }
    if( !$this->_ov->is_natural_no_zero( $this->status) )
    {
      $this->session->set_validationmsg('Status is required');
      $valid = false;
    }
    if( !$this->_ov->max_length( $this->invite_msg, 500) )
    {
      $this->session->set_validationmsg('Invitation message cannot exceed max length of 500');
      $valid = false;
    }
    if( !$this->_ov->max_length( $this->provider_title, 100 ) )
    {
      $this->session->set_validationmsg('freelancer title cannot exceed max length of 100');
      $valid = false;
    }
    return $valid;
  }

}
