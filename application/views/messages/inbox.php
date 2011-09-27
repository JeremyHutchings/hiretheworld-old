<table class="span-24 records-list">
  <thead class = "header">
    <tr>
      <th class="span-1 last">&nbsp;</th>
      <th class="span-4 last">From</th>
      <th class="span-15 last">Subject</th>
      <th class="span-4 last">Date</th>
    </tr>
  </thead>
  <tbody>
    
      <? foreach($messages as $message): ?>     
          <tr class="<?= ( $message->read == 0  && $message->sender_id != $user->id )? "new" : "read"  ?>">
            <td title="Delete Message"><a href="<?= HTW.'messages/delete/'.$message->id ?>"><img src="<?= HTW.'application/images/icon/list-item-delete.png' ?>"></a></td>
            <td><div class="mdd-message-sender"><?= ($message->sender_id==$user->id)?_htmltransform($message->receiver):_htmltransform($message->sender) ?></div></td>
            <td><a href="<?= HTW.'messages/view/'.$message->id ?>" title="View Thread"><?= _htmltransform($message->subject) ?></a></td>
            <td><?= date('M d, Y g:i A', strtotime($message->date_sent)) ?></td>
          </tr>
      <? endforeach ?>
  </tbody>
</table>
