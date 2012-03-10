<div class="span-18">
  <div id="addNewDiv" class="portalBlock <?= $showForm ? '' : 'hide' ?> sectionEdit span-18">
    <div id="addNewHeader" class="portalHeaderEdit span-18">
      <div class="span-10 prepend-1 last">Add Payment Method</div>
    </div>
    <div class="span-18 last">
      <div class="span-15 prepend-2 last prepend-top">
        All new payment methods will be charged $10 for verification purposes.  This amount will be split into two separate charges onto your payment method which you will be asked to provide to fully activate your payment method.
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
        <? if( !$this->auth_user->securityQuestion()->exists() ): ?>
          <div class="span-18 append-bottom">
            <div class="span-8 align-right header-lg">
            <?= form_label('Type in a security question', 'question') ?>
            <strong class="red">*</strong>
            </div>
            <div class="span-7 last">
            <?= form_input('question',set_value('question'),'class="required" maxlength=500') ?>
            <a href="#" class="zenhelp" title="The answer to this question will be used to secure all of your account's payment activities"></a>
            </div>
          </div>
          <div class="span-18 append-bottom">
            <div class="span-8 align-right header-lg">
            <?= form_label('Type in your answer', 'answer') ?>
            <strong class="red">*</strong>
            </div>
            <div class="span-7 last">
            <?= form_input('answer',set_value('answer'),'class="required" maxlength=500') ?>
            </div>
          </div>
        <? endif ?>
        <div class="span-18 last append-bottom">
          <div class="span-8 align-right header-lg">
            &nbsp;
          </div>
          <div class="span-10 last">
            <?= form_checkbox('agree', '', false, 'class="required" id="agree"') ?>
            <span class="red">*</span>
            <?= form_label('I understand my credit card will be charged $10', 'agree') ?>
            <a href="#" id="contract-help" class="zenhelp" title="For more information about how your account will be charged, click <a href=&quot;http://hiretheworld.zendesk.com/entries/20892126-how-does-hiretheworld-charge-my-account&quot; target=&quot;_blank&quot;>here</a>."></a>
          </div>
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
  <div id="verify-content" class="hidden">
    <p><strong>Why must my card be verified</strong></p>
    <p>The HiretheWorld credit card verification process exists to help reduce and prevent credit card fraud. This process makes the hiring process more secure for both employers and service providers by protecting you against unauthorized use of your credit card.</p>
  </div>
  <table class="records-list">
    <thead class="header">
      <tr>
        <th class="span-6">Method</th>
        <th class="span-7">Status</th>
        <th class="span-5">Last Modified</th>
        <th class="span-1">&nbsp;</th>
      </tr>
    </thead>
    <tbody>
    <? foreach( $methods as $method ): $paymentMethod = $paymentMethodObject->load($method) ?>
      <tr>
        <td>
          <?= $paymentMethod->cardType() ?> ending in <?= $paymentMethod->_html->identifier ?>
        </td>
        <td>
        <? if( $paymentMethod->is('inProgress') ): ?>
          <strong class="blue"><?= $paymentMethod->status() ?></strong>
          <br />
          <a href="<?= site_url('users/verifyPaymentMethod/' . $paymentMethod->id) ?>" class="verify-complete" title="Complete verification">Complete verification process</a>
          <br />
          <a href="#" class="verify" title="Why verify">Why must my card be verified?</a>
          <?= form_hidden('id',$paymentMethod->id) ?>
          <?= form_hidden('tries',3 - $paymentMethod->tried) ?>
        <? elseif( $paymentMethod->is('active') ): ?>
          <strong><?= $paymentMethod->status() ?></strong>
          <? if( !$paymentMethod->primary ): ?>
          <a href="<?= site_url('users/choosePrimaryPaymentMethod/'.$paymentMethod->id) ?>" title="make this payment method primary">[make primary]</a>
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

  <? if( count($methods) == 0 ): ?>
  <div class="note">
    Use the “Add new method” button above to begin the payment method validation process. Click <a href="http://hiretheworld.zendesk.com/entries/503609-how-do-i-add-a-payment-method" target="_blank">here</a> for more detailed instructions.
  </div>
  <? endif ?>
</div>
