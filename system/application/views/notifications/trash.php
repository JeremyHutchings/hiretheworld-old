<form id="messages-form" action="<?= site_url('messages/delete') ?>" method="post">
  <table class="span-24 last append-bottom">
    <tr>
      <th class="span-1"><?= form_checkbox('all',1,false,'id="all"') ?></th>
      <th class="span-19">Notification</th>
      <th class="span-4">Date</th>
    </tr>
  <? foreach($messages as $message): ?>     
    <tr class="read">
      <td><?= form_checkbox('message_id[]',set_value('message_id[]',$message->id),false,'class="checkbox"') ?></td>
      <td><a href="<?= site_url('notification/'.$message->id) ?>" title="view notification" class="notification"><?= $message->body ?></a></td>
      <td><?= dateShort($message->date) ?></td>
    </tr>
  <? endforeach ?>
  </table>
  <div class="span-3 append-bottom prepend-19 last">
    <a class="btn-delete action large" href="#">Delete</a>
  </div>
</form>
