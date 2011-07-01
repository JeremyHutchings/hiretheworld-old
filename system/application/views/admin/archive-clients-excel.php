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
		<td style="border:1px solid;"><?= $survey->first_name ?></td>
		<td style="border:1px solid;"><?= $survey->last_name ?></td>
    <td style="border:1px solid;"><?= $survey->project()->name ?></td>
		<td style="border:1px solid;"><?= $survey->address ?></td>
		<td style="border:1px solid;"><?= $survey->city ?></td>
		<td style="border:1px solid;"><?= $survey->state ?></td>
		<td style="border:1px solid;"><?= $survey->zip_code ?></td>
		<td style="border:1px solid;"><?= $survey->country ?></td>
		<td style="border:1px solid;">Designtourney</td>
	</tr>
<? endforeach ?>
	</tbody>
</table>
