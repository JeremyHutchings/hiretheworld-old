<div id="social-settings-page">
  <div class="span-19">
    <div class="frame grey">
      <h3>Why Connect?</h3>
      <p>We should talk about hire me, and how this is good for freelancers.</p>
      <p>We should talk about how it's hard to get jobs as freelancers and how it's costly to advertise, so we'll do it fo them here.</p>
      <p>We should talka bout the social scoring system and how it will affect their rankings in search, featured skills page etc.</p>
      <hr />
      <h3>Why Facebook Offline Access</h3>
      <p>We should let them know that we don't want to fill their profiles every time they do something on hiretheworld. We only want to do it once a day per specific action, therefore when are robots in the background sort through their daily activities, they may not be online.</p>
    </div>
    <div class="prepend-top">
      <h3 class="span-18 append-bottom step">Step 1: Connect Your Account</h3>
      <? // FACEBOOK ?>
      <? if( $this->auth_user->isConnected('facebook') ): ?>
        <p class="connected span-6">
          <img src="<?= $this->facebook->picture() ?>" alt="Picture of <?= $this->facebook->name() ?>" />
          <strong>Connected to Facebook</strong>
        </p>
      <? else: ?>
        <a href="<?= site_url('settings/FBConnect') ?>" alt="Connect your Facebook and HiretheWorld accounts" class="connect">
          <img src="<?= site_url('application/images/fb_connect.png') ?>" alt="image of facebook connect on HiretheWorld" />
        </a>
      <? endif ?>

      <? // TWITTER  ?>
      <? if( $this->auth_user->isConnected('twitter') ): ?>
        <p class="connected span-6">
          <img src="<?= $this->twitter->picture() ?>" alt="Picture of <?= $this->twitter->name() ?>" />
          <strong>Connected to Twitter</strong>
        </p>
      <? else: ?>
        <a href="<?= site_url('settings/TWConnect') ?>" alt="Connect your Twitter and HiretheWorld accounts" class="connect">
          <img src="<?= site_url('application/images/tw_connect.png') ?>" alt="image of twitter connect on HiretheWorld" />
        </a>
      <? endif ?>

      <? // LINKEDIN ?>
      <? if( $this->auth_user->isConnected('linkedin') ): ?>
        <p class="connected span-6">
          <img src="<?= $this->linkedin->picture() ?>" alt="Picture of <?= $this->linkedin->name() ?>" />
          <strong>Connected to LinkedIn</strong>
        </p>
      <? else: ?>
        <a href="<?= site_url('settings/LIConnect') ?>" alt="Connect your Facebook and HiretheWorld accounts" class="connect">
          <img src="<?= site_url('application/images/li_connect.png') ?>" alt="image of linkedin connect on HiretheWorld" />
        </a>
      <? endif ?>
    </div>
    <div class="prepend-top span-18">
      <h3 class="span-18 append-bottom step">Step 2: Tell Us What You Want to Share</h3>
      <p>
        We will <strong><em>Never Ever</em></strong> post to your Facebook, Twitter or LinkedIn account <strong><em>without your permission</em></strong>. You can set you permissions here:
      </p>
    </div>
    <form id="social-sharing" method="post" action="<?= site_url('settings/saveSocialSettings') ?>">
      <? foreach( htw_user::$_SHARE_ACTIONS as $action ): $action = (object) $action ?>
        <div class="prepend-top">
          <a href="#" class="checkbox span-19 append-bottom <?= $this->auth_user->isSharing($action)? 'checked' : '' ?>" data-action="<?= $action->id ?>">
            <strong>
              <span class="large"><?= $action->label ?></span>
              <br />
              <small><?= $action->help ?></small>
            </strong>
          </a>
        </div>
      <? endforeach ?>
      <input type="submit" class="action right medium" value="Save Settings" />
    </form>
  </div>
</div>
