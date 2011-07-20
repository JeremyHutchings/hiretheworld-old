<h3>Your Job Invitation was Accepted</h3>
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  Congratulations, <?= $sender->provider()->_html->displayName() ?> has accepted your job "<?= $job->_html->title ?>"!
  You can view the contract's terms or send <?= $sender->provider()->_html->displayName() ?> a message by clicking <a href="<?= site_url('freelance/jobs/view/'.$job->id) ?>">here</a>.
</p>
<p>
  Your job posting is here: <a href="<?= site_url('freelance/jobs/view/'.$job->id) ?>"><?= site_url('freelance/jobs/view/'.$job->id) ?></a>.
</p>
