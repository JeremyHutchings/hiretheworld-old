<? // TOP SECTION ?>
<? $this->load->view("users/profile-provider-info-view"); ?>
<div id="profileTop" class="span-24 append-bottom container">

  <? // LEFT SECTION ?>
  <div class="span-7 container last"> 
    <? // Feedback and Portfolio Display ?>
    <div id="profileLeft" class="span-7 container last">
      <? $this->feedback = $user->feedbackFull('provider'); ?>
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
          <a href="<?= site_url('freelancer-profile/'.$user->_html->user_name.'/portfolio') ?>"><b>View entire Portfolio</b></a>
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
        <div class="span-3 last">&nbsp;<?= format_number($fr_user->hours(),2) ?></div>    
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
        <? switch($activity->activity_type)
        {
          case 'job':
            $class = 'job';
            $contest_type = 'Job Assignment';
            if( isset($activity->reason_id) )
                $status = "Closed";
            else if( $activity->status == candidate::$_APP_STATUS['hired'] )
                $status = 'Open';
            else if ( $activity->status == candidate::$_APP_STATUS['pending'] )
              $status = 'Open';
            if ($activity->type == 'f' )
              $activity->type = 'Fixed Budget';
            else
              $activity->type = 'Hourly Wage';
            $url = "/freelance/assignments/view/".$activity->assignment_id;
            $activity->title = $activity->name;
            $activityObject = $jobObject->load($activity);
            $activityName = $activityObject->_html->title;
            break;
          case category::$_TYPES['dt_project']:
            $class = 'design';
            $contest_type = 'Design Contest';
            // if( $activity->status == project::$_STATUS['Open'] ) // Contests are always closed for freelancers if they are to show up here
                // $status = 'Open';
            // else
              $status = 'Closed';
            $url = "/designtourney/project/".url_title($activity->name)."/entries/".$activity->id;
            $activityObject = $projectObject->load($activity);
            $activityName = $activityObject->_html->name;
            break;
          case category::$_TYPES['idea_contest']:
            $class = 'idea';
            $contest_type = 'Idea Contest';
            // if( $activity->status == project::$_STATUS['Open'] ) // Contests are always closed for freelancers if they are to show up here
                // $status = 'Open';
            // else
              $status = 'Closed';
            $url = "/idea-contests/project/".url_title($activity->name)."/entries/".$activity->id;
            $activityObject = $projectObject->load($activity);
            $activityName = $activityObject->_html->name;
            break;
        }
        ?>
        <div class="<?=$class?>-activity activity-instance span-15 append-bottom" status="<?=$status?>" activity-type="<?=$class?>" id="<?= str_pad($counter, 3, '0', STR_PAD_LEFT) ?>">
            <hr class="span-16 activity-separator"/>
          <div class="instance-info span-8">
            <div class="instance-title"><a href="<?=$url?>"><?= $activityName ?></a></div>
            <div class="instance-status <?=$status?> append-bottom"><?=$status.' '.$contest_type?></div>
            <div class="instance-type span-7 last"><strong>Type: </strong><?= $activity->type ?></div>
            <div class="instance-budget span-7 last"><strong>Budget: </strong><?= money($activity->budget) ?></div>
          </div>
          <div class="instance-details span-6">
          <? $has_rating = 'has_rating_'.str_pad($counter, 3, '0', STR_PAD_LEFT); ?>
          <? $$has_rating = false; ?>
          <? $use_flag = false; ?>
          <? if ($class != 'job' and $activityObject->oneWinnerTwoPrizes())
             {
               $use_flag = true;
             }
          ?>          
          <? foreach ( $ratings as $rating ): ?>
            <? if( $rating->id == $activity->id and $activity->activity_type == $rating->activity_type ): ?>
              <? if ( $rating->assignment_id and (!$use_flag or ($use_flag and $rating->has_feedback == 1)) ): ?>
                <? 
                  $score = rating::score($user->id, $rating->assignment_id);
                  $$has_rating = true;
                ?>
                <div class="rating"><?= starRating(round($score)) ?>
                <? if ($score>0): ?>
                  <a href="#" class="feedback help"><img src="<?= site_url('application/images/icon/icon-questionmark.png') ?>" class="questionmark"/></a></div>
                  <div class="tooltip">Freelancer has scored <?= round($score, 2) ?>/5 on this assignment</div>
                  <div class="feedback append-bottom"><?= (_htmltransform($rating->body)) ? _htmltransform($rating->body): "No comment has been given" ?></div>
                <? else: ?>
                  <div class="no-rating"> Not Rated Yet</div></div>
                <? endif ?>
              <? endif ?>
            <? endif ?>
          <? endforeach ?>
          <? if (!$$has_rating and (!$use_flag or ($use_flag and $rating->has_feedback == 1)) ): ?>
            <div class="rating"><?= starRating(round(0)) ?>
            </div><div class="no-rating"> Not Rated Yet</div>
          <? endif ?>
          </div>
        </div>
        <? $counter++ ?>
        <? endforeach ?>
      </div>
    </div>
  </div>
</div>
