<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the dt_user model
 *
 * This class manages the table of dt_users.
 *
 * @package Application
 * @subpackage Models
 * @todo verification of documentation (some unsure)
 */
class DT_User extends HTW_User {
  // db attributes;

  /**
   * calls parent constructor to construct a table named dt_users
   */
  function __construct()
  {
    parent::__construct();
  }

  /**
   * returns the date the user was last notified, considering the user's notifications preferences
   *
   * @return string
   */
  public function lastNotified()
  {
    $today = date('N');
    $preferred_days = '';
    $notifications = explode('|', $this->notifications);
    foreach($notifications as $notification)
    {
      if( strpos($notification, '37_') !== false )
        $preferred_days .= str_replace('37_', '', $notification);
    }
    $last = strpos(strval($preferred_days), $today);
    if( $last == 0 )
      $last = strlen($preferred_days);
    $last = $last - 1;
    $last = $preferred_days[$last];
    $time = date('H:i:s');

    $this->load->helper('date_helper');
    foreach( weekDays() as $text_day => $day )
    {
      if( $day == $last )
        $last = strtotime('Last '.$text_day.' '.$time);
    }
    return date('Y-m-d H:i:s', $last);
  }

  /**
   * reads row based on username or email, and creates a dt users object from it
   *
   * @param string $username
   * @return boolean true if the username can be read, otherwise false
   */
  public function readFromUsernameOrEmail($value)
  {
    if( parent::readFromUsernameOrEmail($value) )
    {
      $this->read($this->id);
      return true;
    }
    return false;
  }

  /**
   * makes the user interested in design contests
   */
  public function addInterest()
  {
    if( !$this->db->where('dt_users.user_id = '.$this->id)->get('dt_users')->num_rows() )
      $this->db->insert('dt_users', array('user_id'=>$this->id));
  }

  /**
   * returns an array of a user's design contest entries objects
   *
   * @return array: stdObject
   */
  public function entries()
  {
    $index = '_entries_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $this->$index = $this->db->select('dt_entries.*')->from('dt_entries')->join('users', 'users.id=dt_entries.designer_id')->join('dt_projects', 'dt_projects.id=dt_entries.project_id')->join('dt_projects_winners', 'dt_projects_winners.entry_id=dt_entries.id')->where('dt_entries.private = 0')->where('dt_entries.designer_id = '.$this->id)->where('dt_projects.deleted', 0)->get()->result();
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  /**
   * returns the number of design contest entries which a user has
   *
   * @return integer
   */
  public function numberOfEntries()
  {
    $index = '_number_of_entries_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $this->$index = $this->db->from('dt_entries')->join('users', 'users.id=dt_entries.designer_id')->join('dt_projects', 'dt_projects.id=dt_entries.project_id')->join('dt_projects_winners', 'dt_projects_winners.entry_id=dt_entries.id')->where('dt_entries.private = 0')->where('dt_entries.designer_id = '.$this->id)->where('dt_projects.deleted', 0)->count_all_results();
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  /**
   * returns an array of a user's query objects based on the project, winner, entry, prize, and project type
   *
   * @return array: stdObject
   */
  public function feedback()
  {
    $index = '_won_entries_'.$this->id;
    $CI = &get_instance();
    if( !isset($this->_custom_vars[$index]) )
    {
      $query =
      'SELECT p.id project_id, w.id winner_id, e.id entry_id, p.name project_name, z.amount prize_amount, t.name project_type
        FROM dt_projects_winners w
        JOIN dt_entries e ON w.entry_id=e.id
        JOIN dt_projects p ON p.id=e.project_id
        JOIN dt_prizes z ON z.project_id=e.project_id AND w.prize_rank=z.prize_rank
        JOIN dt_project_types t ON p.project_type_id=t.id
       WHERE e.designer_id = '.$this->id.' AND p.deleted = 0';
      $this->$index = $this->db->query($query)->result();
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  /**
   * returns an array of a user's won design contest objects
   *
   * @return array: stdObject
   */
  public function tourneysWon()
  {
    $index = '_tourneys_won_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $this->$index = $this->db->select('dt_projects.*')->from('dt_projects_winners')->join('dt_entries', 'dt_entries.id=dt_projects_winners.entry_id')->join('dt_projects', 'dt_projects.id=dt_projects_winners.project_id')->where( array('dt_entries.designer_id'=>$this->id, 'dt_projects.deleted'=>0) )->group_by('dt_projects.id')->get()->result();
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  /**
   * returns the number of a user's won design contest objects
   *
   * @return array: stdObject
   */
  public function countTourneysWon()
  {
    $index = '_tourneys_won_count_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $this->_custom_vars[$index] = $this->db
        ->select('COUNT(*) as cnt')
        ->join('dt_entries', 'dt_projects_winners.entry_id = dt_entries.id AND dt_entries.designer_id = '.$this->id)
        ->get('dt_projects_winners')->row()->cnt;
    }
    return $this->_custom_vars[$index];
  }

  /**
   * returns an array of a user's participated design contest objects
   *
   * @return array: stdObject
   */
  public function tourneysParticipated()
  {
    $index = '_tourneys_participated_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $this->$index = $this->db->select('dt_projects.*')->from('dt_entries')->join('dt_projects', 'dt_projects.id=dt_entries.project_id')->where('dt_entries.designer_id = '.$this->id)->where('dt_projects.deleted', 0)->group_by('dt_projects.id')->get()->result();
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  /**
   * returns the number of design contests in which a user has participated
   *
   * @return integer
   */
  public function numberOfTourneysParticipated()
  {
    $index = '_number_of_tourneys_participated_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $this->$index = $this->db->select('count(distinct dt_projects.id) as nom')->from('dt_entries')->join('dt_projects', 'dt_projects.id=dt_entries.project_id')->where('dt_entries.designer_id = '.$this->id)->where('dt_projects.deleted', 0)->get()->row()->nom;
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  /**
   * loads project model and prepares a filter to work with this user's contests
   *
   * @param string $status job status
   * @access protected
   * @return array
   */
  protected function contestFilter($user_type, $status)
  {
    $CI = &get_instance();
    $CI->load->model('project', 'project', true);

    $filter = array(
      'status'    => $status,
      'dt_projects.deleted'   => 0
    );

    if( strtolower($user_type) == 'client' )
      $filter['owner_id'] = $this->id;
    else
      $filter['provider_id'] = $this->id;

    return $filter;
  }

  /**
   * Returns all contests owned by this user with optional contest status in parameter
   *
   * @param string $status job status
   * @access public
   * @return array
   */
  public function contests($user_type = 'client', $status = 'all', $order_by = null, $limit = null)
  {
    if( !$this->exists() ) return array();
    $CI = &get_instance();
    $filter = $this->contestFilter($user_type, $status);
    return $CI->project->get($filter, $order_by, $limit);
  }

  /**
   * Counts the number of contests owned by this user with optional contest status in parameter
   *
   * @param mixed $status
   * @access public
   * @return integer
   */
  public function numberOfContests($user_type = 'client', $status = 'all')
  {
    if( !$this->exists() ) return 0;
    $CI = &get_instance();
    $filter = $this->contestFilter($user_type, $status);
    return $CI->project->count($filter);
  }

  /**
   * returns an array of a user's five most recent project objects
   *
   * @return array: stdObject
   */
  public function recentProjects()
  {
    if( $this->hasRole('provider') )
    {
      return $this->db->select('dt_projects.*')->join('dt_entries', 'dt_entries.project_id=dt_projects.id')->where('dt_entries.designer_id = '.$this->id)->group_by('dt_projects.id')->limit(5)->order_by('dt_projects.start_date', 'DESC')->get('dt_projects')->result();
    }
    else
    {
      return $this->db->select('dt_projects.*')->where('dt_projects.owner_id = '.$this->id)->limit(5)->order_by('dt_projects.start_date', 'DESC')->get('dt_projects')->result();
    }
  }

  /**
   * returns an array of design contest objects owned by this user
   *
   * @return array: stdObject
   */
  public function tourneysStarted()
  {
    if( !isset($this->_custom_vars['_tourneysStarted']) )
    {
      $result = $this->db->select('dt_projects.*')->from('dt_projects')->where( array('dt_projects.owner_id'=>$this->id, 'start_date !='=>'null') )->where('dt_projects.deleted', 0)->get();
      $this->_custom_vars['_tourneysStarted'] = true;
      $this->_tourneysStarted = $result->result();
    }
    return $this->_tourneysStarted;
  }

  /**
   * returns the number of design contest objects owned by this user
   *
   * @return integer
   */
  public function numberOfTourneysStarted()
  {
    return count($this->tourneysStarted());
  }

  /**
   * checks if a user will have a future project
   *
   * @return boolean true if the user will have a future project, otherwise false
   */
  public function futureProject()
  {
    $query = '
      SELECT *
      FROM dt_projects
      WHERE start_date IS null
      AND owner_id = '.$this->id.'
      ORDER BY id desc
      LIMIT 1';
    $result = $this->db->query( $query );
    if( $result->num_rows() > 0 )
    {
      $result = $result->row();
      $index = '_project_'.$this->id;
      $name = $index.'_model';
      $CI = & get_instance();
      $CI->load->model('project', $name, true);
      $CI->$name->load($result);
      return $CI->$name;
    }
    return false;
  }

  /**
   * checks if a user can view a project or entry
   *
   * @param object $object
   * @return boolean true if the user can view the project or entry, otherwise false
   */
  public function canView($object)
  {

    // object is a project
    if( get_class($object) == 'Project' )
    {
      if( $object->has('nda') )
      {

        if( $this->signedNDA( $object ) )
          return true;
        else
          return false;
      }
      elseif ( $object->has('see') and !$this->loggedIn() )
        return false;
      else
      {
        return true;
      }
    }
    // object is an entry
    elseif( get_class($object) == 'Entry' )
    {
      if( $this->owns($object->project()) )
        return true;
      elseif( !$object->project()->has('ps') or $object->project()->ended() )
        return true;
      elseif( $object->designer_id == $this->id )
        return true;
      else
        return false;
    }
  }

  /**
   * checks if a user can view the ratings of a project
   *
   * @param object $project
   * @return boolean true if the user can view the ratings, otherwise false
   */
  public function canViewRatings($project)
  {
    if( $project->winnersSelected() )
      return true;
    elseif( $this->owns($project) )
      return true;
    else
      return false;
  }

  /**
   * checks if a user designed for a project
   *
   * @param object $project
   * @return boolean true if the user designed for the project
   */
  public function designedFor($project)
  {
    $index = '_designed_for_'.$this->id.'_'.$project->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $this->$index = $this->db->where( array('dt_entries.project_id'=>$project->id, 'dt_entries.designer_id'=>$this->id) )->get('dt_entries')->num_rows() > 0;
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  /**
   * checks if a user won a project
   *
   * @param object $project
   * @return boolean true if the user won the project
   */
  public function wins($project)
  {
    $index = '_user_wins_proejct_'.$this->id.'_'.$project->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      if($this->isAdministrator())
        $this->$index = true;
      else
        $this->$index = $this->db->select('dt_projects_winners.id')->from('dt_projects_winners')->join('dt_entries', 'dt_entries.id=dt_projects_winners.entry_id')->where( array('dt_projects_winners.project_id'=>$project->id, 'dt_entries.designer_id'=>$this->id) )->get()->num_rows() > 0;
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  /**
   * checks if a user is watching a project
   *
   * @param object $project
   * @return boolean true if the user is watching the project, otherwise false
   */
  public function watches($project)
  {
    $query = "
      SELECT *
      FROM dt_projects_watchers
      WHERE project_id = '".$project->id."'
      AND designer_id='".$this->id."'";

    $result = $this->db->query( $query );
    return $result->num_rows() == 1;
  }

  /**
   * checks if a user has signed a project's non-disclosure agreement
   *
   * @param object $project
   * @return boolean true if the user has signed the agreement, otherwise false
   */
  public function signedNDA($project)
  {
    if( $this->owns($project) )
    {
      return true;
    }
    else
    {
      $result = $this->db->from('dt_ndas')->where( array('designer_id'=>$this->id, 'project_id'=>$project->id) )->get();
      return $result->num_rows() == 1;
    }
  }

  /**
   * returns an array of a user's logo objects
   *
   * @return array: stdObject
   */
  public function firmLogos()
  {
    $result = $this->db->from('dt_clients_logos')->where( array('user_id'=>$this->id) )->get();
    return $result->result();
  }

  /**
   * adds a logo's data into the dt_clients_logos table
   *
   * @param array $data
   */
  public function saveLogo($data)
  {
    $this->db->insert('dt_clients_logos', array( 'user_id'=>$this->id, 'image'=>$data['file_name'], 'name'=>$data['orig_name'] ));
  }

  /**
   * gets a logo object
   *
   * @param string $image
   */
  public function getLogo($image)
  {
    $result = $this->db->select('dt_clients_logos.image')->from('dt_clients_logos')->where( array('user_id'=>$this->id, 'image'=>$image) )->get();
    $result = $result->result();
    $result = $result[0]->image;
  }

  /**
   * deletes a logo's data in the dt_clients_logos table
   *
   * @param string $image
   */
  public function deleteLogo($image)
  {
    $this->db->delete('dt_clients_logos', array('user_id'=>$this->id, 'image'=>$image));
  }

  /**
   * updates a user's last visit date to a project in the dt_projects_watchers table if s/he watches the project
   *
   * @param object $project
   */
  public function setVisit($project)
  {
    if( $this->watches($project) )
    {
      $this->db->update('dt_projects_watchers', array('last_visit'=>date('Y-m-d H:i:s')), array('project_id'=>$project->id, 'designer_id'=>$this->id));
    }
  }

  /**
   * records that a user is watching a project by adding his/her last visit date into the dt_projects_watchers table
   *
   * @param object $project
   */
  public function watch($project)
  {
    $this->db->delete( 'dt_projects_watchers', array( 'project_id'=>$project->id, 'designer_id'=>$this->id ) );
    $this->db->insert( 'dt_projects_watchers', array('project_id'=>$project->id, 'designer_id'=>$this->id, 'last_visit'=>date('Y-m-d H:i:s')) );
  }

  /**
   * deletes a user's data in the dt_projects_watchers table to indicate s/he has stopped watching a project
   *
   * @param object $project
   */
  public function stopWatching($project)
  {
    $this->db->delete('dt_projects_watchers', array('project_id'=>$project->id, 'designer_id'=>$this->id));
  }

  public function rated($object, $type = 'user', $site = 'designtourney')
  {
    return parent::rated($object, $type, $site);
  }

  /**
   * this is now called in both design contests and idea contests, it will return the number of entries for a specific project,
   * the daily flag set to true will restrict it so it counts entries since the beginning of the day
   * ie if it is july 7th 16:45:21 it will count entries since july 7th 00:00:00
   *
   * @params project object $project, bool $daily
   * @return int
   */
  public function entriesPerProject($project, $daily = false)
  {
    if ( $daily )
    {
      $last_24_hours = date( 'Y-m-d H:i:s', strtotime('-24 hours') );
      $this->db->where( array( 'date >=' => $last_24_hours ) );
    }
    $this->db->where( array(  'designer_id' => $this->id,
                              'project_id' => $project->id,
                              'deleted' => 0) );

    return $this->db->count_all_results('dt_entries');
  }

   /**
   * returns an array of design projects that the user must be notified about
   *
   * @return array: stdObject
   */
  public function newProjects()
  {
    $ci = & get_instance();
    $ci->load->model('category');
    $ci->load->model('project');
    return $this->db->select('dt_projects.*')
      ->select('ADDDATE(dt_projects.start_date, dt_projects.length) as end_date', false)
      ->join('dt_project_types', 'dt_project_types.id=dt_projects.project_type_id')
      ->join('categories', 'dt_project_types.category_id=categories.id')
      ->where('categories.type', category::$_TYPES['dt_project'])
      ->where('dt_projects.start_date >=', $this->lastNotified())
      ->where('dt_projects.status', project::$_STATUS['Open'])
      ->where('ADDDATE(dt_projects.start_date, dt_projects.length) >', date('Y-m-d H:i:s'))
      ->where('dt_projects.deleted', 0)
      ->order_by('end_date', 'desc')
      ->get('dt_projects')
      ->result();
  }

  /**
   * returns the number of design contests which a user has won
   *
   * @return integer
   */
  public function numberOfTourneysWon()
  {
    $index = '_number_of_tourneys_won_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $this->$index = $this->db->select('count(distinct dt_projects.id) as nom')->from('dt_projects_winners')->join('dt_entries', 'dt_entries.id=dt_projects_winners.entry_id')->join('dt_projects', 'dt_projects.id=dt_projects_winners.project_id')->where( array('dt_entries.designer_id'=>$this->id, 'dt_projects.deleted'=>0))->get()->row()->nom;
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  /**
  * Returns true if this user has won a contest
  * and is required to complete wrap up
  *
  */
  public function mustCompleteWrapUp( $project )
  {
    if( $this->owns( $project ) )
      return true;
    elseif( !$this->wins( $project ) )
      return false;
    else
    {
      $budgetType = $project->budgetType();
      $number_of_winners = count( $project->winners() );
      // Return true if the user owns any of the winning entries, and the prize
      // for the winner is bigger than the minimum
      for( $i = 1; $i <= $number_of_winners; $i++ )
      {
        if( $this->owns( $project->winners($i)->entry() ) and $project->prize( $project->winners($i)->prize_rank )->amount >= $project->minimumPrize() * $budgetType['prize_multiplier'] )
        {
          return true;
        }
      }
      return false;
    }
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
}
