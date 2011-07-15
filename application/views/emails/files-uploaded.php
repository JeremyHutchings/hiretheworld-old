<h3>Files Uploaded by Contractor</h3>
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  The winning applicant for the "<?= $project->_html->name ?>" contest has uploaded the final files.
</p>
<p>
  Please click the link below to log in and download your files:
  <br />
  <a href="<?= site_url(contest_uri($project).'projects/wrap-up/'.$project->id.'/#prize-'.$prize_rank,true) ?>"><?= site_url(contest_uri($project).'projects/wrap-up/'.$project->id.'/#prize-'.$prize_rank,true) ?></a>
</p>
