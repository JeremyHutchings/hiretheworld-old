<div class="span-24" id="hire-form-div">
  <div class="span-24 last" id="form-header">
    <div class="span-23 prepend-1 last">Hire <?= $candidate->_html->displayName() ?></div>
  </div>
  <div class="span-24 last" id="form">
    <form id="hire" method="post" action="<?= HTW.'freelance/applications/hireSubmit' ?>">
      <div class="span-15 last append-bottom prepend-top">
        <div class="span-4 align-right header-sm">
          <?= form_label('Leave this job Open',job::$_STATUS['open']) ?>
        </div>
        <div class="span-1 last">
          <?= form_radio(array('name'=>'status','id'=>job::$_STATUS['open'],'value'=>job::$_STATUS['open'])) ?>
        </div>
        <div class="span-3 align-right header-sm">
          <?= form_label('Close this job',job::$_STATUS['closed']) ?>
        </div>
        <div class="span-1 last">
          <?= form_radio(array('name'=>'status','id'=>job::$_STATUS['closed'],'value'=>job::$_STATUS['closed'],'checked'=>true)) // Setting default to closed ?>
        </div>
      </div>
      <div class="span-15 last append-bottom">
        <div class="span-4 align-right header-sm">
          <?= form_label('Contractor\'s Title') ?>:
        </div>
        <div class="span-11 last">
          <?= form_input('provider_title','','class="required span-10"') ?>
        </div>
      </div>
      <div class="span-24 last append-bottom">
        <div class="span-4 align-right header-sm">
          <?= form_label('Message') ?>:
        </div>
        <div class="span-19 align-right header-sm">
          <?= form_textarea('body',set_value('body'),'class="span-19 grey-background required"') ?>
        </div>
      </div>
      <div class="span-8 last">
      <? if( $job->isFixed() ): ?>
        <div class="span-8 last">
          <div class="span-4 align-right header-sm">
            <?= form_label('Upfront payment') ?>:
          </div>
          <div id="upfront_payment" class="span-4 last">
            <?= $candidate->upfrontPayment() ?>
          </div>
        </div>
        <? if( $job->owner()->paysTax() ): ?>
          <div class="span-8 last">
            <div class="span-4 align-right header-sm">
              <?= form_label('+ Tax') ?> 
            </div>
            <div class="span-4 last">
              <?= money($candidate->upfront_payment * $feeRate * $taxRate) ?>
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
              <?= money($candidate->upfront_payment * ( 1 + $feeRate * $taxRate )) ?>
            </div>
          </div>
        <? endif ?>
      <? endif ?>
      <div class="span-8 last">
        <div class="span-4 align-right header-sm">
        <?= form_label('Total contract amount') ?>:
        </div>
        <div id="total_charge" class="span-4 last">
          <?= $candidate->bid('short') ?>
        </div>
      </div>
      <? if( $job->owner()->paysTax() ): ?>
        <div class="span-8 last">
          <div class="span-4 align-right header-sm">
            <?= form_label('+ Tax') ?> 
          </div>
          <div class="span-4 last">
            <?= money($candidate->bid * $feeRate * $taxRate) ?>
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
            <?= money($candidate->bid * ( 1 + $feeRate * $taxRate )) ?>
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
          <div class="span-6 header-xlg"><?= $candidate->delivery() ?></div>
          <? if($job->isFixed()): ?>
            <div class="span-4 last header-xlg"><?= $candidate->bid('short') ?></div>
            <div class="span-4 last big-text header-xlg"><?= $candidate->upfrontPayment() ?></div>
          <? else: ?>
            <div class="span-8 last header-xlg"><?= $candidate->bid('short') ?></div>
          <? endif ?>
        </div>
      </div>
      <?= form_hidden('provider_id',$candidate->id) ?>
      <?= form_hidden('job_id',$job->id) ?>
      <div class="span-24 last append-bottom prepend-top">
        <div class="span-6 prepend-14"><a class="btn-submit action" href="#">Offer Job to Contractor</a></div>
        <div class="span-3"><a class="btn-back action" href="<?= HTW.'freelance/applications/view/'.$job->id.'/'.$candidate->provider_id ?>">Cancel</a></div>
      </div>
    </form>
  </div>
</div>
