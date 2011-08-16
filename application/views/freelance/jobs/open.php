<? $this->load->view('freelance/'.$view_filter) ?>
<div class="portalBlock span-24 prepend-top">
  <div class="portalHeader span-24">
    <h3>Open Job Postings</h3>
  </div>
  <div class="portalContent span-24">
    <table class="span-23 last">
      <thead><tr><th>Job</th><th>Applicants</th><th>Type</th><th>Visibility</th><th>Status</th></tr></thead>
      <tbody>
      <? foreach($jobs as $job): $job = $jobObject->load($job); ?>
        <tr>
          <td><b><a href="<?= HTW.'freelance/jobs/view/'.$job->id ?>" title="View Job Summary"><?= $job->_html->title ?></a></b></td>
          <td><b><a href="<?= HTW.'freelance/jobs/view/'.$job->id.'#applicants' ?>" title="View Applicants"><?= $job->numberOfCandidates() ?></a></b></td>
          <td><?= $job->type() ?></td>
          <td><?= $job->visibility() ?></td>      
          <td><?= $job->status() ?></td>
        </tr>
      <? endforeach ?>
      </tbody>
    </table>
  </div>
</div>
