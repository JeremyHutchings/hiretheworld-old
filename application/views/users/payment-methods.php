<? $this->load->view('users/financials-filter') ?>
<div id="content" class="container">
  <div class="span-23 prepend-top last note">
    <strong>Card Verification:</strong><br/>
    When you decide to verify your credit card, you are charged a temporary deposit of a random amount between $9-$10 USD. Insert the exact amounts of that charge to verify your card. The process may take several days to complete. Read more about the entire verification process
    <a target="blank" href="http://hiretheworld.zendesk.com/entries/504863-what-does-it-meant-to-verify-my-payment-method">here</a>.
  </div>
  <div class="span-24 prepend-top append-bottom last">
    <div id="mainDiv" class="portalBlock container prepend-top">
      <div id="viewHeader" class="portalHeader span-24">
        <h3>Payment Methods</h3>
          <a class="action btn-add" href="#">Add new method</a>
      </div>
      <div id="addNewDiv" class="hide sectionEdit span-24">
        <div id="addNewHeader" class="portalHeaderEdit span-24">
          <div class="span-17 prepend-1 last">Add Payment Method</div>
          <div class="last submit span-3">
            <a id="saveButton" class="btn-submit action" href="#">Save</a>
          </div>
          <div id="cancelButton" class="last span-3">
            <a class="btn-cancel action" href="<?= HTW.'financials/payments/' ?>">Cancel</a>
          </div>
        </div>
        <div class="span-24">
          <form id="payment-form" method="post" action="<?= site_url('users/savePaymentMethod') ?>">
            <div class="span-24 last prepend-top">
              <div class="span-8 align-right header-lg">
                <?= form_label('Card Owner','cardOwner') ?>
                <strong class="red">*</strong>
              </div>
              <div class="span-7 last">
                <?= form_input('cardOwner','','class="required help"') ?>
              </div>
              <div class="tooltip">Full Name as it appears on the credit card</div>
            </div>
            <div class="span-24 last prepend-top">
              <div class="span-8 align-right header-lg">
                <?= form_label('Card Number','cardNumber') ?>
                <strong class="red">*</strong>
              </div>
              <div class="span-7 last">
                <?= form_input('cardNumber','','class="required digits forget"') ?>
              </div>
            </div>
            <div class="span-24 last prepend-top">
              <div class="span-8 align-right header-lg">
                <?= form_label('Expiry','expMonth') ?>
                <strong class="red">*</strong>
              </div>
              <div class="span-7 last">
                <?= form_dropdown('expMonth',$months,'','class="required span-3"') ?>
                <?= form_dropdown('expYear',$years,'','class="required span-2"') ?>
              </div>
            </div>
            <div class="span-24 last prepend-top">
              <div class="span-8 align-right header-lg">
                <?= form_label('CVD / CVV','CVDNumber') ?>
                <strong class="red">*</strong>
              </div>
              <div class="span-7 last">
                <?= form_input('CVDNumber','','class="required digits forget span-2 help"') ?>
              </div>
              <div class="tooltip">
                The CVD / CVV is security feature created to protect cardholders. It is the last 3 digits on the back of your Visa or Mastercard.
              </div>
            </div>
            <div class="span-24 last prepend-top">
              <div class="span-8 align-right header-lg">
                <?= form_label('Country','countryCode') ?>
                <strong class="red">*</strong>
              </div>
              <div class="span-7 last">
                <?= form_dropdown('countryCode',$countries,$this->auth_user->address()->country()->_html->code,'class="required popup"') ?>
              </div>
            </div>
            <div class="span-24 last prepend-top">
              <div class="span-8 align-right header-lg">
                <?= form_label('Address 1','address1') ?>
                <strong class="red">*</strong>
              </div>
              <div class="span-7 last">
                <?= form_input('address1','','class="required"') ?>
              </div>
            </div>
            <div class="span-24 last prepend-top">
              <div class="span-8 align-right header-lg">
                <?= form_label('Address 2','address2') ?>
              </div>
              <div class="span-7 last">
                <?= form_input('address2','') ?>
              </div>
            </div>
            <div class="span-24 last prepend-top">
              <div class="span-8 align-right header-lg">
                <?= form_label('City','city') ?>
                <strong class="red">*</strong>
              </div>
              <div class="span-7 last">
                <?= form_input('city','','class="required"') ?>
              </div>
            </div>
            <div id="province" class="hidden span-24 last prepend-top">
              <div class="span-8 align-right header-lg">
                <?= form_label('State / Province','provinceCode') ?>
                <strong class="red">*</strong>
              </div>
              <div class="span-7 last">
                <select name="provinceCode" class="popup required"></select>
              </div>
            </div>
            <div class="span-24 last prepend-top">
              <div class="span-8 align-right header-lg">
                <?= form_label('Zip / Postal Code','postalCode') ?>
                <strong class="red">*</strong>
              </div>
              <div class="span-7 last">
                <?= form_input('postalCode','','class="required popup"') ?>
              </div>
            </div>
            <div class="span-24 last append-bottom prepend-top">
              <div class="span-8 align-right header-lg">
                <?= form_label('Phone','phone') ?>
                <strong class="red">*</strong>
              </div>
              <div class="span-7 last">
                <?= form_input('phone','','class="required digits help"') ?>
              </div>
              <div class="tooltip">We may call this phone number for verification purposes.</div>
            </div>
            <?= form_hidden('email',$this->auth_user->email_address) ?>
            <?= form_hidden('orderNumber',$orderNumber) ?>
          </form>
        </div>
      </div>
      <div id="verifyDiv" class="hide sectionEdit span-24">
        <div id="verifyHeader" class="portalHeaderEdit span-24">
          <div class="span-20 prepend-1 last">Add Payment Method</div>
          <div id="verify-cancelButton" class="last span-3">
            <a class="btn-cancel action" href="<?= HTW.'financials/payments/' ?>">Cancel</a>
          </div>
        </div>
        <div class="span-24">
          <div class="notice">
            Insert the exact amount (in USD) of the verification charge to verify your card. You can find out the amount within your bank's credit card transaction history.
          </div>
          <div id="verification-error" class="hidden error">
            Verification failed. If you need assistance, please contact us via phone (1-888-771-9675) or email (support@hiretheworld.com).
          </div>
          <form id="verify-form" method="post" action="<?= HTW. 'users/verifyPaymentMethod' ?>">
            <div class="span-16 last append-bottom prepend-8" id="tries"></div>
            <div class="span-16 last append-bottom prepend-8">
              <div class="span-4 align-right header-lg">
                <?= form_label('Transaction Amount','verification_amount') ?>
              </div>
              <div class="span-4 last">
                <?= form_input('verification_amount','','class="required number span-3"') ?>
              </div>
              <div class="last span-3">
                <a id="verifyButton" class="btn-submit action" href="#">Verify Your Card</a>
              </div>
            </div>
            <?= form_hidden('id','','class="forget"') ?>
          </form>
        </div>
      </div>
      <div id="viewDiv" class="portalContent span-24">
        <table class="span-23 last">
          <thead>
            <tr>
              <th class="span-7">Method</th>
              <th class="span-7">Status</th>
              <th class="span-7">Last Modified</th>
              <th class="span-2">&nbsp;</th>
            </tr>
          </thead>
          <tbody>
          <? foreach( $methods as $method ): $paymentMethod = $paymentMethodObject->load($method) ?>
            <tr>
              <td>
                <?= $paymentMethod->cardType() ?> ending in <?= $paymentMethod->_html->identifier ?>
              </td>
              <td>
              <? if ($paymentMethod->is('unverified')): ?>
                <strong class="red"><?= $paymentMethod->status() ?></strong>
                <a class="start_verification" href="<?= site_url('users/sendVerificationAmounts/'.$paymentMethod->id) ?>" title="Start verification process">[start verification]</a>
              <? elseif( $paymentMethod->is('inProgress') ): ?>
                <strong class="blue"><?= $paymentMethod->status() ?></strong>
                <a href="#" class="verify" title="Complete verification">[complete verification]</a>
                <?= form_hidden('id',$paymentMethod->id) ?>
                <?= form_hidden('tries',3 - $paymentMethod->tried) ?>
              <? elseif( $paymentMethod->is('active') ): ?>
                <strong><?= $paymentMethod->status() ?></strong>
                <? if( !$paymentMethod->primary ): ?>
                <a href="<?= HTW.'users/choosePrimaryPaymentMethod/'.$paymentMethod->id ?>" title="make this payment method primary">[make primary]</a>
                <? endif ?>
              <? endif ?>
              </td>
              <td><?= format($paymentMethod->date) ?></td>
              <td>
                <a href="<?= site_url('users/deletePaymentMethod/'.$paymentMethod->id.'/'.$orderNumber) ?>" title="delete" class="delete">delete</a>
              </td>
            </tr>
          <? endforeach ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
