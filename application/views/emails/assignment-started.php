<h3>Assignment Started</h3>
<p>Hello <?= $user->_html->first_name ?>,</p>
<? if ($user->owns($assignment->job())): ?>
<p>
  Congratulations! You have hired <?= $assignment->provider()->_html->displayName() ?> as a "<?= $assignment->application()->_html->provider_title ?>".
  View the contract summary to view the terms of the contract or send <?= $assignment->provider()->_html->displayName() ?> a message.
</p>
<? else: ?>
<p>
  Congratulations! You've just been hired by <?= $assignment->job()->owner()->_html->displayName() ?> for "<?= $assignment->job()->_html->title ?>". The contract has been titled "<?= $assignment->application()->_html->provider_title ?>". Visit the <a href="<?= site_url('freelance/assignments/view/'.$assignment->id, true) ?>">contract summary</a> to view the terms of the contract or send <?= $assignment->job()->owner()->_html->displayName() ?> a message.
</p>
<p>
  Remember that future employability is always dependent on your current quality of work. Good luck!
</p>
<? endif ?>
<p>
<? if ($user->owns($assignment->job())): ?>
  You can view the contract details here: <a href="<?= site_url('freelance/assignments/view/'.$assignment->id, true) ?>"><?= site_url('freelance/assignments/view/'.$assignment->id, true) ?></a>.
<? else: ?>
  You can view your assignment here: <a href="<?= site_url('freelance/assignments/view/'.$assignment->id, true) ?>"><?= site_url('freelance/assignments/view/'.$assignment->id, true) ?></a>.
<? endif ?>
</p>
