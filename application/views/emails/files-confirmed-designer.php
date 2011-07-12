<h3>Final Files Confirmed <? if( $projectWinner->requiresRating() ): ?>- One Last Step Before You Get Paid<? endif ?></h3>
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  This is an email receipt to notify you that your files uploaded for "<?= $project->_html->name ?>" have been approved by <?= $project->owner()->_html->displayName() ?>.
</p>
<? if( $projectWinner->requiresRating() ): ?>
  <p>
    There is one more step before you get paid. All you have to do is take 30 seconds to provide feedback for the employer. You can do so by going back to the <a href="<?= site_url(contest_uri($project).'projects/wrap-up/'.$project->id.'/#prize-'.$prize_rank) ?>">wrap up section</a>: <a href="<?= site_url(contest_uri($project).'projects/wrap-up/'.$project->id.'/#prize-'.$prize_rank) ?>"><?= site_url(contest_uri($project).'projects/wrap-up/'.$project->id.'/#prize-'.$prize_rank) ?></a>.
  </p>
<? else: ?>
  <p>
    The prize has been transferred to your <a href="<?= HTW.'financials/' ?>">financial account</a>.
  </p>
<? endif ?>
<p>
  Please find a copy of the contract transferring ownership of the design from yourself to <?= $project->owner()->_html->displayName() ?> attached to this email.
</p>
<p>
  Good luck on your next design contest!
</p>
