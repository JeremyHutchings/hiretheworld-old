<?
  $amount_unpaid_warn = $amount_unpaid;

  if (!$assignment->job()->isFixed())
  {
    $amount_unpaid = 0;
    $amount_unpaid_warn = -1;
  }
?>
<div id="content" class="container end-contract">
  <div id="page-title" class="span-24 last prepend-top">
    <h1>End Contract with <?= $assignment->provider()->_html->displayName() ?></h1>
  </div>

  <form id="form" action="<?= site_url('freelance/assignments/endAssignment/'.$assignment->id) ?>" method="post">
    <div id="job-type" class="hidden"><?= $assignment->job()->type ?></div>
    <?= form_hidden('tax-rate', $assignment->taxRateNow()) ?>
    <?= form_hidden('fee-rate', $assignment->feeRateNow()) ?>
    <?= form_hidden('initial-remaining', $amount_unpaid) ?>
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
        <span class="span-6-5 prepend-3 last header-lg align-right">Contractor:</span>
        <span class="required-spacer">&nbsp;</span>
        <div class="span-10 header-lg blue">
          <a href="<?= site_url('profile/').$assignment->provider()->_uri->user_name ?>"><?= $assignment->provider()->_html->displayName() ?></a>
        </div>
      </div>

      <div class="span-24 prepend-top append-bottom last">
        <span class="span-6-5 prepend-3 last header-lg align-right">Reason for closing the contract:</span>
        <span class="required-spacer">*</span>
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

      <div class="span-24 last append-bottom<?= ($amount_inescrow > 0) ? '' : ' hidden' ?>" id="section-escrow">
        <span class="span-6-5 prepend-3 last align-right">Already in Escrow:</span>
        <span class="span-2-5 align-right bold"><?= money($amount_inescrow) ?></span>
        <?= form_hidden('amount_inescrow', $amount_inescrow) ?>
        <a href="#" id="inescrow-help" class="zenhelp" title="The full amount currently in escrow will be paid out when you end the contract."></a>
      </div>

      <div class="span-24 append-bottom last">
        <?= form_label('Additional Payment:', '', array('class' => 'span-6-5 prepend-3 last align-right required')) ?>
        <span class="required-spacer-dollar-sign">*</span>
        <span class="dollar-sign">$</span>
        <div class="span-10">
          <?= form_input('amount_number', ($amount_unpaid > 0) ? str_replace('$', '', money($amount_unpaid)) : 0, 'class="forget required"') ?>
          <?= form_hidden('amount', $amount_unpaid) ?>
          <a href="#" id="final-payment-help" class="zenhelp" title="The amount suggested in the 'Additional Payment' field will pay out everything left in the contract terms."></a>
          <div class="unpaid-warning hidden"><span><b>Warning</b>: This amount exceeds the remaining budget for this project.</span></div>
          <span class="unpaid-warning-amount hidden" id="unpaid-warning-amount"><?= money($amount_unpaid_warn) ?></span>
          <div class="overpaid-warning hidden"><span>warning: overpayment by <span class="overpaid-warning-amount" id="overpaid-warning-amount"><?= money($amount_warn) ?> (from original contract terms)</span></span></div>
        </div>
      </div>

      <div class="span-24 last append-bottom<?= ($amount_unapproved > 0) ? '' : ' hidden' ?>" id="section-unapproved">
        <span class="span-6-5 prepend-3 last align-right">+ Outstanding Payment Requests:</span>
        <span class="span-2-5 align-right bold"><?= money($amount_unapproved) ?></span>
        <?= form_hidden('amount_unapproved', $amount_unapproved) ?>
        <a href="#" id="unapproved-help" class="zenhelp" title="You have <?= money($amount_unapproved) ?> in unapproved payment requests.  If you end the contract now, <?= money($amount_unapproved) ?> will be paid out to the freelancer.  You may <a href=&quot;<?= site_url('freelance/assignments/payments/'.$assignment->id) ?>&quot;>go back to the workroom</a> to decline payment requests.  Remember that you may only decline payment requests that cannot be funded from escrow."></a>
      </div>

      <div class="span-24 last append-bottom<?= ($assignment->feeRateNow() * $assignment->taxRateNow() > 0) ? '' : ' hidden' ?>">
        <span class="span-6-5 prepend-3 last align-right">+ Tax:</span>
        <span class="span-2-5 align-right bold" id="tax"><?= money($tax_amount) ?></span>
        <a href="#" id="tax-help" class="zenhelp" title="Sorry! Employers based in Canada are required to pay provincial taxes on the success fee charged to contractors. <a href=&quot;http://hiretheworld.zendesk.com/entries/20972133-death-and-taxes&quot; target=&quot;_blank&quot;>Click here to learn more</a>."></a>
      </div>

      <div class="span-17 prepend-7 append-bottom last">
        <hr class="span-8" />
      </div>

      <div class="span-24 last append-bottom<?= (($amount_unapproved > 0) || ($amount_inescrow > 0) || ($assignment->feeRateNow() * $assignment->taxRateNow() > 0)) ? '' : ' hidden' ?>">
        <span class="span-6-5 prepend-3 last align-right">Total Charged:</span>
        <span class="span-2-5 align-right bold" id="total-charge"><?= money($total) ?></span>
      </div>

      <? if( !$this->auth_user->isHacked() ): ?>
        <div class="span-24 prepend-top append-bottom last">
          <?= form_label($this->auth_user->securityQuestion()->question.' : ', 'answer', array('class' => 'span-6-5 prepend-3 last align-right required')) ?>
          <span class="required-spacer">*</span>
          <div class="span-10">
            <? if( !$this->auth_user->isHacked() ): ?>
              <?= form_password('answer', '', 'class="forget required"') ?>
            <? endif ?>
          </div>
        </div>
      <? endif ?>

      <div class="span-24 append-bottom last">
        <span class="span-6-5 prepend-3 last align-right">&nbsp;</span>
        <span class="required-spacer">&nbsp;</span>
        <div class="span-10">
          <?= form_checkbox('agree', '', false, 'class="required" id="agree"') ?>
          <span class="required">*</span>
          <?= form_label('I understand my account will be charged', 'agree') ?>
          <a href="#" id="contract-help" class="zenhelp" title="For more information about how your account will be charged, click <a href=&quot;http://hiretheworld.zendesk.com/entries/20892126-how-does-hiretheworld-charge-my-account&quot; target=&quot;_blank&quot;>here</a>."></a>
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
      <a class="btn-submit action" id="btn-submit" href="#">End Contract</a>
    </div>

  </form>
</div>
