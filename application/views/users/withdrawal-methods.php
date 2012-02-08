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
          <div class="span-9 align-right header-lg">
          <?= form_label('Type:','type') ?>
          </div>
          <div class="span-9 last">
          <?= form_dropdown('type',$withdrawal_methods,'','class="required"') ?>
          </div>
        </div>
        <div id="credentials" class="span-18 credentials"></div>
        <? if( !$this->auth_user->securityQuestion()->exists() ): ?>
          <div class="span-18 append-bottom">
            <div class="span-9 align-right header-lg">
            <?= form_label('Type in a security question:', 'question') ?>
            </div>
            <div class="span-9 last">
            <?= form_input('question','','class="required" maxlength=500') ?>
            <a href="#" class="zenhelp" title='We will ask you this question, when you want to withdraw money from your HiretheWorld account.' ></a>
            </div>
          </div>
          <div class="span-18 append-bottom">
            <div class="span-9 align-right header-lg">
            <?= form_label('Type in your answer:', 'answer') ?>
            </div>
            <div class="span-9 last">
            <?= form_input('answer','','class="required" maxlength=500') ?>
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
        <th>Fees</th>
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
</div>
