<? $this->load->view('freelance/'.$view_filter) ?>
<div class="portalBlock span-24 prepend-top">
  <div class="portalHeader span-24">
    <h3>Closed Job Postings</h3>
  </div>
  <div class="portalContent span-24">
    <table class="span-23 last">
      <thead><tr><th>Job</th><th>Type</th><th>Visibility</th><th>Closed</th></tr></thead>
      <tbody>
      <? foreach($jobs as $job): ?>
      <? 
        $job = $jobObject->load($job);
        $now = date('Y-m-d H:i:s');
        $closed = diffToString(diff($now,$job->close_date));
      ?>
        <tr>
          <td><b><a href="<?= HTW.'freelance/jobs/view/'.$job->id ?>" title="View Job Details"><?= $job->_html->title ?></a></b></td>
          <td><?= $job->type() ?></td>
          <td><?= $job->visibility() ?></td>  
          <td><?= $closed ?></td>
        </tr>
      <? endforeach ?>
      </tbody>
    </table>
  </div>
</div>
