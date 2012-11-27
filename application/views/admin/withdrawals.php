<div>
  <div class="container">
    <h1>Withdrawals</h1>
    <? $this->load->view_escaped('admin/admin-header') ?>
  </div>
</div>
<div id="content">
  <div class="container">
    <div class="span-22 prepend-1 append-1 prepend-top last">
      <table class="span-22 last">
        <tr>
          <th class="first">Inv#</th>
          <th>User</th>
          <th>Method</th>
          <th>Address</th>
          <th>Amount</th>
          <th>Request Date</th>
          <th>&nbsp;</th>
        </tr>
        <? foreach($withdrawals as $withdrawal): $withdrawal = $withdrawalObject->load($withdrawal) ?>
          <?
            $user = get_instance()->load->model_temp('htw_user', true);
            $user->read($withdrawal->method()->user_id);
          ?>
          <tr>
          <td><?= $withdrawal->_html->invoice_id ?></td>
          <td><?= $withdrawal->method()->owner()->_html->user_name ?></td>
          <td>
            <?= $withdrawal->method()->_html->name() ?>
            <? if (!$user->canWithdraw()): ?>
              <br />
              <? if (empty($user->withdrawal_date)): ?>
                This user is untrusted
              <? else: ?>
                Earliest withdrawal date is <?= $user->withdrawal_date ?>
              <? endif ?>
            <? endif ?>
            <? if( $user->hasComplaints() ): ?>
              <br />
              This user has complaints
            <? endif ?>
          </td>
          <td><?= $withdrawal->method()->_html->credentials() ?></td>
          <td><?= money($withdrawal->amount) ?></td>
          <td><?= $withdrawal->_html->date ?></td>
          <td>
            [<a href="<?= site_url('admin/loginAs/'.$withdrawal->method()->user_id.'/') ?>" target="_blank">login as user</a>]
            <? if( $withdrawal->status == withdrawal::$_STATUS['Requested'] ): ?>
              <br />
              <? if ($withdrawal->method()->type == 3): ?>
                [<a href="#" id="<?= $withdrawal->id ?>" class="wu-confirm">Mark as Paid</a>]
              <? else: ?>
                [<a href="<?= site_url('admin/processWithdrawal/'.$withdrawal->id.'/') ?>">Mark as Paid</a>]
              <? endif ?>
              <? if (!empty($withdrawal->invoice_id)): ?>
                <br />
                [<a href="<?= site_url('admin/processCancelWithdrawal/'.$withdrawal->id.'/') ?>">Cancel Withdrawal</a>]
              <? endif ?>
              <br />
              [<a href="<?= site_url('admin/securityReports/' . $withdrawal->method()->user_id) ?>" target="_blank">Security Reports</a>]
            <? endif ?>
          </td>
          </tr>
        <? endforeach ?>
      </table>
    </div>
  </div>
</div>
