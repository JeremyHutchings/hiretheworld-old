<? $hourly_rate = number_format ($user->hourly_rate, 2, '.', ''); ?>
<div class="hourly-rate last" id = "section-container">
    <div id = "sub-section">
      <? if($edit || $hourly_rate != '0.00'): ?><h3 class="title">Minimum Hourly Rate: </h3><? endif ?>
      <? if($edit): ?>
        <?= form_hidden('section_name', 'hourlyRate', 'class="about"') ?>
        <div class="hidden" id="body-add"></div>
        <div id="add-message" <?= $hourly_rate != '0.00' ? 'class="hidden"' : ''?> ><a href="#" class="add-info" id="add-info">Set a Rate</a></div>
      <? endif ?>
      <?= $this->load->view_escaped('profile/hourly-rate-item', array('user' => $user, 'edit' => $edit)) ?>
    </div>
</div>

