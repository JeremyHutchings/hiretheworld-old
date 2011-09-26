<h3>New Candidate</h3>
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  <?= $candidate->_html->displayName() ?> has just applied to your job "<?= $job->_html->title ?>".
</p>
<p>
  You can view their bid at <a href="<?= site_url('freelance/applications/view/'.$job->id.'/'.$candidate->id) ?>"><?= site_url('freelance/applications/view/'.$job->id.'/'.$candidate->id) ?></a>.
</p>
