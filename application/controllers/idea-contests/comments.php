<?

/**
 * Comments
 *
 * @uses CI_Controller
 * @package Idea-Contests
 */
class Comments extends CI_Controller {

  function __construct()
  {
    parent::__construct();
    $this->config->setSite('idea_contests');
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
      redirect( $this->history->pop() );
      return;
    }
    else
    {
      $this->session->set_usermsg(4, 'Sorry, you cannot delete this comment.');
      //redirect( $this->history->pop() ); // use redirect below because this one won't show if user is not on the comment's page
      redirect('users/login'); // checked message and aware of problems
      return;
    }

  }

}
