<? // TOP SECTION ?>
<? $this->load->view("users/profile-employer-info-view"); ?>

<? // LEFT SECTION ?>
<div class="span-7 left-profile">
  <? // Relationship Display ?>
  <? if ($user->hasRelationship('client')):?>  
    <? $relationship = $user->relationship('client'); ?>
    <div class="span-7">
      <div class="relationship span-6 last append-bottom">
        <div class="provider-relationship-header provider-relationship-vertical">Your relationship with <?= $user->_html->displayName() ?>:</div>
        <div class="provider-relationship-content provider-relationship-vertical">
          <div class="provider-relationship-counter"><?= count( $relationship['previously_contracted'] ) ?></div>
          <img class="provider-relationship-arrow" src="<?= site_url('application/images/arrow-black-right.png') ?>" />
          Previously Contracted
          <? if (count( $relationship['previously_contracted'] )>0): ?>
            <div class="provider-content-tooltip">
              <ul class="provider-content-list container provider-tooltip-vertical">
                <? for ($i=0; $i < min(5, sizeof($relationship['previously_contracted'])); $i++): ?>
                  <li>
                  <a href="<?= site_url('freelance/assignments/view/'.$relationship['previously_contracted'][$i]->assignment_id) ?>">
                    <? if ( strlen($relationship['previously_contracted'][$i]->_html->title) > 13 ): ?>
                      <?= substr($relationship['previously_contracted'][$i]->_html->title , 0, 13)."..." ?>
                    <? else: ?>
                      <?= $relationship['previously_contracted'][$i]->_html->title; ?>
                    <? endif ?>
                  </a>
                  </li>
                <? endfor ?>
              </ul>
            </div>
          <? endif ?>
        </div>
        <div class="provider-relationship-content provider-relationship-vertical">
          <div class="provider-relationship-counter"><?= count( $relationship['currently_contracted'] ) ?></div>
          <img class="provider-relationship-arrow" src="<?= site_url('application/images/arrow-black-right.png') ?>" />
          Currently Contracted
          <? if (count( $relationship['currently_contracted'] )>0): ?>
            <div class="provider-content-tooltip">
              <ul class="provider-content-list container provider-tooltip-vertical">
                <? for ($i=0; $i < min(5, sizeof($relationship['currently_contracted'])); $i++): ?>
                  <li>
                  <a href="<?= site_url('freelance/assignments/view/'.$relationship['currently_contracted'][$i]->assignment_id) ?>">
                    <? if ( strlen($relationship['currently_contracted'][$i]->_html->title) > 13 ): ?>
                      <?= substr($relationship['currently_contracted'][$i]->_html->title , 0, 13)."..." ?>
                    <? else: ?>
                      <?= $relationship['currently_contracted'][$i]->_html->title; ?>
                    <? endif ?>
                  </a>
                  </li>
                <? endfor ?>
              </ul>
            </div>
          <? endif ?>
        </div>
        <div class="provider-relationship-content provider-relationship-vertical">
          <div class="provider-relationship-counter"><?= count( $relationship['invited'] ) ?></div>
          <img class="provider-relationship-arrow" src="<?= site_url('application/images/arrow-black-right.png') ?>" />
          Invited
          <? if (count( $relationship['invited'] )>0): ?>
            <div class="provider-content-tooltip">
              <ul class="provider-content-list container provider-tooltip-vertical">
                <? for ($i=0; $i < min(5, sizeof($relationship['invited'])); $i++): ?>
                  <li>
                  <a href="<?= site_url('freelance/jobs/candidates/'.$relationship['invited'][$i]->job_id).'/invited/' ?>">
                    <? if ( strlen($relationship['invited'][$i]->_html->title) > 13 ): ?>
                      <?= substr($relationship['invited'][$i]->_html->title , 0, 13)."..." ?>
                    <? else: ?>
                      <?= $relationship['invited'][$i]->_html->title; ?>
                    <? endif ?>
                  </a>
                  </li>
                <? endfor ?>
              </ul>
            </div>
          <? endif ?>
        </div>
      </div>
    </div>
  <? endif ?>

  <? // Feedback Summary Display ?>
  <div class="span-7 portalBlock feedback-summary">
    <div class="span-6 append-bottom feedback-ratings">
      <div class="span-6 last header-lg">Feedback</div>
      <? $clientRatings = rating::clientRatings($user) ?>
      <? foreach( $clientRatings as $clientRating ):?>
        <div class="span-3"><?=_htmltransform($clientRating->name)?></div>
        <div class="span-2"><?= starRating($clientRating->value) ?></div>
      <? endforeach ?>
    </div>
    <div class="span-7">
      <div class="span-6 last activity-summary">
        <div class="span-3 title">Member Since</div>
        <div class="span-3 last"><?= dateShort($user->registration_date) ?></div>
      </div>
      <div class="span-6 last activity-summary">
        <div class="span-3 title">Last Worked</div>
        <div class="span-3 last"><?= dateShort($user->last_active) ?></div>
      </div>
      <div class="span-6 last activity-summary">
        <div class="span-3 title">Contest(s) Held</div>
        <div class="span-3 last"><?= $dt_user->numberOfTourneysStarted() ?></div>
      </div>
      <div class="span-6 last activity-summary">
        <div class="span-3 title">Spent</div>
        <div class="span-3 last"><?= money($dt_user->totalSpent()) ?></div>
      </div>
      <div class="span-6 last activity-summary">
        <div class="span-3 title">Current Contracts</div>
        <div class="span-3 last"><?= $user->numberOfJobs('open') ?></div>
      </div>
      <div class="span-6 last activity-summary">
        <div class="span-3 title">Total Contracts</div>
        <div class="span-3 last"><?= $user->numberOfJobs() ?></div>
      </div>
      <div class="span-6 last activity-summary">
        <div class="span-3 title">Total Contractors</div>
        <div class="span-3 last"><?= $fr_user->numberOfAssignments() ?></div>
      </div>
      <div class="span-6 last activity-summary">
        <div class="span-3 title">Total Hours</div>
        <div class="span-3 last"><?= 0 ?></div>
      </div>
    </div>
  </div>
  
</div>

<? // RIGHT SECTION ?>
<div class="span-16 last portalBlock">
  <div class="span-16 portalHeader">
    <h3>Activity</h3>
  </div>
  <div class="span-13 portalContent" id="activity-list">
  <div class="span-13">
		<div class="span-13 append-bottom">
			<input type="hidden" id="current_filter" />
			<div class="span-5 last left font-dark">
				Show <?= form_dropdown('entry_filter',array("all"=>"All","c"=>"All Contests","d"=>"Design Contests","i"=>"Idea Contests", "oc"=>"Open Contests", "cc"=>"Closed Contests", "j"=>"All Jobs", "oj"=>"Open Jobs", "cj"=>"Closed Jobs")) ?>
			</div>

			<div class="span-5 last left font-dark">
					By <?= form_dropdown('entry_sorter',array("desc"=>"Newest First","asc"=>"Oldest First")) ?>
			</div>
		</div>
	</div>
  <? $counter = 1; ?>
  <? if( empty($activities) ): ?>
  <div class="no-activity-message no-activities"><?=$user->_html->user_name?> has not posted any jobs or started any contests.</div>
  <? endif ?>
  <div class="no-activity-message no-contests hidden"><?=$user->_html->user_name?> has not started any contests.</div>
  <div class="no-activity-message no-design-contests hidden"><?=$user->_html->user_name?> has not started any design contests.</div>
  <div class="no-activity-message no-idea-contests hidden"><?=$user->_html->user_name?> has not started any idea contests.</div>
  <div class="no-activity-message no-open-contests hidden"><?=$user->_html->user_name?> has no open contests.</div>
  <div class="no-activity-message no-closed-contests hidden"><?=$user->_html->user_name?> has no closed contests.</div>
  <div class="no-activity-message no-jobs hidden"><?=$user->_html->user_name?> has not posted any jobs.</div>
  <div class="no-activity-message no-open-jobs hidden"><?=$user->_html->user_name?> has no open job postings.</div>
  <div class="no-activity-message no-closed-jobs hidden"><?=$user->_html->user_name?> has no closed job postings.</div>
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
        $url = "/designtourney/project/"._htmltransform($activity->name)."/entries/".$activity->id;
        break;
      case category::$_TYPES['idea_contest']:
        $class = 'idea';
        $contest_type = 'Idea Contest';
        if( $activity->status == project::$_STATUS['Open'] )
            $status = 'Open';
        else
          $status = 'Closed';
        $url = "/idea-contests/project/"._htmltransform($activity->name)."/entries/".$activity->id;
        break;
    }
    ?>
    <div class="<?=$class?>-activity activity-instance span-14 append-bottom" status="<?=$status?>" activity-type="<?=$class?>" id="<?= $counter ?>">
      
        <hr class="span-15 activity-separator"/>

      <div class="instance-info span-8">
        <div class="instance-title"><a href="<?=$url?>"><?= _htmltransform($activity->name) ?></a></div>
        <div class="instance-status <?=$status?> append-bottom"><?=$status.' '.$contest_type?></div>
        <div class="instance-type span-7 last"><strong>Type: </strong><?= $activity->type ?></div>
        <div class="instance-budget span-7 last"><strong>Budget: </strong><?= money($activity->budget) ?></div>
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
          <div class="feedback append-bottom"><? if($score>0) echo (_htmltransform($rating->body)) ? _htmltransform($rating->body): 'No comment has been given' ?></div>
        <? endif ?>
      <? endforeach ?>
      </div>
    </div>
    <? $counter++ ?>
  <? endforeach ?>
  </div>
</div>