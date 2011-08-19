<? // THE POST A JOB BUTTON ON THE TOP ?>
<div class="span-24">
  <div class="span-4 right">
    <a href="<?= HTW.'freelance/jobs/create/' ?>" class="action">Post a Job</a>
  </div>
</div>

<? // JOB POSTINGS ?>
<div class="portalBlock span-24 prepend-top">
  <div class="portalHeader span-24">
    <h3>All Job Postings</h3>
  </div>
  <div class="portalContent span-24">
    <table class="span-23 last">
      <thead><tr><th>Title</th><th>Status</th><th>Applicants</th><th>Terms</th><th>Visibility</th></tr></thead>
      <tbody>
      <? foreach($jobs as $job): ?>
      <? 
        $job = $jobObject->load($job);
      ?>
        <tr>
          <td><a href="<?= HTW.'freelance/jobs/view/'.$job->id ?>" title="view candidates"><?= $job->_html->title ?></a></td>
          <td><?= $job->status() ?></td>
          <td><a href="<?= HTW.'freelance/jobs/view/'.$job->id.'#applicants' ?>" title="view candidates"><?= $job->numberOfCandidates() ?></a></td>
          <td><?= $job->type() ?></td>
          <td><?= $job->visibility() ?></td>
        </tr>
      <? endforeach ?>
      </tbody>
    </table>
  </div>
</div>
