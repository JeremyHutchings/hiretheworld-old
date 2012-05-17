<div class="span-18">
  <div id="addNewDiv" class="portalBlock <?= $showForm ? '' : 'hide' ?> sectionEdit span-18">
    <div id="addNewHeader" class="portalHeaderEdit span-18">
      <div class="span-10 prepend-1 last">Add Payment Method</div>
    </div>
    <div class="span-18 last">
      <div class="span-15 prepend-2 last prepend-top">
        To verify your payment method, your card will be charged two amounts totalling $10 plus applicable taxes. This amount acts as a deposit toward your first project and speeds up the approval process. Click <a href="https://hiretheworld.zendesk.com/entries/21134383-payment-method-verification">here</a> to learn more about verification.
      </div>
      <div class="span-18 last prepend-top">
        <div class="span-8 align-right header-lg">
          <label for="cardImages">Accepted Cards</label>
        </div>
        <div class="span-7 last">
          <img src="/application/images/master.png" alt="Mastercard">
          <img src="/application/images/visa.png" alt="Visa">
        </div>
      </div>
      <form id="payment-form" method="post" action="<?= site_url('users/savePaymentMethod') ?>">
        <div class="prepend-1 span-18 last prepend-top">
          <?= $this->load->view('forms/new_credit_card') ?>
        </div>
        <?= form_hidden('email',$this->auth_user->email_address) ?>
        <?= form_hidden('orderNumber',$orderNumber) ?>
      </form>
    </div>
    <div class="span-17 align-right prepend-half last submit portalButtons" style="margin-bottom: .5em">
      <a class="btn-cancel action silver" href="<?= site_url('financials/payments/') ?>">Cancel</a>
      <a id="saveButton" class="btn-submit action" href="#">Save</a>
    </div>
  </div>
  <table class="records-list">
    <thead class="header">
      <tr>
        <th class="span-6">Method</th>
        <th class="span-5">Status</th>
        <th class="span-5">Last Modified</th>
        <th class="span-3">&nbsp;</th>
      </tr>
    </thead>
    <tbody>
    <? foreach( $methods as $method ): $paymentMethod = $paymentMethodObject->load($method) ?>
      <tr>
        <td>
          <?= $paymentMethod->cardType() ?> ending in <?= $paymentMethod->_html->identifier ?>
        </td>
        <td>
        <? if ($paymentMethod->is('inProgress')): ?>
          <? if ($paymentMethod->isTriesExceeded()): ?>
            <span>Tries Exceeded</span>
            <?= zenhelp(false, 'This payment method has been locked because of too may failed verification attempts.  Please contact us via phone (1-888-771-9675) or email (support@hiretheworld.com).') ?>
          <? else: ?>
            <a class="bold" href="<?= site_url('users/verifyPaymentMethod/' . $paymentMethod->id) ?>"><?= $paymentMethod->status() ?></a>
            <?= zenhelp(false, 'The HiretheWorld credit card verification process exists to help reduce and prevent credit card fraud. This process makes the hiring process more secure for both employers and service providers by protecting you against unauthorized use of your credit card.') ?>
          <? endif ?>
        <? elseif ($paymentMethod->is('active')): ?>
          <strong><?= $paymentMethod->status() ?></strong>
          <? if (!$paymentMethod->primary): ?>
            &nbsp;
            <a href="<?= site_url('users/choosePrimaryPaymentMethod/'.$paymentMethod->id) ?>" title="make this payment method primary" class="action tiny silver">make primary</a>
          <? endif ?>
        <? elseif ($paymentMethod->is('expired')): ?>
          <strong><?= $paymentMethod->status() ?></strong>
        <? elseif ($paymentMethod->is('locked')): ?>
          <strong><?= $paymentMethod->status() ?></strong>
          <?= zenhelp(false, 'This payment method has been locked because of too may failed charge attempts.  Please contact us via phone (1-888-771-9675) or email (support@hiretheworld.com).') ?>
        <? endif ?>
        </td>
        <td><?= format($paymentMethod->date) ?></td>
        <td>
          <? if ($paymentMethod->is('locked')): ?>
            <? // no action for locked ?>
          <? elseif ($paymentMethod->canDelete()): ?>
            <a href="<?= site_url('users/deletePaymentMethod/'.$paymentMethod->id.'/'.$orderNumber) ?>" title="Delete" class="delete action tiny silver">delete</a>
          <? elseif ($paymentMethod->queued > 0): ?>
            <a href="<?= site_url('users/processPaymentMethodQueue/' . $paymentMethod->id) ?>" title="Process Queued Payments" class="action tiny">Clear Queue</a>
            <?= zenhelp(false, 'Waiting for queued payments to clear.  You may attempt to clear the queued amount now, or wait for the system to attempt to charge the queued amount of ' . money($paymentMethod->queued) . ' the next time this payment method is used.') ?>
          <? elseif (!$paymentMethod->isTriesExceeded()): ?>
            <a href="<?= site_url('users/verifyPaymentMethod/' . $paymentMethod->id) ?>" class="action tiny" title="Complete Verification">Complete Verification</a>
          <? endif ?>
        </td>
      </tr>
    <? endforeach ?>
    </tbody>
  </table>

  <? if( count($methods) == 0 ): ?>
  <div class="note">
    Use the “Add new method” button above to begin the payment method validation process. Click <a href="http://hiretheworld.zendesk.com/entries/503609-how-do-i-add-a-payment-method" target="_blank">here</a> for more detailed instructions.
  </div>
  <? endif ?>
</div>
