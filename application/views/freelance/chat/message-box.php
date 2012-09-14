<form id="message-box" name="message-box" action="<?= site_url('freelance/applications/contractCommentSubmit').$assignment->id ?>" method="post" enctype="multipart/form-data">
  <?= form_hidden('assignment_id', $assignment->id) ?>
  <?= form_hidden('application_id', $application->id) ?>
  <?= form_hidden('job_id', $job->id) ?>
  <?= form_hidden('system_project_id', $job->project_get_project_id()) ?>
  <?= form_hidden('employer_id', $application->employer_id) ?>
  <?= form_hidden('freelancer_id', $application->provider_id) ?>
  <div class="message-box">
    <?= form_label('Message','body') ?>
    <div><?= form_textarea('body', set_value('body'), 'class="body"') ?></div>

    <div class="span-12 last fileinputs">
      <div class="comment-file-attachment">
        <span class="freelancer-attachment icon-attachment span-3 last">
          <span class="bold">Attachment</span> <span class="hint">(Max 50MB)</span>
        </span>
        <input name="attachment[]" type="file" class="file" />
      </div>
    </div>

    <a class="btn-submit action multi-click small right" href="#" >Send</a>
    <div class="red bold span-17" id="error-box">&nbsp</div>
  </div>
</form>