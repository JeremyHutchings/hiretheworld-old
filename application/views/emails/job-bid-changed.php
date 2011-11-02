<h3>You Received a New Bid in "<?= $job->_html->title ?>"</h3>
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  <?= $sender->_html->displayName() ?> has update his bid for the job "<?= $job->_html->title ?>":
</p>
<p><?= nl2br($comment->_html->body) ?></p>
<hr />
<p>
  To reply to this message, follow the link below:
  <br />
  <a href="<?= site_url($redirect_link) ?>"><?= site_url($redirect_link) ?></a>
</p>
