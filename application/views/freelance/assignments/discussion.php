<div id="workroom" class="container prepend-top">
  <div class="span-24">
    <? $this->load->view('freelance/assignments/header'); ?>
  </div>

  <div class="span-5 last">
    <? $this->load->view('freelance/assignments/sidebar'); ?>
  </div>

  <div id="workroom-content" class="span-19 last append-bottom">
    <div class = "interview tall">
      <? $this->load->view('chat/comment-thread'); ?>
    </div>

    <? //if( $application->allowMessage($this->auth_user) ): ?>
    <form id="message-box" name="message-box" action="<?= site_url('freelance/applications/contractCommentSubmit').$assignment->id ?>" method="post" enctype="multipart/form-data">
      <?= form_hidden('assignment_id', $assignment->id) ?>
      <?= form_hidden('application_id', $application->id) ?>
      <?= form_hidden('job_id', $job->id) ?>

      <div class="bg-dark-grey message-box">
        <div class = "red bold" id = "error-box">&nbsp</div>
        <div><?= form_textarea('body', set_value('body'), 'class="body"') ?></div>

        <div class="span-12 last fileinputs">
          <input name = "attachment" type="file" class="file" />
          <div class="fakefile span-12 last">
            <span class = "freelancer-attachment icon-attachment span-3 last">
              <span class = "bold">Attachment</span> <span class="hint">(Max 50MB)</span> 
            </span>
            <span class = "span-1 last hidden" id = "delete-file-icon">
              <img src = "/application/images/icon/list-item-delete.png">
            </span>
            <span class = "span-5 last" id = "upload-file-name"></span>
          </div>
        </div>

        <a class="btn-submit action small right" href="#" >Send</a>
      </div>
    </form>
    <? //endif ?>
  </div>
</div>
