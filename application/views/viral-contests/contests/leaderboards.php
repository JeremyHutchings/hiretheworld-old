<? 
	$this->load->view('contests/header');
	$start =  $contest->date('start');
	$end = date('F j, Y');
?>
<?= form_hidden('share-analytics-url', site_url('viral-contests/contests/shareAnalytics')) ?>
<?= form_hidden('video-analytics-url', site_url('viral-contests/contests/videoAnalytics')) ?>
<?= form_hidden('contest_id', $contest->id) ?>
<?= form_hidden('min_date', $start) ?>
<div class="container prepend-top" id="leaderboards">
	<div class="span-22 prepend-top">
		<div id="datepickers">
		  <?= form_input( array('class'=>'datepicker', 'name'=>'start_date', 'value'=>$start) ) ?>
		  to
		  <?= form_input( array('class'=>'datepicker', 'name'=>'end_date', 'value'=>$end) ) ?>
		</div>
	</div>
	<div class="span-22">
		<h2 class="span-10 align-left" id="virality-chart-title">Virality Statistics</h2>
		<h2 class="span-11 align-left" id="sharing-chart-title">Sharing Statistics</h2>
	</div>
	<div id="charts" class="span-23">
		<div class="span-11 virality-chart"></div>
		<div class="span-11 sharing-chart">	</div>
	</div>
	<div class="span-11" id="virality-board">
		<div class="span-10 prepend-top">
			<h2 class="align-left">Virality Leaderboard</h2>
		</div>
		<table id="virality-table">
			<thead>
				<tr>
					<th>Rank</th>
					<th></th>
					<th>Points</th>
				</tr>
			</thead>
			<tbody>
				<? $c=0; $prev_rank=0; ?>
				<? foreach($sorted_entries as $entry) : 
					$c++;
					$entry = $entryObject->load($entry);
				 ?>
					<? if ( $c<=10 ) :?>
					<tr>
						<td <?= ($entry->user_id == $this->auth_user->id) ? 'class="highlight"' : '' ?>><?= ordinal($c) ?></td>
						<td <?= ($entry->user_id == $this->auth_user->id) ? 'class="highlight"' : '' ?>>
							<a href="<?= HTW.'viral-contests/contests/entries/'.$contest->id.'#'.$entry->_html->identifier ?>">
                    			<img src="<?= $entry->thumbnail() ?>" />
                  			</a> 
                  		</td>
						<td <?= ($entry->user_id == $this->auth_user->id) ? 'class="highlight"' : '' ?>><?= $entry->points("total", $start , $end ,"total"); ?></td>
					</tr>
					<? $prev_rank = $c; ?>
					<? endif; ?>
					<? if ( $c>10 && $share->user_id == $this->auth_user->id ) : ?>
						<? if (($c - $prev_rank) > 1) : ?>
							<tr>
								<td colspan="3">
									.<br/>.<br/>.<br/>
								</td>
							</tr>
						<? endif; ?>
						<tr>
							<td <?= ($share->user_id == $this->auth_user->id) ? 'class="highlight"' : '' ?>><?= ordinal($c) ?></td>
							<td <?= ($share->user_id == $this->auth_user->id) ? 'class="highlight"' : '' ?>>
							<a href="<?= HTW.'viral-contests/contests/entries/'.$contest->id.'#'.$entry->_html->identifier ?>">
                    			<img src="<?= $entry->thumbnail() ?>" />
                  			</a>
							<td <?= ($share->user_id == $this->auth_user->id) ? 'class="highlight"' : '' ?>><?= $entry->points("total", $start , $end ,"total"); ?></td>
						</tr>
					<? $prev_rank = $c; ?>
					<? endif; ?>
				<? endforeach; ?>
				<? if (count($sorted_entries) == 0) : ?>
					<tr>
						<td colspan="3">No entries have been uploaded yet. </td>
					</tr>
				<? endif ?>
			</tbody>
		</table>
	</div>
	<div class="span-11" id="sharing-board">
		<div class="span-10 prepend-top">
			<h2 class="align-left">Sharing Leaderboard</h2>
		</div>
		<table id="sharing-table">
			<thead>
				<tr>
					<th>Rank</th>
					<th>Username</th>
					<th>Number of Clicks</th>
				</tr>
			</thead>
			<tbody>
				<? $c=0; $prev_rank = 0; ?>
				<? foreach($contestShares as $share) : $c++; ?>
					<? if ( $c<=10 ) : ?>
					<tr>
						<td <?= ($share->user_id == $this->auth_user->id) ? 'class="highlight"' : '' ?>><?= ordinal($c) ?></td>
						<td <?= ($share->user_id == $this->auth_user->id) ? 'class="highlight"' : '' ?>><a rel="user" href="<?= site_url('/profile/' . $share->user_name . '/') ?>"><?= $share->user_name ?></a></td>
						<td <?= ($share->user_id == $this->auth_user->id) ? 'class="highlight"' : '' ?>><?= $share->clicks ?></td>
					</tr>
					<? $prev_rank = $c; ?>
					<? endif; ?>

					<? if ( $c>10 && $share->user_id == $this->auth_user->id ) : ?>
						<? if (($c - $prev_rank) > 1) : ?>
							<tr>
								<td colspan="3">
									.<br/>.<br/>.<br/>
								</td>
							</tr>
						<? endif; ?>
						<tr>
							<td <?= ($share->user_id == $this->auth_user->id) ? 'class="highlight"' : '' ?>><?= ordinal($c) ?></td>
							<td <?= ($share->user_id == $this->auth_user->id) ? 'class="highlight"' : '' ?>><a rel="user" href="<?= site_url('/profile/' . $share->user_name . '/') ?>"><?= $share->user_name ?></a></td>
							<td <?= ($share->user_id == $this->auth_user->id) ? 'class="highlight"' : '' ?>><?= $share->clicks ?></td>
						</tr>
					<? $prev_rank = $c; ?>
					<? endif; ?>
				<? endforeach; ?>
			</tbody>
		</table>
	</div>
	<div class="span-24 prepend-top">
		To find out how the Sharing Ranking System works, <a href="<?= site_url('viral-contests/contests/brief/1/#sharing-ranking', true) ?>">click here.</a>
	</div>
</div>
