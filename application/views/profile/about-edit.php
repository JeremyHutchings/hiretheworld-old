<form id="about-form" action="<?= site_url('users/processAbout') ?>" method="post">
  <?= form_textarea(array('name'=>'about','id'=>'about_edit_box','style'=>'resize: none','value'=>$user->about,'maxlength'=>'16777215', 'class'=>'span-15 last append-bottom')); ?>
</form>
<div class="prepend-9 span-6 align-right last">
  <a href="#" class="action cancel-about small">Cancel</a>
  <a class="btn-submit-about action small" href="#">Save</a>
</div>