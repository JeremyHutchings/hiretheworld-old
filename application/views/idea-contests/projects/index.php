<ul>
	<li><a href="<?= HTW.'idea-contests/projects/all' ?>">Active Projects</a></li>
	<? if( $this->auth_user->isClient() ): ?>
		<li><a href="<?= HTW.'idea-contests/projects/create' ?>">New Project</a></li>
		<li><a href="<?= HTW.'idea-contests/projects/mine' ?>">My Projects</a></li>
	<? elseif($this->auth_user->isProvider() ): ?>
		<li><a href="<?= HTW.'idea-contests/projects/watched' ?>">My Projects</a></li>
	<? endif ?>
</ul>