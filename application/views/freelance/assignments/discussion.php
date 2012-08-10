<div class = "comments workroom tall">
  <? $comments = $this->comment->application( $application ) ?>
  <div class="comment-thread">
  <?
    if( count($comments) != 0 )
      $this->load->view('comments/list');
    else
      echo '<b>You have not sent any messages. Enter your message below to initiate a conversation.</b>';
  ?>
  </div>
</div>

<? //if( $application->allowMessage($this->auth_user) ): ?>
  <?= $this->load->view('comments/form', array(
        'system_project_id' => $system_project_id,
        'employer_id' => $employer_id,
        'freelancer_id' => $freelancer_id
      )); ?>
  <br class="clear">
<? //endif ?>
