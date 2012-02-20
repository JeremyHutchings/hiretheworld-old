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

  function createEntryThumb($entryId)
  {
    $this->load->model('entry');
    $this->load->library('s3');
    $this->load->helper('s3_auth');

    $this->entry->read($entryId);

    $image = $this->s3->getObject($this->entry->name(), $this->entry->file()->type()->bucket);
    $link = './application/tmp/'.$this->entry->name();
    file_put_contents($link, $image);

    $this->entry->createThumb($link);
    unlink($link);
  }

  function saveJob($jobId)
  {
    $this->load->model('job');
    $this->job->read($jobId);
    $this->job->save();
  }

  function saveContest($contestId)
  {
    $this->load->model('project');
    $this->project->read($contestId);
    $this->project->save();
  }

  function nonzeroledger()
  {
    $this->load->model('htw_user', 'user');
    $this->load->model('ledger');
    $users = $this->user->all();
    foreach( $users as $user )
    {
      $this->user->load( $user );
      if( ledger::userBalance($this->user->id) != 0 )
        echo '<a href="'.site_url('admin/loginAs/'.$this->user->id).'">'.$this->user->user_name.'</a> : '. ledger::userBalance($this->user->id).'<br />';
    }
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
    $p_index = 0;
    $w_index = 0;
    $wp_index = 0;
    foreach( $contests as $contest )
    {
      $this->project->load( $contest );
      $this->project->initializeProject($this->project->project_type_id, $this->project->budget_type_id);
      $payment_method = $this->project->owner()->primaryPaymentMethod();
      if( !$payment_method->exists() )
      {
        $this->load->model('paymentmethod','payment_method');
        $payment_method = $this->db->where('user_id', $this->project->owner_id)->get('payment_methods');
        if( $payment_method->num_rows > 0 )
          $this->payment_method->load($payment_method->row());
        else
          $this->payment_method->makeExternal($this->project->owner());

        $payment_method = $this->payment_method;
      }
      if( $this->operation->startNewDC( $this->project, $payment_method->id ) )
        $p_index++;
      else
        echo 'Project id '.$this->project->id.' Was not Recorded. <br />';
      foreach( $this->project->winners() as $winner )
      {
        $this->winner->load($winner);
        if( $this->operation->payDCWinner( $this->winner ) )
          $w_index++;
        else
          echo 'Winner id '.$this->winner->id.' Was not recorded in the held status<br />';
        if( $this->db->where('source_id', $this->winner->id)->where('type',5)->where('funded',1)->get('payments')->num_rows == 1 )
        {
          if( $this->operation->payDCWinner( $this->winner, false ) )
            $wp_index++;
          else
            echo 'Winner id '.$this->winner->id. 'was not recorded in the released status<br />';
        }
      }
    }
    echo $p_index .' out of '.count($contests).' projects were recorded';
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
    $j_index = 0;
    foreach( $jobs as $job )
    {
      $this->job->load( $job );
      $this->job->initialize( $this->job->budget_type_id );
      $payment_method = $this->job->owner()->primaryPaymentMethod();
      if( !$payment_method->exists() )
      {
        $this->load->model('paymentmethod','payment_method');
        $payment_method = $this->db->where('user_id', $this->job->owner_id)->get('payment_methods');
        if( $payment_method->num_rows > 0 )
          $this->payment_method->load($payment_method->row());
        else
          $this->payment_method->makeExternal($this->job->owner());

        $payment_method = $this->payment_method;
      }
      if( $this->operation->postNewJob( $this->job, $payment_method->id ) )
        $j_index++;
      else
        echo 'job id '.$this->job->id.' was not recorded<br />';
    }
    echo $j_index .' out of '.count($jobs).' jobs were recoreded';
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
    $a_index = 0;
    $p_index = 0;
    foreach( $assignments as $assignment )
    {
      $this->assignment->load( $assignment );
      $payment_method = $this->assignment->job()->owner()->primaryPaymentMethod();
      if( !$payment_method->exists() )
      {
        $this->load->model('paymentmethod','payment_method');
        $payment_method = $this->db->where('user_id', $this->assignment->job()->owner_id)->get('payment_methods');
        if( $payment_method->num_rows > 0 )
          $this->payment_method->load($payment_method->row());
        else
          $this->payment_method->makeExternal($this->assignment->job()->owner());

        $payment_method = $this->payment_method;
      }
      foreach( $this->assignment->payments() as $payment )
      {
        $p_index++;
        if( $this->operation->payFRContractor( $this->assignment, $payment->amount, $payment->date, $payment_method->id ) )
          $a_index++;
        else
          echo 'Assignmetn id '.$this->assignment->id.' for payment '.$payment->amount.' was not recorded<br />';
      }
    }
    echo $a_index. ' out of '.$p_index.' were recorded';
  }

  function fixWithdrawals()
  {
    $this->load->model('withdrawal');
    $this->load->model('withdrawalmethod', 'method');
    $withdrawals = $this->withdrawal->db->where('method_id is null', null)->get('withdrawals')->result();
    $i = 0;
    foreach( $withdrawals as $with )
    {
      $this->withdrawal->load( $with );
      $method = $this->db->where('user_id', $this->withdrawal->user_id)->where('deleted', 0)->get('withdrawal_methods');
      if( $method->num_rows > 0 )
      {
        $method = $method->row();
      }
      else
      {
        $this->method->id = null;
        $this->method->user_id = $this->withdrawal->user_id;
        $this->method->type = 1;
        $this->method->date = $this->withdrawal->date;
        $this->method->deleted = 1;
        $this->method->save();
        $method = $this->method;
      }
      $this->withdrawal->method_id = $method->id;
      $this->withdrawal->save();
      $i++;
    }
    echo $i.' out of '.count($withdrawals).' were fixed';
  }

  /*
  * Transfer all withdrawals to the ledger model
  *
  */
  function w2l()
  {
    $this->load->model('withdrawal');
    $this->load->library('operation');
//    $withdrawals = $this->withdrawal->all();
    $withdrawals = $this->withdrawal->db->where('user_id', 2008)->get('withdrawals')->result();
    $t_index = count( $withdrawals );
    $w_index = 0;
    foreach( $withdrawals as $withdrawal )
    {
      $this->withdrawal->load( $withdrawal );
      if( $this->db->where('source_id', $this->withdrawal->id)->where('type',4)->get('payments')->num_rows > 0 )
      {
        if( $this->operation->requestWithdrawal( $this->withdrawal ) )
          $w_index++;
        else
        {
          echo 'Withdrawal id '.$this->withdrawal->id.' was not recorded.<strong> User Id: '. $this->withdrawal->user_id. '</strong><br />';
        }
      }
      else
      {
        $this->withdrawal->delete();
        echo '<strong>Deleted id '.$this->withdrawal->id.' from database</strong><br /><br />';
        $t_index--;
      }
    }
    echo $w_index .' out of '.count($withdrawals).' was recorded';
  }

  function createSecurityQuestions()
  {
    $this->load->model('htw_user', 'user');
    $this->load->model('securityquestion', 'sq');
    $users = $this->user->db->order_by('id')->get('users')->result();
    $i = 0;
    foreach ($users as $user)
    {
      $i++;
      $this->user->load( $user );

      if(
          !$this->user->securityQuestion()->exists() and
          ( count( $this->user->withdrawalMethods() ) > 0 or
            count( $this->user->paymentMethods() ) > 0
          )
        )
      {
        $this->sq->question = 'What is your password';
        $this->sq->answer = $this->user->password;
        $this->sq->user_id = $this->user->id;
        $this->sq->date = date('Y-m-d H:i:s');
        $this->sq->deleted = 0;
        $this->sq->save();
        $this->sq->clear();
      }
    }
    echo 'processed '.$i.' users';
  }

  // Run once to update date columns which have not been set on older items
  // Need for lastmod date for sitemap
  function updateDatabaseDates()
  {
    $this->db->query('UPDATE `fr_jobs` SET `last_change_date` = `close_date` WHERE `last_change_date` IS NULL AND `close_date` IS NOT NULL');
    $this->db->query('UPDATE `fr_jobs` SET `last_change_date` = `estimated_end_date` WHERE `last_change_date` IS NULL AND `estimated_end_date` IS NOT NULL');
    $this->db->query('UPDATE `fr_jobs` SET `last_change_date` = `estimated_start_date` WHERE `last_change_date` IS NULL AND `estimated_start_date` IS NOT NULL');

    $this->db->where('`deleted` = 0 AND `draft` = 0 AND `status` IN (2,3,4) AND id NOT IN (SELECT `source_id` FROM `projects_features` WHERE `feature_id` IN (3, 4, 10, 11, 18))');
    $result = $this->db->get('dt_projects');
    foreach ($result->result() as $row)
    {
      $change_date = $row->start_date;
      $rated_date = $row->last_rated;
      $extend_date = $row->extended;

      $this->db->where(array('project_id' => $row->id));
      $this->db->order_by('date', 'desc');
      $result2 = $this->db->get('dt_entries');
      foreach ($result2->result() as $row2)
      {
        $entry_date = $row2->date;
      }

      if($rated_date > $change_date)
        $change_date = $rated_date;

      if($extend_date > $change_date)
        $change_date = $extend_date;

      if($entry_date > $change_date)
        $change_date = $entry_date;

      $this->db->where(array('project_id' => $row->id, 'deleted' => 0, 'withdrawn' => 0, 'date >' => 0));
      $this->db->query('UPDATE `dt_entries` SET `date` = "'.$change_date.'" WHERE `date` IS NULL AND `project_id`='.$row->id);
    }

    $this->db->query('UPDATE `users` SET `last_active` = `registration_date` WHERE registration_date IS NOT NULL AND `last_active` IS NULL ;');

    $this->db->query('UPDATE fr_jobs SET subcategory_id = NULL WHERE subcategory_id NOT IN (SELECT id FROM skills_and_subcategories)');
    echo "done";
    exit();
  }

  function migrateAvatars()
  {
    echo 'Migrating Avatars';
    $this->load->model('htw_user','user',true);
    $users = $this->db->query("select * from users where avatar_type = 2 and not exists (select * from files where files.source_id = users.id and files.type=14)")->result();

    if( count($users) == 0 )
    {
      echo '...Nothing to do!';
      exit();
    }

    $data = array();
    foreach ($users as $user)
    {
      $id = $user->id;
      $name = $id.'.png';

      $data[] = array
      (
        'name' => $name,
        'hashed_name' => $name,
        'type' => 14,
        'date' => date('Y-m-d H:i:s'),
        'source_id' => $id,
        'owner_id' => $id,
        'status' => 1,
        'mime_type' => 'image/png'
      );
    }
    $this->db->insert_batch('files', $data);
    echo '...Done!';
    exit();
  }

  function migrateEntries()
  {
    ini_set('memory_limit', '2G');
    echo 'Migrating Entries';
    $this->load->model('entry');
    $entries = $this->db->query("select * from dt_entries where not exists (select * from files where files.source_id = dt_entries.id and files.type=13)")->result();

    if( count($entries) == 0 )
    {
      echo '...Nothing to do!';
      exit();
    }

    $data = array();
    foreach( $entries as $entry )
    {
      $id = $entry->id;
      $name = $id.'.png';

      $data[] = array
      (
        'name' => $name,
        'hashed_name' => $name,
        'type' => 13,
        'date' => date('Y-m-d H:i:s'),
        'source_id' => $id,
        'owner_id' => $entry->designer_id,
        'status' => 1,
        'mime_type' => 'image/png'
      );
    }
    $this->db->insert_batch('files', $data);
    echo '...Done!';
    exit();
  }
}
