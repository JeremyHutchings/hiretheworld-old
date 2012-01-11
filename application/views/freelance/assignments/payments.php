<? // ESCROW is disabled for now ?>
<!--<div class="top-box span-5 first prepend-1">
  <span>In Escrow:</span>
  <span class="right"><?= money(100) ?></span>
  <a href="#" class="action small silver">Fund Escrow</a>
</div>
<div class="top-box span-5">-->
<div class="top-box span-5 prepend-1">
  <span>Paid to Date:</span>
  
  <span class="right">
  <? if( $this->auth_user->owns($job) ): ?>
    <?= money($assignment->paidToDate()) ?>
  <? elseif( $this->auth_user->id == $assignment->provider_id ): ?>
    <?= money($assignment->receivedToDate()) ?>
  <? endif ?>

  </span>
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
        <th class="t-action">Action</th>
        <!-- <th class="t-money">In Escrow</th> -->
        <th class="t-money">Paid Out</th>
      </tr>
    </thead>
    <tbody>
    <? 
      foreach( $assignment->payments() as $payment ): 
        $payment = $paymentObject->load($payment); 
        $amount = ($this->auth_user->owns($assignment)) ? $payment->amount : $payment->amount * ( 1 - $assignment->feeRate() );
    ?>
      <tr>
        <td class="t-date"><strong><?= date_format(new DateTime($payment->date), 'M d, Y, h:ia') ?></strong></td>
        <td class="t-description">
          <strong><?= $payment->getSubtype() ?> <?= money($amount) ?></strong>
          <? if( !empty($payment->note) ): ?>
            <em><?= $payment->note ?></em>
          <? endif ?>
        </td>
        <? 
          if( $payment->type == payment::$_TYPES['freelance final payment'] )
          {
            $iconClass = 'icon-warning-small';
            $text = 'Withheld payment';
          }
          elseif( $this->auth_user->owns($job) ) 
          {
            $iconClass = 'icon-ok-small';
            $text = 'You approved payment';
          }
          else
          {
            $iconClass = 'icon-ok-small';
            $text = 'Approved payment';
          }
        ?>
        <td class="t-action">
          <strong class="<?= $iconClass ?>"><?= $text ?></strong>
        </td>
        <!--<td class="t-money">&nbsp;</td>-->
        <td class="t-money"><?= money($amount) ?></td>
      </tr>
    <? endforeach ?>
    </tbody>
  </table>
</div>
