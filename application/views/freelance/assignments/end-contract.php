<?
  if ($assignment->job()->isHourly())
  {
    $amount_unpaid = 0;
  }

  $amount_unpaid = ($amount_unpaid > 0) ? $amount_unpaid : 0;
?>
<div id="content" class="container end-contract">
  <div id="page-title" class="span-24 last prepend-top">
    <h1>End Contract with <?= $assignment->provider()->_html->displayName() ?></h1>
  </div>

  <form id="form" action="<?= site_url('freelance/assignments/endAssignment/'.$assignment->id) ?>" method="post">
    <?= form_hidden('fee-rate', $assignment->feeRate()) ?>
    <?= form_hidden('tax-rate', $assignment->taxRate()) ?>
    <?= form_hidden('initial-remaining', $amount_unpaid) ?>

    <div id="payment" class="block span-24 last frame grey">
      <div class="span-8 header-lg align-right prepend-top">Contract Title:</div>
      <div class="span-16 last header-lg prepend-top">
        <a href="<?= site_url('freelance/assignments/view/').$application->assignment()->id ?>"><?= $assignment->job()->_html->title ?></a>
      </div>

      <div class="span-8 header-lg align-right prepend-top">Contractor:</div>
      <div class="span-16 last header-lg blue prepend-top">
        <a href="<?= site_url('profile/').$assignment->provider()->_uri->user_name ?>"><?= $assignment->provider()->_html->displayName() ?></a>
      </div>

      <div class="span-8 header-lg align-right prepend-top">
        Reason for closing the contract:
      </div>
      <div class="span-16 last prepend-top">
        <? foreach( $reasons as $reason ): ?>
          <? if( $reason->id != 4 ): // 4 stands for rejected by freelancer ?>
          <div class="span-13 last">
            <div class="span-1 last ">
              <?= form_radio(array('name'=>'reason_id', 'id'=>$reason->id, 'value'=>$reason->id,'checked'=>false, 'class'=>'required')) ?>
            </div>
            <div class="span-12 last">
              <label for="<?=$reason->id ?>" style="font-weight:normal"><?= _htmltransform($reason->name) ?></label>
            </div>
          </div>
          <? endif ?>
        <? endforeach ?>
      </div>

      <div class="span-22 prepend-1 append-1 prepend-top"><hr /></div>

      <div class="span-20 prepend-2 append-2 prepend-top">
        <? if (($assignment->job()->isFixed()) && ($amount_unpaid > 0)): ?>
          <p>You have <strong><?= money($amount_unpaid) ?></strong> remaining in your contract agreements for payment.</p>
        <? endif ?>

        <? if (($amount_unpaid > 0) && ($amount_unapproved > 0)): ?>
          <p>In addition to your final payment, you also have <strong><?= money($amount_unapproved) ?></strong> in outstanding escrow and payment requests.  These will automatically be approved and transferred to the contractor with your final payment.</p>
        <? elseif ($amount_unapproved > 0): ?>
          <p>You have <strong><?= money($amount_unapproved) ?></strong> in outstanding escrow and payment requests.  These will automatically be approved with your final payment.</p>
        <? endif ?>
        <p>Please enter your password to give the final payment and/or enter an amount you wish to pay.</p>
      </div>

      <div class="span-24 prepend-top append-bottom last">
        <?= form_label('Final Payment:', '', array('class'=>'span-4 prepend-4 last align-right required')) ?>
        <span class="required-spacer-dollar-sign">*</span>
        <span class="dollar-sign">$</span>
        <div class="span-10">
          <?= form_input('amount_number', ($amount_unpaid > 0) ? str_replace('$', '', money($amount_unpaid)) : 0, 'class="forget required"') ?>
          <?= form_hidden('amount', $amount_unpaid) ?>
          <div class="unpaid-warning hidden"><span>warning: unpaid amount is only <span class="unpaid-warning-amount" id="unpaid-warning-amount"><?= money($ledger->diff_total->raw) ?></span></span></div>
        </div>
      </div>

      <div class="span-24 last append-bottom<?= ($amount_unapproved > 0) ? '' : ' hidden' ?>">
        <span class="span-4 prepend-4 last align-right">+ Outstanding Requests:</span>
        <span class="span-2-5 align-right bold"><?= money($amount_unapproved) ?></span>
        <?= form_hidden('amount_unapproved', $amount_unapproved) ?>
      </div>

      <div class="span-24 last append-bottom<?= ($assignment->feeRate() * $assignment->taxRate() > 0) ? '' : ' hidden' ?>">
        <span class="span-4 prepend-4 last align-right">+ Tax:</span>
        <span class="span-2-5 align-right bold" id="tax"><?= money(($amount_unpaid + $amount_unapproved) * $assignment->feeRate() * $assignment->taxRate()) ?></span>
      </div>

      <div class="span-19 prepend-5 append-bottom last">
        <hr class="span-8" />
      </div>

      <div class="span-24 last append-bottom<?= (($amount_unapproved > 0) || ($assignment->feeRate() * $assignment->taxRate() > 0)) ? '' : ' hidden' ?>">
        <span class="span-4 prepend-4 last align-right">Total Charged:</span>
        <span class="span-2-5 align-right bold" id="total-charge"><?= money(($amount_unpaid + $amount_unapproved) * (1 + ($assignment->feeRate() * $assignment->taxRate()))) ?></span>
      </div>

      <div class="span-24 prepend-top append-bottom last">
        <?= form_label('Your Password:', '', array('class'=>'span-4 prepend-4 last align-right required')) ?>
        <span class="required-spacer">*</span>
        <div class="span-10">
          <? if( !$this->auth_user->isHacked() ): ?>
            <?= form_password('password','', 'class="forget required"') ?>
          <? endif ?>
        </div>
      </div>

    </div>

    <p class="span-24 last prepend-top">
      Thank you for using HiretheWorld. Please take a moment to leave some feedback for the contractor, which will be shown in their public profile. They will in return be asked to do the same for you. We would also appreciate feedback on your experience using HiretheWorld and welcome any suggestions on what we can do to improve.
    </p>

    <div class="block span-24 last">
      <div class="header header-xlg">Feedback for Contractor</div>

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
      <a class="btn-submit action" href="#">End Contract</a>
    </div>

  </form>
</div>
