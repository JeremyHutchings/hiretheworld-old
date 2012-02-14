<h1><?= $subject ?></h1>
<p><?= $message ?><p>
<hr />
<p><a href="<?= site_url("freelance/assignments/payments/{$assignment->id}") ?>">Payment Page: <?= site_url("freelance/assignments/payments/{$assignment->id}") ?></a></p>
<hr />
<p>freelancer (<?= $freelancer_username ?>) email: <?= $freelancer_email ?></p>
<p>employer (<?= $employer_username ?>) email: <?= $employer_email ?><p>
