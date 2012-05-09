<h3>You Have Received a New Private Message</h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  <?= $sender->_html->user_name ?> has sent you the following private message. If you wish to respond to this message, be sure to log back into your account or simply click the link below.
</p>
<p><strong>Subject</strong>: <?= $message->_html->subject ?></p>
<p><strong>Message</strong>: <?= nl2br($message->_html->body) ?></p>
<p>
  <strong>Please do not reply to this email</strong>.To view your message, click <a href="<?= email_url('messages/view/'.$message->id, false, $email_address) ?>">here</a>:
  <br />
  <a href="<?= email_url('messages/view/'.$message->id, false, $email_address) ?>"><?= site_url('messages/view/'.$message->id) ?></a>
</p>
