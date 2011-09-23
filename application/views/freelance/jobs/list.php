<div id="content" class="container">
  <? // SIDEBAR ?>
  <div class="span-5">
    <? $this->load->view('includes/sidebar', $sidebar); ?>
  </div>

  <div class="span-19 last">  
    <? $cnt = $this->auth_user->numberOfJobs('all', true); ?>
    <? if( $cnt > 0 ): ?>

    <? // PAGE HEADER ?>
    <div id="page-header">
      <? // SUBNAVIGATION ?>
      <ul id="subnavigation" class="button-tabs">
        <li class="<?= ($filter_tab == 'all') ? 'current' : '' ?>">
          <a href="<?= HTW.'freelance/jobs/mine/all' ?>" title="All Jobs">
            All Jobs<? if ($cnt>0) echo ' ('.$cnt.')'; ?>
          </a>
        </li>
        <li class="<?= ($filter_tab == 'active') ? 'current' : '' ?>">
          <a href="<?= HTW.'freelance/jobs/mine/active' ?>" title="Jobs In Progress">
            In Progress<? $cnt = $this->auth_user->numberOfJobs('active', true); if ($cnt>0) echo ' ('.$cnt.')'; ?>
          </a>
        </li>
        <li class="<?= ($filter_tab == 'archive') ? 'current' : '' ?>">
          <a href="<?= HTW.'freelance/jobs/mine/archive' ?>" title="Archive">
            Archive<? $cnt = $this->auth_user->numberOfJobs('archive', true); if ($cnt>0) echo ' ('.$cnt.')'; ?>
          </a>
        </li>
        <li class="<?= ($filter_tab == 'draft') ? 'current' : '' ?>">
          <a href="<?= HTW.'freelance/jobs/mine/draft' ?>" title="Draft Job Postings">
            Drafts<? $cnt = $this->auth_user->numberOfJobs('draft', true); if ($cnt>0) echo ' ('.$cnt.')'; ?>
          </a>
        </li>
     </ul>      
          <!-- <a href="<?= HTW.'freelance/jobs/create/' ?>" class="action">Post a Job</a> -->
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
                <a class="name" href="<?= site_url('freelance/jobs/view/'.$job->id) ?>"><?= $job->_html->title ?></a>
                <span class="category">
                  <?= $job->subcategory()->category()->_html->name ?>s&nbsp;&raquo;&nbsp;<?= $job->subcategory()->_html->name ?>
                </span> 
              </div>
            </div>
            <div class="span-11 last">
              <? // CURRENT JOB STATUS BAR ?>
              <span class="<?= $job->getStatusIcon() ?> icon-right status"><?= $job->status('posting') ?></span>
              <table class="statusbar small">
                <thead>
                  <tr>
                    <th class="span-3"><span class="icon-bid-small">terms</span></th>
                    <th class="span-2"><span class="icon-entries-small">applicants</span></th>
                    <th class="span-6"><span class="icon-time-small">status</span></th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td><?= $job->terms('short') ?></td>
                    <td><?= $job->numberOfCandidates('active') ?></td>
                    <td><?= $job->lastActivity() ?></td>
                  </tr>
                </tbody>
              </table>
            </div>
            <? if( $job->is('hired') or $job->is('ended') ): ?>
              <? foreach( $job->assignments() as $assignment ): ?>
              <?
                $assignment = $assignmentObject->load($assignment);
                $person = $assignment->provider();
                $badge = $person->htwApproved();
              ?>
              <div class="contract span-17 last">
                <div class="avatar span-1">
                  <a href="<?= site_url('freelance/assignments/view/'.$assignment->id) ?>">
                    <img src="<?= $person->avatar() ?>" class="avatar" />
                    <? if( $badge ): ?>
                      <img src="<?= $badge->small_url(); ?>" class="approval_badge" />
                    <? endif ?>
                  </a>
                </div>
                <div class="contract-title span-5 last">
                  <a href="<?= site_url('freelance/assignments/view/'.$assignment->id) ?>" title="View Contract">
                    <?= $person->_html->displayName(false) ?>
                    <? if( $assignment->application()->provider_title ): ?>
                      <?= ', '.$assignment->application()->_html->provider_title ?>
                    <? endif ?>
                  </a>
                  <br/>Paid to Date: <?= money($assignment->paidToDate($this->auth_user)) ?>
                </div>
                <div class="span-10 last">
                  <strong>Terms: </strong><?= $assignment->terms($this->auth_user, 'full') ?>
                </div>
                <? if( $assignment->finalPaymentIsWithheld() ): ?>
                  <a class="span-3 button yellow" href="<?= site_url('freelance/assignments/feedback/'.$assignment->id) ?>">leave feedback!</a>
                <? endif ?>
              </div>
              <? endforeach ?>
            <? endif ?> 
          </td>
        </tr>
      <? endforeach ?>
      </tbody>
    </table>

    <? else: ?>
    <h3 class="span-12 last">Run a createve contest and get hundreds of contractors working for you on demand, but only pay for the one finished product you love.</h3>
    <div class="span-12">
      <a href="<?= HTW.'freelance/jobs/create/' ?>" class="action">Post a Job</a>
    </div>
    <? endif ?>
  </div>
</div>