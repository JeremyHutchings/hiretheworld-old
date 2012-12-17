<div id="content" class="container prepend-top">
  <input type="hidden" id="page_num" value="<?= $page_num ?>"/>
  <input type="hidden" id="tab" value="<?= $tab ?>"/>
  <? // SIDEBAR ?>
  <div class="span-5">
    <? $this->load->view('includes/sidebar', $sidebar); ?>
  </div>

  <div id="page-content" class="span-18 last">
    <? // PAGE HEADER ?>
    <? if ((!$deleted) && (($usersCount + $deletedUsersCount) == 0)): ?>
      <? $myFreelancers = true ?>
      <? $this->load->view('users/employer-roadmap') ?>
    <? else: ?>
    <div class ="span-18">
      <ul id="tabs" class="buttons dark-grey">
        <li class="first<?=($deleted ? '' : ' current') ?>">
          <a href="<?= site_url('users/myFreelancers/all/name') ?>" title="My Freelancers">
            My Design Team (<?=$usersCount ?>)
          </a>
        </li>
        <li class="last<?=($deleted ? ' current' : '') ?>">
          <a href="<?= site_url('users/myFreelancers/deleted/name') ?>" title="Removed">
            Removed (<?=$deletedUsersCount ?>)
          </a>
        </li>
     </ul>
    </div>
    <div class ="span-16 prepend-top">
    <? if (($deleted && ($deletedUsersCount > 0)) || ((!$deleted) && ($usersCount > 0))): ?>
      <?= form_label('Sort By:','filter') ?>
      <?= form_dropdown('filter', $filter, $currentFilter, 'id = "filter"')?>
    <? endif ?>
    </div>
    <div class="span-2 prepend-top pagination right last">
      <?= $this->pagination->create_links(); ?>
    </div>
    <div id="my-freelancers">
      <? if ((!$deleted) && ($usersCount == 0)): ?>
        <? $this->load->view('users/employer-roadmap') ?>
      <? elseif ($deleted && ($deletedUsersCount == 0)): ?>
        <hr class="space"/>
        <h2>You have no removed designers</h2><br/>
            When you remove a designer from your My Design Team list they will be kept here so you can always re-add them or keep track of who you worked with.
      <? else: ?>

      <? // LIST CONTENT ?>
      <? foreach($users as $user): $frUserObject = $frUserObject->read($user->freelancer_id); $dtUserObject = $dtUserObject->read($user->freelancer_id)  ?>
        <div class="span-18 last frame bg-dark-grey prepend-top">
          <? $badge = $frUserObject->getBadge('htw-approved') ?>
          <? $hiredJobs = $frUserObject->numberOfAssignments('completed') ?>
          <? $contestsWon = $dtUserObject->countTourneysWon() ?>
          <? $rawFeedbackScore = $frUserObject->feedbackScore('provider') ?>
          <? $feedbackScore = round($rawFeedbackScore, 0) ?>
          <div class="freelancer-info span-18 last">
            <div class="freelancer-avatar span-2">
              <a href="<?= profileLink($frUserObject) ?>">
                <img src="<?= $frUserObject->avatar(60) ?>" alt="<?=$frUserObject->user_name ?>" class="freelancer-avatar"/>
              </a>
              <? if( $badge ): ?>
                <img src="<?= $badge->url(); ?>" class="badge">
                <div class="help-content hidden"><?= $badge->_html->description ?></div>
              <? endif ?>
            </div>
            <div class="span-11 last freelancer-name-container">
              <img src="<?= site_url('application/images/flags/'.$frUserObject->address()->country()->_uri->flag()) ?>"  title="<?= $frUserObject->address()->country()->_html->name ?>" />
              <a href="<?= profileLink($frUserObject) ?>" class="freelancer-name"><?= $frUserObject->_html->displayName(false) ?></a>
              <span class="<?=($feedbackScore ? 'stars' : 'stars0') ?>"><?=starRating($feedbackScore) ?>(<?=number_format($rawFeedbackScore, 1) ?>)</span>
              <? if($feedbackScore): ?>
                <div class="feedback-summary hidden">
                  <? $feedbackFull = $frUserObject->feedbackFull() ?>
                  <? foreach ($feedbackFull as $feedback): ?>
                    <?= '<div class="span-3">'._htmltransform($feedback->name).'</div> '.starRating(round($feedback->value)).'<br/>' ?>
                  <? endforeach ?>
                </div>
              <? endif ?>
              <br/><b>Work Completed:</b>
            </div>

            <div class="span-5 last right hire-button align-right">
            <? if($user->active_projects): ?>
              <strong class="working">Currently Working</strong>
              <a href="<?= site_url('freelance/jobs/hire/' . $frUserObject->user_name) ?>" class="right hire-another">Hire for another project?</a>
            <? else: ?>
              <a href="<?= site_url('freelance/jobs/hire/' . $frUserObject->user_name) ?>" class="action align-right">Hire</a>
            <? endif ?>
            </div>

            <div class="span-14 last">
              <b>For You: </b> Total Earned: <span class="money-display"><?= money((isset($user->total_earned) ? $user->total_earned : 0))  ?></span> | Projects Paid: <span class="number-display"><?= $user->projects_completed ?></span> | Contests Won: <span class="number-display"><?= $user->contests_won ?></span>
            </div>

            <div class="span-2 last add-remove-button right align-right">
              <? if($deleted): ?>
                <a href="<?= site_url('users/updateMyFreelancers/add/'.$frUserObject->id.'/'.$tab.'/'.$currentFilter) ?>" class="icon-attachment icon-right">Add</a>
              <? else: ?>
                <a href="<?= site_url('users/updateMyFreelancers/remove/'.$frUserObject->id.'/'.$tab.'/'.$currentFilter) ?>" class="icon-delete-small icon-right">Remove</a>
              <? endif ?>
            </div>
          </div>
          <div class ="global-info span-17">
            <b>&nbsp;All HiretheWorld: </b>Total Earned: <span class="money-display"><?=money($user->htw_total_earned) ?></span> | Projects Paid: <span class="number-display"><?= $user->htw_projects_completed ?></span> | Contests Won: <span class="number-display"><?= $user->htw_contests_won ?></span>
          </div>
        </div>
      <? endforeach ?>
      <div class="pagination right prepend-top"><?= $this->pagination->create_links(); ?></div>
    <? endif ?>
    </div>
  <? endif ?>
  </div>
</div>