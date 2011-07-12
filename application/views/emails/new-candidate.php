<h3>New Candidate</h3>
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  <?= $candidate->_html->displayName() ?> has just applied to your job "<?= $candidate->job()->_html->title ?>".
</p>
<p>
  You can view their bid at <a href="<?= site_url('freelance/jobs/candidates/'.$candidate->job()->id) ?>"><?= site_url('freelance/jobs/candidates/'.$candidate->job()->id) ?></a>.
</p>
