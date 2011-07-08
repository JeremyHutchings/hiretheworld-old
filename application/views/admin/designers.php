<div class="prepend-1 prepend-top span-23">
	<h1>Designers</h1>
</div>
<div class="prepend-1 span-23">
<p>There are <strong id="total"></strong> designers:</p>
<ul>
	<li><strong id="confirmed"></strong> are Confirmed.</li>
	<li><strong id="non-confirmed"></strong> are Not Confirmed.</li>
</ul>
</div>
	
<table class="tablesorter span-24">
	<thead>
	<tr>
		<th class="span-3">Username</th>
		<th class="span-3">Name</th>
		<th class="span-3">Email</th>
		<th class="span-3">Country</th>
		<th class="span-3">Confirmed</th>
		<th class="span-4">Registration Date</th>
		<th class="span-1">Won</th>
		<th class="span-3 last">Balance</th>
	</tr>
	</thead>
	<tbody>
<? foreach($designers as $designer): ?>
<? $designer = $userObject->load($designer); ?>
	<tr>
		<td class="span-3"><?= _htmltransform($designer->user_name) ?></td>
		<td class="span-3"><?= _htmltransform($designer->name) ?></td>
		<td class="span-3"><?= _htmltransform($designer->email_address) ?></td>
		<td class="span-3"><?= _htmltransform($designer->country()->name) ?></td>
		<td class="<?= $designer->confirmed? 'confirmed' : '' ?> span-3"><?= $designer->confirmed? 'Yes' : 'No' ?></td>
		<td class="span-4"><?= format($designer->registration_date,'M j, Y') ?></td>
		<td class="span-1"><?= $designer->numberOfTourneysWon() ?></td>
		<td class="span-3 last"><a href="<?= site_url('admin/userDetails/'.$designer->id) ?>" title="View Details / Update Balance">$<?= number_format($designer->balance('payable'),2) ?></a></td>
	</tr>
<? endforeach ?>
	</tbody>
</table>
