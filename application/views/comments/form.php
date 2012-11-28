<?
  // Cheat a bit and call set_visit here because we know that whenever a
  // comment block is shown to a user, the user has seen the comment
  // block.
  if
  (
    isset($this->auth_user) &&
    $this->auth_user->exists() &&
    (!$this->auth_user->isHacked()) &&
    (
      // private conversations are between employers and freelancers
      (
        (!empty($freelancer_id)) &&
        (
          ($this->auth_user->id == $employer_id) ||
          ($this->auth_user->id == $freelancer_id)
        )
      ) ||
      // setVisit for all interested users of public discussions
      empty($freelancer_id)
    )
  )
  {
    $this->auth_user->setVisit($system_project_id, !empty($freelancer_id));
  }
?>
<form class="message-box<?= empty($classes) ? '' : ' ' . $classes ?>" name="message-box" action="" method="post" enctype="multipart/form-data">
  <?= form_hidden('system_project_id', $system_project_id) ?>
  <?= form_hidden('employer_id', $employer_id) ?>
  <? if(!empty($freelancer_id)): ?>
    <?= form_hidden('freelancer_id', $freelancer_id) ?>
  <? else: ?>
    <? // If we don't have a freelancer id since this is a public discussion, use the freelancer id of 0 since the JS looks for the freelance_id input for inserting new comments into the DOM ?>
    <?= form_hidden('freelancer_id', 0) ?>
  <? endif ?>

  <?= form_label('Message', 'body') ?>
  <hr class="space spacer"/>
  <?= form_textarea('body', '', 'class="body chat box"') ?>
  <hr class="space spacer"/>
  <div class="fileinputs">
    <div class="comment-file-attachment">
      <span class="freelancer-attachment icon-attachment span-3 last">
        <span class="bold">Attachment</span> <span class="hint">(Max 20MB)</span>
      </span>
      <input name="attachment[]" type="file" class="file" />
    </div>
  </div>

  <div class="hidden message-box-template"><?= (isset($template)) ? $template : '' ?></div>
  <div class="row">
    <a class="btn-submit-xmpp action multi-click small pull-right prepend-top btn btn-primary span2 btn-large space-above" href="#">Send</a>
  </div>
  <div class="red bold clear" id="error-box">&nbsp</div>
</form>