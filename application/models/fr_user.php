<?
/**
 * the fr_user model
 *
 * This class manages the table of fr_users.
 *
 * @package application
 * @subpackage models
 * @todo verification of documentation (some unsure)
 */
class FR_User extends HTW_User
{
  // db attributes;
  /** @var integer */
  var $role_id;
  /** @var float */
  var $hourly_rate;
  /** @var integer */
  var $availability;
  /** @var string */
  var $title;
  /** @var string */
  var $notifications;
  /** @var string */
  var $description;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;

  // All the select filters applicable to this model
  /** @var array */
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
    ),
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
    ),*/
    array(
      'name'    => 'rate',
      "type"    => "checkbox",
      "label"   => "Hourly Rate",
      "all"     => "Any Rate",
      "options" => array(
        "1"  => array(
          "id" => 1,
          "name"   => " $1 - $20 / Hour",
          "value"  => "(`fr_users`.`hourly_rate` between 1 and 20)"
        ),
        "2"  => array(
          "id" => 2,
          "name"   => "$21 - $40 / Hour",
          "value"  => "(`fr_users`.`hourly_rate` between 21 and 40)"
        ),
        "3"  => array(
          "id" => 3,
          "name"   => "$41 - $60 / Hour",
          "value"  => "(`fr_users`.`hourly_rate` between 41 and 60)"
        ),
        "4"  => array(
          "id" => 4,
          "name"   => "More than $60 / Hour",
          "value"  => "(`fr_users`.`hourly_rate`>60)"
        )
      ),
      'multiple'=> 'true'
    )
  );

  /**
   * calls parent constructor to construct a table named fr_users
   */
  function __construct()
  {
    parent::__construct();
  }

  /**
   * reads row based on user id, and creates a fr users object from it
   *
   * @param integer $id
   */
  function read($id)
  {
    $ret = parent::read($id);
    if( $this->exists() )
    {
      $htw_notifications = $this->notifications;
      $this->notifications = NULL;
      $this->populate( $this->db->where('user_id = '.$id)->get('fr_users')->row_array() );
      $this->notifications = $htw_notifications.'|'.$this->notifications;
    }
    return $ret;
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
   * saves the user's interests into the fr_users table
   */
  public function saveInterests()
  {
    if( $this->db->where('fr_users.user_id = '.$this->id)->get('fr_users')->num_rows() == 1 )
      $this->db->update('fr_users',array('role_id'=>$this->role_id,'hourly_rate'=>$this->hourly_rate,'availability'=>$this->availability,'title'=>$this->title,'description'=>$this->description),array('user_id'=>$this->id));
    else
      $this->db->insert('fr_users',array('user_id'=>$this->id,'role_id'=>$this->role_id,'hourly_rate'=>$this->hourly_rate,'availability'=>$this->availability,'title'=>$this->title,'description'=>$this->description));
  }

  /**
   * returns the amount of hours the user has spent on a freelance assignment (and on a freelance job if s/he's not a provider)
   *
   * @return float
   */
  public function hours()
  {
    if( $this->isProvider() )
      return $this->db->select_sum('fr_hours.amount')->join('fr_assignments','fr_assignments.id=fr_hours.assignment_id')->where('fr_assignments.provider_id = '.$this->id.' AND fr_assignments.start_date IS NOT NULL')->get('fr_hours')->row()->amount;
    else
      return $this->db->select_sum('fr_hours.amount')->join('fr_assignments','fr_assignments.id=fr_hours.assignment_id')->join('fr_jobs','fr_jobs.id=fr_assignments.job_id')->where('fr_jobs.owner_id = '.$this->id.' AND fr_assignments.start_date IS NOT NULL')->get('fr_hours')->row()->amount;
  }

  /**
   * returns an instance of the role model object for the user's role
   *
   * @return object
   */
  public function role()
  {
    $index = '_role_'.$this->role_id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $name = $index.'_model';
      $CI = &get_instance();
      $CI->load->model('role',$name,true);
      $CI->$name->read($this->role_id);
      $this->_custom_vars[$index] = true;
      $this->$index = $CI->$name;
    }
    return $this->$index;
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
      return $this->db->select('users.*,fr_users.*')->from('users')->join('fr_users','fr_users.user_id=users.id')->join('fr_assignments','users.id = fr_assignments.provider_id')->join('fr_jobs','fr_jobs.id = fr_assignments.job_id')->where('fr_jobs.owner_id = '.$this->id.' AND fr_assignments.end_date IS NULL')->group_by('users.id')->get()->result();
    elseif( $status == 'previous' )
      return $this->db->select('users.*,fr_users.*')->join('fr_users','fr_users.user_id=users.id')->from('users')->join('fr_assignments','users.id = fr_assignments.provider_id')->join('fr_jobs','jobs.id = fr_assignments.job_id')->where('fr_jobs.owner_id = '.$this->id.' AND fr_assignments.end_date IS NOT NULL')->group_by('users.id')->get()->result();
    else
      return $this->db->select('users.*,fr_users.*')->from('users')->join('fr_users','fr_users.user_id=users.id')->join('fr_assignments','users.id = fr_assignments.provider_id')->join('fr_jobs','fr_jobs.id = fr_assignments.job_id')->where('fr_jobs.owner_id = '.$this->id)->group_by('users.id')->get()->result();
  }

  /**
   * returns an array of the five most recent assignment objects for a provider or user in a descending order of end dates
   *
   * @return array: stdObject
   */
  public function recentAssignments()
  {
    if( $this->isProvider() )
      return $this->db->select('fr_assignments.*')->where('provider_id = '.$this->id.' AND start_date IS NOT NULL')->limit(5)->order_by('end_date','DESC')->get('fr_assignments')->result();
    else
      return $this->db->select('fr_assignments.*')->join('fr_jobs','fr_jobs.id = fr_assignments.job_id')->where('fr_jobs.owner_id = '.$this->id)->limit(5)->order_by('end_date','DESC')->get('fr_assignments')->result();
  }

  /**
   * returns an array of the five most recent active assignment objects for a provider or user in a descending order of end dates
   *
   * @return array: stdObject
   */
  public function recentActiveAssignments()
  {
    if( $this->isProvider() )
      return $this->db->select('fr_assignments.*')->where('provider_id = '.$this->id.' AND start_date IS NOT NULL AND reason_id IS NULL')->limit(5)->order_by('end_date','DESC')->get('fr_assignments')->result();
    else
      return $this->db->select('fr_assignments.*')->join('fr_jobs','fr_jobs.id = fr_assignments.job_id')->where('fr_jobs.owner_id = '.$this->id.' AND fr_assignments.reason_id IS NULL')->limit(5)->order_by('end_date','DESC')->get('fr_assignments')->result();
  }

  /**
   * returns the number of completed or in-progress assignments for a user
   *
   * @param string $filter null (by default), 'completed', or 'in progress'
   * @return integer
   */
  public function numberOfAssignments($filter=NULL)
  {
    $index = '_number_of_assignments_'.$this->id.'_'.$filter;
    if( !isset($this->_custom_vars[$index]) )
    {
      if( $filter == 'completed' )
        $this->db->where('fr_assignments.end_date IS NOT NULL');
      elseif( $filter == 'in progress' )
        $this->db->where('fr_assignments.end_date IS NULL');

      if( $this->isProvider() )
        $this->$index = $this->db->where('provider_id = '.$this->id.' AND start_date IS NOT NULL')->count_all_results('fr_assignments');
      elseif( $this->isClient() )
        $this->$index = $this->db->join('fr_jobs','fr_jobs.id = fr_assignments.job_id')->where('fr_jobs.owner_id = '.$this->id)->count_all_results('fr_assignments');

      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  /**
   * checks if an assignment or job is taken by a user
   *
   * @param object $object
   * @return boolean true if the assignment or job is taken by the provider, othrwise false
   */
  public function isAssignedTo($object)
  {
    if( get_class($object) == 'Assignment' )
      return ($this->db->where('fr_assignments.id = '.$object->id.' AND fr_assignments.provider_id = '.$this->id)->get('fr_assignments')->num_rows == 1);
    else
      return ($this->db->where('fr_assignments.job_id = '.$object->id.' AND fr_assignments.provider_id = '.$this->id)->get('fr_assignments')->num_rows == 1);
  }

  /**
   * checks if a candidate has applied for a job
   *
   * @param object $job
   * @return boolean true if the candidate has applied for the job, otherwise false
   */
  public function hasApplied($job)
  {
    $index = '_hasApplied_'.$this->id.'_'.$job->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $ci = &get_instance();
      $ci->load->model('candidate','candidate',true);
      $num = $this->db->where( array('job_id'=>$job->id,'provider_id'=>$this->id,'status !='=>candidate::$_APP_STATUS['invited'],'status !='=>candidate::$_APP_STATUS['withdrawn']) )->get('fr_candidates')->num_rows();
      $this->$index = ($num == 1);
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  /**
   * returns the number of applications a candidate has made with a specified filter
   *
   * @param string $filter null by default
   * @return integer
   */
  public function numberOfApplications($status = NULL)
  {
    $index = '_number_of_applications_'.$this->id.'_'.$status;
    if( !isset($this->_custom_vars[$index]) )
    {
      $ci = &get_instance();
      $ci->load->model('candidate','candidate',true);
      $this->_custom_vars[$index] = $ci->candidate->countForUser($this->id, $status);
    }
    return $this->_custom_vars[$index];
  }

  /**
   * Changes the user's 'incomplete' applications to 'applied' (used after
   * user has completed his contact/info profile sections)
   *
   * @access public
   * @return void
   */
  public function releaseIncompleteApplications()
  {
    $ci = & get_instance();
    $ci->load->model('candidate');
    $this->db->where('provider_id',$this->id)->where('status',candidate::$_APP_STATUS['draft'])
      ->update('fr_candidates', array( 'status' => candidate::$_APP_STATUS['applied']));
  }

  /**
   * returns a candidate's job application status from an instance of the candidate model object
   *
   * @param object $job
   * @return integer
   */
  public function applicationStatus($job)
  {
    $index = '_app_status_'.$this->id.'_'.$job->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $name = $index.'_model';
      $CI = &get_instance();
      $CI->load->model('candidate',$name,true);
      $CI->$name->read($this->id,$job->id);

      $this->$index = $CI->$name->status($job);
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  /**
   * Returns default notifications settings for a new user interested in freelance
   */
  function defaultNotifications()
  {
    $CI = &get_instance();
    $CI->load->model('notification','notification',true);
    return $CI->notification->allInGroup('j').$CI->notification->allInGroup('c');
  }

  /**
   * makes the user interested in design contests
   */
  public function addInterest()
  {      
    if( !$this->db->where('fr_users.user_id = '.$this->id)->get('fr_users')->num_rows() )
    {
      $this->db->insert('fr_users',array('user_id'=>$this->id));
      $this->notifications = $this->notifications.$this->defaultNotifications();
      $this->db->update('users',array('notifications'=>$this->notifications),array('id'=>$this->id));
    }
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
  public static function filterOptions($filter,$params = NULL)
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
          return $ci->db->order_by('name','asc')->where( array('type'=>category::$_TYPES['category'], 'fr_ready'=>1) )->get('categories')->result_array();
        break;
        case 'subcategories':
          if( isset($params) )
            return $ci->db->where_in('category_id',$params)->where( array('fr_ready'=>1) )->get('subcategories')->result_array();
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
            return $option['value'];
        }
      }
    }
    return false;
  }

  public function rated($object, $type = 'user', $site = NULL)
  {
    return parent::rated($object,$type,'freelance'); 
  }

}
?>
