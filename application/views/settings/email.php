<form id="preferences-form" action="<?= site_url('notifications/saveSettings') ?>" method="post">
  <? foreach($notifications as $groupCode => $group): ?>
    <? if (empty($group['content'])) continue; ?>
    <div class="span-19 last groupHeader">
      <strong class="settings-category span-9 notification-settings-pointer-cursor"><span class="expandToggle"></span> <?= ucfirst( $group['name'] ) ?></strong>
      <div class="span-10 last"><?= form_checkbox('','',false,'class="selectAll"') ?></div>
    </div>
    <div class="span-19 last hidden">
      <? foreach( $group['content'] as $key => $value ): ?>
        <div class="span-8 prepend-1"><?= form_label($value['label'],$key) ?></div>
        <div class="span-10 last">
          <? if( array_key_exists('days', $value) and $value['days'] ) $class = 'class="days"'; else $class=''; ?>
          <?= form_checkbox('notifications[]',$key,$this->auth_user->prefers($key),'id="'.$key.'" '.$class) ?>
        </div>
        <? if( array_key_exists('days', $value) and $value['days'] ): ?>
        <div class="span-10 prepend-2 last days" id="<?= '_'.$key?>">
          <? foreach( htw_user:: $_DAYS_OF_WEEK as $dayKey => $dayValue ): $k = $key.'_'.$dayValue; ?>
            <div class="span-7">
              <?= $dayKey ?>
            </div>
            <div class="span-2 last">
              <?= form_checkbox('notifications[]',$k,$this->auth_user->prefers($k),'id="'.$k.'"') ?>
            </div>
          <? endforeach ?>
        </div>
        <? endif ?>
      <? endforeach ?>
    </div>
    <div class="span-19 last"><hr /></div>
  <? endforeach ?>

  <div class="span-3 prepend-16 last">
    <a class="btn-submit action" href="#">Save</a>
  </div>

	<?= form_hidden('email_addr', $this->auth_user->email_address) ?>
</form>

<!-- facebook and twitter connect -->
<? /* ?>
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
<? */ ?>
</div>

