<h3>Files Uploaded by Designer</h3>
<p>Hello <?= $user->first_name ?>,</p>
<p>
  The winning designer for the "<?= $project->name ?>" contest has uploaded the final files.
</p>
<p>
  Please click the link below to log in and download your files:
  <br />
  <a href="<?= site_url('projects/wrap-up/'.$project->id.'/#prize-'.$prize_rank,true) ?>"><?= site_url('projects/wrap-up/'.$project->id.'/#prize-'.$prize_rank,true) ?></a>
</p>
