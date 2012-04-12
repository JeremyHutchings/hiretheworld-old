<div id="invite-friends" class="container prepend-top">
  <div class="frame border header-box span-24">
    <div class="span-24 top">
      <div class="span-11 left-side">
        <h1>Invite Your Friends and Earn Money</h1>
        <p>We will pay you $30 cash when your friends start a contest and 50% of all project fees taken from users you invite using the tools below!</p>
        <? if( !$this->auth_user->loggedIn() ): ?>
          <p><a href="<?= site_url('users/login') ?>">Sign in</a> or <a href="<?= site_url('users/signup') ?>">create your free account</a> to start earning a passive income today.</p>
        <? endif ?>
      </div>
      <div class="span-13 right-side last">
        <? if( !$this->auth_user->loggedIn() ): ?>
          <a href="<?= site_url('users/signup') ?>" class="action medium">Create Your Free Account</a>
        <? endif ?>
      </div>
      <hr class="span-23"/>
    </div>
    <div class="span-24 bottom">
      <div class="span-8 how">
        <h2>How does this work?</h2>
        <p>You make $30 for every friend you refer that starts a contest. If your friends hire an individual you earn 50% of all project fees we collect*. It's our way of saying "Thank you" for spreading the word and helping more individuals get work completed online!</p>
      </div>
      <div class="span-8 how">
        <h2>How do I get started?</h2>
        <p>Use the tools above to share our personal referral link. When someone new to HiretheWorld clicks your link and either starts a contest, hires a freelancer or completes work as a freelancer you earn cash!</p>
      </div>
      <div class="span-8 how last">
        <h2>When will I get paid?</h2>
        <p>You can withdraw your earning at anytime just ensure you have a valid account in good standing. (credit card)</p>
      </div>
    </div>
  </div>
  <hr class="space" />
  <div class="span-24 link">
    <?= form_label('Your Personal Referral Link:', 'referral_link') ?><br/>
    <?= form_input('referral_link', 'http://www.hiretheworld.com/awesomereferral/8797', 'id="referral_link" readonly') ?>
  </div>
  <hr class="space" />
  <div class="span-24 share">
    <div class="span-5 btn-back current"><a href="#" class="action silver share-btn mail multi-click span-4"><img src="<?= site_url('application/images').'social-email.png' ?>" alt=""/>Mail it</a></div>
    <div class="span-5 btn-back white"><a href="#" class="action silver share-btn facebook multi-click span-4"><img src="<?= site_url('application/images').'social-facebook.png' ?>" alt=""/>Share it on Facebook</a></div>
    <div class="span-5 btn-back white"><a href="#" class="action silver share-btn tweet multi-click span-4"><img src="<?= site_url('application/images').'social-twitter.png' ?>" alt=""/>Tweet it</a></div>
    <div class="span-24 bottom">
      <div class="span-6 side-table email">
        <table>
          <tr><td><img src="<?= site_url('application/images/invite-your-friends').'gmail.png' ?>" alt="Gmail" class="center" /></td></tr>
          <tr><td><img src="<?= site_url('application/images/invite-your-friends').'yahoo.png' ?>" alt="Yahoo" class="center" /></td></tr>
          <tr><td><img src="<?= site_url('application/images/invite-your-friends').'hotmail.png' ?>" alt="Hotmail" class="center" /></td></tr>
          <tr><td><img src="<?= site_url('application/images/invite-your-friends').'aol.png' ?>" alt="Aol" class="center" /></td></tr>
          <tr><td><p>Other email service</p></td></tr>
          <tr class="last"><td><p>Enter emails manually</p></td></tr>
        </table>
      </div>
      <div class="span-6 side-table empty hidden">
      </div>
      <div class="span-18 right-side email last">
        <hr class="space" />
        <?= form_open('#') ?>
        <?= form_label('Your email:', 'email') ?><br/>
        <?= form_input('email', '', 'id="email"') ?>
        <hr class="space" />
        <?= form_label('Password:', 'password') ?><br/>
        <?= form_password('password', '', 'id="password"') ?>
        <hr class="space" />
        <a href="#" class="action multi-click align-right">Find Contacts</a>
        <?= form_close() ?>
      </div>
      <div class="span-18 right-side email-select last hidden">
        <hr class="space" />
        <?= form_open('#') ?>
        <b>1. Select Contacts</b><br/>
        Choose the people you would like to invite to use HiretheWorld
        <hr class="space" />
        <div class="email-list">
          <table>
            <? $emails = array('Select All', 'arash@gmail.com', 'terry@hotmail.com', 'anthony@aol.com', 'duncan@msn.com', 'samson@live.ca','doug@yahoo.com', 'evan@gmail.com', 'sasan@aol.com', 'jordon@hotmail.com', 'kevin@msn.com') ?>
            <? foreach ($emails as $email): ?>
              <tr>
                <td>
                  <?= form_checkbox('email[]', $email, TRUE, 'id="'.$email.'"') ?>
                  <?= form_label($email, $email) ?>
                </td>
                <td class="align-right">
                  <em>Already registered</em>
                </td>
              </tr>
            <? endforeach ?>
          </table>
        </div>
        <hr class="space" />
        <b>2. Write a Personal Message</b><br/>
        <em>Optional</em>
        <hr class="space" />
        <?= form_textarea('personal-message', '', 'id="personal-message"') ?>
        <hr class="space" />
        <a href="#" class="action align-right">Send Invites!</a>
        <?= form_close() ?>
      </div>
      <div class="span-18 right-side facebook last hidden">
        <hr class="space" />
        <?= form_open('#') ?>
        <?= form_label('Facebook Login:', 'facebook') ?><br/>
        <?= form_input('facebook', '', 'id="facebook"') ?>
        <hr class="space" />
        <?= form_label('Password:', 'password') ?><br/>
        <?= form_password('password', '', 'id="password"') ?>
        <hr class="space" />
        <a href="#" class="action align-right">Invite Friends</a>
        <?= form_close() ?>
      </div>
      <div class="span-18 right-side tweet last hidden">
        <hr class="space" />
        <?= form_open('#') ?>
        <?= form_label('Twitter Login:', 'twitter') ?><br/>
        <?= form_input('twitter', '', 'id="twitter"') ?>
        <hr class="space" />
        <?= form_label('Password:', 'password') ?><br/>
        <?= form_password('password', '', 'id="password"') ?>
        <hr class="space" />
        <a href="#" class="action align-right">Tweet</a>
        <?= form_close() ?>
      </div>
    </div>
  </div>
  <hr class="space" />
  <div class="span-24 widget your-friends">
    <div class="widget-header">
      <h4>Your Invited Friends</h4>
    </div>
    <div class="foot">
      <table cellpadding="0" cellspacing="0">
        <tr><th>Email Invites</th><th class="registrations">Registrations</th><th colspan="2" class="employer-action">Employer Actions</th><th class="freelance-action">Freelancer Actions</th><th>Total Earned</th></tr>
        <tr><td><br/>216</td><td class="registrations"><br/>14</td><td class="employer-action"><em>Contests</em><br/>$60</td><td class="employer-action"><em>Projects Posted</em><br/>$49</td><td class="freelance-action"><br/>$12.13</td><td><br/>$121.13</td></tr>
      </table>
    </div>
  </div>
</div>