<? $this->load->view('freelance/assignments/payments_summary'); ?>
<div id="payments-history" class="span-17 prepend-top prepend-1 append-1">
  <table>
    <? $header = '
      <tr>
        <th class="t-date">Date</th>
        <th class="t-description">Description</th>
        <th class="t-action">Action</th>
        <th class="t-money">Escrow In</th>
        <th class="t-money">Paid Out</th>
        <th class="t-expand">&nbsp;</th>
        <th class="t-filler">&nbsp;</th>
      </tr>';
    ?>
    <thead><?= $header ?></thead>
    <tbody>
      <?
        foreach ($invoices as $invoice_data)
        {
          $invoice->load($invoice_data);

          $modified = $invoice->modified;
          $note = $invoice->note;

          $action_field = '';
          $action = '';
          $action_icon = '';
          $action2 = '';
          $action2_icon = '';

          $escrow_amount = 0;
          $paid_amount = 0;

          $action_type = 'undefined';
          if ($invoice->isAction('fr_escrow'))
          {
            $action_type = 'Escrow deposit';
            $action_approve = 'Fund Escrow';
            $action_cancel = 'Cancel Funding Request';
            $action_final = 'Escrow deposit';
          }
          elseif ($invoice->isAction('fr_payment'))
          {
            $action_type = 'Payment';
            $action_approve = 'Release Payment';
            $action_cancel = 'Cancel Payment Request';
            $action_final = 'Payment';
            $action_final .= ($invoice->isAction('rel_freelancer')) ? ' request' : '';
          }

          $action_type .= ($invoice->isAction('rel_freelancer')) ? ' request' : '';
          $description_action = $action_type . ' of ' . money($invoice->rawTotal());

          $description = '<div class="description-action">' . $description_action . '</div>';
          $description .= '<div class="description-note">' . $note . '</div>';

          switch ($invoice->status)
          {
            case Ledger::$_STATUS['proposed'] :
              $transaction_id = $invoice->proposedTransactionId();
              $action_class = 'class="action yellow tiny last"';
              $action_href_cancel = 'href="' . site_url("freelance/assignments/cancelEscrowRequest/{$assignment->id}/{$transaction_id}") . '"';

              if ($this->auth_user->owns($job))
              {
                $action_href = 'href="' . site_url("freelance/assignments/approveEscrowRequest/{$assignment->id}/{$transaction_id}") . '"';
                $action_field = "<a $action_class $action_href>$action_approve</a>";

                if ($invoice->isAction('fr_escrow') || ($invoice->amt_total > $ledger->summary->total))
                {
                  $action_field .= " <a $action_class $action_href_cancel>Decline</a>";
                }
                else
                {
                  $action_field .= " <a $action_class href=\"#\">Dispute</a>";
                }

              }
              else
              {
                $action_field = "<a $action_class $action_href_cancel>$action_cancel</a>";
              }

              break;

            case Ledger::$_STATUS['pending'] :
              $action = $action_final . ' ';
              $action .= ($invoice->isAction('rel_freelancer')) ? 'approved' : 'successful';
              $action_icon = 'ok';

              $action2 = "Waiting for system";
              $action2_icon = 'pending';

              break;

            case Ledger::$_STATUS['cancelled'] :
              $action = $action_final . ' ';
              $action_icon = 'notok';

              if ($invoice->isAction('rel_system'))
              {
                $action .= 'cancelled';
                $action2 = '(by system)';
              }
              elseif ($invoice->isAction('rel_employer'))
              {
                $action .= 'declined';

                if (($invoice->amt_total > $ledger->summary->total) || $invoice->isAction('fr_escrow') || $this->auth_user->owns($job))
                {
                  $action2 = '(by employer)';
                }
                else
                {
                  $action_class = 'class="action yellow tiny last"';
                  $action2 = "<a $action_class href=\"#\">Dispute</a>";
                }

              }
              else
              {
                $action .= 'cancelled';
                $action2 = '(by freelancer)';
              }

              break;

            case Ledger::$_STATUS['completed'] :
              $action = $action_final . ' ';
              $action .= ($invoice->isAction('rel_freelancer')) ? 'approved' : 'successful';
              $action_icon = 'ok';

              if ($invoice->isAction('fr_escrow'))
              {
                $escrow_amount = $invoice->rawTotal();
              }
              elseif ($invoice->isAction('fr_payment'))
              {
                $paid_amount = $invoice->rawTotal();
              }

              break;
          }

          if (!empty($action_icon))
          {
            $action_class = "class = \"icon-{$action_icon}-small\"";
            $action_field .= "<strong $action_class>$action</strong>";
          }

          if (!empty($action2_icon))
          {
            $action_class = "class = \"icon-{$action2_icon}-small\"";
            $action_field .= "<strong $action_class>$action2</strong>";
          }
          elseif (!empty($action2))
          {
            $action2_icon = 'null';
            $action_class = "class = \"icon-{$action2_icon}-small\"";
            $action_field .= "<strong $action_class>$action2</strong>";
          }

          $escrow_amount_field = (empty($escrow_amount)) ? '&nbsp;' : money($escrow_amount);
          $paid_amount_field = (empty($paid_amount)) ? '&nbsp;' : money($paid_amount);
      ?>
        <tr>
          <td class="t-date"><?= date_format(new DateTime($modified), 'M d, Y, h:ia') ?></td>
          <td class="t-description"><?= $description ?></td>
          <td class="t-action"><?= $action_field ?></td>
          <td class="t-money"><?= $escrow_amount_field ?></td>
          <td class="t-money"><?= $paid_amount_field ?></td>
          <td class="t-expand"><img src="<?= site_url("application/images/icon/expand.png") ?>"><img src="<?= site_url("application/images/icon/collapse.png") ?>" class="hidden"></td>
        </tr>
      <?
          //$detail_in = (empty($escrow_amount)) ?

          // show detail lines
          $details[] = array('Payment to Freelancer', 0, 1);
          $details[] = array('HiretheWorld fee', 0, 1);
          $details[] = array('Taxes', 0, 1);

          foreach ($details as $detail)
          {
            $detail_description = $detail[0];
            $detail_in = $detail[1];
            $detail_out = $detail[2];

            if (($detail_in > 0) || ($detail_out > 0))
            {
      ?>
        <tr>
          <td class="t-date">&nbsp;</td>
          <td class="t-description"><?= $detail_description ?></td>
          <td class="t-action">&nbsp;</td>
          <td class="t-money"><?= ($detail_in > 0) ? money($detail_in) : '&nbsp;' ?></td>
          <td class="t-money"><?= ($detail_out > 0) ? money($detail_out) : '&nbsp;' ?></td>
          <td class="t-expand"><img src="<?= site_url("application/images/icon/expand.png") ?>"><img src="<?= site_url("application/images/icon/collapse.png") ?>" class="hidden"></td>
        </tr>
      <?
            } // if (detail values > 0)

          } // foreach ($details)

        } // foreach ($transaction_pairs)
      ?>
    </tbody>
  </table>
</div>
