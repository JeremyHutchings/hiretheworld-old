<table class="span-24">
  <thead>
    <tr>
      <th class="first">Id</th>
      <th>Job</th>
      <th>Job Status</th>
      <th>Payment Type</th>
      <th>Posted By</th>
      <th>Listed In</th>
      <th>Applicants</th>
      <th>Start Date</th>
      <th>Last Active</th>
    </tr>
  </thead>
  <tbody>
  <? foreach( $jobs as $job ): $job = $jobObject->load($job) ?>
    <tr>
    <td class="first"><?= $job->_html->id ?></td>
    <td><?= $job->_html->title ?><br />
      <a href="<?= HTW.'/freelance/jobs/view/'.$job->id ?>">view</a> |
      <? if ($job->deleted): ?>
      <a href="<?= HTW.'/freelance/jobs/adminRestore/'.$job->id ?>" class="delete">restore</a></td>
      <? else: ?>
      <? if ($job->approved == 0): ?>
      <a href="<?= HTW.'freelance/jobs/adminApprove/'.$job->id?>">approve</a> | 
      <? endif ?>
      <a href="<?= HTW.'/freelance/jobs/adminDelete/'.$job->id ?>" class="delete">delete</a></td>
      <? endif ?>
    <td>
      <? if ($job->isPrivate()) echo 'Private'; else echo 'Public'; ?><br />
      <? if ($job->deleted): ?><strong class="red">[deleted]</strong><br /><? endif ?>
      <?= $job->status() ?>
      <? if ($job->status() == 'Interviewing')
        {
          $plural = ' Candidate';
          if ($job->numberOfInterviews() > 1) $plural = ' Candidates';
          echo $job->numberOfInterviews().$plural;
        }
      ?>
    <td><?= $job->type() ?><br />
      <? if ($job->type() == 'Fixed Budget')
      {
        echo '( '.money($job->budget).' )';
      }
      ?>
    </td>
    <td><?= $job->owner()->_html->first_name.' '.$job->owner()->_html->last_name.' ( '.$job->owner()->_html->user_name.' )' ?><br />
        <?= $job->owner()->_html->email_address ?><br />
        <?= $job->owner()->address()->phone_number ?><br />
    [<a href="<?= HTW.'admin/loginAs/'.$job->owner_id.'/' ?>" target="_blank">login as user</a>]</td>
    
    <td><?= $job->subcategory()->category()->_html->name ?><br /> &raquo; <?= $job->subcategory()->_html->name ?></td>
    
    <td><a href="<?= HTW.'freelance/jobs/view/'.$job->id ?>" title="View Applicants"><?= $job->numberOfCandidates() ?></a></td>

    <td><? if ($job->publish_date) echo format($job->publish_date); ?></td>
    <td><? if ($job->owner()->_html->last_active) echo format($job->owner()->_html->last_active) ?></td>
    </tr>
  <? endforeach ?>
  </tbody>
</table>