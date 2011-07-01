<? // TOP SECTION ?>
<? $this->load->view("users/profile-provider-info-view"); ?>
<div id="profileTop" class="span-24 append-bottom portalBlock">
<? // ACTIVITY SUMMARY ?>
  <div class="span-24 last portalContent">
    <div class="span-12">
      <div class="span-8 last header-lg">Member Since</div>
      <div class="span-4 last header-sm"><strong>&nbsp;<?= dateShort($user->registration_date) ?></strong></div>    
      <div class="span-8 last header-lg">Last Worked</div>
      <div class="span-4 last header-sm"><strong>&nbsp;<?= dateShort($user->last_active) ?></strong></div>    
      <div class="span-8 last header-lg">Contest Participated In</div>
      <div class="span-4 last header-sm"><strong>&nbsp;<?= $dt_user->numberOfTourneysParticipated() ?></strong></div>    
      <div class="span-8 last header-lg">Contests Won</div>
      <div class="span-4 last header-sm"><strong>&nbsp;<?= $dt_user->numberOfTourneysWon() ?></strong></div>
    </div>
    <div class="span-12 last">
      <div class="span-8 last header-lg">Completed Assignments</div>
      <div class="span-4 last header-sm"><strong>&nbsp;<?= $fr_user->numberOfAssignments('completed') ?></strong></div>    
      <div class="span-8 last header-lg">Active Assignments</div>
      <div class="span-4 last header-sm"><strong>&nbsp;<?= $fr_user->numberOfAssignments('in progress') ?></strong></div>    
      <div class="span-8 last header-lg">Total Earned</div>
      <div class="span-4 last header-sm"><strong>&nbsp;<?= money($user->totalEarned()) ?></strong></div>    
      <div class="span-8 last header-lg">Hours Paid</div>
      <div class="span-4 last header-sm"><strong>&nbsp;<?= $fr_user->hours() ?></strong></div>    
    </div>
  </div>
<? // FEEDBACK ?>
  <div class="span-24 last portalContent">
    <hr class="span-23" />
    <table class="span-23 last feedback">
      <tr><th>Job</th><th>Earned</th><th>Type</th><th>Feedback</th></tr>
      <? foreach( $fr_user->assignments('ended','provider') as $assignment): $assignment = $assignmentObject->load($assignment) ?>
      <? $feedbackScore = $assignment->feedbackScore('provider') ?>
      <tr>
        <td class="span-6">
          <strong><a href="<?= HTW.'freelance/jobs/view/'.$assignment->job()->id.'/' ?>" class="header-sm" title="View Job"><?= $assignment->job()->title ?></a></strong>
        </td>
        <td class="span-4">
          <strong>
          <?= money($assignment->paidToDate($user)) ?>
          <? if( $assignment->job()->isHourly() ): ?>
            &nbsp;&raquo; <?= number_format($assignment->hoursBilled(),2) ?> hours @ <?= money($user->bid('money',$user)) ?> / hour
          <? endif ?>
          </strong>
        </td>
        <td class="span-4">
          <strong><?= $assignment->job()->type() ?></strong>
        </td>
        <td class="span-10">
          <div class="span-10 last">
            <?= starRating(round($feedbackScore,0)) ?>
            <a href="#" class="feedback help"><img src="<?= HTW.'system/application/images/icon/icon-questionmark.png' ?>" /></a>
            <div class="tooltip"><?= $assignment->feedbackScoreText('provider') ?></div>
          </div>
          <div class="span-10 last">
            <?= nl2br($assignment->feedbackCommentsProvider()) ?>
          </div>
        </td>
      </tr> 
      <? endforeach ?>
    </table>
    <? // DT CONTESTS ?>
    <hr class="span-23" />
    <table class="span-23 last feedback">
      <tr><th>Contest</th><th>Type</th><th>Prize</th><th>Feedback</th></tr>
      <? foreach( $dt_user->feedback() as $entry): $projectwinnerObject->read($entry->winner_id); ?>
      <? $feedbackScore = $projectwinnerObject->feedbackScore($user) ?>
      <? if (!empty($feedbackScore)):  ?>
      <tr>
        <td class="span-6">
          <strong><a href="<?= HTW.'/designtourney/project/'.url_title($entry->project_name).'/entries/'.$entry->project_id ?>" class="header-sm" title="View Contest"><?= $entry->project_name ?></a></strong>
        </td>
        <td class="span-4">
          <strong><?= $entry->project_type ?></strong>
        </td>
        <td class="span-4">
          <strong><?= money($entry->prize_amount) ?></strong>
        </td>
        <td class="span-10">
          <div class="span-10 last">
            <?= starRating(round($feedbackScore,0)) ?>
            <a href="#" class="feedback help"><img src="<?= HTW.'system/application/images/icon/icon-questionmark.png' ?>" /></a>
            <div class="tooltip"><?= $projectwinnerObject->feedbackScoreText($user) ?></div>
          </div>
          <div class="span-10 last">
            <?= nl2br($projectwinnerObject->feedbackCommentsProvider()) ?>
          </div>
        </td>
      </tr> 
      <? endif ?>
      <? endforeach ?>
    </table>
  </div>
</div>
