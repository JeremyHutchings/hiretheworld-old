<h3><?= $project->_html->name ?> Has Ended</h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Hello <?= _htmltransform($user->first_name) ?>,</p>
<p>
  The employer has decided to end the contest: "<a href="<?= email_url( contest_uri($project).'project/'.$project->_uri->name.'/'.$project->id, false, $email_address ) ?>"><?= $project->_html->name ?></a>" early and award the winner faster! You will be notified in a separate email if you are the winner.
</p>
