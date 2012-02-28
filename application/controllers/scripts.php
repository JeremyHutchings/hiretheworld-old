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

  function createEntryThumb($entryId, $pass = null)
  {
    if( $pass !== '6810006839' )
      return;
    $this->load->model('entry');
    $this->load->library('s3');
    $this->load->helper('s3_auth');

    $this->entry->read($entryId);
    $this->entry->file()->createThumb(350, './application/files/entry.png');
    $this->entry->file()->createThumb(100, './application/files/entry-small.png', 'small_thumb_bucket');
  }

  function saveJob($jobId, $pass = null)
  {
    if( $pass !== '6810006839' )
      return;
    $this->load->model('job');
    $this->job->read($jobId);
    $this->job->save();
  }

  function saveContest($contestId, $pass = null)
  {
    if( $pass !== '6810006839' )
      return;
    $this->load->model('project');
    $this->project->read($contestId);
    $this->project->save();
  }

  function nonzeroledger($pass = null)
  {
    if( $pass !== '6810006839' )
      return;
    $this->output->enable_profiler(true);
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

  function nonzeros($pass = null)
  {
    if( $pass !== '6810006839' )
      return;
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
  function c2l($pass = null)
  {
    if( $pass !== '6810006839' )
      return;
    echo 'started at '.date('Y-m-d H:i:s').'<br /><br />';
    $start_time = time();

    $this->load->model('project');
    $this->load->model('projectwinner', 'winner');
    $this->load->library('operation');
    $contests = $this->project->db->where('start_date IS NOT NULL', null)->where('refunded',0)->get('dt_projects')->result();
    //$contests = $this->project->db->where('id', 1198)->get('dt_projects')->result();
    $p_index = 0;
    $w_index = 0;
    $wp_index = 0;
    $wt_index = 0;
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
      $this->session->unset_userdata('invoice_date');
      $this->session->set_userdata('invoice_date', $this->project->start_date);
      $this->session->unset_userdata('ledger_date');
      $this->session->set_userdata('ledger_date', $contest->start_date);
      $ret = $this->operation->startNewDC( $this->project, $payment_method->id );
      if( $ret['status'] == true )
        $p_index++;
      else
      {
        echo 'Project id '.$this->project->id.' Was not Recorded. <br />';
        exit;
      }
      foreach( $this->project->winners() as $winner )
      {
        $wt_index++;
        $this->winner->load($winner);
        $this->session->unset_userdata('ledger_date');
        if( $this->winner->confirmed )
          $this->session->set_userdata('ledger_date', $this->winner->confirmed);
        else
        {
          $date = strtotime($contest->start_date.' + '.$contest->length.' days');
          $date = date('Y-m-d H:i:s', $date);
          $this->session->set_userdata('ledger_date', $date );
        }
        $ret = $this->operation->payDCWinner( $this->winner );
        if( $ret['status'] == true )
          $w_index++;
        else
          echo 'Winner id '.$this->winner->id.' Was not recorded in the held status<br />';
        if( $this->db->where('source_id', $this->winner->id)->where('type',5)->where('funded',1)->get('payments')->num_rows == 1 )
        {
          $ret = $this->operation->payDCWinner( $this->winner, false );
          if( $ret['status'] == true )
            $wp_index++;
          else
            echo 'Winner id '.$this->winner->id. ' was not recorded in the released status<br />';
        }
        else
          echo 'Winner id '.$this->winner->id. ' was not released, because it wasnt found in the payments table.<br />';
      }
    }
    echo $p_index .' out of '.count($contests).' projects were recorded<br />';
    echo $w_index.' out of '.$wt_index.' winners were queued<br />';
    echo $wp_index.' out of '.$wt_index.' winners were released<br /><br />';

    echo 'ended at '.date('Y-m-d H:i:s').'<br /><br />';
    $end_time = time();

    echo 'Script took '.( $end_time - $start_time ).' seconds';
  }

  /*
  * Read all the job postings and make records in the
  * ledger table
  */
  function j2l($pass = null)
  {
    if( $pass !== '6810006839' )
      return;
    echo 'started at '.date('Y-m-d H:i:s').'<br /><br />';
    $start_time = time();

    $this->load->model('job');
    $this->load->library('operation');
    $jobs = $this->job->db->where('publish_date IS NOT NULL', null)->where('budget_type_id > ',7)->get('fr_jobs')->result();
    //$jobs = $this->job->db->where('id', 363)->get('fr_jobs')->result();

    $j_index = 0;
    $j_total = 0;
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
      $this->session->unset_userdata('invoice_date');
      $this->session->set_userdata('invoice_date', $this->job->publish_date);
      $this->session->unset_userdata('ledger_date');
      $this->session->set_userdata('ledger_date', $this->job->publish_date);
      $ret = $this->operation->postNewJob( $this->job, $payment_method->id );
      if( $ret['status'] == true )
        $j_index++;
      else
        echo 'job id '.$this->job->id.' was not recorded<br />';
    }
    echo $j_index .' out of '.count($jobs).' jobs were recoreded.<br /><br />';

    echo 'ended at '.date('Y-m-d H:i:s').'<br /><br />';
    $end_time = time();

    echo 'Script took '.( $end_time - $start_time ).' seconds';
  }

  /*
  * Transfer all assignment payments to the ledger model
  *
  */
  function a2l($pass = null)
  {
    if( $pass !== '6810006839' )
      return;
    echo 'started at '.date('Y-m-d H:i:s').'<br /><br />';
    $start_time = time();

    $this->load->model('assignment');
    $this->load->library('operation');
    $assignments = $this->assignment->all();
    //$assignments = $this->assignment->db->where('id', 31)->get('fr_assignments')->result();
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
        if( $payment->in_ledger == 0 )
        {
          $p_index++;
          $this->session->unset_userdata('invoice_date');
          $this->session->set_userdata('invoice_date', $payment->date);
          $this->session->unset_userdata('ledger_date');
          $this->session->set_userdata('ledger_date', $payment->date);
          $ret = $this->operation->payFRContractor( $this->assignment, round($payment->amount,2), $payment->date, $payment_method->id );
          if( $ret['status'] )
            $a_index++;
          else
            echo 'Assignmetn id '.$this->assignment->id.' for payment '.$payment->amount.' was not recorded<br />';
        }
        else
          echo 'Assignmetn id '.$this->assignment->id.' for payment '.$payment->id.' was not recorded because its already in ledger<br />';
      }
    }
    echo $a_index.' out of '.$p_index.' payments<br /><br />';

    echo 'ended at '.date('Y-m-d H:i:s').'<br /><br />';
    $end_time = time();

    echo 'Script took '.( $end_time - $start_time ).' seconds';
  }

  function fixWithdrawals($pass = null)
  {
    if( $pass !== '6810006839' )
      return;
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
  function w2l($pass = null, $wid = null)
  {
    if( $pass !== '6810006839' )
      return;

    if (is_null($wid))
    {
      return;
    }

    echo 'started at '.date('Y-m-d H:i:s').'<br /><br />';
    $start_time = time();

    $this->load->model('withdrawal');
    $this->load->library('operation');
    $this->load->model_only('ledger');
    $this->load->model('invoice');
    $withdrawals = $this->withdrawal->get( array('id'=>$wid) );
    //$withdrawals = $this->withdrawal->all();
    $t_index = count( $withdrawals );
    $w_index = 0;
    foreach( $withdrawals as $withdrawal )
    {
      $this->withdrawal->load( $withdrawal );
      $payment_rec = $this->db->where('source_id', $this->withdrawal->id)->where('type',4)->get('payments');
      if( $payment_rec->num_rows > 0 )
      {
        $payment_rec = $payment_rec->row();
        if( $payment_rec->amount != $this->withdrawal->amount + $this->withdrawal->fee( $this->withdrawal->method()->type, $this->withdrawal->date ) )
          echo 'Withdrawal id '.$this->withdrawal->id.' says '.( $this->withdrawal->amount + $this->withdrawal->fee( $this->withdrawal->method()->type, $this->withdrawal->date ) ) .' But payment id '. $payment_rec->id.' says '.$payment_rec->amount.'<br />';
        if( $payment_rec->in_ledger == 0 )
        {
          $this->session->unset_userdata('ledger_date');
          $this->session->set_userdata('ledger_date', $this->withdrawal->date);
          $this->session->unset_userdata('invoice_date');
          $this->session->set_userdata('invoice_date', $this->withdrawal->date);
          $ret = $this->operation->requestWithdrawal( $this->withdrawal );
          if( $ret['status'] == true )
            $w_index++;
          else
          {
            echo 'Withdrawal id '.$this->withdrawal->id.' was not recorded.<strong> <a href="'.site_url('admin/loginAs/'.$this->withdrawal->user_id).'">User Id</a>: '. $this->withdrawal->user_id. '</strong> and <strong> Balance: '.ledger::balance($this->withdrawal->user_id).'</strong> and tried to withdraw <strong>'.$this->withdrawal->amount.'</strong><br />';
          }
        }
        else
        {
          $this->invoice->read( array('payment_id'=>$this->withdrawal->id) );
          if( $this->invoice->db->where('invoice_id', $this->invoice->id)->get('ledger')->num_rows > 0 )
            echo 'Didnt record withdrawal'.$this->withdrawal->id.' for payment '.$payment_rec->id.' becuase its already in ledger<br />';
          else
          {
            $this->session->unset_userdata('ledger_date');
            $this->session->set_userdata('ledger_date', $this->withdrawal->date);
            $ret = $this->operation->requestWithdrawal( $this->withdrawal, $this->invoice->id );
            if( $ret['status'] == true )
              $w_index++;
            else
            {
              echo 'Withdrawal id '.$this->withdrawal->id.' was not recorded.<strong> <a href="'.site_url('admin/loginAs/'.$this->withdrawal->user_id).'">User Id</a>: '. $this->withdrawal->user_id. '</strong> and <strong> Balance: '.ledger::balance($this->withdrawal->user_id).'</strong> and tried to withdraw <strong>'.$this->withdrawal->amount.'</strong><br />';
            }
          }
        }
      }
      else
      {
        $this->withdrawal->delete();
        echo '<strong>Deleted id '.$this->withdrawal->id.' from database</strong><br /><br />';
        $t_index--;
      }
    }
    echo $w_index .' out of '.$t_index.' was recorded<br /><br />';

    echo 'ended at '.date('Y-m-d H:i:s').'<br /><br />';
    $end_time = time();

    echo 'Script took '.( $end_time - $start_time ).' seconds';
  }

  /*
  * Add credit to accounts to balance things like refunded contests
  *
  *
  */
  function fixCredits($pass = null)
  {
    if( $pass !== '6810006839' )
      return;
    $this->load->model('ledger');
    $credits = array(
      array('amount'=>180, 'user_id'=>2008, 'note'=>'Prize for refunded contest Holistic Hount'),
      array('amount'=>20, 'user_id'=>2078, 'note'=>'Prize for refunded contest SqueezeEase Therapy'),
      array('amount'=>1.05,'user_id'=>2743, 'note'=>'Credit card payment to verify payment method'),
      array('amount'=>2.12,'user_id'=>2594, 'note'=>'Credit card payment to verify payment method'),
      array('amount'=>1.48,'user_id'=>2471, 'note'=>'Credit card payment to verify payment method'),
      array('amount'=>1.98,'user_id'=>2369, 'note'=>'Credit card payment to verify payment method'),
      array('amount'=>2.63,'user_id'=>1703, 'note'=>'Credit card payment to verify payment method'),
      array('amount'=>1.82,'user_id'=>70, 'note'=>'Credit card payment to verify payment method'),
      array('amount'=>2,'user_id'=>2, 'note'=>'Credit card payment to verify payment method'),
      array('amount'=>2,'user_id'=>2, 'note'=>'Credit card payment to verify payment method'),
      array('amount'=>248.72,'user_id'=>5874, 'note'=>'Extra payment submitted with the web design contest. Will be used towards freelance work'),
      array('amount'=>10,'user_id'=>6541, 'note'=>'Credit card payment to verify payment method'),
      array('amount'=>10,'user_id'=>6658, 'note'=>'Credit card payment to verify payment method'),
      array('amount'=>10,'user_id'=>6871, 'note'=>'Credit card payment to verify payment method'),
      array('amount'=>10,'user_id'=>6909, 'note'=>'Credit card payment to verify payment method'),
      array('amount'=>10,'user_id'=>6936, 'note'=>'Credit card payment to verify payment method'),
    );
    $index = 0;
    $this->load->model('invoice');
    foreach( $credits as $credit )
    {
      $this->invoice->clear();
      $this->invoice->setModified();
      $this->invoice->setCreated();
      $this->invoice->secondary_user_id = $credit['user_id'];
      $this->invoice->project_id = null;
      $this->invoice->note = $credit['note'];
      $this->invoice->amt_total = $credit['amount'];
      $this->invoice->amt_freelancer = $credit['amount'];
      $this->invoice->action =  Invoice::$_ACTION['subsystem_system'] | Invoice::$_ACTION['rel_system'] | Invoice::$_ACTION['sys_default'];
      $this->invoice->status = Ledger::$_STATUS['completed'];
      $this->invoice->save();
      if( ledger::transfer( $credit['amount'], null, null, ledger::$_TYPE['default'], null, $credit['user_id'], null, ledger::$_TYPE['default'], null, null, $credit['note'], $this->invoice->id ) )
        $index++;
      else
        echo 'failed to record '.$credit['amount'].' for '.$credit['user_id'].'<br />';
    }
    if( ledger::transfer( 0.24, 3476, 1895, ledger::$_TYPE['taxes'], null, 3476, null, ledger::$_TYPE['default'], null, null, 'Crediting back the extra tax charge', 45) )
      $index++;
    if( ledger::transfer( 0.50, 1447, 1880, ledger::$_TYPE['taxes'], null, 1447, null, ledger::$_TYPE['default'], null, null, 'Crediting back the extra tax charge', 35) )
      $index++;
    echo 'Fixed '.$index.' crdits';
  }

  function balance($user_id, $pass = null)
  {
    if( $pass !== '6810006839' )
      return;
    $this->load->model_only('ledger');
    echo ledger::balance($user_id);
  }

  function createSecurityQuestions($pass = null)
  {
    if( $pass !== '6810006839' )
      return;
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

  function renameCommentFiles($pass = null)
  {
    if( $pass !== '6810006839' )
      return;
    $this->load->model('file');

    $results = $this->db->from('files')->where('type', 9)->get()->result();
    foreach ($results as $result)
    {
      // only need to process files that don't already have a '/'
      // because those have not been renamed yet.
      $this->file->load($result);
      if (strpos($this->file->hashed_name, '/') === false)
      {
        // modify hashed name to be used for s3
        $hash = $this->file->hashed_name;
        $hash = preg_replace('/(\.\w+)$/', '', $hash);

        $hashed_name = $hash . '/' . $this->file->name;
        $this->file->renameToS3($hashed_name);
      }

    }
  }

  function fix_5119($pass = null)
  {
    if( $pass !== '6810006839' )
      return;

    // fix invoices
    $this->load->model_only('Ledger');
    $this->load->model('invoice', 'invoice', true);

    // fix for withdrawal lines
    $this->db->set('amt_freelancer', 'amt_total - amt_htw', false)->where('note like', 'Withdrawing money to %')->update('invoices');
    $this->db->set('status', Ledger::$_STATUS['external'])->where('status', Ledger::['completed'])->where('note like', 'Withdrawing money to %')->update('invoices');

    // unfail the following invoices
    $invoices = array(1303, 1305, 1307, 1309, 1311);
    foreach ($invoices as $invoice_id)
    {
      $this->invoice->read($invoice_id);
      if ($this->invoice->exists())
      {
        echo "<p>$invoice_id</p>";

        // unfail affected transactions
        $this->invoice->action &= ~(Invoice::$_ACTION['flag_fail']);
        $this->invoice->status = Ledger::$_STATUS['completed'];
        $this->invoice->save();

        // create new ledger rows to transfer amounts into user default
        $transaction_ids = Ledger::transfer($this->invoice->amt_total, $this->invoice->user_id, null, Ledger::$_TYPE['xdebit'], Ledger::$_ATTR['default'], $this->invoice->user_id, null, Ledger::$_TYPE['default'], null, null, 'fix_5119', $this->invoice->id + 1);

        $this->db->set('modified', $this->invoice->created)->where_in('transaction_id', $transaction_ids)->update('ledger');
        $this->db->set('payment_method_id', 530)->where('id = transaction_id')->where_in('transaction_id', $transaction_ids)->update('ledger');

        // create new ledger rows to transfer amounts into user project
        $transaction_ids = Ledger::transfer($this->invoice->amt_total, $this->invoice->user_id, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], $this->invoice->user_id, $this->invoice->project_id, Ledger::$_TYPE['default'], null, null, 'fix_5119', $this->invoice->id);

        // do split transfers

        // fee
        $transaction_ids += Ledger::transfer($this->invoice->amt_htw, $this->invoice->user_id, $this->invoice->project_id, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], $this->invoice->user_id, $this->invoice->project_id, Ledger::$_TYPE['fees'] | Ledger::$_TYPE['wage'], null, null, 'fix_5119', $this->invoice->id);
        $transaction_ids += Ledger::transfer($this->invoice->amt_htw, $this->invoice->user_id, $this->invoice->project_id, Ledger::$_TYPE['fees'] | Ledger::$_TYPE['wage'], Ledger::$_ATTR['default'], null, $this->invoice->project_id, Ledger::$_TYPE['fees'] | Ledger::$_TYPE['wage'], null, null, 'fix_5119', $this->invoice->id);
        $transaction_ids += Ledger::transfer($this->invoice->amt_htw, null, $this->invoice->project_id, Ledger::$_TYPE['fees'] | Ledger::$_TYPE['wage'], Ledger::$_ATTR['default'], null, null, Ledger::$_TYPE['fees'] | Ledger::$_TYPE['wage'], null, null, 'fix_5119', $this->invoice->id);
        $transaction_ids += Ledger::transfer($this->invoice->amt_htw, null, null, Ledger::$_TYPE['fees'] | Ledger::$_TYPE['wage'], Ledger::$_ATTR['default'], null, null, Ledger::$_TYPE['default'], null, null, 'fix_5119', $this->invoice->id);

        // tax
        $transaction_ids += Ledger::transfer($this->invoice->amt_tax, $this->invoice->user_id, $this->invoice->project_id, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], $this->invoice->user_id, $this->invoice->project_id, Ledger::$_TYPE['taxes'], null, null, 'fix_5119', $this->invoice->id);
        $transaction_ids += Ledger::transfer($this->invoice->amt_tax, $this->invoice->user_id, $this->invoice->project_id, Ledger::$_TYPE['taxes'], Ledger::$_ATTR['default'], null, $this->invoice->project_id, Ledger::$_TYPE['taxes'], null, null, 'fix_5119', $this->invoice->id);
        $transaction_ids += Ledger::transfer($this->invoice->amt_tax, null, $this->invoice->project_id, Ledger::$_TYPE['taxes'], Ledger::$_ATTR['default'], null, null, Ledger::$_TYPE['taxes'], null, null, 'fix_5119', $this->invoice->id);
        $transaction_ids += Ledger::transfer($this->invoice->amt_tax, null, null, Ledger::$_TYPE['taxes'], Ledger::$_ATTR['default'], null, null, Ledger::$_TYPE['default'], null, null, 'fix_5119', $this->invoice->id);

        // freelancer
        $transaction_ids += Ledger::transfer($this->invoice->amt_freelancer, $this->invoice->user_id, $this->invoice->project_id, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], $this->invoice->secondary_user_id, $this->invoice->project_id, Ledger::$_TYPE['default'], null, null, 'fix_5119', $this->invoice->id);
        $transaction_ids += Ledger::transfer($this->invoice->amt_freelancer, $this->invoice->secondary_user_id, $this->invoice->project_id, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], $this->invoice->secondary_user_id, null, Ledger::$_TYPE['default'], null, null, 'fix_5119', $this->invoice->id);

        $this->db->set('modified', $this->invoice->created)->where_in('transaction_id', $transaction_ids)->update('ledger');
      }

    }

    // unfail the following invoices
    $invoices = array(1713, 1748, 1765, 47);
    foreach ($invoices as $invoice_id)
    {
      $this->invoice->read($invoice_id);
      if ($this->invoice->exists())
      {
        echo "<p>$invoice_id</p>";

        // unfail affected transactions
        $this->invoice->action &= ~(Invoice::$_ACTION['flag_fail']);
        $this->invoice->status = Ledger::$_STATUS['completed'];
        $this->invoice->save();

        // create new ledger rows to withdraw
        $transaction_ids = Ledger::transfer($this->invoice->amt_htw, $this->invoice->user_id, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], $this->invoice->user_id, null, Ledger::$_TYPE['fees'], null, null, 'fix_5119', $this->invoice->id);
        $transaction_ids += Ledger::transfer($this->invoice->amt_htw, $this->invoice->user_id, null, Ledger::$_TYPE['fees'], Ledger::$_ATTR['default'], null, null, Ledger::$_TYPE['fees'], null, null, 'fix_5119', $this->invoice->id);
        $transaction_ids += Ledger::transfer($this->invoice->amt_htw, null, null, Ledger::$_TYPE['fees'], Ledger::$_ATTR['default'], null, null, Ledger::$_TYPE['default'], null, null, 'fix_5119', $this->invoice->id);

        $transaction_ids += Ledger::transfer($this->invoice->amt_freelancer, $this->invoice->user_id, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], $this->invoice->user_id, null, Ledger::$_TYPE['xcredit'], null, null, 'fix_5119', $this->invoice->id);
        $transaction_ids += Ledger::transfer($this->invoice->amt_freelancer, $this->invoice->user_id, null, Ledger::$_TYPE['xcredit'], Ledger::$_ATTR['default'], null, null, Ledger::$_TYPE['xcredit'], null, null, 'fix_5119', $this->invoice->id);

        $this->db->set('modified', $this->invoice->created)->where_in('transaction_id', $transaction_ids)->update('ledger');
        $this->db->set('withdrawal_method_id', 466)->where('type', Ledger::$_TYPE['xcredit'])->where('user_id', $this->invoice->user_id)->where_in('transaction_id', $transaction_ids)->update('ledger');
        $this->db->set('status', Ledger::$_STATUS['external'])->where('type', Ledger::$_TYPE['xcredit'])->where('user_id', null)->where_in('transaction_id', $transaction_ids)->update('ledger');
      }

    }

    $this->fix_5119b($pass);
    $this->fix_5119c($pass);
  }

  function fix_5119b($pass = null)
  {
    if( $pass !== '6810006839' )
      return;

    // fix invoices
    $this->load->model_only('Ledger');
    $this->load->model('invoice', 'invoice', true);

    Ledger::reverseTransactionIds(array(21785, 21787));

    $ledger = $this->load->model_temp('ledger', true);

    $ledger->read(241);
    $ledger->debit = 0.48;
    $ledger->save();

    $ledger->read(242);
    $ledger->credit = 0.48;
    $ledger->save();
  }

  function fix_5119c($pass = null)
  {
    if( $pass !== '6810006839' )
      return;

    // fix invoice ids in withdrawals

    // for user 5119
    $this->db->set('invoice_id', 1713)->where('id', 269)->update('withdrawals');
    $this->db->set('invoice_id', 1748)->where('id', 304)->update('withdrawals');
    $this->db->set('invoice_id', 1765)->where('id', 321)->update('withdrawals');
    $this->db->set('invoice_id', 47)->where('id', 351)->update('withdrawals');

    // misc users
    $this->db->set('invoice_id', 20)->where('id', 341)->update('withdrawals');
    $this->db->set('invoice_id', 31)->where('id', 345)->update('withdrawals');
    $this->db->set('invoice_id', 44)->where('id', 350)->update('withdrawals');
  }


//transfer($amount, $source_user_id, $source_project_id, $source_type, $source_attr, $target_user_id, $target_project_id = null, $target_type = null, $target_attr = null, $currency = null, $note = null, $invoice_id = null, $parent_id = null)

    //Ledger::transfer(0.50, null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], null, null, Ledger::$_TYPE['taxes'], null, null, 'fix1447', 35);
    //Ledger::transfer(0.50, null, null, Ledger::$_TYPE['taxes'], Ledger::$_ATTR['default'], null, 1880, Ledger::$_TYPE['taxes'], null, null, 'fix1447', 35);
    //Ledger::transfer(0.50, null, 1880, Ledger::$_TYPE['taxes'], Ledger::$_ATTR['default'], 1447, 1880, Ledger::$_TYPE['taxes'], null, null, 'fix1447', 35);


}

