<h3>Comment on Your Contest</h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  <?= $designer->_html->displayName() ?> has commented on your project. This is a private comment and is only viewable by yourself and <?= $designer->_html->displayName() ?>, the designer:
</p>
<p>
  <?= nl2br( $comment->body ) ?>
</p>
<p>
  <strong>Please do not reply to this email</strong>. You can view the <a href="<?= email_url(contest_uri($entry->project()).'entries/view/'.$entry->id, false, $email_address) ?>">comments</a> here:
  <br />
  <a href="<?= email_url(contest_uri($entry->project()).'entries/view/'.$entry->id, false, $email_address) ?>"><?= site_url(contest_uri($entry->project()).'entries/view/'.$entry->id) ?></a>
</p>
