<? // SUBNAVIGATION ?>
<div id="subnavigation" class="container prepend-top">
  <ul class="button-tabs">
    <li class="<?= ($filter_tab == 'all') ? 'current' : '' ?>">
      <a href="<?= HTW.'freelance/applications/all' ?>" title="All applications">
        Job Applications<? $cnt = $this->auth_user->numberOfApplications('all'); if ($cnt>0) echo ' ('.$cnt.')'; ?>
      </a>
    </li>
    <li class="<?= ($filter_tab == 'active') ? 'current' : '' ?>">
      <a href="<?= HTW.'freelance/applications/interviewing' ?>" title="Active applications">
        Open<? $cnt = $this->auth_user->numberOfApplications('active'); if ($cnt>0) echo ' ('.$cnt.')'; ?>
      </a>
    </li>
    <li class="<?= ($filter_tab == 'archive') ? 'current' : '' ?>">
      <a href="<?= HTW.'freelance/applications/archive' ?>" title="Closed applications">
        Closed<? $cnt = $this->auth_user->numberOfApplications('archive'); if ($cnt>0) echo ' ('.$cnt.')'; ?>
      </a>
    </li>
  </ul>
</div>

<? // LIST CONTENT ?>
<div id="content" class="container prepend-top">
  <table class="records-list span-24">
    <tbody>
    <? foreach($applications as $application): $application = $applicationObject->load($application) ?>
      <tr>
        <td><a href="<?= HTW.'freelance/jobs/view/'.$application->job_id ?>" title="View Posting"><?= _htmltransform($application->job()->title) ?></a></td>
        <td><?= $application->status() ?></td>
        <td><?= $application->bidDescription() ?></td>
      </tr>
    <? endforeach ?>
    </tbody>
  </table>
</div>
