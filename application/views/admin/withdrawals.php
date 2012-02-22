<div id="header-yellow">
  <div class="container">
    <h1>Withdrawls</h1>
    <? $this->load->view('admin/admin-header') ?>
  </div>
</div>
<div id="content">
  <div class="container">
    <div class="span-22 prepend-1 append-1 prepend-top last">
      <table class="span-22 last">
        <tr>
          <th class="first">User</th>
          <th>Method</th>
          <th>Address</th>
          <th>Amount</th>
          <th>&nbsp;</th>
        </tr>
        <? foreach($withdrawals as $withdrawal): $withdrawal = $withdrawalObject->load($withdrawal) ?>
          <tr>
          <td><?= $withdrawal->method()->owner()->_html->user_name ?></td>
          <td><?= $withdrawal->method()->_html->name() ?></td>
          <td><?= $withdrawal->method()->_html->credentials() ?></td>
          <td><?= money($withdrawal->amount) ?></td>
          <td>
            [<a href="<?= HTW.'admin/loginAs/'.$withdrawal->method()->user_id.'/' ?>" target="_blank">login as user</a>]
            <? if( $withdrawal->status == withdrawal::$_STATUS['Requested'] ): ?>
              <br />
              [<a href="<?= HTW.'admin/processWithdrawal/'.$withdrawal->id.'/' ?>">Mark as Paid</a>]
              <? if (!empty($withdrawal->invoice_id)): ?>
                <br />
                [<a href="<?= HTW.'admin/processCancelWithdrawal/'.$withdrawal->id.'/' ?>">Cancel Withdrawal</a>]
              <? endif ?>
            <? endif ?>
          </td>
          </tr>
        <? endforeach ?>
      </table>
    </div>
  </div>
</div>
