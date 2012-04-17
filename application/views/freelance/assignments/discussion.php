<div id="ajax-loader-local" class="noprint hidden">
  <img src="<?= site_url('application/images/ajax.gif?vers=1.0', true) ?>" alt="ajax-loader" />
</div>
<div class = "interview tall">
  <? $comments = $this->comment->application( $application ) ?>
  <div class="interview-thread">
  <?
    if( count($comments) != 0 )
      $this->load->view('chat/comment-thread');
    else
      echo '<b>You have not sent any messages. Enter your message below to initiate a conversation.</b>';
  ?>
  </div>
</div>

<? //if( $application->allowMessage($this->auth_user) ): ?>
<div id="message-box-area">
  <? $this->load->view('chat/message-box'); ?>
  <br class="clear">
</div>
<? //endif ?>
