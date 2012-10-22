<? if (count($notifications) == 0): ?>
  <li><a href="<?= site_url('notifications/') ?>">No new notifications</a></li>
<? else: ?>
  <? foreach ($notifications  as $notification):?>
  <li>
    <a href="<?= site_url('notification/'.$notification->id) ?>" style="display: table;">
      <span class="notification-menu-text" style="display: table-cell; text-align: left; width: 250px;"><?= character_limiter($notification->body, 30); ?></span>&nbsp;&nbsp;
      <span class="notification-menu-date muted" style="display: table-cell; text-align: right; width: 100px;"><?= dateShort($notification->date) ?></span>
    </a>
  </li>
  <? endforeach ?>
<? endif ?>

<li class="divider"></li>
<li>
  <a href="<?= site_url('notifications') ?>"><i class="icon-envelope"></i> See all <?= ($this->auth_user->newNotifications() > count($notifications))? $this->auth_user->newNotifications().' ': '' ?>notifications
  </a>
</li>
