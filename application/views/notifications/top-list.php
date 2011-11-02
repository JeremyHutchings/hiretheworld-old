<div class="mdd">
  <a href="<?= site_url('notifications/') ?>" class="mdd-top"><?= $page_title ?></a>
  <? if (count($notifications )==0): ?>
    <div class="mdd-message-body">
      <a href="<?= site_url('notifications/') ?>">
        <div class="mdd-message-text">There are no new notifications </div>
      </a>
    </div>
  <? endif ?>
  <table>
  <? foreach ($notifications  as $notification):?>
    <tr class="mdd-message">
      <td class="mdd-message-body">
        <a href="<?= site_url('notification/'.$notification->id) ?>">
          <div class="mdd-message-date"><?= dateShort($notification->date) ?></div><br/>
          <div class="mdd-message-sender"><?= $notification->body ?></div>
        </a>
      </td>
    </tr>
  <? endforeach ?>
  </table>
</div>