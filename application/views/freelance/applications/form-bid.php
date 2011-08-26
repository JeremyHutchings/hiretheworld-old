<form id="bid-change" name="bid-change" action="<?= HTW.'freelance/applications/changeBidSubmit/'.$job->id ?>" method="post" enctype="multipart/form-data">
  <div class="span-23 note">
    <div id="bid-change-left" class="span-7">
      <div class="span-7 last append-bottom">
        <div class="span-4 align-right header-lg">
          Employer's Budget:
        </div>
        <div class="span-3 header-lg last">
          <?= money($job->budget) ?>
        </div>
      </div>

      <div class="span-7 last">
        <div class="span-4 align-right">
          <?= form_label('- HiretheWorld fee (' . $job->feeRate() * 100 . '%)') ?>:
        </div>
        <div class="span-3 last">
          <?= money($job->fee()) ?>
        </div>
      </div>

      <div class="span-7 last"><hr /></div>

      <div class="span-7 last append-bottom">
        <div class="span-4 align-right">
          <?= form_label('Paid to You') ?>:
        </div>
        <div class="span-3 last">
          <?= money($job->budget - $job->fee()) ?>
        </div>
      </div>
    </div>
    
    <div id="bid-change-right" class="span-14">
      <?= form_hidden('job_id',$job->id) ?>
      <?= form_hidden('provider_id',$application->id) ?>
      <?= form_hidden('upfront_payment','','class="forget"') ?>
      <?= form_hidden('htw-fee-percent',$assignment->feeRate()) ?>

      <div class="span-14 last append-bottom">
        <div class="span-4 align-right header-lg">
          <?= form_label('Your Bid $','bid') ?>
        </div>
        <div class="span-5 append-3 last">
          <?= form_input('bid',number_format($application->bid, 2, '.', ''),'class="span-3 required number"') ?>
        </div>
      </div>

      <div class="span-14 last">
        <div class="span-4 align-right">
          <?= form_label('- HiretheWorld fee (' . $job->feeRate() * 100 . '%)') ?>
        </div>
        <div class="span-3" id="htw-fee">
          <?= money(0) ?>
        </div>
      </div>
      <div class="span-14 last">
        <div class="span-7 prepend-1">
          <hr />
        </div>
      </div>

      <div class="span-14 last append-bottom">
        <div class="span-4 align-right">
          <?= form_label('Paid to You') ?>
        </div>
        <div class="span-3" id="paid-to-contractor">
          <?= money($application->paidToContractor()) ?>
        </div>
      </div>

      <? if ($job->isFixed()): ?>
        <div class="span-14 last append-bottom prepend-top">
          <div class="span-4 align-right header-lg">
            <?= form_label('Upfront Payment','upfront_payment') ?>
            <br/>
            <span class="hint">(optional)</span>
          </div>
          <div class="span-6 last">
            <?= form_input('upfront_percent',$application->bid == 0 ? 0 : $application->upfrontPaymentPercent(),'class="span-3 digits"') ?><strong>%</strong>
            <br />
            <span class="hint left">You can limit your risk by requiring an upfront payment. <!--a href="#" title="help text here">What is an upfront payment</a></span-->
          </div>
          <div class="span-3" id="upfront-amount">
            <?= money(0) ?>
          </div>
        </div>
      <? endif ?>
      
      <div class="span-14 last append-bottom">
        <div class="span-4 align-right header-sm">
          <?= form_label('Estimated Delivery','delivery') ?>
        </div>
        <div class="span-10 last">
          <?= form_dropdown('delivery',$deliveries,$application->delivery,'class="span-7 last required"') ?>
        </div>
      </div>

      <div class="span-10 prepend-4 last append-bottom">
        <a class="btn-submit action large" href="#">Update My Bid</a>
      </div>
    </div>

  </div>
</form>
