<div class="summary container span-4-5 prepend-1 last">
  <div class="summary title">Requested</div>
  <span class="span-2-5 last ">Total</span>
  <span class="span-2 last summary funds"><?= money($ledger->proposed->total) ?></span>
  <span class="span-2-5 last">- Tax and Fees</span>
  <span class="span-2 last summary funds"><?= money($ledger->proposed->total - $ledger->proposed->escrow) ?></span>
  <span class="span-2-5 last">Available</span>
  <span class="span-2 last summary funds"><?= money($ledger->proposed->escrow) ?></span>
</div>
<div class="summary container internal span-4-5 last">
  <div class="summary title">Pending</div>
  <span class="span-2-5 last">Total</span>
  <span class="span-2 last summary funds"><?= money($ledger->pending->total) ?></span>
  <span class="span-2-5 last">- Tax and Fees</span>
  <span class="span-2 last summary funds"><?= money($ledger->pending->total - $ledger->pending->escrow) ?></span>
  <span class="span-2-5 last">Available</span>
  <span class="span-2 last summary funds"><?= money($ledger->pending->escrow) ?></span>
</div>
<div class="summary container internal span-4-5 last">
  <div class="summary title">In Escrow</div>
  <span class="span-2-5 last">Total</span>
  <span class="span-2 last summary funds"><?= money($ledger->summary->total) ?></span>
  <span class="span-2-5 last">- Tax and Fees</span>
  <span class="span-2 last summary funds"><?= money($ledger->summary->total - $ledger->summary->escrow) ?></span>
  <span class="span-2-5 last">Available</span>
  <span class="span-2 last summary funds"><?= money($ledger->summary->escrow) ?></span>
  <div class="escrow-button-container">
  <? if( $this->auth_user->owns($job) ): ?>
    <a href="<?= site_url('freelance/assignments/fundEscrow/' . $assignment->id) ?>" class="span-3 action small silver">Fund Escrow</a>
  <? else: ?>
    <a href="<?= site_url('freelance/assignments/requestEscrow/' . $assignment->id) ?>" class="span-3 action small silver">Request Deposit</a>
  <? endif ?>
  </div>
</div>
<div class="summary container internal span-4-5 last">
  <div class="summary title">Paid to Date</div>
  <span class="span-2-5 last">Total</span>
  <span class="span-2 last summary funds"><?= money($ledger->employer_paid->debit) ?></span>
  <span class="span-2-5 last">- Tax and Fees</span>
  <span class="span-2 last summary funds"><?= money($ledger->employer_paid->debit - $ledger->freelancer_paid->credit) ?></span>
  <span class="span-2-5 last">Available</span>
  <span class="span-2 last summary funds"><?= money($ledger->freelancer_paid->credit) ?></span>
  <div class="escrow-button-container">
  <? if( $this->auth_user->owns($job) ): ?>
    <a href="<?= site_url('freelance/assignments/makePayment/' . $assignment->id) ?>" class="span-3 action small">Make a Payment</a>
  <? else: ?>
    <a href="<?= site_url('freelance/assignments/requestPayment/' . $assignment->id) ?>" class="span-3 action small">Request Payment</a>
  <? endif ?>
  </div>
</div>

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

          $action = '';
          $action_icon = '';
          $escrow_amount = 0;
          $paid_amount = 0;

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
                $description_action = 'Escrow deposit request';
                $action_approve = 'Fund Escrow';
                $action_cancel = 'Cancel Funding Request';
                $action_final = 'Escrow deposit';
              }
              else
              {
                $description_action = "Payment Request";
                $action_approve = 'Release Payment';
                $action_cancel = 'Cancel Payment Request';
                $action_final = 'Payment request';
              }

              $description_action .= ' of ' . money($pair[0]->debit);

              if (($pair[0]->attr & (Ledger::$_ATTR['completed'] | Ledger::$_ATTR['cancelled'])) == 0)
              {
                $action_class = 'class="action yellow tiny last"';
                if ($this->auth_user->owns($job))
                {
                  $action_href = 'href="' . site_url("freelance/assignments/approveEscrowRequest/{$assignment->id}/{$transaction_id}") . '"';
                  $action = "<a $action_class $action_href>$action_approve</a>";
                  $action .= " <a $action_class href=\"#\">Dispute</a>";
                }
                else
                {
                  $action_href = 'href="' . site_url("freelance/assignments/cancelEscrowRequest/{$assignment->id}/{$transaction_id}") . '"';
                  $action = "<a $action_class $action_href>$action_cancel</a>";
                }

              }
              else
              {
                if ($pair[0]->attr & Ledger::$_ATTR['completed'])
                {
                  $action = "$action_final approved";
                  $action_icon = 'ok';
                }
                elseif ($pair[0]->attr & Ledger::$_ATTR['cancelled'])
                {
                  $action = "$action_final cancelled";
                  $action_icon = 'notok';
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
                $description_action = "Deposit Request";
              }
              else
              {
                $description_action = "Payment Request";
              }

              $description_action = "Cancelled $description_action of " . money($pair[0]->debit);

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
                $description_action = "Pending Deposit";
              }
              else
              {
                $description_action = "Pending Payment";
              }

              if (is_numeric($pair[1]->user_id) && is_null($pair[1]->project_id))
              {
                $description_action .= ' to Freelancer';
              }

              $description_action .= ' of ' . money($pair[0]->debit);

              $action = "Waiting for system";
              $action_icon = 'pending';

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

                $description_action = 'Deposit into Escrow';
                $escrow_amount = $pair[1]->credit;
              }
              elseif (is_null($pair[1]->user_id) && ($pair[1]->project_id == $project_id))
              {
                switch ($pair[1]->type)
                {
                  case Ledger::$_TYPE['fees'] :
                    $description_action = 'HiretheWorld fee';
                    break;
                  case Ledger::$_TYPE['taxes'] :
                    $description_action = 'Taxes';
                    break;
                }

                $paid_amount = $pair[1]->credit;
              }
              elseif (($pair[1]->user_id == $freelancer_id) && ($pair[0]->project_id == $project_id) && is_null($pair[1]->project_id))
              {
                $description_action = 'Payment to Freelancer';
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

          $description = '<div class="description-action">' . $description_action . '</div>';
          $description .= '<div class="description-note">' . $pair[0]->note . '</div>';

          if (!empty($action_icon))
          {
            $action_class = "class = \"icon-{$action_icon}-small\"";
            $action = "<strong $action_class>$action</strong>";
          }

          $escrow_amount = (empty($escrow_amount)) ? '&nbsp;' : money($escrow_amount);
          $paid_amount = (empty($paid_amount)) ? '&nbsp;' : money($paid_amount);
      ?>
        <tr>
          <td class="t-date"><?= date_format(new DateTime($pair[0]->modified), 'M d, Y, h:ia') ?></td>
          <td class="t-description"><?= $description ?></td>
          <td class="t-action"><?= $action ?></td>
          <td class="t-money"><?= $escrow_amount ?></td>
          <td class="t-money"><?= $paid_amount ?></td>
        </tr>
      <?
        } // foreach ($transaction_pairs)
      ?>
    </tbody>
  </table>
</div>
