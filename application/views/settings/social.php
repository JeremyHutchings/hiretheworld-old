<div id="social-settings-page">
  <? $hidden = ( $this->auth_user->mustSee('social_connect_help') )? '' : 'hidden'; ?>
  <div class="span-19">
    <div class="frame grey <?= $hidden ?>" id="help-content">
      <h3>Why Connect?</h3>
      <p>We put a lot of emphasis on showcasing the work of our talented community. Here is your chance to contribute to this movement, and help out.</p>
      <p>Marketing for your services is hard, yet extremely important. Let us do that for you, and get you more jobs. Really, you can get <a href="<?= site_url('blog/company/announcements/the-hire-me-button-streamlining-the-hiring-process') ?>" title="Hire Me" />Hired, by taking advantage of your social networks</a></p>
      <p>The more socially active you are, the higher you get ranked in our <a href="<?= site_url('contractors/browse-by-category') ?>" title="browse people">search results</a>, and our <a href="<?= site_url('skills') ?>" title="browse skills">skills pages</a>. We call this the HiretheWorld Social Score!</p>
      <hr />
      <h3>Why Facebook Offline Access?</h3>
      <p>
        We care about your privacy. We understand that flooding your facebook wall with information from us is unpleasant and destructive to your social image. Therefore, we will only publish to your connected networks once a day, for each of the categories that you choose. This means, when our robots attempt to do this, you may be sleeping. Therefore, Facebook wants us to know you're fine with this. We will never harm your social image, by publishing without your permission.
      </p>
      <a href="#" class="open-close-btn collapse">collapse</a>
    </div>
    <div class="span-19 prepend-top">
      <h3 class="span-16 step">Step 1: Connect Your Account</h3>
      <?
        // if the user doesn't need to see the social help , then
        // provide a way to get it back
        $hidden = ( $this->auth_user->mustSee('social_connect_help') )? 'hidden' : '';
      ?>
      <a href="#" id="why-connect" class="right <?= $hidden ?>">Why Connect?</a>
      <hr />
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
    <div class="prepend-top span-19">
      <h3 class="span-18 step">Step 2: Tell Us What You Want to Share</h3>
      <hr />
      <p>
        We will <strong><em>Never Ever</em></strong> post to your Facebook, Twitter or LinkedIn account <strong><em>without your permission</em></strong>. You can set your permissions here:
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
