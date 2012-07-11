<h3>Design Project Started</h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Hello <?= $user->_html->first_name ?>,</p>
<? if ($user->owns($assignment->job())): ?>
<p>
  Congratulations! You have hired <?= $assignment->provider()->_html->displayName(true, false) ?> for "<?= $assignment->application()->_html->provider_title ?>".
  <a href="<?= email_url($email_address, 'freelance/assignments/view/'.$assignment->id, true) ?>">Click here</a> to view the terms of the contract, make a payment, or send <?= $assignment->provider()->_html->displayName(true, false) ?> a message.
</p>
<? else: ?>
<p>
  Congratulations! You've just been hired for "<?= $assignment->job()->_html->title ?>"! <a href="<?= email_url($email_address, 'freelance/assignments/view/'.$assignment->id, true) ?>">Click here</a> to view the terms of the contract, to request payment, or to send <?= $assignment->job()->owner()->_html->displayName(true, false) ?> a message.
</p>
<p>
  Remember that future employability is always dependent on your past performance, so be sure to “wow” your employer. Good luck!
</p>
<? endif ?>
