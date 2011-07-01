<h3>You Have an Interview Request</h3>
<p>Hello <?= $user->first_name ?>,</p>
<p>
  <?= $sender->displayName() ?> has requested to interview you. They sent you the following message:
</p>
<p><strong>Subject</strong>: <?= $message->subject ?></p>
<p><strong>Message</strong>: <?= nl2br($message->body) ?></p>
<hr />
<p>
  Please click <a href="<?= site_url('messages/view/'.$message->id) ?>">here</a> to view and reply to this interview request:
  <br />
  <a href="<?= site_url('messages/view/'.$message->id) ?>"><?= site_url('messages/view/'.$message->id) ?></a>
</p>
