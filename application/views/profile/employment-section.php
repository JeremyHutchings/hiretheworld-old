<?
  $employments = $user->employments();
  $empty_employment = empty($employments);
?>

<? if( $edit or (!$empty_employment and $user->sectionVisible('employment')) ): ?>
<div class = "span-17 append-bottom employment" id = "section-container">
  <h3 class = "span-5 header-lg">Work Experience</h3>
  <?= $this->load->view_escaped('profile/icon-row', array('sort_order' => $order['sort_order'], 'section_name' => $section_name, 'addicon' => true)); ?>
  <hr class = "section-divider span-16">
  <div class = "span-16" id = "sub-section">
  <?= form_hidden('section_name', 'employment') ?>
    <? if( $edit ): ?>
      <div class = "span-16 highlight hidden" id = "body-add">
      </div>
    <? endif ?>
    <? if( !empty($employments) ): ?>
      <? foreach($employments as $employment): $employment = $employmentObject->load($employment) ?>
        <?= $this->load->view_escaped('profile/employment-item', array('employment' => $employment)) ?>
      <? endforeach ?>
     <? endif ?>
    <? if ( $edit ): ?>
    <div id="add-message" <?= !$empty_employment ? 'class="hidden"' : ''?> >
      <?= $this->load->view_escaped('profile/employment-message'); ?>
    </div>
    <? endif ?>
  </div>
</div>
<? endif ?>