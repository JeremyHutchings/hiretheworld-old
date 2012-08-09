<? if (count($notifications) > 0): ?>
<? // LIST CONTENT ?>
<table class="records-list">
  <tbody>
  <? foreach($notifications as $notification): ?>
  <tr>
    <td class="span-1 <?= $notification->read ? '' : 'bold' ?>">
      <a href="<?= site_url('notifications/delete/'.$notification->id) ?>" title="Delete Notification" class="icon-delete delete"></a>
    </td>
    <td class="span-13 <?= $notification->read ? '' : 'bold' ?>">
      <a href="<?= site_url('notification/'.$notification->id) ?>" title="view notification" class="notification"><?= _htmltransform($notification->body) ?></a>
    </td>
    <td class="span-3">
        <?= dateShort( $notification->date ) ?>
    </td>
  </tr>
  <? endforeach ?>
  </tbody>
</table>

<? else: ?>
  <p>There are no notifications</p>
<? endif ?>
