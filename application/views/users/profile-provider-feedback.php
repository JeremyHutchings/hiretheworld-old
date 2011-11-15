<? // TOP SECTION ?>
<? $this->load->view("users/profile-provider-info-view"); ?>
<div id="profileTop" class="span-24 append-bottom container">

  <? // LEFT SECTION ?>
  <div class="span-7 container last">
    <? // Feedback and Portfolio Display ?>
    <div id="profileLeft" class="span-7 container last">
      <? $this->feedback = $user->feedbackFull('provider'); ?>
      <? $this->feedback_score = $user->feedbackScore('provider'); ?>
      <? $this->load->view("users/profile-provider-ratings"); ?>
      <? if ( ($this->auth_user->id == $user->id) or ( count($portfolioObject->all($user)) > 0 ) ): ?>
      <div id="featuredPortfolioItem" class="span-7 append-bottom">
        <div class="span-7 header-lg last"><strong>Featured Portfolio Item</strong></div>
        <div class="span-7 last">
          <? $image = $portfolioObject->featured($user); ?>
          <? if(!$image): ?>
          <div class="portfolioPlaceholder"></div>
          <? else: ?>
          <img src="<?= get_link($this->config->item('container_bucket'),portfolio::$_FILE_BUCKET.'/'.$image) ?>"  class="portfolioFeatured" />
          <? endif ?>
        </div>
        <div class="span-7 last">
          <a href="<?= site_url('freelancer-profile/'.$user->_uri->user_name.'/portfolio') ?>"><b>View entire Portfolio</b></a>
        </div>
      </div>
      <? endif ?>
    <? // ACTIVITY SUMMARY ?>
      <div id="activitySummary" class="span-7 append-bottom prepend-top">
        <div class="span-4 last">Member Since</div>
        <div class="span-3 last">&nbsp;<?= dateShort($user->registration_date) ?></div>
        <div class="span-4 last">Last Worked</div>
        <div class="span-3 last">&nbsp;<?= dateShort($user->last_active) ?></div>
        <div class="span-4 last">Contest Participated In</div>
        <div class="span-3 last">&nbsp;<?= $dt_user->numberOfTourneysParticipated() ?></div>
        <div class="span-4 last">Contests Won</div>
        <div class="span-3 last">&nbsp;<?= $dt_user->numberOfTourneysWon() ?></div>
        <div class="span-4 last">Completed Assignments</div>
        <div class="span-3 last">&nbsp;<?= $fr_user->numberOfAssignments('completed') ?></div>
        <div class="span-4 last">Active Assignments</div>
        <div class="span-3 last">&nbsp;<?= $fr_user->numberOfAssignments('in progress') ?></div>
        <div class="span-4 last">Total Earned</div>
        <div class="span-3 last">&nbsp;<?= money($user->totalEarned()) ?></div>
        <div class="span-4 last">Hours Paid</div>
        <div class="span-3 last">&nbsp;<?= 0 ?></div>
      </div>
    </div>
  </div>

  <? // RIGHT SECTION ?>
  <div id="profileRight" class="span-17 last">
    <div id="categoriesView" class="span-17 portalBlock">
      <div class="span-17 portalHeader last">
        <h3>Activity</h3>
      </div>
      <div class="span-13 portalContent" id="activity-list">
      <div class="span-13">
        <div class="span-13 append-bottom">
          <input type="hidden" id="current_filter" />
          <div class="span-5 last left font-dark">
            Show <?= form_dropdown('entry_filter',array("all"=>"All","c"=>"All Contests","d"=>"Design Contests","i"=>"Idea Contests", "cc"=>"Closed Contests", "j"=>"All Jobs", "cj"=>"Closed Jobs")) ?>
          </div>

          <div class="span-5 last left font-dark">
              By <?= form_dropdown('entry_sorter',array("desc"=>"Newest First","asc"=>"Oldest First")) ?>
          </div>
        </div>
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
            $ratings = rating::feedback($user, $assignmentObject, $activity->activity_type);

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
            $ratings = rating::feedback($user, $activityObject, $activity->activity_type);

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
        <div class="<?=$class?>-activity <?=$budget?> activity-instance span-15 append-bottom" status="Closed" activity-type="<?=$class?>" id="<?= str_pad($counter, 3, '0', STR_PAD_LEFT) ?>">
            <hr class="span-16 activity-separator"/>
          <div itemscope="itemscope" itemtype="http://schema.org/Event" class=       "instance-info span-8">
            <div itemprop="name" class="instance-title"><a href="<?=$url?>"><?= $activityName ?></a></div>
            <div itemtypeclass="instance-status-Closed append-bottom"><?=$contest_type?></div>
            <div class="instance-type span-7 last"><strong>Type: </strong><?= $activityObject->type ?></div>
            <div itemprop="offers" itemscope="itemscope" itemtype="http://schema.org/Offer" class="instance-budget span-7 last"><strong>Budget: </strong><span itemprop="price"><?= money($activityObject->budget) ?></span></div>
            <meta itemprop="startDate"    content="<?= $activity->start_date ?>"/>
            <meta itemprop="endDate"      content="<?= $activity->end_date ?>"/>
            <meta itemprop="duration"     content="<?= $activity->duration_days ?>"/>
            <meta itemprop="description"  content="<?= $activityObject->type . ' ' . $contest_type ?>"/>
          </div>
          <div class="instance-details span-6">

          <? foreach ($ratings as $rating): ?>
            <div class="rating"><?= starRating(round($rating->score)) ?>
            <? if ( $rating->score > 0 ): ?>
              <a href="#" class="feedback help"><img src="<?= site_url('application/images/icon/icon-questionmark.png') ?>" class="questionmark"/></a></div>
              <div class="tooltip">The owner has scored <?= round($rating->score, 2) ?>/5 on this assignment</div>
              <div class="feedback append-bottom"><?= (_htmltransform($rating->comment)) ? _htmltransform($rating->comment): "No comment has been given" ?></div>
            <? else: ?>
              <div class="no-rating"> Not Rated Yet</div></div>
            <? endif ?>
          <? endforeach ?>
          </div>
        </div>
        <? $counter++ ?>
        <? endforeach ?>
      </div>
    </div>
  </div>
</div>
