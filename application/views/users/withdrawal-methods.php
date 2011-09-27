<div class="span-19 last">
  <div id="addNewDiv" class="portalBlock hide sectionEdit span-19">
    <div id="addNewHeader" class="portalHeaderEdit span-19">
      <div class="span-17 prepend-1 last">Add Withdrawal Method</div>
      <div id="saveButton" class="last submit portalButtons">
        <a class="btn-cancel action" href="<?= site_url('users/withdrawalMethods/') ?>">Cancel</a>
      <div id="savePlaceholder" class="last span-3">&nbsp;</div>
        <a class="btn-submit action" href="#">Save</a>
      </div>
    </div>
    <div class="span-19">
      <form id="withdrawal-form" method="post" action="<?= site_url('users/saveWithdrawalMethods') ?>">
        <div class="span-19 append-bottom prepend-top">
          <div class="span-9 align-right header-lg">
          <?= form_label('Type:','type') ?>
          </div>
          <div class="span-10 last">
          <?= form_dropdown('type',$withdrawal_methods,'','class="required"') ?>
          </div>
        </div>
        <div id="credentials" class="span-24 append-bottom credentials"></div>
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
