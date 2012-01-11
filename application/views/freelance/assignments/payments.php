<? // ESCROW is disabled for now ?>
<!--<div class="top-box span-5 first prepend-1">
  <span>In Escrow:</span>
  <span class="right"><?= money(100) ?></span>
  <a href="#" class="action small silver">Fund Escrow</a>
</div>
<div class="top-box span-5">-->
<div class="top-box prepend-1">
  <div class="header-lg">Paid to Date:</div>

  <div>
    <span class="header-normal">Total Charged:</span>
    <span class="right header-lg"><?= money($assignment->paidToDate()) ?></span>
  </div>

  <? // CONTRACTOR ?>
  <? if( $this->auth_user->id == $assignment->provider_id ): ?>
    <div>
      <span class="header-normal">HiretheWorld fee:</span>
      <span class="right header-normal">(<?= money($assignment->paidToDate() - $assignment->receivedToDate()) ?>)</span>
    </div>
    <div>
      <span class="header-normal">Paid to you:</span>
      <span class="right header-lg"><?= money($assignment->receivedToDate()) ?></span>
    </div>
  <? endif ?>

  <? // EMPLOYER ?>
  <? if( $this->auth_user->owns($job) ): ?>
    <a href="<?= site_url('freelance/assignments/makePayment').$assignment->id ?>" class="action small">Make a Payment</a>
  <? endif ?>
</div>

<div id="payments-history" class="span-17 prepend-top prepend-1 append-1">
  <table>
    <thead>
      <tr>
        <th class="t-date">Date</th>
        <th class="t-description">Description</th>
        <!-- <th class="t-money">In Escrow</th> -->

        <? // EMPLOYER ?>
        <? if( $this->auth_user->owns($job) ): ?>
          <th class="t-money">Paid Out</th>
          <th class="t-money">HTW Fee</th>
          <th class="t-money">Paid to Contractor</th>
        <? endif ?>

        <? // CONTRACTOR ?>
        <? if( $this->auth_user->id == $assignment->provider_id ): ?>
          <th class="t-money">Paid to You</th>
          <th class="t-money">HTW Fee</th>
          <th class="t-money">Total Charged</th>
        <? endif ?>
      </tr>
    </thead>
    <tbody>
    <? 
      foreach( $assignment->payments() as $payment ): 
        $payment = $paymentObject->load($payment); 
        if( $payment->type == payment::$_TYPES['freelance final payment'] )
        {
          $iconClass = 'icon-warning-small';
          $text = 'Withheld';
        }
        else
        {
          $iconClass = 'icon-ok-small';
          $text = 'Approved';
        }
    ?>
      <tr>
        <td class="t-date">
          <strong><?= date_format(new DateTime($payment->date), 'M d, Y, h:ia') ?></strong>
        </td>
        <td class="t-description">
          <strong class="<?= $iconClass ?>"><?= $text.' '.$payment->getSubtype() ?></strong>
          <? if( !empty($payment->note) ): ?>
            <em><?= $payment->note ?></em>
          <? endif ?>
        </td>
        <!--<td class="t-money">&nbsp;</td>-->

        <? // EMPLOYER ?>
        <? if( $this->auth_user->owns($job) ): ?>
          <td class="t-money"><strong><?= money($payment->amount) ?></strong></td>
          <td class="t-money"><?= money($assignment->fee($payment)) ?></td>
          <td class="t-money"><?= money($payment->amount - $assignment->fee($payment)) ?></td>
        <? endif ?>

        <? // CONTRACTOR ?>
        <? if( $this->auth_user->id == $assignment->provider_id ): ?>
          <td class="t-money"><strong><?= money($payment->amount - $assignment->fee($payment)) ?></strong></td>
          <td class="t-money"><?= money($assignment->fee($payment)) ?></td>
          <td class="t-money"><?= money($payment->amount) ?></td>
        <? endif ?>
      </tr>
    <? endforeach ?>
    </tbody>
  </table>
</div>
