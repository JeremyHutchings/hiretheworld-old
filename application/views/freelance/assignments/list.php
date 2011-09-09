<? // THE POST A JOB BUTTON ON THE TOP ?>
<div class="span-24">
  <div class="prepend-21 span-3 right last">
    <a href="<?= HTW.'freelance/jobs/create/' ?>" class="action">Post a Job</a>
  </div>
</div>

<div class="portalBlock span-24 prepend-top">
  <div class="portalHeader span-24">
    <h3><?= $page_description ?></h3>
  </div>
  <div class="portalContent span-24">
    <table class="span-23 last">
      <thead>
        <tr>
          <th class="span-1">ID</th>
          <th class="span-8">
            <? if ($user->isProvider()): ?>
            Employer
            <? else: ?>
            Contractor
            <? endif ?>
            &nbsp;/&nbsp;Job
          </th>
          <th class="span-4">Status</th>
          <th class="span-11">Terms</th>
        </tr>
      </thead>
      <tbody>
      <? foreach($assignments as $assignment):
          $assignmentObject->load($assignment);
          $jobObject->read($assignment->job_id);
      ?>
        <tr>
          <td><?= $assignmentObject->id ?></td>
          <td>
          <? if ( $user->isProvider() and !$user->owns($jobObject) ) : ?>
          <?  echo $assignmentObject->client()->_html->displayName(); ?>
          <? elseif ( $user->isClient() and $user->owns($jobObject) ): ?>
          <?  echo $assignmentObject->provider()->_html->displayName(); ?>
          <? endif ?>
            <br/><b><a href="<?= HTW. 'freelance/assignments/view/'.$assignment->id ?>" title="View Contract Summary"><?= $jobObject->_html->title ?></a></b>
          </td>
          <td><?= $assignmentObject->status() ?></td>
          <td><?= $assignmentObject->terms($this->auth_user,'full') ?></td>
        </tr>
      <? endforeach ?>
      </tbody>
    </table>
  </div>
</div>
