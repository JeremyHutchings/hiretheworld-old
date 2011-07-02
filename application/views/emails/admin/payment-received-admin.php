<div class="span-24 grey-background">
  <div class="span-22 prepend-1 append-1 prepend-top append-bottom last">
    <h3>Payment Received</h3>
    <p>
      Woot boys. Payment of <?= money($payment->amount) ?> came in:	
    </p>
    <p>
      Method: <?= $payment->source()->cardType() ?>
    </p>
    <p>
      Note: <?= $payment->note ?>
    </p>
    <p>
	    <strong><em><a href="<?= site_url() ?>">HiretheWorld</a></em></strong>
    </p>
  </div>
</div>
