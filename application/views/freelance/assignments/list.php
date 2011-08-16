<div class="span-24 listFilter">
  <div class="span-3">
    <a href="<?= HTW.'freelance/assignments/active' ?>" title="Active Contracts" class="<?= ($filter_tab=='active')? 'current':'' ?>">Active</a>
  </div>
  <div class="span-3">
    <a href="<?= HTW.'freelance/assignments/pending' ?>" title="Pending Contracts" class="<?= ($filter_tab=='pending')? 'current':'' ?>">Pending</a>
  </div>
  <div class="span-3">
    <a href="<?= HTW.'freelance/assignments/ended' ?>" title="Ended Contracts" class="<?= ($filter_tab=='ended')? 'current':'' ?>">Ended</a>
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
          <th class="span-4">Status</th>
          <th class="span-8">
            <? if ($user->isProvider()): ?>
            Employer
            <? else: ?>
            Contractor
            <? endif ?>
            &nbsp;/&nbsp;Job
          </th>
          <th class="span-11">Terms</th>
        </tr>
      </thead>
      <tbody>
      <? foreach($assignments as $assignment):
          $assignmentObject->load($assignment);
          $jobObject->read($assignment->job_id);
      ?>
        <? if ( $user->isProvider() and !$user->owns($jobObject) ) : ?>
          <tr>
            <td><?= $assignmentObject->id ?></td>
            <td><?= $assignmentObject->status() ?></td>
            <td>
              <? echo $assignmentObject->client()->_html->displayName(); ?><br/>
              <b><a href="<?= HTW. 'freelance/assignments/view/'.$assignment->id ?>" title="View Contract Summary"><?= $assignmentObject->job()->_html->title ?></a></b>
            </td>
            <td><?= $assignmentObject->terms($this->auth_user,'full') ?></td>
          </tr>
        <? elseif ( $user->isClient() and $user->owns($jobObject) ): ?>
          <tr>
            <td><?= $assignmentObject->id ?></td>
            <td><?= $assignmentObject->status() ?></td>
            <td>
              <? echo $assignmentObject->provider()->_html->displayName(); ?><br/>
              <b><a href="<?= HTW. 'freelance/assignments/view/'.$assignment->id ?>" title="View Contract Summary"><?= $assignmentObject->job()->_html->title ?></a></b>
            </td>
            <td><?= $assignmentObject->terms($this->auth_user,'full') ?></td>
          </tr>   
        <? endif ?>
      <? endforeach ?>
      </tbody>
    </table>
  </div>
</div>
