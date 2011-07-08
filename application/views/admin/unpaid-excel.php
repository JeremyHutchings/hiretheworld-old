<?
	$total = 0;
	$prize = 0;
	$tax = 0;
	$fees = 0;
	$affiliate = 0 ;
	$revenue = 0;
?>
<table class="tablesorter">
	<thead>
	<tr>
		<th>Owner</th>
		<th>Name</th>
		<th>End Date</th>
		<th>Total</th>
		<th>Prize</th>
		<th>Tax</th>
		<th>Fees</th>
		<th>Affiliate</th>
		<th>Revenue</th>
	</tr>
	</thead>
	<tbody>
<? foreach($projects as $project): ?>
<? $project = $projectObject->load($project); ?>
	<tr>
		<td class="owner"><a class="details" href="#" title="Details|Email: <?= _htmltransform($project->owner()->email_address) ?><br />Country: <?= _htmltransform($project->owner()->country()->name) ?>"><?= _htmltransform($project->owner()->user_name) ?></a></td>
		<td class="name"><?= _htmltransform($project->name) ?></td>
		<td class="end_date"><?= format($project->end_date(),'M j, Y') ?></td>
		<td class="total">$<?= number_format($project->amount(),2) ?></td>
		<td class="prize">$<?= number_format($project->prize,2) ?></td>
		<td class="tax">$<?= number_format($project->tax(),2) ?></td>
		<td class="fees">$<?= number_format($project->fees(),2) ?></td>
		<td class="affiliate">$<?= number_format($project->affiliatePay(),2) ?></td>
		<td class="revenue">$<?= number_format($project->tourneyCharge() + $project->fees() - $project->affiliatePay(),2) ?></td>
	</tr>
<?
	$total += $project->amount();
	$prize += $project->prize;
	$tax += $project->tax();
	$fees += $project->fees();
	$affiliate += $project->affiliatePay() ;
	$revenue += $project->tourneyCharge() + $project->fees() - $project->affiliatePay();
?>
<? endforeach ?>
	</tbody>
	<tr>
		<td colspan="3"><strong>Totals</strong></td>
		<td id="total">$<?= number_format($total,2) ?></td>
		<td id="prize">$<?= number_format($prize,2) ?></td>
		<td id="tax">$<?= number_format($tax,2) ?></td>
		<td id="fees">$<?= number_format($fees,2) ?></td>
		<td id="affiliate">$<?= number_format($affiliate,2) ?></td>
		<td id="revenue">$<?= number_format($revenue,2) ?></td>
	</tr>
</table>