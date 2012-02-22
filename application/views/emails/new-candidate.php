<h3>New Candidate</h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  <?= $candidate->_html->displayName() ?> has just applied to your project "<?= $job->_html->title ?>".
</p>
<p>
  You can view their bid at <a href="<?= site_url('freelance/jobs/applicants/'.$job->id) ?>"><?= site_url('freelance/jobs/applicants/'.$job->id) ?></a>.
</p>
