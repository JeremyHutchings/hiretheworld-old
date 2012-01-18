<? $this->load->view('contests/header') ?>
<div class="container prepend-top">
	<div class="span-12 prepend-top">
		<h2 class="align-left">Sharing Statistics</h2>
	</div>
	<?= form_hidden('analytics-url', site_url('viral-contests/contests/shareAnalytics')) ?>
	<?= form_hidden('contest_id', $contest->id) ?>
	<div class="span-24 chart-area">
	</div>
	<div class="span-12 prepend-top">
		<h2 class="align-left">Sharing Leaderboard</h2>
	</div>
	<div class="span-12">
		<table id="sharing-table">
			<thead>
				<tr>
					<th>Rank</th>
					<th>Username</th>
					<th>Number of Clicks</th>
				</tr>
			</thead>
			<tbody>
				<? $c=0; ?>
				<? foreach($contestShares as $share) : $c++; ?>
					<? if ( $c<=10 ) :?>
					<tr>
						<td <?= ($share->user_id == $this->auth_user->id) ? 'class="highlight"' : '' ?>><?= ordinal($c) ?></td>
						<td <?= ($share->user_id == $this->auth_user->id) ? 'class="highlight"' : '' ?>><a rel="user" href="<?= site_url('/profile/' . $share->user_name . '/') ?>"><?= $share->user_name ?></a></td>
						<td <?= ($share->user_id == $this->auth_user->id) ? 'class="highlight"' : '' ?>><?= $share->clicks ?></td>
					</tr>
					<? endif; ?>
					<? if ( $c>10 && $share->user_id == $this->auth_user->id ) : ?>
						<tr>
							<td colspan="3">
								.<br/>.<br/>.<br/>
							</td>
						</tr>
						<tr>
							<td <?= ($share->user_id == $this->auth_user->id) ? 'class="highlight"' : '' ?>><?= ordinal($c) ?></td>
							<td <?= ($share->user_id == $this->auth_user->id) ? 'class="highlight"' : '' ?>> <?= $share->user_name ?></td>
							<td <?= ($share->user_id == $this->auth_user->id) ? 'class="highlight"' : '' ?>><?= $share->clicks ?></td>
						</tr>
					<? endif; ?>
				<? endforeach; ?>
			</tbody>
		</table>
	</div>
	<div class="span-24 prepend-top">
		To find out how the Sharing Ranking System works, <a href="http://localhost:80/viral-contests/contests/brief/1/#sharing-ranking">click here.</a>
	</div>
</div>