<div class="prepend-1 prepend-top span-23">
	<h1>Unpaid Projects</h1>
</div>
<?
	$total = 0;
	$prize = 0;
	$tax = 0;
	$fees = 0;
	$affiliate = 0 ;
	$revenue = 0;
?>
<table class="tablesorter span-24">
	<thead>
	<tr>
    <th class="span-2">Action</th>
		<th class="span-2">Owner</th>
		<th class="span-4">Name</th>
		<th class="span-3">End Date</th>
		<th class="span-2">Total</th>
		<th class="span-2">Prize</th>
		<th class="span-2">Tax</th>
		<th class="span-2">Fees</th>
		<th class="span-2">Affiliate</th>
		<th class="span-2 last">Revenue</th>
	</tr>
	</thead>
	<tbody>
<? foreach($projects as $project): ?>
<? $project = $projectObject->load($project); ?>
	<tr>
    <td>
      [ <a href="<?= site_url('designtourney/projects/delete/'.$project->id) ?>"  title="delete" class="delete">Delete</a> ]
      <br />
      [ <a href="<?= site_url('designtourney/projects/publish/'.$project->id.'/manual') ?>" title="Start Project" class="publish">Start</a> ]
    </td>
		<td class="owner"><a href="#" class="details" title="Dtails|Email: <strong><?= _htmltransform($project->owner()->email_address) ?></strong><br />Country: <strong><?= _htmltransform($project->owner()->country()->name) ?></strong><br />Heard about us through: <strong><?= _htmltransform($project->survey()->referral()->name) ?></strong><br />Address: <strong><?= _htmltransform($project->survey()->address()) ?></strong>"><?= _htmltransform($project->owner()->user_name) ?></a></td>
		<td class="name"><a href="<?= site_url('designtourney/project/'.url_title($project->name).'/brief/'.$project->id) ?>"><?= _htmltransform($project->name) ?></a></td>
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
		<td colspan="4"><strong>Totals</strong></td>
		<td id="total">$<?= number_format($total,2) ?></td>
		<td id="prize">$<?= number_format($prize,2) ?></td>
		<td id="tax">$<?= number_format($tax,2) ?></td>
		<td id="fees">$<?= number_format($fees,2) ?></td>
		<td id="affiliate">$<?= number_format($affiliate,2) ?></td>
		<td id="revenue">$<?= number_format($revenue,2) ?></td>
	</tr>
</table>
