<?
  $empty_about = strlen($user->_html->about) <= 0;
?>
<? if( $owns or !$empty_about ): ?>
  <div class="sub-section" id="about-section">
    <?= form_hidden('section_name', 'about', 'class="about"') ?>
    <?= $this->load->view_escaped('profile/about-item', array('user' => $user, 'bodyedit' => $edit)) ?>
  </div>
<? endif ?>
