<h3>You Have Received a New Bid in "<?= $job->_html->title ?>"</h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  <?= $sender->_html->displayName(true, false) ?> has updated his bid for the design project "<?= $job->_html->title ?>":
</p>
<? if( $comment->exists() ): ?>
<p><?= nl2br($comment->_html->body) ?></p>
<? endif ?>
<hr />
<p>
  To reply to this message, follow the link below:
  <br />
  <a href="<?= email_url($email_address, createFreelanceJobURL($job)) ?>"><?= createFreelanceJobURL($job) ?></a>
</p>
