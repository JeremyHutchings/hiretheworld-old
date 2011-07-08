<table style="border:1px solid;">
	<thead>
	<tr>
		<th style="border:1px solid;">First Name</th>
		<th style="border:1px solid;">Last Name</th>
    <th style="border:1px solid;">Project</th>
		<th style="border:1px solid;">Address</th>
		<th style="border:1px solid;">City</th>
		<th style="border:1px solid;">Province</th>
		<th style="border:1px solid;">Postal Code</th>
		<th style="border:1px solid;">Country</th>
		<th style="border:1px solid;">Group</th>
	</tr>
	</thead>
	<tbody>
<? foreach($surveys as $survey): ?>
<? $survey= $surveyObject->load($survey); ?>
	<tr>
		<td style="border:1px solid;"><?= _htmltransform($survey->first_name) ?></td>
		<td style="border:1px solid;"><?= _htmltransform($survey->last_name) ?></td>
    <td style="border:1px solid;"><?= _htmltransform($survey->project()->name) ?></td>
		<td style="border:1px solid;"><?= _htmltransform($survey->address) ?></td>
		<td style="border:1px solid;"><?= _htmltransform($survey->city) ?></td>
		<td style="border:1px solid;"><?= _htmltransform($survey->state) ?></td>
		<td style="border:1px solid;"><?= _htmltransform($survey->zip_code) ?></td>
		<td style="border:1px solid;"><?= _htmltransform($survey->country) ?></td>
		<td style="border:1px solid;">Designtourney</td>
	</tr>
<? endforeach ?>
	</tbody>
</table>
