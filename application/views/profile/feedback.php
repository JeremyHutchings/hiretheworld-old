<div id="feedback" class="span-15 container">
  <div class = "span-14 last frame append-bottom">
    <div class = "span-7 last">
      <? $feedback = $user->feedbackFull() ?>
      <? if(empty($feedback)): ?>
        <div class ="span-7 header-lg append-bottom">Feedback Average
        </div>
        <div class='span-7 last'>
          This person does not have a feedback yet.
        </div>
      <? else: ?>
        <div class ="span-7 header-lg last append-bottom">Feedback Average
          <?= '('.count($activities).')' ?>
        </div>
        <div class='span-7 last'>
          <? foreach ($feedback as $cur): ?>
            <div itemscope="itemscope" itemtype="http://schema.org/AggregateRating" class="span-7 last">
              <div itemprop="name" class="span-3 last"><?= _htmltransform($cur->name) ?></div>
              <div class="span-3 align-right"><?= starRating(round($cur->value)) ?></div>
              <meta itemprop="ratingValue" content="<?= round($cur->value) ?>" />
              <meta itemprop="bestRating" content="5" />
              <meta itemprop="reviewCount" content="<?= round($cur->rating_count) ?>" />
            </div>
          <? endforeach ?>
        </div>
      <? endif ?>
    </div>
    <div class="span-7 last">
      <div class="span-4 last">Member Since</div>
      <div class="span-3 last">&nbsp;<?= dateShort($user->registration_date) ?></div>
      <hr>
      <div class="span-4 last">Last Worked</div>
      <div class="span-3 last">&nbsp;<?= dateShort($user->last_active) ?></div>
      <hr>
      <div class="span-4 last">Contest Participated In</div>
      <div class="span-3 last">&nbsp;<?= $dt_user->numberOfTourneysParticipated() ?></div>
      <hr>
      <div class="span-4 last">Contests Won</div>
      <div class="span-3 last">&nbsp;<?= $dt_user->numberOfTourneysWon() ?></div>
      <hr>
      <div class="span-4 last">Completed Assignments</div>
      <div class="span-3 last">&nbsp;<?= $fr_user->numberOfAssignments('completed') ?></div>
      <hr>
      <div class="span-4 last">Active Assignments</div>
      <div class="span-3 last">&nbsp;<?= $fr_user->numberOfAssignments('in progress') ?></div>
      <hr>
      <div class="span-4 last">Total Earned</div>
      <div class="span-3 last">&nbsp;<?= money($user->totalEarned()) ?></div>
    </div>
  </div>

  <div class="span-14 append-bottom">
    <input type="hidden" id="current_filter" />
    <div class="left append-small prepend-top1">Show</div>
    <?= form_dropdown('entry_filter',array("all"=>"All","c"=>"All Contests","d"=>"Design Contests","i"=>"Idea Contests", "cc"=>"Closed Contests", "j"=>"All Jobs", "cj"=>"Closed Jobs"), null, 'class = "span-5"') ?>
    <div class="left append-small prepend-top1">By</div>
    <?= form_dropdown('entry_sorter',array("desc"=>"Newest First","asc"=>"Oldest First"), null, 'class = "span-5"') ?>
  </div>

  <? $counter = 1; ?>
  <? if( empty($activities) ): ?>
    <div class="no-activity-message no-activities"><?=$user->_html->user_name?> has not done any jobs or entered any contests.</div>
  <? endif ?>
  <div class="no-activity-message no-contests hidden"><?=$user->_html->user_name?> has not entered any contests.</div>
  <div class="no-activity-message no-design-contests hidden"><?=$user->_html->user_name?> has not entered any design contests.</div>
  <div class="no-activity-message no-idea-contests hidden"><?=$user->_html->user_name?> has not entered any idea contests.</div>
  <div class="no-activity-message no-closed-contests hidden"><?=$user->_html->user_name?> has no closed contests entries.</div>
  <div class="no-activity-message no-jobs hidden"><?=$user->_html->user_name?> has not done any jobs.</div>
  <div class="no-activity-message no-closed-jobs hidden"><?=$user->_html->user_name?> has no closed job assignments.</div>
  <? foreach( $activities as $activity ): ?>
    <? $budget = ''; ?>
    <? switch($activity->activity_type)
    {
      case 'job':
        $jobObject->read($activity->project_id);
        $activityObject = $jobObject;
        $activityObject->activity_type = 'job';
        $assignmentObject->read($activity->source_id);
        $ratings = rating::feedback($user, $assignmentObject, $activity->activity_type, false);

        $class = 'job';
        $contest_type = 'Job Assignment';

        if( isset($assignmentObject->reason_id) )
          $status = "Closed";
        else
          $status = 'Open';

        if ($activityObject->type == 'f' )
        {
          $activityObject->type = 'Fixed Budget';
          $budget = "fixed";
        }
        elseif ($activityObject->type == 'h')
        {
          $activityObject->type = 'Hourly Wage';
          $budget = "hourly";
        }
        elseif ($activityObject->type == 'p')
        {
          $activityObject->type = 'Per Unit';  
          $budget = "perunit";
        }
        else 
        {
          $activityObject->type = 'Unspecified';
          $budget = '';
        }
        $url = "/freelance/assignments/view/".$assignmentObject->id;
        $activityName = $activityObject->_html->title;
      break;

      case 'contest':
        $projectObject->read($activity->project_id);
        $activityObject = $projectObject;
        $activityObject->type = $activityObject->projectType()->name;
        $activityObject->budget = $activityObject->combinedPrizeAmounts();
        $ratings = rating::feedback($user, $activityObject, $activity->activity_type, false);

        $activityName = $activityObject->_html->name;
        $activityObject->activity_type = $activityObject->getContestType();
        switch($activityObject->activity_type)
        {
          case category::$_TYPES['dt_project']:
            $class = 'design';
            $contest_type = 'Design Contest';
            $url = "/designtourney/project/".url_title($activityObject->name)."/entries/".$activityObject->id;
          break;
          case category::$_TYPES['idea_contest']:
            $class = 'idea';
            $contest_type = 'Idea Contest';
            $url = "/idea-contests/project/".url_title($activityObject->name)."/entries/".$activityObject->id;
          break;
        }
      break;
    }
    ?>
    <div class="<?=$class?>-activity <?=$budget?> activity-instance span-13 append-bottom" status="Closed" activity-type="<?=$class?>" id="<?= str_pad($counter, 3, '0', STR_PAD_LEFT) ?>">
      <hr class="span-14 activity-separator"/>
      <div itemscope="itemscope" itemtype="http://schema.org/Event" class="instance-info span-6">
        <div itemprop="name" class="instance-title"><a href="<?=$url?>"><?= $activityName ?></a></div>
        <div class="span-6 append-bottom">
        <span class = "<?= $activityObject->getStatusIcon() ?>"></span>
        <?= $activityObject->status() ?> <?=$contest_type?></div>
        <div class="instance-type span-6 last"><strong>Type: </strong><?= $activityObject->type ?></div>
        <div itemprop="offers" itemscope="itemscope" itemtype="http://schema.org/Offer" class="instance-budget span-7 last"><strong>Budget: </strong><span itemprop="price"><?= money($activityObject->budget) ?></span></div>
        <meta itemprop="startDate"    content="<?= $activity->start_date ?>"/>
        <meta itemprop="endDate"      content="<?= $activity->end_date ?>"/>
        <meta itemprop="duration"     content="<?= $activity->duration_days ?>"/>
        <meta itemprop="description"  content="<?= $activityObject->type . ' ' . $contest_type ?>"/>
      </div>
      <div class="instance-details span-6">
        <? foreach ($ratings as $rating): ?>
          <? if(!empty($rating->score)): ?>
            <? foreach ($rating->score as $cur): ?>
              <div itemscope="itemscope" itemtype="http://schema.org/AggregateRating" class="span-7 last">
                <div itemprop="name" class="span-3 last"><?= _htmltransform($cur->name) ?></div>
                <div class="span-3 align-right"><?= starRating(round($cur->value)) ?></div>
              </div>
            <? endforeach ?>
            <div class="feedback append-bottom"><?= (_htmltransform($rating->comment)) ? _htmltransform($rating->comment): "No comment has been given" ?></div>
          <? else: ?>
            <div itemscope="itemscope" itemtype="http://schema.org/AggregateRating" class="span-7 last">
              <div class="span-3 align-right"><?= starRating(0) ?></div>
              <div class="no-rating"> Not Rated Yet</div>
            </div>
          <? endif ?>
          
        <? endforeach ?>
      </div>
    </div>
    <? $counter++ ?>
  <? endforeach ?>
</div>

