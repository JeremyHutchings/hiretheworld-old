<h3>Comment on Your Design Contest</h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  <?= $designer->_html->displayName(true, false) ?> has commented on your design contest. This is a private comment and is only viewable by yourself and <?= $designer->_html->displayName(true, false) ?>, the designer:
</p>
<p>
  <?= nl2br( $comment->body ) ?>
</p>
<p>
  <strong>Please do not reply to this email</strong>. You can view the <a href="<?= email_url($email_address, contest_uri($entry->project()).'entries/view/'.$entry->id) ?>">comments</a> here:
  <br />
  <a href="<?= email_url($email_address, contest_uri($entry->project()).'entries/view/'.$entry->id) ?>"><?= site_url(contest_uri($entry->project()).'entries/view/'.$entry->id) ?></a>
</p>
