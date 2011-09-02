<? // THE POST A JOB BUTTON ON THE TOP ?>
<div class="span-24">
  <div class="prepend-21 span-3 right last">
    <a href="<?= HTW.'freelance/jobs/create/' ?>" class="action">Post a Job</a>
  </div>
</div>

<? // JOB POSTINGS ?>
<div class="portalBlock span-24 prepend-top">
  <div class="portalHeader span-24">
    <h3><?= $page_subtitle ?></h3>
  </div>
  <div class="portalContent span-24">
    <table class="span-23 last">
      <thead><tr><th>Title</th><th>Status</th><th>Applicants</th><th>Terms</th><th>Visibility</th></tr></thead>
      <tbody>
      <? foreach($jobs as $job): $job = $jobObject->load($job); ?>
        <tr>
          <td><a href="<?= HTW.'freelance/jobs/view/'.$job->id ?>" title="view candidates"><?= $job->_html->title ?></a></td>
          <td><?= $job->status() ?></td>
          <td><a href="<?= HTW.'freelance/jobs/view/'.$job->id.'#applicants' ?>" title="view candidates"><?= $job->numberOfCandidates() ?></a></td>
          <td><?= $job->terms() ?></td>
          <td><?= $job->visibility() ?></td>
        </tr>
        <? if( $job->is('hired') or $job->is('ended') ): ?>
        <tr>
          <td colspan=5>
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
        <? endif ?>
      <? endforeach ?>
      </tbody>
    </table>
  </div>
</div>
