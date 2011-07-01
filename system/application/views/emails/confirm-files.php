<?
	$date = $project->last_rated;
	$date = strtotime ( '+3 days' , strtotime ( $date ) ) ;
	$date = date ( 'Y-m-j H:i:s' , $date );
	$date = diff($date);
	$remaining_time = '';
	if( $date->days > 0 )
		$remaining_time .= $date->days.' days';
	if( $date->hours > 0 )
		$remaining_time .=' '.$date->days.' hours';
?>
<h3>Reminder to Confirm Files</h3>
<p><a href="http://hiretheworld.com">HiretheWorld</a></p>
<p>Hello <?= $user->first_name ?>,</p>
<p>
	You have downloaded the files for "<?= $project->name ?>", but have not confirmed the files yet. If you are satisfied with the files that were provided to you by the winning designer, please <a href="<?= site_url('users/login') ?>">log in</a> and confirm the files here: <a href="<?= site_url('projects/mine') ?>"><?= site_url('projects/mine') ?></a>. Find your project under the "Archived Projects" section, and follow the three easy steps to confirm the files. You have <?= $remaining_time ?> to confirm the files.
</p>
<p>
	If you are not satisfied with the files, please contact the winning designer and request changes.
</p>
	We hope this helps, and please feel free to contact us and provide feedback. We have integrated lots of Project Leader input into the design of the site since we launched.
</p>
