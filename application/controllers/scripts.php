<?
/**
 * the scripts controller
 *
 * Manages admin/maintanance scripts
 *
 * @package HTW-Admin
 * @subpackage scripts
 */
class Scripts extends CI_Controller {

  function __construct()
  {
    parent::__construct();
    $this->config->setSite('hiretheworld');
    // ini_set('memory_limit', '64M');
  }

  function createFilters()
  {
    $this->load->model('htw_user', 'user');
    $this->load->model('userfilter', 'filter');

    // Get a list of all contractors
    /*$dt_users = $this->db->select('users.*')
      ->from('users')
      ->join('dt_entries', 'dt_entries.designer_id = users.id')
      ->where('dt_entries.extension IS NOT NULL', NULL)
      ->group_by('users.id')
      ->get()
      ->result();

    // Loop through the contractors and create a filter for them
    foreach( $dt_users as $user )
    {
      $this->user->load( $user ); 
      $this->user->addDefaultSubscription('DESIGN', 'Open Design Contests'); 
    } */

    $fr_users = $this->db->select('users.*')
      ->from('users')
      ->join('fr_candidates', 'fr_candidates.provider_id = users.id')
      ->where('users.user_name', 'aafrooze')
      ->group_by('users.id')
      ->get()
      ->result(); 

    foreach( $fr_users as $user )
    {
      $this->user->load( $user );
      $this->user->addDefaultSubscription('FREELANCE', 'Open Freelance Jobs'); 
    }
    
    /*
    $it_users = $this->db->select('users.*')
      ->from('users')
      ->join('dt_entries', 'dt_entries.designer_id = users.id')
      ->where('dt_entries.extension IS NULL', NULL)
      ->group_by('users.id')
      ->get()
      ->result();

    foreach( $it_users as $user )
    {
      $this->user->load( $user );
      $this->user->addDefaultSubscription('ersu
      
      , 'Open Freelance Jobs'); 
    } */
  }
  
  /*function sendMail()
  {
    ini_set('memory_limit', '64M');
    $this->load->helper('email');
    $this->load->model('htw_user', 'user', true);
    $users = $this->user->db->query('
      select users.*
      from users
      join users_types on users_types.user_id = users.id
      where users_types.type = 2
      group by users.id')->result();
    $data['recipients'] = '';
    $data['from']['email_address'] = 'sam@hiretheworld.com';
    $data['from']['name'] = 'Sam Chan';
    $data['reply_to']['email_address'] = 'sam@hiretheworld.com';
    $data['reply_to']['name'] = 'Sam Chan';
    $data['subject'] = 'A New Way to Find Work!';
    $data['exclude_footer'] = true;
    $br = '';
    foreach( $users as $user )
    {
      $data['recipients'] .= $br . $user->email_address;
      $br = ', ';
    }
    sendMassEmail('emails/tips', $data);
  }*/

}
