<h3>You Have Been Invited to Work</h3>
<p>Hello <?= $user->first_name ?>,</p>
<p>
  <?= $sender->displayName() ?> has invited you to apply to their job. They sent you the following message:
</p>
<p><strong>Subject</strong>: <?= $message->subject ?></p>
<p><strong>Message</strong>: <?= nl2br($message->body) ?></p>
<hr />
<p>
  Please click <a href="<?= site_url('messages/view/'.$message->id) ?>">here</a> to view and reply to this invitation:
  <br />
  <a href="<?= site_url('messages/view/'.$message->id) ?>"><?= site_url('messages/view/'.$message->id) ?></a>
</p>
