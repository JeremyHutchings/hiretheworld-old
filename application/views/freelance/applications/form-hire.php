<? foreach( $assets['style_sheets'] as $sheet ): ?>
  <link rel="stylesheet" type="text/css" href="<?= HTW.'application/css/'.$sheet ?>" media="all" />
<? endforeach ?>
<? foreach( $assets['scripts'] as $sheet ): ?>
  <script type="text/javascript" src="<?= HTW.'application/scripts/'.$sheet ?>"></script> 
<? endforeach ?>
<div class="span-16" id="hire-form-div">
  <div class="span-16 last" id="form-header">
    <div class="span-15 prepend-1 last">Hire <?= $candidate->_html->displayName() ?></div>
  </div>
  <div class="span-16 last" id="form">
    <form id="hire" method="post" action="<?= HTW.'freelance/applications/hireSubmit' ?>">
      <div class="span-15 last append-bottom prepend-top">
        <div class="span-4 align-right header-sm">
          <?= form_label('Contractor\'s Title') ?>:
        </div>
        <div class="span-11 last">
          <?= form_input('provider_title','','class="required span-10"') ?>
        </div>
      </div>
      <? if($job->isFixed()): ?>
        <div class="span-15 last">
          <div class="span-4 align-right header-sm">
            <?= form_label('Upfront payment') ?>:
          </div>
          <div id="upfront_payment" class="span-11 last">
            <?= $application->upfrontPayment() ?>
          </div>
        </div>
      <? endif ?>
      <? if( $job->owner()->paysTax() ): ?>
        <div class="span-15 last">
          <div class="span-4 align-right header-sm">
            <?= form_label('+ Tax') ?> 
          </div>
          <div class="span-11 last">
            <?= money($application->upfront_payment * $feeRate * $taxRate) ?>
          </div>
        </div>
        <div class="span-5 prepend-1 append-9 last">
          <hr />
        </div>
        <div class="span-15 last append-bottom">
          <div class="span-4 align-right header-sm">
            <?= form_label('Charged to you') ?> 
          </div>
          <div class="span-11 last">
            <?= money($application->upfront_payment * ( 1 + $feeRate * $taxRate )) ?>
          </div>
        </div>
      <? endif ?>
      <div class="span-15 last">
        <div class="span-4 align-right header-sm">
        <?= form_label('Total contract amount') ?>:
        </div>
        <div id="total_charge" class="span-11 last">
          <?= $application->bid('short') ?>
        </div>
      </div>
      <? if( $job->owner()->paysTax() ): ?>
        <div class="span-15 last">
          <div class="span-4 align-right header-sm">
            <?= form_label('+ Tax') ?> 
          </div>
          <div class="span-11 last">
            <?= money($application->bid * $feeRate * $taxRate) ?>
          </div>
        </div>
        <div class="span-5 prepend-1 append-9 last">
          <hr />
        </div>
        <div class="span-15 last append-bottom">
          <div class="span-4 align-right header-sm">
            <?= form_label('Charged to you') ?> 
          </div>
          <div class="span-11 last">
            <?= money($application->bid * ( 1 + $feeRate * $taxRate )) ?>
          </div>
        </div>
      <? endif ?>
      <?= form_hidden('provider_id',$application->provider_id) ?>
      <?= form_hidden('job_id',$job->id) ?>
      <div class="span-16 last append-bottom prepend-top">
        <div class="span-6 prepend-6"><a class="btn-submit action large" href="#">Offer Job to Contractor</a></div>
        <div class="span-3"><a class="btn-back action large" href="<?= HTW.'freelance/applications/view/'.$job->id.'/'.$application->provider_id ?>">Cancel</a></div>
      </div>
    </form>
  </div>
</div>
