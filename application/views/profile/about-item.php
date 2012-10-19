<? if (empty($user->about)): ?>
  <? if ($owns): ?>
    Tell us who you are in 100 characters or less
  <? else: ?>
  <? endif ?>
<? else: ?>
  <div class="span-11 editable" id="about">
    <?= nl2br($user->_html->about) ?>
  </div>
<? endif ?>
<form id="about-form" action="<?= site_url('users/processAbout') ?>" method="post" class="hidden">
  <?= form_textarea(array('name'=>'about','id'=>'about_edit_box','style'=>'resize: none','value'=>$user->about,'maxlength'=>'5000', 'class'=>'span-11 char-limit last append-bottom')); ?>
</form>
