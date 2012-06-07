<div id="social-settings-page">
  <? // show user help by default
        $hidden = ( $this->auth_user->mustSee('social_connect_help') )? '' : 'show';
  ?>
  <div class="span-19">
    <div class="frame grey clear <?= $hidden ?>" id="help-content">
      <h3>Why Connect?</h3>
      <p>Sharing all the cool stuff that happens on HTW helps us bring in more projects and contests to our community. This is your chance to contribute to the movement, and help out!</p>
      <p>Showing off the projects you're working on is a great way to remind your network that you are super talented. You're going to be the first choice when new jobs come in.</p>
      <p>The more socially active you are, the higher you get ranked in our <a href="<?= site_url('contractors/browse-by-category') ?>" title="browse people">search results</a>, and our <a href="<?= site_url('skills') ?>" title="browse skills">skills pages</a>, so more employers will see your profile. We call this the HiretheWorld Social Score!</p>
      <hr />
      <h3>Why Facebook Offline Access?</h3>
      <p>
        We only publish to your social networks once a day for each action that you pick from the list below. This means that you may not be logged into HiretheWorld when this happens, therefore facebook requires you to grant offline access to us. We won't publish to your social networks anything outside of what you specify below.
      </p>
      <h3>Why Google+ Integration</h3>
      <p>
        Setting up your Hiretheworld account to play nice with Google+ adds a new layer of personalization to Google Search. In a few simple steps, your Hiretheworld portfolio will display in Google search results in like fashion and worldly acclaim to those of professional bloggers and designers:
      </p>
      <div id="gbox" class="prepend-half span-15">
        <div>
          <p class="head">Profile of <? echo($this->auth_user->first_name.' '.$this->auth_user->last_name.' ('.$this->auth_user->user_name.') | HiretheWorld') ?></p>
          <p class="sub">https://www.hiretheworld.com/profile/<? echo($this->auth_user->user_name).'/' ?></p>
          <img class="avatar" src = "<?= $this->auth_user->avatar() ?>" />
          <p class="author">by <? echo($this->auth_user->first_name.' '.$this->auth_user->last_name) ?></p>
          <p><?= $this->auth_user->getPageDescription(); ?></p>
        </div>
      </div>
      <br />
      <br />
      <br />
      <br />
      <br />
      <br />
      <br />
      <br />
      <a href="#" class="open-close-btn collapse">collapse</a>
    </div>
    <div class="span-19 prepend-top">
      <h3 class="span-16 step">Step 1: Connect Your Account</h3>
      <?
        // if the user closes the social help , then
        // provide a way to get it back
          $hidden = ( $this->auth_user->mustSee('social_connect_help') )? : 'hidden';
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
    <form id="social-sharing" name="social-sharing" method="post" action="<?= site_url('settings/saveSocialSettings') ?>">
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

    <div id="step3" class="prepend-top span-19">
      <h3 class="span-18 step">Step 3: Integrate with Google+ and Google Search Results</h3>
      <hr />
      <img src="<?= site_url('application/images/google-plus/gplusST.jpg') ?>" alt="link googleplus with HiretheWorld" />
      <p>
        Follow these <strong><em>simple steps</em></strong> to add your Hiretheworld activity as an <strong><em>authorship search result</em></strong> in Google's search engine:
      </p>
        <strong>
          <span class="large left">1. Paste your google+ profile page address:</span>
            <input type="text" name="url" id="url" value="<?= $url ?>" maxlength="250" class="span-10 gplus" placeholder="https://plus.google.com/<your-user-profile-number>/posts" />
        </strong><p class="prepend-third hint">note: leave blank to remove already added profiles</p>

      <span class="clear left large append-quarter">
        <strong>2. Link your HTW profile page to your Google+ profile: </strong>

        <ol>
          <li>Copy your HTW link:
            <code>https://www.hiretheworld.com/profile/<? echo ($this->auth_user->user_name); ?>/?overview</code>
          </li>
          <li>Go to your Google+ profile <a name="url" href=""></a></li>
          <li>Edit your Profile and under 'Contributor To' field, paste your HTW link under 'Add custom link'</li>
          <li>Save your changes.</li>                    
        </ol>
      </span>

      <span class="clear left large append-quarter">
        <strong><br />3. Need more help?</strong>
        View the full documentation <a href="http://support.google.com/webmasters/bin/answer.py?hl=en&answer=1408986">here</a>
      </span>

    </div>
    <input type="submit" class="action right medium" value="Save Settings" />
    </form>
    
  </div>
</div>
