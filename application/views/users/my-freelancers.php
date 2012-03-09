<div id="content" class="container prepend-top">
  <? // SIDEBAR ?>
  <div class="span-5">
    <? $this->load->view('includes/sidebar', $sidebar); ?>
  </div>

  <div id="page-content" class="span-18 last">
    <? // PAGE HEADER ?>
    <div id="page-header">
      <? // SUBNAVIGATION ?>
      <ul id="tabs" class="buttons dark-grey">
        <li class="first <?= ($filter_tab == 'all') ? 'current' : '' ?>">
          <a href="<?= site_url('users/myFreelancers/all') ?>" title="All Freelancers">
            My Freelancers<? if ($allCount>0) echo ' ('.$allCount.')'; ?>
          </a>
        </li>
        <li class="<?= ($filter_tab == 'active' ? 'current' : '' ).' '.($favoriteCount>0 ? '' : 'last' )?>">
          <a href="<?= site_url('users/myFreelancers/active') ?>" title="Active Freelancers">
            Active <? if ($activeCount>0) echo ' ('.$activeCount.')'; ?>
          </a>
        </li>
        <? if ($favoriteCount>0): ?>
        <li class="last <?= ($filter_tab == 'favorite') ? 'current' : '' ?>">
          <a href="<?= site_url('users/myFreelancers/favorite') ?>" title="Favorite Freelancers">
            My Favorites <?= ' ('.$favoriteCount.')'; ?>
          </a>
        </li>
      <? endif ?>
     </ul>
    </div>
    <div class="pagination right append-top prepend-bottom"><?= $this->pagination->create_links(); ?></div>
    <? // LIST CONTENT ?>
      <? foreach($users as $value): $user = $userObject->read($value->freelancer_id) ?>
        <div class="span-18 freelancer-panel">
          <? $badge = $user->htwApproved() ?>
          <? $hiredJobs = $user->countHiredJobs() ?>
          <? $employerJobs = $user->countHiredJobs(true, $this->auth_user->id) ?>
          <? $date = new DateTime($value->last_worked) ?>
          <? $date = isset($value->last_worked) ? $date->format("F j, Y") : 'never' ?>
          <? $feedbackScore = round($user->feedbackScore('provider'),0) ?>
          <div class="freelancer-info">
            <a href="<?= site_url('profile/'.$user->user_name) ?>"><img src="<?= $user->avatar(60) ?>" alt="<?=$user->user_name ?>" class="freelancer-avatar"/></a>
            <? if( $badge ): ?>
              <img src="<?= $badge->url(); ?>" class="badge">
              <div class="help-content hidden"><?= $badge->_html->description ?></div>
            <? endif ?>
            <span class="relation-info">
              <a href="<?= site_url('profile/'.$user->user_name) ?>" class="freelancer-name"><?= $user->user_name ?></a><br/>
              <b>You and <?= $user->user_name ?>: </b>Total Earned: <?= money($value->total_earned) ?> | Projects Completed: <?= $value->projects_completed ?> | Last Worked: <?= $date ?>
            </span>
            <a href="<?= site_url('profile/'.$user->user_name).'#hire-me' ?>" class="action align-right hire-button">Hire</a>
            <span class="remove-button hidden"><a href="<?= site_url('users/updateMyFreelancers/remove/'.$user->id) ?>">Remove <img src="<?= site_url('application/images/icon').'list-item-delete.png' ?>"/></a></span>
          </div>
          <div class ="global-info">
            <img src="<?= site_url('application/images/flags/'.$user->address()->country()->_uri->flag()) ?>"  title="<?= $user->address()->country()->_html->name ?>" />
            <?= $user->address()->country()->_html->name.' | Rating: <span class="'.($feedbackScore ? 'stars' : 'stars0').'">'.starRating($feedbackScore).'</span>'.' ('.number_format($user->rating_provider,1).')'.' | '.money($user->totalEarned()).' Earned | '.$hiredJobs.($hiredJobs == 1 ? ' job' : ' jobs') ?>
            <? if($feedbackScore): ?>
              <div class="feedback-summary hidden">
                <? foreach ($user->feedbackFull() as $feedback): ?>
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