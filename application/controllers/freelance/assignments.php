<?php
/**
 * the assignments controller
 *
 * Manages freelance assignments (contracts)
 *
 * @package Freelance
 * @subpackage Contract
 */
class Assignments extends CI_Controller {

  function __construct()
  {
    parent::__construct();
    $this->config->setSite('freelance');
    $this->load->helper( array('form', 's3_auth') );
    $this->load->library('form_validation');
    $this->load->model('job', 'job', true);
    $this->load->model('assignment', 'assignment', true);
    $this->load->model_only('Ledger');
  }

  public function view($id)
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

      $data['assignment'] = $this->assignment;
      $data['job'] = $this->assignment->job();
      $data['candidate'] = $this->assignment->provider();
      $data['application'] = $application;

      if( $this->assignment->isEnded() )
      {
        $this->load->model('reason');
        $data['reasons'] = prepare_for_dropdown( $this->reason->assignmentTermination(), 'name', 'id' );
        $data['provider_ratings'] = $this->assignment->feedbackRatings('provider');
        $data['client_ratings'] = $this->assignment->feedbackRatings('client');
        $data['provider_comments'] = $this->assignment->feedbackCommentsProvider();
        $data['client_comments'] = $this->assignment->feedbackCommentsClient();
      }

      $data['assets'] = get_assets('freelance/assignments/view');
      $data['section'] = 'terms';
      $data['page'] = 'terms';
      $data['view'] = 'assignments/view';
      $data['page_title'] = 'Contract &raquo; ' .$this->assignment->application()->_html->title();
      $data['page_description'] = '';

      $this->load->view('includes/main', $data);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as this job\'s employer or contractor before viewing this page.');
      redirect('users/login');
    }
  }

  public function payments($id)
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

      $this->load->model('payment', 'payment', true);

      $data['assignment'] = $this->assignment;
      $data['paymentObject'] = $this->payment;
      $data['job'] = $this->assignment->job();
      $data['candidate'] = $this->assignment->provider();
      $data['application'] = $application;

      $data['assets'] = get_assets('freelance/assignments/payments');
      $data['section'] = 'payments';
      $data['page'] = 'payments';
      $data['view'] = 'assignments/view';
      $data['page_title'] = 'Contract &raquo; ' .$this->assignment->application()->_html->title();
      $data['page_description'] = '';

      $this->load->view('includes/main', $data);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as this job\'s employer or contractor before viewing this page.');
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

      $data['assignment'] = $this->assignment;
      $data['job'] = $this->assignment->job();
      $data['candidate'] = $this->assignment->provider();
      $data['application'] = $application;
      $data['comments'] = $this->comment->application( $application );
      $data['commentObject'] = $this->comment;

      $data['assets'] = get_assets('freelance/assignments/discussion');
      $data['section'] = 'discussion';
      $data['page'] = 'discussion';
      $data['view'] = 'assignments/view';
      $data['page_title'] = 'Contract &raquo; ' .$this->assignment->application()->_html->title();
      $data['page_description'] = '';

      $this->load->view('includes/main', $data);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as this job\'s employer or contractor before viewing this page.');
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
        redirect('freelance/jobs/view/'.$this->job->id);
        return;
      }

      $this->load->model('comment', 'comment', true);

      $data['assignment'] = $this->assignment;
      $data['job'] = $this->assignment->job();
      $data['candidate'] = $this->assignment->provider();
      $data['application'] = $application;
      $data['comments'] = $this->comment->application( $application );
      $data['commentObject'] = $this->comment;

      $data['assets'] = get_assets('freelance/assignments/view');
      $data['section'] = 'files';
      $data['page'] = 'files';
      $data['view'] = 'assignments/view';
      $data['page_title'] = 'Contract &raquo; ' .$this->job->title;
      $data['page_description'] = '';

      $this->load->view('includes/main', $data);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as this job\'s employer or contractor before viewing this page.');
      redirect('users/login');
    }
  }

  public function makePayment($id)
  {
    $this->load->model('assignment', 'assignment', true);
    $this->assignment->read($id);

    if( $this->auth_user->owns($this->assignment->job()) )
    {
      $this->load->model('payment', 'payment', true);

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
      $data['page_title'] = 'Contract &raquo; ' .$this->assignment->application()->_html->title();
      $data['page_description'] = '';

      $this->load->view('includes/main', $data);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as this job\'s owner before making a payment.');
      redirect('users/login');
    }
  }

  public function fundEscrow($id)
  {
    $this->load->model('assignment', 'assignment', true);
    $this->assignment->read($id);

    if( $this->auth_user->owns($this->assignment->job()) )
    {
      $data['assignment'] = $this->assignment;
      $data['job'] = $this->assignment->job();
      $data['candidate'] = $this->assignment->provider();
      $data['application'] = $this->assignment->application();

      $data['assets'] = get_assets('freelance/assignments/fund-escrow');
      $data['section'] = 'payments';
      $data['page'] = 'fund-escrow';
      $data['view'] = 'assignments/view';
      $data['page_title'] = 'Contract &raquo; ' .$this->assignment->application()->_html->title();
      $data['page_description'] = '';

      $this->load->view('includes/main', $data);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as this job\'s owner before funding escrow account.');
      redirect('users/login');
    }
  }

  public function requestPayment($id)
  {
    $this->load->model('assignment', 'assignment', true);
    $this->assignment->read($id);

    if( $this->auth_user->id == $this->assignment->provider_id )
    {
      $data['assignment'] = $this->assignment;
      $data['job'] = $this->assignment->job();
      $data['candidate'] = $this->assignment->provider();
      $data['application'] = $this->assignment->application();

      $data['assets'] = get_assets('freelance/assignments/request');
      $data['section'] = 'payments';
      $data['page'] = 'request-payment';
      $data['view'] = 'assignments/view';
      $data['page_title'] = 'Contract &raquo; ' .$this->assignment->application()->_html->title();
      $data['page_description'] = '';

      $this->load->view('includes/main', $data);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as a contractor before making a fund request.');
      redirect('users/login');
    }
  }

  public function requestEscrow($id)
  {
    $this->load->model('assignment', 'assignment', true);
    $this->assignment->read($id);

    if( $this->auth_user->id == $this->assignment->provider_id )
    {
      $data['assignment'] = $this->assignment;
      $data['job'] = $this->assignment->job();
      $data['candidate'] = $this->assignment->provider();
      $data['application'] = $this->assignment->application();

      $data['assets'] = get_assets('freelance/assignments/request');
      $data['section'] = 'payments';
      $data['page'] = 'request-escrow';
      $data['view'] = 'assignments/view';
      $data['page_title'] = 'Contract &raquo; ' .$this->assignment->application()->_html->title();
      $data['page_description'] = '';

      $this->load->view('includes/main', $data);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as a contractor before making a fund request.');
      redirect('users/login');
    }
  }

  public function ending($id)
  {
    if ( $this->auth_user->loggedIn() ) // check for logged in
    {
      $this->load->model('assignment', 'assignment', true);
      $this->assignment->read($id);

      if( $this->auth_user->owns($this->assignment->job()) )
      {
        $this->load->model('reason', 'reason', true);
        $this->load->model('rating', 'rating', true);
        $application = $this->assignment->application();

        $data['assignment'] = $this->assignment;
        $data['application'] = $application;
        $data['paid'] = round($application->terms()->bid - $this->assignment->paidToDate(), 2);
        $data['tax_amount'] = round($data['paid']*$this->assignment->taxRate(), 2);
        $data['total'] = round($data['paid']*(1+$this->assignment->taxRate()), 2);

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
        $this->session->set_usermsg(4, 'Sorry, you cannot end the contract because you are not the employer who created this job.');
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
   * add funds into escrow
   *
   * If $transfer_to_freelancer is true, transfer $amount to the
   * freelancer, else leave the funds in the project account under
   * the employer's ownership.
   *
   * Return true if enough funds are available.
   *
   * @param object
   * @param float
   * @param string
   * @param bool
   * @return bool
   */
  protected function addEscrowFunds($assignment, $amount, $note, $transfer_to_freelancer)
  {
    // get ids
    $employer_id = $assignment->job()->owner_id;
    $freelancer_id = $assignment->provider_id;
    $project_id = $assignment->project_get_project_id();

    // split escrow amount into:
    // - amount for htw
    // - amount that goes into escrow
    $htw_percentage = $assignment->feeRate();

    $htw_amount = $htw_percentage * $amount;
    $escrow_amount = $amount;

    // calculate taxes
    $tax = 0;
    if ($this->auth_user->paysTax())
    {
      $tax_rate = $assignment->taxRate(time());
      $tax = $htw_amount * $tax_rate;
    }

    // fund escrow
    $default_balance = Ledger::balance($employer_id);
    $total_amount = $htw_amount + $escrow_amount + $tax;

    if ($default_balance >= $total_amount)
    {
      // pull amounts into the project account and immediately
      // transfer to sub-accounts

      // htw amount and taxes are paid first
      Ledger::transferProject(null, $htw_amount, $employer_id, $project_id, Ledger::$_TYPE['fees'], null, $note . ' (htw fee)', null, null, true, false);
      Ledger::transfer($htw_amount, null, $project_id, Ledger::$_TYPE['fees'], Ledger::$_ATTR['default'], null, null, Ledger::$_TYPE['fees'], Ledger::$_ATTR['default'], null, 'htw fee');
      Ledger::transfer($htw_amount, null, null, Ledger::$_TYPE['fees'], Ledger::$_ATTR['default'], null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], null, 'htw fee withdrawal');

      if ($tax > 0)
      {
        Ledger::transferProject(null, $tax, $employer_id, $project_id, Ledger::$_TYPE['taxes'], null, $note . ' (tax)', null, null, true, false);
        Ledger::transfer($tax, null, $project_id, Ledger::$_TYPE['taxes'], Ledger::$_ATTR['default'], null, null, Ledger::$_TYPE['taxes'], Ledger::$_ATTR['default'], null, 'tax');
        Ledger::transfer($tax, null, null, Ledger::$_TYPE['taxes'], Ledger::$_ATTR['default'], null, null, Ledger::$_TYPE['default'], Ledger::$_ATTR['default'], null, 'tax withdrawal');
      }

      // escrow amount paid last so that credits and discounts are
      // used first
      Ledger::fundProject($escrow_amount, $employer_id, $project_id, null, $note, null, null, true, false);
      if ($transfer_to_freelancer)
      {
        Ledger::transferProject($freelancer_id, $escrow_amount, $employer_id, $project_id, null, null, $note, null, null, true, false);
      }

      return true;
    }
    else
    {
      // queue transfers (order doesn't matter)

      // fees and taxes
      Ledger::pendingTransfer($htw_amount, $employer_id, $project_id, Ledger::$_TYPE['default'], null, $project_id, Ledger::$_TYPE['fees'], null, $note . ' (htw fee)', null, null, true, true, true);
      Ledger::pendingTransfer($htw_amount, null, $project_id, Ledger::$_TYPE['fees'], null, null, Ledger::$_TYPE['default'], null, 'htw fee withdrawal', null, null, true, true, true);

      if ($tax > 0)
      {
        Ledger::pendingTransfer($tax, $employer_id, $project_id, Ledger::$_TYPE['default'], null, $project_id, Ledger::$_TYPE['taxes'], null, $note . ' (tax)', null, null, true, true, true);
        Ledger::pendingTransfer($tax, null, $project_id, Ledger::$_TYPE['taxes'], null, null, Ledger::$_TYPE['default'], null, 'tax withdrawal', null, null, true, true, true);
      }

      // freelancer amount
      if ($transfer_to_freelancer)
      {
        Ledger::pendingTransfer($escrow_amount, $employer_id, $project_id, Ledger::$_TYPE['default'], $freelancer_id, $project_id, Ledger::$_TYPE['default'], null, $note . ' (funding)', null, null, true, true, true);
        Ledger::pendingTransfer($escrow_amount, $freelancer_id, $project_id, Ledger::$_TYPE['default'], $freelancer_id, null, Ledger::$_TYPE['default'], null, $note, null, null, true, true, true);
      }
      else
      {
        Ledger::pendingTransfer($escrow_amount, $employer_id, null, Ledger::$_TYPE['default'], $employer_id, $project_id, Ledger::$_TYPE['default'], null, $note, null, null, true, true, true);
      }

      return false;
    }

  }

  /**
   * payments come from the escrow account first, and then from a
   * addEscrowFunds operation if there are not enough funds
   */
  public function processPayment()
  {
    $this->load->model('assignment', 'assignment', true);
    $this->assignment->read( $this->input->post('source_id') );

    if( $this->auth_user->owns( $this->assignment->job() ) )
    {
      // sanitize payment amount
      $this->form_validation->set_rules('amount', 'Amount Paid', 'required|abs|round[2]');

      if( $this->form_validation->run() )
      {
/// *************************** ESCROW GOES HERE ***********************

        // Allow the client to pay only if he has a verified payment method or has enough money on his account
        if ($this->auth_user->hasVerifiedPaymentMethod())
        {
          // get post values
          $amount = $this->input->post('amount');
          $note = $this->input->post('note');

          // See if there are enough funds in escrow.  If there are not
          // enough funds, we need to fund the project account.
          $employer_id = $this->assignment->job()->owner_id;
          $freelancer_id = $this->assignment->provider_id;
          $project_id = $this->assignment->project_get_project_id();

          $balance = Ledger::balance($employer_id, $project_id);
          if ($balance >= $amount)
          {
            // enough funds in escrow: do a direct transfer
            Ledger::transferProject($freelancer_id, $amount, $employer_id, $project_id, Ledger::$_TYPE['default'], null, $note, null, null, true, false);
          }
          else
          {
            // not enough funds in escrow: transfer into escrow first
            $amount_diff = $amount - $balance;
            if ($this->addEscrowFunds($this->assignment, $amount_diff, $note . ' (funding)', true))
            {
              // project account is fully funded: do a direct transfer
              Ledger::withdrawProject($amount, $freelancer_id, $project_id, null, $note);
            }
            else
            {
              // project account has a pending amount: queue up the rest
              // and transfer the balance.
              if ($balance > 0)
              {
                Ledger::transferProject($freelancer_id, $balance, $employer_id, $project_id, Ledger::$_TYPE['default'], null, $note, null, null, true, false);
              }

            }

          }

          $this->session->set_usermsg(2, 'You have successfully made a payment of ' . money($escrow_amount));
        }
        else
        {
          $a = '<a href="' . site_url('/financials/payments/'). '">';
          $this->session->set_usermsg(9, 'Please add a '.$a.'payment method</a> before hiring the contractor.');
          redirect('freelance/applications/view/'.$job_id.'/'.$provider_id);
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
      $this->session->set_usermsg(4, 'You may not make a payment for this job.');
    }

    redirect('freelance/assignments/payments/'.$this->assignment->id);
  }

  /**
   * taxes are paid ONLY when escrow is funded
   */
  public function processEscrow()
  {
    $this->load->model('assignment', 'assignment', true);
    $this->assignment->read( $this->input->post('source_id') );

    if( $this->auth_user->owns( $this->assignment->job() ) )
    {
      // sanitize payment amount
      $this->form_validation->set_rules('amount', 'Amount Paid', 'required|abs|round[2]');

      if ($this->form_validation->run())
      {
/// *************************** ESCROW GOES HERE ***********************

        // Allow the client to pay only if he has a verified payment method or has enough money on his account
        if ($this->auth_user->hasVerifiedPaymentMethod())
        {
          // get post values
          $amount = $this->input->post('amount');
          $note = $this->input->post('note');

          $this->addEscrowFunds($this->assignment, $amount, $note, false);

          $this->session->set_usermsg(2, 'You have successfully made a payment of ' . money($escrow_amount));
        }
        else
        {
          $a = '<a href="' . site_url('/financials/payments/'). '">';
          $this->session->set_usermsg(9, 'Please add a '.$a.'payment method</a> before hiring the contractor.');
          redirect('freelance/applications/view/'.$job_id.'/'.$provider_id);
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
      $this->session->set_usermsg(4, 'You may not fund escrow account for this job.');
    }

    redirect('freelance/assignments/payments/'.$this->assignment->id);
  }

  public function processPaymentRequest()
  {
    $this->load->model('assignment', 'assignment', true);
    $this->assignment->read( $this->input->post('source_id') );

    if( $this->auth_user->id == $this->assignment->provider_id )
    {
      // sanitize payment amount
      $this->form_validation->set_rules('amount', 'Amount Paid', 'required|abs|round[2]');

      if ($this->form_validation->run())
      {
/// *************************** PAYMENT REQUEST GOES HERE ***********************
      }
      else
      {
        // shouldn't get to here
        $this->session->set_usermsg(4, 'You have supplied an invalid amount.');
      }

    }
    else
    {
      $this->session->set_usermsg(4, 'You may not request payments for this job.');
    }

    redirect('freelance/assignments/payments/'.$this->assignment->id);
  }

  public function processEscrowRequest()
  {
    $this->load->model('assignment', 'assignment', true);
    $this->assignment->read( $this->input->post('source_id') );

    if( $this->auth_user->id == $this->assignment->provider_id )
    {
      // sanitize payment amount
      $this->form_validation->set_rules('amount', 'Amount Paid', 'required|abs|round[2]');

      if ($this->form_validation->run())
      {
/// *************************** ESCROW REQUEST GOES HERE ***********************
      }
      else
      {
        // shouldn't get to here
        $this->session->set_usermsg(4, 'You have supplied an invalid amount.');
      }

    }
    else
    {
      $this->session->set_usermsg(4, 'You may not request funding for this job.');
    }

    redirect('freelance/assignments/payments/'.$this->assignment->id);
  }

  public function endAssignment($id)
  {
    $this->load->model('comment', 'comment', true);
    $this->load->model('reason', 'reason', true);
    $this->assignment->read($id);

    if( $this->auth_user->owns($this->assignment->job()) )
    {
      // sanitize payment amount
      $this->form_validation->set_rules('amount', 'Final Payment', 'required|abs|round[2]');

      if ($this->form_validation->run())
      {
        $this->load->model('notification', 'notification', true);
        $this->load->model('payment', 'payment', true);
        $this->load->model('rating', 'rating', true);

        if( $this->input->post('amount') > 0 )
        {
          $this->payment->source_id = $this->assignment->id;
          $this->payment->date = date('Y-m-d H:i:s');
          $this->payment->type = payment::$_TYPES['freelance final payment'];
          $this->payment->amount = $this->input->post('amount');
          $this->payment->site = config_item('sites')->freelance;
          $this->payment->save();
          $this->notification->creditSent($this->payment);
        }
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

        if ($this->input->post('amount') > 0)
          $this->session->set_usermsg(2, 'You have successfully made a payment of ' .money( $this->payment->amount( $this->auth_user) ) .' and ended the assignment "'.$this->assignment->application()->provider_title.'".');
        else
          $this->session->set_usermsg(2, 'You have successfully ended the assignment "'.$this->assignment->application()->provider_title.'".');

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
      $this->session->set_usermsg(4, 'Sorry, you cannot leave feedback because you are not the contractor hired for this assignment.');
    }

    redirect('freelance/assignments/view/'.$this->assignment->id);
  }

  public function feedback($id)
  {
    $this->load->model('assignment', 'assignment', true);
    $this->assignment->read($id);
    if( $this->auth_user->loggedIn() ) // check for log in
    {
      if ($this->auth_user->id == $this->assignment->provider_id) // check if auth_user is the provider
      {
        if( !$this->auth_user->rated($this->assignment) )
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
          $this->session->set_usermsg(4, 'You have already provided your feedback for this assignment.');
          redirect('freelance/assignments/view/'.$this->assignment->id);
        }
      }
      else
      {
        $this->session->set_usermsg(4, 'Sorry, you cannot leave feedback because you are not the contractor hired for this assignment.');
        redirect('home');
      }
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in before leaving feedback for this employer.');
      redirect('users/login');
    }
  }

  public function processFeedback($id)
  {
    $this->load->model('assignment', 'assignment', true);
    $this->load->model('candidate', 'candidate', true);
    $this->load->model('comment', 'comment', true);
    $this->assignment->read($id);
    $this->candidate = $this->assignment->application();

    if( $this->candidate->is('completed') )
    {
      if(!$this->auth_user->rated($this->assignment))
      {
        $this->load->model('rating', 'rating', true);

        $this->rating->rateClient( $this->assignment->id, $this->assignment->job()->owner_id, 3, $this->input->post('client_rating') );
        $this->assignment->rateSite( $this->input->post('site_rating'), 'provider' );
        $this->assignment->save();

        // Paying the freelancer after the feedback is given
        $this->load->model('payment', 'payment', true);
        $this->payment->readBySource($this->assignment, payment::$_TYPES['freelance final payment']);

        if ($this->payment->exists())
        {
          $this->payment->type = payment::$_TYPES['assignment'];
          $this->payment->save();
          $this->load->model('notification', 'notification', true);
          $this->notification->creditReceived($this->payment);
        }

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

        $this->session->set_usermsg(2, 'Your message has been sent to '.$this->assignment->job()->owner()->displayName().'.');
      }
      else
      {
        $this->session->set_usermsg(4, 'You have already provided your feedback for this assignment.');
        redirect('freelance/assignments/view/'.$this->assignment->id);
      }
    }

    redirect('home/dashboard');
  }

  public function refund()
  {
    $this->load->model('assignment', 'assignment', true);
    $this->assignment->read( $this->input->post('source_id') );

    if( $this->auth_user->isAssignedTo($this->assignment) )
    {
      $this->load->model('payment', 'payment', true);
      $this->payment->populate($this->input);
      $this->payment->amount = $this->payment->amount;
      $this->payment->date = date('Y-m-d H:i:s');
      $this->payment->site = payment::$_SITES['freelance'];
      $this->payment->type = payment::$_TYPES['refund'];
      $this->payment->save();

      $this->load->model('notification', 'notification', true);
      $this->notification->creditReceived($this->payment);
      $this->notification->creditSent($this->payment);

      $data['data'] = true;
    }
    else
      $data['data'] = false;
    $this->load->view('ajax-response', $data);
  }
}
?>
