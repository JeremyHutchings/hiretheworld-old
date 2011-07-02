<h3>Your Job Invitation was Accepted</h3>
<p>Hello <?= $user->first_name ?>,</p>
<p>
  Congratulations, <?= $sender->displayName() ?> has accepted your job "<?= $job->title ?>"!
  You can view the contract's terms or send <?= $sender->displayName() ?> a message by clicking <a href="<?= site_url('freelance/jobs/view/'.$job->id) ?>">here</a>.
</p>
<p>
  Your job posting is here: <a href="<?= site_url('freelance/jobs/view/'.$job->id) ?>"><?= site_url('freelance/jobs/view/'.$job->id) ?></a>.
</p>
