<h3>Design Project Ended</h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
<? if ($user->owns($assignment->job())): ?>
  You have ended the design project "<?= $assignment->application()->provider_title ?>" for the following reason: <?= $reason->_html->name ?>.
<? else: ?>
  <?= $assignment->client()->_html->displayName(true, false) ?> has ended the design project "<?= $assignment->application()->_html->provider_title ?>" for the following reason: <?= $reason->_html->name ?>
<? endif ?>
</p>
<? if(!$user->owns($assignment->job())): ?>
<p>
  Please take the time to provide feedback for your <a href="<?= email_url($email_address, 'freelance/assignments/feedback/'.$assignment->id) ?>">employer</a> as this will help freelancers decide which employers to work with.
</p>
<? endif ?>
