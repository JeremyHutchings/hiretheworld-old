<div class="span-24 grey-background">
  <div class="span-22 prepend-1 append-1 prepend-top append-bottom last">
    <? foreach ($paying_users as $user => $current_payment): ?>
      <h3>Payment Received from <a href="<?= site_url('profile/'.$user) ?>"><?= $user ?></a></h3>
      <p>
        Payment of <?= money($current_payment['amount']); ?> came in:	
      </p>
      <p>
        Method: <?= $current_payment['method'] ?>
      </p>
      <p>
        Note: <?= $current_payment['note'] ?>
      </p>
    <? endforeach; ?>
  </div>
</div>
