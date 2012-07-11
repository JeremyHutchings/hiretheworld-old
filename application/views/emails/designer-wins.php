<h3>You Won a Design Contest!</h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Congratulations <?= $user->_html->first_name ?>!</p>
<p>
  Your have won an award for the "<?= $project->_html->name ?>" design contest hosted by <?= $project->owner()->_html->displayName(true, false) ?>. Take a bow, you've earned it.
</p>
<? if( $project->prize($prize_rank)->amount >= $minimum_prize && !$project->refunded ): ?>
  <p>
    To get paid, we need you to upload your design files to the "Wrap Up" page. Please click the following link to get started:
    <br />
    <a href="<?= email_url($email_address, contest_uri($project).'projects/wrap-up/'.$project->id) ?>"><?= site_url(contest_uri($project).'projects/wrap-up/'.$project->id) ?></a>
    <br />
    When the files are approved, we'll be able to transfer payment to your HiretheWorld account.
  </p>
<? else: ?>
  <p>Since this award is not large enough to purchase ownership of your design, no further action is required. The prize has been deposited into your HiretheWorld account.</p>
<? endif ?>
