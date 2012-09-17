<?php
/**
 * the assignments controller
 *
 * Manages freelance assignments (contracts)
 *
 * @package Freelance
 * @subpackage Contract
 */
class Assignments extends CI_Controller
{
  public function __construct()
  {
    parent::__construct();
    $this->config->setSite('freelance');
    $this->load->helper( array('form', 's3_auth') );
    $this->load->library('form_validation');
    $this->load->library('operation');
    $this->load->model('job', 'job', true);
    $this->load->model('assignment', 'assignment', true);
    $this->load->model('invoice', 'invoice', true);
    $this->load->model_only('Ledger');
  }

  /**
   * helper function that check if the current user can view assignment pages
   *
   * @param  {integer} $id assignment id
   *
   * @return boolean
   */
  protected function canViewAssignment($id)
  {
    $this->assignment->read($id);
    if( $this->assignment->involves($this->auth_user) or $this->auth_user->isAdministrator() )
      return true;
    else
    {
      $this->session->set_usermsg(9, 'Please log in as this job\'s employer or contractor before viewing this page.');
      redirect('users/login');

      // need to exit because this method is called from another method
      exit_cleanup();
    }

  }

  /**
   * generates a list of current user's contracts
   *
   * @param {string} $tab : optional filter by the application status
   */
  public function mine($tab = '')
  {
    if( $this->auth_user->loggedIn() )
    {
      if( empty($tab) )
      {
        if( $this->auth_user->numberOfAssignments('in-progress') > 0 or $this->auth_user->numberOfAssignments('completed') == 0)
          $tab = 'in-progress';
        else
          $tab = 'completed';
      }

      $data['assignmentObject'] = $this->assignment;
      $data['assignments'] = $this->auth_user->assignments($tab);

      $data['page'] = 'assignments';
      $data['view'] = 'assignments/list';
      $data['filter_tab'] = $tab;

      $data['page_title'] = 'My Work';
      $data['page_description'] = '';
      $data['assets'] = get_assets('freelance/list');
      $data['assets']['category'] = 'browse';
      $data['sidebar'] = '';

      $this->load->view('includes/main', $data);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in to continue.');
      redirect('users/login');  // checked message and aware of problems
      return;
    }

  }

  /**
   * default controller function
   */
  public function index()
  {
    $this->mine();
  }

  /**
   * confirm unverified warning (for freelancer)
   *
   * $id is the assignment id
   *
   * @param integer
   */
  public function confirmUnverifiedWarning($id)
  {
    if (!$this->auth_user->exists())
    {
      return;
    }

    $this->assignment->read($id);
    if ((!$this->assignment->exists()) || ($this->auth_user->id != $this->assignment->provider()->id))
    {
      return;
    }

    $this->assignment->warn_unverified = 0;
    $this->assignment->save();
  }

  public function view($id)
  {
    if( $this->auth_user->inContract($id) or $this->auth_user->isAdministrator() )
    {
      $this->assignment->read($id);
      $application = $this->assignment->application();

      if( $application->is('pending') )
      {
        redirect(createFreelanceJobURL($this->job));
        return;
      }

      $this->payments_data($data, $this->assignment);

      $data['amounts'] = $this->operation->rawFRAmountParts($this->assignment, $application->terms()->bid);
      $data['show_tax'] = ($data['amounts']->tax > 0) && ($this->assignment->client()->id == $this->auth_user->id);

      $data['assignment'] = $this->assignment;
      $data['job'] = $this->assignment->job();
      $data['candidate'] = $this->assignment->provider();
      $data['application'] = $application;

      if( $this->assignment->isEnded() )
      {
        $this->load->model('reason');
        $data['provider_ratings'] = $this->assignment->feedbackRatings('provider');
        $data['client_ratings'] = $this->assignment->feedbackRatings('client');
        $data['provider_comments'] = $this->assignment->feedbackComments('provider');
        $data['client_comments'] = $this->assignment->feedbackComments('client');
      }

      $data['assets'] = get_assets('freelance/assignments/view');
      $data['section'] = 'terms';
      $data['page'] = 'terms';
      $data['view'] = 'assignments/view';
      $data['tab_header'] = 'Contract Terms';
      $data['page_title'] = 'Contract &raquo; ' . $this->assignment->application()->_html->title();
      $data['page_description'] = '';

      $this->load->view('includes/main', $data);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as this project\'s employer or freelancer before viewing this page.');
      redirect('users/login');
      return;
    }

  }

  /**
   * populate $data array with payment fields
   * - $data passed in by reference
   *
   * @param array (by reference)
   * @param object
   * @return void
   */
  protected function payments_data(&$data, $assignment)
  {
    $employer_id = $assignment->client()->id;
    $freelancer_id = $assignment->application()->provider_id;
    $project_id = $assignment->project_get_project_id();

    $application = $this->assignment->application();
    $terms = $application->terms();

    $proposed_employer = Ledger::summary($employer_id, $project_id, false, Ledger::$_STATUS['proposed'], null, false, false, false, Ledger::$_ATTR['cancelled'] | Ledger::$_ATTR['completed'] | Ledger::$_ATTR['reversed']);
    $proposed_freelancer = Ledger::summary($freelancer_id, $project_id, false, Ledger::$_STATUS['proposed'], null, false, false, false, Ledger::$_ATTR['cancelled'] | Ledger::$_ATTR['completed'] | Ledger::$_ATTR['reversed']);

    $pending = Ledger::summary(false, $project_id, false, Ledger::$_STATUS['pending'], null, false, false, false, Ledger::$_ATTR['cancelled'] | Ledger::$_ATTR['completed'] | Ledger::$_ATTR['reversed']);
    $pending_escrow = Ledger::summary($employer_id, $project_id, false, Ledger::$_STATUS['pending'], null, false, false, false, Ledger::$_ATTR['cancelled'] | Ledger::$_ATTR['completed'] | Ledger::$_ATTR['reversed']);

    $summary = Ledger::summary($employer_id, $project_id);
    $employer_paid = Ledger::summary($employer_id, $project_id, Ledger::$_TYPE['default'], null, null, Ledger::$_ATTR['default']);
    $freelancer_paid = Ledger::summary($freelancer_id, $project_id);

    $escrow_payment_overlap = ($summary->balance < $proposed_freelancer->credit) ? $summary->balance : $proposed_freelancer->credit;
    $escrow_payment_nooverlap = $summary->balance - $escrow_payment_overlap;
    $payment_escrow_nooverlap = $proposed_freelancer->credit - $escrow_payment_overlap;
    $total_escrow_nooverlap = $proposed_employer->credit + $payment_escrow_nooverlap;

    $escrow_payment_overlap = $this->operation->totalFRAmountParts($assignment, $escrow_payment_overlap);
    $escrow_payment_nooverlap = $this->operation->totalFRAmountParts($assignment, $escrow_payment_nooverlap);
    $payment_escrow_nooverlap = $this->operation->totalFRAmountParts($assignment, $payment_escrow_nooverlap);
    $total_escrow_nooverlap = $this->operation->totalFRAmountParts($assignment, $total_escrow_nooverlap);

    $proposed = $this->operation->totalFRAmountParts($assignment, $proposed_employer->credit + $proposed_freelancer->credit);
    $proposed_employer = $this->operation->totalFRAmountParts($assignment, $proposed_employer->credit);
    $proposed_freelancer = $this->operation->totalFRAmountParts($assignment, $proposed_freelancer->credit);

    $pending = $this->operation->totalFRAmountParts($assignment, $pending->credit);
    $pending_escrow = $this->operation->totalFRAmountParts($assignment, $pending_escrow->credit);
    $summary = $this->operation->totalFRAmountParts($assignment, $summary->balance);

    $to_date = $this->operation->totalFRAmountParts($assignment, $employer_paid->debit);
    $to_date->escrow = $freelancer_paid->credit; // use the exact amount available

    $total = $this->operation->totalFRAmountParts($assignment, $pending->total + $proposed->total + $summary->total + $to_date->total);

    $fixed_term = $terms->job()->isFixed();
    if ($fixed_term)
    {
      $fixed_bid = $this->operation->rawFRAmountParts($assignment, $terms->bid);
      $diff_todate = $this->operation->totalFRAmountParts($assignment, $fixed_bid->total - $to_date->total);
      $diff_total = $this->operation->totalFRAmountParts($assignment, $fixed_bid->total - $total->total);
    }
    else
    {
      $fixed_bid = null;
      $diff_todate = null;
      $diff_total = null;
    }

    // employer and freelancer transaction ids may intersect
    $employer_transaction_ids = Ledger::listTransactionIds($employer_id, $project_id, false, false);
    $freelancer_transaction_ids = Ledger::listTransactionIds($freelancer_id, $project_id, false, false);

    $employer_transaction_ids = (is_array($employer_transaction_ids)) ? $employer_transaction_ids : array();
    $freelancer_transaction_ids = (is_array($freelancer_transaction_ids)) ? $freelancer_transaction_ids : array();
    $transaction_ids = $employer_transaction_ids + $freelancer_transaction_ids;

    $ledger = new stdClass;
    $ledger->employer_paid = $employer_paid;
    $ledger->freelancer_paid = $freelancer_paid;
    $ledger->escrow_payment_overlap = $escrow_payment_overlap;
    $ledger->escrow_payment_nooverlap = $escrow_payment_nooverlap;
    $ledger->payment_escrow_nooverlap = $payment_escrow_nooverlap;
    $ledger->total_escrow_nooverlap = $total_escrow_nooverlap;
    $ledger->proposed = $proposed;
    $ledger->proposed_employer = $proposed_employer;
    $ledger->proposed_freelancer = $proposed_freelancer;
    $ledger->pending = $pending;
    $ledger->pending_escrow = $pending_escrow;
    $ledger->summary = $summary;
    $ledger->to_date = $to_date;
    $ledger->diff_todate = $diff_todate;
    $ledger->diff_total = $diff_total;
    $ledger->total = $total;

    switch ($this->auth_user->id)
    {
      case $employer_id :
        $data['account_balance'] = Ledger::balance($employer_id, null);
        $data['role'] = 'employer';
        break;
      case $freelancer_id :
        $data['account_balance'] = Ledger::balance($freelancer_id, null);
        $data['role'] = 'freelancer';
        break;
    }

    $this->load->model('paymentmethod', 'paymentMethod', true);

    $unverified_payment_methods = $assignment->client()->getUnverifiedPaymentMethods();
    if ($assignment->application()->terms()->isHourly())
    {
      $should_verify = (count($unverified_payment_methods) > 0);
    }
    else
    {
      $should_verify = ($assignment->systemProject()->project_has_unverified_funds != 0);
    }

    $data['employer_id'] = $employer_id;
    $data['freelancer_id'] = $freelancer_id;
    $data['project_id'] = $project_id;

    $data['ledger'] = $ledger;
    $data['fixed_bid'] = $fixed_bid;
    $data['terms'] = $terms;

    $data['should_verify'] = $should_verify;
    $data['unverified_payment_methods'] = ($this->auth_user->id == $employer_id) ? $unverified_payment_methods : array();

    $data['invoice'] = $this->invoice;
    $data['invoices'] = Invoice::projectInvoices($project_id);
    $data['final_invoice'] = Invoice::finalInvoice($project_id);
    $data['final_payment'] = (is_null($data['final_invoice'])) ? 0 : $data['final_invoice']->rawTotal();
    $data['final_total'] = (is_null($data['final_invoice'])) ? 0 : $data['final_invoice']->amt_total;
  }

  public function payments($id)
  {
    if( $this->auth_user->inContract($id) or $this->auth_user->isAdministrator() )
    {
      $this->assignment->read($id);
      $application = $this->assignment->application();

      if( $application->is('pending') )
      {
        redirect(createFreelanceJobURL($this->job));
        return;
      }

      $this->load->model('payment', 'payment', true);

      $this->payments_data($data, $this->assignment);
      $data['show_escrow_buttons'] = true;

      $data['assignment'] = $this->assignment;
      $data['paymentObject'] = $this->payment;
      $data['job'] = $this->assignment->job();
      $data['candidate'] = $this->assignment->provider();
      $data['application'] = $application;

      $data['assets'] = get_assets('freelance/assignments/payments');
      $data['section'] = 'payments';
      $data['page'] = 'payments';
      $data['view'] = 'assignments/view';
      $data['tab_header'] = 'Payment Summary';
      $data['page_title'] = 'Contract &raquo; ' .$this->assignment->application()->_html->title();
      $data['page_description'] = '';

      $this->load->view('includes/main', $data);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as this project\'s employer or freelancer before viewing this page.');
      redirect('users/login');
      return;
    }

  }

  public function discussion($id)
  {
    if( $this->auth_user->inContract($id) or $this->auth_user->isAdministrator() )
    {
      $this->assignment->read($id);
      $application = $this->assignment->application();

      if( $application->is('pending') )
      {
        redirect(createFreelanceJobURL($this->job));
        return;
      }

      $this->load->model('comment', 'comment', true);
      $this->load->model('file', 'file', true);

      $this->payments_data($data, $this->assignment);

      $data['assignment'] = $this->assignment;
      $data['job'] = $this->assignment->job();
      $data['candidate'] = $this->assignment->provider();
      $data['application'] = $application;
      $data['comments'] = $this->comment->application( $application );
      $data['commentObject'] = $this->comment;
      $data['fileObj'] = $this->file;
      $data['system_project_id'] = $data['job']->project_get_project_id();
      $data['employer_id'] = $application->employer_id;
      $data['freelancer_id'] = $application->provider_id;


      $num_new_messages = $this->comment->newApplicationMessages($application, $this->auth_user->id);

      //if we have unseen messages
      if($num_new_messages > 0)
      {
        $this->comment->setSeen($application, $this->auth_user->id);
      }

      $data['assets'] = get_assets('freelance/assignments/discussion');
      $data['section'] = 'discussion';
      $data['page'] = 'discussion';
      $data['view'] = 'assignments/view';
      $data['tab_header'] = 'Messages';
      $data['page_title'] = 'Contract &raquo; ' .$this->assignment->application()->_html->title();
      $data['page_description'] = '';
      $data['IncludeSessionID'] = true;

      $this->load->view('includes/main', $data);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as this project\'s employer or freelancer before viewing this page.');
      redirect('users/login');
      return;
    }

  }

  public function files($id)
  {
    if( $this->auth_user->inContract($id) or $this->auth_user->isAdministrator() )
    {
      $this->assignment->read($id);
      $application = $this->assignment->application();

      $this->auth_user->setVisit($this->assignment);

      if( $application->is('pending') )
      {
        redirect(createFreelanceJobURL($this->job));
        return;
      }

      $this->load->model('comment', 'comment', true);
      $this->load->model('file', 'file', true);

      $this->payments_data($data, $this->assignment);

      $data['assignment'] = $this->assignment;
      $data['application'] = $application;
      $data['job'] = $this->assignment->job();
      $data['candidate'] = $this->assignment->provider();
      $data['comments'] = $this->comment->application( $application );
      $data['commentObject'] = $this->comment;
      $data['fileObj'] = $this->file;
      $data['system_project_id'] = $data['job']->project_get_project_id();
      $data['employer_id'] = $application->employer_id;
      $data['freelancer_id'] = $application->provider_id;

      $data['assets'] = get_assets('freelance/assignments/files');
      $data['section'] = 'files';
      $data['page'] = 'files';
      $data['view'] = 'assignments/view';
      $data['tab_header'] = 'Files';
      $data['page_title'] = 'Contract &raquo; ' .$this->job->title;
      $data['page_description'] = '';
      $data['IncludeSessionID'] = true;

      $this->load->view('includes/main', $data);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as this project\'s employer or freelancer before viewing this page.');
      redirect('users/login');
      return;
    }

  }

  private function getWeek($date)
  {
    $date = strtotime($date);
    $start_time = date('Y-m-d 00:00:00', strtotime('monday this week', $date));
    $end_time = date('Y-m-d 23:59:59', strtotime('sunday this week', $date));
    return array('start'=> $start_time, 'end'=> $end_time);
  }

  private function getMonth($date)
  {
    $date = strtotime($date);

    $day = date('d', $date);
    $month = date('m', $date);
    $year = date('Y', $date);
    $start_time = date('Y-m-d 00:00:00', strtotime($year . '-' . $month.'-01 00:00:00'));
    $end_time = date('Y-m-d 23:59:59', strtotime('-1 second',strtotime('+1 month',strtotime($year . '-' . $month.'-01 00:00:00'))));
    return array('start' => $start_time, 'end' => $end_time);
  }

  public function timeline_ajax($id, $start_date, $time_scale, $page)
  {
    if( $this->auth_user->inContract($id) or $this->auth_user->isAdministrator() )
    {
      $this->assignment->read($id);
      $application = $this->assignment->application();

      $this->load->model('workdiary');

      if( $application->is('pending') )
      {
        return;
      }

      //@todo Clean up
      switch($time_scale)
      {
        default:
        case 'day':
          $start_time = date('Y-m-d 00:00:00', strtotime($start_date));
          $end_time = date('Y-m-d 23:59:59', strtotime($start_date));
        break;
        case 'week':
          $date = $this->getWeek($start_date);
          $start_time = $date['start'];
          $end_time = $date['end'];
        break;
        case 'month':
          $date = $this->getMonth($start_date);
          $start_time = $date['start'];
          $end_time = $date['end'];
        break;
      }

      $today_start = date('Y-m-d 00:00:00', strtotime($start_date));
      $today_end = date('Y-m-d 23:59:59', strtotime($start_date));

      // Convert everything to UTC
      $start_date = dbtime(strtotime($start_date));
      $start_date = convertLocaltoUTCString($start_date);

      $today_start = convertLocaltoUTCString($today_start);
      $today_end = convertLocaltoUTCString($today_end);

      $start_time = convertLocaltoUTCString($start_time);
      $end_time = convertLocaltoUTCString($end_time);

      $this->load->model_temp('systemlog');

      $messages = $this->assignment->getWorkdiary($today_start, $today_end, $page);

      // No data for today, let's try and load another day based on the direction we are going
      $forced = $this->input->get('forced');
      if( count($messages) <= 0 && !$forced )
      {
        $updates = $this->assignment->getClosestUpdate($today_start, $this->input->get('direction'));


        if( count($updates['result']) > 0 )
        {
          $messages = $updates['result'];
          $page = 1;

          $output['new_date'] = date('F d,Y', strtotime($updates['new_date']));

          $today_start = $updates['day_start'];
          $today_end = $updates['day_end'];

          if( $time_scale == 'day' )
          {
            $start_time = $today_start;
            $end_time = $today_end;
          }
          else if( $time_scale == 'week' )
          {
            $date = $this->getWeek($updates['new_date']);
            $start_time = $date['start'];
            $end_time = $date['end'];
          }
          else if ( $time_scale == 'month' )
          {
            $date = $this->getMonth($updates['new_date']);
            $start_time = $date['start'];
            $end_time = $date['end'];
          }
        }
      }

      // @TODO check for more system messages.
      $num_messages = count($messages);

      // We need to manualy check for systemlog messages because of pagination in
      // the timeline. Conditions are:
      //   If we are on the first page we want all logs until end of the day,
      //   otherwise we only want to check until the last message's timestamp
      //
      //   If we have less than 20 messages (MAX_NUMBER_PER_PAGE), meaning we have
      //   loaded everything from this day we want logs from beginning of the day
      //
      //   If we don't have any messages and are not on the first page we should
      //   not load any of the system logs
      if( $page == 1 )
      {
        $messages_end = $today_end;
      }
      else if( $num_messages > 0 )
      {
        $messages_end = $messages[0]->timestamp;
      }
      else
      {
        $messages_end = null;
      }

      if( ($num_messages < 20 && $num_messages > 0) || ($num_messages == 0 && $page == 1) )
      {
        $messages_start = $today_start;
      }
      else if( $num_messages == 0 && $page > 1 )
      {
        $messages_start = null;
      }
      else
      {
        $messages_start = $messages[$num_messages - 1]->timestamp;
      }

      $file_uploads = null;
      if( $messages_end || $messages_start )
      {
        $file_uploads = $application->logMessageList(
          SystemLog::getMessageOffset('Contract', Contract::$_LOG_TYPES['file_uploaded']),
          null,
          array('object_key'=> $application->id, 'modified >=' => convertUTCtoLocalString($messages_start, 'Y-m-d H:i:s', true), 'modified <=' => convertUTCtoLocalString($messages_end, 'Y-m-d H:i:s', true)));
      }

      if( !empty($file_uploads) )
      {
        $messages = array_merge($messages, $file_uploads);
        uasort($messages, array($this, 'sort_updates'));
      }

      // Check if updates belong in the same group
      // timetotals contains total time for each working period
      // first record is defaulted to 0
      $timeTotals = array();
      $timeTotals[] = (object)array(
        'total' => 0,
        'overtime' => 0
      );

      $ot_times = array();

      $last_message = null;
      $last_start_timestamp = null;

      //grouped_updates is in descending order and contains all the records
      $grouped_updates = array();

      // We will add the last end record to working_hours at the end of this for each
      $added_end_record = false;

      $time_worked = $this->assignment->timeWorked(null, false, $today_end, $page);
      $running_total = $time_worked->sum;
      $cap = $this->assignment->contract_terms()->workload * 60 * 60;

      foreach( $messages  as $key => $message)
      {
        // this is a system message
        //  make it into a workdiary object
        if( isset($message->object_key) )
        {
          $message = (object)array(
            'status'       => 3,
            'type'         => workdiary::$_TYPES['system'],
            'timestamp'    => convertLocaltoUTCString($message->modified, 'Y-m-d H:i:s', true),
            'message_type' => $message->message_type,
            'object_key'   => $message->object_key,
            'object_type'  => $message->object_type,
            'message_text' => $message->message_text);

          $messages[$key] = $message;
        }

        // if this is the first record add the end time
        if( (!$added_end_record || count($grouped_updates) == 0) && isset($message->end_timestamp) )
        {
          //create stop record
          $stop = (object)array(
              'status'    => 3,
              'type'      => workdiary::$_TYPES['stop'],
              'timestamp' => $message->end_timestamp);

          // Push stop timestamp to the front of the array
          array_unshift($grouped_updates, $stop);

          $added_end_record = true;
        }

        // Puts the start/end timestamps if there is a gap between the updates
        if( isset($message->end_timestamp)
            && abs(strtotime($message->end_timestamp) - strtotime($last_start_timestamp)) > 30
            && $last_start_timestamp != null && $message->end_timestamp != null
            && strtotime($message->end_timestamp) < strtotime($last_start_timestamp)
          )
        {
          //create stop/start records
          $start = (object)array(
              'status'    => 3,
              'type'      => workdiary::$_TYPES['start'],
              'timestamp' => $last_start_timestamp);
          $stop = (object)array(
              'status'    => 3,
              'type'      => workdiary::$_TYPES['stop'],
              'timestamp' => $message->end_timestamp);

          // add the records to both working_hours and grouped_updates
          // grouped_updates : descending
          $grouped_updates[] = $start;
          $grouped_updates[] = $stop;

          // A new start time has been created we need to create a new total
          // time tracker for this interval.
          $timeTotals[] = (object)array(
            'total' => 0,
            'overtime' => 0
          );
        }

        // We have to check for isset() because $message could be a systemlog not a workdiary object
        if( isset($message->comment) && $message->comment !== NULL && $message->comment === $last_message
            && (isset($message->status) && $message->status != workdiary::$_STATUS['delayed']) )
        {
          $index = count($grouped_updates) - 1;
          if( $index >= 0 )
          {
            if( !is_array($grouped_updates[$index]) )
            {
              // Don't group system updates and delayed updates!!
              if( $grouped_updates[$index]->type != workdiary::$_TYPES['start']
                  && $grouped_updates[$index]->type != workdiary::$_TYPES['stop']
                  && $grouped_updates[$index]->status != workdiary::$_STATUS['delayed'] )
              {
                $temp = $grouped_updates[$index];
                $grouped_updates[$index] = array();
                $grouped_updates[$index][] = $temp;
              }
            }

            // Sanity Check
            if( is_array($grouped_updates[$index]) )
              $grouped_updates[$index][] = $message;
            else
              $grouped_updates[] = $message;
          }
        }
        elseif ($message->type != workdiary::$_TYPES['time'])
        {
          $grouped_updates[] = $message;
        }

        $last_message = ( isset($message->comment) ) ? $message->comment : '';

        if( isset($message->start_timestamp) )
          $last_start_timestamp = $message->start_timestamp;

        // If the message has start/end timestamp we add the time difference to
        // the total time for this interval.
        if( (isset($message->end_timestamp) && isset($message->start_timestamp)) || $message->type == WorkDiary::$_TYPES['auto'] )
        {
          // If the message is an auto update with no start/end timestamp we use
          // the recorded interval for that update [Controller screenshot settings
          //but freelance did not take a screenshot]
          if( $message->type == WorkDiary::$_TYPES['auto'] && !isset($message->start_timestamp) )
            $interval = $message->interval / 1000;
          else
            $interval = strtotime($message->end_timestamp) - strtotime($message->start_timestamp);

          if($interval > 0)
          {
            $running_total -= $interval;

            if($message->overtime == 1)
            {
              $normal = 0;
              $ot = $interval;
              if( $running_total < $cap )
              {
                if( $cap - $running_total < $interval )
                {
                  $normal = $cap - $running_total;
                  $ot = $interval - $normal;
                }
                else
                {
                  $normal = $interval;
                  $ot = 0;
                }
              }

              $ot_times[$message->id] = (object)array(
                'normal'   => $normal,
                'overtime' => $ot
              );

              $timeTotals[count($timeTotals) - 1]->overtime += $ot;
              $timeTotals[count($timeTotals) - 1]->total += $normal;
            }
            else
            {
              $timeTotals[count($timeTotals) - 1]->total += $interval;
            }
          }
        }

        // this is the last message assume that the start time is now
        if( $message == end($messages) )
        {
          if( isset($message->start_timestamp) )
          {
            $start = (object)array(
                'interval'  => 0,
                'status'    => 3,
                'comment'   => null,
                'type'      => workdiary::$_TYPES['start'],
                'timestamp' => $message->start_timestamp);

            $grouped_updates[] = $start;
          }
          elseif( isset($last_start_timestamp) )
          {
            $start = (object)array(
                'interval'  => 0,
                'status'    => 3,
                'comment'   => null,
                'type'      => workdiary::$_TYPES['start'],
                'timestamp' => $last_start_timestamp);

            if( $message->type == workdiary::$_TYPES['system'] )
            {
              $grouped_updates[count($grouped_updates) - 1] = $start;
              $grouped_updates[] = $message;
            }
            else
            {
              if( strtotime($start->timestamp) <= strtotime($message->timestamp) )
              {
                $grouped_updates[] = $start;
              }
              else
              {
                $grouped_updates[count($grouped_updates) - 1] = $start;
                $grouped_updates[] = $message;
              }
            }
          }
        }
      }

      $data['work_diary'] = $grouped_updates;
      $data['end_time_totals'] = $timeTotals;
      $data['selected_date'] = ( isset($output['new_date']) ) ? convertUTCtoLocalString($output['new_date'], 'F j, Y') : convertUTCtoLocalString($start_date);
      $data['start_date'] = $start_time;
      $data['end_date'] = $end_time;
      $data['working_times'] = $this->assignment->calculateWorkingPercents($start_time, $end_time, $time_scale);
      $data['assignment'] = $this->assignment;
      $data['job'] = $application->job();
      $data['scale'] = $time_scale;
      $data['updateObject'] = $this->load->model_temp('workdiary', true);
      $data['page'] = $page;
      $data['time_worked'] = $time_worked;
      $data['ot_times'] = $ot_times;
      $data['cap'] = $cap;

      $output['workdiary'] = $this->load->view('freelance/assignments/timeline_ajax', $data, true);

      if( !$this->input->get('no_graph')  )
        $output['graph'] = $this->load->view('freelance/assignments/timeline_graph', $data, true);

      $view_data['data'] = json_encode($output);
      $this->load->view('ajax-response', $view_data);
    }
  }

  /**
   * Sorts Updates.
   * Looks at modified time for system logs
   * and timestamp for workdiary rows
   */
  private function sort_updates($a, $b)
  {
    $a_compare = ( isset($a->modified) ) ? strtotime(convertLocaltoUTCString($a->modified, 'Y-m-d H:i:s', true)) : strtotime($a->timestamp);
    $b_compare = ( isset($b->modified) ) ? strtotime(convertLocaltoUTCString($b->modified, 'Y-m-d H:i:s', true)) : strtotime($b->timestamp);

    if( $a_compare == $b_compare )
    {
      return 0;
    }
    else
    {
      return ($a_compare < $b_compare) ? 1 : -1;
    }

  }

  public function timeline($id, $date = null, $scale = 'day')
  {
    if( $this->auth_user->inContract($id) or $this->auth_user->isAdministrator() )
    {
      $this->assignment->read($id);
      $application = $this->assignment->application();

      if( $application->is('pending') )
      {
        redirect(createFreelanceJobURL($this->job));
        return;
      }

      $this->payments_data($data, $this->assignment);

      $data['assignment'] = $this->assignment;
      $data['job'] = $this->assignment->job();
      $data['candidate'] = $this->assignment->provider();
      $data['application'] = $application;
      $data['total_time_logged'] = $this->assignment->totalLoggedHours();

      $data['scale'] = $scale;
      $data['start_date'] = ($date == null) ? date('F d,Y') : $date;

      $data['assets'] = get_assets('freelance/assignments/timeline');
      $data['section'] = 'timeline';
      $data['page'] = 'timeline';
      $data['view'] = 'assignments/view';
      $data['page_title'] = 'Contract &raquo; ' .$this->assignment->application()->_html->title();
      $data['tab_header'] = 'Project Timeline';
      $data['page_description'] = '';

      $this->load->view('includes/main', $data);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as this job\'s employer or freelancer before viewing this page.');
      redirect('users/login');
      return;
    }

  }

  /**
   * changeCap
   *
   * Changes the hourly cap for a specific assignment. Cap value is is passed in
   * hours.
   *
   * @param  integer  $assignment_id [description]
   * @param  boolean $isAjax        [description]
   */
  public function changeCap($assignment_id, $isAjax = false)
  {
    $this->assignment->read($assignment_id);

    $success = false;
    if($this->assignment->exists() && ($this->auth_user->owns($this->assignment->job()) or $this->auth_user->isAdministrator()) )
    {
      $terms = $this->assignment->contract_terms();

      $workload = $this->input->post('workload');
      if( $this->input->post('workload_setting') == 'u' )
      {
        $workload = 0;
      }
      else
      {
        $min = $this->assignment->timeWorked()->sum + ($terms->interval / 1000);
        $workload = ($workload * 60 * 60 > $min || empty($workload))  ? $workload : $terms->workload;
      }

      $terms->workload = round($workload);
      $terms->save();

      $this->assignment->adjustUpdates();

      $success = true;
      $data['workload'] = (int)$terms->workload;
    }

    if( $isAjax )
    {
      $data['success'] = $success;
      $data['data'] = json_encode($data);
      $this->load->view('ajax-response', $data);
    }
    else
    {
      if($success)
        $this->session->set_usermsg(2, 'You have successfully change the maximum hourly limit for this contract.');
      else
        $this->session->set_usermsg(9, 'There was an error when changing the hourly cap, please try again.');

      redirect('freelance/assignments/timeline/' . $this->assignment->id);
      return;
    }

  }

  public function editUpdate($assignment_id, $isAjax = false)
  {
    $this->assignment->read($assignment_id);
    if( $this->auth_user->inContract($assignment_id) or $this->auth_user->isAdministrator() )
    {
      $application = $this->assignment->application();

      if( $application->is('pending') )
      {
        redirect(createFreelanceJobURL($this->job));
        return;
      }

      $this->load->model('workdiary');
      $update_id = $this->input->post('update_id');
      $isBatch = $this->input->post('batch_update');

      if( $isBatch )
      {
        $ids = json_decode($this->input->post('update_ids'));
        $update_id = $ids[0];

        foreach($ids as $id)
        {
          $this->workdiary->clear();
          $this->workdiary->read($id);
          $this->workdiary->comment = $this->input->post('comment');
          $this->workdiary->save();
        }
      }

      $this->workdiary->clear();
      $this->workdiary->read($update_id);
      $this->workdiary->comment = $this->input->post('comment');
      $this->workdiary->percent_complete = $this->input->post('percent_complete');
      $this->workdiary->save();

      $next_update = $this->workdiary->findNextUpdate($assignment_id, $this->workdiary->end_timestamp);

      // This must be latest update
      if( $next_update == null )
      {
        $this->assignment->percent_complete = $this->workdiary->percent_complete;
        $this->assignment->save();
      }

      if( $isAjax )
      {
        $data['data'] = json_encode(array(
          'status'          => 'success',
          'update_percent'  => $this->input->post('percent_complete'),
          'new_percent'     => $this->assignment->percent_complete,
          'new_comment'     => $this->workdiary->_html->comment
          ));
        $this->load->view('ajax-response', $data);
      }
      else
      {
        $this->session->set_usermsg(2, 'You have successfully editted your work update.');
        redirect('freelance/assignments/timeline/' . $this->assignment->id);
        return;
      }

    }
    else
    {
      if( $isAjax )
      {
        $data['data'] = json_encode(array('status' => 'failed'));
        $this->load->view('ajax-response', $data);
      }
      else
      {
        $this->session->set_usermsg(9, 'Please log in as this job\'s employer or freelancer before viewing this page.');
        redirect('users/login');
        return;
      }

    }

  }

  public function deleteUpdate($id, $isAjax = false)
  {
    $this->assignment->read($id);
    if( ($this->assignment->provider_id == $this->auth_user->id && $this->auth_user->inContract($id)) or $this->auth_user->isAdministrator() )
    {
      $application = $this->assignment->application();

      if( $application->is('pending') )
      {
        redirect(createFreelanceJobURL($this->job));
        return;
      }

      $this->load->model('workdiary');
      $this->workdiary->read($this->input->post('update_id'));
      $this->workdiary->delete();


      if( $isAjax )
      {
        $data['data'] = json_encode(array('status' => 'success'));
        $this->load->view('ajax-response', $data);
      }
      else
      {
        $this->session->set_usermsg(2, 'You have successfully deleted a work update.');
        redirect('freelance/assignments/timeline/' . $this->assignment->id);
        return;
      }

    }
    else
    {
      if( $isAjax )
      {
        $data['data'] = json_encode(array('status' => 'failed'));
        $this->load->view('ajax-response', $data);
      }
      else
      {
        $this->session->set_usermsg(9, 'Please log in as this job\'s employer or freelancer before viewing this page.');
        redirect('users/login');
        return;
      }

    }

  }

  public function sendUpdate($id, $isAjax = false)
  {
    $this->assignment->read($id);
    if( ($this->assignment->provider_id == $this->auth_user->id && $this->auth_user->inContract($id)) or $this->auth_user->isAdministrator() )
    {
      $application = $this->assignment->application();

      if( $application->is('pending') )
      {
        redirect(createFreelanceJobURL($this->job));
        return;
      }

      $this->load->model('workdiary');
      $this->workdiary->read($this->input->post('update_id'));
      $this->workdiary->sendToEmployer();

      if( $isAjax )
      {
        $data['data'] = json_encode(array('status' => 'success'));
        $this->load->view('ajax-response', $data);
      }
      else
      {
        $this->session->set_usermsg(2, 'You have successfully sent a work update to the employer.');
        redirect('freelance/assignments/timeline/' . $this->assignment->id);
        return;
      }

    }
    else
    {
      if( $isAjax )
      {
        $data['data'] = json_encode(array('status' => 'failed'));
        $this->load->view('ajax-response', $data);
      }
      else
      {
        $this->session->set_usermsg(9, 'Please log in as this job\'s employer or freelancer before viewing this page.');
        redirect('users/login');
        return;
      }

    }

  }

  public function makePayment($id)
  {
    $this->assignment->read($id);

    if ($this->auth_user->owns($this->assignment->job()))
    {
      if ((!$this->assignment->isActive()) && (!$this->auth_user->hasAdmin()))
      {
        $this->session->set_usermsg(4, 'This project has already ended.');

        redirect('freelance/assignments/view/' . $this->assignment->id);
        return;
      }

      if (!$this->auth_user->hasAdmin())
      {
        // attempt to accept any outstanding escrow requests first
        $transaction_id = $this->getEarliestPaymentRequestTransactionId($this->assignment);
        if ($transaction_id)
        {
          $this->approveEscrowRequest($id, $transaction_id);
          return;
        }

      }

      if ($this->assignment->client()->canVerifyBalance(0.01, $this->assignment->project_get_project_id()))
      {
        // employer is making payment
        $this->load->model('payment', 'payment', true);

        $this->payments_data($data, $this->assignment);

        $data['assignment'] = $this->assignment;
        $data['paymentObject'] = $this->payment;
        $data['job'] = $this->assignment->job();
        $data['candidate'] = $this->assignment->provider();
        $data['application'] = $this->assignment->application();

        $data['subtypes'] = prepare_for_dropdown(payment::$_SUBTYPES, 'caption', 'id');

        $data['assets'] = get_assets('freelance/assignments/payment-form');
        $data['section'] = 'payments';
        $data['page'] = 'payment-form';
        $data['view'] = 'assignments/view';
        $data['tab_header'] = 'Make Payment';
        $data['page_title'] = 'Contract &raquo; ' .$this->assignment->application()->_html->title();
        $data['page_description'] = '';

        $this->load->view('includes/main', $data);
      }
      else
      {
        $a = '<a href="' . site_url('/financials/payments/') . '">';
        $this->session->set_usermsg(3, 'You do not have enough verified funds to complete this transaction.  Please add and/or verify a '.$a.'payment method</a>.');
        redirect('freelance/assignments/payments/' . $this->assignment->id);
        return;
      }

    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as this project\'s owner before making a payment.');
      redirect('users/login');
      return;
    }

  }

  public function fundEscrow($id)
  {
    $this->assignment->read($id);

    if ($this->auth_user->owns($this->assignment->job()))
    {
      if (!$this->assignment->isActive())
      {
        $this->session->set_usermsg(4, 'This project has already ended.');

        redirect('freelance/assignments/view/' . $this->assignment->id);
        return;
      }

      if (!$this->auth_user->hasAdmin())
      {
        // attempt to accept any outstanding escrow requests first
        $transaction_id = $this->getEarliestFundEscrowTransactionId($this->assignment);
        if ($transaction_id)
        {
          $this->approveEscrowRequest($id, $transaction_id);
          return;
        }

      }

      if ($this->assignment->client()->canVerifyBalance(0.01))
      {
        // employer is funding escrow
        $this->payments_data($data, $this->assignment);

        $data['assignment'] = $this->assignment;
        $data['job'] = $this->assignment->job();
        $data['candidate'] = $this->assignment->provider();
        $data['application'] = $this->assignment->application();

        $data['assets'] = get_assets('freelance/assignments/fund-escrow');
        $data['section'] = 'payments';
        $data['page'] = 'fund-escrow';
        $data['view'] = 'assignments/view';
        $data['tab_header'] = 'Fund Escrow Account';
        $data['page_title'] = 'Contract &raquo; ' .$this->assignment->application()->_html->title();
        $data['page_description'] = '';

        $this->load->view('includes/main', $data);
      }
      else
      {
        $a = '<a href="' . site_url('/financials/payments/') . '">';
        $this->session->set_usermsg(3, 'You do not have enough verified funds to complete this transaction.  Please add and/or verify a '.$a.'payment method</a>.');
        redirect('freelance/assignments/payments/' . $this->assignment->id);
        return;
      }

    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as this project\'s owner before funding escrow account.');
      redirect('users/login');
      return;
    }

  }

  public function refundEscrow($id)
  {
    $this->assignment->read($id);
    if (!$this->assignment->exists())
    {
      $this->session->set_usermsg(4, 'This project does not exist.');

      redirect('home/dashboard');
      return;
    }

    if (!$this->auth_user->hasAdmin())
    {
      $this->session->set_usermsg(4, 'Sorry, only administrators and Yoda can see this page.');

      redirect('users/login');
      return;
    }

    // refund escrow amount to employer
    $this->payments_data($data, $this->assignment);

    $data['assignment'] = $this->assignment;
    $data['job'] = $this->assignment->job();
    $data['candidate'] = $this->assignment->provider();
    $data['application'] = $this->assignment->application();

    $data['assets'] = get_assets('freelance/assignments/fund-escrow');
    $data['section'] = 'payments';
    $data['page'] = 'refund-escrow';
    $data['view'] = 'assignments/view';
    $data['tab_header'] = 'Refund Escrow Account';
    $data['page_title'] = 'Contract &raquo; ' .$this->assignment->application()->_html->title();
    $data['page_description'] = '';

    $this->load->view('includes/main', $data);
  }

  public function requestPayment($id)
  {
    $this->assignment->read($id);

    if ($this->auth_user->id == $this->assignment->provider_id)
    {
      if (!$this->assignment->isActive())
      {
        $this->session->set_usermsg(4, 'This project has already ended.');

        redirect('freelance/assignments/view/' . $this->assignment->id);
        return;
      }

      $this->payments_data($data, $this->assignment);

      $data['assignment'] = $this->assignment;
      $data['job'] = $this->assignment->job();
      $data['candidate'] = $this->assignment->provider();
      $data['application'] = $this->assignment->application();

      $data['assets'] = get_assets('freelance/assignments/request');
      $data['section'] = 'payments';
      $data['page'] = 'request-payment';
      $data['view'] = 'assignments/view';
      $data['tab_header'] = 'Request Payment';
      $data['page_title'] = 'Contract &raquo; ' .$this->assignment->application()->_html->title();
      $data['page_description'] = '';

      $this->load->view('includes/main', $data);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as a freelancer before making a fund request.');
      redirect('users/login');
      return;
    }

  }

  public function requestEscrow($id)
  {
    $this->assignment->read($id);

    if ($this->auth_user->id == $this->assignment->provider_id)
    {
      if (!$this->assignment->isActive())
      {
        $this->session->set_usermsg(4, 'This project has already ended.');

        redirect('freelance/assignments/view/' . $this->assignment->id);
        return;
      }

      $this->payments_data($data, $this->assignment);

      $data['assignment'] = $this->assignment;
      $data['job'] = $this->assignment->job();
      $data['candidate'] = $this->assignment->provider();
      $data['application'] = $this->assignment->application();

      $data['assets'] = get_assets('freelance/assignments/request');
      $data['section'] = 'payments';
      $data['page'] = 'request-escrow';
      $data['view'] = 'assignments/view';
      $data['tab_header'] = 'Request Escrow Deposit';
      $data['page_title'] = 'Contract &raquo; ' .$this->assignment->application()->_html->title();
      $data['page_description'] = '';

      $this->load->view('includes/main', $data);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as a freelancer before making a fund request.');
      redirect('users/login');
      return;
    }
  }

  public function ending($id)
  {
    if ( $this->auth_user->loggedIn() ) // check for logged in
    {
      $this->assignment->read($id);

      if (!empty($this->assignment->end_date))
      {
        $this->session->set_usermsg(4, 'This assignment has already been ended.');
        redirect('freelance/assignments/payments/' . $this->assignment->id);
        return;
      }

      if ($this->auth_user->owns($this->assignment->job()))
      {
        $this->load->model('reason', 'reason', true);
        $this->load->model('rating', 'rating', true);
        $application = $this->assignment->application();

        $this->payments_data($data, $this->assignment);

        $paid = $data['ledger']->to_date->raw;
        $paid = ($paid < 0) ? 0 : $paid; // clamp to 0

        $pending = $data['ledger']->pending->raw - $data['ledger']->pending_escrow->raw;
        $pending = ($pending < 0) ? 0 : $pending; // clamp to 0

        $inescrow = $data['ledger']->summary->raw + $data['ledger']->pending_escrow->raw;
        $inescrow = ($inescrow < 0) ? 0 : $inescrow; // clamp to 0

        $unapproved = $data['ledger']->payment_escrow_nooverlap->raw;
        $unapproved = ($unapproved < 0) ? 0 : $unapproved; // clamp to 0

        $unpaid = (is_null($data['fixed_bid'])) ? 0 : $data['fixed_bid']->raw;
        $unpaid -= ($paid + $pending + $inescrow + $unapproved);

        $warn = (($unpaid < 0) && ($unapproved > 0) && $this->assignment->job()->isFixed()) ? -1 * $unpaid : 0;
        $unpaid = ($unpaid < 0) ? 0 : $unpaid; // clamp to 0

        $data['assignment'] = $this->assignment;
        $data['application'] = $application;
        $data['amount_inescrow'] = round($inescrow, 2);
        $data['amount_unapproved'] = round($unapproved, 2);
        $data['amount_unpaid'] = round($unpaid, 2);
        $data['amount_warn'] = round($warn, 2);

        $data['tax_amount'] = round(($data['amount_unpaid'] + $data['amount_unapproved'] + $data['amount_inescrow']) * $this->assignment->feeRateNow() * $this->assignment->taxRateNow(), 2);
        $data['total'] = round(($data['amount_unpaid'] + $data['amount_unapproved'] + $data['amount_inescrow']) + $data['tax_amount'], 2);
        $data['initial_unpaid'] = round(($data['amount_unpaid'] + $data['amount_unapproved'] + $data['amount_inescrow']) - $data['amount_warn'], 2);

        $data['reasons'] = $this->reason->assignmentTermination();
        $data['provider_ratings'] = Rating::provider();
        $data['site_ratings'] = Rating::site();

        $data['assets']     = get_assets('freelance/assignments/ending');
        $data['view']       = 'assignments/end-contract';
        $data['page_title'] = 'Ending Contract with '.$this->assignment->provider()->displayName(false);
        $data['page_description'] = '';

        $this->load->view('includes/main', $data);
      }
      else
      {
        $this->session->set_usermsg(4, 'Sorry, you cannot end the contract because you are not the employer who created this project.');
        redirect('home');
        return;
      }

    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as the employer before ending this contract.');
      redirect('users/login');
      return;
    }

  }

  /**
   * dispute a payment request
   *
   * A dispute is raised against a transaction id in the proposed state.
   *
   * $id is the id of the project
   * $transaction_id is the transaction id under dispute
   *
   * @param integer
   * @param integer
   */
  public function dispute_payment_request($id, $transaction_id)
  {
    $this->assignment->read($id);
    $transaction_pairs = Ledger::listTransactionPairs($transaction_id);

    if ($this->auth_user->owns($this->assignment->job()) && is_array($transaction_pairs))
    {
      $transaction_pair = $transaction_pairs[$transaction_id];
      if (
        $this->auth_user->owns($this->assignment->job()) &&
        ($transaction_pair[0]->attr & (Ledger::$_ATTR['cancelled'] | Ledger::$_ATTR['completed'] | Ledger::$_ATTR['reversed']))
      )
      {
        $this->session->set_usermsg(4, 'This transaction has already been handled.');

        redirect('freelance/assignments/payments/' . $this->assignment->id);
        return;
      }

      $this->payments_data($data, $this->assignment);

      $data['transaction_id'] = (int)$transaction_id;

      $data['assignment'] = $this->assignment;
      $data['job'] = $this->assignment->job();
      $data['candidate'] = $this->assignment->provider();
      $data['application'] = $this->assignment->application();

      $data['assets'] = get_assets('freelance/assignments/dispute');
      $data['section'] = 'payments';
      $data['page'] = 'dispute_payment_request';
      $data['view'] = 'assignments/view';
      $data['tab_header'] = 'Dispute';
      $data['page_title'] = 'Raise dispute with ' . $this->assignment->provider()->displayName(false);
      $data['page_description'] = '';

      $this->load->view('includes/main', $data);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in before raising a dispute.');
      redirect('users/login');
      return;
    }

  }

  /**
   * dispute a payment request decline
   *
   * A dispute is raised against a transaction id in the proposed state.
   *
   * $id is the id of the project
   * $invoice_id is the invoice id under dispute
   *
   * @param integer
   * @param integer
   */
  public function dispute_payment_decline($id, $invoice_id)
  {
    $this->assignment->read($id);
    $this->invoice->read($invoice_id);

    if (($this->auth_user->id == $this->assignment->provider_id) && $this->invoice->exists())
    {
      if ($this->invoice->isAction('flag_disputed'))
      {
        $this->session->set_usermsg(4, 'This transaction has already been handled.');

        redirect('freelance/assignments/payments/' . $this->assignment->id);
        return;
      }

      $this->payments_data($data, $this->assignment);

      $data['invoice_id'] = $this->invoice->id;

      $data['assignment'] = $this->assignment;
      $data['job'] = $this->assignment->job();
      $data['candidate'] = $this->assignment->provider();
      $data['application'] = $this->assignment->application();

      $data['assets'] = get_assets('freelance/assignments/dispute');
      $data['section'] = 'payments';
      $data['page'] = 'dispute_payment_decline';
      $data['view'] = 'assignments/view';
      $data['tab_header'] = 'Dispute';
      $data['page_title'] = 'Raise dispute with ' . $this->assignment->client()->displayName(false);
      $data['page_description'] = '';

      $this->load->view('includes/main', $data);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in before raising a dispute.');
      redirect('users/login');
      return;
    }

  }

  /**
   * dispute the amount in escrow
   *
   * Employers may dispute the amount in escrow so that they can
   * withdraw the amount from the project account (back into their
   * default account).
   *
   * $id is the id of the project
   *
   * @param integer
   */
  public function dispute_escrow($id)
  {
    $this->assignment->read($id);

    if ($this->assignment->involves($this->auth_user) || $this->auth_user->hasAdmin())
    {
      $this->payments_data($data, $this->assignment);

      $data['assignment'] = $this->assignment;
      $data['job'] = $this->assignment->job();
      $data['candidate'] = $this->assignment->provider();
      $data['application'] = $this->assignment->application();

      $data['assets'] = get_assets('freelance/assignments/dispute');
      $data['section'] = 'payments';
      $data['page'] = 'dispute_escrow';
      $data['view'] = 'assignments/view';
      $data['tab_header'] = ($this->auth_user->owns( $this->assignment->job())) ? 'Withdraw Escrow' : 'Dispute Escrow';
      $data['page_title'] = ($this->auth_user->owns( $this->assignment->job())) ? 'Withdraw Escrow' : 'Dispute Escrow';
      $data['page_description'] = '';

      $this->load->view('includes/main', $data);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in before raising a dispute.');
      redirect('users/login');
      return;
    }

  }

  /**
   * return the transaction id of the earliest proposed fund escrow
   * transaction
   *
   * Return false if there are no proposed escrow funding transactions.
   *
   * @param   object
   * @return  integer|false
   */
  protected function getEarliestFundEscrowTransactionId($assignment)
  {
    $employer_id = $assignment->client()->id;
    $freelancer_id = $assignment->application()->provider_id;
    $project_id = $assignment->project_get_project_id();

    $transaction_ids = Ledger::x_listTransactionIds($employer_id, null, $employer_id, $project_id, false, false, Ledger::$_STATUS['proposed'], null, false, false, false, false, Ledger::$_ATTR['cancelled'] | Ledger::$_ATTR['completed'] | Ledger::$_ATTR['reversed']);

    if ($transaction_ids === false)
    {
      return false;
    }

    ksort($transaction_ids);
    return current($transaction_ids);
  }

  /**
   * return the transaction id of the earliest proposed payment request
   * transaction
   *
   * Return false if there are no proposed payment request transactions.
   *
   * @param   object
   * @return  integer|false
   */
  protected function getEarliestPaymentRequestTransactionId($assignment)
  {
    $employer_id = $assignment->client()->id;
    $freelancer_id = $assignment->application()->provider_id;
    $project_id = $assignment->project_get_project_id();

    $transaction_ids = Ledger::x_listTransactionIds($employer_id, $project_id, $freelancer_id, $project_id, false, false, Ledger::$_STATUS['proposed'], null, false, false, false, false, Ledger::$_ATTR['cancelled'] | Ledger::$_ATTR['completed'] | Ledger::$_ATTR['reversed']);

    if ($transaction_ids === false)
    {
      return false;
    }

    ksort($transaction_ids);
    return current($transaction_ids);
  }

  /**
   * payments come from the escrow account first, and then from a
   * addFREscrowFunds operation if there are not enough funds
   */
  public function processPayment()
  {
    $this->assignment->read($this->input->post('source_id'));

    if ($this->auth_user->owns( $this->assignment->job()))
    {
      // sanitize payment amount
      $this->form_validation->set_rules('amount', 'Amount Paid', 'required|abs|round[2]|clamp_range[1,50000]');

      if( $this->form_validation->run() )
      {
/// *************************** ESCROW GOES HERE ***********************
        $use_escrow = $this->input->post('use_escrow');

        // get post values
        $amount = $this->input->post('amount');
        $note = $this->input->post('note');
        $note = strip_tags($note);

        $this->invoice->clear();
        $this->invoice->setRawAmount($this->assignment, $amount);

        // Allow the client to pay only if he has a verified payment method or has enough money on his account
        if ($this->assignment->client()->canVerifyBalance($this->invoice->amt_total, $this->assignment->project_get_project_id()))
        {
          $first = (!$this->assignment->provider()->totalEarnedFreelance());

          $this->invoice->origin_user_id = $this->assignment->job()->owner_id;
          $this->invoice->secondary_user_id = $this->assignment->provider_id;
          $this->invoice->action = Invoice::$_ACTION['fr_e_payment'];
          $this->invoice->note = $note;
          $this->invoice->status = Ledger::$_STATUS['pending'];
          $this->invoice->action |= ($this->auth_user->hasAdmin()) ? Invoice::$_ACTION['rel_system'] : 0;
          $this->invoice->save();

          $this->operation->handleFRPayment($escrow_ok, $use_escrow, $this->assignment, $this->invoice, $note);
          if (($escrow_ok === false) && Ledger::ge($this->invoice->rawTotal(), Operation::$_MIN_IMMEDIATE_AMOUNT))
          {
            // payment failed
            $this->invoice->setStatus('cancelled');
            $this->invoice->action |= Invoice::$_ACTION['flag_fail'] | Invoice::$_ACTION['rel_system'];
            $this->invoice->save();

            $this->session->set_usermsg(4, 'Payment failed');
          }
          else
          {
            if ($escrow_ok)
            {
              // payment completed
              $this->invoice->setStatus('completed');
              $this->invoice->save();
            }

            //send email if this is the contractors first payment ever
            if($first)
            {
              //send email if this is the freelancers first payment ever
              $this->load->helper('email');
              $data['user'] = $this->assignment->provider();
              $data['view'] = 'emails/first-time-paid';
              $data['subject'] = 'You got Paid!';
              $data['from'] = 'support@hiretheworld.com';
              $data['from_label'] = 'HiretheWorld Team';
              $data['reply_to'] = $data['from'];
              $data['email_type'] = 89;
              sendEmail($data, false);
            }

            $this->session->set_usermsg(2, 'You have successfully made a payment of ' . money($this->invoice->rawTotal()));

            $this->load->model('notification', 'notification', true);
            $this->notification->fundPayment($this->assignment, $this->invoice->rawTotal());
          }

        }
        else
        {
          $a = '<a href="' . site_url('/financials/payments/') . '">';
          $this->session->set_usermsg(3, 'You do not have enough verified funds to complete this transaction.  Please add and/or verify a '.$a.'payment method</a>.');
        }

      }
      else
      {
        // shouldn't get to here
        $this->session->set_usermsg(4, 'You have supplied an invalid amount.');
      }

    }
    else
    {
      $this->session->set_usermsg(4, 'You may not make a payment for this project.');
    }

    redirect('freelance/assignments/payments/' . $this->assignment->id);
  }

  /**
   * Taxes are calculated when escrow is funded, but is NOT paid out
   * until a funds transfer occurs.
   */
  public function processEscrow()
  {
    $this->assignment->read($this->input->post('source_id'));

    if ($this->auth_user->owns( $this->assignment->job()))
    {
      // sanitize payment amount
      $this->form_validation->set_rules('amount', 'Amount Paid', 'required|abs|round[2]|clamp_range[1,50000]');

      if ($this->form_validation->run())
      {
/// *************************** ESCROW GOES HERE ***********************

        // get post values
        $amount = $this->input->post('amount');
        $note = $this->input->post('note');
        $note = strip_tags($note);

        $this->invoice->clear();
        $this->invoice->setRawAmount($this->assignment, $amount);

        // Allow the client to pay only if he has a verified payment method or has enough money on his account
        if ($this->assignment->client()->canVerifyBalance($this->invoice->amt_total))
        {
          $this->invoice->action = Invoice::$_ACTION['fr_e_escrow'];
          $this->invoice->note = $note;
          $this->invoice->status = Ledger::$_STATUS['pending'];
          $this->invoice->action |= ($this->auth_user->hasAdmin()) ? Invoice::$_ACTION['rel_system'] : 0;
          $this->invoice->save();

          $this->operation->addFREscrowFunds($escrow_ok, $this->assignment, $this->invoice->amountParts(), $note, $this->invoice->id, null, false);
          if (($escrow_ok === false) && Ledger::ge($this->invoice->rawTotal(), Operation::$_MIN_IMMEDIATE_AMOUNT))
          {
            // escrow funding failed
            $this->invoice->setStatus('cancelled');
            $this->invoice->action |= Invoice::$_ACTION['flag_fail'] | Invoice::$_ACTION['rel_system'];
            $this->invoice->save();

            $this->session->set_usermsg(4, 'Escrow funding failed');
          }
          else
          {
            if ($escrow_ok)
            {
              // escrow funding completed
              $this->invoice->setStatus('completed');
              $this->invoice->save();
            }

            $this->session->set_usermsg(2, 'You have successfully funded escrow with ' . money($this->invoice->rawTotal()));

            $this->load->model('notification', 'notification', true);
            $this->notification->fundEscrow($this->assignment, $this->invoice->rawTotal());
          }

        }
        else
        {
          $a = '<a href="' . site_url('/financials/payments/') . '">';
          $this->session->set_usermsg(3, 'You do not have enough verified funds to complete this transaction.  Please add and/or verify a '.$a.'payment method</a>.');
        }

      }
      else
      {
        // shouldn't get to here
        $this->session->set_usermsg(4, 'You have supplied an invalid amount.');
      }

    }
    else
    {
      $this->session->set_usermsg(4, 'You may not fund escrow account for this project.');
    }

    redirect('freelance/assignments/payments/' . $this->assignment->id);
  }

  /**
   * Taxes are calculated when escrow is funded, but is NOT paid out
   * until a funds transfer occurs.
   */
  public function processRefund()
  {
    $this->assignment->read($this->input->post('source_id'));
    if (!$this->assignment->exists())
    {
      $this->session->set_usermsg(4, 'This project does not exist.');

      redirect('home/dashboard');
      return;
    }

    if (!$this->auth_user->hasAdmin())
    {
      $this->session->set_usermsg(9, 'Sorry, only administrators and Yoda can use this function.');

      redirect('users/login');
      return;
    }

    // sanitize payment amount
    $this->form_validation->set_rules('amount', 'Amount Paid', 'required|abs|round[2]|clamp_range[0.01,50000]');
    if (!$this->form_validation->run())
    {
      // shouldn't get to here
      $this->session->set_usermsg(4, 'You have supplied an invalid amount.');

      redirect('freelance/assignments/refundEscrow/' . $this->assignment->id);
      return;
    }

    $employer_id = $this->assignment->client()->id;
    $project_id = $this->assignment->project_get_project_id();
    $freelancer_id = $this->assignment->application()->provider_id;

    $balance = Ledger::balance($employer_id, $project_id);

    // get post values
    $amount = $this->input->post('amount');
    $note = $this->input->post('note');
    $note = strip_tags($note);

    $this->invoice->clear();
    $this->invoice->setRawAmount($this->assignment, $amount);
    $this->invoice->note = $note;

    // withdraw invoice amount to employer
    if ($this->operation->refundFREscrowFunds($this->assignment, $this->invoice) === false)
    {
      // withdrawal failed
      $this->session->set_usermsg(4, 'Escrow refund failed');
      redirect('freelance/assignments/refundEscrow/' . $this->assignment->id);
      return;
    }

    // escrow funding completed
    $this->session->set_usermsg(2, 'You have successfully refunded ' . money($this->invoice->amt_total));
    redirect('freelance/assignments/payments/' . $this->assignment->id);
  }

  public function processPaymentRequest()
  {
    $this->assignment->read($this->input->post('source_id'));

    if ($this->auth_user->id == $this->assignment->provider_id)
    {
      // sanitize payment amount
      $this->form_validation->set_rules('amount', 'Amount Paid', 'required|abs|round[2]|clamp_range[1,50000]');

      if ($this->form_validation->run())
      {
/// *************************** PAYMENT REQUEST GOES HERE ***********************

        $amount = $this->input->post('amount');
        $note = $this->input->post('note');
        $note = strip_tags($note);

        $this->invoice->clear();
        $this->invoice->setRawAmount($this->assignment, $amount);
        $this->invoice->origin_user_id = $this->assignment->job()->owner_id;
        $this->invoice->secondary_user_id = $this->assignment->provider_id;
        $this->invoice->action = Invoice::$_ACTION['fr_f_payment'];
        $this->invoice->note = $note;
        $this->invoice->status = Ledger::$_STATUS['proposed'];
        $this->invoice->action |= ($this->auth_user->hasAdmin()) ? Invoice::$_ACTION['rel_system'] : 0;
        $this->invoice->save();

        $employer_id = $this->assignment->client()->id;
        $project_id = $this->assignment->project_get_project_id();
        $freelancer_id = $this->assignment->application()->provider_id;

        Ledger::proposeTransfer($this->invoice->amt_total, $employer_id, $project_id, Ledger::$_TYPE['default'], $freelancer_id, $project_id, Ledger::$_TYPE['default'], null, $note, $this->invoice->id);

        $this->session->set_usermsg(2, 'You have successfully requested a payment of ' . money($this->invoice->rawTotal()));

        $this->load->model('notification', 'notification', true);
        $this->notification->requestPayment($this->assignment, $this->invoice->rawTotal());
      }
      else
      {
        // shouldn't get to here
        $this->session->set_usermsg(4, 'You have supplied an invalid amount.');
      }

    }
    else
    {
      $this->session->set_usermsg(4, 'You may not request payments for this project.');
    }

    redirect('freelance/assignments/payments/' . $this->assignment->id);
  }

  public function processEscrowRequest()
  {
    $this->assignment->read($this->input->post('source_id'));

    if ($this->auth_user->id == $this->assignment->provider_id)
    {
      // sanitize payment amount
      $this->form_validation->set_rules('amount', 'Amount Paid', 'required|abs|round[2]|clamp_range[1,50000]');

      if ($this->form_validation->run())
      {
/// *************************** ESCROW REQUEST GOES HERE ***********************

        $amount = $this->input->post('amount');
        $note = $this->input->post('note');
        $note = strip_tags($note);

        $this->invoice->clear();
        $this->invoice->setRawAmount($this->assignment, $amount);
        $this->invoice->action = Invoice::$_ACTION['fr_f_escrow'];
        $this->invoice->note = $note;
        $this->invoice->status = Ledger::$_STATUS['proposed'];
        $this->invoice->action |= ($this->auth_user->hasAdmin()) ? Invoice::$_ACTION['rel_system'] : 0;
        $this->invoice->save();

        $employer_id = $this->assignment->client()->id;
        $project_id = $this->assignment->project_get_project_id();
        $freelancer_id = $this->assignment->application()->provider_id;

        Ledger::proposeTransfer($this->invoice->amt_total, $employer_id, null, Ledger::$_TYPE['default'], $employer_id, $project_id, Ledger::$_TYPE['default'], null, $note, $this->invoice->id);

        $this->session->set_usermsg(2, 'You have successfully requested an escrow deposit of ' . money($this->invoice->rawTotal()));

        $this->load->model('notification', 'notification', true);
        $this->notification->requestEscrow($this->assignment, $this->invoice->rawTotal());
      }
      else
      {
        // shouldn't get to here
        $this->session->set_usermsg(4, 'You have supplied an invalid amount.');
      }

    }
    else
    {
      $this->session->set_usermsg(4, 'You may not request funding for this project.');
    }

    redirect('freelance/assignments/payments/' . $this->assignment->id);
  }

  /**
   * cancel escrow request with $transaction_id
   */
  public function cancelEscrowRequest($source_id, $transaction_id)
  {
    $this->assignment->read($source_id);
    if (($this->auth_user->id == $this->assignment->provider_id) || $this->auth_user->owns($this->assignment->job()) || $this->auth_user->hasAdmin())
    {
      $ledger = $this->load->model_temp('ledger');
      $ledger->readTransaction($transaction_id);
      if (!$ledger->exists())
      {
        $this->session->set_usermsg(4, 'Transaction does not exist.');
      }
      elseif ($ledger->attr & (Ledger::$_ATTR['cancelled'] | Ledger::$_ATTR['completed'] | Ledger::$_ATTR['reversed']))
      {
        $this->session->set_usermsg(4, 'This transaction has already been handled.');
      }
      else
      {
        if ($this->invoice->read($ledger->invoice_id))
        {
          $employer_id = $this->assignment->client()->id;
          $project_id = $this->assignment->project_get_project_id();
          $summary = Ledger::summary($employer_id, $project_id);

          if
            (
              ($this->auth_user->id == $this->assignment->provider_id) ||
              ($summary->balance < $this->invoice->amt_total) ||
              $this->invoice->isAction('fr_escrow') ||
              $this->auth_user->hasAdmin()
            )
          {
            $this->invoice->setStatus('cancelled');

            if ($this->auth_user->owns($this->assignment->job()))
            {
              $this->invoice->action |= Invoice::$_ACTION['rel_employer'];
            }

            $this->invoice->action |= ($this->auth_user->hasAdmin()) ? Invoice::$_ACTION['rel_system'] : 0;
            $this->invoice->save();

            Ledger::rejectTransfer($transaction_id);
            $this->session->set_usermsg(2, 'You have successfully cancelled this request.');
          }
          else
          {
            // may not decline this invoice
            $this->session->set_usermsg(4, 'You may not decline this invoice.');
          }

        }
        else
        {
          // bad invoice id
          $this->session->set_usermsg(4, 'Invoice does not exist.');
        }

      }

    }
    else
    {
      $this->session->set_usermsg(4, 'You may not cancel this request.');
    }

    redirect('freelance/assignments/payments/' . $this->assignment->id);
  }

  /**
   * handle approval of escrow request with $transaction_id
   */
  public function approveEscrowRequest($source_id, $transaction_id)
  {
    $this->assignment->read($source_id);
    $transaction_pairs = Ledger::listTransactionPairs($transaction_id);

    if ($this->auth_user->owns($this->assignment->job()) && is_array($transaction_pairs))
    {
      $transaction_pair = $transaction_pairs[$transaction_id];
      if ($transaction_pair[0]->attr & (Ledger::$_ATTR['cancelled'] | Ledger::$_ATTR['completed'] | Ledger::$_ATTR['reversed']))
      {
        $this->session->set_usermsg(4, 'This transaction has already been handled.');

        redirect('freelance/assignments/payments/' . $this->assignment->id);
        return;
      }

      $this->load->helper('encoding');

      $amount = $transaction_pair[0]->debit;
      $amounts = $this->operation->totalFRAmountParts($this->assignment, $amount);

      $this->payments_data($data, $this->assignment);

      $data['amounts'] = $amounts;
      $data['note'] = _htmltransform($transaction_pair[0]->note);
      $data['transaction_id'] = $transaction_id;

      $data['assignment'] = $this->assignment;
      $data['job'] = $this->assignment->job();
      $data['candidate'] = $this->assignment->provider();
      $data['application'] = $this->assignment->application();

      $data['assets'] = get_assets('freelance/assignments/fund-escrow');
      $data['section'] = 'payments';
      $data['page'] = ($transaction_pair[1]->user_id == $data['employer_id']) ? 'approve-escrow' : 'approve-payment';
      $data['view'] = 'assignments/view';
      $data['tab_header'] = ($transaction_pair[1]->user_id == $data['employer_id']) ? 'Fund Escrow Account' : 'Make Payment';
      $data['page_title'] = 'Contract &raquo; ' .$this->assignment->application()->_html->title();
      $data['page_description'] = '';

      $this->load->view('includes/main', $data);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as this project\'s owner before funding escrow account.');
      redirect('users/login');
      return;
    }

  }

  /**
   * process escrow request approval with $transaction_id
   */
  public function processEscrowApproval($source_id, $transaction_id)
  {
    $this->assignment->read($source_id);
    $transaction_pairs = Ledger::listTransactionPairs($transaction_id);

    if ($this->auth_user->owns( $this->assignment->job()) && is_array($transaction_pairs))
    {
/// *************************** ESCROW GOES HERE ***********************

      $transaction_pair = $transaction_pairs[$transaction_id];
      if ($transaction_pair[0]->attr & (Ledger::$_ATTR['cancelled'] | Ledger::$_ATTR['completed'] | Ledger::$_ATTR['reversed']))
      {
        $this->session->set_usermsg(4, 'This transaction has already been handled.');

        redirect('freelance/assignments/payments/' . $this->assignment->id);
        return;
      }

      // get values
      $amount = $transaction_pair[0]->debit;
      $note = $transaction_pair[0]->note;
      $invoice_id = $transaction_pair[0]->invoice_id;
      $parent_id = $transaction_pair[0]->parent_id;

      // Allow the client to pay only if he has a verified payment method or has enough money on his account
      if ($this->assignment->client()->canVerifyBalance($amount))
      {
        if (!$this->invoice->read($transaction_pair[0]->invoice_id))
        {
          $this->invoice->clear();
          $this->invoice->setRawAmount($this->assignment, $amount);
          $this->invoice->action = Invoice::$_ACTION['fr_f_escrow'];
          $this->invoice->note = $note;
          $this->invoice->status = Ledger::$_STATUS['pending'];
          $this->invoice->action |= ($this->auth_user->hasAdmin()) ? Invoice::$_ACTION['rel_system'] : 0;
          $this->invoice->save();
        }

        $this->operation->addFREscrowFunds($escrow_ok, $this->assignment, $this->invoice->amountParts(), $note, $invoice_id, $parent_id, false);

        if (($escrow_ok === false) && Ledger::ge($this->invoice->rawTotal(), Operation::$_MIN_IMMEDIATE_AMOUNT))
        {
          // escrow funding failed; leave pending
          $this->session->set_usermsg(4, 'Escrow funding failed');
        }
        else
        {
          // escrow funding completed
          $status = ($escrow_ok) ? Ledger::$_STATUS['completed'] : Ledger::$_STATUS['pending'];
          $this->invoice->setStatus($status);
          $this->invoice->action |= ($this->auth_user->hasAdmin()) ? Invoice::$_ACTION['rel_system'] : 0;
          $this->invoice->save();

          Ledger::markTransferCompleted($transaction_id);

          $this->session->set_usermsg(2, 'You have successfully funded escrow with ' . money($this->invoice->rawTotal()));

          $this->load->model('notification', 'notification', true);
          $this->notification->acceptEscrow($this->assignment, $this->invoice->rawTotal());
        }

      }
      else
      {
        $a = '<a href="' . site_url('/financials/payments/') . '">';
        $this->session->set_usermsg(3, 'You do not have enough verified funds to complete this transaction.  Please add and/or verify a '.$a.'payment method</a>.');
      }

    }
    else
    {
      $this->session->set_usermsg(4, 'You may not fund escrow account for this project.');
    }

    redirect('freelance/assignments/payments/' . $this->assignment->id);
  }

  /**
   * process payment request approval with $transaction_id
   */
  public function processPaymentApproval($source_id, $transaction_id)
  {
    $this->assignment->read($source_id);
    $transaction_pairs = Ledger::listTransactionPairs($transaction_id);

    if ($this->auth_user->owns( $this->assignment->job()) && is_array($transaction_pairs))
    {
/// *************************** ESCROW GOES HERE ***********************
      $use_escrow = $this->input->post('use_escrow');

      $transaction_pair = $transaction_pairs[$transaction_id];
      if ($transaction_pair[0]->attr & (Ledger::$_ATTR['cancelled'] | Ledger::$_ATTR['completed'] | Ledger::$_ATTR['reversed']))
      {
        $this->session->set_usermsg(4, 'This transaction has already been handled.');

        redirect('freelance/assignments/payments/' . $this->assignment->id);
        return;
      }

      if ($this->invoice->read($transaction_pair[0]->invoice_id))
      {
        if( $this->invoice->isAction('fr_autobill_review') )
        {
          if( $this->operation->transferFRAutobill($this->invoice) )
          {
            $this->session->set_usermsg(2, 'You have successfully made a payment of ' . money($this->invoice->rawTotal()));
          }
          else
          {
            $this->session->set_usermsg(4, 'Payment failed');
          }
        }
        else
        {
          $amount = $transaction_pair[0]->debit;
          $note = $transaction_pair[0]->note;
          $parent_id = $transaction_pair[0]->parent_id;

          // Allow the client to pay only if he has a verified payment method or has enough money on his account
          if ($this->assignment->client()->canVerifyBalance($this->invoice->amt_total, $this->assignment->project_get_project_id()))
          {
            $this->operation->handleFRPayment($escrow_ok, $use_escrow, $this->assignment, $this->invoice, $note, $parent_id);
            if (($escrow_ok === false) && Ledger::ge($this->invoice->rawTotal(), Operation::$_MIN_IMMEDIATE_AMOUNT))
            {
              // payment failed; leave pending
              $this->session->set_usermsg(4, 'Payment failed');
            }
            else
            {
              // payment completed

              $status = ($escrow_ok) ? Ledger::$_STATUS['completed'] : Ledger::$_STATUS['pending'];
              $this->invoice->setStatus($status);
              $this->invoice->action |= ($this->auth_user->hasAdmin()) ? Invoice::$_ACTION['rel_system'] : 0;
              $this->invoice->save();

              Ledger::markTransferCompleted($transaction_id);

              $this->session->set_usermsg(2, 'You have successfully made a payment of ' . money($this->invoice->rawTotal()));

              $this->load->model('notification', 'notification', true);
              $this->notification->acceptPayment($this->assignment, $this->invoice->rawTotal());
            }

          }
          else
          {
            $a = '<a href="' . site_url('/financials/payments/') . '">';
            $this->session->set_usermsg(3, 'You do not have enough verified funds to complete this transaction.  Please add and/or verify a '.$a.'payment method</a>.');
          }
        }
      }
    }
    else
    {
      $this->session->set_usermsg(4, 'You may not fund escrow account for this project.');
    }

    redirect('freelance/assignments/payments/' . $this->assignment->id);
  }

  /**
   * process dispute with $transaction_id
   */
  public function processDisputePaymentRequest($source_id, $transaction_id)
  {
    $this->assignment->read($source_id);
    $transaction_pairs = Ledger::listTransactionPairs($transaction_id);

    if ($this->auth_user->owns($this->assignment->job()) && is_array($transaction_pairs))
    {
      $transaction_pair = $transaction_pairs[$transaction_id];
      if ($transaction_pair[0]->attr & (Ledger::$_ATTR['cancelled'] | Ledger::$_ATTR['completed'] | Ledger::$_ATTR['reversed']))
      {
        $this->session->set_usermsg(4, 'This transaction has already been handled.');

        redirect('freelance/assignments/payments/' . $this->assignment->id);
        return;
      }

      // mark invoice as disputed
      $invoice_id = $transaction_pair[0]->invoice_id;
      if ((!is_null($invoice_id)) && $this->invoice->read($invoice_id))
      {
        $this->invoice->action |= Invoice::$_ACTION['flag_disputed'];
        $this->invoice->action |= ($this->auth_user->hasAdmin()) ? Invoice::$_ACTION['rel_system'] : 0;
        $this->invoice->save();
      }

      $note = $this->input->post('note');
      $note = strip_tags($note);

      $this->load->helper('email');
      $user = new stdClass();
      $user->email_address = (ENVIRONMENT == 'production') ? 'support@hiretheworld.com' : 'htw-support@mailinator.com';
      $data['user'] = $user;
      $data['subject'] = 'Dispute for assignment: ' . $this->assignment->application()->_html->title();
      $data['message'] = _htmltransform($note);

      $data['transaction_id'] = $transaction_id;
      $data['date'] = $this->invoice->modified;
      $data['amount'] = $this->invoice->rawTotal();
      $data['note'] = _htmltransform($this->invoice->note);

      $data['freelancer_username'] = $this->assignment->provider()->user_name;
      $data['employer_username'] = $this->assignment->client()->user_name;
      $data['freelancer_email'] = $this->assignment->provider()->email_address;
      $data['employer_email'] = $this->assignment->client()->email_address;

      $data['assignment'] = $this->assignment;
      $data['job'] = $this->assignment->job();
      $data['candidate'] = $this->assignment->provider();
      $data['application'] = $this->assignment->application();

      $data['from'] = (ENVIRONMENT == 'production') ? $this->auth_user->email_address : $this->auth_user->user_name . '.spam@hiretheworld.com';
      $data['reply_to'] = $data['from'];
      $data['view'] = 'emails/freelance-dispute-payment-request';
      $data['exclude_footer'] = true;
      $data['email_type'] = 90;
      sendEmail($data, false);

      $data['user']->email_address = $this->assignment->provider()->email_address;
      $data['from'] = 'support@hiretheworld.com';
      $data['reply_to'] = $data['from'];
      $data['view'] = 'emails/freelance-dispute-generic';
      $data['email_type'] = 91;
      sendEmail($data, false);

      $this->session->set_usermsg(2, 'Success! The HiretheWorld team has received your dispute description and will be in touch with both parties shortly.');

      redirect('freelance/assignments/payments/' . $this->assignment->id);
      return;
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in before raising a dispute.');
      redirect('users/login');
      return;
    }

  }

  /**
   * process dispute with $transaction_id
   */
  public function processDisputePaymentDecline($source_id, $invoice_id)
  {
    $this->assignment->read($source_id);
    $this->invoice->read($invoice_id);

    if (($this->auth_user->id == $this->assignment->provider_id) && $this->invoice->exists())
    {
      if ($this->invoice->isAction('flag_disputed'))
      {
        $this->session->set_usermsg(4, 'This transaction has already been handled.');

        redirect('freelance/assignments/payments/' . $this->assignment->id);
        return;
      }

      // mark invoice as disputed
      $this->invoice->action |= Invoice::$_ACTION['flag_disputed'];
      $this->invoice->action |= ($this->auth_user->hasAdmin()) ? Invoice::$_ACTION['rel_system'] : 0;
      $this->invoice->save();

      $note = $this->input->post('note');
      $note = strip_tags($note);

      $this->load->helper('email');
      $user = new stdClass();
      $user->email_address = (ENVIRONMENT == 'production') ? 'support@hiretheworld.com' : 'htw-support@mailinator.com';
      $data['user'] = $user;
      $data['subject'] = 'Dispute for assignment: ' . $this->assignment->application()->_html->title();
      $data['message'] = _htmltransform($note);

      $data['date'] = $this->invoice->modified;
      $data['amount'] = $this->invoice->rawTotal();
      $data['note'] = _htmltransform($this->invoice->note);

      $data['freelancer_username'] = $this->assignment->provider()->user_name;
      $data['employer_username'] = $this->assignment->client()->user_name;
      $data['freelancer_email'] = $this->assignment->provider()->email_address;
      $data['employer_email'] = $this->assignment->client()->email_address;

      $data['assignment'] = $this->assignment;
      $data['job'] = $this->assignment->job();
      $data['candidate'] = $this->assignment->provider();
      $data['application'] = $this->assignment->application();

      $data['from'] = (ENVIRONMENT == 'production') ? $this->auth_user->email_address : $this->auth_user->user_name . '.spam@hiretheworld.com';
      $data['reply_to'] = $data['from'];
      $data['view'] = 'emails/freelance-dispute-payment-decline';
      $data['exclude_footer'] = true;
      $data['email_type'] = 90;
      sendEmail($data, false);

      $data['user']->email_address = $this->assignment->client()->email_address;
      $data['from'] = 'support@hiretheworld.com';
      $data['reply_to'] = $data['from'];
      $data['view'] = 'emails/freelance-dispute-generic';
      $data['email_type'] = 91;
      sendEmail($data, false);

      $this->session->set_usermsg(2, 'Success! The HiretheWorld team has received your dispute description and will be in touch with both parties shortly.');

      redirect('freelance/assignments/payments/' . $this->assignment->id);
      return;
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in before raising a dispute.');
      redirect('users/login');
      return;
    }

  }

  /**
   * process dispute with escrow funds
   */
  public function processDisputeEscrow($source_id)
  {
    $this->assignment->read($source_id);

    if ($this->assignment->involves($this->auth_user))
    {
      $note = $this->input->post('note');
      $note = strip_tags($note);
      $by = ($this->auth_user->owns($this->assignment->job())) ? 'employer' : 'freelancer';

      $this->load->helper('email');
      $user = new stdClass();
      $user->email_address = (ENVIRONMENT == 'production') ? 'support@hiretheworld.com' : 'htw-support@mailinator.com';
      $data['user'] = $user;
      $data['subject'] = "Dispute (by $by) for escrow amount in assignment: " . $this->assignment->application()->_html->title();
      $data['message'] = _htmltransform($note);

      $data['freelancer_username'] = $this->assignment->provider()->user_name;
      $data['employer_username'] = $this->assignment->client()->user_name;
      $data['freelancer_email'] = $this->assignment->provider()->email_address;
      $data['employer_email'] = $this->assignment->client()->email_address;

      $data['assignment'] = $this->assignment;
      $data['job'] = $this->assignment->job();
      $data['candidate'] = $this->assignment->provider();
      $data['application'] = $this->assignment->application();

      $data['from'] = (ENVIRONMENT == 'production') ? $this->auth_user->email_address : $this->auth_user->user_name . '.spam@hiretheworld.com';
      $data['reply_to'] = $data['from'];
      $data['view'] = 'emails/freelance-dispute-escrow';
      $data['exclude_footer'] = true;
      $data['email_type'] = 90;
      sendEmail($data, false);

      $this->session->set_usermsg(2, 'Success! The HiretheWorld team has received your dispute description and will be in touch with both parties shortly.');

      redirect('freelance/assignments/payments/' . $this->assignment->id);
      return;
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in before raising a dispute.');
      redirect('users/login');
      return;
    }

  }

  public function endAssignment($id)
  {
    $this->load->model('comment', 'comment', true);
    $this->load->model('reason', 'reason', true);
    $this->assignment->read($id);

    if (!empty($this->assignment->end_date))
    {
      $this->session->set_usermsg(4, 'This assignment has already been ended.');
      redirect('freelance/assignments/payments/' . $this->assignment->id);
      return;
    }

    if ($this->auth_user->owns($this->assignment->job()))
    {
      // sanitize payment amount
      $this->form_validation->set_rules('amount', 'Final Payment', 'required|abs|round[2]|clamp_range[0,50000]');
      $this->form_validation->set_rules('reason_id', 'Reason', 'required');

      if ($this->form_validation->run())
      {
        $reason_id = $this->input->post('reason_id');

        $employer_id = $this->assignment->job()->owner_id;
        $freelancer_id = $this->assignment->provider_id;
        $project_id = $this->assignment->project_get_project_id();

        $this->load->model('notification', 'notification', true);
        $this->load->model('payment', 'payment', true);
        $this->load->model('rating', 'rating', true);

        // grab standard payments data
        $data = array();
        $this->payments_data($data, $this->assignment);

        // at this time, make sure that the total amount that needs to
        // be funded is in escrow, except for any pending amounts
        // - the contract won't actually close until all pending amounts
        //   are transferred to the freelancer

        $amount = $this->input->post('amount');
        $note = 'final payment ending contract';

        if ($amount > 0)
        {
          $this->invoice->clear();
          $this->invoice->setRawAmount($this->assignment, $amount);
          $this->invoice->origin_user_id = $this->assignment->job()->owner_id;
          $this->invoice->secondary_user_id = $this->assignment->provider_id;
          $this->invoice->action = Invoice::$_ACTION['fr_final_payment'];
          $this->invoice->note = $note;
          $this->invoice->status = Ledger::$_STATUS['pending'];
          $this->invoice->action |= ($this->auth_user->hasAdmin()) ? Invoice::$_ACTION['rel_system'] : 0;

          $this->invoice->save();

          $parent_id = null;
          $invoice_id = $this->invoice->id;

          $inescrow = $data['ledger']->summary->total;
          $inescrow_parts = $this->operation->totalFRAmountParts($this->assignment, $inescrow);
          $invoice_parts = $this->invoice->amountParts();

          // how much extra do we need to put into escrow?
          $payment_amounts = ($inescrow_parts->total > $invoice_parts->total) ? Operation::zeroAmountParts() : Operation::diffAmountParts($this->invoice->amountParts(), $inescrow_parts);

          $this->operation->addFREscrowFunds($escrow_ok, $this->assignment, $payment_amounts, $note, $this->invoice->id, $parent_id, false);
          if (($escrow_ok === false) && Ledger::ge($payment_amounts->raw, Operation::$_MIN_IMMEDIATE_AMOUNT))
          {
            // invoice failed
            $this->invoice->action |= Invoice::$_ACTION['flag_fail'];
            $this->invoice->status = Ledger::$_STATUS['cancelled'];
            $this->invoice->save();

            $this->session->set_usermsg(4, 'Payment failed');
            redirect('freelance/assignments/payments/' . $this->assignment->id);
            return;
          }
          else
          {
            // The project balance that we got earlier is how much was
            // originally in the project account.  If the project balance was
            // greater than the invoice total, then log the invoice total
            // amount, else log all of the project balance as what we used.
            if (Ledger::ge($inescrow, $this->invoice->amt_total))
            {
              $this->invoice->prj_subtotal = $this->invoice->amt_freelancer + $this->invoice->amt_htw;
              $this->invoice->prj_total = $this->invoice->amt_total;
            }
            else
            {
              $this->invoice->prj_subtotal = Invoice::getRawEscrowAmount($this->invoice->project_id);
              $this->invoice->prj_total = $inescrow;
            }

            // invoice is complete
            $status = ($escrow_ok) ? Ledger::$_STATUS['completed'] : Ledger::$_STATUS['pending'];
            $this->invoice->setStatus($status);
            $this->invoice->save();
          }

          $this->notification->fundPayment($this->assignment, $amount);
          $this->session->set_usermsg(2, 'You have successfully made a payment of ' . money($amount) . ' and ended the project "' . $this->assignment->application()->provider_title . '".  If you have further suggestions, please let us know in our <a href="' . site_url('forum') . '">forum</a>');
        }
        else
        {
          $this->session->set_usermsg(2, 'You have successfully ended the project "' . $this->assignment->application()->provider_title . '".  If you have further suggestions, please let us know in our <a href="' . site_url('forum') . '">forum</a>');
        }

        // decline any proposed escrow requests
        $proposed_ids = Ledger::x_listTransactionIds($employer_id, null, $employer_id, $project_id, false, false, Ledger::$_STATUS['proposed'], null, false, false, false, false, Ledger::$_ATTR['cancelled'] | Ledger::$_ATTR['completed'] | Ledger::$_ATTR['reversed']);
        Ledger::reverseTransactionIds($proposed_ids);
        Invoice::cancelByTransactionId($proposed_ids);

        // decline any proposed payment requests excluding any autobill invoices
        $this->load->helper('array');
        $autobill_invoices = Invoice::projectAutobillInvoices($project_id);
        $autobill_invoice_ids = extract_subelements_from_array($autobill_invoices, 'id');

        // If we pass an empty array it will get all transaction ids in the table.
        if( count($autobill_invoice_ids) )
          $autobill_transactions = Ledger::listTransactionIds(false, false, false, false, false, false, $autobill_invoice_ids, false, null);
        else
          $autobill_transactions = array();

        $proposed_ids = Ledger::listTransactionIds(array($data['employer_id'], $data['freelancer_id']), $data['project_id'], false, Ledger::$_STATUS['proposed'], null, false, false, false, Ledger::$_ATTR['cancelled'] | Ledger::$_ATTR['completed'] | Ledger::$_ATTR['reversed']);
        $proposed_ids = (empty($proposed_ids)) ? array() : array_diff($proposed_ids, $autobill_transactions);

        Ledger::rejectTransfer($proposed_ids);
        Invoice::cancelByTransactionId($proposed_ids);

        // payment complete; handle ratings
        Rating::rateProvider($this->assignment->provider_id, $this->assignment, $this->input->post('provider_rating'));
        $this->assignment->rateSite( $this->input->post('site_rating'), 'client' );
        $this->assignment->reason_id = $this->input->post('reason_id');
        $this->assignment->end_date = dbtime();
        $this->assignment->save();

        if ( trim($this->input->post('comments_for_provider')) )
        {
          $this->comment->body = $this->input->post('comments_for_provider');
          $this->comment->date = dbtime();
          $this->comment->user_id = $this->assignment->job()->owner_id;
          $this->comment->toProvider($this->assignment);
        }

        $this->notification->assignmentEnded($this->assignment, $this->input->post('comments_for_provider'));

        if ( trim($this->input->post('site_comments')) )
        {
          $this->comment->clear();
          $this->comment->body = $this->input->post('site_comments');
          $this->comment->date = dbtime();
          $this->comment->user_id = $this->assignment->job()->owner_id;
          $this->comment->toSite($this->assignment);
        }

        $this->assignment->application()->end();
      }
      else
      {
        // shouldn't get to here
        $this->session->set_usermsg(4, 'You have supplied an invalid amount.');
      }

    }
    else
    {
      $data['data'] = false;
      $this->session->set_usermsg(4, 'Sorry, you cannot leave feedback because you are not the freelancer hired for this project.');
    }

    redirect('freelance/assignments/view/' . $this->assignment->id);
  }

  public function feedback($id)
  {
    $this->assignment->read($id);
    if( $this->auth_user->loggedIn() ) // check for log in
    {
      if ($this->auth_user->id == $this->assignment->provider_id) // check if auth_user is the provider
      {
        if( !$this->auth_user->rated($this->assignment) )
        {
          // may not leave feedback resulting in funds transfer if
          // employer does not have a valid payment method
          $this->payments_data($data, $this->assignment);
          if ($this->assignment->client()->canVerifyBalance($data['ledger']->summary->total, $this->assignment->project_get_project_id()))
          {
            $this->load->model('rating', 'rating', true);
            $this->load->model('htw_user', 'client', true);

            $this->client = $this->assignment->client();

            $data['assets']     = get_assets('freelance/assignments/feedback');
            $data['view']       = 'assignments/feedback';
            $data['page_title'] = 'Give Feedback to '.$this->client->displayName(false);
            $data['page_description'] = '';

            $data['assignment'] = $this->assignment;
            $data['client_ratings'] = Rating::client();
            $data['site_ratings'] = Rating::site();

            $this->load->view('includes/main', $data);
          }
          else
          {
            $this->session->set_usermsg(3, 'You may not leave feedback until your employer has enough verified funds.');
            redirect('freelance/assignments/payments/' . $this->assignment->id);
            return;
          }

        }
        else
        {
          $this->session->set_usermsg(4, 'You have already provided your feedback for this project.');
          redirect('freelance/assignments/view/' . $this->assignment->id);
          return;
        }

      }
      else
      {
        $this->session->set_usermsg(4, 'Sorry, you cannot leave feedback because you are not the freelancer hired for this project.');
        redirect('home');
        return;
      }
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in before leaving feedback for this employer.');
      redirect('users/login');
      return;
    }
  }

  /**
   * Contractor providing feedback for the employer
   */
  public function processFeedback($id)
  {
    $this->load->model('comment', 'comment', true);
    $this->load->model('invoice', 'invoice', true);

    $this->assignment->read($id);
    $this->contract = $this->assignment->application();

    if( $this->contract->is('completed') )
    {
      if(!$this->auth_user->rated($this->assignment))
      {
        // may not leave feedback resulting in funds transfer if
        // employer does not have a valid payment method
        $this->payments_data($data, $this->assignment);
        if ($this->assignment->client()->canVerifyBalance($data['ledger']->summary->total, $this->assignment->project_get_project_id()))
        {
          $this->load->model('rating', 'rating', true);

          Rating::rateClient($this->assignment->job()->owner_id, $this->assignment, $this->input->post('client_rating'));
          $this->assignment->rateSite( $this->input->post('site_rating'), 'provider' );
          $this->assignment->save();

          if (trim($this->input->post('comments_for_client')))
          {
            $this->comment->body = $this->input->post('comments_for_client');
            $this->comment->date = dbtime();
            $this->comment->user_id = $this->assignment->provider_id;
            $this->comment->toClient($this->assignment);
          }

          if (trim($this->input->post('site_comments')))
          {
            $this->comment->clear();
            $this->comment->body = $this->input->post('site_comments');
            $this->comment->date = dbtime();
            $this->comment->user_id = $this->assignment->provider_id;
            $this->comment->toSite($this->assignment);
          }

          $this->assignment->application()->finalize();

          // transfer any remaining funds out of this project
          $this->operation->releaseFRFinalPayment($this->assignment);

          $this->session->set_usermsg(2, 'Your feedback has been successfully submitted.  If you have further suggestions, please let us know in our <a href="' . site_url('forum') . '">forum</a>');
          redirect('freelance/assignments/view/' . $this->assignment->id);
          return;
        }
        else
        {
          $this->session->set_usermsg(3, 'You may not leave feedback until your employer has enough verified funds.');
          redirect('freelance/assignments/payments/' . $this->assignment->id);
          return;
        }

      }
      else
      {
        $this->session->set_usermsg(4, 'You have already provided your feedback for this project.');
        redirect('freelance/assignments/view/' . $this->assignment->id);
        return;
      }

    }

    redirect('home/dashboard');
  }

}
