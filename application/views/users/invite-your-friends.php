<div id="invite-friends" class="container prepend-top">
  <div class="frame border header-box span-24">
    <div class="span-24 top">
      <div class="span-11 left-side">
        <h1>Invite Your Friends and Earn Money</h1>
        <p>We will pay you $30 cash when your friends start a contest and 50% of all project fees taken from users you invite using the tools below!</p>
        <? if( !$this->auth_user->loggedIn() ): ?>
          <p><a href="#">Sign in</a> or <a href="#">create your free account</a> to start earning a passive income today.</p>
        <? endif ?>
      </div>
      <div class="span-13 right-side last">
        <? if( !$this->auth_user->loggedIn() ): ?>
          <a href="#" class="action medium">Create Your Free Account</a>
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
    <div class="span-5 btn-back current"><a href="#" class="action silver share-btn multi-click span-4"><img src="<?= site_url('application/images').'social-email.png' ?>" alt=""/>Mail it</a></div>
    <div class="span-5 btn-back"><a href="#" class="action silver share-btn multi-click span-4"><img src="<?= site_url('application/images').'social-facebook.png' ?>" alt=""/>Share it on Facebook</a></div>
    <div class="span-5 btn-back"><a href="#" class="action silver share-btn multi-click span-4"><img src="<?= site_url('application/images').'social-twitter.png' ?>" alt=""/>Tweet it</a></div>
    <div class="span-24 bottom">
      <div class="span-6 side-table">
        <table>
          <tr><td>Gmail</td></tr>
          <tr><td>Yahoo</td></tr>
          <tr><td>Hotmail</td></tr>
          <tr><td>Aol</td></tr>
          <tr><td><p>Other email service</p></td></tr>
          <tr class="last"><td><p>Enter emails manually</p></td></tr>
        </table>
      </div>
      <div class="span-18 right-side last hidden">
        <hr class="space" />
        <?= form_open('#') ?>
        <?= form_label('Your email:', 'email') ?><br/>
        <?= form_input('email', '', 'id="email"') ?>
        <hr class="space" />
        <?= form_label('Password:', 'password') ?><br/>
        <?= form_password('password', '', 'id="password"') ?>
        <hr class="space" />
        <a href="#" class="action align-right">Find Contacts</a>
        <?= form_close() ?>
      </div>
      <div class="span-18 right-side last">
        <hr class="space" />
        <?= form_open('#') ?>
        <b>1. Select Contacts</b><br/>
        Choose the people you would like to invite to use HiretheWorld
        <hr class="space" />
        <?= form_multiselect('contacts', array('Select All', 'arash@gmail.com', 'terry@hotmail.com', 'anthony@aol.com', 'duncan@msn.com', 'samson@live.ca','doug@yahoo.com', 'evan@gmail.com', 'sasan@aol.com', 'jordon@hotmail.com', 'kevin@msn.com')) ?>
        <hr class="space" />
        <b>2. Write a Personal Message</b><br/>
        <em>Optional</em>
        <hr class="space" />
        <?= form_textarea('personal-message', '', 'id="personal-message"') ?>
        <hr class="space" />
        <a href="#" class="action align-right">Send Invites!</a>
        <?= form_close() ?>
      </div>
    </div>
  </div>
  <hr class="space" />
  <div class="span-24 widget">
    <div class="widget-header">
      <h4>Your Invited Friends</h4>
    </div>
    <div class="foot">
      <table>
        <tr><td>Email Invites</td><td>Registrations</td><td colspan="2">Employer Actions</td><td>Freelancer Actions</td><td>Total Earned</td></tr>
        <tr><td>216</td><td>14</td><td>$60</td><td>$49</td><td>$12.13</td><td>$121.13</td></tr>
      </table>
    </div>
  </div>
</div>