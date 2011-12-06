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
    ini_set('memory_limit', '512M');
  }

  function nonzeros()
  {
    $this->load->model('htw_user', 'user');
    $users = $this->user->all();
    foreach( $users as $user )
    {
      $this->user->load( $user );
      if( $this->user->balance() != 0 )
        echo '<a href="'.site_url('admin/loginAs/'.$this->user->id).'">'.$this->user->user_name.'</a> : '. $this->user->balance().'<br />'; 
    }
  }

function subscribeUsersContestExtension()
  {
    $this->load->model('subscription','subscription',true);
    $this->load->model_only('systemlog');
    $this->load->model('project','project',true);
    $this->load->helper('array');
    $project_class = get_class($this->project);

    $message_type = SystemLog::getMessageOffset($project_class, project::$_LOG_TYPES['paid_extension']);

    $subscribed_users_query_result = $this->db->select('user_id')->from('subscriptions')->where('message_type', $message_type)->get()->result();
    $subscribed_users = extract_subelements_from_array($subscribed_users_query_result, 'user_id');
    $users = $this->db->select('id')->from('users')->where_not_in('id', $subscribed_users)->get()->result();

    $i = 0;
    foreach ($users as $user)
    {
      if ($i % 400 == 0)
      {
        set_time_limit( 30 );
      }
      echo $user->id."<br /><br />";
      $this->subscription->add($user->id, $project_class, $message_type);
      $i++;
    }
  }

  /*
  * Read all the design contests and make transfers
  * for every item
  *
  */
  function c2l()
  {
    $this->load->model('project');
    $this->load->model('projectwinner', 'winner');
    $this->load->library('operation');
    $contests = $this->project->db->where('start_date IS NOT NULL', null)->get('dt_projects')->result();
    $index = 1; 
    foreach( $contests as $contest )
    {
      $this->project->load( $contest );
      $this->project->initializeProject($this->project->project_type_id, $this->project->budget_type_id);
      $payment_method = $this->project->owner()->primaryPaymentMethod();
      $this->operation->startNewDC( $this->project, $payment_method->id ); 
      foreach( $this->project->winners() as $winner )
      {
        $this->winner->load($winner); 
        if( $this->db->where('source_id', $this->winner->id)->where('type',5)->where('funded',1)->get('payments')->num_rows == 1 )
        {
          $this->operation->payDCWinner( $this->winner );
          $this->operation->payDCWinner( $this->winner, false );
        }
      }
    }
  }

  /*
  * Read all the job postings and make records in the 
  * ledger table
  */
  function j2l()
  {
    $this->load->model('job');
    $this->load->library('operation');
    $jobs = $this->job->db->where('publish_date IS NOT NULL', null)->get('fr_jobs')->result();
    $index = 1;
    foreach( $jobs as $job )
    {
      $this->job->load( $job );
      $this->job->initialize( $this->job->budget_type_id ); 
      $payment_method = $this->job->owner()->primaryPaymentMethod();
      $this->operation->postNewJob( $this->job, $payment_method->id );
    }
  }

  /*
  * Transfer all withdrawals to the ledger model
  * 
  */
  function w2l()
  {
    $this->load->model('withdrawal');
    $this->load->library('operation');
    $withdrawals = $this->withdrawal->db->get('withdrawals')->result();
    foreach( $withdrawals as $withdrawal )
    {
      $this->withdrawal->load( $withdrawal );
      $this->operation->requestWithdrawal( $this->withdrawal ); 
    }
  }

  /*
  * Transfer all assignment payments to the ledger model
  *
  */
  function a2l()
  {
    $this->load->model('assignment');
    $this->load->library('operation');
    $assignments = $this->assignment->all();
    foreach( $assignments as $assignment )
    {
      $this->assignment->load( $assignment );
      $payment_method = $this->assignment->job()->owner()->primaryPaymentMethod();
      foreach( $this->assignment->payments() as $payment )
        $this->operation->payFRContractor( $this->assignment, $payment->amount, $payment->date, $payment_method->id );
       
    }
  }

}
