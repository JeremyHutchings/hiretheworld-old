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

<? if (false && isset($voter['vote_count']) && ($voter['vote_count'] == 5)) : ?>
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
  <h1>Help rate the entries in <a href="<?= profileLink($project->owner()) ?>"><?= $project->owner()->displayName(false) ?></a>'s logo design contest!</h1>
  <div id="header-buttons">
    <div class="pull-right">
      <div class="pull-rght">
        <span class="num-rated">You've rated <?= $vote_stats->cnt ?>/<?= $project->numberOfEntries($entry_rating, array('dt_entries.deleted' => 0, 'dt_entries.withdrawn' => 0), true) ?> designs</span>
      </div>
      <?= ($new_entries > 0) ? '<span class="label label-warning" id="entries-new">' . $new_entries . ' new' . '</span>' : '' ?>
      <a class="" id="entries-button" href="#">Show All Entries</a>
    </div>

    <div id="entries" class="frame light-grey clear hidden expander-content"></div>
  </div>
  <div class="tips">
    <div class="please-rate handwriting arrow-right-down">
      please rate between 1-10
    </div>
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
        <div class="icon-thumbs-down"></div>
        <div class="icon-thumbs-up"></div>
      </form>
      <div class="btn-group">
        <? for($i = 1; $i <= 10; $i++) : ?>
          <div class="btn btn-primary rate-btn rating-<?= $i ?> <?= $i == 1 ? 'first' : '' ?> <?= $i == 10 ? 'last' : '' ?> <?= ($rating_entry->rated == 1 && isset($rating_entry->rating) && $rating_entry->rating == $i) ? 'active' : '' ?>">
            <?= form_hidden('rate-value', $i) ?>
            <span class="rating-number">
              <?= $i ?>
            </span>
          </div>
        <? endfor ?>
      </div>
    </div>
    <? $entry->load($rating_entry) ?>
    <img src="<?= $entry->file()->link() ?>" />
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

  <div id="htw-about-us-video">
    <p>See why we are #1 for Logos & Graphic Design</p>
    <div class="video-container well well-white span2">
      <a href="#" class="play-video"><img class="video-play-img" src="/mkt/images/home/video-play.png" /></a>
      <a href="#" class="play-video"><img class="homepage-video-img" src="/mkt/images/home/video-preview.jpg" /></a>
    </div>
  </div>
</div>
