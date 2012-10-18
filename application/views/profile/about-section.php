<?
  $empty_about = strlen($user->_html->about) <= 0;
  $empty_skills = true;
  $edit = true;
?>
<? if( !$empty_about ): ?>
  <div class="span-17 prepend-top append-bottom about" id="section-container">
    <div class="span-16" id = "sub-section">
      <?= form_hidden('section_name', 'about', 'class="about"') ?>
      <?= $this->load->view_escaped('profile/about-item', array('user' => $user, 'bodyedit' => $edit)) ?>
    </div>
  </div>
<? endif ?>