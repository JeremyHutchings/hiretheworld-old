<div class="span-24" id="hire-form-div">
  <div class="span-24 last" id="form-header">
    <div class="span-23 prepend-1 last">Hire <?= $candidate->_html->displayName() ?></div>
  </div>
  <div class="span-24 last" id="form">
    <form id="hire" action="<?= HTW.'freelance/applications/hireSubmit' ?>" method="post" enctype="multipart/form-data">
      <div class="span-20 last prepend-top">
        <div class="span-4 align-right header-sm">
          <?= form_label('Contractor\'s Title') ?>:
        </div>
        <div class="span-16 last">
          <?= form_input('provider_title','','class="required span-13"  maxlength = "100"') ?>
        </div>
      </div>
      <div class="span-20 last">
        <div class="span-4 append-bottom"> </div>
        <div class="span-16 last">
          <p class="small">Give your new hire a fitting position title. This title will help to differentiate between multiple contracts.</p>
        </div>
      </div>
      <div class="span-24 last append-bottom">
        <div class="span-4 align-right header-sm">
          <?= form_label('Message') ?>:
        </div>
        <div class="span-19 align-right header-sm">
          <?= form_textarea('body',set_value('body'),'class="span-19 grey-background required"') ?>
        </div>
        <div class="span-4 align-right header-sm">
          <?= form_label('Attachment','attachment') ?>
        </div>
        <div class="span-17 last">
          <?= form_upload('attachment') ?>
          <br /><br />&nbsp;Files may not be over the size of 4 MB
        </div>
      </div>
      <div class="span-8 last">
      <? if( $job->isFixed() ): ?>
        <div class="span-8 last">
          <div class="span-4 align-right header-sm">
            <?= form_label('Upfront payment') ?>:
          </div>
          <div id="upfront_payment" class="span-4 last">
            <?= $application->upfrontPayment() ?>
          </div>
        </div>
        <? if( $job->owner()->paysTax() ): ?>
          <div class="span-8 last">
            <div class="span-4 align-right header-sm">
              <?= form_label('+ Tax') ?> 
            </div>
            <div class="span-4 last">
              <?= money($application->upfront_payment * $feeRate * $taxRate) ?>
            </div>
          </div>
          <div class="span-5 prepend-1 append-9 last">
            <hr />
          </div>
          <div class="span-8 last append-bottom">
            <div class="span-4 align-right header-sm">
              <?= form_label('Charged to you') ?> 
            </div>
            <div class="span-4 last">
              <?= money($application->upfront_payment * ( 1 + $feeRate * $taxRate )) ?>
            </div>
          </div>
        <? endif ?>
      <? endif ?>
      <div class="span-8 last">
        <div class="span-4 align-right header-sm">
        <?= form_label('Total contract amount') ?>:
        </div>
        <div id="total_charge" class="span-4 last">
          <?= $application->bid('short') ?>
        </div>
      </div>
      <? if( $job->owner()->paysTax() ): ?>
        <div class="span-8 last">
          <div class="span-4 align-right header-sm">
            <?= form_label('+ Tax') ?> 
          </div>
          <div class="span-4 last">
            <?= money($application->bid * $feeRate * $taxRate) ?>
          </div>
        </div>
        <div class="span-5 prepend-1 append-9 last">
          <hr />
        </div>
        <div class="span-8 last append-bottom">
          <div class="span-4 align-right header-sm">
            <?= form_label('Charged to you') ?> 
          </div>
          <div class="span-4 last">
            <?= money($application->bid * ( 1 + $feeRate * $taxRate )) ?>
          </div>
        </div>
      <? endif ?>
      </div>
      <div class="span-14 note">
        <div class="span-6 header-lg"><strong>Contract Terms:</strong></div>
        <div class="span-14 prepend-top">
          <div class="span-6 header-lg"><strong>Estimated Delivery:</strong></div>
          <? if($job->isFixed()): ?>
            <div class="span-4 last header-lg"><strong>Their Bid:</strong></div>
            <div class="span-4 last header-lg"><strong>Upfront Payment:</strong></div>
          <? else: ?>
            <div class="span-8 last header-lg"><strong>Their Bid:</strong></div>
          <? endif ?>
        </div>
        <div class="span-14 append-bottom">
          <div class="span-6 header-xlg"><?= $application->delivery() ?></div>
          <? if($job->isFixed()): ?>
            <div class="span-4 last header-xlg"><?= $application->bid('short') ?></div>
            <div class="span-4 last big-text header-xlg"><?= $application->upfrontPayment() ?></div>
          <? else: ?>
            <div class="span-8 last header-xlg"><?= $application->bid('short') ?></div>
          <? endif ?>
        </div>
      </div>
      <?= form_hidden('provider_id', $application->provider_id) ?>
      <?= form_hidden('job_id', $job->id) ?>
      <div class="span-24 prepend-top">
        <div class="span-3 align-right last">
          <?= form_radio(array('name' => 'accept_applications', 'id' => 'posting_open', 'value' => 1)) ?>
        </div>
        <div class="span-11 header-sm">
          <?= form_label('I would like to keep this job posting open to hire more contractors', 'posting_open') ?>
        </div>
      </div>
      <div class="span-24">
        <div class="span-3 align-right last">
          <?= form_radio(array('name' => 'accept_applications', 'id' => 'posting_close', 'value' => 0, 'checked' => true)) // Setting default to open ?>
        </div>
        <div class="span-11 header-sm">
          <?= form_label('I would like to close this job posting, I have all the contractors I need', 'posting_close') ?>
        </div>
      </div>
      <div class="span-24 last append-bottom">
        <div class="span-6 prepend-14"><a class="btn-submit action" href="#">Offer Job to Contractor</a></div>
        <div class="span-3"><a class="btn-back action" href="<?= HTW.'freelance/applications/view/'.$job->id.'/'.$application->provider_id ?>">Cancel</a></div>
      </div>
    </form>
  </div>
</div>
