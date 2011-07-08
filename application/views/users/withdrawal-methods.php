<? $this->load->view('users/financials-filter') ?>
<div id="content" class="container">
  <div class="span-24 prepend-top append-bottom last">
    <div id="mainDiv" class="portalBlock container prepend-top">
      <div id="viewHeader" class="portalHeader span-24">
        <h3>Withdrawal Methods</h3>
        <a class="action btn-add" href="#">Add new method</a>
      </div>
      <div id="addNewDiv" class="hide sectionEdit span-24">
        <div id="addNewHeader" class="portalHeaderEdit span-24">
          <div class="span-17 prepend-1 last">Add Withdrawal Method</div>
          <div id="saveButton" class="last submit span-3 hide">
            <a class="btn-submit action" href="#">Save</a>
          </div>
          <div id="savePlaceholder" class="last span-3">&nbsp;</div>
          <div id="cancelButton" class="last span-3">
            <a class="btn-cancel action" href="<?= site_url('users/withdrawalMethods/') ?>">Cancel</a>
          </div>
        </div>
        <div class="span-24">
          <form id="withdrawal-form" method="post" action="<?= site_url('users/saveWithdrawalMethods') ?>">
            <div class="span-24 last append-bottom prepend-top">
              <div class="span-9 align-right header-lg">
              <?= form_label('Type:','type') ?>
              </div>
              <div class="span-14 last">
              <?= form_dropdown('type',$withdrawal_methods,'','class="required"') ?>
              </div>
            </div>
            <div id="credentials" class="span-24 last append-bottom credentials"></div>
          </form>
        </div>
      </div>
      <div id="viewDiv" class="portalContent span-24">
        <table class="span-23 last">
          <thead><tr><th>Method</th><th>Fees</th><th>Recipient</th><th>Action</th></tr></thead>
          <tbody>
          <? foreach( $methods as $method ): $withdrawalMethod = $withdrawalMethodObject->load($method); ?>
            <tr>
              <td><?= $withdrawalMethod->_html->name() ?></td>
              <td><?= money($withdrawalMethod->fee()) ?></td>
              <td><?= $withdrawalMethod->_html->credentials() ?></td>
              <td>
                <a href="<?= HTW.'users/deleteWithdrawalMethod/'.$method->id ?>" title="Delete" class="delete">delete</a>
              </td>
            </tr>
          <? endforeach ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
