<h3>Comment on Your Contest</h3>
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  There has been a comment by <?= $designer->_html->displayName() ?> on your project. This is a private comment and is only viewable by yourself and <?= $designer->_html->displayName() ?>, the designer:
</p>
<p>
  <?= nl2br( $comment->body ) ?>
</p>
<p>
  <strong>Please do no reply to this email</strong>. You can view the <a href="<?= site_url(contest_uri($entry->project()).'entries/view/'.$entry->id) ?>">comments</a> here:
  <br />
  <a href="<?= site_url(contest_uri($entry->project()).'entries/view/'.$entry->id) ?>"><?= site_url(contest_uri($entry->project()).'entries/view/'.$entry->id) ?></a>
</p>
<p>
  Remember, the quicker you respond to the designer, the more likely you are to build a relationship with them. Nothing improves the chances of perfecting your final design than having an open discussion with the designer.
</p>
