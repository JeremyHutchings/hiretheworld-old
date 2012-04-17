<div class="mdd">
  <a href="<?= site_url('messages/') ?>" class="mdd-top"><?= $page_title ?></a>
<? if (count($messages)==0): ?>
  <div class="mdd-message-body">
    <a href="<?= site_url('messages/') ?>">
      <div class="mdd-message-text">There are no new messages</div>
    </a>
  </div>
<? endif ?>
<? foreach ($messages as $message): $auth_user->read($message->sender_id);?>
  <div class="mdd-message">
    <div class="mdd-message-avatar">
      <img src="<?= $auth_user->avatar(50) ?>" />
      <? $badge = $auth_user->getBadge('htw-approved') ?>
      <? if ($badge): ?>
        <img src="<?= $badge->small_url(); ?>" class="approval_badge" id="top-list"/>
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