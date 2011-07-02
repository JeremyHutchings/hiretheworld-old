<? // TOP SECTION ?>
<? $this->load->view("users/profile-employer-info-view"); ?>
<div id="profileTop" class="span-24 append-bottom portalBlock">
<? // ACTIVITY SUMMARY ?>
  <div class="span-24 last portalContent">
    <div class="span-12">
      <div class="span-8 last header-lg">Member Since</div>
      <div class="span-4 last header-sm"><strong>&nbsp;<?= dateShort($user->registration_date) ?></strong></div>    
      <div class="span-8 last header-lg">Last Worked</div>
      <div class="span-4 last header-sm"><strong>&nbsp;<?= dateShort($user->last_active) ?></strong></div>    
      <div class="span-8 last header-lg">Contest Held</div>
      <div class="span-4 last header-sm"><strong>&nbsp;<?= $dt_user->numberOfTourneysStarted() ?></strong></div>    
      <div class="span-8 last header-lg">Spent</div>
      <div class="span-4 last header-sm"><strong>&nbsp;<?= money($dt_user->totalSpent()) ?></strong></div>    
    </div>
    <div class="span-12 last">
      <div class="span-8 last header-lg">Current Contracts</div>
      <div class="span-4 last header-sm"><strong>&nbsp;<?= $user->numberOfJobs('open') ?></strong></div>    
      <div class="span-8 last header-lg">Total Contracts</div>
      <div class="span-4 last header-sm"><strong>&nbsp;<?= $user->numberOfJobs() ?></strong></div>    
      <div class="span-8 last header-lg">Total Contractors</div>
      <div class="span-4 last header-sm"><strong>&nbsp;<?= $fr_user->numberOfAssignments() ?></strong></div>    
      <div class="span-8 last header-lg">Total Hours</div>
      <div class="span-4 last header-sm"><strong>&nbsp;<?= 0 ?></strong></div>    
    </div>
  </div>
<? // FEEDBACK ?>
  <div class="span-24 last portalContent">
    <hr class="span-22 prepend-1" />
    <table class="span-23 last feedback">
      <tr><th>Job</th><th>Spent</th><th>Type</th><th>Feedback</th></tr>
      <? foreach( $fr_user->assignments('ended','client') as $assignment): $assignment = $assignmentObject->load($assignment) ?>
      <? $feedbackScore = $assignment->feedbackScore('client') ?>
      <tr>
        <td class="span-6">
          <strong><a href="<?= HTW.'freelance/jobs/view/'.$assignment->job()->id.'/' ?>" class="header-sm" title="View Job"><?= $assignment->job()->title ?></a></strong>
        </td>
        <td class="span-3">
          <strong>
          <?= money($assignment->paidToDate($user)) ?>
          <? if( $assignment->job()->isHourly() ): ?>
						&nbsp;&raquo; <?= number_format($assignment->hoursBilled(),2) ?> hours @ <?= money($user->bid('money',$user)) ?> / hour
          <? endif ?>
          </strong>
        </td>
        <td class="span-3">
          <strong><?= $assignment->job()->type() ?></strong>
        </td>
        <td class="span-10">
          <div class="span-10 last">
            <?= starRating(round($feedbackScore,0)) ?>
            <a href="#" class="feedback help"><img src="<?= HTW.'system/application/images/icon/icon-questionmark.png' ?>" /></a>
            <div class="tooltip">
              <?= $assignment->feedbackScoreText('client') ?>
            </div>
          </div>
        </td>
      </tr> 
      <? endforeach ?>
    </table>
    <? // DT CONTESTS ?>
    <hr class="span-23" />
    <table class="span-23 last feedback">
      <tr><th>Contest</th><th>Type</th><th>Prizes Total</th><th>Feedback</th></tr>
      <? foreach( $dt_user->projects('Complete') as $project): $projectObject->read($project->id); ?>
      <? $feedbackScore = $projectObject->feedbackScore('client') ?>
      <? if (!empty($feedbackScore)):  ?>
      <tr>
        <td class="span-6">
          <strong><a href="<?= HTW.'/designtourney/project/'.url_title($project->name).'/entries/'.$project->id ?>" class="header-sm" title="View Contest"><?= $project->name ?></a></strong>
        </td>
        <td class="span-4">
          <strong><?= $projectObject->projectType()->name ?></strong>
        </td>
        <td class="span-4">
          <strong><?= money($projectObject->combinedPrizeAmounts()) ?></strong>
        </td>
        <td class="span-10">
          <div class="span-10 last">
            <?= starRating(round($feedbackScore,0)) ?>
            <a href="#" class="feedback help"><img src="<?= HTW.'system/application/images/icon/icon-questionmark.png' ?>" /></a>
            <div class="tooltip"><?= $projectObject->feedbackScoreText('client') ?></div>
          </div>
        </td>
      </tr> 
      <? endif ?>
      <? endforeach ?>
    </table>
  </div>
</div>
