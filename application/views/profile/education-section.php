<?
  $educations = $user->education();
  $empty_education = empty($educations);
?>

<? if( $edit or (!$empty_education and $user->sectionVisible('education')) ): ?>
<div class = "span-17 append-bottom education" id = "section-container">
    <h3 class = "span-5 header-lg">Education</h3>
    <?= $this->load->view_escaped('profile/icon-row', array('sort_order' => $order['sort_order'], 'section_name' => $section_name, 'addicon' => true)); ?>
  <hr class = "section-divider span-16">
  <div class = "span-16" id = "sub-section">
  <?= form_hidden('section_name', 'education') ?>
    <? if( $edit ): ?>
      <div class = "span-16 highlight hidden" id = "body-add">
      </div>
    <? endif ?>
    <? if( $educations ): ?>
      <? foreach($educations as $education): $education = $educationObject->load($education) ?>
        <?= $this->load->view_escaped('profile/education-item', array('education' => $education)) ?>
      <? endforeach ?>
    <? endif ?>
    <? if ( $edit ): ?>
    <div id="add-message" <?= !$empty_education ? 'class="hidden"' : ''?> >
      <?= $this->load->view_escaped('profile/education-message'); ?>
    </div>
    <? endif ?>
  </div>
</div>
<? endif ?>