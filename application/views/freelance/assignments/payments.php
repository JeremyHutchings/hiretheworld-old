<div id="workroom" class="container prepend-top">
  <div class="span-24">
    <? $this->load->view('freelance/assignments/header'); ?>
  </div>

  <div class="span-5 last">
    <? $this->load->view('freelance/assignments/sidebar'); ?>
  </div>

  <div id= "workroom-content" class="span-19 last">
    <div class="top-box span-5 prepend-top prepend-1">
      <span class="header-xlg">In Escrow:</span>
      <span class="header-xlg right"><?= money(100) ?></span>
      <a href="#" class="action small silver">Fund Escrow</a>
    </div>
    <div class="top-box span-5 prepend-top">
      <span class="header-xlg">Paid to Date:</span>
      <span class="header-xlg right"><?= money($assignment->paidToDate()) ?></span>
      <a href="#" class="action small">Make a Payment</a>
    </div>

    <div id="payments-history" class="span-17 prepend-top prepend-1 append-1">
      <table>
        <? $header = '
          <tr>
            <th class="t-date">Date</th>
            <th class="t-description">Description</th>
            <th class="t-action">Action</th>
            <th class="t-money">In Escrow</th>
            <th class="t-money">Paid Out</th>
          </tr>';
        ?>
        <thead><?= $header ?></thead>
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
                <br/><em><?= $payment->note ?></em>
              <? endif ?>
            </td>
            <td class="t-action">&nbsp;</td>
            <td class="t-money">&nbsp;</td>
            <td class="t-money"><?= money($amount) ?></td>
          </tr>
        <? endforeach ?>
        </tbody>
        <tfoot><?= $header ?></tfoot>
      </table>
    </div>
  </div>
</div>
