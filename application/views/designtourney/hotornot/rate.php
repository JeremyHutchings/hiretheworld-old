<?
  if( isset($next_entry) )
    $next_link = isset($next_entry) ? hot_or_not_share($project, $code) . $next_entry->id : '';
  else
    $next_link = '';

  $vote_stats = $project->userVoteStats($voter['user']);

  if(!empty($vote_stats->last_rated) && strtotime($vote_stats->last_rated) > 0)
    $new_entries = $project->numberOfEntries(null,array('date >' => $vote_stats->last_rated, 'dt_entries.deleted' => 0, 'dt_entries.withdrawn' => 0));
  else
    $new_entries = 0;
?>
<?= form_hidden('next_link', $next_link) ?>
<?= form_hidden('project_id', $project->id) ?>
<?= form_hidden('code', $code) ?>

<? if( isset($voter['vote_count']) && $voter['vote_count'] == 5 ) : ?>
  <div id="email-fallr" class="hidden">
    <form id="email-form" action="<?= $next_link ?>" method="post">
      Please enter your email or <a class="register-btn" href="<?= site_url('users/signup') ?>">register</a> so we can keep track of your ratings:
      <br /><br />
      <input type="text" name="email" class="required email" id="email" />
    </form>
  </div>
  <div id="register-fallr" class="hidden">
    <form id="register-form" action="" method="post">
      <div id="register-error" class="hidden"></div>
      <label for="user_name">Username: </label><input type="text" name="user_name" class="required" id="user_name"  maxlength="20" value=""/>
      <label for="email_address">Email: </label><input type="text" name="email_address" class="required email" id="email_address" value="" />
      <label for="password">Password: </label><input type="password" name="password" class="required" id="password" value=""  autocomplete="off" />
    </form>
  </div>
<? endif ?>
<div id="container" class="container hot-or-not-rating">
  <h1>Help rate the entries in <a href="/profile/<?= $project->owner()->user_name ?>"><?= $project->owner()->displayName(false) ?></a>'s logo design contest!</h1>
  <div id="header-buttons">
    <ul id="tabs" class="buttons append-bottom dark-grey light-grey expander">
        <li class="first last" id="entries-button">
          <a href="#">Show All Entries</a>
        </li>
    </ul>
    <div class="right">
      <span class="num-rated">You've rated <?= $vote_stats->cnt ?>/<?= $project->numberOfEntries($entry_rating, array('dt_entries.deleted' => 0, 'dt_entries.withdrawn' => 0), true) ?> designs</span> <br />
      <?= ($new_entries > 0) ? '<a class="action tiny yellow right last">' . $new_entries . ' new' . '</a>' : '' ?>
    </div>

    <div id="entries" class="span-24 frame light-grey clear hidden expander-content"></div>

    <? if( !$this->auth_user->loggedIn() ) : ?>
      <a href="<?= site_url('users/signup') ?>" class="multi-click action medium">Sign Up Now</a>
    <? endif ?>
  </div>
  <div id="prev-entry" class="<?= isset($prev_entry) ? '' : 'first-page' ?>">
    <? if( isset($prev_entry) ) : ?>
      <? $entry->load($prev_entry) ?>
      <? $userVote = $entry->userVote($voter['user']) ?>
      <a href="<?= hot_or_not_share($project, $code) . $entry->id ?>"><img src="<?= $entry->file()->thumb() ?>" width="192" /></a>
      <div class="entry-label">
        <div class="my-rating">
          <span class="title">Your Rating:</span>
          <span class="rating"><?= ( $userVote ) ? $userVote->rating : ' N/A '?></span>
        </div>
        <div class="average-rating">
          <? $avg_votes = $entry->getAverageVoteRating() ?>
          <span class="title">Average<br/>(<?= $avg_votes->num ?> people)</span>
          <span class="rating"><?= round($avg_votes->avg, 1) ?></span>
        </div>
      </div>
    <? else : ?>
      <h3>What do you rate this entry?</h3>
    <? endif ?>
  </div>
  <div id="rating-entry">
    <div id="rate-scale">
      <form id="rate-form" method="post" action="<?= hot_or_not_share($project, $code) . 'registerVote/' ?>">
        <?= form_hidden('rating', '') ?>
        <?= form_hidden('next_id', (isset($next_entry) ? $next_entry->id : null)) ?>
        <?= form_hidden('entry_id', $rating_entry->id) ?>
      </form>
      <? for($i = 1; $i <= 10; $i++) : ?>
        <div class="rating-<?= $i ?> <?= $i == 1 ? 'first' : '' ?> <?= $i == 10 ? 'last' : '' ?> rate-btn <?= ($rating_entry->rated == 1 && isset($rating_entry->rating) && $rating_entry->rating == $i) ? 'selected' : '' ?>">
          <?= form_hidden('rate-value', $i) ?>
          <span class="rating-number">
            <?= $i ?>
          </span>
        </div>
      <? endfor ?>
    </div>
    <? $entry->load($rating_entry) ?>
    <img src="<?= $entry->file()->thumb() ?>" />
    <div class="rating-entry-buttons">
      <?
        $data['assets']['share_ref'] = 'hot-or-not-page';
        $data['assets']['share_link'] = share_url( $entry );
        $this->session->set_userdata('social_ref', 'hot-or-not-page');
        $this->load->view('includes/social-widgets/social-widget-gallery', $data);
      ?>
      <br /><br />
      <a href="<?= site_url('profile/' . $entry->designer()->user_name) . '?portfolio' ?>" class="multi-click action small silver">More From This Designer</a><a href="<?= site_url('profile/' . $entry->designer()->user_name) . '#hire-me' ?>" class="multi-click action small">Hire this Designer</a>
    </div>
  </div>

  <? if( isset($next_entry) ) : ?>
    <div id="next-entry">
      <? $entry->load($next_entry) ?>
      <a href="<?= $next_link ?>"><img src="<?= $entry->file()->thumb() ?>" width="192" /></a>
      <div class="entry-label">
        <a href="<?= $next_link ?>"><span class="next">Up Next</span></a>
      </div>
    </div>
  <? endif ?>
</div>