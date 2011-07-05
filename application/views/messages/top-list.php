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
      <? if ($auth_user->htwApproved()): ?>
        <img src="<?= $auth_user->htwApprovedBadge()->small_url(); ?>" class="approval_badge" id="top-list"/>
      <? endif ?>
    </div>
    <div class="mdd-message-body">
      <a href="<?= site_url('messages/view/'.$message->id) ?>">
        <div class="mdd-message-sender"><?= $message->sender ?></div>
        <div class="mdd-message-date"><?= dateShort($message->date_sent) ?></div><br/>
        <div class="mdd-message-text"><?= $message->body ?></div>
      </a>
    </div>
  </div>
<? endforeach ?>
</div>