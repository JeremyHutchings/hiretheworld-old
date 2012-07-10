<?
  $amount_unpaid_warn = $amount_unpaid + $amount_inescrow;

  if (!$assignment->job()->isFixed())
  {
    $amount_unpaid = 0;
    $amount_unpaid_warn = -1;
  }
?>
<div id="content" class="container end-contract">
  <div id="page-title" class="span-24 last prepend-top">
    <h1>Complete project with <?= $assignment->provider()->_html->displayName() ?></h1>
  </div>

  <form id="form" action="<?= site_url('freelance/assignments/endAssignment/'.$assignment->id) ?>" method="post">
    <div id="job-type" class="hidden"><?= $assignment->type() ?></div>
    <?= form_hidden('tax-rate', $assignment->taxRateNow()) ?>
    <?= form_hidden('fee-rate', $assignment->feeRateNow()) ?>
    <?= form_hidden('initial-remaining', $amount_unpaid + $amount_inescrow) ?>
    <?= form_hidden('amount-unpaid-warn', $amount_unpaid_warn) ?>
    <?= form_hidden('initial-unpaid', $initial_unpaid) ?>

    <div id="payment" class="block span-24 last frame grey">

      <div class="span-24 prepend-top last">
        <span class="span-6-5 prepend-3 last header-lg align-right">Contract Title:</span>
        <span class="required-spacer">&nbsp;</span>
        <div class="span-10 header-lg blue">
          <a href="<?= site_url('freelance/assignments/view/').$application->assignment()->id ?>"><?= $assignment->job()->_html->title ?></a>
        </div>
      </div>

      <div class="span-24 prepend-top last">
        <span class="span-6-5 prepend-3 last header-lg align-right">Freelancer:</span>
        <span class="required-spacer">&nbsp;</span>
        <div class="span-10 header-lg blue">
          <a href="<?= profileLink($assignment->provider()) ?>"><?= $assignment->provider()->_html->displayName() ?></a>
        </div>
      </div>

      <div class="span-24 prepend-top append-bottom last">
        <span class="span-6-5 prepend-3 last header-lg align-right">Reason for completing the contract:</span>
        <div class="span-10">
          <? foreach ($reasons as $reason): ?>
            <? if ($reason->id != 4): // 4 stands for rejected by freelancer ?>
            <div class="span-10 last">
              <div class="span-1 last ">
                <? // reason_id 1 (completed) is checked by default ?>
                <?= form_radio(array('name' => 'reason_id', 'id' => $reason->id, 'value' => $reason->id, 'checked' => ($reason->id == 1), 'class' => 'required')) ?>
              </div>
              <div class="span-9 last">
                <label for="<?= $reason->id ?>" style="font-weight:normal"><?= _htmltransform($reason->name) ?></label>
              </div>
            </div>
            <? endif ?>
          <? endforeach ?>
        </div>
      </div>

      <div class="span-22 prepend-1 append-1 prepend-top append-bottom"><hr /></div>

      <div class="span-24 append-bottom last">
        <?= form_label('Payment Amount:', '', array('class' => 'span-6-5 prepend-3 last align-right required')) ?>
        <span class="required-spacer-dollar-sign">*</span>
        <span class="dollar-sign">$</span>
        <div class="span-10">
          <?= form_input('amount_number', ($amount_unpaid + $amount_inescrow > 0) ? str_replace('$', '', money($amount_unpaid + $amount_inescrow)) : 0, 'class="forget required"') ?>
          <?= form_hidden('amount', $amount_unpaid + $amount_inescrow) ?>
          <div class="error_placement"><?= zenhelp('final-payment', 'The amount suggested in the \'Payment Amount\' field will pay out everything left in the contract terms.') ?></div>
          <div class="unpaid-warning hidden"><span><b>Warning</b>: This amount exceeds the remaining budget for this project.</span></div>
          <span class="unpaid-warning-amount hidden" id="unpaid-warning-amount"><?= money($amount_unpaid_warn + $amount_inescrow) ?></span>
          <div class="overpaid-warning hidden"><span>warning: overpayment by <span class="overpaid-warning-amount" id="overpaid-warning-amount"><?= money($amount_warn) ?> (from original contract terms)</span></span></div>
        </div>
      </div>

      <div class="span-24 last append-bottom<?= ($amount_inescrow > 0) ? '' : ' hidden' ?>" id="section-escrow">
        <span class="span-6-5 prepend-3 last align-right">- In Escrow:</span>
        <span class="span-2-5 align-right bold"><?= money($amount_inescrow) ?></span>
        <?= form_hidden('amount_inescrow', $amount_inescrow) ?>
        <?= zenhelp('inescrow', 'The full amount currently in escrow will be paid out when you end the contract.') ?>
      </div>

      <div class="span-17 prepend-7 append-bottom last hidden">
        <hr class="span-8" />
      </div>

      <div class="span-24 last append-bottom hidden">
        <span class="span-6-5 prepend-3 last align-right">Total Payment:</span>
        <span class="span-2-5 align-right bold" id="subtotal"><?= money($amount_unpaid) ?></span>
      </div>

      <div class="span-24 last append-bottom<?= ($assignment->feeRateNow() * $assignment->taxRateNow() > 0) ? '' : ' hidden' ?>">
        <span class="span-6-5 prepend-3 last align-right">+ Tax:</span>
        <span class="span-2-5 align-right bold" id="tax"><?= money($tax_amount) ?></span>
        <?= zenhelp('tax', 'Sorry! Employers based in Canada are required to pay provincial taxes on the success fee charged to freelancers. <a href="http://hiretheworld.zendesk.com/entries/20972133-death-and-taxes" target="_blank">Click here to learn more</a>.') ?>
      </div>

      <div class="span-17 prepend-7 append-bottom last<?= (($amount_unapproved > 0) || ($amount_inescrow > 0) || ($assignment->feeRateNow() * $assignment->taxRateNow() > 0)) ? '' : ' hidden' ?>">
        <hr class="span-8" />
      </div>

      <div class="span-24 last append-bottom<?= (($amount_unapproved > 0) || ($amount_inescrow > 0) || ($assignment->feeRateNow() * $assignment->taxRateNow() > 0)) ? '' : ' hidden' ?>">
        <span class="span-6-5 prepend-3 last align-right">Total Charged:</span>
        <span class="span-2-5 align-right bold" id="total-charge"><?= money($total) ?></span>
        <?= zenhelp(false, 'This amount will be charged to your HiretheWorld account. For more information about how your account will be charged, click <a href="http://hiretheworld.zendesk.com/entries/20892126-how-does-hiretheworld-charge-my-account" target="_blank">here</a>.') ?>
      </div>

      <? if( !$this->auth_user->isHacked() ): ?>
        <div class="span-24 prepend-top append-bottom last">
          <?= form_label($this->auth_user->question().' : ', 'answer', array('class' => 'span-6-5 prepend-3 last align-right required')) ?>
          <span class="required-spacer">*</span>
          <div class="span-10">
            <? if( !$this->auth_user->isHacked() ): ?>
              <?= form_password('answer', '', 'class="forget required"') ?>
            <? endif ?>
          </div>
        </div>
      <? endif ?>

      <div class="span-24 append-bottom last container" id="account-charged-message">
        <span class="span-6-5 prepend-3 last align-right">&nbsp;</span>
        <span class="required-spacer">&nbsp;</span>
        <div class="span-10">
          <?= form_checkbox('agree', '', false, 'class="required" id="agree"') ?>
          <span class="required">*</span>
          <?= form_label('I understand my account will be charged', 'agree') ?>
          <div class="error_placement"><?= zenhelp('contract', 'For more information about how your account will be charged, click <a href="http://hiretheworld.zendesk.com/entries/20892126-how-does-hiretheworld-charge-my-account" target="_blank">here</a>.') ?></div>
        </div>
      </div>

    </div>

    <div class="block span-24 prepend-top last">
      <div class="header header-xlg">
        <img class="avatar" itemprop="image" src="<?= $assignment->provider()->avatar() ?>" alt="<?= $assignment->provider()->_html->displayName() ?>" />
        Feedback for <?= $assignment->provider()->_html->displayName() ?>
      </div>

      <div class="content">
        <div class="span-10 last">
        <? foreach( $provider_ratings as $rating ): ?>
          <div class="span-10 last">
            <div class="span-5 last header-lg append-bottom">
              <?= _htmltransform($rating->name) ?>
            </div>
            <div class="span-5 last append-bottom">
              <? for( $i=1; $i<=5; $i++ ): ?>
                <?= form_radio('provider_rating['.$rating->id.']', $i, set_radio('provider_rating['.$rating->id.']', $i), 'class="rating required"') ?>
              <? endfor ?>
            </div>
          </div>
        <? endforeach ?>
        </div>

        <div class="span-13 last">
          <div class="header-lg">
            <?= form_label('Additional Comments:', 'comments_for_provider') ?><br/>
          </div>
          <?= form_textarea('comments_for_provider','') ?>
        </div>
      </div>
    </div>

    <div class="block span-24 last prepend-top">
      <div class="htw avatar">&nbsp;</div>
      <div class="header header-xlg">Feedback for HiretheWorld</div>

      <div class="content">
        <div class="span-10 last">
        <? foreach( $site_ratings as $rating ): ?>
          <div class="span-10 last">
            <div class="span-5 last header-lg append-bottom">
              <?= _htmltransform($rating->name) ?>
            </div>
            <div class="span-5 last append-bottom">
              <? for( $i=1; $i<=5; $i++ ): ?>
                <?= form_radio('site_rating['.$rating->id.']', $i, false,'class="rating required"') ?>
              <? endfor ?>
            </div>
          </div>
        <? endforeach ?>
        </div>

        <div class="span-13 last">
          <div class="header-lg">
            <?= form_label('Additional Comments:', 'site_comments') ?><br/>
          </div>
          <?= form_textarea('site_comments','') ?>
        </div>
      </div>
    </div>

    <div class="span-24 align-right last append-bottom prepend-top">
      <a class="action silver" href="<?= site_url('freelance/assignments/view/'.$assignment->id) ?>">Cancel</a>
      <a class="btn-submit action" id="btn-submit" href="#">Complete Project</a>
    </div>

  </form>
</div>
