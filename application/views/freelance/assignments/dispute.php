<div id="contract-terms" class="span-18 prepend-1 append-bottom">
  <span class="span-12 last header-lg">
    Dispute Payment Request
  </span>

  <span class="span-12 last">
    Please describe the situation and the desired outcome.
  </span>

  <div class="span-12 last">
    <?= form_textarea('note', '', 'class="dispute-note"') ?>
  </div>

  <div class="span-10 prepend-top append-bottom">
    <a class="action small last right" href="#" id="btn-submit">Submit</a>
    <a class="action small silver right" href="<?= site_url('freelance/assignments/payments/' . $assignment->id) ?>">Cancel</a>
  </div>

</div>
