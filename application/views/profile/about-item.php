
<? if($owns): $edit = "editable"; endif ?>
<span class="<?= $edit ?>" id="about">
  <? if (empty($user->about)): ?>
    <? if ($owns): ?>
      Tell us who you are in 100 characters or less
    <? else: ?>
    <? endif ?>
  <? else: ?>
    <?= nl2br($user->_html->about) ?>
  <? endif ?>
</span>
<form id="about-form" action="<?= site_url('users/processAbout') ?>" method="post" style="display:none;">
  <?= form_textarea(array('name'=>'about','id'=>'about-edit-box','style'=>'resize: none','value'=>$user->about,'maxlength'=>'100', 'rows'=>'3', 'class'=>'char-limit')); ?>
</form>
