<?
/**
 * the candidate model
 *
 * This class manages the table of candidates.
 *
 * @package Application
 * @subpackage Models
 * @todo verification of documentation;
 *   check functions with $job = null as parameter ($job never called); document all functions that call the values function
 */
class Candidate extends FR_User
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
  /** @var float */
  var $bid;
  /** @var float */
  var $upfront_payment;
  /** @var integer */
  var $delivery;
  /** @var string */
  var $file;

  /** @var array */
  static $_DB_FIELDS = array('job_id', 'provider_id', 'cover_letter', 'activity_date', 'status', 'invite_msg', 'bid', 'upfront_payment', 'delivery', 'file');
  /** @var array */
  static $_DELIVERY = array(1=>'Less than 1 week', 2=>'Less than 1 month', 3=>'1 to 3 months', 4=>'3 to 6 months', 5=>'More than 6 months');
  /** @var array */
  static $_APP_STATUS = array(
    'applied' => 1,
    'interviewing' => 2,
    'rejected' => 3,
    'invited' => 4,
    'accepted' => 5,
    'withdrawn' => 6,
    'hired' => 7,
    'pending' => 8,
    'draft' => 9
  );
  /** @var string */
  static $_FILE_BUCKET = 'fr-candidates-files';

  /**
   * calls parent constructor to construct a table named fr_candidates
   */
  function __construct()
  {
    parent::__construct();
  }

  /**
   * reads row from fr_candidates based on id, and creates an object from it
   *
   * @param integer $provider_id
   * @param integer $job_id
   * @return boolean true if object is created, otherwise false
   */
  public function read($provider_id, $job_id=null, $read_parent = true)
  {
    $ret = true;
    if( $read_parent )
      $ret = parent::read($provider_id);

    if (is_null($job_id))
    {
      $query = $this->db->get_where('fr_candidates', array('id'=>$provider_id)); // if only one argument is given, then provider_id becomes id
    }
    else
    {
      $query = $this->db->get_where('fr_candidates', array('provider_id'=>$provider_id, 'job_id'=>$job_id));
    }

    if( $query->num_rows() == 1 )
    {
      $this->populate( $query->row_array() );
      $this->id = $provider_id;
      return $ret;
    }
    return false;
  }


  /**
   * Returns true if this candidate applied for this job
   * (candidate's status is not "rejected", "invited" or "withdrawn")
   *
   * @return boolean
   */
  public function isApplied()
  {
    return ($this->status != self::$_APP_STATUS['rejected']
            and $this->status != self::$_APP_STATUS['withdrawn']
            and $this->status != self::$_APP_STATUS['invited']);
  }

  /**
   * Returns true if this candidate has "interviewing" status
   *
   * @return boolean
   */
  public function isInterviewing($job = null)
  {
    return $this->status == self::$_APP_STATUS['interviewing'];
  }

  /**
   * Returns true if this candidate has "rejected" status
   *
   * @return boolean
   */
  public function isRejected($job = null)
  {
    return $this->status == self::$_APP_STATUS['rejected'];
  }

  /**
   * Returns true if this candidate has "withdrawn" status
   *
   * @return boolean
   */
  public function isWithdrawn($job = null)
  {
    return $this->status == self::$_APP_STATUS['withdrawn'];
  }

  /**
   * Returns true if this candidate has "archived" status
   * (rejected or withdrawn, represented as 3 or 6)
   *
   * @return boolean
   */
  public function isArchived($job = null)
  {
    return $this->isRejected() or $this->isWithdrawn();
  }

  /**
   * Returns true if this candidate has "hired" status
   *
   * @return boolean
   */
  public function isHired($job = null)
  {
    return $this->status == self::$_APP_STATUS['hired'];
  }

  /**
   * Returns a status of "pending" (represented as 8) for the candidate.
   * Pending is the state where the employer has hired the freelancer, and is
   * awaiting the freelancer's confirmation.
   *
   * @return boolean
   */
  public function isPending($job = null)
  {
    return $this->status == self::$_APP_STATUS['pending'];
  }

  /**
   * Returns true if this candidate has "invited" status
   *
   * @return boolean
   */
  public function isInvited($job = null)
  {
    return $this->status == self::$_APP_STATUS['invited'];
  }

  /**
   * Returns true if this candidate has "accepted" status
   *
   * @return boolean

   */
  public function isAccepted($job = null)
  {
    return $this->status == self::$_APP_STATUS['accepted'];
  }

  /**
   * Returns a status of "draft" (represented as 9) for the candidate.
   * Draft is the state where the freelancer has applied to a job, but
   * hasn't completed registration yet.
   *
   * @return integer
   */
  public function isDraft()
  {
    return $this->status == self::$_APP_STATUS['draft'];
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
   * updates the status of the candidate to "interviewing" (represented as 2) in the fr_candidates table
   */
  public function interview()
  {
    $this->db->where('provider_id ='.$this->id);
    $this->db->update('fr_candidates', array('status'=>self::$_APP_STATUS['interviewing']));
    $this->updateSystemProject();
  }

  /**
   * updates the status of the candidate to 'invited'
   */
  public function invite()
  {
    // invite a candidate if not already invited, but if already invited and rejected, reset the status to invited
    $candidate = $this->db->where( array('provider_id'=>$this->provider_id, 'job_id'=>$this->job_id) )->get('fr_candidates');
    if ($candidate->num_rows() == 0)
    {
      $this->db->insert('fr_candidates', $this->values());
    }
    elseif ($candidate->row(0)->status == self::$_APP_STATUS['rejected'])
    {
      $this->db->update('fr_candidates', array('status'=>self::$_APP_STATUS['invited'], 'activity_date'=>date('Y-m-d H:i:s')), array('provider_id'=>$this->provider_id, 'job_id'=>$this->job_id));
    }

    $this->updateSystemProject();
  }

  /**
   * updates the status of the candidate for a job to "rejected" (represented as 3) and the activity date in the fr_candidates table
   */
  public function reject()
  {
    $this->db->where('provider_id ='.$this->provider_id);
    $this->db->where('job_id = '.$this->job_id);
    $this->db->update('fr_candidates', array('status'=>self::$_APP_STATUS['rejected'], 'activity_date'=>date('Y-m-d H:i:s')));
    $this->updateSystemProject();
  }

  /**
   * returns an instance of the job model object for the candidate's job
   *
   * @return string
   */
  public function job()
  {
    $index = '_job_'.$this->job_id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $name = $index.'_model';
      $CI = & get_instance();
      $CI->load->model('job', $name, true);
      $CI->$name->read( $this->job_id );
      $this->$index = $CI->$name;
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  /**
   * returns an instance of the fr_user model object for the candidate's provider
   *
   * @return string
   */
  public function provider()
  {
    $index = '_fr_user_'.$this->provider_id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $name = $index.'_model';
      $CI = & get_instance();
      $CI->load->model('fr_user', $name, true);
      $CI->$name->read( $this->provider_id );
      $this->$index = $CI->$name;
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  /**
   * returns an instance of the assignment model object for the candidate's assignment
   *
   * @return object
   */
  public function assignment()
  {
    $index = '_assignment_'.$this->provider_id.'_'.$this->job_id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $name = $index.'_model';
      $CI = & get_instance();
      $CI->load->model('assignment', $name, true);
      $this->$index = $this->db->select_max('id')
        ->where( 'job_id = '.$this->job_id)
        ->where( 'provider_id ='.$this->provider_id)
        ->get('fr_assignments')
        ->row();
      $CI->$name->read( $this->$index->id );
      $this->$index = $CI->$name;
    }
    return $this->$index;
  }

  /**
   * returns the bid
   *
   * @param string $type "full" by default
   * @param object $user
   * @return string
   */
  public function bid($type="full", $user)
  {
    $index = '_bid_'.$this->id.'_'.$user->id.'_'.$type;
    if( !isset($this->_custom_vars[$index]) )
    {
      $name = $index.'_model';
      $CI = &get_instance();
      $CI->load->model('assignment', $name, true);
      $CI->$name->job_id = $this->job_id;

      if( $user->owns($this->job()) )
      {
        $bid = $this->bid / (1 - $CI->$name->feeRate() );
      }
      else
      {
        $bid = $this->bid;
      }

      switch($type)
      {
        case 'full':
          if( $this->job()->isFixed() )
            $this->$index = 'Fixed '.money($bid).' USD ( $'.number_format(abs($this->upfrontPayment($user)), 2).' Upfront, Delivery in '.$this->delivery().')';
          else
            $this->$index = 'Hourly '.money($bid).' USD / hour ( Delivery in '.$this->delivery().')';
          break;
        case 'short':
          if( $this->job()->isFixed() )
            $this->$index = money($bid).' USD';
          else
            $this->$index = money($bid).' USD / hour';
          break;
        case 'number':
          $this->$index = number_format($bid, 2, '.', '');
          break;
      }
    }
    return $this->$index;
  }

  /**
   * returns the upfront payment
   *
   * @param string $type
   * @param object $user
   * @return float
   */
  public function upfrontPayment($user)
  {
    $index = '_upfront_payment_assignment_'.$this->job_id.'_'.$user->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $name = $index.'_model';
      $ci = &get_instance();
      $ci->load->model('assignment', $name, true);
      if( $user->owns($this->job()) )
        $this->$index = $this->upfront_payment / ( 1 - $ci->$name->feeRate() ) ;
      else
        $this->$index = $this->upfront_payment;
    }
    return $this->$index;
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
  public function saveFile($file_data)
  {
    $CI = &get_instance();
    $CI->load->library('s3');
    $contents = file_get_contents($file_data['full_path']);

    if( $CI->s3->putObject($file_data['file_name'], $contents, self::$_FILE_BUCKET, 'authenticated-read', $file_data['file_type'], null, true) )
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

  /**
   *
   */
  public function apply()
  {
    $ci = &get_instance();
    $ci->load->model('htw_user', 'htw_user');
    $ci->htw_user->read($this->provider_id);

    if( !$ci->htw_user->hasCompleted('registration') )
    {
      $this->status = self::$_APP_STATUS['draft'];
    }
    else
    {
      $this->status = self::$_APP_STATUS['applied'];
    }

    $this->activity_date = date('Y-m-d H:i:s');

    $current_application = $this->db->where( array('provider_id'=>$this->provider_id, 'job_id'=>$this->job_id) )->get('fr_candidates');
    if( $current_application->num_rows() == 1 )
    {
      $current_application = $current_application->row();
      if( $current_application->status == self::$_APP_STATUS['invited'] )
      {
        $this->status = self::$_APP_STATUS['interviewing'];
      }
    }
    if( isset($current_application->invite_msg) ) // if invitation msg exists
      // updates table with application info (otherwise invite_msg gets deleted)
      $this->db->update('fr_candidates', $this->values(), array('job_id'=>$this->job_id, 'provider_id'=>$this->provider_id));
    else
    {
      $this->db->delete('fr_candidates', array('provider_id'=>$this->provider_id, 'job_id'=>$this->job_id));
      $this->db->insert('fr_candidates', $this->values());
    }

    $this->updateSystemProject();
  }

  /**
   *
   */
  public function reapply()
  {
    $this->activity_date = date('Y-m-d H:i:s');
    $this->db->update('fr_candidates', array('upfront_payment'=>$this->upfront_payment, 'delivery'=>$this->delivery, 'bid'=>$this->bid, 'activity_date'=>date('Y-m-d H:i:s')), array('job_id'=>$this->job_id, 'provider_id'=>$this->provider_id));
    $this->updateSystemProject();
  }

  /**
   * sets the candidate's status to "withdrawn" (represented as 6)
   */
  public function delete()
  {
    $this->db->update('fr_candidates', array('status'=>self::$_APP_STATUS['withdrawn'], 'activity_date'=>date('Y-m-d H:i:s')), array('provider_id'=>$this->provider_id, 'job_id'=>$this->job_id));
    $this->updateSystemProject();
  }

  /**
   * returns the candidate's status and status' length of time
   *
   * @return integer
   */
  public function status()
  {
    $index = '_status_'.$this->job_id.'_'.$this->provider_id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $now = date('Y-m-d H:i:s');
      if( $this->isHired() )
      {
        $diff = diffToString(diff($now, $this->Assignment()->start_date));
        $ret = 'Hired '.$diff;
      }
      else
      {
        $diff = diffToString(diff($now, $this->activity_date));

        if( $this->isInterviewing() ) $ret = 'Interview started '.$diff;
        elseif( $this->isRejected() ) $ret = 'Rejected '.$diff;
        elseif( $this->isInvited() ) $ret = 'Invited '.$diff;
        elseif( $this->isAccepted() ) $ret = 'Accepted '.$diff;
        elseif( $this->isWithdrawn() ) $ret = 'Withdrawn '.$diff;
        elseif( $this->isDraft() ) $ret = 'Application Draft';
        else $ret = 'Applied '.$diff;
      }
      $this->_custom_vars[$index] = $ret;
      return $ret;
    }
    return $this->_custom_vars[$index];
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
      if (isset(self::$_APP_STATUS[$status]))
      {
        $status = self::$_APP_STATUS[$status];
      }

      if ($status == 'archive')
      {
        return 'status in ('.self::$_APP_STATUS['withdrawn'].', '.self::$_APP_STATUS['rejected'].')';
      }
      elseif ($status == 'active')
      {
        return 'status not in ('.self::$_APP_STATUS['draft'].', '.self::$_APP_STATUS['rejected'].', '.self::$_APP_STATUS['withdrawn'].', '.self::$_APP_STATUS['invited'].')';
      }
      // elseif ($status == self::$_APP_STATUS['applied']) return 'status in ('.self::$_APP_STATUS['applied'].', '.self::$_APP_STATUS['pending'].')';
      elseif (is_numeric($status))
      {
        return 'status = '.$status;
      }
    }
    return '';
  }

  /**
   * counts the number of job applications created by the given user (optionally
   * filtered by a given status)
   *
   * @param {mixed} $user
   * @param {mixed} $status null by default
   * @return {integer}
   */
  public function countForUser($user, $status = null)
  {
    $where = $this->filterStatus($status);
    if ($where) $this->db->where($where);

    if (is_object($user)) $userId = $user->id;
    else $userId = $user;

    return $this->db
      ->select('count(*) cnt')
      ->where('fr_candidates.provider_id', $userId)
      ->get('fr_candidates')->row()->cnt;
  }

  /**
   * counts the number of applications for the given job (optionally
   * filtered by a given status)
   *
   * @param {mixed} $job
   * @param {mixed} $status null by default
   * @return {integer}
   */
  public function countForJob($job, $status = null)
  {
    $where = $this->filterStatus($status);
    if ($where) $this->db->where($where);

    if (is_object($job)) $jobId = $job->id;
    else $jobId = $job;

    return $this->db
      ->select('count(*) cnt')
      ->where('fr_candidates.job_id', $jobId)
      ->get('fr_candidates')->row()->cnt;
  }

  /**
   * generates a list of job applications created by the given user (optionally
   * filtered by a given status)
   *
   * @param {mixed} $user
   * @param {mixed} $status null by default
   * @return {array: stdObject}
   */
  public function allForUser($user, $status=null)
  {
    $where = $this->filterStatus($status);
    if ($where) $this->db->where($where);

    if (is_object($user)) $userId = $user->id;
    else $userId = $user;

    return $this->db
      ->select('fr_candidates.*, users.*')
      ->join('users', 'users.id=fr_candidates.provider_id')
      ->where( 'fr_candidates.provider_id = '.$userId )
      ->order_by('fr_candidates.activity_date', 'desc')
      ->get('fr_candidates')->result();
  }

  /**
   * generates a list of candidates for the given job (optionally filtered by a given status)
   *
   * @param {mixed} $job : job object or id
   * @param {mixed} $status : null by default
   * @return {array: stdObject}
   */
  public function allForJob($job, $status=null)
  {
    $where = $this->filterStatus($status);
    if ($where) $this->db->where($where);

    if (is_object($job)) $jobId = $job->id;
    else $jobId = $job;

    return $this->db
      ->select('fr_candidates.*, users.*, fr_users.*')
      ->join('users', 'users.id=fr_candidates.provider_id')
      ->join('fr_users', 'users.id=fr_users.user_id')
      ->where( 'fr_candidates.job_id = '.$jobId )
      ->order_by('fr_candidates.activity_date', 'desc')
      ->get('fr_candidates')->result();
  }

  /**
   * returns an array of this model's variables that have related database fields;
   * prepares values for being used with the database;
   * this function is needed because this model extends from FR_User
   *
   * @param boolean $allow_nulls false by default
   * @return array
   */
  public function values($allow_nulls = false)
  {
    $values = parent::values_candidate($allow_nulls);
    return $values;
  }

  /**
   * checks if the job_id and provider_id exist
   *
   * @return boolean true if both exist
   */
  public function exists()
  {
    return is_numeric($this->job_id) and is_numeric($this->provider_id);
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
      ->where('fr_job.deleted=0 AND fr_jobs.status = 1 AND fr_candidates.status = 3 AND fr_candidates.provider_id = ' . $provider_id)
      ->get()->result();

    $arr = array();
    foreach ($xlist as $obj)
    {
      $arr[] = $obj->job_id;
    }

    return $arr;
  }

  /**
   * updates records in the fr_candidates table
   *
   * @return boolean true
   */
  protected function update()
  {
    $this->db->protect_identifiers('fr_candidates', true);
    $this->db->update('fr_candidates', $this->values(), array('job_id'=>$this->job_id, 'provider_id'=>$this->provider_id));
    return true;
  }

  /**
   * adds a new record into the fr_candidates table
   *
   * @return boolean true
   */
  protected function create()
  {
    $this->db->insert('fr_candidates', $this->values());
    $this->updateSystemProject();

    return true;
  }

  /**
   * update SystemProject model whenever the candidate model changes
   *
   * Because the candidate model is independent of the job model and
   * does its own updates to the database, we need to hook onto the
   * places where it does updates to also update the SystemProject model
   * too.
   *
   * Currently called by: apply, create, delete, interview, invite,
   * reapply, reject.
   *
   * @return void
   */
  private function updateSystemProject()
  {
    $entries = $this->countForJob($this->job_id, 'active');

    $CI = & get_instance();
    $CI->load->model('SystemProject', 'SystemProject');

    $CI->SystemProject->read_job('f', $this->job_id);
    $CI->SystemProject->project_entries = $entries;
    $CI->SystemProject->save_project();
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
    return $valid;
  }
}
