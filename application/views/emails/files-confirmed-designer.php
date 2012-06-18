<h3>Final Files Confirmed</h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  This is an email receipt to notify you that your files uploaded for "<?= $project->_html->name ?>" have been approved by <?= $project->owner()->_html->displayName(true, false) ?>.
</p>
<? if( $projectWinner->requiresRating() ): ?>
  <p>
    There is one more step before you get paid. All you have to do is take 30 seconds to provide feedback for the employer. You can do so by going back to the <a href="<?= email_url($email_address, contest_uri($project).'projects/wrap-up/'.$project->id.'/#prize-'.$prize_rank) ?>">wrap up section</a>: <a href="<?= email_url($email_address, contest_uri($project).'projects/wrap-up/'.$project->id.'/#prize-'.$prize_rank) ?>"><?= site_url(contest_uri($project).'projects/wrap-up/'.$project->id.'/#prize-'.$prize_rank) ?></a>.
  </p>
<? else: ?>
  <p>
    The prize has been transferred to your <a href="<?= email_url($email_address, 'financials/') ?>">HiretheWorld account</a>.
  </p>
<? endif ?>
<p>
  Please find a copy of the contract transferring ownership of the design from yourself to <?= $project->owner()->_html->displayName(true, false) ?> attached to this email.
</p>
<p>
  Good luck on your next design contest!
</p>
