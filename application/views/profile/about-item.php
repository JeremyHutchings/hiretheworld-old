<div class="<?= $edit ?>" id="about-">
  <? if (empty($user->about)): ?>
    <? if ($owns): ?>
      Tell us who you are in 100 characters or less
    <? else: ?>
    <? endif ?>
  <? else: ?>
    <?= nl2br($user->_html->about) ?>
  <? endif ?>
</div>
<form id="about-form" action="<?= site_url('users/processAbout') ?>" method="post" class="hidden">
  <?= form_textarea(array('name'=>'about','id'=>'about_edit_box','style'=>'resize: none','value'=>$user->about,'maxlength'=>'100', 'class'=>'char-limit')); ?>
</form>
