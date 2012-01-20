<? $hourly_rate = number_format ($user->hourly_rate, 2, '.', ''); ?>
<? if($edit): ?>
  <div id="title">Hourly Rate: </div>
  <div id="set-a-rate" <?= $hourly_rate != 0 ? 'class="hidden"' : ''?>><a id="set-a-rate" href="#">Set a Rate</a></div>
  <div id="hourly-rate-edit" <?= $hourly_rate == 0 ? 'class="hidden"' : ''?>>
    <span>$</span><form id="hourly-rate-form" action="<?= site_url('users/updateHourlyRate') ?>" method="post"><?= form_input(array('name' => 'hourly_rate', 'id' => 'hourly_rate', 'maxlength'=>20, 'class'=>'hidden currency', 'value'=>$hourly_rate)) ?></form><div class = "placeholder" id = "hourly_rate"><?= $hourly_rate ?></div><span>USD</span>
  </div>
<? elseif(isset($user->hourly_rate) && $user->hourly_rate != 0): ?>
  Hourly Rate: $<?= $user->hourly_rate ?> USD
<? endif ?>