<h3>New Message in <?= $assignment->job()->_html->title ?></h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  <?= $author->_html->displayName() ?> has sent you a message about the project "<?= $assignment->job()->_html->title ?>":
</p>
<p><?= nl2br($comment->_html->body) ?></p>
<hr />
<p>
  To reply to this message, follow the link below:
  <br />
  <a href="<?= site_url('freelance/assignments/view/').$source_id.'/#interview-thread' ?>"><?= site_url('freelance/assignments/view/').$source_id.'/#interview-thread' ?></a>
</p>
