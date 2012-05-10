<h3><?= $subject ?></h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p><?= $message ?><p>
<hr />
<p><a href="<?= email_url($email_address, "freelance/assignments/payments/{$assignment->id}") ?>">Payment Page: <?= site_url("freelance/assignments/payments/{$assignment->id}") ?></a></p>
<hr />
<p>freelancer (<?= $freelancer_username ?>) email: <?= $freelancer_email ?></p>
<p>employer (<?= $employer_username ?>) email: <?= $employer_email ?><p>
