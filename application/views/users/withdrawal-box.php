<? if( $this->auth_user->withdrawable() > 0 ): ?>
  <div class="span-3 prepend-19 last">
    <a href="#" class="action" id="withdraw-link">Withdraw</a>
  </div>
  <?= form_hidden('total_balance',$this->auth_user->withdrawable()) ?>
<? endif ?>
<div id="withdrawal-box" class="sectionEdit span-24 portalBlock hide">
  <div id="addNewDiv" class="portalHeaderEdit span-24">
    <div class="span-16 prepend-1 last">Withdraw Money</div>
    <div class="span-4">
      <a href="#" class="action confirm-withdrawal">Withdraw Money</a>
    </div>
    <div class="span-3 last">
      <a href="#" class="action cancel-withdrawal">Cancel</a>
    </div>
  </div>
  <div class="span-24 prepend-top append-bottom">
    <form id="withdraw-form" method="post" action="<?= site_url('users/withdrawMoney') ?>">
      <div class="span-24 append-bottom">
        <div class="span-8 align-right header-lg">
          <?= form_label('Method','type') ?>
        </div>
        <div class="span-7 last">
          <?= form_dropdown('type',$withdrawal_methods,'','class="required popup"') ?>
        </div>
      </div>
      <div class="span-24 append-bottom">
        <div class="span-8 align-right header-lg">
          <?= form_label('Recipient','method_id') ?>
        </div>
        <div class="span-7 last">
          <select name="method_id" class="required popup">
            <option value=''>Select One ...</option>
          </select>
        </div>
      </div>
      <div class="span-24 append-bottom">
        <div class="span-8 align-right header-lg">
          <?= form_label('Amount','sub_amount') ?>
        </div>
        <div class="span-14 last">
          <? $display = $this->auth_user->withdrawable(); ?>
          <? if ( $display < 0 ) $display = 0; ?>
          <?= form_input('sub_amount', $display, 'class="required number"') ?>
          Note: You cannot withdraw promotional credits
        </div>
      </div>
      <div class="span-24 append-bottom">
        <div class="span-8 align-right header-lg">
          <?= form_label('Fee','fee') ?>
        </div>
        <div class="span-7 last" id="fee">
          -- 
        </div>
      </div>
      <div class="span-24 append-bottom">
        <div class="span-8 align-right header-lg">
          <?= form_label('Total','') ?>
        </div>
        <div class="span-7 last" id="total">
          --
        </div>
      </div>
      <div class="span-24 append-bottom">
        <div class="span-11 last">
          <?= form_hidden('amount') ?>
          <?= form_hidden('fee') ?>
        </div>
        <div class="span-8 align-right header-lg">
          <?= form_label('Password','password') ?>
        </div>
        <div class="span-7 last">
          <?= form_password('password','','class="required"') ?>
        </div>
      </div>
    </form>
  </div>
</div>
