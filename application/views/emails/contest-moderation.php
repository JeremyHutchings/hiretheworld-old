<?
  $urlTitle = url_title($project->name);
  $projectId = $project->id;
?>
<h3>Your Design Contest is being held for Payment Verification</h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  Thank you so much for hosting your design contest with us at HiretheWorld!  Your design contest, "<a href="<?= email_url($email_address, createProjectURL($projectId)) ?>"><?= $project->_html->name ?></a>", is currently being held for payment verification. You can verify your payment by following instructions <a href="<?= email_url($email_address, createProjectURL($projectId)) ?>">here</a>:<br />
  <a href="<?= email_url($email_address, createProjectURL($projectId)) ?>"><?= email_url($email_address, createProjectURL($projectId)) ?></a>
?></a>
</p>
<p>
  The length of your design contest will not be affected by this verification process.
</p>
