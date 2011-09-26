<div id="header-yellow">
  <div class="container">
    <h1><?= $page_title ?></h1>
    <div id="sub-tabs">
      <ul>
        <li class="<?= ($page=='overview')? 'current':'' ?>"><a href="<?= HTW.'employer-profile/'.$user->_html->user_name.'/overview' ?>">Overview</a></li>
      </ul>
    </div>
    
    <? // Toggle button if Employer is on his/her own profile ?>
    <? if( $edit and $this->auth_user->isClient() ): ?>
      <div class="toggleBtn">
        <? if( $this->auth_user->hasRole(htw_user::$_USER_TYPES['Provider']) ): ?>
          <a href="<?= HTW.'users/setType/Provider/' ?>">
            <img class="normal" src="<?= HTW.'application/images/toggle-freelancer-employer.png' ?>" style="vertical-align: middle" />
            <img class="invert hide" src="<?= HTW.'application/images/toggle-freelancer-employer-black.png' ?>" style="vertical-align: middle" />
            Switch to Contractor view
          </a>
        <? else: ?>
          <a href="<?= HTW.'users/setType/Provider/' ?>">
            <img class="normal" src="<?= HTW.'application/images/toggle-freelancer-employer.png' ?>" style="vertical-align: middle" />
            <img class="invert hide" src="<?= HTW.'application/images/toggle-freelancer-employer-black.png' ?>" style="vertical-align: middle" />
            Activate your Contractor account
          </a>
        <? endif ?>
      </div>
    <? endif ?>
  </div>
</div>
<div id="content" class="container">
  <div class="white-background span-24 prepend-top last">
    <? // TOP SECTION ?>
    <div id="profileTop" class="span-24 append-bottom">
      <? if( $edit ): ?>
      <div class="infoEdit append-bottom align-right">
        <a href="<?= site_url('users/contactInformation') ?>" class="action" id="edit-categories">
          <img src="<?= site_url('application/images/icon/CTA-edit-icon.png') ?>" />&nbsp;edit your personal information
        </a>
        <a href="<?= site_url('users/changePassword') ?>" class="action">
          <img src="<?= site_url('application/images/icon/CTA-edit-icon.png') ?>" />&nbsp;change your password
        </a>
      </div>
      <? endif; ?>
    
      <div class="span-3">
        <div class="span-3 approval-profile-box" id="profile-edit">
          <? if( $edit ): ?>
            <a href="<?= site_url('users/changeAvatar') ?>" id="edit-avatar">
          <? endif ?>
          <img src="<?= $user->avatar() ?>" alt="<?= $user->_html->displayName() ?>" />
          <? $badge = $user->htwApproved(); ?>
          <? if ($badge): ?>
            <img src="<?= $badge->url(); ?>" class="approval_badge"/>
            <span class="approval_badge_tooltip"><?= $badge->_html->description ?></span>
          <? endif ?>
          <? if( $edit ): ?>
            </a>
          <? endif ?>
        </div>
        <? if( $edit ): ?>
          <a href="<?= site_url('users/changeAvatar') ?>" id="edit-avatar">[change avatar]</a>
        <? endif ?>
      </div>
      <div class="span-21">
        <div class="span-15 profileNameTitle">
          <span class="profileName"><?= $user->_html->displayName() ?></span>
          <? if( $edit ): ?>
            <? if( $user->show_name ): ?>
              <a href="<?= site_url('users/toggleName') ?>" class="help" title="Hide your full name from search results, email notifications, profiles etc.">[hide legal name]</a>
            <? else: ?>
              <a href="<?= site_url('users/toggleName') ?>" class="help" title="Show your full name in search results, email notifications, profiles etc.">[show legal name]</a>
            <? endif ?>
          <? endif ?>
        </div>
        <div class="span-6 profileLocation last align-right">
          <? if(!isNull($user->address()->country()->name)): ?>
          <strong>Location:</strong>&nbsp;
          <?= $user->address()->country()->_html->name ?>
          <img class="flag" src="<?= site_url('application/images/flags/'.$user->address()->country()->_html->flag()) ?>" alt="flag of <?= $user->address()->country()->_html->name ?>" title="<?= $user->address()->country()->_html->name ?>" />
          <? endif ?>
        </div>
      </div>
    </div>
    
    <? // LEFT SECTION ?>
    <div class="span-7 container last">
    <div class="span-7 profileLeft">
      <? // Relationship Display ?>
      <? if ($user->hasRelationship('client')):?>
        <? $relationship = $user->relationship('client'); ?>
        <div class="span-7">
          <div class="relationship span-6 last append-bottom">
            <div class="provider-relationship-header provider-relationship-vertical">Your relationship with <?= $user->_html->displayName() ?>:</div>        <div class="provider-relationship-content provider-relationship-vertical">
              <div class="provider-relationship-counter"><?= count( $relationship['previously_contracted'] ) ?></div>
              <img class="provider-relationship-arrow" src="<?= site_url('application/images/arrow-black-right.png') ?>" />
              Previously Contracted
              <? if (count( $relationship['previously_contracted'] )>0): ?>
                <div class="provider-content-tooltip">
                  <ul class="provider-content-list container provider-tooltip-vertical">
                    <? for ($i=0; $i < min(5, sizeof($relationship['previously_contracted'])); $i++): ?>
                      <li>
                      <a href="<?= site_url('freelance/assignments/view/'.$relationship['previously_contracted'][$i]->assignment_id) ?>">
                        <? if ( strlen(_htmltransform($relationship['previously_contracted'][$i]->title)) > 13 ): ?>
                           <?= substr(_htmltransform($relationship['previously_contracted'][$i]->title) , 0, 13)."..." ?>
                        <? else: ?>
                          <?= _htmltransform($relationship['previously_contracted'][$i]->title); ?>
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
                        <? if ( strlen(_htmltransform($relationship['currently_contracted'][$i]->title)) > 13 ): ?>
                          <?= substr(_htmltransform($relationship['currently_contracted'][$i]->title) , 0, 13)."..." ?> 
                        <? else: ?>
                          <?= _htmltransform($relationship['currently_contracted'][$i]->title); ?>                    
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
                      <a href="<?= site_url('freelance/jobs/view/'.$relationship['invited'][$i]->job_id).'/invited/' ?>">
                        <? if ( strlen(_htmltransform($relationship['invited'][$i]->title)) > 13 ): ?>
                          <?= substr(_htmltransform($relationship['invited'][$i]->title) , 0, 13)."..." ?>
                        <? else: ?>
                          <?= _htmltransform($relationship['invited'][$i]->title); ?>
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
    
      <div id="profileLeft" class="span-7 container last">
        <div id="feedbackSummary" class="span-7 append-bottom">
          <div class="span-7 last header-lg">Feedback</div>
          <? $clientRatings = rating::clientRatings($user) ?>
          <? foreach( $clientRatings as $clientRating ):?>
            <div class="span-3 last"><?=_htmltransform($clientRating->name)?></div>
            <div class="span-4"><?= starRating(round($clientRating->value)) ?></div>
            <? endforeach ?>
          </div>
        <div id="activitySummary" class="span-7 append-bottom">
          <div class="span-4 last">Member Since</div>
          <div class="span-3 last"><?= dateShort($user->registration_date) ?></div>
          <div class="span-4 last">Last Worked</div>
          <div class="span-3 last"><?= dateShort($user->last_active) ?></div>
          <div class="span-4 last">Contest(s) Held</div>
          <div class="span-3 last"><?= $dt_user->numberOfTourneysStarted() ?></div>
          <div class="span-4 last">Spent</div>
          <div class="span-3 last"><?= money($dt_user->totalSpent()) ?></div>
          <div class="span-4 last">Current Contracts</div>
          <div class="span-3 last"><?= $fr_user->numberOfJobs('hired') ?></div>
          <div class="span-4 last">Total Contracts</div>
          <div class="span-3 last"><?= $fr_user->numberOfJobs('hired') + $fr_user->numberOfJobs('ended') ?></div>
          <div class="span-4 last">Total Contractors</div>
          <div class="span-3 last"><?= $fr_user->numberOfAssignments() ?></div>
          <div class="span-4 last">Total Hours</div>
          <div class="span-3 last"><?= 0 ?></div>
        </div>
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
        <? $status = 'Open'; ?>
        <? switch($activity->activity_type)
        {
          case 'job':
            $jobObject->read($activity->project_id);
            $activityObject = $jobObject;
            $activityObject->activity_type = 'job';
            $assignmentObject->read($activity->source_id);
            $ratings = rating::feedback($user, $assignmentObject, $activity->activity_type);

            $class = 'job';
            $contest_type = 'Freelance Job';
            if( isset($assignmentObject->reason_id) )
              $status = "Closed";
            else if( !isset($activity->source_id) or $activityObject->status == candidate::$_STATUS['hired'] or $activityObject->status == candidate::$_STATUS['pending'] )
              $status = 'Open';
              
            if ($activityObject->type == 'f' )
              $activityObject->type = 'Fixed Budget';
            else
              $activityObject->type = 'Hourly Wage';
            $url = "/freelance/jobs/view/".$activityObject->id;
            $activityName = $activityObject->_html->title;

            $assignmentObject->clear();
          break;

          case 'contest':
            $projectObject->read($activity->project_id);
            $activityObject = $projectObject;
            $activityObject->type = $activityObject->projectType()->name;
            $activityObject->budget = $activityObject->combinedPrizeAmounts();
            $ratings = rating::feedback($user, $activityObject, $activity->activity_type);
            
            if( $activityObject->status == project::$_STATUS['Open'] )
              $status = 'Open';
            else
              $status = 'Closed';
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
        <div class="<?=$class?>-activity activity-instance span-15 append-bottom" status="<?=$status?>" activity-type="<?=$class?>" id="<?= str_pad($counter, 3, '0', STR_PAD_LEFT) ?>">
            <hr class="span-16 activity-separator"/>
          <div class="instance-info span-8">
            <div class="instance-title"><a href="<?=$url?>"><?= $activityName ?></a></div>
            <div class="instance-status <?=$status?> append-bottom"><?=$status.' '.$contest_type?></div>
            <div class="instance-type span-7 last"><strong>Type: </strong><?= $activityObject->type ?></div>
            <div class="instance-budget span-7 last"><strong>Budget: </strong><?= money($activityObject->budget) ?></div>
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
</div>
