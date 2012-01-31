<? $hourly_rate = number_format ($this->auth_user->hourly_rate, 2, '.', ''); ?>
<form id="hourlyRate-form" action="<?= site_url('users/processHourlyRate') ?>" method="post">
  $<?= form_input(array('name' => 'hourly_rate', 'id' => 'hourly_rate', 'maxlength'=>20, 'class'=>'currency', 'value'=>$hourly_rate)) ?>USD
</form>
<a href="#" class="cancel cancel-hourlyRate hidden">Cancel</a>