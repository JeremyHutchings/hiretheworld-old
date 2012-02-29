<h3>You Have Received a New Private Message</h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  <?= $sender->_html->user_name ?> has sent you the following private message:
</p>
<p><strong>Subject</strong>: <?= $message->_html->subject ?></p>
<p><strong>Message</strong>: <?= nl2br($message->_html->body) ?></p>
<hr />
<p>
  Please click <a href="<?= site_url('messages/view/'.$message->id) ?>">here</a> to view and reply to the message:
  <br />
  <a href="<?= site_url('messages/view/'.$message->id) ?>"><?= site_url('messages/view/'.$message->id) ?></a>
</p>
