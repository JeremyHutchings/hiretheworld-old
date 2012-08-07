<div class="span-18 last">
  <div id="addNewDiv" class="portalBlock hide sectionEdit span-18">
    <div id="addNewHeader" class="portalHeaderEdit span-18">
      <div class="span-16 prepend-1 last">Add Withdrawal Method</div>
      <div id="saveButton" class="last submit portalButtons">
        <a class="btn-cancel action" href="<?= site_url('users/withdrawalMethods/') ?>">Cancel</a>
      <div id="savePlaceholder" class="last span-3">&nbsp;</div>
        <a class="btn-submit action" href="#">Save</a>
      </div>
    </div>
    <div class="span-18">
      <form id="withdrawal-form" method="post" action="<?= site_url('users/saveWithdrawalMethods') ?>">
        <div class="span-18 append-bottom prepend-top">
          <div class="span-7 align-right header-lg">
          <?= form_label('Type:','type') ?>
          </div>
          <div class="span-9 last">
          <?= form_dropdown('type',$withdrawal_methods,'','class="required"') ?>
          </div>
        </div>
        <div id="credentials" class="span-18 credentials"></div>
        <? if( $this->auth_user->needsPassword() ): ?>
          <div class="span-18 append-bottom">
            <div class="span-9 align-right header-lg">
            <?= form_label('Select a password for your account: ', 'password_field') ?>
            </div>
            <div class="span-9 last">
              <?= form_password('password','','class="required" maxlength="500" id="password_field"') ?>
              <?= zenhelp(false, 'Since you registered using facebook, we need a password for your account. This password will be used to secure all of your account\'s payment activities') ?>
            </div>
          </div>
          <div class="span-18 append-bottom">
            <div class="span-9 align-right header-lg">
            <?= form_label('Confirm your password', 'confirm_password') ?>
            </div>
            <div class="span-9 last">
            <?= form_password('confirm_password','','class="required" id="confirm_password" maxlength="500" equalTo="#password_field"') ?>
            </div>
          </div>
        <? endif ?>
      </form>
    </div>
  </div>

  <table class="records-list">
    <thead class="header">
      <tr>
        <th>Method</th>
        <th>HTW Fee <?= zenhelp(false, 'Your transaction may still be subject to fees from the company you have chosen to transfer funds with.') ?></th>
        <th>Recipient</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
    <? foreach( $methods as $method ): $withdrawalMethod = $withdrawalMethodObject->load($method); ?>
      <tr>
        <td><?= $withdrawalMethod->_html->name() ?></td>
        <td><?= money($withdrawalMethod->fee()) ?></td>
        <td><?= $withdrawalMethod->_html->credentials() ?></td>
        <td>
          <a href="<?= site_url('users/deleteWithdrawalMethod/'.$method->id) ?>" title="Delete" class="delete">delete</a>
        </td>
      </tr>
    <? endforeach ?>
    </tbody>
  </table>
  <p>Money will be transferred to your account in accordance with our <a href="https://hiretheworld.zendesk.com/entries/20702071-deposit-schedule">Deposit Schedule</a>.
</div>
