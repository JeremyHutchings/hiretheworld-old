<div id="content" class="container prepend-top">
  <input type="hidden" id="base_url" value="<?= base_url() ?>" />
  <input type="hidden" id="page_num" value="<?= $page_num ?>"/>
  <input type="hidden" id="tab" value="<?= $tab ?>"/>
  <? // SIDEBAR ?>
  <div class="span-5">
    <? $this->load->view('includes/sidebar', $sidebar); ?>
  </div>

  <div id="page-content" class="span-18 last">
    <? // PAGE HEADER ?>
    <? if(!$deleted && $usersCount == 0): ?>
      <? $myFreelancers = true ?>
      <? $this->load->view('users/employer-roadmap') ?>
    <? else: ?>
    <div class ="span-18">
      <ul id="tabs" class="buttons dark-grey">
        <li class="first<?=($deleted ? '' : ' current') ?>">
          <a href="<?= site_url('users/myFreelancers/all/name') ?>" title="My Freelancers">
            My Freelancers (<?=$usersCount ?>)
          </a>
        </li>
        <li class="last<?=($deleted ? ' current' : '') ?>">
          <a href="<?= site_url('users/myFreelancers/deleted/name') ?>" title="Deleted">
            Deleted (<?=$deletedUsersCount ?>)
          </a>
        </li>
     </ul>
   </div>
   <div class ="span-18">
    <br/>
    <? if($deletedUsersCount > 0 || !$deleted): ?>
      <?= form_label('Sort By:','filter') ?>
      <?= form_dropdown('filter', $filter, $currentFilter, 'id = "filter"')?>
    <? endif ?>
  </div>
    <div id="my-freelancers">
      <? if($deleted && $deletedUsersCount == 0): ?>
        <hr class="space"/>
        <h2>You have no deleted freelancers</h2><br/>
            When you delete a freelancer from your My Freelancers list they will be kept here so you can always re-add them or keep track of who you worked with.
      <? else: ?>
      <div class="pagination right append-top prepend-bottom">
        <?= $this->pagination->create_links(); ?>
      </div>

      <? // LIST CONTENT ?>
      <? foreach($users as $user): $frUserObject = $frUserObject->read($user->freelancer_id); $dtUserObject = $dtUserObject->read($user->freelancer_id)  ?>
        <div class="span-18 last freelancer-panel">
          <? $badge = $frUserObject->getBadge('htw-approved') ?>
          <? $hiredJobs = $frUserObject->numberOfAssignments('completed') ?>
          <? $contestsWon = $dtUserObject->countTourneysWon() ?>
          <? $feedbackScore = round($frUserObject->feedbackScore('provider'),0) ?>
          <div class="freelancer-info span-18 last">
            <a href="<?= site_url('profile/'.$frUserObject->user_name) ?>" class="freelancer-avatar">
              <img src="<?= $frUserObject->avatar(60) ?>" alt="<?=$frUserObject->user_name ?>" class="freelancer-avatar"/>
            </a>
            <? if( $badge ): ?>
              <img src="<?= $badge->url(); ?>" class="badge">
              <div class="help-content hidden"><?= $badge->_html->description ?></div>
            <? endif ?>
            <div class="relation-info span-14 last">
              <img src="<?= site_url('application/images/flags/'.$frUserObject->address()->country()->_uri->flag()) ?>"  title="<?= $frUserObject->address()->country()->_html->name ?>" />
              <a href="<?= site_url('profile/'.$frUserObject->user_name) ?>" class="freelancer-name"><?= $frUserObject->user_name ?></a>
              <span class="<?=($feedbackScore ? 'stars' : 'stars0') ?>"><?=starRating($feedbackScore) ?>(<?=number_format($frUserObject->rating_provider,1) ?>)</span>
              <? if($feedbackScore): ?>
                <div class="feedback-summary hidden">
                  <? $feedbackFull = $frUserObject->feedbackFull() ?>
                  <? foreach ($feedbackFull as $feedback): ?>
                    <?= '<div class="span-3">'._htmltransform($feedback->name).'</div> '.starRating(round($feedback->value)).'<br/>' ?>
                  <? endforeach ?>
                </div>
              <? endif ?>
              <br/><b>Work Completed:</b><br/>
              <b>&nbsp;For You: </b> Total Earned: <div class="money-display"><?= money((isset($user->total_earned) ? $user->total_earned : 0))  ?></div> | Projects Completed: <div class="number-display"><?= $user->projects_completed ?></div> | Contests Won: <div class="number-display"><?= $user->contests_won ?></div>
            </div>
            <div class="hire-button">
            <? if($user->active_projects): ?>
              <div class="working">
                Currently Working
              </div>
              <a href="<?= site_url('profile/'.$frUserObject->user_name).'#hire-me' ?>" class="hire-another">Hire for another project?</a>
            <? else: ?>
                <a href="<?= site_url('profile/'.$frUserObject->user_name).'#hire-me' ?>" class="action align-right">Hire</a>
            <? endif ?>
            </div>
            <span class="add-remove-button hidden">
            <? if($deleted): ?>
              <a href="<?= site_url('users/updateMyFreelancers/add/'.$frUserObject->id.'/'.$tab.'/'.$currentFilter) ?>" class="icon-attachment icon-right">Add</a>
            <? else: ?>
              <a href="<?= site_url('users/updateMyFreelancers/remove/'.$frUserObject->id.'/'.$tab.'/'.$currentFilter) ?>" class="icon-delete-small icon-right">Remove</a>
            <? endif ?>
            </span>
          </div>
          <div class ="global-info span-18 last">
            <b>&nbsp;All HiretheWorld: </b>Total Earned: <div class="money-display"><?=money($frUserObject->totalEarned()) ?></div> | Projects Completed: <div class="number-display"><?=$hiredJobs ?></div> | Contests Won: <div class="number-display"><?=$contestsWon ?></div>
          </div>
        </div>
      <? endforeach ?>
      <div class="pagination right append-top prepend-bottom"><?= $this->pagination->create_links(); ?></div>
    <? endif ?>
    </div>
  <? endif ?>
  </div>
</div>