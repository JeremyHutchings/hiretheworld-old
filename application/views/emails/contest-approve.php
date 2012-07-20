<?
  $urlTitle = url_title($project->name);
  $projectId = $project->id;
?>
<h3>Your Design Contest has been Approved</h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  Your design contest, "<a href="<?= email_url($email_address, createProjectURL($projectId)) ?>"><?= $project->_html->name ?></a>", has been approved and is now live!  Thanks again for choosing HiretheWorld!
</p>
