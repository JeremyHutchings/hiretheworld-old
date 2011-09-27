<table class="records-list span-19">
  <thead class = "header">
    <tr>
      <th class="span-3 last">From</th>
      <th class="span-3 last">To</th>
      <th class="span-9 last">Subject</th>
      <th class="span-4 last">Date</th>
    </tr>
  </thead>
  <tbody>
    
<? foreach($messages as $message): ?>     
    <tr class="<?= ( $message->read == 0  && $message->sender_id != $user->id )? "new" : "read"  ?>">
      <td ><a class="mdd-message-sender" href = " <?= site_url('profile/'._htmltransform($message->sender)) ?>"><?= _htmltransform($message->sender) ?></a></td>
      <td><a class="mdd-message-sender" href = " <?= site_url('profile/'._htmltransform($message->receiver)) ?>"><?= _htmltransform($message->receiver) ?></a></td>
      <td><a href="<?= HTW.'messages/view/'.$message->id ?>" title="View Thread"><?= _htmltransform($message->subject) ?></a></td>
      <td><?= date('M d, Y g:i A', strtotime($message->date_sent)) ?></td>
    </tr>
<? endforeach ?>
  </tbody>
</table>
