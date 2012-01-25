<? $hourly_rate = number_format ($user->hourly_rate, 2, '.', ''); ?>
<? if($edit): ?>
<div class="hourly-rate last" id = "section-container">
    <div id = "sub-section">
      <h3 class="title">Hourly Rate: </h3>
      <?= form_hidden('section_name', 'hourlyRate', 'class="about"') ?>
      <? if($edit): ?><div class="hidden" id="body-add"></div><? endif ?>
      <div <?= $hourly_rate == '0.00' ? 'class="hidden"' : ''?> id="body">$<?= $hourly_rate ?> USD</div>
      <? if($edit): ?><div class="highlight hidden" id="body-edit"></div><? endif ?>
      <? if($edit): ?><div id="add-message" <?= $hourly_rate != '0.00' ? 'class="hidden"' : ''?> ><a href="#" class="edit-info" id="edit-info">Set a Rate</a></div><? endif ?>
    </div>
</div>
<? elseif(isset($user->hourly_rate) && $user->hourly_rate != 0): ?>
  Hourly Rate: $<?= $hourly_rate ?> USD
<? endif ?>
