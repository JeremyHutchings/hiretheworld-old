<h3>You Won a Contest!</h3>
<p>Congratulations, <?= $user->first_name ?>!</p>
<p>
  Your have won an award for the "<?= $project->name ?>" design contest hosted by <?= $project->owner()->displayName() ?>.
</p>
<? if( $project->prize($prize_rank)->amount >= $minimum_prize ): ?>
  <p>
    The "Wrap Up" process starts as of this moment. Please click the following link to get started:
    <br />
    <a href="<?= site_url(contestPath($project).'projects/wrap-up/'.$project->id) ?>"><?= site_url(contestPath($project).'projects/wrap-up/'.$project->id) ?></a>
  </p>
<? else: ?>
  <p>Since this award is lower than the minimum prize amount of <? money($minimum_prize) ?>, you will not have to do anything else. The prize has been deposited into your financial account.</p>
<? endif ?>
