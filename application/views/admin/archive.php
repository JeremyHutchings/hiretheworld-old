<div class="prepend-1 prepend-top span-23">
  <h1>Archived Projects</h1>
</div>
<? if( isset($start_date_start) and isset($start_date_end)): ?>
  <p class="font-dark prepend-1 span-23">Displaying projects for <strong> <?= format($start_date_start,'F Y') ?> </strong></p>
  <? $checked = ''; ?>
<? else: ?>
  <p class="font-dark prepend-1 span-23">Displaying all projects</p>
  <? $checked = 'checked="checked"'; ?>
<? endif ?>
<form method="post" action="<?= site_url('admin/archived') ?>">
  <div class="font-dark prepend-1">All:
    <input type="checkbox" name="all" value="1" <?= $checked ?>/>
  </div>
  <div class="font-dark prepend-1">Month: 
    <select name="month">
    <? for($i=1; $i<=12; $i++): ?>
      <? if( $checked == '' and $i == format($start_date_start,'m') ) $selected = 'selected="selected"'; else $selected = ''; ?>
      <option value="<?= $i ?>" <?= $selected ?>> <?= date('F',mktime(0,0,0,$i,1,date('Y'))) ?> </option>
    <? endfor ?>
    </select>
  </div>
  <div class="font-dark prepend-1">Year: 
    <select name="year">
    <? for($i=date('Y')-10; $i<=date('Y'); $i++): ?>
    <? if( $checked == '' and $i == format($start_date_start,'Y') ) $selected = 'selected="selected"'; else $selected = ''; ?>
      <option value="<?= $i ?>" <?= $selected ?>> <?= date('Y',mktime(0,0,0,1,1,$i)) ?> </option>
    <? endfor ?>
    </select>
  </div>
  <input type="submit" name="submit" value="Submit" />
</form>
<form id="excel-projects-form" action="<?= site_url('admin/archived/excel') ?>" method="post">
  <input type="submit" name="export-projects" value="Export Projects to Excel" />
</form>

<?
  $total = 0;
  $prize = 0;
  $tax = 0;
  $fees = 0;
  $affiliate = 0 ;
  $referral = 0;
  $revenue = 0;
?>
<table class="tablesorter span-24">
  <thead>
  <tr>
    <th class="span-2">Owner</th>
    <th class="span-4">Name</th>
    <th class="span-2">Winner</th>
    <th class="span-2">Start</th>
    <th class="span-2">End</th>
    <th class="span-2">Total</th>
    <th class="span-2">Prize</th>
    <th class="span-1">Tax</th>
    <th class="span-1">Fees</th>
    <th class="pan-2">Affiliate</th>
    <th class="span-2">Referral</th>
    <th class="span-2 last">Revenue</th>
  </tr>
  </thead>
  <tbody>
<? foreach($projects as $project): ?>
<? $project = $projectObject->load($project); ?>
  <tr>
    <td class="owner details span-2"><a href="#" class="details" title="Dtails|Email: <strong><?= _htmltransform($project->owner()->email_address) ?></strong><br />Country: <strong><?= _htmltransform($project->owner()->country()->name) ?></strong><br />Heard about us through: <strong><?= _htmltransform($project->survey()->referral()->name) ?></strong><br />Address: <strong><?= _htmltransform($project->survey()->address()) ?></strong>"><?= _htmltransform($project->owner()->user_name) ?></a></td>
    <td class="name span-4"><?= _htmltransform($project->name) ?></td>
    <td class="winner span-2"><?= ( $project->winner() )? _htmltransform($project->winner()->designer()->user_name) : '--' ?></td>
    <td class="start_date span-2"><?= format($project->start_date,'M j, Y') ?></td>
    <td class="end_date span-2"><?= format($project->end_date(),'M j, Y') ?></td>
    <td class="total span-2">$<?= number_format($project->amount(),2) ?></td>
    <td class="prize span-2">$<?= number_format($project->prize,2) ?></td>
    <td class="tax span-1">$<?= number_format($project->tax(),2) ?></td>
    <td class="fees span-1">$<?= number_format($project->fees(),2) ?></td>
    <td class="affiliate span-2">$<?= number_format($project->affiliatePay(),2) ?></td>
    <td class="referral span-2">$<?= number_format($project->referralPay(),2) ?></td>
    <td class="revenue span-2 last">$<?= number_format($project->tourneyCharge() + $project->fees() - $project->affiliatePay() - $project->referralPay(),2) ?></td>
  </tr>
<?
  $total += $project->amount();
  $prize += $project->prize;
  $tax += $project->tax();
  $fees += $project->fees();
  $affiliate += $project->affiliatePay() ;
  $referral += $project->referralPay();
  $revenue += $project->tourneyCharge() + $project->fees() - $project->affiliatePay() - $project->referralPay();
?>
<? endforeach ?>
  </tbody>
  <tfoot>
    <tr>
      <td colspan="5"><strong>Totals</strong></td>
      <td id="total">$<?= number_format($total,2) ?></td>
      <td id="prize">$<?= number_format($prize,2) ?></td>
      <td id="tax">$<?= number_format($tax,2) ?></td>
      <td id="fees">$<?= number_format($fees,2) ?></td>
      <td id="affiliate">$<?= number_format($affiliate,2) ?></td>
      <td id="referral">$<?= number_format($referral,2) ?></td>
      <td id="revenue">$<?= number_format($revenue,2) ?></td>
    </tr>
  </tfoot>
</table>
