<h3><?= $subject ?></h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p><?= $message ?><p>
<hr />
<p>Date: <?= $date ?></p>
<p>Amount: <?= money($amount) ?></p>
<p>Note: <?= $note ?></p>
<p><a href="<?= email_url("freelance/assignments/payments/{$assignment->id}", false, $email_address) ?>">Payment Page: <?= site_url("freelance/assignments/payments/{$assignment->id}") ?></a></p>
<p><a href="<?= email_url("freelance/assignments/approveEscrowRequest/{$assignment->id}/$transaction_id", false, $email_address) ?>">Approval Page: <?= site_url("freelance/assignments/approveEscrowRequest/{$assignment->id}/$transaction_id") ?></a></p>
<p><a href="<?= email_url("freelance/assignments/cancelEscrowRequest/{$assignment->id}/$transaction_id", false, $email_address) ?>">Cancel Payment: <?= site_url("freelance/assignments/cancelEscrowRequest/{$assignment->id}/$transaction_id") ?></a></p>
<hr />
<p>freelancer (<?= $freelancer_username ?>) email: <?= $freelancer_email ?></p>
<p>employer (<?= $employer_username ?>) email: <?= $employer_email ?><p>
