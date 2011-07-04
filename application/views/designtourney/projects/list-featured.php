<div id="header-yellow">
	<div class="container">
			<h1>
				Featured Design Contests
			</h1>
	</div>
</div>
<? $container_bucket = $this->config->item('container_bucket'); ?>
<div class="content">
	<div class="container append-bottom">
		<? if ( !$this->auth_user->loggedIn() ): ?>
			<p class="span-24 prepend-top login-msg">
				<a href="<?= HTW.'users/login' ?>">Login</a>
				to view all
				<?= $project->numberOfPaidProjects() ?>
				contests or
				<a href="<?= HTW.'users/register/?register_action=start-a-contest' ?>">start your own contest now!</a>
			</p>
		<? endif; ?>
		<? foreach ( $projects as $project ): ?>
		<? $project = $projectObject->load($project); ?>
		<? $entries = $project->entries(null,null,array('deleted'=>'0')); ?>
		<?
			if ( count($entries) > 0 )
			{
				$top_entry = $entryObject->load(array_shift($entries));
				$max_rand = min(10, count($entries));
				$rand_entries = array_rand($entries, $max_rand);
			}
		?>
		<div class="span-24 append-bottom featured">
			<div class="prepend-1 span-13 last">
				<a href="<?= HTW.'designtourney/project/'.url_title($project->name).'/entries/'.$project->id; ?>"><?= $project->name; ?></a>
			</div>
			<div class="span-12">
				<div class="prepend-1 span-11 last">
					<?= $project->public_description; ?>
				</div>
				<div class="prepend-1 prepend-top span-11 last">
					<div class="span-5">
						Type:
						<strong>
							<?= $project->projectType()->name; ?>
							<?= ( $project->projectType()->name == 'Small Website' or $project->projectType()->name == 'Large Website' ) ? '('.$project->number_of_pages.' pages)' : ''; ?>
						</strong>
					</div>
					<div class="span-3">
						Prize:
						<strong>
							<?= money($project->combinedPrizeAmounts()); ?>
						</strong>
					</div>
					<div class="span-3 last">
						Entries:
						<strong>
							<?= $project->numberOfEntries(); ?>
						</strong>
					</div>
					<div class="span-11 last">
						Status:
						<strong <?= $project->remainingTime() ? 'class="open"' : '' ?>>
							<?= $project->remainingTime() ? 'Open! '.$project->remainingTime().' remaining!' : 'Closed'; ?>
						</strong>
					</div>
				</div>
			</div>
			<div class="span-12 last">
				<div class="featured-image">
					<img
						src="<?= get_link( $container_bucket, $project->thumbsBucket().'/'.$top_entry->name() ); ?>"
						class="featured"
						alt="#<?= $top_entry->number() ?>"
					/>
					<? if ( $top_entry->isWinner() ): ?>
						<span class="ribbon">
							<img src="<?= HTW.'application/images/contest-winner-ribbon.png' ?>" />
						</span>
					<? endif; ?>
					<div class="tooltip">
						<img
							src="<?= get_link( $container_bucket, $project->thumbsBucket().'/'.$top_entry->name() ); ?>"
						/>
						<div class="text-left font-white">
							<?=$top_entry->description ?>
						</div>
					</div>
				</div>
				<ul>
					<? foreach ( $rand_entries as $entry ): ?>
					<? $entry = $entryObject->load( $entries[$entry] ); ?>
					<li class="random-image">
						<img
							class="image_preview"
							src="<?= get_link( $container_bucket, $entry->project()->thumbsBucket('small').'/'.$entry->name()); ?>"
							alt="#<?= $entry->number ?>"
							height="48"
						/>
						<div class="tooltip">
							<img
								src="<?= get_link( $container_bucket, $entry->project()->thumbsBucket().'/'.$entry->name()); ?>"
								alt="#<?= $entry->number ?>"
							/>
							<div class="text-left font-white">
								<?=$entry->description ?>
							</div>
						</div>
					</li>
					<? endforeach; ?>
				</ul>
			</div>
		</div>
		<? endforeach; ?>
	</div>
</div>