<? $this->load->view('freelance/assignments/payments_summary'); ?>
<div id="payments-history" class="span-17 prepend-top prepend-1 append-1">
  <table>
    <thead>
      <tr>
        <th class="t-date">Date</th>
        <th class="t-description">Description</th>
        <th class="t-action">Action</th>
        <th class="t-money">Escrow</th>
        <th class="t-money">Payment</th>
        <th class="t-expand">&nbsp;</th>
        <th class="t-filler">&nbsp;</th>
      </tr>
    </thead>
    <tbody>
      <?
        $total_escrow = 0;
        $total_payment = 0;

        foreach ($invoices as $invoice_data)
        {
          $invoice->load($invoice_data);

          if ( $invoice->isAction('flag_fail')
            or ( $this->auth_user->owns($job) && $invoice->isAction('fr_autobill_locked') )
            or ( !$this->auth_user->owns($job) && $invoice->isAction('fr_autobill_review') && $invoice->status == Ledger::$_STATUS['completed'] )
          )
          {
            continue;
          }

          $modified = $invoice->modified;
          $created = $invoice->created;
          $note = $invoice->_html->note;

          $action = '';
          $action_icon = '';
          $action_field = '';
          $action2 = '';
          $action2_icon = '';
          $action2_field = '';

          $escrow_amount = 0;
          $paid_amount = 0;
          $project_amount = 0;

          $hide_expand = false;

          $action_type = 'undefined';
          if ($invoice->isAction('subsystem_system') && $invoice->isAction('sys_refund'))
          {
            $action_type = 'Escrow refund';
            $action_approve = '';
            $action_cancel = '';
            $action_final = 'Escrow refund';
          }
          elseif ($invoice->isAction('fr_escrow'))
          {
            $action_type = 'Escrow';
            $action_type .= ($invoice->isAction('rel_freelancer')) ? ' request' : ' deposit';
            $action_approve = 'Fund Escrow';
            $action_cancel = 'Cancel';
            $action_final = 'Escrow';
            $action_final .= ($invoice->isAction('rel_freelancer')) ? ' request' : ' deposit';
          }
          elseif ($invoice->isAction('fr_payment'))
          {
            $action_type = 'Payment';
            $action_type .= ($invoice->isAction('rel_freelancer')) ? ' request' : '';
            $action_approve = 'Make Payment';
            $action_cancel = 'Cancel';
            $action_final = 'Payment';
            $action_final .= ($invoice->isAction('rel_freelancer')) ? ' request' : '';
          }
          elseif ($invoice->isAction('fr_autobill'))
          {
            $action_type = 'Payment';
            $action_approve = 'Make Payment';
            $action_cancel = '';
            $action_final = 'Payment';

            if( isset($invoice->project_id) )
            {
              $pay_week = strtotime('monday last week', strtotime($created));
              $note = '<a href="' . site_url('freelance/assignments/timeline/' . $assignment->id . '/' . date('M d,Y', $pay_week) . '/week'  ) . '">' . $note . '</a>';
            }
          }

          $description_action = money($invoice->rawTotal()) . ' ' . $action_type;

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

                if (($invoice->isAction('fr_escrow') || ($invoice->amt_total > $ledger->summary->total)) && !$invoice->isAction('fr_autobill'))
                {
                  $action_field .= " <a $action_class $action_href_cancel>Decline</a>";
                }
                elseif ($invoice->isAction('flag_disputed'))
                {
                  $action2_field = $action_field;
                  $action_field = '';

                  $action = 'Dispute Raised';
                  $action_icon = 'pending';
                }
                elseif ( $invoice->isAction('fr_autobill_overtime') )
                {
                  $action_href = 'href="' . site_url("freelance/assignments/cancelEscrowRequest/{$assignment->id}/{$transaction_id}") . '"';
                  $action_field .= " <a $action_class $action_href>Decline</a>";
                }
                else
                {
                  $action_href = 'href="' . site_url("freelance/assignments/dispute_payment_request/{$assignment->id}/{$transaction_id}") . '"';
                  $action_field .= " <a $action_class $action_href>Dispute</a>";
                }
              }
              else
              {
                if( $action_cancel )
                {
                  $action_field = "<a $action_class $action_href_cancel>$action_cancel</a>";
                }

                if ($invoice->isAction('flag_disputed'))
                {
                  $action2_field = $action_field;
                  $action_field = '';

                  $action = 'Dispute Raised';
                  $action_icon = 'pending';
                }
                elseif ($invoice->isAction('fr_autobill_review'))
                {
                  $action2_field = $action_field;
                  $action_field = '';

                  $action = 'Payment being reviewed';
                  $action_icon = 'pending';
                }
                elseif ($invoice->isAction('fr_autobill_overtime'))
                {
                  $action2_field = $action_field;
                  $action_field = '';

                  $action = 'Overtime payment being reviewed';
                  $action_icon = 'pending';
                }
                elseif ($invoice->isAction('fr_autobill_locked'))
                {
                  $action2_field = $action_field;
                  $action_field = '';

                  $escrow_amount = $invoice->rawTotal();

                  $action = 'Payment Locked';
                  $action2 = 'Relaese date: ' . date('M d, Y', strtotime($invoice->trigger_date));
                  $action_icon = 'pending';
                }
              }

              break;

            case Ledger::$_STATUS['pending'] :
              $action = $action_final . ' ';
              $action .= ($invoice->isAction('rel_freelancer')) ? 'approved' : 'successful';
              $action_icon = 'ok';

              if ($invoice->isAction('flag_final'))
              {
                $action2 = 'pending ' . zenhelp('final-payment', 'The final payment will be transferred to your account after giving the employer feedback.');
              }
              else
              {
                $action2 = 'pending ' . zenhelp('pending', 'HiretheWorld processes payments less than $10 every 8 hours.');
              }

              $action2_icon = 'pending';

              break;

            case Ledger::$_STATUS['cancelled'] :
              $action = $action_final . ' ';
              $action_icon = 'notok';

              if ($invoice->isAction('flag_fail'))
              {
                $action .= 'failed';
                $action2 = '(cancelled by system)';
              }
              elseif ($invoice->isAction('rel_system'))
              {
                $action .= 'cancelled';
                $action2 = '(by system)';
              }
              elseif ($invoice->isAction('rel_employer'))
              {
                $action .= 'declined';

                if (($invoice->amt_total > $ledger->summary->total) || $invoice->isAction('fr_escrow') || $this->auth_user->owns($job))
                {
                  $action = 'Employer Declined';
                }
                elseif ($invoice->isAction('flag_disputed'))
                {
                  $action2_icon = 'pending';
                  $action2 = 'Disputed';
                }
                else
                {
                  $invoice_id = $invoice->id;

                  $action_class = 'class="action yellow tiny last"';
                  $action_href = 'href="' . site_url("freelance/assignments/dispute_payment_decline/{$assignment->id}/{$invoice_id}") . '"';
                  $action2 = "<a $action_class $action_href>Dispute</a>";
                }

              }
              else
              {
                $action = 'Freelancer Cancelled';
              }

              break;

            case Ledger::$_STATUS['completed'] :
              $action = ($invoice->isAction('rel_freelancer')) ? 'Employer Approved' : $action_final . ' successful';
              $action_icon = 'ok';

              if ($invoice->isAction('subsystem_system') && $invoice->isAction('sys_refund'))
              {
                $project_amount = $invoice->prj_subtotal;
              }
              elseif ($invoice->isAction('fr_escrow'))
              {
                $escrow_amount = $invoice->rawTotal();
              }
              elseif ($invoice->isAction('fr_payment'))
              {
                $paid_amount = $invoice->rawTotal();
                $project_amount = floatval($invoice->prj_subtotal);
              }
              elseif ($invoice->isAction('fr_autobill'))
              {
                if( $this->auth_user->owns($job) )
                {
                  $paid_amount = $invoice->rawTotal();
                  $project_amount = floatval($invoice->prj_subtotal);
                }
                else
                {
                  if($invoice->isAction('fr_autobill_locked'))
                  {
                    $action = "Payment released";
                    $paid_amount = $invoice->rawTotal();
                  }
                }
              }

              if ($invoice->isAction('flag_final') && (!$invoice->isAction('flag_final_released')))
              {
                $action2 = 'waiting for feedback';
                $action2_icon = 'pending';
              }

              if (!is_null($invoice->payment_id) && $this->auth_user->owns($job))
              {
                $action_href = 'href="' . site_url("invoice/{$invoice->id}") . '"';
                $action = "<a $action_href>$action</a>";

                // Hiding the tax info for the employer as per Doug's suggestion
                // that employers might get scared when they see the tax again.
                $hide_expand = true;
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
          elseif (!empty($action2_field))
          {
            $action_field .= $action2_field;
          }

          $escrow_amount_field = (empty($escrow_amount)) ? '&nbsp;' : money($escrow_amount);
          $total_escrow += (is_numeric($escrow_amount)) ? $escrow_amount : 0;

          $paid_amount_field = (empty($paid_amount)) ? '&nbsp;' : money($paid_amount);
          $total_payment += (is_numeric($paid_amount)) ? $paid_amount : 0;

          if (!empty($project_amount))
          {
            if ((!$this->auth_user->owns($job)) && (!$invoice->isAction('flag_final')) && (!$invoice->isAction('fr_autobill')) && (!$invoice->isAction('flag_final_released')))
            {
              $action_class = "class = \"icon-pending-small\"";
              $action_field .= "<strong $action_class>Escrow Released " . zenhelp(false, 'The employer has used escrow funds for this payment. Please ensure that you are comfortable with the amount remaining in escrow before continuing to work.') . "</strong>";
            }

            $escrow_amount_field = money(-1 * $project_amount);
            $total_escrow -= $project_amount;
          }
      ?>
        <tr>
          <td class="t-date"><?= date_format(new DateTime($modified), 'M d, Y, h:ia') ?></td>
          <td class="t-description">
            <?= $description ?>
            <div class="detail-subsection hidden">
              <div class="detail-hr">&nbsp;</div>
              <?
                $details = array();

                // show detail lines
                if ($this->auth_user->owns($job))
                {
                  $details[] = array('Taxes', $invoice->amt_tax);
                  $hide_expand |= ($invoice->amt_tax == 0);
                }
                else
                {
                  $details[] = array('Paid to You', $invoice->amt_freelancer);
                  $details[] = array('HiretheWorld fee', $invoice->amt_htw);
                }

                foreach ($details as $detail)
                {
                  $detail_description = $detail[0];
                  $detail_amount = $detail[1];

                  if ($detail_amount > 0)
                  {
              ?>
                    <div class="detail-description"><?= $detail_description ?>
                      <div class="detail-amount"><?= money($detail_amount) ?></div>
                    </div>
              <?
                  } // if (detail values > 0)

                } // foreach ($details)
              ?>
            </div>
          </td>
          <td class="t-action"><?= $action_field ?></td>
          <td class="t-money"><?= $escrow_amount_field ?></td>
          <td class="t-money"><?= $paid_amount_field ?></td>
          <td class="t-expand"><img <?= ($hide_expand) ? 'class="hidden" ' : '' ?>src="<?= site_url("application/images/icon/expand.png") ?>" class="expand-button"><img src="<?= site_url("application/images/icon/collapse.png") ?>" class="collapse-button hidden"></td>
        </tr>
      <?
        } // foreach ($transaction_pairs)
      ?>
    </tbody>
    <tfoot>
      <tr class="top">
        <th class="t-date">&nbsp;</th>
        <th class="t-description">&nbsp;</th>
        <th class="t-action">&nbsp;</th>
        <th class="t-money">Escrow</th>
        <th class="t-money">Payment</th>
        <th class="t-expand">&nbsp;</th>
        <th class="t-filler">&nbsp;</th>
      </tr>
      <tr class="totals">
        <th class="t-date">&nbsp;</th>
        <th class="t-description">&nbsp;</th>
        <th class="t-action">Totals:</th>
        <th class="t-money"><?= money($total_escrow) ?></th>
        <th class="t-money"><?= money($total_payment) ?></th>
        <th class="t-expand">&nbsp;</th>
        <th class="t-filler">&nbsp;</th>
      </tr>
    </tfoot>
  </table>
</div>
