<h3>Contract Ended</h3>
<p>Hello <?= $user->first_name ?>,</p>
<p>
<? if ($user->owns($assignment->job())): ?>
  You have ended the job "<?= $assignment->provider_title ?>" for the following reason: <?= $reason->name ?>. 
<? else: ?>
  <?= $assignment->client()->displayName() ?> has ended the job "<?= $assignment->provider_title ?>" for the following reason: <?= $reason->name ?>. The employer has left the following feedback for you:
<? endif ?>
</p>
<? if (!$user->owns($assignment->job())): ?>
<p><strong>Ratings</strong>:</p>
  <? foreach ($ratings as $cur): ?>
    <?= $cur->name ?>: <?= $cur->value ?><br />
  <? endforeach ?>
  <? if( $comment ): ?>
  <p><strong>Comments</strong>: <?= nl2br($comment) ?></p>
  <? endif ?>
<p>
  Please take the time to leave your <a href="<?= site_url('freelance/assignments/feedback/'.$assignment->id) ?>">employer feedback</a> as this will help future freelancers decide which employers to work with.
</p>
<? endif ?>
