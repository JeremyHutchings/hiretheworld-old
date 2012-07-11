<h3>New Message in <?= $assignment->job()->_html->title ?></h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  <?= $author->_html->displayName(true, false) ?> has sent you a message about the design project "<?= $assignment->job()->_html->title ?>". If you wish to respond to this message, be sure to log back into your account or simply click the link below.
</p>
<p><?= nl2br($comment->_html->body) ?></p>
<p>
  <strong>Please do not reply to this email</strong>.To view your message, click <a href="<?= email_url($email_address, 'freelance/assignments/discussion/'.$source_id) ?>">here</a> :
  <br />
  <a href="<?= email_url($email_address, 'freelance/assignments/discussion/'.$source_id) ?>"><?= site_url('freelance/assignments/discussion/'.$source_id) ?></a>
</p>
