<?
/**
 * Comments
 *
 * @uses CI_Controller
 * @package Designtourney
 */

class Comments extends CI_Controller {

  function __construct()
  {
    parent::__construct();
    $this->config->setSite('freelance');
    $this->load->model('comment', 'comment', true);
  }

  function delete($id)
  {
    $this->history->exclude();
    $this->comment->read( $id );
    if($this->auth_user->isModerator() or $this->auth_user->id == $this->comment->user_id)
    {
      $this->comment->delete();
      $this->session->set_usermsg(2, 'Your comment has been removed.');
      redirect($_SERVER['HTTP_REFERER']);
    }
    else
    {
      $this->session->set_usermsg(4, 'Sorry, you cannot delete this comment.');
      redirect('users/login'); // checked message and aware of problems
    }
  }

  function add()
  {
    $this->load->model('job','job',true);
    $this->job->read($this->input->post('job_id'));
    if(!$this->auth_user->loggedIn())
    {
      redirect('users/login');
    }

    $this->comment->populate( $this->input );
    if($this->job->exists() && $this->job->isVisible())
    {
      $this->comment->toJob($this->job);
      $this->session->set_usermsg(2, 'Your comment has been sent.');
    }
   
    redirect('freelance/jobs/view/' . $this->job->id);
  }
}
?>
