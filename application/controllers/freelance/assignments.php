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
      return false;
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
    }
  }

  /**
   * default controller function
   */
  public function index()
  {
    $this->mine();
  }

  public function view($id)
  {
    if( $this->auth_user->inContract($id) or $this->auth_user->isAdministrator() )
    {
      $this->assignment->read($id);
      $application = $this->assignment->application();

      if( $application->is('pending') )
      {
        redirect('freelance/jobs/view/' . $this->job->id);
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
        $data['provider_comments'] = $this->assignment->feedbackCommentsProvider();
        $data['client_comments'] = $this->assignment->feedbackCommentsClient();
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

    $data['employer_id'] = $employer_id;
    $data['freelancer_id'] = $freelancer_id;
    $data['project_id'] = $project_id;

    $data['ledger'] = $ledger;
    $data['fixed_bid'] = $fixed_bid;
    $data['terms'] = $terms;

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
        redirect('freelance/jobs/view/' . $this->job->id);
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
        redirect('freelance/jobs/view/'.$this->job->id);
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

      $data['assets'] = get_assets('freelance/assignments/discussion');
      $data['section'] = 'discussion';
      $data['page'] = 'discussion';
      $data['view'] = 'assignments/view';
      $data['tab_header'] = 'Messages';
      $data['page_title'] = 'Contract &raquo; ' .$this->assignment->application()->_html->title();
      $data['page_description'] = '';

      $this->load->view('includes/main', $data);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as this project\'s employer or freelancer before viewing this page.');
      redirect('users/login');
    }

  }

  public function files($id)
  {
    if( $this->auth_user->inContract($id) or $this->auth_user->isAdministrator() )
    {
      $this->assignment->read($id);
      $application = $this->assignment->application();

      if( $application->is('pending') )
      {
        redirect('freelance/jobs/view/' . $this->job->id);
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

      $data['assets'] = get_assets('freelance/assignments/files');
      $data['section'] = 'files';
      $data['page'] = 'files';
      $data['view'] = 'assignments/view';
      $data['tab_header'] = 'Files';
      $data['page_title'] = 'Contract &raquo; ' .$this->job->title;
      $data['page_description'] = '';

      $this->load->view('includes/main', $data);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as this project\'s employer or freelancer before viewing this page.');
      redirect('users/login');
    }
  }

  private function getWeek($date)
  {
    $date = strtotime($date);
    $day_of_week = date('w', $date);
    $start_time = date('Y-m-d 00:00:00', strtotime('-' . $day_of_week . 'days', $date));
    $end_time = date('Y-m-d 23:59:59', strtotime('+' . 7-$day_of_week . 'days', $date));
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

    $ret =  array('start' => $start_time, 'end' => $end_time);
  }

  public function workdiary_ajax($id, $start_date, $time_scale, $page)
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

          $today_start = date('Y-m-d 00:00:00', strtotime($output['new_date']));
          $today_end = date('Y-m-d 23:59:59', strtotime($output['new_date'])); 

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
      $file_uploads = $application->logMessageList(SystemLog::getMessageOffset('Contract', Contract::$_LOG_TYPES['file_uploaded']), null, array('object_key'=> $application->id, 'modified >=' => $today_start, 'modified <=' => $today_end));

      if( $file_uploads )
      {
        $messages = array_merge($messages, $file_uploads);
        uasort($messages, array($this, 'sort_updates'));
      }

      // Check if updates belong in the same group
      // timetotals contains total time for each working period
      $timeTotals = array();
      $last_message = null;
      $last_start_timestamp = null;

      //grouped_updates is in descending order and contains all the records
      //working_hours is in ascending order and contains only the generated start/stop records
      $grouped_updates = array();

      // We will add the last end record to working_hours at the end of this for each
      $end_record;

      foreach( $messages  as $key => $message)
      {
        // if this is the first record add the end time
        if(count($grouped_updates) == 0)
        {
          //create stop record
          $stop = (object)array(
              'interval'  => 0,
              'status'    => 3, 
              'comment'   => null,
              'type'      => workdiary::$_TYPES['stop'],
              'timestamp' => $message->end_timestamp);

          $grouped_updates[] = $stop;
          $timeTotals[] = strtotime($stop->timestamp);
        }

        if( $message->end_timestamp != $last_start_timestamp  && $last_start_timestamp != null && $message->end_timestamp != null)
        {
          //create stop/start records
          $start = (object)array(
              'interval'  => 0,
              'status'    => 3, 
              'comment'   => null,
              'type'      => workdiary::$_TYPES['start'],
              'timestamp' => $last_start_timestamp);
          $stop = (object)array(
              'interval'  => 0,
              'status'    => 3, 
              'comment'   => null,
              'type'      => workdiary::$_TYPES['stop'],
              'timestamp' => $message->end_timestamp);

          // add the records to both working_hours and grouped_updates
          // grouped_updates : descending
          $grouped_updates[] = $start;
          $grouped_updates[] = $stop;

          // calculate the total time now that we have a start record
          $last_end = end($timeTotals);
          $timeTotals[key($timeTotals)] = $last_end - strtotime($start->timestamp);

          // add the new end time to our timeTotal list
          $timeTotals[] = strtotime($stop->timestamp);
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
        else
        {
          $grouped_updates[] = $message;
        }

        $last_message = (isset($message->comment)) ? $message->comment : '';
        $last_start_timestamp = $message->start_timestamp;

        // this is the last message assume that the start time is now
        if( $message == end($messages) )
        {
          $start = (object)array(
              'interval'  => 0,
              'status'    => 3, 
              'comment'   => null,
              'type'      => workdiary::$_TYPES['start'],
              'timestamp' => $message->start_timestamp);

          $grouped_updates[] = $start;

          $last_end = end($timeTotals);
          $timeTotals[key($timeTotals)] = $last_end - strtotime($start->timestamp);
        }
      }

      $data['work_diary'] = $grouped_updates;
      $data['end_time_totals'] = $timeTotals;
      $data['selected_date'] = ( isset($output['new_date']) ) ? $output['new_date'] : $start_date;
      $data['start_date'] = $start_time;
      $data['end_date'] = $end_time;
      $data['working_times'] = $this->assignment->calculateWorkingPercents($start_time, $end_time, $time_scale);
      $data['assignment'] = $this->assignment;
      $data['job'] = $application->job();
      $data['scale'] = $time_scale;
      $data['updateObject'] = $this->workdiary;
      $data['page'] = $page;


      $output['workdiary'] = $this->load->view('freelance/assignments/workdiary_ajax', $data, true);
      $output['graph'] = $this->load->view('freelance/assignments/workdiary_graph', $data, true);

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
    $a_compare = ( isset($a->modified) ) ? strtotime($a->modified) : strtotime($a->timestamp);
    $b_compare = ( isset($b->modified) ) ? strtotime($b->modified) : strtotime($b->timestamp);

    if( $a_compare == $b_compare )
    {
      return 0;
    }
    else
    {
      return ($a_compare < $b_compare) ? 1 : -1;
    }

  }

  public function workdiary($id, $date = null, $scale = 'day')
  {

    if( $this->auth_user->inContract($id) or $this->auth_user->isAdministrator() )
    {
      $this->assignment->read($id);
      $application = $this->assignment->application();

      if( $application->is('pending') )
      {
        redirect('freelance/jobs/view/' . $this->job->id);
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

      $data['assets'] = get_assets('freelance/assignments/workdiary');
      $data['section'] = 'workdiary';
      $data['page'] = 'workdiary';
      $data['view'] = 'assignments/view';
      $data['page_title'] = 'Contract &raquo; ' .$this->assignment->application()->_html->title();
      $data['page_description'] = '';

      $this->load->view('includes/main', $data);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as this job\'s employer or freelancer before viewing this page.');
      redirect('users/login');
    }
  }

  public function approveUpdate($id)
  {
    $this->assignment->read($id);
    if( ( $this->auth_user->owns($this->assignment->job()) && $this->auth_user->inContract($id) ) or $this->auth_user->isAdministrator() )
    {
      $application = $this->assignment->application();

      if( $application->is('pending') )
      {
        redirect('freelance/jobs/view/' . $this->job->id);
        return;
      }

      $this->load->model('workdiary');
      $this->workdiary->read($this->input->post('update_id'));
      $this->workdiary->approve();

      $this->session->set_usermsg(2, 'You have successfully approved a work update.');
      redirect('freelance/assignments/workdiary/' . $this->assignment->id);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as this job\'s employer or freelancer before viewing this page.');
      redirect('users/login');
    }
  }

  public function editUpdate($id, $isAjax = false)
  {
    $this->assignment->read($id);
    if( $this->auth_user->inContract($id) or $this->auth_user->isAdministrator() )
    {
      $application = $this->assignment->application();

      if( $application->is('pending') )
      {
        redirect('freelance/jobs/view/' . $this->job->id);
        return;
      }

      $this->load->model('workdiary');
      $this->workdiary->read($this->input->post('update_id'));
      $this->workdiary->comment = $this->input->post('comment');
      $this->workdiary->percent_complete = $this->input->post('percent_complete');
      
      $next_update = $this->workdiary->findNextUpdate($id, $this->workdiary->end_timestamp);

      // This must be latest update
      if( $next_update == null )
      {
        $this->assignment->percent_complete = $this->workdiary->percent_complete;
        $this->assignment->save();
      }

      $this->workdiary->save();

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
        redirect('freelance/assignments/workdiary/' . $this->assignment->id);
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
      }
    }
  }

  public function rejectUpdate($id)
  {
    $this->assignment->read($id);
    if( ( $this->auth_user->owns($this->assignment->job()) && $this->auth_user->inContract($id) ) or $this->auth_user->isAdministrator() )
    {
      $application = $this->assignment->application();

      if( $application->is('pending') )
      {
        redirect('freelance/jobs/view/' . $this->job->id);
        return;
      }

      $this->load->model('workdiary');
      $this->workdiary->read($this->input->post('update_id'));
      $this->workdiary->reject();

      $this->session->set_usermsg(2, 'You have successfully rejected a work update.');
      redirect('freelance/assignments/workdiary/' . $this->assignment->id);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as this job\'s employer or freelancer before viewing this page.');
      redirect('users/login');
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
        redirect('freelance/jobs/view/' . $this->job->id);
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
        redirect('freelance/assignments/workdiary/' . $this->assignment->id);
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
        redirect('freelance/jobs/view/' . $this->job->id);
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
        redirect('freelance/assignments/workdiary/' . $this->assignment->id);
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
      }
    }
  }

  public function makePayment($id)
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

      // attempt to accept any outstanding escrow requests first
      $transaction_id = $this->getEarliestPaymentRequestTransactionId($this->assignment);
      if ($transaction_id)
      {
        $this->approveEscrowRequest($id, $transaction_id);
        return;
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
        $data['tab_header'] = 'Release Escrow';
        $data['page_title'] = 'Contract &raquo; ' .$this->assignment->application()->_html->title();
        $data['page_description'] = '';

        $this->load->view('includes/main', $data);
      }
      else
      {
        $a = '<a href="' . site_url('/financials/payments/') . '">';
        $this->session->set_usermsg(3, 'You do not have enough verified funds to complete this transaction.  Please add and/or verify a '.$a.'payment method</a>.');
        redirect('freelance/assignments/payments/' . $this->assignment->id);
      }

    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as this project\'s owner before making a payment.');
      redirect('users/login');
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

      // attempt to accept any outstanding escrow requests first
      $transaction_id = $this->getEarliestFundEscrowTransactionId($this->assignment);
      if ($transaction_id)
      {
        $this->approveEscrowRequest($id, $transaction_id);
        return;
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
      }

    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as this project\'s owner before funding escrow account.');
      redirect('users/login');
    }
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
      $data['tab_header'] = 'Request Release';
      $data['page_title'] = 'Contract &raquo; ' .$this->assignment->application()->_html->title();
      $data['page_description'] = '';

      $this->load->view('includes/main', $data);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as a freelancer before making a fund request.');
      redirect('users/login');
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
    }
  }

  public function ending($id)
  {
    if ( $this->auth_user->loggedIn() ) // check for logged in
    {
      $this->assignment->read($id);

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
        $data['provider_ratings'] = $this->rating->provider();
        $data['site_ratings'] = $this->rating->site();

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
      }
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as the employer before ending this contract.');
      redirect('users/login');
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

    if ($this->auth_user->owns($this->assignment->job()))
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
      $data['tab_header'] = 'Withdraw Escrow';
      $data['page_title'] = 'Withdraw Escrow';
      $data['page_description'] = '';

      $this->load->view('includes/main', $data);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in before raising a dispute.');
      redirect('users/login');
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
          $this->invoice->action |= ($this->auth_user->isAdministrator()) ? Invoice::$_ACTION['rel_system'] : 0;
          $this->invoice->save();

          $this->operation->handleFRPayment($escrow_ok, $this->assignment, $this->invoice, $note);
          if (($escrow_ok === false) && Ledger::ge($this->invoice->rawTotal(), Operation::$_MIN_IMMEDIATE_AMOUNT))
          {
            // payment failed
            $this->invoice->setStatus(Ledger::$_STATUS['cancelled']);
            $this->invoice->action |= Invoice::$_ACTION['flag_fail'] | Invoice::$_ACTION['rel_system'];
            $this->invoice->save();

            $this->session->set_usermsg(4, 'Payment failed');
          }
          else
          {
            if ($escrow_ok)
            {
              // payment completed
              $this->invoice->setStatus(Ledger::$_STATUS['completed']);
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
          $this->invoice->action |= ($this->auth_user->isAdministrator()) ? Invoice::$_ACTION['rel_system'] : 0;
          $this->invoice->save();

          $this->operation->addFREscrowFunds($escrow_ok, $this->assignment, $this->invoice->amountParts(), $note, $this->invoice->id, null, false);
          if (($escrow_ok === false) && Ledger::ge($this->invoice->rawTotal(), Operation::$_MIN_IMMEDIATE_AMOUNT))
          {
            // escrow funding failed
            $this->invoice->setStatus(Ledger::$_STATUS['cancelled']);
            $this->invoice->action |= Invoice::$_ACTION['flag_fail'] | Invoice::$_ACTION['rel_system'];
            $this->invoice->save();

            $this->session->set_usermsg(4, 'Escrow funding failed');
          }
          else
          {
            if ($escrow_ok)
            {
              // escrow funding completed
              $this->invoice->setStatus(Ledger::$_STATUS['completed']);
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
        $this->invoice->action |= ($this->auth_user->isAdministrator()) ? Invoice::$_ACTION['rel_system'] : 0;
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
        $this->invoice->action |= ($this->auth_user->isAdministrator()) ? Invoice::$_ACTION['rel_system'] : 0;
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
    if (($this->auth_user->id == $this->assignment->provider_id) || $this->auth_user->owns($this->assignment->job()) || $this->auth_user->isAdministrator())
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
              $this->auth_user->isAdministrator()
            )
          {
            $this->invoice->setStatus(Ledger::$_STATUS['cancelled']);

            if ($this->auth_user->owns($this->assignment->job()))
            {
              $this->invoice->action |= Invoice::$_ACTION['rel_employer'];
            }

            $this->invoice->action |= ($this->auth_user->isAdministrator()) ? Invoice::$_ACTION['rel_system'] : 0;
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
      $data['tab_header'] = ($transaction_pair[1]->user_id == $data['employer_id']) ? 'Fund Escrow Account' : 'Release Escrow';
      $data['page_title'] = 'Contract &raquo; ' .$this->assignment->application()->_html->title();
      $data['page_description'] = '';

      $this->load->view('includes/main', $data);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as this project\'s owner before funding escrow account.');
      redirect('users/login');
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
          $this->invoice->action |= ($this->auth_user->isAdministrator()) ? Invoice::$_ACTION['rel_system'] : 0;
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
          $this->invoice->action |= ($this->auth_user->isAdministrator()) ? Invoice::$_ACTION['rel_system'] : 0;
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

      $transaction_pair = $transaction_pairs[$transaction_id];
      if ($transaction_pair[0]->attr & (Ledger::$_ATTR['cancelled'] | Ledger::$_ATTR['completed'] | Ledger::$_ATTR['reversed']))
      {
        $this->session->set_usermsg(4, 'This transaction has already been handled.');

        redirect('freelance/assignments/payments/' . $this->assignment->id);
        return;
      }

      if ($this->invoice->read($transaction_pair[0]->invoice_id))
      {
        $amount = $transaction_pair[0]->debit;
        $note = $transaction_pair[0]->note;
        $parent_id = $transaction_pair[0]->parent_id;

        // Allow the client to pay only if he has a verified payment method or has enough money on his account
        if ($this->assignment->client()->canVerifyBalance($this->invoice->amt_total, $this->assignment->project_get_project_id()))
        {
          $this->operation->handleFRPayment($escrow_ok, $this->assignment, $this->invoice, $note, $parent_id);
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
            $this->invoice->action |= ($this->auth_user->isAdministrator()) ? Invoice::$_ACTION['rel_system'] : 0;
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
        $this->invoice->action |= ($this->auth_user->isAdministrator()) ? Invoice::$_ACTION['rel_system'] : 0;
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

      sendEmail($data, false);

      $data['user']->email_address = $this->assignment->provider()->email_address;
      $data['from'] = 'support@hiretheworld.com';
      $data['reply_to'] = $data['from'];
      $data['view'] = 'emails/freelance-dispute-generic';
      sendEmail($data, false);

      $this->session->set_usermsg(2, 'Success! The HiretheWorld team has received your dispute description and will be in touch with both parties shortly.');

      redirect('freelance/assignments/payments/' . $this->assignment->id);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in before raising a dispute.');
      redirect('users/login');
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
      $this->invoice->action |= ($this->auth_user->isAdministrator()) ? Invoice::$_ACTION['rel_system'] : 0;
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

      sendEmail($data, false);

      $data['user']->email_address = $this->assignment->client()->email_address;
      $data['from'] = 'support@hiretheworld.com';
      $data['reply_to'] = $data['from'];
      $data['view'] = 'emails/freelance-dispute-generic';
      sendEmail($data, false);

      $this->session->set_usermsg(2, 'Success! The HiretheWorld team has received your dispute description and will be in touch with both parties shortly.');

      redirect('freelance/assignments/payments/' . $this->assignment->id);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in before raising a dispute.');
      redirect('users/login');
    }

  }

  /**
   * process dispute with escrow funds
   */
  public function processDisputeEscrow($source_id)
  {
    $this->assignment->read($source_id);

    if ($this->auth_user->owns($this->assignment->job()))
    {
      $note = $this->input->post('note');
      $note = strip_tags($note);

      $this->load->helper('email');
      $user = new stdClass();
      $user->email_address = (ENVIRONMENT == 'production') ? 'support@hiretheworld.com' : 'htw-support@mailinator.com';
      $data['user'] = $user;
      $data['subject'] = 'Dispute for escrow amount in assignment: ' . $this->assignment->application()->_html->title();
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

      sendEmail($data, false);

      $this->session->set_usermsg(2, 'Success! The HiretheWorld team has received your dispute description and will be in touch with both parties shortly.');

      redirect('freelance/assignments/payments/' . $this->assignment->id);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in before raising a dispute.');
      redirect('users/login');
    }

  }

  public function endAssignment($id)
  {
    $this->load->model('comment', 'comment', true);
    $this->load->model('reason', 'reason', true);
    $this->assignment->read($id);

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

        // always decline any proposed escrow requests
        $proposed_ids = Ledger::x_listTransactionIds($employer_id, null, $employer_id, $project_id, false, false, Ledger::$_STATUS['proposed'], null, false, false, false, false, Ledger::$_ATTR['cancelled'] | Ledger::$_ATTR['completed'] | Ledger::$_ATTR['reversed']);
        Ledger::reverseTransactionIds($proposed_ids);
        Invoice::cancelByTransactionId($proposed_ids);

        $amount = 0;
        $invoice_id = null;
        $parent_id = null;

        if ($reason_id != 1)
        {
          // reason was 'incomplete' or 'cancelled'

          // decline any proposed payment requests
          $proposed_ids = Ledger::listTransactionIds(array($data['employer_id'], $data['freelancer_id']), $data['project_id'], false, Ledger::$_STATUS['proposed'], null, false, false, false, Ledger::$_ATTR['cancelled'] | Ledger::$_ATTR['completed'] | Ledger::$_ATTR['reversed']);
          Ledger::rejectTransfer($proposed_ids);
          Invoice::cancelByTransactionId($proposed_ids);

          // force pay out of the entire escrow amount
          $amount = $data['ledger']->summary->raw;

          // add on employer-entered amount
          if ($this->input->post('amount') > 0)
          {
            $extra_amount = $this->input->post('amount');
            $extra_amount = ($extra_amount < 0) ? 0 : $extra_amount; // clamp to 0

            $amount += $extra_amount;
          }

          if ($amount > 0)
          {
            $note = 'escrow payout at end of contract';

            $this->invoice->clear();
            $this->invoice->setRawAmount($this->assignment, $amount);
            $this->invoice->origin_user_id = $this->assignment->job()->owner_id;
            $this->invoice->secondary_user_id = $this->assignment->provider_id;
            $this->invoice->action = Invoice::$_ACTION['fr_final_payment'];
            $this->invoice->note = $note;
            $this->invoice->status = Ledger::$_STATUS['completed'];
            $this->invoice->action |= ($this->auth_user->isAdministrator()) ? Invoice::$_ACTION['rel_system'] : 0;
            $this->invoice->save();

            $invoice_id = $this->invoice->id;

            // leave funds in escrow until freelancer leaves feedback
          }

        }
        else
        {
          // reason was 'completed'

          // calculate amounts for transfer verification checks
          // - these amounts are different from what is displayed
          //   because we are interested in the actual amount (post-tax)
          //   that will be paid out of the employer's project account
          $post_amount = 0;
          if ($this->input->post('amount') > 0)
          {
            $post_amount = $this->input->post('amount');
            $post_amount = ($post_amount < 0) ? 0 : $post_amount; // clamp to 0
          }
          $post_amount = floatval($post_amount);

          $pending = $data['ledger']->pending->raw - $data['ledger']->pending_escrow->raw;
          $pending = ($pending < 0) ? 0 : $pending; // clamp to 0

          $inescrow = $data['ledger']->summary->raw + $data['ledger']->pending_escrow->raw;
          $inescrow = ($inescrow < 0) ? 0 : $inescrow; // clamp to 0

          $unapproved = $data['ledger']->payment_escrow_nooverlap->raw;
          $unapproved = ($unapproved < 0) ? 0 : $unapproved; // clamp to 0

          $subtotal = Ledger::roundExternal($post_amount + $pending + $unapproved + $inescrow);
          $tax = Ledger::roundExternal($subtotal * $this->assignment->feeRateNow() * $this->assignment->taxRateNow());
          $total = Ledger::roundExternal($subtotal + $tax);

          // employer may not complete a contract without sufficient
          // verified funds
          if (!$this->assignment->client()->canVerifyBalance($total, $this->assignment->project_get_project_id()))
          {
            $a = '<a href="' . site_url('/financials/payments/') . '">';
            $this->session->set_usermsg(3, 'You do not have enough verified funds to complete this transaction.  Please add and/or verify a '.$a.'payment method</a>.');
            redirect('freelance/assignments/payments/' . $this->assignment->id);
            return;
          }

          $amount_acc = 0;

          // complete all proposed transactions
          $proposed_ids = Ledger::listTransactionIds(array($data['employer_id'], $data['freelancer_id']), $data['project_id'], false, Ledger::$_STATUS['proposed'], null, false, false, false, Ledger::$_ATTR['cancelled'] | Ledger::$_ATTR['completed'] | Ledger::$_ATTR['reversed']);
          $transaction_pairs = Ledger::listTransactionPairs($proposed_ids);
          $transaction_pairs = ($transaction_pairs === false) ? array() : $transaction_pairs;
          foreach ($transaction_pairs as $transaction_pair)
          {
            if ($transaction_pair[0]->attr & (Ledger::$_ATTR['cancelled'] | Ledger::$_ATTR['completed'] | Ledger::$_ATTR['reversed']))
            {
              continue;
            }

            if ($this->invoice->read($transaction_pair[0]->invoice_id))
            {
              $transaction_id = $transaction_pair[0]->id;
              $amount = $transaction_pair[0]->debit;
              $note = $transaction_pair[0]->note;
              $parent_id = $transaction_pair[0]->parent_id;

              $this->operation->handleFRPayment($escrow_ok, $this->assignment, $this->invoice, $note, $parent_id);
              Ledger::markTransferCompleted($transaction_id);

              $amount_acc += $this->invoice->amt_total;

              $this->notification->acceptPayment($this->assignment, $this->invoice->rawTotal());
            }

          }

          // create a new transaction of post amount
          $amount = 0;
          if ($this->input->post('amount') > 0)
          {
            $amount = $this->input->post('amount');
            $amount = ($amount < 0) ? 0 : $amount; // clamp to 0
          }

          // add any escrow funds into $amount
          $amount += $data['ledger']->escrow_payment_nooverlap->raw;

          if ($amount > 0)
          {
            $note = 'final payment ending contract';
            $parent_id = null;

            // Do not consider escrow funds in amount to process at this
            // time because we will not be paying out escrow funds yet.
            // This amount is transferred into escrow pending payout.
            $payment_amounts = $this->operation->rawFRAmountParts($this->assignment, $amount - $data['ledger']->escrow_payment_nooverlap->raw);

            $this->invoice->clear();
            $this->invoice->setRawAmount($this->assignment, $amount);
            $this->invoice->origin_user_id = $this->assignment->job()->owner_id;
            $this->invoice->secondary_user_id = $this->assignment->provider_id;
            $this->invoice->action = Invoice::$_ACTION['fr_final_payment'];
            $this->invoice->note = $note;
            $this->invoice->status = Ledger::$_STATUS['pending'];
            $this->invoice->action |= ($this->auth_user->isAdministrator()) ? Invoice::$_ACTION['rel_system'] : 0;

            // nudge the payment_amounts total by what is necesary to
            // make it match the invoice amount (limit to $0.01)
            $this->invoice->nudgeAmountParts($data['ledger']->escrow_payment_nooverlap->total + $payment_amounts->total, $payment_amounts);

            $this->invoice->save();

            $this->operation->addFREscrowFunds($escrow_ok, $this->assignment, $payment_amounts, $note, $this->invoice->id, $parent_id, false);

            $amounts = $this->operation->rawFRAmountParts($this->assignment, $amount);
            $amount_acc += $amounts->total;

            $this->notification->acceptPayment($this->assignment, $amounts->raw);
          }

        }

        // add transfers onto pending escrow funding transactions
        // - these ONLY cover pending escrow funding, and NOT pending
        //   payments (because pending payments are already transferred
        //   to the freelancer when batch processing runs)
        if (Ledger::gt($data['ledger']->pending_escrow->total, 0))
        {
          // cancel out pending escrow deposits first
          $tx_ids = Ledger::x_listTransactionIds($employer_id, null, $employer_id, $project_id, false, false, Ledger::$_STATUS['pending'], null, false, false, false, false, Ledger::$_ATTR['cancelled'] | Ledger::$_ATTR['completed'] | Ledger::$_ATTR['reversed']);
          Ledger::reverseTransactionIds($tx_ids);

          // do not transfer funds to freelancer: leave in escrow until
          // feedback is provided by the freelancer
          $this->operation->addFREscrowFunds($escrow_ok, $this->assignment, $data['ledger']->pending_escrow, 'consolidating pending escrow funding', $invoice_id, $parent_id, false);

          // update invoice amount with pending escrow transfer
          $amount += $data['ledger']->pending_escrow->raw;
          $this->invoice->setRawAmount($this->assignment, $amount);
          $this->invoice->action |= ($this->auth_user->isAdministrator()) ? Invoice::$_ACTION['rel_system'] : 0;
          $this->invoice->save();

          $amount_acc += $data['ledger']->pending_escrow->total;
        }

        // feedback messages
        if ($amount_acc > 0)
        {
          $this->session->set_usermsg(2, 'You have successfully made a payment of ' . money($amount_acc) . ' and ended the project "' . $this->assignment->application()->provider_title . '".');
        }
        else
        {
          $this->session->set_usermsg(2, 'You have successfully ended the project "' . $this->assignment->application()->provider_title . '".');
        }

        $this->load->model('notification', 'notification', true);
        $this->notification->fundPayment($this->assignment, $amounts->raw);

        // payment complete; handle ratings
        $this->rating->rateProvider( $this->assignment->id, $this->assignment->provider_id, 3, $this->input->post('provider_rating') );
        $this->assignment->rateSite( $this->input->post('site_rating'), 'client' );
        $this->assignment->reason_id = $this->input->post('reason_id');
        $this->assignment->end_date = date('Y-m-d H:i:s');
        $this->assignment->save();

        if ( trim($this->input->post('comments_for_provider')) )
        {
          $this->comment->body = $this->input->post('comments_for_provider');
          $this->comment->date = date('Y-m-d H:i:s');
          $this->comment->user_id = $this->assignment->job()->owner_id;
          $this->comment->toProvider($this->assignment->id, config_item('sites')->freelance);
        }

        $this->notification->assignmentEnded($this->assignment, $this->input->post('comments_for_provider'));

        if ( trim($this->input->post('comments_for_site')) )
        {
          $this->comment->clear();
          $this->comment->body = $this->input->post('site_comments');
          $this->comment->date = date('Y-m-d H:i:s');
          $this->comment->user_id = $this->assignment->job()->owner_id;
          $this->comment->toSite($this->assignment->id, config_item('sites')->freelance);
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
            $data['client_ratings'] = $this->rating->client();
            $data['site_ratings'] = $this->rating->site();

            $this->load->view('includes/main', $data);
          }
          else
          {
            $this->session->set_usermsg(3, 'You may not leave feedback until your employer has enough verified funds.');
            redirect('freelance/assignments/payments/' . $this->assignment->id);
          }

        }
        else
        {
          $this->session->set_usermsg(4, 'You have already provided your feedback for this project.');
          redirect('freelance/assignments/view/' . $this->assignment->id);
        }

      }
      else
      {
        $this->session->set_usermsg(4, 'Sorry, you cannot leave feedback because you are not the freelancer hired for this project.');
        redirect('home');
      }
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in before leaving feedback for this employer.');
      redirect('users/login');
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

          $this->rating->rateClient( $this->assignment->id, $this->assignment->job()->owner_id, 3, $this->input->post('client_rating') );
          $this->assignment->rateSite( $this->input->post('site_rating'), 'provider' );
          $this->assignment->save();

          if (trim($this->input->post('comments_for_client')))
          {
            $this->comment->body = $this->input->post('comments_for_client');
            $this->comment->date = date('Y-m-d H:i:s');
            $this->comment->user_id = $this->assignment->provider_id;
            $this->comment->toClient($this->assignment->id, config_item('sites')->freelance);
          }

          if (trim($this->input->post('site_comments')))
          {
            $this->comment->clear();
            $this->comment->body = $this->input->post('site_comments');
            $this->comment->date = date('Y-m-d H:i:s');
            $this->comment->user_id = $this->assignment->provider_id;
            $this->comment->toSite($this->assignment->id, config_item('sites')->freelance);
          }

          $this->assignment->application()->finalize();

          // transfer any remaining funds out of this project
          $this->operation->releaseFRFinalPayment($this->assignment);

          $this->session->set_usermsg(2, 'Your message has been sent to '.$this->assignment->job()->owner()->displayName().'.');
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
