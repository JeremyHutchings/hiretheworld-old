<form id="bid-change" name="bid-change" action="<?= site_url('freelance/applications/changeBidSubmit/'.$job->id) ?>" method="post" enctype="multipart/form-data">
  <div class = "span-11 last">
    <?= form_hidden('job_id',$job->id) ?>
    <?= form_hidden('provider_id',$application->id) ?>
    <?= form_hidden('upfront_payment','','class="forget"') ?>
    <?= form_hidden('htw-fee-percent',$assignment->feeRate()) ?>
    <div class = "span-11 last">
    <span class = "span-6"> Change your bid? (optional) </span>
    <span class = "align-right"> <?= form_input('bid','','class="number"') ?></span>
    </div>

    <div class = "span-11 last">
    <span class = "span-6"> Change your upfront payment? (optional) </span>
    <span class = "align-right"> <?= form_input('upfront_percent','','class="digits"') ?></span>
    </div>

    <div class = "span-11 last">
    <span class = "span-6"> Change estimated end date? </span>
    <span class = "align-right"> <?=form_input()?></span>
    </div>
  </div>
</form>


