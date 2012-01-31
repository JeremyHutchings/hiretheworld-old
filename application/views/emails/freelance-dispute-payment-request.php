<h1><?= $subject ?></h1>
<p><?= $message ?><p>
<hr />
<p>Date: <?= $date ?></p>
<p>Amount: <?= money($amount) ?></p>
<p>Note: <?= $note ?></p>
<p><a href="<?= site_url("freelance/assignments/payments/{$assignment->id}") ?>">Payment Page</a></p>
<p><a href="<?= site_url("freelance/assignments/approveEscrowRequest/{$assignment->id}/$transaction_id") ?>">Approval Page</a></p>
<p><a href="<?= site_url("freelance/assignments/cancelEscrowRequest/{$assignment->id}/$transaction_id") ?>">Cancel Payment</a></p>
<hr />
<p>freelancer email: <?= $freelancer_email ?></p>
<p>employer email: <?= $employer_email ?><p>