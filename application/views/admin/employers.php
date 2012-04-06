<? $this->load->view('admin/date-filter') ?>
<div id="content">
	<div id="report" class="span-24 prepend-top last">
		<h2>Employer Stats</h2>
		<table>
			<thead>
				<tr>
					<th>Report</th>
					<? $period->set($start_date) ?>
					<? foreach( $period as $key=>$name ) : ?>
						<th><?= $name ?></th>
					<? endforeach ?>
				</tr>
			</thead>
			<tbody>
				<? // ACTIVE EMPLOYERS // ?>
				<tr>
					<td><strong>Active Employers</strong></td>
					<? $period->set($start_date) ?>
					<? do { ?>
						<? $num = 0 ?>
						<? foreach ( $active_employers as $index=>$cur ) : ?>
							<? if( $cur->array_key == $period->key() ) : ?>
								<? $num = $cur->cnt ?>
								<? unset($active_employers[$index]) ?>
								<? break ?>
							<? endif ?>
						<? endforeach ?>
						<td>
							<?= $num ?>
						</td>
					<? } while( $period->next() ) ; ?>
				</tr>

				<? // NEW EMPLOYERS // ?>
				<tr>
					<td><strong>New Employers</strong></td>
					<? $period->set($start_date) ?>
					<? do { ?>
						<? $num = 0 ?>
						<? foreach ( $new_employers as $index=>$cur ) : ?>
							<? if( $cur->array_key == $period->key() ) : ?>
								<? $num = $cur->cnt ?>
								<? unset($new_employers[$index]) ?>
								<? break ?>
							<? endif ?>
						<? endforeach ?>
						<td>
							<?= $num ?>
						</td>
					<? } while( $period->next() ) ; ?>
				</tr>

				<? // REPEAT EMPLOYERS // ?>
				<tr>
					<td><strong>Repeat Employers</strong></td>
					<? $period->set($start_date) ?>
					<? do { ?>
						<? $num = 0 ?>
						<? foreach ( $repeat_employers as $index=>$cur ) : ?>
							<? if( $cur->array_key == $period->key() ) : ?>
								<? $num = $cur->cnt ?>
								<? unset($repeat_employers[$index]) ?>
								<? break ?>
							<? endif ?>
						<? endforeach ?>
						<td>
							<?= $num ?>
						</td>
					<? } while( $period->next() ) ; ?>
				</tr>

				<? // NEW INACTIVE EMPLOYERS // ?>
				<tr>
					<td><strong>New Inactive Employers</strong></td>
					<? $period->set($start_date) ?>
					<? do { ?>
						<? $num = 0 ?>
						<? foreach ( $new_inactive_employers as $index=>$cur ) : ?>
							<? if( $cur->array_key == $period->key() ) : ?>
								<? $num = $cur->cnt ?>
								<? unset($new_inactive_employers[$index]) ?>
								<? break ?>
							<? endif ?>
						<? endforeach ?>
						<td>
							<?= $num ?>
						</td>
					<? } while( $period->next() ) ; ?>
				</tr>

				<? // TOTAL EMPLOYERS // ?>
				<tr>
					<td><strong>Total Employers</strong></td>
					<? $period->set($start_date) ?>
					<? foreach( $period as $key=>$name ) : ?>
						<td>
							<? if( isset($total_employers_key[$key]) ) : ?>
								<?= $total_employers_key[$key] ?>
							<? else : ?>
								0
							<? endif ?>
						</td>
					<? endforeach ?>
				</tr>		

				<? // PERCENTAGE // ?>
				<tr>
					<td><strong>Total Employers Percentage</strong></td>
					<? $period->set($start_date) ?>
					<? foreach( $period as $key=>$name ) : ?>
						<td>
							<?= round(($total_employers_key[$key] / $total_users_key[$key] ) * 100, 0) . '%' ?>
						</td>
					<? endforeach ?>
				</tr>

				<? // AVERAGE PROJECT PER EMPLOYER // ?>
				<tr>
					<td><strong>Average Projects per Employer</strong></td>
					<? $period->set($start_date) ?>
					<? foreach( $period as $key=>$name ) : ?>
						<td>
							<?=  round($total_published_projects_key[$key] / $total_employers_key[$key], 3) ?>
						</td>
					<? endforeach ?>
				</tr>

				<? // AVERAGE PROJECT PER EMPLOYER // ?>
				<tr>
					<td><strong>Average Contests per Employer</strong></td>
					<? $period->set($start_date) ?>
					<? foreach( $period as $key=>$name ) : ?>
						<td>
							<?=  round($total_published_contests_key[$key] / $total_employers_key[$key], 3) ?>
						</td>
					<? endforeach ?>
				</tr>
			</tbody>
		</table>

		<h2>Freelance Project Funnel</h2>
		<table>
			<thead>
				<tr>
					<th>Report</th>
					<? $period->set($start_date) ?>
					<? foreach( $period as $key=>$name ) : ?>
						<th><?= $name ?></th>
					<? endforeach ?>
				</tr>
			</thead>

			<tbody>
			</tbody>
		</table>
	</div>
</div>
