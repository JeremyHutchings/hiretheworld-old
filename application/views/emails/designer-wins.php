<h3>You Won a Contest!</h3>
<p>Congratulations, <?= $user->_html->first_name ?>!</p>
<p>
  Your have won an award for the "<?= $project->_html->name ?>" contest hosted by <?= $project->owner()->_html->displayName() ?>.
</p>
<? if( $project->prize($prize_rank)->amount >= $minimum_prize ): ?>
  <p>
    The "Wrap Up" process starts as of this moment. Please click the following link to get started:
    <br />
    <a href="<?= site_url(contest_uri($project).'projects/wrap-up/'.$project->id) ?>"><?= site_url(contest_uri($project).'projects/wrap-up/'.$project->id) ?></a>
  </p>
<? else: ?>
  <p>Since this award is lower than the minimum prize amount of <?= money($minimum_prize) ?>, you will not have to do anything else. The prize has been deposited into your financial account.</p>
<? endif ?>
