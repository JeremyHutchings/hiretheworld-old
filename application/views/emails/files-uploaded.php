<h3>Files Uploaded by Designer</h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  The winning applicant for the "<?= $project->_html->name ?>" design contest has uploaded the final design files. Once you're sure the files meet your expectations, please check off the "I approve these files" box and press continue.
</p>
<p>
  Please click the link below to log in and download your files:
  <br />
  <a href="<?= email_url($email_address, contest_uri($project).'projects/wrap-up/'.$project->id.'/#prize-'.$prize_rank, true) ?>"><?= site_url(contest_uri($project).'projects/wrap-up/'.$project->id.'/#prize-'.$prize_rank,true) ?></a>
</p>
