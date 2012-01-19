<?
  $bar = new stdClass;
  $bar_px = array();
  $bar_labels = new stdClass;

  // get raw numbers for bar (order that elements are inserted into the
  // object will determine the bar rendering order)
  $bar_labels->todate->label = 'Paid to Date';
  $bar_labels->todate->always_show = true;
  $bar_labels->escrow->label = 'In Escrow';
  $bar_labels->escrow->always_show = true;
  $bar_labels->pending->label = 'Pending System';
  $bar_labels->proposed->label = 'Requested';
  $bar_labels->remaining->label = 'Amount Remaining';
  $bar_labels->remaining->always_show = true;

  $bar->todate = $ledger->to_date->raw;
  $bar->escrow = $ledger->summary->raw;
  $bar->pending = $ledger->pending->raw;
  $bar->proposed = $ledger->proposed->raw;

  $bar_total = 0;
  $bar->remaining = 0;
  if (!is_null($fixed_bid))
  {
    $bar_total = $fixed_bid->raw;
    $bar->remaining = $bar_total - ($bar->todate + $bar->escrow + $bar->pending + $bar->proposed);
  }

  if ($bar->remaining <= 0)
  {
    $bar->remaining = 0;
    $bar_total = $bar->todate + $bar->escrow + $bar->pending + $bar->proposed;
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
    if ($value == 0)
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
        $bar_borrowed += ($bar_minlength - $value);
        $bar_px[$key] = $bar_minlength;
      }

    }

  }

  // modify the longest length so that it is offset by $acc_length
  end($bar_px);
  $bar_px[key($bar_px)] += $bar_length - $acc_length;

  // convert $bar_px to an object
  $bar_px = (object)$bar_px;
?>
<div class="span-18 prepend-1">
  <div class="escrow-button-container">
    <? if (isset($show_escrow_buttons) && $show_escrow_buttons): ?>
      <? if ($this->auth_user->owns($job)): ?>
        <a href="<?= site_url('freelance/assignments/makePayment/' . $assignment->id) ?>" class="span-3 action small last">Make a Payment</a>
      <? else: ?>
        <a href="<?= site_url('freelance/assignments/requestPayment/' . $assignment->id) ?>" class="span-3 action small last">Request Payment</a>
      <? endif ?>
    <? endif ?>
  </div>
  <div class="escrow-button-container">
    <? if (isset($show_escrow_buttons) && $show_escrow_buttons && $assignment->isActive()): ?>
      <? if ($this->auth_user->owns($job)): ?>
        <a href="<?= site_url('freelance/assignments/fundEscrow/' . $assignment->id) ?>" class="span-3 action small silver last">Fund Escrow</a>
      <? else: ?>
        <a href="<?= site_url('freelance/assignments/requestEscrow/' . $assignment->id) ?>" class="span-3 action small silver last">Request Deposit</a>
      <? endif ?>
    <? endif ?>
  </div>
</div>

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
  <div class="bar-label-container">
  <? foreach ($bar_labels as $key => $bar_label): ?>
    <? if (($bar->$key > 0) || (isset($bar_label->always_show) && $bar_label->always_show)): ?>
      <div class="bar-summary-container">
        <div class="bar-segment-container"><div class="bar-segment <?= $key ?>"></div></div>
        <?= $bar_label->label ?>: <span class="summary-value"><?= money($bar->$key) ?></span>
      </div>
    <? endif ?>
  <? endforeach ?>
  Total: <span class="summary-value"><?= money($acc_total) ?></span>
  </div><!-- bar-label-container -->
</div>

<!--
<div class="summary container span-4-5 prepend-1 last">
  <? if ($ledger->proposed->total > 0): ?>
    <div class="summary title">Requested</div>
    <span class="span-2-5 last ">Total</span>
    <span class="span-2 last summary funds"><?= money($ledger->proposed->total) ?></span>
    <span class="span-2-5 last">- Tax and Fees</span>
    <span class="span-2 last summary funds"><?= money($ledger->proposed->total - $ledger->proposed->escrow) ?></span>
    <span class="span-2-5 last">Available</span>
    <span class="span-2 last summary funds"><?= money($ledger->proposed->escrow) ?></span>
  <? else: ?>
    &nbsp;
  <? endif ?>
</div>
<? $next_class_internal = ($ledger->proposed->total > 0) && ($ledger->pending->total > 0); ?>
<div class="summary container <?= $next_class_internal ? 'internal' : '' ?> span-4-5 last">
  <? if ($ledger->pending->total > 0): ?>
    <div class="summary title">Pending</div>
    <span class="span-2-5 last">Total</span>
    <span class="span-2 last summary funds"><?= money($ledger->pending->total) ?></span>
    <span class="span-2-5 last">- Tax and Fees</span>
    <span class="span-2 last summary funds"><?= money($ledger->pending->total - $ledger->pending->escrow) ?></span>
    <span class="span-2-5 last">Available</span>
    <span class="span-2 last summary funds"><?= money($ledger->pending->escrow) ?></span>
  <? else: ?>
    &nbsp;
  <? endif ?>
</div>
<? $next_class_internal = ($ledger->pending->total > 0); ?>
<div class="summary container <?= $next_class_internal ? 'internal' : '' ?> span-4-5 last">
  <div class="summary title">In Escrow</div>
  <span class="span-2-5 last">Total</span>
  <span class="span-2 last summary funds"><?= money($ledger->summary->total) ?></span>
  <span class="span-2-5 last">- Tax and Fees</span>
  <span class="span-2 last summary funds"><?= money($ledger->summary->total - $ledger->summary->escrow) ?></span>
  <span class="span-2-5 last">Available</span>
  <span class="span-2 last summary funds"><?= money($ledger->summary->escrow) ?></span>
  <div class="escrow-button-container">
  <? if (isset($show_escrow_buttons) && $show_escrow_buttons && $assignment->isActive()): ?>
    <? if ($this->auth_user->owns($job)): ?>
      <a href="<?= site_url('freelance/assignments/fundEscrow/' . $assignment->id) ?>" class="span-3 action small silver">Fund Escrow</a>
    <? else: ?>
      <a href="<?= site_url('freelance/assignments/requestEscrow/' . $assignment->id) ?>" class="span-3 action small silver">Request Deposit</a>
    <? endif ?>
  <? endif ?>
  </div>
</div>
<div class="summary container internal span-4-5 last">
  <div class="summary title">Paid to Date</div>
  <span class="span-2-5 last">Total</span>
  <span class="span-2 last summary funds"><?= money($ledger->to_date->total) ?></span>
  <span class="span-2-5 last">- Tax and Fees</span>
  <span class="span-2 last summary funds"><?= money($ledger->to_date->total - $ledger->to_date->escrow) ?></span>
  <span class="span-2-5 last">Available</span>
  <span class="span-2 last summary funds"><?= money($ledger->to_date->escrow) ?></span>
  <div class="escrow-button-container">
  <? if (isset($show_escrow_buttons) && $show_escrow_buttons): ?>
    <? if ($this->auth_user->owns($job)): ?>
      <a href="<?= site_url('freelance/assignments/makePayment/' . $assignment->id) ?>" class="span-3 action small">Make a Payment</a>
    <? else: ?>
      <a href="<?= site_url('freelance/assignments/requestPayment/' . $assignment->id) ?>" class="span-3 action small">Request Payment</a>
    <? endif ?>
  <? endif ?>
  </div>
</div>
<? if (!isset($show_escrow_buttons)): ?>
  <div class="span-18 prepend-1 append-1 summary-footer"><hr></div>
<? endif ?>
-->