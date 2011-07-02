<div class="account-content span-24 last">
  <div class="inbox-block span-22 pull-1 last">
    <div class="inbox-header span-22 last">
      <div class="span-11">
      <h2>My Projects</h2>
      </div>
	  <div class="span-8 hd-row1 right last">
	</div>
    </div>
    <div class="inbox-body span-22 last">
    <? if( count($projects) > 0 ): ?>
      <table class="project-list">
      <thead>
        <tr >
			<th class="span-7">Title</th>
			<th class="span-3"><a href="#" title="Sort">Start Date</a></th>
			<th class="span-3"><a href="#" title="Sort">Ends</a></th>
			<th class="span-2"><a href="#" title="Sort">Prize</a></th>
			<th class="span-2"><a href="#" title="Sort">Entries</a></th>
			<th class="span-5 last">Action</th>
        </tr>
      </thead>
      <tbody>
      
			<? foreach($projects as $project): ?>
			<? $project = $projectObject->load($project); ?>
        <tr class="own" >
         <td class="span-7">
    		<a href="<?= HTW.'designtourney/project/'.url_title($project->name).'/entries/'.$project->id ?>"><?= $project->name ?></a>
		</td>
		<? 
			if( $date = diff($project->end_date()) )
			{
				if($date->days > 0 and $date->hours > 0)
					$remaining_time = $date->days.' days '.$date->hours.' hours';
				elseif($date->days > 0)
						$remaining_time = $date->days.' days';
				elseif($date->hours > 0)
					$remaining_time = $date->hours.' hours';
				elseif($date->minutes > 0)
					$remaining_time = $date->minutes.' minutes';
			}
			else
				$remaining_time = 'Ended';
		?>
        <td class="span-3"><?= format($project->start_date,'M j, Y') ?></td>
        <td class="span-3"><?= $remaining_time ?></td>
		<td class="span-2">$<?= number_format($project->combinedPrizeAmounts(),2) ?></td>
		<td class="span-2"><?= $project->numberOfEntries() ?></td>
		<td class="span-5 last">
			<? if( $project->confirmed() ): ?>
				Project has been completed
			<? elseif( $project->fileDownloaded() ): ?>
				Awaiting confirmation of files
    	<? elseif( $project->fileUploaded() ): ?>
				Awaiting download of files
			<? elseif( $project->winnersSelected() and $user->wins($project) ): ?>
				<a href="<?= HTW.'designtourney/project/upload/winner/'.$project->id ?>" title="Upload Files">Upload Files</a>
      <? elseif( $project->winnersSelected() ): ?>
        Winner selected
			<? elseif( !$project->winnersSelected() ): ?>
				Awaiting winner selection
			<? elseif( $project->published() and !$this->auth_user->owns($project) ): ?>
				<a href="<?= HTW.'designtourney/entries/add/'.$project->id  ?>" title="Submit Entries">Submit Entries</a>
			<? endif ?>
        </tr>
			<? endforeach ?>
      </tbody>
      </table>
      <? else: ?>
        <p>Nothing exists</p>
      <? endif; ?>
    </div>
	<div class="span-2 prepend-top"></div>
  </div>
</div>
