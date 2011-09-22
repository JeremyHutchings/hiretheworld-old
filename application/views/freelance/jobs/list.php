<? $cnt = $this->auth_user->numberOfJobs('all', true); ?>
<? if( $cnt > 0 ): ?>
<? // PAGE HEADER ?>
<div id="page-header" class="container prepend-top">
  <? // SUBNAVIGATION ?>
  <div id="subnavigation" class="container">
    <ul class="button-tabs">
      <li class="<?= ($filter_tab == 'all') ? 'current' : '' ?>">
        <a href="<?= HTW.'freelance/jobs/all' ?>" title="All Jobs">
          All Jobs<? if ($cnt>0) echo ' ('.$cnt.')'; ?>
        </a>
      </li>
      <li class="<?= ($filter_tab == 'active') ? 'current' : '' ?>">
        <a href="<?= HTW.'freelance/jobs/active' ?>" title="Jobs In Progress">
          In Progress<? $cnt = $this->auth_user->numberOfJobs('active', true); if ($cnt>0) echo ' ('.$cnt.')'; ?>
        </a>
      </li>
      <li class="<?= ($filter_tab == 'archive') ? 'current' : '' ?>">
        <a href="<?= HTW.'freelance/jobs/archive' ?>" title="Archive">
          Archive<? $cnt = $this->auth_user->numberOfJobs('archive', true); if ($cnt>0) echo ' ('.$cnt.')'; ?>
        </a>
      </li>
   </ul>      
      <!-- <a href="<?= HTW.'freelance/jobs/create/' ?>" class="action">Post a Job</a> -->
   </div>
</div>

<? // LIST CONTENT ?>
<div id="content" class="container">
  <table class="records-list span-24">
    <tbody>
    <? foreach($jobs as $job): $job = $jobObject->load($job) ?>
      <tr>
        <td class="span-11">
          <? // CURRENT JOB TITLE: use a 'div' tag to keep the table CSS background colour ?>
          <div class="title <?= $job->getTypeIcon() ?>">
            <a class="name" href="<?= site_url('freelance/jobs/view/'.$job->id) ?>"><?= $job->_html->title ?></a>
            <span class="category">
              <?= $job->subcategory()->category()->_html->name ?>s&nbsp;&raquo;&nbsp;<?= $job->subcategory()->_html->name ?>
            </span> 
          </div>
        </td>
        <td class="span-13">
          <? // CURRENT JOB STATUS BAR ?>
          <span class="<?= $job->getStatusIcon() ?> icon-right status"><?= $job->status('posting') ?></span>
          <table class="statusbar small">
          <thead>
            <tr>
              <th class="span-3"><span class="icon-bid-small">terms</span></th>
              <th class="span-3"><span class="icon-entries-small">applicants</span></th>
              <th class="span-7"><span class="icon-time-small">status</span></th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td><?= $job->terms('short') ?></td>
              <td><?= $job->numberOfCandidates('active') ?></td>
              <td><?= $job->status() ?></td>
            </tr>
          </tbody>
          </table>

        <? if( $job->is('hired') or $job->is('ended') ): ?>
        <table>
        <tr>
          <td>
          <?
            $assignments = $job->assignments();
            foreach( $assignments as $assignment ):
              $assignment = $assignmentObject->load($assignment);
              $person = $assignment->provider();
              $badge = $person->htwApproved();
          ?>
            <div class="span-2 prepend-3 approval-profile-box">
              <a href="<?= site_url('freelance/assignments/view/'.$assignment->id) ?>">
                <img src="<?= $person->avatar() ?>" class="freelancer-avatar" width="40" height="40" />
              </a>
            <? if ($badge): ?>
              <img src="<?= $badge->small_url(); ?>" class="approval_badge" id="home_current_contracts"/>
            <? endif ?>
            </div>
            <div class="span-7 last">
              <a href="<?= site_url('freelance/assignments/view/'.$assignment->id) ?>" title="View Contract">
                <?= $person->_html->displayName() ?>
                <br/><?= $assignment->application()->_html->provider_title ?>
              </a>
              <br/>Paid to Date: <?= money($assignment->paidToDate($this->auth_user)) ?>
            </div>
            <div class="span-9">
              <strong>Terms: </strong><?= $assignment->terms($this->auth_user, 'full') ?>
            </div>
            <div class="span-3 align-right last">
              <? if( $assignment->finalPaymentIsWithheld() ): ?>
                <a class="span-3 button yellow" href="<?= site_url('freelance/assignments/feedback/'.$assignment->id) ?>">leave feedback!</a>
              <? endif ?>
            </div>
            <hr class="prepend-top" />
          <? endforeach ?>
          </td>
        </tr>
        </table>
        <? endif ?>
 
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
    <a href="<?= HTW.'freelance/jobs/create/' ?>" class="action">Post a Job</a>
  </div>
</div>
<? endif ?>
