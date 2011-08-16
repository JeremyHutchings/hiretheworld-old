<? $this->load->view('freelance/'.$view_filter) ?>
<div class="portalBlock span-24 prepend-top">
  <div class="portalHeader span-24">
    <h3>Draft Job Postings</h3>
  </div>
  <div class="portalContent span-24">
    <table class="span-23 last">
      <thead><tr><th>Job</th><th>Type</th><th>Visibility</th><th>&nbsp;</th><th>&nbsp;</th></tr></thead>
      <tbody>      
      <? foreach($jobs as $job): ?>
      <? 
        $job = $jobObject->load($job);
      ?>
        <tr>
          <td><b><a href="<?= HTW.'freelance/jobs/view/'.$job->id ?>" title="View Job Details"><?= $job->_html->title ?></a></b></td>
          <td><?= $job->type() ?></td>
          <td><?= $job->visibility() ?></td>
          <td><a href="<?= HTW.'freelance/jobs/edit/'.$job->id ?>" title="Edit Job">edit</a></td>
          <td><a href="<?= HTW.'freelance/jobs/delete/'.$job->id ?>" title="Delete Job" class="confirm-delete">delete</a></td>
        </tr>
      <? endforeach ?>
      </tbody>
    </table>
  </div>
</div>
