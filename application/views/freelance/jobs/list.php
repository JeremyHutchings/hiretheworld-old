<div id="content" class="container prepend-top">
  <? // SIDEBAR ?>
  <div class="span-5">
    <? $this->load->view('includes/sidebar', $sidebar); ?>
  </div>

  <div id="page-content" class="span-18 last">
    <? $cnt = $this->auth_user->numberOfJobs('all', true); ?>
    <? if( $cnt > 0 ): ?>

    <? // PAGE HEADER ?>
    <div id="page-header">
      <? // SUBNAVIGATION ?>
      <ul id="tabs" class="buttons dark-grey">
        <li class="first <?= ($filter_tab == 'all') ? 'current' : '' ?>">
          <a href="<?= site_url('freelance/jobs/mine/all') ?>" title="All Projects">
            All Projects<? if ($cnt>0) echo ' ('.$cnt.')'; ?>
          </a>
        </li>
        <li class="<?= ($filter_tab == 'active') ? 'current' : '' ?>">
          <a href="<?= site_url('freelance/jobs/mine/active') ?>" title="Projects In Progress">
            Active Projects<? $cnt = $this->auth_user->numberOfJobs('active', true); if ($cnt>0) echo ' ('.$cnt.')'; ?>
          </a>
        </li>
        <li class="<?= ($filter_tab == 'draft') ? 'current' : '' ?>">
          <a href="<?= site_url('freelance/jobs/mine/draft') ?>" title="Draft Project Postings">
            Drafts<? $cnt = $this->auth_user->numberOfJobs('draft', true); if ($cnt>0) echo ' ('.$cnt.')'; ?>
          </a>
        </li>
        <li class="last <?= ($filter_tab == 'archive') ? 'current' : '' ?>">
          <a href="<?= site_url('freelance/jobs/mine/archive') ?>" title="Archive">
            Archive<? $cnt = $this->auth_user->numberOfJobs('archive', true); if ($cnt>0) echo ' ('.$cnt.')'; ?>
          </a>
        </li>
     </ul>

      <!-- <a class="action-tab right" href="<?= site_url('start-a-design-project') ?>" title="Start a Project">Start a Project</a> -->
    </div>

    <? // LIST CONTENT ?>
    <table class="records-list">
      <tbody>
      <? foreach($jobs as $job): $job = $jobObject->load($job) ?>
        <tr>
          <td class="job-posting">
            <div class="span-8 last">
              <? // CURRENT JOB TITLE: use a 'div' tag to keep the table CSS background colour ?>
              <div class="title <?= $job->getTypeIcon() ?>">
                <? if($this->job->is('draft') && !empty($this->job->hire_me_user_to_invite)): ?>
                  <? $link = site_url('profile/'.$this->job->hire_me_user_to_invite.'/'.$this->job->id).'#hire-me'; ?>
                <? elseif($this->job->is('draft') && $this->job->P2H1_version == 1): ?>
                  <? $link = site_url('freelance/jobs/new_job/'.$job->id.'/?step=1'); ?>
                <? elseif( $this->job->is('draft') ): ?>
                  <? $link = site_url('freelance/jobs/applicants/'.$job->id); ?>
                <? else: ?>
                  <? $link = createFreelanceJobURL($job); ?>
                <? endif ?>

                <a class="name" href="<?=$link?>"><?= $job->_html->title ?></a>
                <span class="category">
                  <?= $job->category()->_html->name ?>
                </span>
              </div>
            </div>
            <div class="span-10 last">
              <? // CURRENT JOB STATUS BAR ?>
              <span class="<?= $job->getStatusIcon() ?> icon-right status">Project is <?= $job->status() ?>
              <? if( $job->is('draft') ):  ?>
                <a href = "<?= site_url('freelance/jobs/delete/'.$job->id) ?>">[delete]</a>
              <? endif ?>
              </span>
              <table class="statusbar small">
                <thead>
                  <tr>
                    <th class="span-3"><span class="icon-bid-small">terms</span></th>
                    <th class="span-2"><span class="icon-entries-small">applicants</span></th>
                    <th class="span-6 last-child"><span class="icon-time-small">status</span></th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td><?= ($job->budget == null) ? 'Flexible' : $job->terms('short') ?></td>
                    <td><?= $job->numberOfCandidates('active') ?></td>
                    <td class = "last-child"><?= $job->lastActivity() ?></td>
                  </tr>
                </tbody>
              </table>
            </div>
            <? if( $job->numberOfAssignments() > 0 ): ?>
              <? foreach( $job->assignments() as $assignment ): ?>
              <?
                $assignment = $assignmentObject->load($assignment);
                $person = $assignment->provider();
                $badge = $person->getBadge('htw-approved');
              ?>
              <div class="contract span-16 last">
                <div class="avatar span-1">
                  <a href="<?= site_url('freelance/assignments/view/'.$assignment->id) ?>">
                    <img src="<?= $person->avatar(40) ?>" class="avatar" />
                    <? if( $badge ): ?>
                      <img src="<?= $badge->small_url(); ?>" class="badge">
                      <div class="help-content hidden"><?= $badge->_html->description ?></div>
                    <? endif ?>
                  </a>
                </div>
                <div class="contract-title span-5 last">
                  <a href="<?= site_url('freelance/assignments/view/'.$assignment->id) ?>" title="View Workroom">
                    <?= $person->_html->displayName(false) ?>
                    <? if( $assignment->application()->provider_title ): ?>
                      <?= ', '.$assignment->application()->_html->provider_title ?>
                    <? endif ?>
                  </a>
                  <br/>Paid to Date: <?= money($assignment->paidToDate($this->auth_user)) ?>
                </div>
                <div class = "span-6 last">
                  <strong>Terms: </strong><?= $assignment->terms($this->auth_user, 'full') ?><br />
                  <strong>Status: </strong><?= $assignment->application()->lastActivity() ?>
                </div>
              </div>
              <? endforeach ?>
            <? endif ?>
          </td>
        </tr>
      <? endforeach ?>
      </tbody>
    </table>

    <? else: ?>
      <? $this->load->view('users/employer-roadmap') ?>
    <? endif ?>
  </div>
</div>
