<div id="page-header" class="container prepend-top">
  <? // SUBNAVIGATION ?>
  <div id="subnavigation" class="container">
    <ul class="button-tabs">
      <li class="<?= ($filter_tab == 'all') ? 'current' : '' ?>">
        <a href="<?= HTW.'freelance/applications/all' ?>" title="All Applications">
          Job Applications<? $cnt = $this->auth_user->numberOfApplications('all'); if ($cnt>0) echo ' ('.$cnt.')'; ?>
        </a>
      </li>
      <li class="<?= ($filter_tab == 'active') ? 'current' : '' ?>">
        <a href="<?= HTW.'freelance/applications/interviewing' ?>" title="Active Applications">
          Open<? $cnt = $this->auth_user->numberOfApplications('active'); if ($cnt>0) echo ' ('.$cnt.')'; ?>
        </a>
      </li>
      <li class="<?= ($filter_tab == 'archive') ? 'current' : '' ?>">
        <a href="<?= HTW.'freelance/applications/archive' ?>" title="Closed Applications">
          Closed<? $cnt = $this->auth_user->numberOfApplications('archive'); if ($cnt>0) echo ' ('.$cnt.')'; ?>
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
        <td><a href="<?= site_url('freelance/jobs/view/'.$application->job_id) ?>" title="View Application"><?= _htmltransform($application->job()->title) ?></a></td>
        <td>
          <table>
            <thead>
              <tr>
                <th>
                  <img src="http://localhost/application/images/browse-icons-prize.png"> prize
                </th>
                <th>
                  <img src="http://localhost/application/images/browse-icons-entries.png"> entries
                </th>
                <th>
                  <img src="http://localhost/application/images/browse-icons-time.png"> time remaining
                </th>
                <th class="last">last rated</th>
              </tr>
            </thead>
            
            <tbody>
              <tr>
                <td>$500</td>
                <td>124</td>
                <td>5d 4h 23m</td>
                <td class="last">3h 51m</td>
              </tr>
            </tbody>
          </table>
          <?= $application->status() ?>
          <?= $application->bidDescription() ?>
        </td>
      </tr>
    <? endforeach ?>
    </tbody>
  </table>
</div>
