<div class="span-5 first prepend-1">
  <div>In Escrow:</div>
  <span class="span-3">Total</span>
  <span class="span-2 last"><?= money($ledger->summary->total) ?></span>
  <span class="span-3">Available</span>
  <span class="span-2 last"><?= money($ledger->summary->escrow) ?></span>
  <? if( $this->auth_user->owns($job) ): ?>
    <a href="<?= site_url('freelance/assignments/fundEscrow/' . $assignment->id) ?>" class="action small silver">Fund Escrow</a>
  <? else: ?>
    <a href="<?= site_url('freelance/assignments/requestEscrow/' . $assignment->id) ?>" class="action small silver">Request Deposit</a>
  <? endif ?>
</div>
<div class="span-5">
  <div>Paid to Date:</div>
  <span class="span-3">Total</span>
  <span class="span-2 last"><?= money($ledger->employer_paid->debit) ?></span>
  <span class="span-3">Freelancer</span>
  <span class="span-2 last"><?= money($ledger->freelancer_paid->credit) ?></span>
  <? if( $this->auth_user->owns($job) ): ?>
    <a href="<?= site_url('freelance/assignments/makePayment/' . $assignment->id) ?>" class="action small">Make a Payment</a>
  <? else: ?>
    <a href="<?= site_url('freelance/assignments/requestPayment/' . $assignment->id) ?>" class="action small">Request Payment</a>
  <? endif ?>
</div>
<div class="span-5 prepend-1">
  <div>Balances:</div>
  <span class="span-3">Employer</span>
  <span class="span-2 last"><?= money($employer_balance) ?></span>
  <span class="span-3">Freelancer</span>
  <span class="span-2 last"><?= money($freelancer_balance) ?></span>

  <div>Requested:</div>
  <span class="span-3">Total</span>
  <span class="span-2 last"><?= money($ledger->proposed->total) ?></span>
  <span class="span-3">Available</span>
  <span class="span-2 last"><?= money($ledger->proposed->escrow) ?></span>

  <div>Pending:</div>
  <span class="span-3">Total</span>
  <span class="span-2 last"><?= money($ledger->pending->total) ?></span>
  <span class="span-3">Available</span>
  <span class="span-2 last"><?= money($ledger->pending->escrow) ?></span>
</div>

<?
?>

<div id="payments-history" class="span-17 prepend-top prepend-1 append-1">
  <table>
    <? $header = '
      <tr>
        <th class="t-date">Date</th>
        <th class="t-description">Description</th>
        <th class="t-action">Action</th>
        <th class="t-money">Escrow In</th>
        <th class="t-money">Paid Out</th>
      </tr>';
    ?>
    <thead><?= $header ?></thead>
    <tbody>
      <?
        foreach ($transaction_pairs as $transaction_id => $pair)
        {
          $parent_pair = (is_null($pair[0]->parent_id)) ? null : $transaction_pairs[$pair[0]->parent_id];

          $action = "unknown";
          $escrow_amount = 0;
          $paid_amount = 0;

          //var_dump($pair[0]);
          //var_dump($pair[1]);

          switch ($pair[0]->status)
          {
            case Ledger::$_STATUS['proposed'] :
              // cancelling transaction if parent id is set
              if (!is_null($pair[0]->parent_id))
              {
                continue 2;
              }

              if (is_null($pair[0]->project_id))
              {
                $action = "Deposit Request";
              }
              else
              {
                $action = "Payment Request";
              }

              $action .= ' of ' . money($pair[0]->debit);

              if (($pair[0]->attr & (Ledger::$_ATTR['completed'] | Ledger::$_ATTR['cancelled'])) == 0)
              {
                $action_class = 'class="action yellow tiny"';
                if ($this->auth_user->owns($job))
                {
                  $action_href = 'href="' . site_url("freelance/assignments/approveEscrowRequest/{$assignment->id}/{$transaction_id}") . '"';
                  $action = "<div>$action</div><a $action_class $action_href>Approve</a>";
                }
                else
                {
                  $action_href = 'href="' . site_url("freelance/assignments/cancelEscrowRequest/{$assignment->id}/{$transaction_id}") . '"';
                  $action = "<div>$action</div><a $action_class $action_href>Cancel</a>";
                }

              }

              break;
            case Ledger::$_STATUS['cancelled'] :
              // cancelling transaction if it doesn't match parent
              // transaction details
              if (($pair[0]->user_id != $parent_pair[0]->user_id) || ($pair[0]->project_id != $parent_pair[0]->project_id))
              {
                continue 2;
              }

              if (is_null($pair[0]->project_id))
              {
                $action = "Deposit Request";
              }
              else
              {
                $action = "Payment Request";
              }

              $action = "Cancelled $action of " . money($pair[0]->debit);

              break;
            case Ledger::$_STATUS['pending'] :
              // don't show completed pending transactions because we
              // should show the completed transaction instead
              if ($pair[0]->attr & Ledger::$_ATTR['completed'])
              {
                continue 2;
              }

              if (($pair[0]->user_id != $pair[1]->user_id) && (!is_null($pair[1]->user_id)))
              {
                continue 2;
              }
              elseif (is_null($pair[0]->project_id))
              {
                $action = "Pending Deposit";
              }
              else
              {
                $action = "Pending Payment";
              }

              if (is_numeric($pair[1]->user_id) && is_null($pair[1]->project_id))
              {
                $action .= ' to Freelancer';
              }

              $action .= ' of ' . money($pair[0]->debit);

              break;
            case Ledger::$_STATUS['completed'] :
              if ($pair[1]->credit <= 0)
              {
                continue 2;
              }
              elseif (($pair[1]->user_id == $employer_id) && ($pair[1]->project_id == $project_id))
              {
                if ($pair[0]->type != $pair[1]->type)
                {
                  // ignore type conversions
                  continue 2;
                }

                $action = 'Deposit into Escrow';
                $escrow_amount = $pair[1]->credit;
              }
              elseif (is_null($pair[1]->user_id) && ($pair[1]->project_id == $project_id))
              {
                switch ($pair[1]->type)
                {
                  case Ledger::$_TYPE['fees'] :
                    $action = 'HiretheWorld fee';
                    break;
                  case Ledger::$_TYPE['taxes'] :
                    $action = 'Taxes';
                    break;
                }

                $paid_amount = $pair[1]->credit;
              }
              elseif (($pair[1]->user_id == $freelancer_id) && ($pair[0]->project_id == $project_id) && is_null($pair[1]->project_id))
              {
                $action = 'Payment to Freelancer';
                $paid_amount = $pair[1]->credit;
              }
              elseif (($pair[0]->user_id == $employer_id) && ($pair[1]->user_id == $freelancer_id))
              {
                continue 2;
              }

              break;
            default :
              // continue to next foreach on unhandled status
              continue 2;
          }

          $escrow_amount = (empty($escrow_amount)) ? '&nbsp;' : money($escrow_amount);
          $paid_amount = (empty($paid_amount)) ? '&nbsp;' : money($paid_amount);
      ?>
        <tr>
          <td class="t-date"><strong><?= date_format(new DateTime($pair[0]->modified), 'M d, Y, h:ia') ?></strong></td>
          <td class="t-description"><?= $pair[0]->note ?></td>
          <td class="t-action"><?= $action ?></td>
          <td class="t-money"><?= $escrow_amount ?></td>
          <td class="t-money"><?= $paid_amount ?></td>
        </tr>
      <?
        } // foreach ($transaction_pairs)
      ?>
    </tbody>
    <tfoot><?= $header ?></tfoot>
  </table>
</div>

<? // remove below this line ?>
    <?
      foreach( $assignment->payments() as $payment ):
        $payment = $paymentObject->load($payment);
        $amount = ($this->auth_user->owns($assignment)) ? $payment->amount : $payment->amount * ( 1 - $assignment->feeRate() );
    ?>
      <tr>
        <td class="t-date"><strong><?= date_format(new DateTime($payment->date), 'M d, Y, h:ia') ?></strong></td>
        <td class="t-description">
          <strong><?= $payment->getSubtype() ?> <?= money($amount) ?></strong>
          <? if( !empty($payment->note) ): ?>
            <em><?= $payment->note ?></em>
          <? endif ?>
        </td>
        <td class="t-action">
          <strong class="icon-ok-small">
            <? if( $this->auth_user->owns($job) ): ?>
            You approved payment
            <? else: ?>
            Approved payment
            <? endif ?>
          </strong>
        </td>
        <td class="t-money">&nbsp;</td>
        <td class="t-money"><?= money($amount) ?></td>
      </tr>
    <? endforeach ?>
