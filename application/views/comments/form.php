<form class="message-box" name="message-box" action="" method="post" enctype="multipart/form-data">
  
  <?= form_hidden('system_project_id', $system_project_id) ?>
  <?= form_hidden('employer_id', $employer_id) ?>
  <?= form_hidden('freelancer_id', $provider_id) ?>

  <?= form_label('Message','body') ?>
  <?= form_textarea('body', set_value('body'), 'class="body"') ?>

  <div class="span-12 last fileinputs">
    <div id="file">
      <span class = "freelancer-attachment icon-attachment span-3 last">
        <span class = "bold">Attachment</span> <span class="hint">(Max 50MB)</span>
      </span>
      <input name = "attachment[]" type="file" class="file" />
    </div>
  </div>

  <a class="btn-submit action multi-click small right" href="#" >Send</a>
  <div class = "red bold span-17" id = "error-box">&nbsp</div>
</form>