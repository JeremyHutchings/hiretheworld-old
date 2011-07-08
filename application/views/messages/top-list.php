<div class="mdd">
  <a href="<?= HTW.'messages/' ?>" class="mdd-top"><?= $page_title ?></a>
<? if (count($messages)==0): ?>
  <div class="mdd-message-body">
    <a href="<?= HTW.'messages/' ?>">
      <div class="mdd-message-text">There are no new messages</div>
    </a>
  </div>
<? endif ?>
<? foreach ($messages as $message): $auth_user->read($message->sender_id);?>
  <div class="mdd-message">
    <div class="mdd-message-avatar">
      <img src="<?= $auth_user->avatar() ?>" />
      <? $badge = $auth_user->htwApproved() ?>
      <? if ($badge): ?>
        <img src="<?= $badge->small_url(); ?>" class="approval_badge" id="top-list"/>
      <? endif ?>
    </div>
    <div class="mdd-message-body">
      <a href="<?= site_url('messages/view/'.$message->id) ?>">
        <?= get_class ($message) ?>
        <div class="mdd-message-sender"><?= _htmltransform($message->sender) ?></div>
        <div class="mdd-message-date"><?= dateShort($message->date_sent) ?></div><br/>
        <div class="mdd-message-text"><?= _htmltransform($message->body) ?></div>
      </a>
    </div>
  </div>
<? endforeach ?>
</div>