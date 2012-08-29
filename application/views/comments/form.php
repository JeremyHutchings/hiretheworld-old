<form class="message-box <?= empty($classes) ? '' : $classes ?>" name="message-box" action="" method="post" enctype="multipart/form-data">
  
  <?= form_hidden('system_project_id', $system_project_id) ?>
  <?= form_hidden('employer_id', $employer_id) ?>
  <? if(!empty($freelancer_id)): ?>
    <?= form_hidden('freelancer_id', $freelancer_id) ?>
  <? else: ?>
    <?= form_hidden('freelancer_id', 0) ?>
  <? endif ?>

  <?= form_label('Message','body') ?>
  <hr class="space spacer"/>
  <?= form_textarea('body', set_value('body'), 'class="body chat box"') ?>
  <hr class="space spacer"/>
  <div class="fileinputs">
    <div id="file">
      <span class = "freelancer-attachment icon-attachment span-3 last">
        <span class = "bold">Attachment</span> <span class="hint">(Max 20MB)</span>
      </span>
      <input name = "attachment[]" type="file" class="file" />
    </div>
  </div>

  <a class="btn-submit action multi-click small right prepend-top" href="#" >Send</a>
  <div class = "red bold clear" id = "error-box">&nbsp</div>
</form>