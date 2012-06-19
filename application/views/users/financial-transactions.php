<div class="span-18 append-bottom last">
  <div class="span-18 last append-bottom">
    <form id="date-form" action="<?= site_url('financials') ?>" method="post">
    <div class="span-2 last">
      <?= form_label('From', 'start_date') ?>
    </div>
    <div class="span-4 last">
      <?= form_input('start_date', format($start_date,'Y-m-d'), 'class="required dateISO span-3"') ?>
    </div>
    <div class="span-1 last">
      <?= form_label('To', 'end_date') ?>
    </div>
    <div class="span-9 last">
      <?= form_input('end_date', format($end_date,'Y-m-d'), 'class="required dateISO span-3"') ?>
      <a href="#" class="action small date">Go</a>
    </div>
    <?= form_submit('submit_button','','class="hidden"') ?>
    </form>
  </div>
  <table class="records-list">
    <tr class="header">
      <th class="span-4">Date</th>
      <th class="span-2">Ref #</th>
      <th class="span-9">Description</th>
      <th class="span-3">Credit</th>
      <th class="span-3">Debit</th>
    </tr>
    <?
      $ci = &get_instance();
      $paymentMethod = $ci->load->model_temp('PaymentMethod', true);

      $invoice_ids = array();
      $total_credits = 0;
      $total_debits = 0;
    ?>

    <? foreach( $financials as $financial ): $financial = $financialObject->load($financial); ?>
      <?
        // skip failed transactions
        if ($financial->isAction('flag_fail'))
        {
          continue;
        }

        $invoice_ids[] = $financial->id;

        // Skip escrow fund or escrow request invoices
        if ( ($financial->isAction('subsystem_fr') && $financial->isAction('fr_escrow'))
          or ( ($financial->isAction('subsystem_fr') or $financial->isAction('subsystem_dc')) && $financial->isAction('flag_final')  && !$financial->isAction('flag_final_released') && $financial->secondary_user_id == $this->auth_user->id )
          or ( $financial->isAction('rel_system') && $financial->isAction('flag_final') && $financial->isAction('subsystem_payment') )
          )
        {
          continue;
        }

        // skip cleared queued charges
        if ($financial->isAction('flag_unverified_cleared'))
        {
          continue;
        }

        $credit = 0;
        $debit = 0;
        $credit_class = '';
        $debit_class = '';

        if ($financial->isAction('subsystem_system') && $financial->isAction('sys_refund'))
        {
          // refunds are currently not counted in credits (or debits)
          $credit = '[ ' . $financial->amt_total . ' ]';
          $debit = '-';
          $debit_class = 'align-center';
        }
        elseif ($financial->secondary_user_id == $this->auth_user->id)
        {
          $credit = $financial->amt_freelancer;
          $total_credits += $credit;
          $debit = '-';
          $debit_class = 'align-center';
        }
        elseif ($financial->user_id == $this->auth_user->id)
        {
          $debit = $financial->amt_total;
          $total_debits += $debit;
          $credit = '-';
          $credit_class = 'align-center';
        }

        // Load the project if there is any attached to this invoice
        if( $financial->project_id != NULL )
        {
          $projectObject->read($financial->project_id);
        }

        $description = '';
        if( $financial->isAction('subsystem_fr') )
        {
          // If this is a job posting load the job model not assignment model
          if( $financial->isAction('fr_posting') )
          {
            $source = $this->load->model_temp('job', true);
          }
          else
          {
            $source = $this->load->model_temp('assignment', true);
          }

          $source->read($projectObject->project_job_id);

          $description = financial_description($financial, $source );
        }
        elseif ($financial->isAction('subsystem_payment') && $financial->isAction('pay_temp'))
        {
          $payment_method_id = $financial->paymentMethodId();

          if ($payment_method_id)
          {
            $description = '<a href="' . site_url('users/verifyPaymentMethod/' . $payment_method_id) . '">' . $financial->note . '</a>';
          }
          else
          {
            $description = '<a href="' . site_url('financials/payments') . '">' . $financial->note . '</a>';
          }

        }
        elseif ($financial->isAction('subsystem_payment') && $financial->isAction('flag_unverified'))
        {
          if ($financial->isAction('flag_unverified_cleared'))
          {
            // this condition is not displayed any more...
            $description = '(CLEARED) ' . $financial->note;
            $description .= ' ' . zenhelp(false, 'This amount was formerly queued, but has now been cleared by another charge to your credit card.  This amount will not appear on your statement.');
          }
          else
          {
            $description = '(QUEUED) ' . $financial->note;

            $payment_method_id = $financial->paymentMethodId();
            if ($payment_method_id)
            {
              $paymentMethod->read($payment_method_id);
              if ($paymentMethod->is('active'))
              {
                $description .= ' ' . zenhelp(false, 'This amount will be charged to your credit card the next time you use it.');
              }
              elseif ($paymentMethod->is('inProgress'))
              {
                $description .= ' ' . zenhelp(false, 'This amount will be charged to your credit card when you <a href="' . site_url('users/verifyPaymentMethod/' . $payment_method_id) . '">verify</a> it.');
              }

            }

          }

        }
        else
        {
          // Use the note field for design contests
          $source = $this->load->model_temp('project', true);
          $source->read($projectObject->project_job_id);

          $description = $financial->note;
        }
      ?>
      <tr>
        <td><?= format($financial->created) ?></td>
        <td>
          <? if( (!$financial->isAction('rel_system') || ($financial->isAction('subsystem_fr') && !$financial->isAction('fr_escrow'))) && $financial->user_id == $this->auth_user->id): ?>
            <a href="<?= site_url('invoice/' . $financial->id) ?>"><?= $financial->id ?></a>
          <? else: ?>
            <?= $financial->id ?>
          <? endif ?>
        </td>
        <td>
          <? if( $financial->project_id != NULL && $financial->isAction('subsystem_dc') ) : ?>
            <a href="<?= createProjectURL($source->id) ?>"><?= $description ?></a>
          <? else : ?>
            <?= $description ?>
          <? endif ?>
        </td>
        <td class="<?= $credit_class ?>">
          <?= money($credit) ?>
        </td>
        <td class="<?= $debit_class ?>">
          <?= money($debit); ?>
        </td>
      </tr>
    <? endforeach ?>
  </table>
  <div class="span-18 last">
    <div class="span-8 prepend-10 last text-right">
      <h4 class="alt">Statement Period <?= format($start_date,'M j, Y') ?> to <?= format($end_date,'M j, Y') ?></h4>
      <? $balance = (empty($invoice_ids)) ? 0 : ledger::userBalance( $this->auth_user->id, false, null, null, $invoice_ids); ?>
      <? $current_balance = ledger::userBalance( $this->auth_user->id, false, null, null); ?>
      <? $prev_summary = ledger::summaryByDate($this->auth_user->id, $this->auth_user->registration_date, $start_date); ?>
      <table class="statement">
        <tr>
          <th>Previous Balance</th>
          <td><?= money($prev_summary->balance) ?></td>
        </tr>
        <tr>
          <th>Credits</th>
          <td>+ <?= money($total_credits) ?></td>
        </tr>
        <tr>
          <th>Debits</th>
          <td>- <span class="costalign"><?= money($total_debits) ?></span></td>
        </tr>
        <tr>
          <th>Balance</th>
          <td><?= money($balance + Invoice::totalTempInvoices_byId($invoice_ids, $this->auth_user->id)->total) ?></td>
       </tr>
        <tr>
          <th>&nbsp;</th>
          <td><br /><br />&nbsp;</td>
        </tr>
        <tr>
          <th>Current Balance</th>
          <td><?= money($current_balance) ?></td>
        </tr>
        <tr>
          <th>Withdrawable Balance</th>
          <td><?= money($this->auth_user->withdrawable()) ?></td>
        </tr>
      </table>
<?
var_dump($balance);
var_dump(Invoice::totalUnverifiedProjects_byId($invoice_ids)->total);
var_dump(Invoice::totalUnverifiedProjects_byId($invoice_ids, 101)->total);
var_dump(Invoice::totalQueuedInvoices_byId($invoice_ids)->total);
var_dump(Invoice::totalTempInvoices_byId($invoice_ids, $this->auth_user->id)->total);
var_dump($current_balance);
var_dump(Invoice::totalTempInvoices($this->auth_user->id)->total);
var_dump(Invoice::totalQueuedInvoices_byId($invoice_ids)->total);
?>
    </div>
  </div>
</div>
<? $this->load->view('users/withdrawal-box') ?>
