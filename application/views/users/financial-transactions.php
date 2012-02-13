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
      $total_credit = 0;
      $total_debit = 0;
    ?>
    <? foreach( $financials as $financial ): $financial = $financialObject->load($financial); ?>
      <?
        $credit = 0;
        $debit = 0;

        if( $financial->isAction('fr_e_payment') || $financial->isAction('dc_e_payment') )
        {
          $debit = $financial->amt_total;
          $total_debit += $debit;
          $credit = 0;
        }
        else
        {
          $credit = $financial->amt_total;
          $total_credit += $credit;
          $debit = 0;
        }
        $projectObject->read($financial->project_id);
      ?>
      <tr>
        <td><?= format($financial->created) ?></td>
        <td>
          <? //if ( $this->auth_user->getsDebitedFor( $financial ) and !$financial->is('withdrawal') ): ?>
          <? if( !$financial->isAction('rel_system') ): ?>
            <a href="<?= site_url('invoice/' . $financial->id) ?>"><?= $financial->id ?></a>
          <? else: ?>
            <?= $financial->id ?>
          <? endif ?>
        </td>
        <td>
          <? if( $projectObject->project_type == 2 ) : ?>
            <a href="<?= site_url('designtourney/project/view/' . $projectObject->project_job_id ) ?>"><?= $financial->note ?></a>
          <? elseif( $projectObject->project_type == 3 ) : ?>
            <a href="<?= site_url('freelance/jobs/view/' . $projectObject->project_job_id ) ?>"><?= $financial->note ?></a>
          <? else : ?>
            <?= $financial->note ?>
          <? endif ?>
        </td>
        <td>
          <?= money($credit) ?>
        </td> 
        <td>
          <?= money($debit); ?>
        </td>
      </tr>
    <? endforeach ?>
  </table>
  <div class="span-18 last">
    <div class="span-8 prepend-10 last text-right">
      <h4 class="alt">Statement Period <?= format($start_date,'M j, Y') ?> to <?= format($end_date,'M j, Y') ?></h4>
      <? $summary = ledger::summaryByDate($this->auth_user->id, $start_date, $end_date); ?>
      <table class="statement">
        <tr>
          <th>Previous Balance</th>
          <td><?= money($summary->balance) ?></td>
        </tr>
        <tr>
          <th>Credits</th>
          <td><?= money($total_credit) ?></td>
        </tr>
        <tr>
          <th>Debits</th>
          <td><?= money($total_debit) ?></td>
        </tr>
        <tr>
          <th>Balance</th>
          <td><?= money($total_credit - $total_debit) ?></td>
        </tr>
      </table>
    </div>
  </div>
</div>
<? $this->load->view('users/withdrawal-box') ?>
