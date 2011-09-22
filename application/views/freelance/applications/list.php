<? $cnt = $this->auth_user->numberOfApplications('all'); ?>
<? if( $cnt > 0 ): ?>
<? // PAGE HEADER ?>
<div id="page-header" class="container prepend-top">
  <? // SUBNAVIGATION ?>
  <div id="subnavigation" class="container">
    <ul class="button-tabs">
      <li class="<?= ($filter_tab == 'all') ? 'current' : '' ?>">
        <a href="<?= HTW.'freelance/applications/all' ?>" title="<?= $page_subtitle ?>">
          Job Applications<? if ($cnt>0) echo ' ('.$cnt.')'; ?>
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
   </ul>
  </div>
</div>

<? // LIST CONTENT ?>
<div id="content" class="container">
  <table class="records-list span-24">
    <tbody>
    <? foreach($jobs as $job): $job = $jobObject->load($job) ?>
      <tr>
        <td class="span-11">
          <? // CURRENT APPLICATION TITLE: use a 'div' tag to keep the table CSS background colour ?>
          <div class="title <?= $job->getTypeIcon() ?>">
            <a class="name" href="<?= site_url('freelance/jobs/view/'.$job->id) ?>"><?= $job->_html->title ?></a>
            <span class="category">
              <?= $job->subcategory()->category()->_html->name ?>s&nbsp;&raquo;&nbsp;<?= $job->subcategory()->_html->name ?>
            </span> 
          </div>
        </td>
        <td class="span-13">
          <? // CURRENT APPLICATION STATUS BAR ?>
          <? $application = $job->candidate($this->auth_user); ?>
          <span class="<?= $job->getStatusIcon() ?> icon-right status"><?= $job->status('posting') ?></span>
          <table class="statusbar small">
          <thead>
            <tr>
              <th class="span-4"><span class="icon-bid-small">your bid</span></th>
              <th class="span-9"><span class="icon-time-small">status</span></th>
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
<? else: ?>
<div id="content" class="container">
  <h3 class="span-12 last">Run a createve contest and get hundreds of contractors working for you on demand, but only pay for the one finished product you love.</h3>
  <div class="span-12">
    <a href="/designtourney/projects/new" class="action medium">Start a Contest</a>
  </div>
</div>
<? endif ?>
