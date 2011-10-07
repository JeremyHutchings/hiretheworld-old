<?php
/**
 * the candidate (fr_application) model
 *
 * This class manages the table of freelancers' job applications.
 *
 * @package Application
 * @subpackage Models
 * @todo verification of documentation;
 *   check functions with $job = null as parameter ($job never called); document all functions that call the values function
 */
class Candidate extends BaseModel
{
  var $id;
  /** @var integer */
  var $job_id;
  /** @var integer */
  var $provider_id;
  /** @var string */
  var $cover_letter;
  /** @var string */
  var $activity_date;
  /** @var integer */
  var $status;
  /** @var string */
  var $invite_msg;
  /** @var string */
  var $provider_title;
  /** @var float */
  var $bid;
  /** @var float */
  var $upfront_payment;
  /** @var integer */
  var $delivery;
  /** @var string */
  var $file;

  /** @var array */
  static $_DELIVERY = array(1=>'Less than 1 week', 2=>'Less than 1 month', 3=>'1 to 3 months', 4=>'3 to 6 months', 5=>'More than 6 months');
  /** @var array */
  static $_STATUS = array(
    'draft'          => 1,  // A draft application visible only for the contractor
    'withdrawn'      => 3,  // An application has been withdrawn before the end of the interview process
    'rejected'       => 4,  // Declined by the employer
    'invited'        => 5,  // A contractor was invited by the job owner, but did not reply yet
    'applied'        => 6,  // An application was submitted or an invitation was accepted by the contractor
    'interviewing'   => 7,  // An interview process has started. @todo: do we need this status?
    'pending'        => 8,  // A job offer was made by the employer (usually after a successful interview)
    'hired'          => 9,  // A job offer was accepted
    'completed'      => 10  // The job assignment is completed
  );
  /** @var string */
  static $_FILE_BUCKET = 'fr-candidates-files';

  /**
   * calls parent constructor to construct a table named fr_candidates
   */
  function __construct()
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
      return array(self::$_STATUS['withdrawn'], self::$_STATUS['rejected'], self::$_STATUS['completed']);
    elseif( $status == 'active' )
      return array(self::$_STATUS['applied'], self::$_STATUS['interviewing'], self::$_STATUS['pending'], self::$_STATUS['hired']);
    elseif( $status == 'open' )
      return array(self::$_STATUS['invited'], self::$_STATUS['applied'], self::$_STATUS['interviewing'], self::$_STATUS['pending']);
    elseif( $status == 'application' )
      return array( self::$_STATUS['applied'], self::$_STATUS['interviewing'], self::$_STATUS['pending']);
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
   * returns a list of all applications filtered by given parameters
   *
   * @param {array} $conditions : filters
   * @param {array} $order_by : descending order of activity dates by default
   * @param {integer} $limit :  limiting the result set (optional)
   * @param {integer} $start :  starting row for the result set (optional)
   *
   * @return {array} : a list of applications satisfying giving filters
   */
  public function get( $conditions = null, $order_by = null, $limit = null, $start = null )
  {
    if ( isset($conditions['status']) )
      $conditions['status'] = self::statusFilter($conditions['status']);

    if ( is_null($order_by) ) $order_by = array( 'activity_date' => 'DESC' );
    if ( !is_null($limit) )
    {
      if ( !is_null($start) ) $this->db->limit( $limit, $start );
      else $this->db->limit( $limit );
    }
    return parent::get( $conditions, $order_by );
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

    return parent::count( $conditions );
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
    $xlist = $this->db
      ->select('fr_candidates.job_id')
      ->from('fr_candidates')->join('fr_jobs', 'fr_candidates.job_id = fr_jobs.id')
      ->where('fr_jobs.deleted = 0 AND fr_jobs.status = 1 AND fr_candidates.status = 3 AND fr_candidates.provider_id = ' . $provider_id)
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
   * returns an instance of the job model object for the candidate's job
   *
   * @return object
   */
  public function job()
  {
    return $this->getRelatedModel('job', 'job_id');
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
    $CI = &get_instance();
    $CI->load->model('assignment', $name, true);
    $CI->$name->read( array('application_id' => $this->id) );
    return $CI->$name;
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
    if (!array_key_exists($this->delivery, self::$_DELIVERY)) return "";
    return self::$_DELIVERY[$this->delivery];
  }

  /**
   * renders the bid description
   * 
   * @param {string} $type : a type of rentering, 'full' by default
   *
   * @return {string}
   */
  public function bidDescription($type = 'full')
  {
    switch($type)
    {
      case 'short':
        if( $this->job()->isFixed() )
          return 'Fixed - '.money($this->bid);
        else
          return 'Hourly - '.money($this->bid).'/hour';
      case 'full':
        if( $this->job()->isFixed() )
          return 'Fixed '.money($this->bid).' USD ( '.money(abs($this->upfront_payment)).' Upfront, Delivery in '.$this->delivery().')';
        else
          return 'Hourly '.money($this->bid).' USD / hour ( Delivery in '.$this->delivery().')';
      default:
        return number_format($this->bid, 2, '.', '');
    }
  }

  /**
   * returns the bid
   *
   * @param string $type "number" by default
   * @return string
   */
  public function bid($type='number')
  {
    switch($type)
    {
      case 'short':
        if( $this->job()->isFixed() )
          return 'Fixed - '.money($this->bid);
        else
          return 'Hourly - '.money($this->bid).'/hour';
      default:
        return number_format($this->bid, 2, '.', '');
    }
  }

  /**
   * returns the upfront payment percent
   *
   * @return float
   */
  public function upfrontPaymentPercent()
  {
  if( $this->bid > 0 )
    return round($this->upfront_payment / $this->bid * 100, 0);
    else
      return 0;
  }

  /**
   * returns the upfront payment amount
   *
   * @return float
   */
  public function upfrontPayment()
  {
    if ($this->upfront_payment)
      return money($this->upfront_payment).' ( '.$this->upfrontPaymentPercent().'% )';
    else
      return ' ';
  }

  /**
   * returns the candidate's status and status' length of time
   *
   * @return integer
   */
  public function status()
  {
    if( !$this->exists() ) return 'Undefined';

    if( $this->status == self::$_STATUS['hired'] or $this->status == self::$_STATUS['completed'] )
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

    elseif( $this->status == self::$_STATUS['draft'] ) 
      return 'Draft';
    else
      return 'Applied';
  }

  /**
   * returns a CSS class with a background icon indicating this job's status
   *
   * @return {string}
   */
  public function getStatusIcon()
  {
    if( !$this->exists()) return 'icon-status-red';

    if ($this->status == self::$_STATUS['withdrawn'] or $this->status == self::$_STATUS['rejected'] or $this->status == self::$_STATUS['completed'] )
      return 'icon-status-red';

    elseif( $this->status == self::$_STATUS['pending'] or $this->status == self::$_STATUS['hired'] )
      return 'icon-status-green';

    elseif( !$this->job()->acceptsApplications() )
      return 'icon-status-red';
      
    elseif( $this->status == self::$_STATUS['applied'] or $this->status == self::$_STATUS['interviewing'] )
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

    $now = date('Y-m-d H:i:s');
    if( $this->status == self::$_STATUS['hired'] )
    {
      $diff = diffToString(diff($now, $this->assignment()->start_date));
      return 'Work started '.$diff;
    }
    elseif( $this->status == self::$_STATUS['completed'] )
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

      elseif( $this->status == self::$_STATUS['draft'] ) 
        return 'Created '.$diff;

      elseif( $this->status == self::$_STATUS['applied'] ) 
        return 'Applied '.$diff;

      elseif( $this->status == self::$_STATUS['pending'])
        return '<b>'.'Job Offered ' . $diff.'</b>';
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
    if( !$this->exists() ) return false;
    if( isset(self::$_STATUS[$status]) ) $status = self::$_STATUS[$status];
    return ( $this->status == $status );
  }

  /**
   * Returns true if this candidate applied for this job
   * (candidate's status is not "rejected", "invited" or "withdrawn")
   *
   * @return boolean
   */
  public function isApplied()
  {
    return ($this->exists()
        and $this->status != self::$_STATUS['rejected']
        and $this->status != self::$_STATUS['withdrawn']
        and $this->status != self::$_STATUS['invited']);
  }

  /**
   * Returns true if this candidate has "archived" status
   * (rejected or withdrawn, represented as 3 or 6)
   *
   * @return boolean
   */
  public function isArchived()
  {
    return ($this->exists()
       and ($this->status == self::$_STATUS['rejected']
         or $this->status == self::$_STATUS['withdrawn']));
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
        and $this->status != self::$_STATUS['draft']
        and $this->status != self::$_STATUS['hired']
        and $this->status != self::$_STATUS['withdrawn']
        and $this->status != self::$_STATUS['rejected']);
  }

  /**
   * Checks if this application can be rejected.
   * Draft, withdrawn, rejected, pending and hired applications cannot be rejected
   *
   * @return boolean
   */
  public function allowReject()
  {
    return ($this->exists() 
        and $this->status != self::$_STATUS['draft']
        and $this->status != self::$_STATUS['rejected']
        and $this->status != self::$_STATUS['withdrawn']
        and $this->status != self::$_STATUS['pending']
        and $this->status != self::$_STATUS['hired']);
  }

  /**
   * Checks if the bid for this application can be changed.
   * Pending, withdrawn, rejected and hired applications cannot be changed
   *
   * @return boolean
   */
  public function allowBidChange()
  {
    return ($this->exists() and $this->job()->acceptsApplications()
        and $this->status != self::$_STATUS['pending']
        and $this->status != self::$_STATUS['hired']
        and $this->status != self::$_STATUS['withdrawn']
        and $this->status != self::$_STATUS['rejected']);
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

    if( is_object($user) ) $userId = $user->id;
    else $userId = $user;

    if( $this->job()->owner_id ==  $userId )
      return ($this->status != self::$_STATUS['draft']);
    elseif( $this->provider_id ==  $userId )
      return ($this->status != self::$_STATUS['draft'] and $this->status != self::$_STATUS['applied']);
    else
      return false;
  }

  /**
   * returns the amount of money to be paid to the contractor
   *
   * @return float
   */
  public function paidToContractor()
  {
    $assignment = $this->assignment();
    return round($this->bid * (1 - $assignment->feeRate()), 2);
  }

  /**
   * returns the total amount of money to be charged if the employer accepts this application
   *
   * @return float
   */
  public function totalCharged()
  {
    $assignment = $this->assignment();
    return round($this->bid * (1 + $assignment->feeRate() * $assignment->taxRate()), 2);
  }

  /**
   * Returns the file corresponding to the job. @todo unverified
   *
   * @return $this->_custom_vars[$index] @todo unverified
   */   
  public function file()
  {
    $index = '_file_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $ci = & get_instance();
      $file = $ci->load->model_temp('file');
      $file->read( array('source_id' => $this->id, 'type' => $file->type('fjaf')->id) );
      $this->_custom_vars[$index] = $file;
    }
    return $this->_custom_vars[$index];
  }  
  
    /**
   * returns the file
   *
   * @return string
   */
  public function fileBucket()
  {
    return self::$_FILE_BUCKET;
  }

  /**
   * saves the file name as a hash instead of its full path
   *
   * @param array $file_data
   * @return boolean true if file saved, otherwise false
   */
  // public function saveFile($file_data)
  // {
    // $CI = &get_instance();
    // $CI->load->library('s3');
    // $contents = file_get_contents($file_data['full_path']);

    // if( $CI->s3->putObject($file_data['file_name'], $contents, self::$_FILE_BUCKET, 'authenticated-read', $file_data['file_type'], null, true) )
    // {
      // $this->file = $file_data['file_name'];
      // unlink($file_data['full_path']);
      // return true;
    // }
    // else
    // {
      // return false;
    // }
  // }

  /**
   * createNew
   *
   * creates a new application for a given user and a given job.
   *
   * @param {integer} $jobId : a job ID
   * @param {mixed} $user : a model objec or an ID of the user who applies for a job
   * @param {object} $input : data to be populated (optional) We're going to use an array because testing w/o we don't know how to do.
   * @param {string} $startStatus : an application status to start from (optional).
   *
   * @return {object}
   */
  public function createNew($jobId, $user, $input = null, $startStatus = null)
  {
    $ci = &get_instance();

    // Create a model for the application's provider if an ID is all we have so far
    if( !is_object($user) )
    {
      $ci->load->model('htw_user', 'user');
      $ci->user->read($user);
      $user = $ci->user;
    }

    //Preserve file name, as the next section will clear it. DELETE THIS WHEN controllers/applications.php uses file upload model
    $file_name = $this->file;

    // We don't keep a log of all the applications for now, so whenever a new application
    // is created, if there is a previous application for the same user and the same job,
    // we just use that one and rewrite it's content.
    $previousStatus = 0;
    $currentApplication = $this->db->where( array('provider_id' => $user->id, 'job_id' => $jobId) )->get($this->_table);
    if( $currentApplication->num_rows() == 1 )
    {
      $this->read($currentApplication->row()->id);
      $previousStatus = $this->status;
    }
    else
    {
      // For completely new applications: clear the application content
      $this->clear();
    }

    // Populate application with new data
    if( !is_null($input) )
    {
      $this->populate($input);
    }
    // IDs should be set explicitly. No real reason, though... Just in case
    $this->job_id = $jobId;
    $this->provider_id = $user->id;

    // Set file name explicitly from preserved name. DELETE THIS WHEN controllers/applications.php uses file upload model
    $this->file = $file_name;

    // If the initial status was specified - start with it
    if( !is_null($startStatus) )
    {
      $this->status = self::$_STATUS[$startStatus];
    }
    // If the freelancer was previously invited for this job, the status changes straight to 'applied'
    elseif( $previousStatus == self::$_STATUS['invited'] )
    {
      $this->status = self::$_STATUS['applied'];
    }
    // If the freelancer had withdraw this application before - reapply
    elseif( $previousStatus == self::$_STATUS['withdrawn'] )
    {
      $this->status = self::$_STATUS['applied'];
    }
    elseif( $previousStatus > 0 )
    {
      $this->status = $previousStatus;
    }
    // The application initial status depends on the freelancer's profile:
    // he can't really aply for jobs until he reaches the certain percent of profile completeness
    elseif( !($ci->user->hasCompleted('contact') and $ci->user->hasCompleted('email')) )
      $this->status = self::$_STATUS['draft'];
    else
    {
      $this->status = self::$_STATUS['applied'];
    }
    // For some reason we store an actual dollar amount for upfront payments while changing a persent on the front-end...
    if( !is_null($input) and $input->post('upfront_percent') !== false)
    {
      $this->upfront_payment = round($this->bid * $input->post('upfront_percent') / 100, 2);

    }

    $this->save();

    return $this;
  } // createNew

  /**
   * apply
   *
   * creates a new application for a given user and a given job.
   * A local synonym for the conventional method createNew()
   * @todo: remove this function when nobody uses it
   *
   * @param {integer} $jobId : a job ID
   * @param {mixed} $user : a model objec or an ID of the user who applies for a job
   * @param {object} $input : data to be populated
   *
   * @return {object}
   */
  public function apply($jobId, $user, $input = null)
  {
    return $this->createNew($jobId, $user, $input);
  } // apply

  /**
   * invites a freelancer to work
   *
   * @param {integer} $jobId : a job ID
   * @param {mixed} $user : a model objec or an ID of the user who applies for a job
   */
  public function invite($jobId, $user, $input = null)
  {
    // @todo invite a candidate if not already invited, but if already invited and rejected, reset the status to invited
    $this->createNew($jobId, $user, $input, 'invited');
  }

  /**
   * updates the status of this aplication to "interviewing"
   */
  public function interview()
  {
    if( !$this->is('hired') and !$this->is('pending') )
      $this->status = self::$_STATUS['interviewing'];
    $this->save();
  }

  /**
   * updates the status of this aplication for a job to "rejected"
   */
  public function reject()
  {
    $this->status = self::$_STATUS['rejected'];
    $this->save();
  }

  /**
   * updates the status of this aplication for a job to "withdrawn"
   */
  public function withdraw()
  {
    $this->status = self::$_STATUS['withdrawn'];
    $this->save();

  }

  /**
   * updates the status of this aplication for a job to "rejected"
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
    $assignment->start_date = date('Y-m-d H:i:s');
    $assignment->end_date = null;
    $assignment->save();

    $this->job()->start();
  }

  /**
   * changes the application status from 'hired' to 'completed'.
   * It happens when a the related assignment gets done
   */
  public function end()
  {
    $this->status = self::$_STATUS['completed'];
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
    $this->activity_date = date('Y-m-d H:i:s');

    // Save the record
    $ret = parent::save();

    // update SystemProject model whenever the candidate model changes
    $entries = $this->count( array('job_id' => $this->job_id, 'status' => 'active') );

    $CI = & get_instance();
    $CI->load->model_only('SystemProject');
    SystemProject::update_job_entries($CI->config->item('sites')->freelance, $this->job_id, $entries);

    return $ret;
  }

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
      $this->session->set_validationmsg('Job ID is required');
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
    if( !$this->_ov->is_natural_not_required( $this->bid) )
    {
      $this->session->set_validationmsg('Invalid bid');
      $valid = false;
    }
    if( !$this->_ov->is_natural_not_required( $this->upfront_payment) )
    {
      $this->session->set_validationmsg('Invalid upfront payment');
      $valid = false;
    }
    if( !$this->_ov->is_natural_no_zero_not_required( $this->delivery) )
    {
      $this->session->set_validationmsg('Invalid delivery status');
      $valid = false;
    }
    if( !$this->_ov->max_length( $this->file, 50) )
    {
      $this->session->set_validationmsg('File cannot exceed max length of 50');
      $valid = false;
    }
    if( !$this->_ov->max_length( $this->provider_title, 100 ) )
    {
      $this->session->set_validationmsg('Contractor title cannot exceed max length of 100');
      $valid = false;
    }
    return $valid;
  }
}
