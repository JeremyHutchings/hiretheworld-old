<? $rate_link = hot_or_not_share($project, $code) . $entries[0]->id ?>
<? $new_voter = !$this->auth_user->loggedIn(); ?>
<?= form_hidden('islogged', $new_voter ? 0 : 1); ?>
<?= form_hidden('rate_link', $rate_link); ?>
<?= form_hidden('project_id', $project->id); ?>
<?= form_hidden('code', $code); ?>
<?= form_hidden('is_preview', true); ?>
<div id="container" class="container hot-or-not-preview">
  <h1>Help rate the entries in <a href="/profile/<?= $project->owner()->user_name ?>"><?= $project->owner()->displayName(false) ?></a>'s <?= strtolower($project->getContestTypeName()) ?> design contest!</h1>
  <h2>Preview the <?= $project->numberOfEntries($entry_rating, array('dt_entries.deleted' => 0, 'dt_entries.withdrawn' => 0), true) ?> entries and then <a class="js-start-rating-btn" href="<?= $rate_link ?>">start rating</a></h2>
  <?
    if( $project->hot_or_not_public != NULL )
    {
      $data['assets']['share_ref'] = 'graphic-design-jury';
      $data['assets']['share_link'] = hot_or_not_share( $project, $code );
      $this->session->set_userdata('social_ref', 'graphic-design-jury');
      $this->load->view('includes/social-widgets/social-widget-vert', $data);
    }
  ?>

  <div id="entries"></div>
  <div id ="start-fallr-div" class="hidden">
    <div id="start-fallr">
      <div id="login-div">
        <h3>Already have an account?</h3>
        <form id="login-form" action="<?= site_url('user/login') ?>" method="post">
          <div id="login-error" class="hidden"></div>
          <label for="user_name">Username: </label><input type="text" name="user_name" class="required" id="user_name" />
          <label for="password">Password: </label><input type="password" name="password" class="required" id="password" />
          <a class="fallr-button login-btn">Login and start rating!</a>
        </form>
        <h4>Have Facebook?</h4>
        <a href="<?= site_url('users/fbLogin') ?>" class="fb-login">&nbsp;</a><br />
        <h3>Not Registered?</h3>
        <form id="email-form" action="<?= $rate_link ?>" method="post">
          Please enter your email or <a class="register-btn" href="<?= site_url('users/signup') ?>">register</a> so we can keep track of your ratings:
          <br /><br />
          <input type="text" name="email" class="required email" id="email" />
        </form>
      </div>
      <div id="register-div" class="hidden">
        <form id="register-form" action="" method="post">
          <div id="register-error" class="hidden"></div>
          <label for="user_name">Username: </label><input type="text" name="user_name" class="required" id="user_name"  maxlength="20" value=""/>
          <label for="email_address">Email: </label><input type="text" name="email_address" class="required email" id="email_address" value="" />
          <label for="password">Password: </label><input type="password" name="password" class="required" id="password" value=""  autocomplete="off" />
        </form>
      </div>
    </div>
  </div>
</div>