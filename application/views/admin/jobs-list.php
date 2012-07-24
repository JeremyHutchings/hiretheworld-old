<div id="report" class="span-24">
  <? $this->load->view_escaped('admin/pagination') ?>
  &nbsp;[Total: <?= $total_rows ?>]
  <table>
    <thead>
      <tr>
        <th class="first span-1" rowspan=2><a href="#" class="sort" id="id">Id</a></th>
        <th class="span-5" rowspan=2><a href="#" class="sort" id="title">Job</a></th>
        <th class="span-2" rowspan=2><a href="#" class="sort" id="status">Posting Status</a></th>
        <th class="span-1" rowspan=2><a href="#" class="sort" id="publish_date">Publish Date</a></th>
        <th class="span-1" rowspan=2>Appli cants</th>
        <th class="span-2" colspan=2>Assignments</th>
        <th class="span-1" rowspan=2><a href="#" class="sort" id="type">Payment</a></th>
        <th class="span-4" rowspan=2>Posted By</th>
        <th class="span-1" rowspan=2>Last Active</th>
        <th class="span-5" rowspan=2>Actions</th>
      </tr>
      <tr>
        <th class="span-1">Hired</th>
        <th class="span-1">Done</th>
      </tr>
    </thead>
    <tbody>
    <? foreach( $jobs as $job ): $job = $jobObject->load($job) ?>
      <tr>
        <td class="first">
          <a href="<?= site_url('/freelance/jobs/'.$job->id) ?>" title="View Job"><?= $job->_html->id ?></a>
        </td>
        <td>
          <a href="<?= site_url('/freelance/jobs/'.$job->id) ?>" title="View Job"><?= $job->_html->title ?></a><br />
          Category: <?= $job->category()->_html->name ?><br />
        </td>
        <td>
          <? if( $job->deleted ): ?>
          <strong class="red">deleted</strong>
          <? else: ?>
          <?= $job->status() ?>
          <? endif ?>
        </td>
        <td><? if( $job->publish_date ) echo format($job->publish_date, 'm/d/y g:ia'); ?></td>
        <td>
          <a href="<?= site_url('freelance/jobs/applicants/'.$job->id) ?>" title="View Applicants"><?= $job->numberOfCandidates() ?></a>
        </td>
        <td>
          <a href="<?= site_url('freelance/jobs/applicants/'.$job->id) ?>" title="View Assignments"><?= $job->numberOfAssignments() ?></a>
        </td>
        <td>
          <a href="<?= site_url('freelance/jobs/applicants/'.$job->id) ?>" title="View Assignments"><?= $job->numberOfAssignments('completed') ?></a>
        </td>
        <td>
          <?= $job->type() ?><br />
          <nobr>( <?= $job->budget == null ? 'Flexible' : money($job->budget) ?> )</nobr>
        </td>
        <td>
          <a href="<?= site_url('admin/loginAs/'.$job->owner_id.'/') ?>" target="_blank" title="Login as User">
            <?= $job->owner()->_html->user_name ?>
          </a><br />
          <?= $job->owner()->_html->first_name.' '.$job->owner()->_html->last_name ?><br />
          <?= $job->owner()->_html->email_address ?><br />
          <?= $job->owner()->address()->phone_number ?><br />
        </td>
        <td><? if ($job->owner()->_html->last_active) echo format($job->owner()->_html->last_active, 'm/d/y g:ia') ?></td>
        <td>
          <? if ($job->deleted): ?>
            <a href="<?= site_url('/freelance/jobs/adminRestore/'.$job->id) ?>" class="delete">[Restore]</a>
          <? else: ?>
            <? if ($job->is('open') && $job->reviewed == 0): ?>
              <b><a href="<?= site_url('freelance/jobs/adminReview/'.$job->id) ?>">[Review]</a></b>
            <? endif ?>

            <? if ($job->is('pending')): ?>
              <a href="<?= site_url('freelance/jobs/adminApprove/'.$job->id) ?>">[Approve]</a>
            <? elseif ($job->is('open')): ?>
              <a href="<?= site_url('freelance/jobs/adminModeration/'.$job->id) ?>">[Moderation]</a>
            <? endif ?>
            <a href="<?= site_url('/freelance/jobs/adminDelete/'.$job->id) ?>" class="delete">[Delete]</a>
            <br/>
            <a href="<?= site_url('admin/sendToZoho/freelance/'.$job->id) ?>" ><?=empty($this->job->systemProject()->project_zoho_id) ? '[Add to Zoho]' : '[Update Zoho]' ?></a>
          <? endif ?>
        </td>
      </tr>
    <? endforeach ?>
    </tbody>
  </table>
  <? $this->load->view_escaped('admin/pagination') ?>
</div>