<div id="workroom" class="container prepend-top">
  <div class="span-24">
    <? $this->load->view('freelance/assignments/header'); ?>
  </div>

  <div class="span-5 last">
    <? $this->load->view('freelance/assignments/sidebar'); ?>
  </div>

  <div id= "workroom-content" class="span-19 last">
    <div id="overview-header" class="span-17 prepend-top prepend-1 append-1">
      <span class="header-xlg span-12">Contract Terms</span>
      <a href="<?= site_url('freelance/jobs/view/').$job->id ?>" class="small">View original job posting and application</a>
      <hr />
    </div>

    <div id="payments-history" class="span-17 prepend-top prepend-1 append-1">
      <table class="span-15" id="payment_log_table"> <? // PAYMENT LOG TABLE ?>
        <thead>
          <tr>
            <th class="span-5 header-1g">Transaction</th>
            <th class="span-4 header-1g">Date</th>
            <th colspan=2 class="span-5 header-1g">
              Amount <? if (!$this->auth_user->owns($assignment)): ?> Paid to You <? endif ?>
            </th>
          </tr>
        </thead>
        <tbody>
        <? foreach( $assignment->payments() as $payment ): $payment = $paymentObject->load($payment); ?>
          <tr>
            <td><?= $payment->getSubtype() ?></td>
            <td><?= date_format(new DateTime($payment->date), 'Y-m-d, h:i A') ?></td>
            <td colspan=2>
              <? if ($this->auth_user->owns($assignment)) echo money($payment->amount);
                else echo money($payment->amount * ( 1 - $assignment->feeRate() )); ?>
            </td>
          </tr>
        <? endforeach ?>
        </tbody>
        <thead>
          <tr>
            <th class="hidden-cell">&nbsp;</th>
            <th class="hidden-cell">&nbsp;</th>
            <th class="span-3 header-lg">Total</th>
            <? if($assignment->job()->isFixed()): ?>
              <th class="header-lg">Remaining</th>
            <? endif ?>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td class="hidden-cell">&nbsp;</td>
            <td class="hidden-cell">&nbsp;</td>
            <td>
            <? if( $application->provider_id == $this->auth_user->id ): ?>
              <?= money($assignment->receivedToDate()) ?>
            <? else: ?>
              <?= money($assignment->paidToDate()) ?>
            <? endif ?>
            </td>
            <? if($assignment->job()->isFixed()): ?>
              <td>
              <? if( $application->provider_id == $this->auth_user->id ): ?>
                <?= money($application->terms()->bid * (1-$assignment->feeRate()) - $assignment->receivedToDate()) ?>
              <? else: ?>
                <?= money($application->terms()->bid - $assignment->paidToDate()) ?>
              <? endif ?>
              </td>
            <? endif ?>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>
