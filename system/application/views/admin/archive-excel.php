<?
	$total = 0;
	$prize = 0;
	$tax = 0;
	$fees = 0;
	$affiliate = 0 ;
	$referral = 0;
	$revenue = 0;
?>
<? if( isset($start_date_start) and isset($start_date_end)): ?>
	<p class="font-dark prepend-1 span-23">Displaying projects for <strong> <?= format($start_date_start,'F Y') ?> </strong></p>
<? else: ?>
	<p class="font-dark prepend-1 span-23">Displaying all projects</p>
<? endif ?>
<table style="border:1px solid;">
	<thead>
	<tr>
		<th style="border:1px solid;">Owner</th>
		<th style="border:1px solid;">Name</th>
		<th style="border:1px solid;">Winner</th>
		<th style="border:1px solid;">Start Date</th>
		<th style="border:1px solid;">End Date</th>
		<th style="border:1px solid;">Total</th>
		<th style="border:1px solid;">Prize</th>
		<th style="border:1px solid;">Tax</th>
		<th style="border:1px solid;">Fees</th>
		<th style="border:1px solid;">Affiliate</th>
		<th style="border:1px solid;">Referral</th>
		<th style="border:1px solid;">Revenue</th>
	</tr>
	</thead>
	<tbody>
<? foreach($projects as $project): ?>
<? $project = $projectObject->load($project); ?>
	<tr>
		<td style="border:1px solid;"><?= $project->owner()->user_name ?></td>
		<td style="border:1px solid;"><?= $project->name ?></td>
		<td style="border:1px solid;"><?= ( $project->winner() )? $project->winner()->designer()->user_name : '--' ?></td>
		<td style="border:1px solid;"><?= format($project->start_date,'M j, Y') ?></td>
		<td style="border:1px solid;"><?= format($project->end_date(),'M j, Y') ?></td>
		<td style="border:1px solid;">$<?= number_format($project->amount(),2) ?></td>
		<td style="border:1px solid;">$<?= number_format($project->prize,2) ?></td>
		<td style="border:1px solid;">$<?= number_format($project->tax(),2) ?></td>
		<td style="border:1px solid;">$<?= number_format($project->fees(),2) ?></td>
		<td style="border:1px solid;">$<?= number_format($project->affiliatePay(),2) ?></td>
		<td style="border:1px solid;">$<?= number_format($project->referralPay(),2) ?></td>
		<td style="border:1px solid;">$<?= number_format($project->tourneyCharge() + $project->fees() - $project->affiliatePay() - $project->referralPay(),2) ?></td>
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
</table>
