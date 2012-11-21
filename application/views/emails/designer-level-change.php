<p>
  Hello <?= $user->displayName() ?>,
</p>
<p>
  We just wanted to let you know that your designer level on HiretheWorld has changed. You are now in the "<?= $user->currentLevel()->name ?>" category of designers. You were previously in the "<?= $previous_level->name ?>" category.
</p>
<? if( !empty($note) ): ?>
<p>
  The system administrator has provided the following note for this change:
  <br />
  "<?= $note ?>""
</p>
<? endif ?>
