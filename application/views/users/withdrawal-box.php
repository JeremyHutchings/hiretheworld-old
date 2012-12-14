<? if ($this->auth_user->withdrawalMethodTrustLevel() != 'n' || $this->auth_user->hasAdmin()): ?>
  <div class="span-3 prepend-15 last">
    <? if ( $this->auth_user->withdrawable() > 0 ): ?>
      <a href="#" class="action multi-click" id="withdraw-link">Withdraw</a>
    <? else: ?>
      <a href="#" class="action disabled" id="withdraw-link-disabled">Withdraw</a>
    <? endif ?>
  </div>
<? elseif( $this->auth_user->withdrawable() > 0): ?>
  <div class="span-14 prepend-4 prepend-top last">
    <p>
      In order to keep our community secure we are required to hold your first withdrawal request
      <? if (empty($this->auth_user->withdrawal_date)): ?>
        until we verify your identity.  Please contact HiretheWorld.
      <? else: ?>
        for <span class="security-time-left"><?= remainingTimeString($this->auth_user->withdrawal_date) ?></span>.
      <? endif ?>
      This is a one time security measure. All future withdrawal requests will be executed as per our normal withdrawal schedule. (Usually in a couple days).
    </p>
    <p>
      Want to get your funds faster? Verify your paypal account before submitting your withdrawal request to bypass the security period.
    </p>
  </div>
<? endif?>
<?= form_hidden('total_balance',$this->auth_user->withdrawable()) ?>
<div id="withdrawal-box" class="sectionEdit span-18 portalBlock hide">
  <div id="addNewDiv" class="portalHeaderEdit span-18">
    <div class="span-12 prepend-half last">Withdraw Money</div>
    <div class="portalButtons">
      <a href="#" class="action confirm-withdrawal">Withdraw Money</a>
      <a href="#" class="action multi-click cancel-withdrawal">Cancel</a>
    </div>
  </div>
  <div class="span-18 prepend-top append-bottom">
    <form id="withdraw-form" method="post" action="<?= site_url('users/withdrawMoney') ?>">
      <div class="span-18 append-bottom">
        <div class="span-7 align-right header-lg">
          <?= form_label('Method','type') ?>
        </div>
        <div class="span-7 last">
          <?= form_dropdown('type', $withdrawal_methods, '', 'class="required popup"') ?>
        </div>
      </div>

      <? if (!$this->auth_user->canWithdraw()): ?>
        <div id="withdrawal-held-warning" class="span-18 append-bottom hidden">
          <div class="span-7 prepend-7 last">
            <p>
              If this is an unverified PayPal account, we are required to hold your first withdrawal request
              <? if (empty($this->auth_user->withdrawal_date)): ?>
                until we verify your identity.
              <? else: ?>
                for <span class="security-time-left"><?= remainingTimeString($this->auth_user->withdrawal_date) ?></span>.
              <? endif ?>
              This is a one time security measure. All future withdrawal requests will be executed as per our normal withdrawal schedule. (Usually in a couple days).
            </p>
            <p>
              Want to get your funds faster? Verify your paypal account before submitting your withdrawal request to bypass the security period.
            </p>
          </div>
        </div>
      <? endif ?>

      <div class="span-18 append-bottom">
        <div class="span-7 align-right header-lg">
          <?= form_label('Recipient','method_id') ?>
        </div>
        <div class="span-7 last">
          <select name="method_id" class="required popup">
            <option value=''>Select One ...</option>
          </select>
        </div>
      </div>
      <div class="span-18 append-bottom">
        <div class="span-7 align-right header-lg">
          <?= form_label('Amount','sub_amount') ?>
        </div>
        <div class="span-7 last">
          <? $display = $this->auth_user->withdrawable(); ?>
          <? if ( $display < 0 ) $display = 0; ?>
          <?= form_input('sub_amount', $display, 'class="required number"') ?>
        </div>
        <div class = "span-10 last prepend-7">
          Note: You cannot withdraw promotional credits
        </div>
      </div>
      <div class="span-18 append-bottom">
        <div class="span-7 align-right header-lg">
          <?= form_label('Fee','fee') ?>
        </div>
        <div class="span-7 last" id="fee">
          --
        </div>
      </div>
      <div class="span-18 append-bottom">
        <div class="span-7 align-right header-lg">
          <?= form_label('Total','') ?>
        </div>
        <div class="span-7 last" id="total">
          --
        </div>
      </div>
      <div class="span-18 append-bottom">
        <div class="span-11 last">
          <?= form_hidden('amount') ?>
          <?= form_hidden('fee') ?>
        </div>
        <? if( !$this->auth_user->isHacked() ): ?>
          <div class="span-7 align-right header-lg">
            <?= form_label($this->auth_user->question(),'answer') ?>
          </div>
          <div class="span-7 last">
            <?= form_password('answer','','class="required"') ?>
          </div>
        <? endif ?>
      </div>
    </form>
  </div>
</div>
