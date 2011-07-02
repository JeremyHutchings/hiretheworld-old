<ul>
	<li><a href="<?= HTW.'designtourney/projects/all' ?>">Active Projects</a></li>
	<? if( $this->auth_user->isClient() ): ?>
		<li><a href="<?= HTW.'designtourney/projects/create' ?>">New Project</a></li>
		<li><a href="<?= HTW.'designtourney/projects/mine' ?>">My Projects</a></li>
	<? elseif($this->auth_user->isProvider() ): ?>
		<li><a href="<?= HTW.'designtourney/projects/watched' ?>">My Projects</a></li>
	<? endif ?>
</ul>