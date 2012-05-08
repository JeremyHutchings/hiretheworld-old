<table class="records-list span-18">
  <thead class = "header">
    <tr>
      <th class="span-1 last">&nbsp;</th>
      <th class="span-3 last">To</th>
      <th class="span-10 last">Subject</th>
      <th class="span-4 last">Date</th>
    </tr>
  </thead>
  <tbody>

<? foreach($messages as $message): ?>
    <tr class="<?= ( $message->read == 0  && $message->sender_id != $user->id )? "new" : "read"  ?>">
      <td title="Delete Message"><a href="<?= site_url('messages/delete/'.$message->id) ?>"><img src="<?= site_url('application/images/icon/list-item-delete.png') ?>"></a></td>
      <td><a class="mdd-message-sender" href = " <?= site_url('profile/'._htmltransform($message->receiver)) ?>"><?= _htmltransform($message->receiver) ?></a></td>
      <td><a href="<?= site_url('messages/view/'.$message->id) ?>" title="View Thread"><?= _htmltransform($message->subject) ?></a></td>
      <td><?= date('M d, Y g:i A', strtotime($message->date_sent)) ?></td>
    </tr>
<? endforeach ?>
  </tbody>
</table>
