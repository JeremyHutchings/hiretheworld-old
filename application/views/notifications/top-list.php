<div class="mdd">
  <a href="<?= site_url('notifications/') ?>" class="mdd-top"><?= $page_title ?></a>
<? if (count($notifications )==0): ?>
  <div class="mdd-message-body">
    <a href="<?= site_url('notifications/') ?>">
      <div class="mdd-message-text">There are no new notifications </div>
    </a>
  </div>
<? endif ?>
<? foreach ($notifications  as $notification):?>
  <div class="mdd-message">
    <div class="mdd-message-body">
      <a href="<?= site_url('notification/'.$notification->id) ?>">
        <div class="mdd-message-date"><?= dateShort($notification->date) ?></div><br/>
        <div class="mdd-message-sender"><?= $notification->body ?></div>
      </a>
    </div>
  </div>
<? endforeach ?>
</div>