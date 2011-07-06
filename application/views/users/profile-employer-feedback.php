<<<<<<< HEAD
<? // TOP SECTION ?>
<? $this->load->view("users/profile-employer-info-view"); ?>
<div id="profileTop" class="span-24 append-bottom portalBlock">
<? // ACTIVITY SUMMARY ?>
  <div class="span-24 last portalContent">
    <div class="span-12">
      <div class="span-8 last header-lg">Member Since</div>
      <div class="span-4 last header-sm"><strong>&nbsp;<?= dateShort($user->registration_date) ?></strong></div>    
      <div class="span-8 last header-lg">Last Worked</div>
      <div class="span-4 last header-sm"><strong>&nbsp;<?= dateShort($user->last_active) ?></strong></div>    
      <div class="span-8 last header-lg">Contest Held</div>
      <div class="span-4 last header-sm"><strong>&nbsp;<?= $dt_user->numberOfTourneysStarted() ?></strong></div>    
      <div class="span-8 last header-lg">Spent</div>
      <div class="span-4 last header-sm"><strong>&nbsp;<?= money($dt_user->totalSpent()) ?></strong></div>    
    </div>
    <div class="span-12 last">
      <div class="span-8 last header-lg">Current Contracts</div>
      <div class="span-4 last header-sm"><strong>&nbsp;<?= $user->numberOfJobs('open') ?></strong></div>    
      <div class="span-8 last header-lg">Total Contracts</div>
      <div class="span-4 last header-sm"><strong>&nbsp;<?= $user->numberOfJobs() ?></strong></div>    
      <div class="span-8 last header-lg">Total Contractors</div>
      <div class="span-4 last header-sm"><strong>&nbsp;<?= $fr_user->numberOfAssignments() ?></strong></div>    
      <div class="span-8 last header-lg">Total Hours</div>
      <div class="span-4 last header-sm"><strong>&nbsp;<?= 0 ?></strong></div>    
    </div>
  </div>
</div>
<div class="span-24 portalBlock">
  <div class="span-24 portalHeader">
    <h3>Activity</h3>
  </div>
  <div class="span-21 portalContent" id="activity-list">
  <div class="span-21">
		<div class="span-21 append-bottom">
			<input type="hidden" id="current_filter" />
			<div class="span-8 last left font-dark">
				Show <?= form_dropdown('entry_filter',array("all"=>"All","c"=>"All Contests","d"=>"Design Contests","i"=>"Idea Contests", "oc"=>"Open Contests", "cc"=>"Closed Contests", "j"=>"All Jobs", "oj"=>"Open Jobs", "cj"=>"Closed Jobs")) ?>
			</div>

			<div class="span-5 last left font-dark">
					By <?= form_dropdown('entry_sorter',array("desc"=>"Newest First","asc"=>"Oldest First")) ?>
			</div>
		</div>
	</div>
  <? $counter = 1; ?>
  <? foreach( $activities as $activity ): ?>
    <? switch($activity->activity_type)
    {
      case 'job':
        $class = 'job';
        $contest_type = 'Job Position';
        if( $activity->status == job::$_STATUS['closed'] )
            $status = 'Closed';
        else
          $status = 'Open';
        if ($activity->type == 'f' )
          $activity->type = 'Fixed Budget';
        else
          $activity->type = 'Hourly Wage';
        $url = "/freelance/jobs/".$activity->id;
        break;
      case category::$_TYPES['dt_project']:
        $class = 'design';
        $contest_type = 'Design Contest';
        if( $activity->status == project::$_STATUS['Open'] )
            $status = 'Open';
        else
          $status = 'Closed';
        $url = "/designtourney/project/".$activity->name."/entries/".$activity->id;
        break;
      case category::$_TYPES['idea_contest']:
        $class = 'idea';
        $contest_type = 'Idea Contest';
        if( $activity->status == project::$_STATUS['Open'] )
            $status = 'Open';
        else
          $status = 'Closed';
        $url = "/idea-contests/project/".$activity->name."/entries/".$activity->id;
        break;
    }
    ?>
    <div class="<?=$class?>-activity activity-instance span-21 append-bottom" status="<?=$status?>" activity-type="<?=$class?>" id="<?= $counter ?>">
      <div class="instance-info span-15">
        <div class="instance-title"><a href="<?=$url?>"><?= $activity->name ?></a></div>
        <div class="instance-status <?=$status?> append-bottom"><?=$status.' '.$contest_type?></div>
        <div class="instance-type span-5 last"><strong>Type: </strong><?= $activity->type ?></div>
        <div class="instance-budget span-5 last"><strong>Budget: </strong><?= money($activity->budget) ?></div>
      </div>
      <div class="instance-details span-5">
      <? foreach ( $ratings as $rating ): ?>
        <? if( $rating->id == $activity->id && $activity->activity_type == $rating->activity_type ): ?>
          <? if ($rating->assignment_id)
          {
            $score = round(rating::score($user->id, $rating->assignment_id));
          }
          else
          {
            $score = 0;
          }?>
          <div class="rating"><?= starRating($score) ?><?=($score>0) ? '<a href="#" class="feedback help"><img src="'.HTW.'application/images/icon/icon-questionmark.png'.'" class="questionmark"/></a></div>
          <div class="tooltip">Employer has scored '.round($score, 2).'/5 on this assignment' : '<div class="no-rating"> Not Rated Yet</div>'?></div>
          <div class="feedback append-bottom"><? if($score>0) echo ($rating->body) ? $rating->body: 'No comment has been given' ?></div>
        <? endif ?>
      <? endforeach ?>
      </div>
    </div>
    <? $counter++ ?>
  <? endforeach ?>
  </div>
=======
<? // TOP SECTION ?>
<? $this->load->view("users/profile-employer-info-view"); ?>
<div id="profileTop" class="span-24 append-bottom portalBlock">
<? // ACTIVITY SUMMARY ?>
  <div class="span-24 last portalContent">
    <div class="span-12">
      <div class="span-8 last header-lg">Member Since</div>
      <div class="span-4 last header-sm"><strong>&nbsp;<?= dateShort($user->registration_date) ?></strong></div>    
      <div class="span-8 last header-lg">Last Worked</div>
      <div class="span-4 last header-sm"><strong>&nbsp;<?= dateShort($user->last_active) ?></strong></div>    
      <div class="span-8 last header-lg">Contest Held</div>
      <div class="span-4 last header-sm"><strong>&nbsp;<?= $dt_user->numberOfTourneysStarted() ?></strong></div>    
      <div class="span-8 last header-lg">Spent</div>
      <div class="span-4 last header-sm"><strong>&nbsp;<?= money($dt_user->totalSpent()) ?></strong></div>    
    </div>
    <div class="span-12 last">
      <div class="span-8 last header-lg">Current Contracts</div>
      <div class="span-4 last header-sm"><strong>&nbsp;<?= $user->numberOfJobs('open') ?></strong></div>    
      <div class="span-8 last header-lg">Total Contracts</div>
      <div class="span-4 last header-sm"><strong>&nbsp;<?= $user->numberOfJobs() ?></strong></div>    
      <div class="span-8 last header-lg">Total Contractors</div>
      <div class="span-4 last header-sm"><strong>&nbsp;<?= $fr_user->numberOfAssignments() ?></strong></div>    
      <div class="span-8 last header-lg">Total Hours</div>
      <div class="span-4 last header-sm"><strong>&nbsp;<?= 0 ?></strong></div>    
    </div>
  </div>
</div>
<div class="span-24 portalBlock">
  <div class="span-24 portalHeader">
    <h3>Activity</h3>
  </div>
  <div class="span-21 portalContent">
  <? foreach( $activities as $activity ): ?>
    <? switch($activity->activity_type)
    {
      case 'job':
        $class = 'job';
        $contest_type = 'Job Position';
        if( $activity->status == job::$_STATUS['closed'] )
            $status = 'Closed';
        else
          $status = 'Open';
        if ($activity->type == 'f' )
          $activity->type = 'Fixed Budget';
        else
          $activity->type = 'Hourly Wage';
        $url = "/freelance/jobs/".$activity->id;
        break;
      case category::$_TYPES['dt_project']:
        $class = 'design';
        $contest_type = 'Design Contest';
        if( $activity->status == project::$_STATUS['Open'] )
            $status = 'Open';
        else
          $status = 'Closed';
        $url = "/designtourney/project/".$activity->name."/entries/".$activity->id;
        break;
      case category::$_TYPES['idea_contest']:
        $class = 'idea';
        $contest_type = 'Idea Contest';
        if( $activity->status == project::$_STATUS['Open'] )
            $status = 'Open';
        else
          $status = 'Closed';
        $url = "/idea-contests/project/".$activity->name."/entries/".$activity->id;
        break;
    }
    ?>
    <div class="<?=$class?>-activity activity-instance span-21 append-bottom">
      <div class="instance-info span-15">
        <div class="instance-title"><a href="<?=$url?>"><?= $activity->name ?></a></div>
        <div class="instance-status <?=$status?> append-bottom"><?=$status.' '.$contest_type?></div>
        <div class="instance-type span-5 last"><strong>Type: </strong><?= $activity->type ?></div>
        <div class="instance-budget span-5 last"><strong>Budget: </strong><?= money($activity->budget) ?></div>
      </div>
      <div class="instance-details span-5">
      <? foreach ( $ratings as $rating ): ?>
        <? if( $rating->id == $activity->id && $activity->activity_type == $rating->activity_type ): ?>
          <? if ($rating->assignment_id)
          {
            $score = round(rating::score($user->id, $rating->assignment_id));
          }
          else
          {
            $score = 0;
          }?>
          <div class="rating"><?= starRating($score) ?><?=($score>0) ? '<a href="#" class="feedback help"><img src="'.HTW.'application/images/icon/icon-questionmark.png'.'" class="questionmark"/></a></div>
          <div class="tooltip">Employer has scored '.round($score, 2).'/5 on this assignment' : 'No Rating Yet'?></div>
          <div class="feedback append-bottom"><? if($score>0) echo ($rating->body) ? $rating->body: 'No comment has been given' ?></div>
        <? endif ?>
      <? endforeach ?>
      </div>
    </div>
  <? endforeach ?>
  </div>
>>>>>>> 5aaa49939bc4a0bde6ace04d0f4232affe427748
</div>