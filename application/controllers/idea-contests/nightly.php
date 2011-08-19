<?
/**
 * Nightly
 * 
 * @uses CI_Controller
 * @package Idea-Contests
 */
class Nightly extends CI_Controller {

  function __construct()
  {
    parent::__construct();
    $this->config->setSite('idea_contests');  
    $this->load->helper('email'); 
  }

  function tips($start, $count)
  {
    $counter = 0;
    $this->load->model('dt_user', 'dt_user', true);
    $users = $this->dt_user->db->where( array('user_type_id'=>htw_user::$_USER_TYPES['Provider']) )->order_by('id', 'asc')->limit($count, $start)->get('users')->result();
    foreach($users as $user)
    {
      $this->dt_user = $this->dt_user->load($user);
      if( $this->dt_user->prefers(38) ) // Tips and Tricks notification code == 38
      {
        $counter++;
        $data['user'] = $this->dt_user;
        $data['view'] = 'emails/tips'; 
        $data['subject'] = 'What\'s New at HiretheWorld';
        if( ENVIRONMENT == 'production' )
          sendEmail('tips', $data);
        else
          $this->load->view('emails/tips', $data);
      }
    }
  }
  
  function contestEnded()
  {
    $this->load->model('project', 'project', true);
    $this->load->model('dt_user', 'user', true);
    $start_time = date( 'Y-m-d H:i:s', strtotime('-1 hour') );
    $end_time = date( 'Y-m-d H:i:s');
    $projects = $this->project->get( array('ADDDATE(dt_projects.start_date, dt_projects.length) >'=>$start_time, 'ADDDATE(dt_projects.start_date, dt_projects.length) <='=>$end_time) );
    foreach( $projects as $project )
    {
      $this->project = $this->project->load($project);
      $this->project->status = project::$_STATUS['Wrap Up'];
      $this->project->save();

        $this->load->model('notification', 'notification', true);
        $this->notification->contestEnded($this->project);
    }
  }
    
  function projectsStartedLastDay($day, $start, $count)
  {
    $this->load->model('project', 'project', true);
    $this->load->model('dt_user', 'user', true);
    $users = $this->user->db->where('user_type_id = '.dt_user::$_USER_TYPES['Provider'])->or_where('user_type_id = '.dt_user::$_USER_TYPES['Moderator'])->limit($count, $start)->get('users')->result();
    $yesterday = date('Y-m-j H:i:s', mktime(0, 0, 0, date("m"), date("d") - 1, date("Y")));
    $index = 0;
    $user_count = 0;
    foreach($users as $user )
    {
      $this->user->read($user->id);
      if( $this->user->prefers('37_'.$day) )  // New Projects notification code == 37
      {
        $data['user'] = $this->user;
        $data['projects'] = $this->project->get( array('start_date >='=>$this->user->lastNotified(), 'ADDDATE(dt_projects.start_date, dt_projects.length) >'=>date('Y-m-d H:i:s')), array('end_date'=>'asc') );
        $data['projectObject'] = $this->project;
        $data['view'] = 'emails/new-projects';
        $data['subject'] = 'HiretheWorld Has New Design Contests';
        if( count($data['projects']) > 0 )
          sendEmail($data);
      }
    }
    
  }
  
  private function sendEmail($type, $data)
  {
    if( isset($this->email) )
      $this->email->clear();
    $config = array(
      'protocol' => 'smtp',
      'smtp_host' => 'ssl://edge27.inmotionhosting.com',
      'smtp_port' => 465,
      'smtp_user' => 'sendmail@hiretheworld.com',
      'smtp_pass' => 'i~Vd=d{tJWgS',
      'mailtype'=>'html',
      'newline' => "\r\n"
    );
    $this->load->library('email');
    $this->email->clear();
    $this->email->initialize($config);
    $this->email->from('noreply@hiretheworld.com', 'Hiretheworld Team');
    $this->email->to($data['user']->email_address);
    $this->email->reply_to('noreply@hiretheworld.com', 'Hiretheworld Team');

    if( $type == 'projects-started-last-day' )
    {
      $data['view'] = 'emails/new-projects';
      $this->email->subject('Hiretheworld.com has new design contests');
      $this->email->message( $this->load->view('email', $data, true) );
    }
    elseif( $type == 'contest-complete')
    {
      $data['view'] = 'emails/contest-complete'; 
      $this->email->subject('Your Design Contest has Ended');
      $this->email->message( $this->load->view('email', $data, true) );
    }
    elseif( $type == 'tips' )
    {
      $data['view'] = 'emails/tips'; 
      $this->email->subject('What\'s new at Hiretheworld.com');
      $this->email->message( $this->load->view('email', $data, true) ); 
    }
    return $this->email->send();
  }
  
  private function getUserTypes()
  {
    $this->load->model('userType', 'userType', true);
    $userTypes = $this->userType->all();
    
    foreach($userTypes as $userType)
      $temp[strtolower($userType->name)] = $userType->id;
    
    return $temp;
  }
  
  
}
?>
