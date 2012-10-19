<form id="about-form" action="<?= site_url('users/processAbout') ?>" method="post">
  <?= form_textarea(array('name'=>'about','id'=>'about_edit_box','style'=>'resize: none','value'=>$user->about,'maxlength'=>'100', 'class'=>'span-15 char-limit last append-bottom')); ?>
</form>
