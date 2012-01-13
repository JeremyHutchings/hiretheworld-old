<div id="content" class="container prepend-top">
  <? // SIDEBAR ?>
  <div class="span-5">
    <? $this->load->view('includes/sidebar', $sidebar); ?>
  </div>

  <div id="page-content" class="span-18 last">
    <? $cnt = $this->auth_user->numberOfJobsApplied('all'); ?>
    <? if( $cnt > 0 ): ?>

    <? // PAGE HEADER ?>
    <div id="page-header">
      <? // SUBNAVIGATION ?>
      <ul id="tabs" class="buttons dark-grey">
        <li class="first <?= ($filter_tab == 'hired') ? 'current' : '' ?>">
          <a href="<?= site_url('freelance/applications/mine/hired') ?>" title="Work In Progress">
            My Work<? $cnt = $this->auth_user->numberOfJobsApplied('hired'); if ($cnt>0) echo ' ('.$cnt.')'; ?>
          </a>
        </li>
        <li class="<?= ($filter_tab == 'open') ? 'current' : '' ?>">
          <a href="<?= site_url('freelance/applications/mine/open') ?>" title="Job Applications">
            Job Applications<? $cnt = $this->auth_user->numberOfJobsApplied('open'); if ($cnt>0) echo ' ('.$cnt.')'; ?>
          </a>
        </li>
        <li class="last <?= ($filter_tab == 'archive') ? 'current' : '' ?>">
          <a href="<?= site_url('freelance/applications/mine/archive') ?>" title="Archived Jobs and Job Applications">
            Archive<? $cnt = $this->auth_user->numberOfJobsApplied('archive'); if ($cnt>0) echo ' ('.$cnt.')'; ?>
          </a>
        </li>
      </ul>

      <a class="action-tab right" href="<?= site_url('/browse/Freelance-Jobs:(FREELANCE)/') ?>" title="Browse Jobs">Browse Jobs</a>
    </div>

    <? // LIST CONTENT ?>
    <table class="records-list">
      <tbody>
      <? foreach($jobs as $job): ?>
      <? $job = $jobObject->load($job); ?>
      <? $application = $job->candidate($this->auth_user); ?>
        <tr>
          <td class="span-8">
            <? // CURRENT APPLICATION TITLE: use a 'div' tag to keep the table CSS background colour ?>
            <div class="title <?= $job->getTypeIcon() ?>">
              <? if( $application->is('hired') or $application->is('finalized') ): ?>
                <a class="name" href="<?= site_url('freelance/assignments/view/'.$application->assignment()->id) ?>"><?= $job->_html->title ?></a>
              <? else: ?>
                <a class="name" href="<?= site_url('freelance/applications/view/'.$job->id) ?>"><?= $job->_html->title ?></a>
              <? endif ?>
              <span class="category">
                <?= $job->subcategory()->category()->_html->name ?>s&nbsp;&raquo;&nbsp;<?= $job->subcategory()->_html->name ?>
              </span>
            </div>
          </td>
          <td class="span-10">
            <? // CURRENT APPLICATION STATUS BAR ?>
            <span class="<?= $job->getStatusIcon() ?> icon-right status">Job Posting is <?= $job->status() ?></span>
            <table class="statusbar small">
            <thead>
              <tr>
                <th class="span-4"><span class="icon-bid-small">your bid</span></th>
                <th class="span-9 last-child"><span class="icon-time-small">status</span></th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td><?= $application->bid('short') ?></td>
                <td class = "last-child"><?= $application->lastActivity() ?></td>
              </tr>
              <tr>
                <td class = "action-td last-child"> </td>
                <td class = "action-td last-child">
                  <? if( $application->is('pending') ): ?>
                    <a class="action yellow tiny" href="<?= site_url('freelance/jobs/view/'.$job->id) ?>">accept offer!</a>
                  <? elseif($application->is('finalized') ): ?>
                    <a class="action yellow tiny" href="<?= site_url('freelance/assignments/feedback/'.$application->assignment()->id) ?>">provide feedback!</a>
                  <? elseif( $application->is('invited') and $application->job()->is('open') ): ?>
                    <a class="action yellow tiny" href="<?= site_url('freelance/applications/create/'.$job->id) ?>">accept</a>
                    <a class="action yellow tiny" href="<?= site_url('freelance/applications/withdraw/'.$job->id) ?>">decline</a>
                  <? endif ?>
                </td>
              </tr>
            </tbody>
            </table>
          </td>
        </tr>
      <? endforeach ?>
      </tbody>
    </table>

    <? else: ?>
    <? $this->load->view('users/freelancer-roadmap') ?>
    <? endif ?>
  </div>
</div>
