<div id="report" class="span-24">
  <? $this->load->view('admin/pagination') ?>
  <table>
    <thead>
      <tr>
        <th class="first span-1">Id</th>
        <th class="span-5">Job</th>
        <th class="span-2"><a href="#" class="sort" id="status">Job Status</a></th>
        <th class="span-1">Appli cants</th>
        <th class="span-1"><a href="#" class="sort" id="type">Payment Type</a></th>
        <th class="span-1"><a href="#" class="sort" id="publish_date">Publish Date</a></th>
        <th class="span-4">Posted By</th>
        <th class="span-1">Last Active</th>
        <th class="span-2">Actions</th>
      </tr>
    </thead>
    <tbody>
    <? foreach( $jobs as $job ): $job = $jobObject->load($job) ?>
      <tr>
        <td class="first">
          <a href="<?= HTW.'/freelance/jobs/view/'.$job->id ?>" title="View Job"><?= $job->_html->id ?></a>
        </td>
        <td>
          <a href="<?= HTW.'/freelance/jobs/view/'.$job->id ?>" title="View Job"><?= $job->_html->title ?></a><br />
          Category: <?= $job->subcategory()->category()->_html->name ?> &raquo; <?= $job->subcategory()->_html->name ?><br />
        </td>
        <td>
          <? if ($job->isPrivate()) echo 'Private'; else echo 'Public'; ?><br />
          <? if ($job->deleted): ?><strong class="red">[deleted]</strong><br /><? endif ?>
          <?= $job->status() ?>
          <? if( $job->status() == 'Interviewing' )
            {
              $plural = ' Candidate';
              if ($job->numberOfInterviews() > 1) $plural = ' Candidates';
              echo $job->numberOfInterviews().$plural;
            }
          ?>
        </td>      
        <td>
          <a href="<?= HTW.'freelance/jobs/view/'.$job->id ?>" title="View Applicants"><?= $job->numberOfCandidates() ?></a>
        </td>
        <td>
          <?= $job->type() ?><br />
          <? if ($job->type() == 'Fixed Budget'): ?>
            <nobr>( <?=money($job->budget) ?> )</nobr>
          <? endif ?>
        </td>      
        <td><? if ($job->publish_date) echo format($job->publish_date,'m/d/y g:ia'); ?></td>
        <td>
          <a href="<?= HTW.'admin/loginAs/'.$job->owner_id.'/' ?>" target="_blank" title="Login as User">
            <?= $job->owner()->_html->user_name ?>
          </a><br />
          <?= $job->owner()->_html->first_name.' '.$job->owner()->_html->last_name ?><br />
          <?= $job->owner()->_html->email_address ?><br />
          <?= $job->owner()->address()->phone_number ?><br />
        </td>
        <td><? if ($job->owner()->_html->last_active) echo format($job->owner()->_html->last_active,'m/d/y g:ia') ?></td>
        <td>
          <? if ($job->deleted): ?>
          <a href="<?= HTW.'/freelance/jobs/adminRestore/'.$job->id ?>" class="delete">[Restore]</a>
          <? else: ?>
          <? if ($job->approved == 0): ?>
          <a href="<?= HTW.'freelance/jobs/adminApprove/'.$job->id?>">[Approve]</a>
          <? endif ?>
          <a href="<?= HTW.'/freelance/jobs/adminDelete/'.$job->id ?>" class="delete">[Delete]</a>
          <? endif ?>
        </td>
      </tr>
    <? endforeach ?>
    </tbody>
  </table>
  <? $this->load->view('admin/pagination') ?>
</div>