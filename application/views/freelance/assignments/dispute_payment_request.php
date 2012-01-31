<div id="contract-terms" class="span-18 prepend-1 append-bottom">
  <form id="dispute-form" action="<?= site_url("freelance/assignments/processDisputePaymentRequest/{$assignment->id}/$transaction_id") ?>" method="post">
    <?= form_hidden('source_id', $assignment->id, 'class="forget"') ?>

    <span class="span-12 last header-lg">
      Dispute Payment Request
    </span>

    <span class="span-12 last hint">
      Please describe the situation and the desired outcome.
    </span>

    <div class="span-12 last">
      <?= form_textarea('note', '', 'class="dispute-note required"') ?>
    </div>

    <div class="span-10 prepend-top append-bottom">
      <a class="action small last right" href="#" id="btn-submit">Submit</a>
      <a class="action small silver right" href="<?= site_url('freelance/assignments/payments/' . $assignment->id) ?>">Cancel</a>
    </div>
  </form>
</div>
