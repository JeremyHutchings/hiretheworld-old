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
        <li class="<?= ($filter_tab == 'active' ? 'current' : '' ).' '.($favCount>0 ? '' : 'last' )?>">
          <a href="<?= site_url('users/myFreelancers/active') ?>" title="Active Freelancers">
            Active <? if ($activeCount>0) echo ' ('.$activeCount.')'; ?>
          </a>
        </li>
        <? if ($favCount>0): ?>
        <li class="last <?= ($filter_tab == 'favorite') ? 'current' : '' ?>">
          <a href="<?= site_url('users/myFreelancers/favorite') ?>" title="Favorite Freelancers">
            My Favorites <?= ' ('.$favCount.')'; ?>
          </a>
        </li>
      <? endif ?>
     </ul>
    </div>

    <? // LIST CONTENT ?>
      <? foreach($users as $user): $user = $userObject->read($user->freelancer_id) ?>
        <div class="span-18 frame grey freelancer-panel">
          <? $date = new DateTime($user->last_active) ?>
          <a href="<?= site_url('profile/'.$user->user_name) ?>"><img src="<?= $user->avatar(50) ?>" alt="<?=$user->user_name ?>" class="freelancer-avatar"/></a>
          <? $badge = $user->htwApproved() ?>
          <? $numJobs = $user->countHiredJobs() ?>
          <? if( $badge ): ?>
            <img src="<?= $badge->url(); ?>" class="badge">
            <div class="help-content hidden"><?= $badge->_html->description ?></div>
          <? endif ?>
          <span class="freelancer-info"><a href="<?= site_url('profile/'.$user->user_name) ?>" class="freelancer-name"><?= $user->user_name ?></a><br/>
            <?= starRating(round($user->feedbackScore('provider'),0)).' ('.number_format($user->rating_provider,1).')'.' | Last Active: '.$date->format('F j, Y').' | '.money($user->totalEarned()).' Earned | '.$numJobs.($numJobs == 1 ? ' job' : ' jobs').' | '?>
            <img src="<?= site_url('application/images/flags/'.$user->address()->country()->_uri->flag()) ?>"  title="<?= $user->address()->country()->_html->name ?>" />
            | <a href="<?= site_url('profile/'.$user->user_name).'#portfolio' ?>">View Portfolio</a>
          </span>
          <a href="<?= site_url('profile/'.$user->user_name).'#hire-me' ?>" class="action align-right hire-button">Hire</a>
          <span class="remove-button hidden"><a href="<?= site_url('users/updateMyFreelancers/remove/'.$user->id) ?>">Remove <img src="<?= site_url('application/images/icon').'list-item-delete.png' ?>"/></a></span>
        </div>
      <? endforeach ?>
  </div>
</div>