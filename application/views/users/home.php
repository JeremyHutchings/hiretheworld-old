<div id="confirm-email-box" class="hidden">
  <p>We have already sent you a confirmation email to <strong><?= $this->auth_user->_html->email_address ?></strong>.</p>
  <p>If you haven't received it:</p>
  <ol>
    <li>Please wait a few minutes, emails can take some time to arrive.</li>
    <li>Check your Spam folders. If you find it there, make sure to add us to your address book so we don't get flagged again.</li>
    <li>If the above email address is incorrect, type the correct one in the box below.</li>
  </ol>
  <?= form_open(site_url('users/updateEmail'), array('id'=>'email-form'), array('user_id'=>$this->auth_user->id)) ?>
    <?= form_label('Email', 'email_address') ?>
    <?= form_input('email_address', $this->auth_user->email_address, 'class="required email" id="email_address"') ?>
    <a href="#" class="action" id="submit-form">Resend</a>
  <?= form_close() ?>
</div>

<? $participated = $this->dt_user->numberOfTourneysStarted() > 0 || $this->fr_user->numberOfJobs() > 0 ?>
<? $finished_part_1 = $this->auth_user->hasCompleted('registration') ?>
<? $finished_part_2 = $this->auth_user->minProfileCompleteness() ?>

<div id="dashboard" class="container prepend-top">
  <div class="span-5">
    <? $this->load->view('includes/sidebar', $sidebar); ?>
  </div>
  <div class="span-14">  
    <? if ( $this->auth_user->isProvider() and !( $participated or ( $finished_part_1 and $finished_part_2 ) ) ): // FREELANCER AFTER-REGISTRATION DASHBOARD ?>
      <div class="span-14">
        <div class="portalBlock span-14">
          <div class="portalHeader">
            <h3>Create your account!</h3>
          </div>
          <div class="portalContent">
            <p class="span-13">Complete Steps 1 and 2 to compete in HiretheWorld contests. Complete Step 3 to earn money on an hourly or contract basis.</p>
            <div class="span-13 part">
              <ul class="checklist">
                <li class="<?= $this->auth_user->hasCompleted('contact') ? 'done' : 'new' ?>">
                  <a href="<?= site_url('users/contact-information/home') ?>">Step 1: Fill out your personal information.</a>
                </li>
                <li class="<?= $this->auth_user->confirmed ? 'done' : 'new' ?>">
                  <a href="#" id="confirm-email">Step 2: Confirm your email address.</a>
                </li>
              </ul>
              <a href="<?= site_url('browse/Design-Contests:(DESIGN)') ?>" class="action <?= $finished_part_1 ? '' : 'disabled' ?>">Compete in Contests</a>
            </div>
            <hr class="span-13" />
            <div class="span-13 part">
              <ul class="checklist">
                <li class="<?= $this->auth_user->minProfileCompleteness() ? 'done' : 'new' ?>">
                  <a href="<?= site_url('freelancer-profile/'.$this->auth_user->user_name) ?>">Step 3: Create an attractive profile to work with the best employers.</a>
                </li>
              </ul>
              <div class="span-6 prepend-1">
                <div class="completeness-bar thin">
                  <div class="completeness-progress thin" style="width: <?= $this->auth_user->profileCompleteness() * 100 ?>%"></div>
                </div>
                <div class="small">
                  Your current profile completeness is <?= $this->auth_user->profileCompleteness() * 100 ?>%<br />
                  Minimum 75% is required.
                </div>
              </div>
              <a href="<?= site_url('freelance/jobs/browse-by-category') ?>" class="action <?= $finished_part_2 ? '' : 'disabled' ?>">Find Work</a>
            </div>
            <hr class="span-13" />
          </div>
        </div>
      </div>
    <? endif ?>
  

    <? /****************** Widget *****************/ ?>
    <? if ( count($cl_contests) > 0 or count($cl_jobs) > 0 or ($this->auth_user->hasRole('client') and count($pr_contests) == 0 and count($pr_jobs) == 0 ) ): ?>
    
    <? // CLIENT - CONTESTS ?>
    <div class="widget">
      <div class="widget-header">
        <img class = "type" src="<?= site_url('application/images/widget/dashboard-widgets-contests.png')?>" />
        <h4>Contests I Am Managing</h4>
        <span class = "status">
          (<?= $dt_user->numberOfContests('client', 'Open') ?> Open
          <div class="divide">&nbsp;</div>
          <?= $dt_user->numberOfContests('client', 'Wrap Up')  ?> Wrap Up
          <div class="divide">&nbsp;</div>
          <?= $dt_user->numberOfContests('client', 'Complete')  ?> Closed)
        </span>
        <div class ="down-arrow"></div>
      </div>
  
      <? if( count($cl_contests) > 0 ): ?>
      <div class = "widget-dropdown">
        <table width = '100%'>
          <tr>
            <th class = "grey" width = '35%'>Title</th>
            <th><span class = "icon-entries-small grey">entries</span></th>
            <th><span class = "icon-comments-small grey">comments</span></th>
            <th colspan = '2'><span class = "icon-time-small grey time-icon">time remaining/date ended</span></th>
          </tr>
          <tr><th colspan = '5'><hr></th></tr>
  
          <? foreach($cl_contests as $contest): $contest = $contestObject->load($contest) ?>
          <tr>
          <? 
            $timeRemaining = $contest->remainingTime();
            if( $contest->status('Draft') )
              if( $contest->isType('dt_project') )
                $link = site_url('designtourney/projects/new/'.$this->$contest->id);
              else
                $link = site_url( contest_uri( $contest ) . 'projects/create/'.$contest->project_type_id.'/'.$contest->budget_type_id.'/'.$contest->id );
          
            elseif( ($contest->status('Wrap Up') and $contest->winnersSelected()) or $contest->status('Complete') )
              $link = site_url( contest_uri( $contest ) . 'projects/wrap-up/'.$contest->id );
          
            elseif( $contest->status('Wrap Up') )
              $link = site_url( contest_uri( $contest ) . 'entries/rate/'.$contest->id );
          
            else
              $link = site_url( contest_uri( $contest ) . 'project/'.url_title($contest->name).'/entries/'.$contest->id );
            ?>
            
            <td>
              <? $short_name = $contest->_html->name ?>
              <? if (strlen($short_name) > 25): ?>
                <? $short_name = substr($short_name, 0, 25) . '...' ?>
              <? endif ?>
              <a class = "bluelink" href="<?= $link ?>"><?= $short_name ?></a>
            </td>          
            <td><a class = "bluetext number" href = "<?= site_url( contest_uri( $contest ) . 'project/'.url_title($contest->name).'/entries/'.$contest->id) ?>"><?= $contest->numberOfEntries() ?></a></td>
            <td><a class = "bluetext number" href = "<?= $link ?>"><?= $contest->commentsCount() ?></a></td>
            <? if ( $contest->status('Open') ): ?>
              <td class = "time"> <?= $timeRemaining ?>
              <? if ($contest->numberOfEntries() > 0): ?>
                <br /><a class="action yellow tiny" href="<?= site_url(contest_uri($contest).'entries/rate/'.$contest->id) ?>">rate your entries!</a>
              <? endif ?>
              </td>              
              <td class = "status-icon"><span class = "icon-status-green icon-left status">Open</span></td>
            <? elseif ($contest->status('Wrap Up')): ?> 
              <td class = "time"> <?= $timeRemaining ?> 
                <? if (!$contest->winnersSelected() and $contest->numberOfEntries() > 0): ?>
                  <br /><a class = "action yellow tiny" href = "<?= site_url(contest_uri($contest).'entries/rate/'.$contest->id) ?>" >pick a winner!</a>
                <? elseif( $contest->winnersSelected() and !$this->auth_user->rated($contest) and $contest->requiresRating() ): ?>
                  <br /><a class="action yellow tiny" href="<?= site_url(contest_uri($contest).'projects/wrap-up/'.$contest->id) ?>">provide feedback</a>
                <? endif ?>
              </td>
              <td class = "status-icon"><span class = "icon-status-yellow icon-left status">Wrap-up</span></td>
            <? elseif ($contest->status('Complete')): ?>
              <td class = "time"> <?= dateShort($contest->end_date()) ?></td>
              <td class = "status-icon"><span class = "icon-status-red icon-left status">Closed</span></td>
            <? endif ?>
          </tr>
          <? endforeach ?>
          <tr><th colspan = '5'><hr></th></tr>
        </table>
      </div>
      <? endif ?>
      
      <div class = "foot">
        <div class = "bluetext"><a href = "<?= site_url('designtourney/projects/mine/client') ?>" class = "bluelink">View All </a></div>
        <div class="divide">&nbsp;</div>
        <div class = "bluetext"><a class = "bluelink" href="<?= site_url('designtourney/projects/new/') ?>" class="action last">Start a New Contest</a></div>
      </div>
    </div>
        
    <p />
  
    <? // CLIENT - JOBS ?>
    <div class="widget">
      <div class="widget-header">
        <img class = "type" src="<?= site_url('application/images/widget/dashboard-widgets-jobs.png')?>" />
        <h4>Jobs I Am Managing </h4>
        <span class = "status">
          (<?= $fr_user->numberOfJobs('all', true); ?> Posted
          <div class="divide">&nbsp;</div>
          <?= $fr_user->numberOfJobs('active', true); ?> In Progress
          <div class="divide">&nbsp;</div>
          <?= $fr_user->numberOfJobs('archive', true); ?> Archive)
        </span>
        <div class ="down-arrow"></div>
      </div>
  
      <? if( count($cl_jobs) > 0 ): ?>
      <div class = "widget-dropdown">
        <table width = '100%'>
          <tr>
            
            <th class = "grey" width = '35%'>Title</th>
            <th class = "applicants"><span class = "icon-entries-small grey">applicants</span></th>
            <th colspan = '2' ><span class = "icon-time-small grey">status</span></th>
          </tr>
          <tr><th colspan = '4'><hr></th></tr>
          <? foreach ( $cl_jobs as $job ): $job = $jobObject->load($job) ?>
            <tr>
              <? $link = site_url('freelance/jobs/'.$job->id); ?>
              <td>
                <? $short_name = $job->_html->title ?>
                  <? if (strlen($short_name) > 25): ?>
                    <? $short_name = substr($short_name, 0, 25) . '...' ?>
                  <? endif ?>
                <a class = "bluelink" href=" <?= $link ?>" title="View Job Summary"><?= $short_name ?></a><br />
              </td>
              <td><a class = "bluetext number" href = "<?= $link ?>"><?= $job->numberOfCandidates() ?></span></td>
              <td class = "job-status"><span><?= $job->status() ?></span></td>
              <td><span class = "<?= $job->getStatusIcon() ?> icon-left status status-icon"><?= $job->status('posting') ?></span></td>
            </tr>
          <? endforeach ?>
          <tr><th colspan = '4'><hr></th></tr>
        </table>
      </div>
      <? endif ?>
  
      <div class = "foot">
        <div class = "bluetext"><a href="<?= site_url('freelance/jobs/all') ?>" class = "bluelink">View All </a></div>
        <div class="divide">&nbsp;</div>
        <div class = "bluetext"><a href = "<?= site_url('freelance/jobs/create/') ?>" class = "bluelink"> Post a New Job</a></div>
      </div>
    </div>
    <? endif ?>
    <p />      
  
    <? if( count($pr_contests) > 0 or count($pr_jobs) > 0 or ($this->auth_user->hasRole('provider') and count($cl_contests) == 0 and count($cl_jobs) == 0) ): ?>
    
    <? // PROVIDER - CONTESTS ?>
    <div class="widget">  
      <div class="widget-header">
        <img class = "type" src="<?= site_url('application/images/widget/dashboard-widgets-contests.png')?>" />
        <h4>Contests Entries</h4>
        <span class = "status">
          (<?= $dt_user->numberOfContests('provider', 'Open') ?> Open 
          <div class="divide">&nbsp;</div>
          <?= $dt_user->numberOfContests('provider', 'Wrap Up') ?>  Wrap Up
          <div class="divide">&nbsp;</div>
          <?= $dt_user->numberOfContests('provider', 'Complete') ?>  Closed)
        </span>
        <div class ="down-arrow"></div>
      </div>

      <? if( count($pr_contests) > 0 ): ?>
      <div class = "widget-dropdown">
        <table width = '100%'>
          <tr>
            <th class = "grey" width = '35%'>Title</th>
            <th><span class = "icon-entries-small grey">entries</span></th>
            <th><span class = "icon-comments-small grey">comments</span></th>
            <th colspan = '2'><span class = "icon-time-small grey time-icon">time remaining/date ended</span></th>
          </tr>
          <tr><th colspan = '5'><hr></th></tr>
          
          <? foreach($pr_contests as $contest): $contest = $contestObject->load($contest) ?>
            <? 
              $timeRemaining = $contest->remainingTime();
              if( $contest->status('Draft') )
                if( $contest->isType('dt_project') )
                  $link = site_url('designtourney/projects/new/'.$this->$contest->id);
                else
                  $link = site_url( contest_uri( $contest ) . 'projects/create/'.$contest->project_type_id.'/'.$contest->budget_type_id.'/'.$contest->id );
            
              elseif( ($contest->status('Wrap Up') and $contest->winnersSelected()) or $contest->status('Complete') )
                $link = site_url( contest_uri( $contest ) . 'projects/wrap-up/'.$contest->id );
              else
                $link = site_url( contest_uri( $contest ) . 'project/'.url_title($contest->name).'/entries/'.$contest->id );
            ?>
          <tr>
            
            <td>
              <? $short_name = $contest->_html->name ?>
              <? if (strlen($short_name) > 25): ?>
                <? $short_name = substr($short_name, 0, 25) . '...' ?>
              <? endif ?>
              <a class = "bluelink" href="<?= $link ?>"><?= $short_name ?></a>
            </td>
            <td><a class = "bluetext number" href = " <?= site_url( contest_uri( $contest ) . 'project/'.url_title($contest->name).'/entries/'.$contest->id ) ?> "><?= $contest->numberOfEntries() ?></span></td>
            <td><a class = "bluetext number" href = " <?= $link ?> "><?= $contest->commentsCount() ?></span></td>
            <? if ( $contest->status('Open') ): ?>
              <td class = "time"><?= $timeRemaining ?></td>
              <td class = " status-icon"><span class = "icon-status-green icon-left status">Open</span></td>
            <? elseif ($contest->status('Wrap Up')): ?> 
              <td class = "time"> <?= $timeRemaining ?> 
              <? if ($dt_user->wins($contest) ):  ?>
              
                <? if(!$contest->fileUploaded()) :?>
                  <br /><a class="action yellow tiny" href="<?= site_url(contest_uri($contest).'projects/wrap-up/'.$contest->id) ?>">
                    <?= $contest->getContestType() == category::$_TYPES['dt_project'] ? "upload files!" : "click here!" ?>
                  </a>
                <? elseif(!$this->auth_user->rated($contest) and $contest->requiresRating()) : ?>
                  <br /><a class="action yellow tiny" href="<?= site_url(contest_uri($contest).'projects/wrap-up/'.$contest->id) ?>">
                    <?= $contest->getContestType() == category::$_TYPES['dt_project'] ? "provide feedback!" : "click here!" ?>
                  </a>
                <? elseif(!$this->auth_user->rated($contest)): ?>
                  <? if($contest->getContestType() == category::$_TYPES['dt_project']) :?>
                    <? //show something ?>
                    </a>
                  <? else: ?>
                    <br /><a class="action yellow tiny" href="<?= site_url(contest_uri($contest).'projects/wrap-up/'.$contest->id) ?>">
                      click here!
                    </a>
                  <? endif ?>
                <? endif ?>
              <? endif ?>
              </td>
              <td><span class = "icon-status-yellow icon-left status">Wrap-up</span></td>
            <? elseif ($contest->status('Complete')): ?>
              <td class = "time"> <?= dateShort($contest->end_date()) ?></td>
              <td><span class = "icon-status-red icon-left status">Closed</span></td>
            <? endif ?>
            </tr>
          <? endforeach ?>
        
          <tr><th colspan = '5'><hr></th></tr>
        </table>
      </div>
      <? endif ?>

      <div class = "foot">
        <div class = "bluetext"><a href = "<?= site_url('designtourney/projects/mine/provider') ?>" class = "bluelink">View All </a></div>
        <div class="divide">&nbsp;</div>
        <div class = "bluetext"><a class = "bluelink" href="<?= site_url('browse/OPEN/') ?>" class="action last">Browse Jobs &#38; Contests</a></div>
      </div>
    </div>
    
    <p />
    
    <? // PROVIDER - JOB APPLICATIONS ?>
    <div class="widget">
      <div class="widget-header">
        <img class = "type" src="<?= site_url('application/images/widget/dashboard-widgets-jobs.png')?>" />
        <h4>My Work</h4>
        <span class = "status">
          (@TODO Open 
          <div class="divide">&nbsp;</div>
          @TODO Closed)
        </span>
        <div class ="down-arrow"></div>
      </div>

      <? if( count($applications) > 0 ): ?>
      <div class = "widget-dropdown">
        <table width = '100%'>
          <tr>
            <th class = "grey" width = '35%'>Title</th>
            <th class = "applicants"><span class = "icon-entries-small grey">applicants</span></th>
            <th colspan = '2' ><span class = "icon-time-small grey">status</span></th>
          </tr>
          <tr><th colspan = '4'><hr></th></tr>
          <? 
            $applicationsDisplay = array();
            $applicationsDisplay = $applicationsHired = $this->fr_user->recentApplications('hired');
            foreach ($applicationsDisplay as $i)
            {
              $applicationsDisplay[$i] = 'hired';
            }
            $numberOfHired = $this->fr_user->numberOfApplications('hired');
          
            if ($numberOfHired < 5)
            {
              $numberOfOpen = $this->fr_user->numberOfApplications('open');
              $applicationsOpen = $this->fr_user->recentApplications('open');
              foreach ($applicationsOpen as $i)
              {
                $applicationsOpen[$i] = 'open';
              }
              $applicationsDisplay = array_merge($applicationsDisplay, array_slice($applicationsOpen, 0, (5 - $numberOfHired)));
              if ($temp = $numberOfHired + $numberOfOpen < 5)
              { 
                $applicationsArchive = $this->fr_user->recentApplications('archive');
                foreach ($applicationsArchive as $i)
                {
                  $applicationsDisplay[$i] = 'Archive';
                }
                $applicationsDisplay = array_merge($applicationsDisplay, array_slice($applicationsArchive, 0, (5 - $temp)));
              }
            }
          ?>
            <? foreach ( $applicationsDisplay as $application ): $application = $applicationObject->load($application) ?>
            <? $job = $application->job(); ?>
            <tr>
              <? $link = site_url('freelance/jobs/view/'.$job->id); ?>
              <td>
                <? $short_name = $job->_html->title ?>
                  <? if (strlen($short_name) > 25): ?>
                    <? $short_name = substr($short_name, 0, 25) . '...' ?>
                  <? endif ?>
                <a class = "bluelink" href="<?= $link ?>" title="View Job Summary"><?= $short_name ?></a><br />
              </td>
              <td><a class = "bluetext number" href = " <?= $link ?> "><?= $job->numberOfCandidates() ?></span></td>
              <td class = "job-status"><span><?= $job->status() ?></span></td>
              <td><span class = "<?= $job->getStatusIcon() ?> icon-left status status-icon"><?= $job->status('posting') ?></span></td>
            </tr>
            <? endforeach ?>
          <tr><th colspan = '4'><hr></th></tr>
        </table>
      </div>
      <? endif ?>
      
      <div class = "foot">
        <div class = "bluetext"><a href="<?= site_url('freelance/applications/') ?>" class = "bluelink">View All </a></div>
        <div class="divide">&nbsp;</div>
        <div class = "bluetext"><a href = "<?= site_url('browse/OPEN/') ?>" class = "bluelink">Browse Jobs &#38; Contests</a></div>
      </div>
    </div>
    <? endif ?>
        
    <div class="span-5 last">
      <? if ( $this->auth_user->isProvider() and $this->auth_user->profileCompleteness() < 1 ): ?>
        <div class="append-bottom">
          Profile Completeness:
          <strong><?= $this->auth_user->profileCompleteness() * 100 ?>%</strong>
          <div class="completeness-bar">
            <div class="completeness-progress" style="width: <?= $this->auth_user->profileCompleteness() * 100 ?>%"></div>
          </div>
          <a href="<?= site_url('freelancer-profile/'.$this->auth_user->_html->user_name) ?>">Complete your profile</a>
          to improve your chances of getting an interview.
        </div>
      <? endif ?>
    </div>
  </div>
</div>
