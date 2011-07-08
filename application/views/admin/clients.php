<div class="prepend-1 prepend-top span-23">
	<h1>Clients</h1>
</div>
<div class="prepend-1 span-23">
<p>There are <strong id="total"></strong> clients:</p>
<ul>
	<li><strong id="started"></strong> have started contests.</li>
	<li><strong id="not-started"></strong> have NOT started any contests</li>
</div>
	
<table class="tablesorter span-24">
	<thead>
	<tr>
		<th class="span-3">Username</th>
		<th class="span-3">Name</th>
		<th class="span-4">Email</th>
		<th class="span-3">Country</th>
		<th class="span-3">Confirmed</th>
		<th class="span-4">Registration Date</th>
		<th class="span-4 last">Tourneys Started</th>
	</tr>
	</thead>
	<tbody>
<? foreach($clients as $client): ?>
<? $client = $userObject->load($client); ?>
	<tr>
		<td class="span-4"><?= _htmltransform($client->user_name) ?></td>
		<td class="span-4"><?= _htmltransform($client->name) ?></td>
		<td class="span-4"><?= _htmltransform($client->email_address) ?></td>
		<td class="span-5"><?= _htmltransform($client->country()->name) ?></td>
		<td class="span-2"><?= $client->confirmed? 'Yes' : 'No' ?></td>
		<td class="span-4"><?= format($client->registration_date,'M j, Y') ?></td>
		<? if( $client->numberOfTourneysStarted() > 0 ) $started = 'started'; else $started=''; ?>
		<td class="span-3 last <?= $started ?>"><?= $client->numberOfTourneysStarted() ?></td>
	</tr>
<? endforeach ?>
	</tbody>
</table>
