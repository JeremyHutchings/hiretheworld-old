<h3>New Job Posted</h3>
<p>There is a new Job posted <a href="<?= site_url('freelance/jobs/view/'.$job->id) ?>">here</a>. Make sure to read it. If it's no good, take it down through the admin panel. Peace and Love.</p>
<? if( $paymentMethod and $paymentMethod->exists() and $paymentMethod->confidence < 1 or !$paymentConfident ): ?>
  <p><strong>IMPORTANT: The payment method that was used to start this job did not pass the IP Validation check. Please make sure the payment method belongs to the right person, by calling them, before approving the job. Username of the job owner is <?= $paymentMethod->owner()->user_name ?></strong></p>
<? endif ?>
