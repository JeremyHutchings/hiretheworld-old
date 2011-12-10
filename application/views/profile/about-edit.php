<form id="about-form" action="<?= site_url('users/processAbout') ?>" method="post">
  <?= form_textarea(array('name'=>'about','id'=>'about_edit_box','style'=>'resize: none','value'=>$user->about,'maxlength'=>'16777215', 'class'=>'span-15 last append-bottom required')); ?>
</form>
<div class="span-15 align-right last">
  <a href="#" class="action cancel-about small">Cancel</a>
  <a href="#" class="action delete-about small">Delete</a>
  <a class="btn-submit-about action small" href="#">Save</a>
</div>