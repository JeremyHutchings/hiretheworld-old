<? if (count($notifications) > 0): ?>
<table>
<tbody>
  <tr></tr>
  <? foreach($notifications as $notification): ?>
  <tr class="<?= ( $notification->read == 0 )? "new" : "read"  ?>">
    <td title="Delete Notification"><a href="<?= site_url('notifications/delete/'.$notification->id) ?>"><img src="<?= HTW.'system/application/images/icon/list-item-delete.png' ?>"></a></td>
    <td class="span-19"><a href="<?= HTW.'notification/'.$notification->id ?>" title="view notification"><?= $notification->body ?></a></td>
    <td><?= date('M d, Y g:i A', strtotime($notification->date)) ?></td>
  </tr>
  <? endforeach ?>
</tbody>
</table>
<? else: ?>
<p>There are no notifications</p>
<? endif ?>