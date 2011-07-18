<? $this->load->view('users/financials-filter') ?>
<div id="content" class="container">
  <div class="span-24 last prepend-top append-bottom">
    <h3>Financial Activities &raquo; <?= format($start_date,'M j, Y') ?> - <?= format($end_date,'M j, Y') ?></h3>
  </div>
  <div class="span-24 append-bottom last">
    <div class="span-24 last append-bottom">
      <form id="date-form" action="<?= site_url('financials') ?>" method="post">
      <div class="span-2 append-bottom">
        <?= form_label('From','start_date') ?>
      </div>
      <div class="span-22 append-bottom last">
        <?= form_input('start_date',format($start_date,'Y-m-d'),'class="required dateISO span-3"') ?>
      </div>
      <div class="span-2">
        <?= form_label('To','end_date') ?>
      </div>
      <div class="span-3">
        <?= form_input('end_date',format($end_date,'Y-m-d'),'class="required dateISO span-3"') ?>
      </div>
      <div class="span-2 append-17 last">
        <a href="#" class="action date">Go</a>
      </div>
      <?= form_submit('submit_button','','class="hidden"') ?>
      </form>
    </div>
    <div class="span-24 append-bottom last">
      <table class="span-24 last">
        <tr>
          <th class="span-4">Date</th>
          <th class="span-2">Ref #</th>
          <th class="span-14">Description</th>
          <th class="span-3">Amount</th>
        </tr>
        <? foreach( $financials as $financial ): $financial = $financialObject->load($financial) ?>
          <tr>
            <td><?= format($financial->date) ?></td>
            <td>
              <? if ( $this->auth_user->getsDebitedFor( $financial ) and !$financial->is('withdrawal') ): ?>
                <a href="<?= site_url('invoice/'.$financial->id) ?>"><?= $financial->id ?></a>
              <? else: ?>
                <?= $financial->id ?>
              <? endif ?>
            </td>
            <td><?= financial_description( $financial,$this->auth_user ) ?></td>
            <td class="<?= ($financial->funded)? '' : 'not-funded' ?>">
              <?= money($financial->amount($this->auth_user)) ?>
            </td> 
          </tr>
        <? endforeach ?>
      </table>
    </div>
    <div class="span-24 last">
      <div class="span-8 prepend-16 last text-right">
        <h4 class="alt">Statement Period <?= format($start_date,'M j, Y') ?> to <?= format($end_date,'M j, Y') ?></h4>
        <table class="statement">
          <tr>
            <th><?= form_label('Previous Balance') ?></th>
            <td><?= money($this->auth_user->balance($start_date)) ?></td>
          </tr>
          <tr>
            <th><?= form_label('Credits') ?></th>
            <td><?= money($this->auth_user->totalCredits($start_date,$end_date)) ?></td>
          </tr>
          <tr>
            <th><?= form_label('Debits') ?></th>
            <td><?= money($this->auth_user->totalDebits($start_date,$end_date)) ?></td>
          </tr>
          <tr>
            <th><?= form_label('Balance') ?></th>
            <td><?= money($this->auth_user->balance($end_date)) ?></td>
          </tr>
        </table>
      </div>
    </div>
  </div>
  <? $this->load->view('users/withdrawal-box') ?>
</div>
