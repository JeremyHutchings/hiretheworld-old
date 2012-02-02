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

  /**
   * Called to delete a comment
   */
  function delete($id)
  {
    $this->history->exclude();
    $this->comment->read( $id );
    if($this->auth_user->isModerator() or $this->auth_user->id == $this->comment->user_id)
    {
      //Remove all the subscriptions to this comment
      $this->load->model(array('Subscription','SystemLog'));
      $this->Subscription->removeAll('Comment', SystemLog::getMessageOffset('Comment', Comment::$_LOG_TYPES['comment_reply']), $this->comment->id);

      //remove the comment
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

  /**
   * When an admin approves an anonymous comment
   */
  function approve($id,$job_id)
  {
    $this->history->exclude();
    $this->comment->read($id);
    if($this->auth_user->isModerator() && $this->comment->exists())
    {
      $this->load->model('job','job',true);
      $this->load->model('notification', 'notification', true);

      $this->job->read($job_id);
      $this->comment->approveJobComment($this->job);

      if($this->comment->user_id != $this->job->owner()->id)
      {
        // Notify the employer that there is a new question
        $this->notification->questionForEmployer($this->job, $this->comment, true);
      }

      redirect($_SERVER['HTTP_REFERER']);
    }
    else
    {
      $this->session->set_usermsg(4, 'Sorry, you do not have access to this comment.');
      redirect('users/login'); // checked message and aware of problems
    }
  }

  /**
   * When an admin rejects an anonymous comment
   */
  function reject($id, $job_id)
  {
    $this->history->exclude();
    $this->comment->read($id);

    if($this->auth_user->isModerator() && $this->comment->exists())
    {
      //Delete the question.
      
      $this->comment->delete();
      redirect($_SERVER['HTTP_REFERER']);
    }
    else
    {
      $this->session->set_usermsg(4, 'Sorry, you do not have access to this comment.');
      redirect('users/login'); // checked message and aware of problems
    }
  }

  /**
   * Adds the comment to the table
   *   if it is anonymous sends it for moderation
   *   
   * Subscribes the user for the job activity emails (if not subscribed)
   * 
   * Sends the notifications
   */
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
      //Save the comment!
      $anonymous = ($this->input->post('anonymous') == 'yes');
      $this->comment->toJob($this->job, $anonymous);

      //subscribe to this comment thread
      $this->load->model(array('Subscription','SystemLog'));

      //subscribe to the parent if there is any.
      $object_key = ($this->comment->parent_id != null) ? $this->comment->parent_id : $this->comment->id;
      $this->Subscription->add($this->comment->user_id, 'Comment', SystemLog::getMessageOffset('Comment', Comment::$_LOG_TYPES['comment_reply']), $object_key, 1);

      //subscribe to the job to get the activity emails
      //if not already subscribed
      if(!$this->auth_user->hasSubscription('Job', $this->job->id, SystemLog::getMessageOffset('Job', Job::$_LOG_TYPES['job_clarification_activity'])))
      {
        $this->Subscription->add($this->comment->user_id, 'Job', SystemLog::getMessageOffset('Job', Job::$_LOG_TYPES['job_clarification_activity']), $this->job->id, 1, true);
      }

      //Add the notifications
      $this->load->model('notification', 'notification', true);
      

      if(isset($this->comment->parent_id) and !empty($this->comment->parent_id))
      {
        if(!$anonymous)
        {
          // This is a reply to a comment notify the poster
          $this->load->model('comment','parent_comment', true);
          $this->parent_comment->read($this->comment->parent_id);

          // You are replying to yourself!
          if($this->comment->user_id != $this->parent_comment->user_id)
          {
            $this->notification->jobCommentReply($this->comment,$this->parent_comment, $this->job);
          }
        }
      }
      else
      {
        // New question notification for the employer
        if( $this->job->owner()->id != $this->comment->user_id && !$anonymous)
        {
          $this->notification->questionForEmployer($this->job, $this->comment);
        }
        else if($this->job->owner()->id == $this->comment->user_id && !$anonymous)
        {
          $this->load->model('candidate', 'candidate', true);
          $candidates = $this->candidate->get( array('job_id' => $this->job, 'status' => 'active') );

          //Log should be here and not in notification model, so that it is only processed once per job edit
          $this->job->logClassMessage(Job::$_LOG_TYPES['job_clarification_activity'], json_encode( array(
              'job_id' => $this->job->id, 
              'sender_id' => $this->comment->author()->id, 
              'comment_id'=> $this->comment->id, 
              'is_anonymous'=> $anonymous)));
        
          foreach( $candidates as $candidate )
          {
            $this->candidate->load($candidate);
            $this->notification->jobClarificationPosted($this->job, $this->candidate);
          }
        }
      }

      if($anonymous)
      {
        //Send the email
        $this->load->helper('email');
        $data['user']->email_address = 'sasan.hezarkhani@hiretheworld.com';
        $data['subject'] = 'Anonymous Comment';
        $data['view'] = 'emails/admin/anonymous-comment';
        $data['comment'] = $this->comment;
        $data['job'] = $this->job;
        sendEmail($data);
      }

      if($anonymous)
      {
        $this->session->set_usermsg(3, 'Your comment has been sent, but will not be shown until it is approved by an admin.');
      }
      else
      {
        $this->session->set_usermsg(2, 'Your comment has been sent.'); 
      }
    }
   
    redirect('freelance/jobs/view/' . $this->job->id);
  }
}
?>
