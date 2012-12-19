<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * the messages controller
 *
 * Manages internal messaging pages
 *
 * @package HTW
 * @subpackage messages
 */
class Messages extends CI_Controller {

  function __construct()
  {
    parent::__construct();
    $this->config->setSite('hiretheworld');
    $this->load->helper( array('form','s3_auth') );
    $this->load->library('form_validation');
    $this->load->model('message', 'message', true);
  }

  function index()
  {
    $this->inbox();
  }

  protected function checkLogged($errorMsg)
  {
    if( ! $this->auth_user->loggedIn() )
    {
      $this->session->set_usermsg(9, $errorMsg);
      redirect('users/login');

      // need to exit because this method is called from another method
      exit_cleanup();
    }
  }

  protected function showList($page, $pageName, $errorMsg)
  {
    $this->checkLogged($errorMsg);

    $data['messages']   = $this->message->$page( $this->auth_user->id );
    $data['user']       = $this->auth_user;

    $data['page']       = $page;
    $data['view']       = 'messages/list';
    $data['view_tab']   = "messages/$page";
    $data['page_title'] = "Messages &raquo; $pageName";
    $data['page_description'] = '';

    $this->load->model('designerfunnel', 'guy', true);
    $this->guy->read($this->auth_user->id);
    $data['guy'] = $this->guy;

    $data['sidebar'] ='';
    $data['assets']     = get_assets('messages/index');
    $this->load->view('includes/main', $data);
  }

  public function inbox()
  {
    $this->showList('inbox', 'Inbox', 'Please log in to view your messages.');
  }

  public function sent()
  {
    $this->showList('sent', 'Sent', 'Please log in to view your messages.');
  }

  public function trash()
  {
    $this->showList('trash', 'Trash', 'Please log in to view your messages.');
  }

  public function showUnread($number = 3)
  {
    $data['messages']   = $this->message->unread($this->auth_user->id, $number);
    $data['auth_user']  = $this->auth_user;

    $data['page']       = 'top-unread-messages';
    $data['view']       = 'messages/list';
    $data['page_title'] = 'Messages (see all)';
    $data['page_description'] = '';
    $data['assets']     = get_assets('messages/top-unread');
    $this->load->view('messages/top-list', $data);
  }

  public function send()
  {
    $errors = false;
    $receiver_ids = array();
    if( $this->input->post('receiver_id') )
      $receiver_ids = array( $this->input->post('receiver_id') );
    elseif( $this->input->post('receiver_ids') )
      $receiver_ids = $this->input->post('receiver_ids');

    if( empty($receiver_ids) )
    {
      $this->session->set_usermsg(9, 'Your message was not sent.');
      redirect('messages');
      return;
    }

    if( ! $this->auth_user->loggedIn() )
    {
      $this->session->set_usermsg(9, 'Please log in before sending a message.');
      redirect('users/login');
      return;
    }

    if( trim($_FILES['attachment']['name']) !='' )
    {
      $config['upload_path'] = './application/tmp/';
      $config['max_size'] = 51200; // 50 MB
      $config['encrypt_name'] = true;
      $config['allowed_types'] = '*';
      $this->load->library('upload', $config);
      $this->load->model('file');
      if( !$this->upload->do_upload('attachment') )
      {
        $errors = $this->upload->display_errors();
      }
      else
        $data = $this->upload->data();
    }

    if( !$errors )
    {
      $this->load->model('notification', 'notification', true);
      foreach( $receiver_ids as $receiver_id)
      {
        $this->message->retain('file');
        $this->message->clear();
        $this->message->populate( $this->input );
        $this->message->receiver_id = $receiver_id;
        $this->message->sender_id = $this->auth_user->id;
        $this->message->date_sent = date('Y-m-j H:i:s');
        $this->message->read = 0;

        if( $this->input->post('interview') or $this->input->post('invite') )
        {
          $this->message->body .= '<br /><a href="'.createFreelanceJobURL($this->input->post('job_id')).'">View project posting here</a>';
        }

        if(! isset($this->message->thread_id) )
          $this->message->thread_id = $this->message->thread_id();

        if( !$this->message->save() )
        {
          $this->session->set_usermsg(9, 'Your message was not sent.');
          redirect('messages');
          return;
        }

        if ( isset($data) )
        {
          $this->file->type = $this->file->type('mf')->id;
          $this->file->source_id = $this->message->id;
          // @TODO: What do we do if the file doesn't save properly?? Ideally
          // we'd like to go back to the form page with the fields all populated
          // and notify the user that the file didn't upload properly
          $this->file->save($data, true);
        }
        $this->notification->privateMessage($this->message);
      }
    }
    else
    {
      $this->session->set_usermsg(9, 'Your message was not sent.');
      redirect();
      return;
    }

    redirect('messages/view/'.$this->message->id);
  }

  public function delete($id)
  {
    if( ! $this->auth_user->loggedIn() )
    {
      $this->session->set_usermsg(9, 'Please log in before deleting your messages.');
      redirect('users/login');
      return;
    }

    $this->message->read($id);
    $messages =  $this->message->readByThread($this->message->thread_id);
    if( $this->auth_user->id == $this->message->sender_id )
    {
      foreach( $messages as $message )
      {
        $this->message->load($message);
        $this->message->sender_deleted = 1;
        $this->message->save();
      }
    }
    elseif( $this->auth_user->id == $this->message->receiver_id )
    {
      foreach( $messages as $message )
      {
        $this->message->load($message);
        $this->message->receiver_deleted = 1;
        $this->message->save();
      }
    }

    $this->session->set_usermsg(2, 'Your message(s) have been deleted.');
    redirect('messages');
  }

  public function view($id, $errors = null)
  {
    $this->message->read( $id );
    if( $this->auth_user->id != $this->message->sender_id and $this->auth_user->id != $this->message->receiver_id )
    {
      $this->session->set_usermsg(4, 'Sorry, you have to be logged in as the sender or receiver of this message to read it.');
      redirect('users/login');
      return;
    }

    $subject = trim( str_ireplace('RE:', '', $this->message->subject) );
    $subject = 'RE: '.$subject;
    $data['subject'] = $subject;
    $data['user'] = $this->auth_user;
    $data['errors'] = $errors;
    $data['messageObject'] = $this->message;

    // If we're not accessing the user's account through
    // the admin panel, mark the notification as read
    if( ($this->auth_user->id == $this->message->receiver_id) and !$this->auth_user->isHacked() )
    {
      $this->message->markRead();
    }

    $data['messages'] = $this->message->readByThread( $this->message->thread_id );
    $data['view'] = 'messages/list';
    $data['view_tab']   = "messages/view";
    if (($this->auth_user->id == $this->message->sender_id && $this->message->sender_deleted)
      || ($this->auth_user->id == $this->message->receiver_id && $this->message->receiver_deleted))
      $data['page']   = "trash";
    elseif ($this->auth_user->id == $this->message->sender_id)
      $data['page']   = "sent";
    else
      $data['page']   = "inbox";

    $data['assets'] = get_assets('messages/view');
    $data['page_title'] ='Messages &raquo; '.$this->message->subject;
    $data['page_description'] = '';
    $data['sidebar'] = '';

    $this->load->model('designerfunnel', 'guy', true);
    $this->guy->read($this->auth_user->id);
    $data['guy'] = $this->guy;

    $this->load->view('includes/main', $data);
  }

}
