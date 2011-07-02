<h3>Assignment Started</h3>
<p>Hello <?= $user->first_name ?>,</p>
<p>
  <?= $author->displayName() ?> has commented on the contract for "<?= $assignment->job()->title ?>":
</p>
<p><?= nl2br($comment->body) ?></p>
<hr />
<p>
  To reply to this message, follow the link below:
  <br />
  <a href="<?= HTW.'freelance/assignments/view/'.$source_id.'/#interview-thread' ?>"><?= HTW.'freelance/assignments/view/'.$source_id.'/#interview-thread' ?></a>
</p>
