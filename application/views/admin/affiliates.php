<div class="prepend-1 prepend-top span-23">
	<h1>Affiliates</h1>
</div>
<div class="prepend-1 span-23">
<p>There are <strong id="total"></strong> affiliates:</p>
<ul>
	<li><strong id="referred"></strong> have referred tourneys.</li>
	<li><strong id="not-referred"></strong> have Not referred any tourneys.</li>
</ul>
</div>
	
<table class="tablesorter span-24">
	<thead>
	<tr>
		<th class="span-4">Username</th>
		<th class="span-3">Name</th>
		<th class="span-3">Email</th>
		<th class="span-3">Country</th>
		<th class="span-4 last">Tourneys Referred</th>
	</tr>
	</thead>
	<tbody>
<? foreach($affiliates as $affiliate): ?>
<? $affiliate = $userObject->load($affiliate); ?>
	<tr>
		<td class="span-4"><?= _htmltransform($affiliate->user_name) ?></td>
		<td class="span-3"><?= _htmltransform($affiliate->name) ?></td>
		<td class="span-3"><?= _htmltransform($affiliate->email_address) ?></td>
		<td class="span-3"><?= _htmltransform($affiliate->country()->name) ?></td>
		<td class="span-4 last <?= $affiliate->numberOfTourneysReferred() > 0? 'referred': '' ?>"><a href="#" class="details" title="Tourneys|<ul><? foreach($affiliate->getFunds( project::$_AFFILIATE_CHAR ) as $fund): ?><li><?= _htmltransform($fund->project_name) ?>: $<?= number_format($fund->amount,2) ?></li><? endforeach ?></ul>"><?= $affiliate->numberOfTourneysReferred() ?></a></td>
	</tr>
<? endforeach ?>
	</tbody>
</table>
