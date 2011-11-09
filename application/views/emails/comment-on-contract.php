<h3>Assignment Started</h3>
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  <?= $author->_html->displayName() ?> has commented on the contract for "<?= $assignment->job()->_html->title ?>":
</p>
<p><?= nl2br($comment->_html->body) ?></p>
<hr />
<p>
  To reply to this message, follow the link below:
  <br />
  <a href="<?= site_url('freelance/assignments/view/').$source_id.'/#interview-thread' ?>"><?= site_url('freelance/assignments/view/').$source_id.'/#interview-thread' ?></a>
</p>
