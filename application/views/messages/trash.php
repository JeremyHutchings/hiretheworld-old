<table class="records-list span-24">
  <thead class = "header">
    <tr>
      <th class="span-4 last">From</th>
      <th class="span-4 last">To</th>
      <th class="span-12 last">Subject</th>
      <th class="span-4 last">Date</th>
    </tr>
  </thead>
  <tbody>
    
<? foreach($messages as $message): ?>     
    <tr class="<?= ( $message->read == 0  && $message->sender_id != $user->id )? "new" : "read"  ?>">
      <td><div class="mdd-message-sender"><?= _htmltransform($message->sender) ?></div></td>
      <td><div class="mdd-message-sender"><?= _htmltransform($message->receiver) ?></div></td>
      <td><a href="<?= HTW.'messages/view/'.$message->id ?>" title="View Thread"><?= _htmltransform($message->subject) ?></a></td>
      <td><?= date('M d, Y g:i A', strtotime($message->date_sent)) ?></td>
    </tr>
<? endforeach ?>
  </tbody>
</table>
