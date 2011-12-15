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
  }

  // public function view($id, $tab = 'messages')
  // {
  //   if( $this->auth_user->inContract($id) or $this->auth_user->isAdministrator() )
  //   {
  //     $this->load->model('payment', 'payment', true);
  //     $this->load->model('candidate', 'candidate', true);
  //     $this->load->model('rating', 'rating', true);
  //     $this->load->model('reason', 'reason', true);
  //     $this->load->model('comment', 'comment', true);

  //     $this->assignment->read($id);
  //     $this->job->read($this->assignment->job_id);
  //     $this->candidate->read( array('provider_id' => $this->assignment->provider_id, 'job_id' => $this->assignment->job_id) );

  //     if( $this->candidate->is('pending') )
  //     {
  //       redirect('freelance/jobs/view/'.$this->job->id);
  //     }
  //     else 
  //     {
  //       $data['reasons'] = prepare_for_dropdown( $this->reason->assignmentTermination(), 'name', 'id' );
  //       $data['provider_ratings'] = $this->assignment->feedbackRatings('provider');
  //       $data['client_ratings'] = $this->assignment->feedbackRatings('client');
  //       $data['provider_comments'] = $this->assignment->feedbackCommentsProvider();
  //       $data['client_comments'] = $this->assignment->feedbackCommentsClient();
  //       $data['assignment'] = $this->assignment;
  //       $data['job'] = $this->job;
  //       $data['candidate'] = $this->candidate;
  //       $data['application'] = $this->assignment->application();
  //       $data['comments'] = $this->comment->application( $this->candidate );
  //       $data['commentObject'] = $this->comment;
  //       $data['paymentObject'] = $this->payment;

  //       $data['view'] = 'assignments/view';
  //       $data['page_title'] = 'Contract &raquo; ' .$this->job->title;
  //       $data['page_description'] = '';
  //       $data['assets'] = get_assets('freelance/assignments/view');

  //       $this->load->view('includes/main', $data);
  //     }
  //   }
  //   else
  //   {
  //     $this->session->set_usermsg(9, 'Please log in as this job\'s employer or contractor before viewing this page.');
  //     redirect('users/login');
  //   }
  // }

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

      $data['view'] = 'assignments/view';
      $data['page_title'] = 'Contract &raquo; ' .$this->assignment->application()->_html->title();
      $data['page_description'] = '';
      $data['assets'] = get_assets('freelance/assignments/view');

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

      $data['view'] = 'assignments/payments';
      $data['page_title'] = 'Contract &raquo; ' .$this->assignment->application()->_html->title();
      $data['page_description'] = '';
      $data['assets'] = get_assets('freelance/assignments/payments');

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

      $data['view'] = 'assignments/payment-form';
      $data['page_title'] = 'Contract &raquo; ' .$this->assignment->application()->_html->title();
      $data['page_description'] = '';
      $data['assets'] = get_assets('freelance/assignments/payment-form');

      $this->load->view('includes/main', $data);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as this job\'s employer before making a payment.');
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

      $data['view'] = 'assignments/discussion';
      $data['page_title'] = 'Contract &raquo; ' .$this->assignment->application()->_html->title();
      $data['page_description'] = '';
      $data['assets'] = get_assets('freelance/assignments/discussion');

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

      $data['view'] = 'assignments/files';
      $data['page_title'] = 'Contract &raquo; ' .$this->job->title;
      $data['page_description'] = '';
      $data['assets'] = get_assets('freelance/assignments/view');

      $this->load->view('includes/main', $data);
    }
    else
    {
      $this->session->set_usermsg(9, 'Please log in as this job\'s employer or contractor before viewing this page.');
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
        $this->load->model('htw_user', 'provider', true);

        $data['assets']     = get_assets('freelance/assignments/ending');
        $data['view']       = 'assignments/end-contract';
        $data['page_title'] = 'Ending Contract with '.$this->assignment->provider()->displayName(false);
        $data['page_description'] = '';

        $data['assignment'] = $this->assignment;
        $data['application'] = $this->assignment->application();
        $data['paid'] = round($data['application']->terms()->bid - $this->assignment->paidToDate(), 2);
        $data['tax_amount'] = round($data['paid']*$this->assignment->taxRate(), 2);
        $data['total'] = round($data['paid']*(1+$this->assignment->taxRate()), 2);

        $data['reasons'] = $this->reason->assignmentTermination();
        $data['provider_ratings'] = $this->rating->provider();
        $data['site_ratings'] = $this->rating->site();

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

  public function feedbackSubmit($id)
  {
    $this->load->model('assignment', 'assignment', true);
    $this->load->model('candidate', 'candidate', true);
    $this->load->model('comment', 'comment', true);
    $this->assignment->read($id);
    $this->candidate->read( array('provider_id' => $this->assignment->provider_id, 'job_id' => $this->assignment->job_id) );

    if( $this->candidate->is('hired') || $this->candidate->is('completed') )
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
    else
    {
      $data['data'] = false;
    }

    redirect('home/dashboard');
  }

  public function pay()
  {
    $this->load->model('assignment', 'assignment', true);
    $this->assignment->read( $this->input->post('source_id') );

    if( $this->auth_user->owns( $this->assignment->job() ) )
    {
      // sanitize payment amount
      $this->form_validation->set_rules('amount', 'Amount Paid', 'required|abs|round[2]');

      if ($this->form_validation->run())
      {
        $this->load->model('payment', 'payment', true);
        $this->payment->populate($this->input);
        $this->payment->date = date('Y-m-d H:i:s');
        $this->payment->site = payment::$_SITES['freelance'];
        $this->payment->type = payment::$_TYPES['assignment'];
        $this->payment->save();

        $this->load->model('notification', 'notification', true);
        $this->notification->creditReceived($this->payment);
        $this->notification->creditSent($this->payment);

        $this->session->set_usermsg(2, 'You have successfully made a payment of '.money( $this->payment->amount( $this->auth_user ) ) );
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

    redirect('freelance/assignments/view/'.$this->assignment->id);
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
