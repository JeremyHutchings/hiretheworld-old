<?
  $next_link = isset($next_entry) ? site_url('designtourney/hotornot/' . $project->id . '/' . $code . '/' . $next_entry->id) : '';
?>
<div id="container" class="container hot-or-not-rating">
  <h1>Help rate the entries in <a href="/profile/<?= $project->owner()->user_name ?>"><?= $project->owner()->displayName(false) ?></a>'s logo design contest!</h1>

  <div id="header-buttons">

    <ul class="buttons dark-grey expander closed" id="tabs">
      <li id="entries-button" class="first last">
        <a href="#">Show All Entries</a>
      </li>
    </ul>

    <? if( !$this->auth_user->loggedIn() ) : ?>
      <a href="<?= site_url('users/signup') ?>" class="multi-click action medium">Sign Up Now</a>
    <? endif ?>
  </div>

  <div id="prev-entry" class="<?= isset($prev_entry) ? '' : 'first-page' ?>">
    <? if( isset($prev_entry) ) : ?>
      <? $entry->load($prev_entry) ?>
      <a href="<?= site_url('designtourney/hotornot/' . $project->id . '/' . $code . '/' . $entry->id) ?>"><img src="<?= $entry->file()->thumb() ?>" width="190" /></a>
    <? else : ?>
      <h3>What do you rate this entry?</h3>
    <? endif ?>
  </div>

  <div id="rating-entry">
    <div id="rate-scale">
      <form id="rate-form" method="post" action="<?= site_url('designtourney/hotornot/registerVote/' . $project->id . '/' . $code . '/') ?>">
        <?= form_hidden('rating', '') ?>
        <?= form_hidden('next_id', $next_entry->id) ?>
        <?= form_hidden('entry_id', $rating_entry->id) ?>
      </form>
      <? for($i = 1; $i <= 10; $i++) : ?>
        <div class="rating-<?= $i ?> <?= $i == 1 ? 'first' : '' ?> <?= $i == 10 ? 'last' : '' ?> rate-btn">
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
      <a class="multi-click action small silver">Flag Entry</a>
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

  <div id="next-entry">
    <? if( isset($next_entry) ) : ?>
      <? $entry->load($next_entry) ?>
      <a href="<?= $next_link ?>">
        <img src="<?= $entry->file()->thumb() ?>" width="190" />
        <div class="entry-label">
          <span class="next">Up Next</span>
        </div>
      </a>
    <? else : ?>
    <? endif ?>
  </div>

</div>