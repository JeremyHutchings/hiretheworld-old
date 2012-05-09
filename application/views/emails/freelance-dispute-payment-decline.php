<h3><?= $subject ?></h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p><?= $message ?><p>
<hr />
This payment request has been declined, and may not be approved.  A new payment of the same amount must be created.
<p>Date: <?= $date ?></p>
<p>Amount: <?= money($amount) ?></p>
<p>Note: <?= $note ?></p>
<p><a href="<?= email_url("freelance/assignments/payments/{$assignment->id}", false, $email_address) ?>">Payment Page: <?= site_url("freelance/assignments/payments/{$assignment->id}") ?></a></p>
<hr />
<p>freelancer (<?= $freelancer_username ?>) email: <?= $freelancer_email ?></p>
<p>employer (<?= $employer_username ?>) email: <?= $employer_email ?><p>
