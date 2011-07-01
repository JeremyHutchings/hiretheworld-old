<h3>You Have Received a New Private Message</h3>
<p>Hello <?= $user->first_name ?>,</p>
<p>
  <?= $sender->user_name ?> has sent you the following private message:
</p>
<p><strong>Subject</strong>: <?= $message->subject ?></p>
<p><strong>Message</strong>: <?= nl2br($message->body) ?></p>
<hr />
<p>
  Please click <a href="<?= site_url('messages/view/'.$message->id) ?>">here</a> to view and reply to the message:
  <br />
  <a href="<?= site_url('messages/view/'.$message->id) ?>"><?= site_url('messages/view/'.$message->id) ?></a>
</p>
