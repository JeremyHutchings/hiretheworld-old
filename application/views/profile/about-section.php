<?
$empty_about = strlen($user->_html->about) <= 0;
$edit = ($owns)? "editable" : "";
?>
<? if( $owns or !$empty_about ): ?>
  <div class="sub-section" id="about-section">

    <? if( !$owns ): ?><div class="collapsible closed" id="about-wrapper"><? endif ?>
      <div class="<?= $edit ?>" id="about">
        <?= nl2br($user->_html->about) ?>
      </div>
    <? if (!$owns): ?></div><? endif ?>

    <? if ($owns): ?>
      <form id="about-form" action="<?= site_url('users/processAbout') ?>" method="post" class="autosave" style="display:none;">
        <?= form_textarea(array('name' => 'about',
                                'id' => 'about-edit-box',
                                'style' => 'resize: none',
                                'value' => $user->about,
                                'maxlength' => '140',
                                'rows' => '3',
                                'placeholder' => 'Tell us who you are in 140 characters',
                                'class'=>'char-limit span7')); ?>
      </form>
    <? endif ?>

  </div>
<? endif ?>
