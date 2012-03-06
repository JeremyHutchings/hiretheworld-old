<div id="content" class="container prepend-top">
  <? // SIDEBAR ?>
  <div class="span-5">
    <? $this->load->view('includes/sidebar', $sidebar); ?>
  </div>

  <div id="page-content" class="span-18 last">
    <? $cnt = 1; ?>
    <? if( $cnt > 0 ): ?>

    <? // PAGE HEADER ?>
    <div id="page-header">
      <? // SUBNAVIGATION ?>
      <ul id="tabs" class="buttons dark-grey">
        <li class="first <?= ($filter_tab == 'all') ? 'current' : '' ?>">
          <a href="<?= site_url('freelance/jobs/mine/all') ?>" title="All Jobs">
            My Freelancers<? if ($cnt>0) echo ' ('.$cnt.')'; ?>
          </a>
        </li>
        <li class="<?= ($filter_tab == 'active') ? 'current' : '' ?>">
          <a href="<?= site_url('freelance/jobs/mine/active') ?>" title="Jobs In Progress">
            Active <? if ($cnt>0) echo ' ('.$cnt.')'; ?>
          </a>
        </li>
        <li class="last <?= ($filter_tab == 'draft') ? 'current' : '' ?>">
          <a href="<?= site_url('freelance/jobs/mine/draft') ?>" title="Draft Job Postings">
            My Favorites <?  if ($cnt>0) echo ' ('.$cnt.')'; ?>
          </a>
        </li>
     </ul>
    </div>

    <? // LIST CONTENT ?>
    <table class="records-list">
      <tbody>
      <? foreach($users as $user): $user = $userObject->read($user->freelancer_id) ?>
        <div class="span-18 frame grey" id="freelancer-panel">
          <? $date = new DateTime($user->last_active) ?>
          <img src="<?= $user->avatar(50) ?>" alt="<?=$user->user_name ?>" id="freelancer-avatar"/>
          <? $badge = $user->htwApproved() ?>
          <? $numJobs = $user->countHiredJobs() ?>
          <? if( $badge ): ?>
            <img src="<?= $badge->url(); ?>" class="badge">
            <div class="help-content hidden"><?= $badge->_html->description ?></div>
          <? endif ?>
          <span id="freelancer-info"><a href="#" id="freelancer-name"><?= $user->user_name ?></a><br/>
            <?= starRating(round($user->feedbackScore('provider'),0)).' ('.number_format($user->rating_provider,1).')'.' | Last Active: '.$date->format('F j, Y').' | '.money($user->totalEarned()).' Earned | '.$numJobs.($numJobs == 1 ? ' job' : ' jobs').' | '?>
            <img src="<?= site_url('application/images/flags/'.$user->address()->country()->_uri->flag()) ?>"  title="<?= $user->address()->country()->_html->name ?>" />
            | <a href="#">View Portfolio</a>
          </span>
          <a href="#" class="action align-right" id="hire-button">Hire</a>
          <span id="remove-button"><a href="#">Remove <img src="<?= site_url('application/images/icon').'list-item-delete.png' ?>"/></a></span>
        </div>
      <? endforeach ?>
      </tbody>
    </table>

    <? else: ?>
      <? $this->load->view('users/employer-roadmap') ?>
    <? endif ?>
  </div>
</div>