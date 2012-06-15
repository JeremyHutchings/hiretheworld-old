<?
  $empty_about = strlen($user->_html->about) <= 0;
  $empty_skills = true;
?>
<? if( $edit or (!$empty_about and $user->sectionVisible('about'))): ?>
  <div class="span-17 append-bottom about" id="section-container">
    <h3 class="span-5 header-lg">About</h3>
    <?= $this->load->view_escaped('profile/icon-row', array('sort_order' => $order['sort_order'], 'section_name' => $section_name, 'addicon' => empty($user->about))); ?>
    <hr class="section-divider span-16">
    <div class="span-16" id = "sub-section">
      <?= form_hidden('section_name', 'about', 'class="about"') ?>
      <? if($edit): ?><div class="left highlight hidden" id="body-add"></div><? endif ?>
      <?= $this->load->view_escaped('profile/about-item', array('user' => $user, 'bodyedit' => $edit)) ?>
      <? if($edit): ?><div id="add-message" <?= !$empty_about ? 'class="hidden"' : ''?> ><?= $this->load->view_escaped('profile/about-message'); ?></div><? endif ?>
    </div>
  </div>
<? endif ?>