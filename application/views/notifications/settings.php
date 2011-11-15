
<!-- facebook and twitter connect -->
<?  ?>
<div class="span-24">
  <? if( $this->auth_user->isConnected('facebook') ): ?>
    <p class="connect">
      Connected as <?= $this->facebook->user( $this->auth_user )->name ?><img src="<?= facebook_picture() ?>" alt="avatar" />
      <br />
      <a href="<?= site_url('notifications/settings/?facebook_logout=1') ?>">Disconnect from Facebook</a>
    </p>
  <? else: ?>
    <a href="<?= $this->facebook->login_url() ?>" class="connect">
      <img src="<?= site_url('application/images/facebook-connect.png') ?>" alt="Connect to Facebook" />
    </a>
  <? endif ?>
  <? if( $this->auth_user->isConnected('twitter') ): ?>
    <p class="connect">
      Connected as <?= $this->tweet->user( $this->auth_user )->name ?><img src="<?= twitter_picture() ?>" alt="avatar" />
      <br />
      <a href="<?= site_url('notifications/settings/?twitter_logout=1') ?>">Disconnect from Twitter</a>
    </p>
  <? else: ?>
    <a href="<?= $this->tweet->login_url() ?>" class="connect">
      <img src="<?= site_url('application/images/twitter-connect.png') ?>" alt="Connect to Twitter" />
    </a>
  <? endif ?>
  <div class="note span-24 prepend-top">We do not publish anything to your Facebook or Twitter feeds yet. You will be able to select your Facebook and Twitter settings in the near future!</div>
<?  ?>
</div>

