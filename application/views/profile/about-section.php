<?
$empty_about = strlen($user->_html->about) <= 0;
if($owns): $edit = "editable"; endif
?>
<? if( $owns or !$empty_about ): ?>
  <div class="sub-section" id="about-section">

    <div class="<?= $edit ?>" id="about">
      <? if ($empty_about): ?>
        Tell us who you are in 100 characters or less
      <? else: ?>
        <?= nl2br($user->_html->about) ?>
      <? endif ?>
    </div>

    <form id="about-form" action="<?= site_url('users/processAbout') ?>" method="post" style="display:none;">
      <?= form_textarea(array('name' => 'about',
                              'id' => 'about-edit-box',
                              'style' => 'resize: none',
                              'value' => $user->about,
                              'maxlength' => '100',
                              'rows' => '3',
                              'placeholder' => 'Tell us about yourself in 100 words or less',
                              'class' => 'char-limit span7')); ?>
    </form>

  </div>
<? endif ?>
