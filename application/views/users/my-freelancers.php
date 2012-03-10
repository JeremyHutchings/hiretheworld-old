<div id="content" class="container prepend-top">
  <input type="hidden" id="base_url" value="<?= base_url() ?>" />
  <input type="hidden" id="page_num" value="<?= $page_num ?>"/>
  <div id="ajax-loader" class="noprint hidden">
    <img src="<?= site_url('application/images/ajax.gif?vers=1.0', true) ?>" alt="ajax-loader" />
  </div>
  <? // SIDEBAR ?>
  <div class="span-5">
    <? $this->load->view('includes/sidebar', $sidebar); ?>
  </div>

  <div id="page-content" class="span-18 last">
    <? // PAGE HEADER ?>
    <div id="page-header">
      <h3>My Freelancers</h3><br/>
    </div>
    <?= form_dropdown('filter', $filter, $currentFilter) ?>
    <div id="my-freelancers">
      <div class="pagination right append-top prepend-bottom"><?= $this->pagination->create_links(); ?></div>
      <? // LIST CONTENT ?>
        <? foreach($users as $user): $userObject = $userObject->read($user->freelancer_id) ?>
          <div class="span-18 freelancer-panel">
            <? $badge = $userObject->htwApproved() ?>
            <? $hiredJobs = $userObject->countHiredJobs() ?>
            <? $date = new DateTime($user->last_worked) ?>
            <? $date = isset($user->last_worked) ? $date->format("F j, Y") : 'never' ?>
            <? $feedbackScore = round($userObject->feedbackScore('provider'),0) ?>
            <div class="freelancer-info">
              <a href="<?= site_url('profile/'.$userObject->user_name) ?>"><img src="<?= $userObject->avatar(60) ?>" alt="<?=$userObject->user_name ?>" class="freelancer-avatar"/></a>
              <? if( $badge ): ?>
                <img src="<?= $badge->url(); ?>" class="badge">
                <div class="help-content hidden"><?= $badge->_html->description ?></div>
              <? endif ?>
              <span class="relation-info">
                <a href="<?= site_url('profile/'.$userObject->user_name) ?>" class="freelancer-name"><?= $userObject->user_name ?></a><br/>
                <b>You and <?= $userObject->user_name ?>: </b><br/>Total Earned: <?= money($user->total_earned) ?> | Projects Completed: <?= $user->projects_completed ?> | Last Worked: <?= $date ?>
              </span>
              <a href="<?= site_url('profile/'.$userObject->user_name).'#hire-me' ?>" class="action align-right hire-button">Hire</a>
              <span class="remove-button hidden"><a href="<?= site_url('users/updateMyFreelancers/remove/'.$userObject->id) ?>">Remove <img src="<?= site_url('application/images/icon').'list-item-delete.png' ?>"/></a></span>
            </div>
            <div class ="global-info">
              <img src="<?= site_url('application/images/flags/'.$userObject->address()->country()->_uri->flag()) ?>"  title="<?= $userObject->address()->country()->_html->name ?>" />
              <?= $userObject->address()->country()->_html->name.' | Rating: <span class="'.($feedbackScore ? 'stars' : 'stars0').'">'.starRating($feedbackScore).'</span>'.' ('.number_format($userObject->rating_provider,1).')'.' | '.money($userObject->totalEarned()).' Earned | '.$hiredJobs.($hiredJobs == 1 ? ' Project' : ' Projects') ?>
              <? if($feedbackScore): ?>
                <div class="feedback-summary hidden">
                  <? foreach ($userObject->feedbackFull() as $feedback): ?>
                    <?= '<div class="span-3">'._htmltransform($feedback->name).'</div> '.starRating(round($feedback->value)).'<br/>' ?>
                  <? endforeach ?>
                </div>
              <? endif ?>
            </div>
          </div>
        <? endforeach ?>
        <div class="pagination right append-top prepend-bottom"><?= $this->pagination->create_links(); ?></div>
      </div>
  </div>
</div>