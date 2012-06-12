<?
  $bar = new stdClass;
  $bar_px = array();
  $bar_labels = new stdClass;
  $bar_labels->todate = new stdClass;
  $bar_labels->escrow = new stdClass;
  $bar_labels->pending = new stdClass;
  $bar_labels->eproposed = new stdClass;
  $bar_labels->nproposed = new stdClass;
  $bar_labels->remaining = new stdClass;

  // get raw numbers for bar (order that elements are inserted into the
  // object will determine the bar rendering order)
  $bar_labels->todate->label = 'Paid';
  $bar_labels->todate->source = 'to_date';

  $bar_labels->escrow->label = 'In Escrow';
  $bar_labels->escrow->source = 'escrow_payment_nooverlap';

  $bar_labels->pending->label = 'Pending';
  $bar_labels->pending->source = 'pending';

  $bar_labels->eproposed->label = 'Requested from Escrow';
  $bar_labels->eproposed->source = 'escrow_payment_overlap';

  $bar_labels->nproposed->label = 'Payment/Deposit Requested';
  $bar_labels->nproposed->source = 'total_escrow_nooverlap';

  $bar_labels->remaining->label = 'Remaining';
  $bar_labels->remaining->source = 'diff_total';

  $bar->todate = $ledger->to_date->raw;
  $bar->escrow = $ledger->escrow_payment_nooverlap->raw;
  $bar->pending = $ledger->pending->raw;
  $bar->eproposed = $ledger->escrow_payment_overlap->raw;
  $bar->nproposed = $ledger->total_escrow_nooverlap->raw;

  $bar_total = 0;
  $bar->remaining = 0;
  if (!is_null($fixed_bid))
  {
    $bar_total = $fixed_bid->raw;
    $bar->remaining = $bar_total - ($bar->todate + $bar->escrow + $bar->pending + $bar->eproposed + $bar->nproposed);
  }

  if ($bar->remaining <= 0)
  {
    $bar_total = $bar->todate + $bar->escrow + $bar->pending + $bar->eproposed + $bar->nproposed;
    $bar->remaining = 0;
  }

  // prevent divide by zero
  if (($bar_total == 0) && ($bar->remaining == 0))
  {
    $bar_total = ($terms->bid > 0) ? $terms->bid : 0.01;
    $bar->remaining = $bar_total;
  }

  // calculate percentages for bar
  $bar_length = 703;
  $acc_length = 0;
  $acc_total = 0;
  foreach ($bar as $key => $value)
  {
    $bar_px[$key] = (int)($bar_length * ($value / $bar_total));
    $acc_length += $bar_px[$key];

    $acc_total += $value;
  }

  // change the numbers a bit so that each length is at least 10 pixels
  // unless it is 0
  asort($bar_px);

  $bar_minlength = 10;
  $bar_borrowed = 0;
  foreach ($bar_px as $key => $value)
  {
    if ($bar->$key == 0)
    {
      // don't need to handle this
    }
    elseif ($value < $bar_minlength)
    {
      $bar_borrowed += ($bar_minlength - $value);
      $bar_px[$key] = $bar_minlength;
    }
    else
    {
      $bar_px[$key] -= $bar_borrowed;
      $bar_borrowed = 0;

      if ($bar_px[$key] < $bar_minlength)
      {
        $bar_borrowed += ($bar_minlength - $bar_px[$key]);
        $bar_px[$key] = $bar_minlength;
      }

    }

  }

  // modify the longest length so that it is offset by $acc_length
  end($bar_px);
  $bar_px[key($bar_px)] += $bar_length - $acc_length;

  // convert $bar_px to an object
  $bar_px = (object)$bar_px;

  // should we show escrow action butons?
  $show_escrow_buttons = (isset($show_escrow_buttons) && $show_escrow_buttons && ($assignment->isActive() || ($this->auth_user->owns($assignment) && $this->auth_user->isHacked())));

  // is the escrow container populated?  Used for display only
  $escrow_populated = false;

  // in escrow amount
  $in_escrow = Invoice::getRawEscrowAmount($assignment->project_get_project_id());
?>
<div class="span-18 prepend-1">
  <div class="escrow-amount-container">
    <? if (!$assignment->contract_terms()->isHourly()): ?>
      <? $escrow_populated = true ?>
      <div class="escrow-amount">
        <? if ($this->auth_user->owns($job) || $assignment->client()->canVerifyBalance($ledger->summary->total, $assignment->project_get_project_id())): ?>
          In Escrow: <?= money($in_escrow) ?>
          <?= zenhelp('escrow-protected', 'To learn more about how to use escrow to stay protected, click <a href="http://hiretheworld.zendesk.com/entries/20957086-how-to-use-escrow-step-by-step-guide" target="_blank">here</a>.') ?>
        <? else: ?>
          In Escrow: <span class="warning"><?= money($in_escrow) ?> Unverified!</span>
          <?= zenhelp(false, 'The escrow deposit for this project is currently unverified and may not be withdrawn.  Please remind your employer to verify his or her funds.') ?>
        <? endif ?>
      </div>
    <? endif ?>
    <? if ($show_escrow_buttons): ?>
      <? $escrow_populated = true ?>
      <? if ($this->auth_user->owns($job)): ?>
        <? if (!$assignment->contract_terms()->isHourly()): ?>
          <a href="#" id="manage-escrow">Manage Escrow</a>
          <div class="withdraw-escrow-container hidden">
            <a href="<?= site_url('freelance/assignments/fundEscrow/' . $assignment->id) ?>" class="action tiny">Fund Escrow</a>
            <? if ($in_escrow): ?>
              <a href="<?= site_url("freelance/assignments/dispute_escrow/{$assignment->id}") ?>" class="action tiny silver">Withdraw Escrow</a>
            <? else: ?>
              <a href="#" class="action tiny disabled">Withdraw Escrow</a>
            <? endif ?>
          </div>
        <? endif ?>
      <? endif ?>
    <? elseif ($assignment->isEnded() && ($in_escrow)): ?>
      <? $escrow_populated = true ?>
      <div class="withdraw-escrow-container">
        <? if ($this->auth_user->owns($job)): ?>
          <a href="<?= site_url("freelance/assignments/dispute_escrow/{$assignment->id}") ?>" class="action tiny silver">Withdraw Escrow</a>
        <? else: ?>
          <a href="<?= site_url("freelance/assignments/dispute_escrow/{$assignment->id}") ?>" class="action tiny silver">Dispute Escrow</a>
        <? endif ?>
      </div>
    <? endif ?>
  </div>
  <? if ($show_escrow_buttons): ?>
    <div class="escrow-button-container">
      <? if ($this->auth_user->owns($job)): ?>
        <a href="<?= site_url('freelance/assignments/makePayment/' . $assignment->id) ?>" class="span-3 action small last">Make Payment</a>
      <? else: ?>
        <a href="<?= site_url('freelance/assignments/requestPayment/' . $assignment->id) ?>" class="span-3 action small last">Request Payment</a>
      <? endif ?>
    </div>
    <div class="escrow-button-container">
      <? if ((!$this->auth_user->owns($job)) && (!$assignment->contract_terms()->isHourly())): ?>
        <a href="<?= site_url('freelance/assignments/requestEscrow/' . $assignment->id) ?>" class="span-3 action small silver last">Request Escrow</a>
      <? elseif ($this->auth_user->hasAdmin()): ?>
        <a href="<?= site_url('freelance/assignments/refundEscrow/' . $assignment->id) ?>" class="span-3 action small silver last">Refund Escrow</a>
      <? endif ?>
    </div>
  <? elseif ($assignment->isEnded() && ($in_escrow)): ?>
    <? // don't need to do anything here: condition exists for consistency with previous escrow button container condition block ?>
  <? elseif ($escrow_populated): ?>
    <hr />
  <? endif ?>
</div>

<? if (0): // remove summary bar for now ?>
<div class="span-18 prepend-1 append-bottom">
  <div class="bar-container">
  <?
    $bar_keys = array_reverse(array_keys((array)$bar_labels));
    foreach ($bar_keys as $key)
    {
      if ($bar_px->$key > 0)
      {
  ?>
      <div class="bar-segment <?= $key ?>" style="width:<?= $bar_px->$key + 2 ?>px">&nbsp;</div>
  <?
      } // if ($bar_px->key > 0)

    } // foreach ($bar)
  ?>
  </div><!-- bar-container -->
  <div class="bar-label-container span-18 last">
    <div class="span-15 last">
    <? foreach ($bar_labels as $key => $bar_label): ?>
        <div class="bar-summary-container">
          <div class="bar-segment-container"><div class="bar-segment <?= $key ?>"></div></div>
          <?= $bar_label->label ?>: <span class="summary-value"><?= money($bar->$key) ?></span>
        </div>
    <? endforeach ?>
    </div>
  Total: <span class="summary-value"><?= money($acc_total) ?></span>
  </div><!-- bar-label-container -->
</div>

<div class="hidden">
<? foreach ($bar_labels as $key => $bar_label): ?>
  <? if (property_exists($bar_label, 'source')): ?>
    <? $source = $ledger->{$bar_label->source} ?>
    <div class="summary container span-4 last" id="summary-detail-<?= $key ?>">
      <div class="summary-title">
        <span class="summary title"><?= $bar_label->label ?>:</span>
        <?= money(empty($source) ? 0 : $source->raw) ?>
      </div>
      <span class="span-3-5 last summary hr"><hr /></span>
      <div>
        <span class="span-2 last">Freelancer:</span>
        <span class="span-2 last summary funds"><?= money(empty($source) ? 0 : $source->escrow) ?></span>
      </div>
      <div>
        <span class="span-2 last">+ Fees:</span>
        <span class="span-2 last summary funds"><?= money(empty($source) ? 0 : $source->htw) ?></span>
      </div>
      <? if ($this->auth_user->isAdministrator() || ($role == 'employer')): ?>
        <div>
          <span class="span-2 last">+ Taxes:</span>
          <span class="span-2 last summary funds"><?= money(empty($source) ? 0 : $source->tax) ?></span>
        </div>
        <span class="span-3-5 last summary hr"><hr /></span>
        <div>
          <span class="span-2 last">Total:</span>
          <span class="span-2 last summary funds"><?= money(empty($source) ? 0 : $source->total) ?></span>
        </div>
      <? endif ?>
    </div>
  <? endif ?>
<? endforeach ?>
</div>
<? endif ?>
