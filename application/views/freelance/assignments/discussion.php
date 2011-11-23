<div id="workroom" class="container prepend-top">
  <div class="span-24">
    <? $this->load->view('freelance/assignments/header'); ?>
  </div>

  <div class="span-5">
    <? $this->load->view('freelance/assignments/sidebar'); ?>
  </div>

  <div class="chat-box">
    <div class = "interview tall">
      <? $this->load->view('jobs/interview-thread'); ?>
    </div>

    <? if( $application->allowMessage($this->auth_user) ): ?>
    <form id="message-box" name="message-box" action="<?= site_url('freelance/applications/interviewReply') ?>" method="post" enctype="multipart/form-data">
      <?= form_hidden('assignment_id', $assignment->id) ?>
      <div class="span-12 grey-background message-box <?= $message_box ?>">
        <div class = "span-12 red bold <?= $message? '' : 'hidden'?>" id = "error-box">&nbsp</div>
        <div class = "span-10">
          <?= form_textarea('body', set_value('body'), 'class="send-message body"') ?>
        </div>
        <div class = "span-2 last float-right"><a class="btn-submit action small last" href="#" >Send</a></div>
       </div>
      </div>
    </form>
    <? endif ?>
  </div>
</div>
