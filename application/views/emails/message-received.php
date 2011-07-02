<h3>You Received a New Message in "<?= $job->title ?>"</h3>
<p>Hello <?= $user->first_name ?>,</p>
<p>
  <?= $sender->displayName() ?> has sent you a message about the job "<?= $job->title ?>":
</p>
<p><?= nl2br($comment->body) ?></p>
<hr />
<p>
  To reply to this message, follow the link below:
  <br />
  <a href="<?= site_url($redirect_link) ?>"><?= site_url($redirect_link) ?></a>
</p>
