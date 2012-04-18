<? $rate_link = site_url('designtourney/hotornot/' . $project->id . '/'. $code . '/' . $entries[0]->id) ?>
<? $new_voter = !$this->auth_user->loggedIn() && !$this->session->userdata('hotornot_email_' . $project->id); ?>
<?= form_hidden('islogged', $new_voter ? 0 : 1); ?>
<div id="container" class="container hot-or-not-preview">
  <h1>Help rate the entries in <a href="/profile/<?= $project->owner()->user_name ?>"><?= $project->owner()->displayName(false) ?></a>'s logo design contest!</h1>
  <h2>Preview the <?= $project->numberOfEntries() ?> entries and then <a class="js-start-rating-btn" href="<?= $rate_link ?>">start rating</a></h2>
  <? $count = 1 ?>
  <? foreach( $entries as $entry_array ) : ?>
    <? $entry->load($entry_array) ?>
    <? if( $count == 8 ) : ?>
      <a href="<?= $rate_link ?>" class="multi-click js-start-rating-btn action big-start-rating">Start<br />Rating</a>
    <? endif ?>
    <img class="start-thumb" src="<?= $entry->file()->thumb() ?>" width="166" />
    <? $count++; ?>
  <? endforeach ?>

  <div id ="email-form-div" class="hidden">
    <form id="email-form" action="<?= $rate_link ?>" method="post">
      Please enter your email or <a class="register-btn" href="<?= site_url('users/signup') ?>">register</a> so we can keep track of your ratings:
      <br /><br />
      <input type="text" name="email" class="required email" id="email" />
    </form>
  </div>
</div>