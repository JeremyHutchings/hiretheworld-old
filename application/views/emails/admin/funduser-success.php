<div class="span-24 grey-background">
  <div class="span-22 prepend-1 append-1 prepend-top append-bottom last">
    <h3>Payment Received from <a href="<?= site_url('profile/' . $user_name) ?>"><?= $user_name ?></a></h3>
    <p>
      Payment of <?= money($amount); ?> came in:
    </p>
    <p>
      Method: <?= $method ?>
    </p>
    <p>
      Note: <?= $note ?>
    </p>
    <p>
      Currency: <?= $currency ?>
    </p>
    <p>
      Invoice id: <?= $invoice_id ?>
    </p>
  </div>
</div>
