<?
	$date = $project->end_date();
	$date = strtotime ( '+1 week' , strtotime ( $date ) ) ;
	$date = date ( 'Y-m-j H:i:s' , $date );
	$date = diff($date);
	$remaining_time = '';
	if( $date->days > 0 )
		$remaining_time .= $date->days.' days';
	if( $date->hours > 0 )
		$remaining_time .=' '.$date->days.' hours';
?>
<h3>Reminder to Choose a Winner</h3>
<p>Hello <?= $user->first_name ?>,</p>
<p>
	Your design contest "<?= $project->name ?>" has ended. Please take a few minutes to review and rate the submissions for your <a href="<?= site_url('project/'.url_title($project->name).'/entries/'.$project->id) ?>">design contest</a> and choose a winner. You have <?= $remaining_time ?> to choose a winner.
</p>
<p>
	Please <a href="<?= site_url('users/login') ?>">log in</a> and click on the following link to choose a winner:<br />
  <a href="<?= site_url('project/'.url_title($project->name).'/entries/'.$project->id) ?>"><?= site_url('project/'.url_title($project->name).'/entries/'.$project->id) ?></a>
<p>
	We hope this helps, and please feel free to contact us and provide feedback. We have integrated lots of Project Leader input into the design of the site since we launched.
</p>
