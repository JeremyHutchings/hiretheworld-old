<div id="page-header" class="container prepend-top">
  <? // SUBNAVIGATION ?>
  <div id="subnavigation" class="container">
    <ul class="button-tabs">
      <li class="<?= ($filter_tab == 'all') ? 'current' : '' ?>">
        <a href="<?= HTW.'freelance/applications/all' ?>" title="<?= $page_subtitle ?>">
          Job Applications<? $cnt = $this->auth_user->numberOfApplications('all'); if ($cnt>0) echo ' ('.$cnt.')'; ?>
        </a>
      </li>
      <li class="<?= ($filter_tab == 'active') ? 'current' : '' ?>">
        <a href="<?= HTW.'freelance/applications/active' ?>" title="<?= $page_subtitle ?>">
          Open<? $cnt = $this->auth_user->numberOfApplications('active'); if ($cnt>0) echo ' ('.$cnt.')'; ?>
        </a>
      </li>
      <li class="<?= ($filter_tab == 'archive') ? 'current' : '' ?>">
        <a href="<?= HTW.'freelance/applications/archive' ?>" title="<?= $page_subtitle ?>">
          Closed<? $cnt = $this->auth_user->numberOfApplications('archive'); if ($cnt>0) echo ' ('.$cnt.')'; ?>
        </a>
      </li>
      <li class="<?= ($filter_tab == 'invited') ? 'current' : '' ?>">
        <a href="<?= HTW.'freelance/applications/invited' ?>" title="<?= $page_subtitle ?>">
          Invitations<? $cnt = $this->auth_user->numberOfApplications('invited'); if ($cnt>0) echo ' ('.$cnt.')'; ?>
        </a>
      </li>
    </ul>
  </div>
</div>

<? // LIST CONTENT ?>
<div id="content" class="container">
  <table class="records-list span-24">
    <tbody>
    <? foreach($applications as $application): $application = $applicationObject->load($application) ?>
      <tr>
        <td class="span-11">
          <? // CURRENT APPLICATION TITLE ?>
          <a href="<?= site_url('freelance/jobs/view/'.$application->job_id) ?>" class="title" title="View Application">
            <?= _htmltransform($application->job()->title) ?>
          </a>
        </td>
        <td class="span-13">
          <? // CURRENT APPLICATION STATUS BAR ?>
          <table class="statusbar small">
          <thead>
            <tr>
              <th class="span-4"><span class="icon-bid-small">your bid</span></th>
              <th class="span-9">
                <span class="icon-time-small">status</span>
                <?
                  if( $application->job()->visibility() == 'Public' or $application->job()->visibility() == 'Invite Only' )
                    $statusClass = 'icon-status-green';
                  else
                    $statusClass = 'icon-status-red icon-right';
                ?>
                <span class="<?= $statusClass ?> icon-right"><?= $application->job()->visibility() ?></span>
              </th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td><?= $application->bidDescription('short') ?></td>
              <td><?= $application->status() ?></td>
            </tr>
          </tbody>
          </table>
        </td>
      </tr>
    <? endforeach ?>
    </tbody>
  </table>
</div>
