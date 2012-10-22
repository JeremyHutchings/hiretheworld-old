<?
  $empty_about = strlen($user->_html->about) <= 0;
?>
<? if( !$empty_about ): ?>
  <div class="about" id="about-section">
    <div class="" id="sub-section">
      <?= form_hidden('section_name', 'about', 'class="about"') ?>
      <?= $this->load->view_escaped('profile/about-item', array('user' => $user, 'bodyedit' => $edit)) ?>
    </div>
  </div>
<? endif ?>
