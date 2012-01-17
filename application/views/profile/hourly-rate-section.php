<? $hourly_rate = number_format ($user->hourly_rate, 2, '.', ''); ?>
<? if($edit): ?>
  Hourly Rate: $<div id="hourly-rate-edit">
    <form id="hourly-rate-form" action="<?= site_url('users/updateHourlyRate') ?>" method="post">
      <?= form_input(array('name' => 'hourly_rate', 'id' => 'hourly_rate', 'maxlength'=>20, 'class'=>'hidden currency', 'value'=>$hourly_rate)) ?>
    </form>
    <div class = "placeholder" id = "hourly_rate"><?= empty($hourly_rate)?'<i>Set a Rate</i>':$hourly_rate?></div>
  </div>
   USD
<? elseif(isset($user->hourly_rate)): ?>
  Hourly Rate: $<?= $user->hourly_rate ?> USD
<? endif ?>