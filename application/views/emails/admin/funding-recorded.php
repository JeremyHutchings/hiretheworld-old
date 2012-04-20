<div class="span-24 grey-background">
  <p>
    note: this is a type of ledger::fundUser success email, that is currently only used for paypal
  </p>
  <div class="span-22 prepend-1 append-1 prepend-top append-bottom last">
    <h3>Payment Recorded for <a href="<?= site_url('profile/' . $user_name) ?>"><?= $user_name ?></a></h3>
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
