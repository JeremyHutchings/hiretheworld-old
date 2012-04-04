<form id="about-form" action="<?= site_url('users/processAbout') ?>" method="post">
  <?= form_textarea(array('name'=>'about','id'=>'about_edit_box','style'=>'resize: none','value'=>$user->about,'maxlength'=>'16777215', 'class'=>'span-15 char-limit last append-bottom')); ?>
</form>
<div class="span-15 align-right last">
  <a href="#" class="action multi-click cancel cancel-about small">Cancel</a>
  <? if(!empty($user->about)): ?>
    <a href="#" class="action multi-click delete-about small">Delete</a>
  <? endif ?>
  <a class="btn-submit-about action multi-click small" href="#">Save</a>
</div>
