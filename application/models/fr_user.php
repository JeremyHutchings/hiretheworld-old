<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the fr_user model
 *
 * This class manages the table of fr_users.
 *
 * @package Application
 * @subpackage Models
 * @todo verification of documentation (some unsure)
 */
class FR_User extends HTW_User
{
  // db attributes;
  /** @var string */
  var $notifications;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;

  // All the select filters applicable to this model
  /** @var array */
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
    /*array(
      'name'    => 'feedback',
      "type"    => "checkbox",
      "label"   => "Feedback Score",
      "all"     => "Any Score",
      "options" => array(
        "0"  => array("id" => 0, "name" => "No Feedback Yet", "filter" => "1=1"),
        "5"  => array("id" => 5, "name" => "4.5 - 5.0 Stars", "filter" => "1=1"),
        "4"  => array("id" => 4, "name" => "4.0 - 4.5 Stars", "filter" => "1=1"),
        "3"  => array("id" => 3, "name" => "3.0 - 4.0 Stars", "filter" => "1=1"),
        "2"  => array("id" => 2, "name" => "2.0 - 3.0 Stars", "filter" => "1=1"),
        "1"  => array("id" => 1, "name" => "1.0 - 2.0 Stars", "filter" => "1=1")
      )
    ), */
  );

  /**
   * calls parent constructor to construct a table named fr_users
   */
  function __construct()
  {
    parent::__construct();
  }

  /**
   * reads row based on username, and creates a fr users object from it
   *
   * @param string $username
   * @return boolean true if the username can be read, otherwise false
   */
  public function readFromUsername($username)
  {
    if( parent::readFromusername($username) )
    {
      $this->read($this->id);
      return true;
    }
    return false;
  }

  /**
   * returns an array of team member (i.e. users in the same team) objects, considering the status
   *
   * @param string $status
   * @return array: stdObject
   */
  public function team($status)
  {
    if( $status == 'active' )
      return $this->db->select('users.*, fr_users.*')->from('users')->join('fr_users', 'fr_users.user_id=users.id')->join('fr_assignments', 'users.id = fr_assignments.provider_id')->join('fr_jobs', 'fr_jobs.id = fr_assignments.job_id')->where('fr_jobs.owner_id = '.$this->id.' AND fr_assignments.end_date IS null')->group_by('users.id')->get()->result();
    elseif( $status == 'previous' )
      return $this->db->select('users.*, fr_users.*')->join('fr_users', 'fr_users.user_id=users.id')->from('users')->join('fr_assignments', 'users.id = fr_assignments.provider_id')->join('fr_jobs', 'jobs.id = fr_assignments.job_id')->where('fr_jobs.owner_id = '.$this->id.' AND fr_assignments.end_date IS NOT null')->group_by('users.id')->get()->result();
    else
      return $this->db->select('users.*, fr_users.*')->from('users')->join('fr_users', 'fr_users.user_id=users.id')->join('fr_assignments', 'users.id = fr_assignments.provider_id')->join('fr_jobs', 'fr_jobs.id = fr_assignments.job_id')->where('fr_jobs.owner_id = '.$this->id)->group_by('users.id')->get()->result();
  }

  /**
   * loads job model and prepares a filter to work with this user's jobs
   *
   * @param string $status job status
   * @access protected
   * @return array
   */
  protected function jobFilter($status, $includePrivate)
  {
    $CI = &get_instance();
    $CI->load->model('job', 'job', true);
    $filter = array(
      'owner_id'  => $this->id,
      'status'    => $status,
      'deleted'   => 0
    );
    if ( !$includePrivate ) $filter['private'] = 0;
    return $filter;
  }

  /**
   * Returns all jobs owned by this user with optional job status in parameter
   *
   * @param string $status job status
   * @access public
   * @return array
   */
  public function jobs($status = 'all', $includePrivate = false, $order_by = null, $limit = null)
  {
    if( !$this->exists() ) return array();
    $CI = &get_instance();
    $filter = $this->jobFilter($status, $includePrivate);
    return $CI->job->get($filter, $order_by, $limit);
  }

  /**
   * Counts the number of jobs owned by this user with optional job status in parameter
   *
   * @param mixed $status
   * @access public
   * @return integer
   */
  public function numberOfJobs($status = 'all', $includePrivate = false)
  {
    if( !$this->exists() ) return 0;
    $CI = &get_instance();
    $filter = $this->jobFilter($status, $includePrivate);
    $r = $CI->job->count($filter);
    return $r;
  }

  /**
   * Returns up to the last five jobs by this user with option job status
   *
   * @param int $status job status
   * @access public
   * @return array
   */
  public function recentJobs($status = 'all', $includePrivate = false)
  {
    $this->db->limit(5);
    return $this->jobs($status, $includePrivate);
  }

  /**
   * returns an array of the five most recent assignment objects for a provider or user in a descending order of end dates
   *
   * @return array: stdObject
   */
  public function recentAssignments()
  {
    if( $this->hasRole('provider') )
      return $this->db->select('fr_assignments.*')->where('provider_id = '.$this->id.' AND start_date IS NOT null')->limit(5)->order_by('end_date', 'DESC')->get('fr_assignments')->result();
    else
      return $this->db->select('fr_assignments.*')->join('fr_jobs', 'fr_jobs.id = fr_assignments.job_id')->where('fr_jobs.owner_id = '.$this->id)->limit(5)->order_by('end_date', 'DESC')->get('fr_assignments')->result();
  }

  /**
   * checks if this user is (was) hired for a given job
   *
   * @return boolean
   */
  public function isHired($job)
  {
    if( !$this->exists() ) return false;

    if( is_object($job) ) $job_id = $job->id;
    else $job_id = $job;

    if( !$job_id ) return false;

    $CI = &get_instance();
    $CI->load->model('assignment', 'assignment', true);
    $cnt = $CI->assignment->count( array('job_id' => $job_id, 'provider_id' => $this->id) );

    return ( $cnt > 0 );
  }

  /**
   * returns a provider's assignment object based on the job id:
   * the assignment is closed-(but provider has not given final feedback yet)
   *
   * @param integer $job_id
   * @return array: stdObject
   */
  public function frFeedbackAssignments($job_id)
  {
    return $this->db->select('fr_assignments.*, client_ratings.value')->join('client_ratings', 'fr_assignments.id = client_ratings.source_id', 'left')->where('provider_id = '.$this->id.' AND start_date IS NOT null AND (reason_id IS NOT null AND value IS null)')->where('job_id', $job_id)->get('fr_assignments')->row();
  }

  /**
   * returns the list of assignments for a contractor
   *
   * @param string $filter null (by default), 'completed', or 'in progress'
   *
   * @return {array}
   */
  public function assignments($filter = null)
  {
    $index = '_assignments_'.$this->id.'_'.$filter;
    if( !isset($this->_custom_vars[$index]) )
    {
      if( $filter == 'completed' )
        $this->db->where('fr_assignments.end_date IS NOT null');
      elseif( $filter == 'in-progress' )
        $this->db->where('fr_assignments.end_date IS null');

      $this->_custom_vars[$index] = $this->db->where('provider_id = '.$this->id.' AND start_date IS NOT null')->order_by('end_date desc, start_date desc')->get('fr_assignments')->result();
    }
    return $this->_custom_vars[$index];
  }

  /**
   * returns the number of completed or in-progress assignments for a contractor
   *
   * @param string $filter null (by default), 'completed', or 'in progress'
   *
   * @return {integer}
   */
  public function numberOfAssignments($filter = null)
  {
    $index = '_number_of_assignments_'.$this->id.'_'.$filter;
    if( !isset($this->_custom_vars[$index]) )
    {
      if( $filter == 'completed' )
        $this->db->where('fr_assignments.end_date IS NOT null');
      elseif( $filter == 'in-progress' )
        $this->db->where('fr_assignments.end_date IS null');

      $this->_custom_vars[$index] = $this->db->where('provider_id = '.$this->id.' AND start_date IS NOT null')->count_all_results('fr_assignments');
    }
    return $this->_custom_vars[$index];
  }

  /**
   * returns the number of contracts done for this employer
   *
   * @return {integer}
   */
  public function numberOfContracts($filter = null)
  {
    $index = '_number_of_contracts_'.$this->id.'_'.$filter;
    if( !isset($this->_custom_vars[$index]) )
    {
      if( $filter == 'completed' )
        $this->db->where('fr_assignments.end_date IS NOT null');
      elseif( $filter == 'in-progress' )
        $this->db->where('fr_assignments.end_date IS null');

      $this->_custom_vars[$index] = $this->db->join('fr_jobs', 'fr_jobs.id = fr_assignments.job_id')->where('fr_jobs.owner_id = '.$this->id.' AND fr_assignments.start_date IS NOT null')->count_all_results('fr_assignments');
    }
    return $this->_custom_vars[$index];
  }

  /**
   * returns the number of people doing/did contract work for this employer
   *
   * @return {integer}
   */
  public function numberOfContractors()
  {
    if( !$this->exists() ) return 0;

    $index = '_number_of_contractors_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $this->_custom_vars[$index] = $this->db->select('count(distinct provider_id) cnt')->from('fr_assignments')->join('fr_jobs', 'fr_jobs.id = fr_assignments.job_id')->where('fr_jobs.owner_id = '.$this->id)->get()->row()->cnt;
    }
    return $this->_custom_vars[$index];
  }

  /**
   * checks if this user is invited to apply for a job
   *
   * @param {mixed} $job
   *
   * @return {boolean}
   */
  public function isInvitedTo($job)
  {
    if( is_object($job) ) $jobId = $job->id;
    else $jobId = $job;

    $index = '_isInvitedTo_'.$this->id.'_'.$jobId;
    if( !isset($this->_custom_vars[$index]) )
    {
      $ci = &get_instance();
      $ci->load->model('candidate', 'application', true);
      $cnt = $ci->application->count( array('job_id' => $jobId, 'provider_id' => $this->id, 'status' => 'invited') );
      $this->_custom_vars[$index] = ($cnt > 0);
    }
    return $this->_custom_vars[$index];
  }

  /**
   * checks if this user has applied for a job
   *
   * @param {mixed} $job
   *
   * @return {boolean}
   */
  public function hasApplied($job)
  {
    if( !$this->exists() ) return false;
    if( is_object($job) ) $jobId = $job->id;
    else $jobId = $job;

    $index = '_hasApplied_'.$this->id.'_'.$jobId;
    if( !isset($this->_custom_vars[$index]) )
    {
      $ci = &get_instance();
      $ci->load->model('candidate', 'application', true);
      $cnt = $ci->application->count( array('job_id' => $jobId, 'provider_id' => $this->id, 'status != ' => 5) );
      $this->_custom_vars[$index] = ($cnt > 0);
    }
    return $this->_custom_vars[$index];
  }

  /**
   * generates a list of all jobs this user applied for
   *
   * @param {mixed} $status: an optional status filter
   * @param {integer} $limit: an optional size of the resulting array
   *
   * @return {array: stdObject}
   */
  public function jobsApplied($status = null, $limit = null)
  {
    if( !$this->exists() ) return array();

    $index = '_job_applied_'.$this->id.'_'.$status;

    if( !isset($this->_custom_vars[$index]) )
    {
      $ci = &get_instance();
      $name = 'model'.$index;
      $ci->load->model('job', $name, true);

      $sort = array( 'fr_candidates.status' => 'DESC', 'fr_candidates.activity_date' => 'DESC' );

      if( $status == 'archive' )
        $this->_custom_vars[$index] = array_merge(
          $ci->$name->get( array('provider_id' => $this->auth_user, 'deleted' => 1), $sort ),
          $ci->$name->get( array('provider_id' => $this->auth_user, 'deleted' => 0, 'status' => array(1, 2, 3), 'application_status' =>  array('draft', 'open')), $sort ),
          $ci->$name->get( array('provider_id' => $this->auth_user, 'deleted' => 0, 'application_status' => 'archive'), $sort )
        );
      elseif( $status == 'hired' )
        $this->_custom_vars[$index] = $ci->$name->get( array('provider_id' => $this->auth_user, 'deleted' => 0, 'application_status' => array('hired', 'completed')), $sort, $limit );
      elseif( $status == 'all' )
        $this->_custom_vars[$index] = $ci->$name->get( array('provider_id' => $this->auth_user), $sort, $limit );
      elseif( $status == 'open' )
        $this->_custom_vars[$index] = array_merge(
          $this->_custom_vars[$index] = $ci->$name->get( array('provider_id' => $this->auth_user, 'deleted' => 0, 'application_status' => 'pending'), $sort ),
          $this->_custom_vars[$index] = $ci->$name->get( array('provider_id' => $this->auth_user, 'status' => 'open', 'deleted' => 0, 'application_status' => array('draft', 'open')), $sort, $limit )
        );
      else
        $this->_custom_vars[$index] = $ci->$name->get( array('provider_id' => $this->auth_user, 'status' => 'open', 'deleted' => 0, 'application_status' => $status), $sort, $limit );
    }

    return $this->_custom_vars[$index];
  }

  /**
   * generates a list of 5 most recent job applications created by the given user
   *
   * @param {mixed} $status: an optional status filter
   *
   * @return {array: stdObject}
   */
  public function recentApplications($status = null)
  {
    $index = '_recent_applications_'.$this->id.'_'.$status;
    if( !isset($this->_custom_vars[$index]) )
      $this->_custom_vars[$index] = $this->jobsApplied($status, 5);
    return $this->_custom_vars[$index];
  }

  /**
   * returns the number of applications a candidate has made with a specified filter
   *
   * @param {mixed} $status: an optional status filter
   *
   * @return integer
   */
  public function numberOfJobsApplied($status = null)
  {
    if( !$this->exists() ) return array();

    $index = '_cnt_job_applied_'.$this->id.'_'.$status;

    if( !isset($this->_custom_vars[$index]) )
    {
      $ci = &get_instance();
      $ci->load->model('job', 'job', true);
      if( $status == 'archive' )
        $this->_custom_vars[$index] =
          $ci->job->count( array('provider_id' => $this->auth_user, 'deleted' => 1) ) +
          $ci->job->count( array('provider_id' => $this->auth_user, 'deleted' => 0, 'status' => array(1, 2, 3), 'application_status' =>  array('draft', 'open')) ) +
          $ci->job->count( array('provider_id' => $this->auth_user, 'deleted' => 0, 'application_status' => 'archive') );
      elseif( $status == 'hired' )
        $this->_custom_vars[$index] = $ci->job->count( array('provider_id' => $this->auth_user, 'deleted' => 0, 'application_status' => array('hired', 'completed')) );
      elseif( $status == 'all' )
        $this->_custom_vars[$index] = $ci->job->count( array('provider_id' => $this->auth_user) );
      elseif( $status == 'open' )
        $this->_custom_vars[$index] = $this->_custom_vars[$index] = $ci->job->count( array('provider_id' => $this->auth_user, 'deleted' => 0, 'application_status' => 'pending') ) + $this->_custom_vars[$index] = $ci->job->count( array('provider_id' => $this->auth_user, 'status' => 'open', 'deleted' => 0, 'application_status' => array('open', 'draft')) );
      elseif( $status == 'application' )
        $this->_custom_vars[$index] = $this->_custom_vars[$index] = $ci->job->count( array('provider_id' => $this->auth_user, 'deleted' => 0, 'application_status' => 'pending') ) + $this->_custom_vars[$index] = $ci->job->count( array('provider_id' => $this->auth_user, 'status' => 'open', 'deleted' => 0, 'application_status' => array('application', 'draft')) );
      else
        $this->_custom_vars[$index] = $ci->job->count( array('provider_id' => $this->auth_user, 'status' => 'open', 'deleted' => 0, 'application_status' => $status) );
    }

    return $this->_custom_vars[$index];
  }

  /**
   * makes the user interested in freelance jobs
   */
  public function addInterest()
  {
    if( !$this->db->where('fr_users.user_id = '.$this->id)->get('fr_users')->num_rows() )
      $this->db->insert('fr_users', array('user_id'=>$this->id));
  }

  /**
   * returns an array of the filter options if set, otherwise returns
   * a) an array of the categories of a type, or
   * b) an array of the subcategories if parameters are set, otherwise an empty array
   *
   * @param array $filter
   * @param array $params null by default
   * @return array
   *
   * @todo extra-unsure
   */
  public static function filterOptions($filter, $params = null)
  {
    if( isset($filter['options']) )
      return $filter['options'];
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
            return $ci->db->where_in('category_id', $params)->where( array('fr_ready'=>1) )->get('subcategories')->result_array();
          else
            return array();
        break;
      }
    }
  }

  /**
   * returns a filter option value if the specified filter name and option id are found, otherwise returns false
   *
   * @param string $filter_name
   * @param integer $option_id
   * @return string|boolean string if the specified filter name and option id are found, otherwise false
   *
   * @todo extra-unsure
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
            return $option['value'];
        }
      }
    }
    return false;
  }

  public function rated($object, $type = 'user')
  {
    return parent::rated($object, $type, 'freelance');
  }

  public function validateChild()
  {
    $valid = true;
    if( !$this->_ov->required( $this->user_id ) )
    {
      $this->session->set_validationmsg('User is required');
      $valid = false;
    }
    elseif( !$this->_ov->is_natural_no_zero( $this->user_id ) )
    {
      $this->session->set_validationmsg('Invalid user');
      $valid = false;
    }
    return $valid;
  }

  public function countHiredJobs($completed = null, $employer = null)
  {
    if(isset($employer))
      $this->db->join("fr_jobs", 'fr_candidates.job_id = fr_jobs.id')->where(array('fr_jobs.owner_id' => $employer));

    return $this->db->select('COUNT(*) AS cnt')
            ->where(array('provider_id' => $this->id))
            ->where('fr_candidates.status'.($completed ? ' >' : ' >=').'9')
            ->get('fr_candidates')
            ->row()->cnt;
  }

  public function lastWorked($employer = null)
  {
    if(isset($employer))
      $this->db->join("fr_jobs", 'fr_candidates.job_id = fr_jobs.id')->where(array('fr_jobs.owner_id' => $employer));

    return $this->db->select('MAX(fr_candidates.activity_date) AS last_worked')
            ->where(array('provider_id' => $this->id, 'fr_candidates.status >' => 9))
            ->get('fr_candidates')
            ->row()->last_worked;
  }
}
