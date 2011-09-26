<h3>New Candidate</h3>
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  <?= $candidate->_html->displayName() ?> has just applied to your job "<?= $job->_html->title ?>".
</p>
<p>
  You can view their bid at <a href="<?= site_url('freelance/jobs/view/'.$job->id.'/'.$candidate->provider_id) ?>"><?= site_url('freelance/jobs/view/'.$job->id.'/'.$candidate->provider_id) ?></a>.
</p>
