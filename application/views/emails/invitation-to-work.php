<h3>You Have Been Invited to Work</h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  <?= $sender->_html->displayName() ?> has invited you to apply to their project. They sent you the following message:
</p>
<p><strong>Subject</strong>: <?= $message->_html->subject ?></p>
<p><strong>Message</strong>: <?= nl2br($message->_html->body) ?></p>
<hr />
<p>
  Please click <a href="<?= email_url('messages/view/'.$message->id, false, $email_address) ?>">here</a> to view and reply to this invitation:
  <br />
  <a href="<?= email_url('messages/view/'.$message->id, false, $email_address) ?>"><?= site_url('messages/view/'.$message->id) ?></a>
</p>
