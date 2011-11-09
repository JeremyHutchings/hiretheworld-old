
<? $dt_user = $this->auth_user->childModel('dt_user'); ?>
<? $fr_user = $this->auth_user->childModel('fr_user'); ?>
<? $dashboard_placeholder = false; ?>

<? $dashboard_placeholder = 0 ?>

<div id="dashboard" class="container prepend-top">
  <div class="span-5">
    <? $this->load->view('includes/sidebar', $sidebar); ?>
  </div>
  <div class="span-14">  
  
  <? /****************** Notifictaions *****************/ ?>
  <? // Should decide what to do with this widget ?>
  <? if( false /*count($notifications) > 0*/ ): ?>
    <div class="widget span-14">
      <div class="widget-header">
      <img class="type" src="<?= site_url('application/images/navigation/navigation-notifications-active.png') ?>" alt="Notifications" />
      <h4>Latest Notifications</h4>
      
      <? if( count($notifications) > 0 ): ?>
        <span class="down-arrow"></span>
      <? endif ?>
      </div>
      <? if( count($notifications) > 0 ): ?>
        <div class="widget-dropdown">
          <table class = "notification">
          <thead>
            <tr>
              <th colspan='2' class="span-12">Message</th>
              <th class = "span-3"><span class = "icon-time-small">time</span></th>
            </tr>
            <tr><th colspan='3'><hr /></th></tr>
          </thead>
          <tfoot>
            <tr><th colspan='3'><hr /></th></tr>
          </tfoot>
            
          <? foreach ( $notifications as $notification ): ?>
            <tr>
              <td class="<?= $notification->read ? '' : 'bold' ?>">
                <a href="<?= site_url('notifications/delete/'.$notification->id.'/home') ?>" title="Delete Notification" class="icon-delete delete"></a>
              </td>
              <td>
                <a href="<?= site_url('notification/'.$notification->id) ?>" title="view notification" class="notification bold"><?= _htmltransform($notification->body) ?></a>
              </td> 
              <td>
                <?= dateShort( $notification->date ) ?>
              </td>
            </tr>
          <? endforeach ?>
          </table>
         </div>
         <div class="foot">
          <span class="bluetext"><a href="<?= site_url('notifications') ?>" class="bluelink">All Notifications</a></span>
        </div>
      <? else: ?>
        <p class = "plain-text">You have no notifications</p>
      <? endif ?>
    </div>
    <? endif ?>

    <? /****************** Widget *****************/ ?>
    <? if ( count($cl_contests) > 0 or count($cl_jobs) > 0 or $this->auth_user->hasRole('client') ): ?>
    
    <? // CLIENT - CONTESTS ?>
    <div class="widget">
      <div class="widget-header">
        <img class="type" src="<?= site_url('application/images/widget/dashboard-widgets-contests.png')?>" alt="" />
        <h4>Contests I Am Managing
        <span class="status">
          ( <?= $dt_user->numberOfContests('client', 'Open') ?> Open
          <span class="divide"></span>
          <?= $dt_user->numberOfContests('client', 'Wrap Up') ?> Wrap Up
          <span class="divide"></span>
          <?= $dt_user->numberOfContests('client', 'Complete') ?> Closed )
        </span>
        </h4>
        <? if( count($cl_contests) > 0 ): ?>
          <span class="down-arrow"></span>
        <? endif ?>
      </div>
  
      <? if( count($cl_contests) > 0 ): ?>
      <div class="widget-dropdown">
        <table>
          <thead>
          <tr>
            <th class="title">Title</th>
            <th class="entries"><span class="icon-entries-small">entries</span></th>
            <th class="applicants"><span class="icon-comments-small">comments</span></th>
            <th class="time"><span class="icon-time-small">time remaining</span></th>
            <th class="status-icon"></th>
          </tr>
            <tr><th colspan='5'><hr /></th></tr>
          </thead>
          <tfoot>
            <tr><th colspan='5'><hr /></th></tr>
          </tfoot>
          <tbody>
          <? $counter = 0; ?>
          <? foreach($cl_contests as $contest): $contest = $contestObject->load($contest) ?>
          <? $counter++ ?>
          <? if($counter == count($cl_contests)): ?>
          <tr class="last-child">
          <? else: ?>
          <tr>
          <? endif ?>
          <? 
            $timeRemaining = $contest->remainingTime();
            if( $contest->status('Draft') )
              if( $contest->isType('dt_project') )
                $link = site_url('designtourney/projects/new/'.$contest->id);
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
              <a class="bluelink" href="<?= $link ?>" title = "<?= $contest->_html->name ?>"><?= $short_name ?></a>
            </td>          
            <td><a class="bluetext number" href = "<?= site_url( contest_uri( $contest ) . 'project/'.url_title($contest->name).'/entries/'.$contest->id) ?>"><?= $contest->numberOfEntries() ?></a></td>
            <td><a class="bluetext number" href = "<?= $link ?>"><?= $contest->commentsCount() ?></a></td>

            <? if ( $contest->status('Open') ): ?>
              <td> <?= $timeRemaining ?>
              <? if ($contest->entriesSinceLastRated() > 0): ?>
                  <br /><a class="action yellow tiny" href="<?= site_url(contest_uri($contest).'entries/rate/'.$contest->id) ?>">rate your entries!</a>
              <? endif ?>
              </td>              
              
            <? elseif ($contest->status('Wrap Up')): ?> 
              <td> <?= $timeRemaining ?> 
                <? if (!$contest->winnersSelected() and $contest->numberOfEntries() > 0): ?>
                  <br /><a class="action yellow tiny" href = "<?= site_url(contest_uri($contest).'entries/rate/'.$contest->id) ?>" >pick a winner!</a>
                <? elseif( $contest->winnersSelected() and !$this->auth_user->rated($contest) and $contest->requiresRating() ): ?>
                  <br /><a class="action yellow tiny" href="<?= site_url(contest_uri($contest).'projects/wrap-up/'.$contest->id) ?>">provide feedback</a>
                  <? endif ?>
                </td>
                
            <? elseif ($contest->status('Complete') or $contest->status('Refund')): ?>
                <td> <?= dateShort($contest->end_date()) ?></td>
            <? else :?>
                <td> Not Started </td>    
            <? endif ?>
              <td class="status-icon status"><span class="<?=$contest->getStatusIcon() ?>"><?= $contest->status() ?></span></td>
            </tr>
            <? endforeach ?>
          </tbody>
        </table>
      </div>
      <? endif ?>
      
      <div class="foot">
        <span class="bluetext"><a href="<?= site_url('designtourney/projects/mine/client') ?>" class="bluelink">View All</a></span>
        <span class="divide"></span>
        <span class="bluetext"><a href="<?= site_url('designtourney/projects/new/') ?>" class=" bluelink last">Start a New Contest</a></span>
      </div>
    </div>
  
    <? // CLIENT - JOBS ?>
    <div class="widget">
      <div class="widget-header">
        <img class="type" src="<?= site_url('application/images/widget/dashboard-widgets-jobs.png')?>" alt="" />
        <h4>Jobs I Am Managing 
        <span class="status">
          ( <?= $fr_user->numberOfJobs('draft', true); ?> Draft
          <span class="divide"></span>
          <?= $fr_user->numberOfJobs('active', true); ?> Active 
          <span class="divide"></span>
          <?= $fr_user->numberOfJobs('archive', true); ?> Archive )
        </span>
        </h4>
        <? if( count($cl_jobs) > 0 ): ?>
          <span class="down-arrow"></span>
        <? endif ?>
      </div>
  
      <? if( count($cl_jobs) > 0 ): ?>
      <div class="widget-dropdown">
        <table>
          <thead>
          <tr>
            <th class="title">Title</th>
            <th class="applicants"><span class="icon-entries-small">applicants</span></th>
            <th class="status"><span class="icon-time-small">status</span></th>
            <th class="status-icon">job&nbsp;posting</th>
          </tr>
            <tr><th colspan='4'><hr /></th></tr>
          </thead>
          <tfoot>
            <tr><th colspan='4'><hr /></th></tr>
          </tfoot>
          <tbody>
          <? $counter = 0 ?>
          <? foreach ( $cl_jobs as $job ): $job = $jobObject->load($job) ?>
            <? $counter++ ?>
            <? if($counter == count($cl_jobs) or $job->numberOfAssignments() > 0): ?>
            <tr class="last-child">
            <? else: ?>
            <tr>
            <? endif ?>
              <? $link = site_url('freelance/jobs/'.$job->id); ?>
              <td>
                <? $short_name = $job->_html->title ?>
                  <? if (strlen($short_name) > 25): ?>
                    <? $short_name = substr($short_name, 0, 25) . '...' ?>
                  <? endif ?>
                <a class="bluelink" href=" <?= $link ?>" title = "View Job Summary For <?= $job->_html->title ?>"><?= $short_name ?></a>
              </td>
              <td><a class="bluetext number" href = "<?= $link ?>"><?= $job->numberOfCandidates() ?></span></td>
              <td><span><?= $job->lastActivity() ?></span></td>
              <td><span class="<?= $job->getStatusIcon() ?> icon-left status status-icon"><?= $job->status() ?></span></td>
            </tr>
            <? if( $job->numberOfAssignments() > 0 ): ?>
            <tr>
              <td colspan="4">
              <? foreach( $job->assignments() as $assignment ): ?>
              <?
                $assignment = $assignmentObject->load($assignment);
                $person = $assignment->provider();
                $badge = $person->htwApproved();
              ?>
              <div class="contract">
                <div class="avatar span-1">
                  <a href="<?= site_url('freelance/assignments/view/'.$assignment->id) ?>">
                    <img src="<?= $person->avatar() ?>" class="avatar" alt="" />
                    <? if( $badge ): ?>
                      <img src="<?= $badge->small_url(); ?>"  class = "approval_badge"alt="" />
                      <span class="approval_badge_tooltip"><?= $badge->_html->description ?></span>
                    <? endif ?>
                  </a>
                </div>
                <div class="contract-title span-5 last">
                  <a href="<?= site_url('freelance/assignments/view/'.$assignment->id) ?>" title="Manage Contract">
                    <?= $person->_html->displayName(false) ?>
                    <? if( $assignment->application()->provider_title ): ?>
                      <?= ', '.$assignment->application()->_html->provider_title ?>
                    <? endif ?>
                  </a>
                  <br/>Paid to Date: <?= money($assignment->paidToDate($this->auth_user)) ?>
                </div>
                <div class="span-6 last">
                  <?= $assignment->_html->status() ?><br />
                  <a class="action yellow tiny" href="<?= site_url('freelance/assignments/view/'.$assignment->id).'#message-form' ?>">
                    send message
                  </a>
                  <a class="action yellow tiny" href="<?= site_url('freelance/assignments/view/'.$assignment->id) ?>">
                    manage contract
                  </a>
                </div>
              </div>
              <? endforeach ?>
              </td>
            </tr>
            <? endif ?> 
          <? endforeach ?>
          </tbody>
        </table>
      </div>
      <? endif ?>
  
      <div class="foot">
        <div class="bluetext"><a href="<?= site_url('freelance/jobs/mine/active') ?>" class="bluelink">View All</a></div>
        <span class="divide"></span>
        <div class="bluetext"><a href="<?= site_url('freelance/jobs/create/') ?>" class="bluelink"> Post a New Job</a></div>
      </div>
    </div>
    <? endif ?>
  
    <? if( count($pr_contests) > 0 or count($pr_jobs) > 0 or count($pr_applications) > 0 or $this->auth_user->hasRole('provider') ): ?>
    
    <? // PROVIDER - CONTESTS ?>
    <div class="widget">  
      <div class="widget-header">
        <img class="type" src="<?= site_url('application/images/widget/dashboard-widgets-contests.png')?>" alt="" />
        <h4>Contests I am Competing In
        <span class="status">
          ( <?= $dt_user->numberOfContests('provider', 'Open') ?> Open 
          <span class="divide"></span>
          <?= $dt_user->numberOfContests('provider', 'Wrap Up') ?> Wrap Up
          <span class="divide"></span>
          <?= $dt_user->numberOfContests('provider', 'Complete') ?> Closed )
        </span>
        </h4>
        <? if( count($pr_contests) > 0 ): ?>
          <span class="down-arrow"></span>
        <? endif ?>
      </div>

      <? if( count($pr_contests) > 0 ): ?>
      <div class="widget-dropdown">
        <table>
          <thead>
          <tr>
            <th class="title">Title</th>
            <th class="entries"><span class="icon-entries-small">entries</span></th>
            <th class="applicants"><span class="icon-comments-small">comments</span></th>
            <th class="time"><span class="icon-time-small">time remaining</span></th>
            <th class="status-icon"></th>
          </tr>
            <tr><th colspan='5'><hr /></th></tr>
          </thead>
          <tfoot>
            <tr><th colspan='5'><hr /></th></tr>
          </tfoot>
          <tbody>
          <? $counter = 0 ?>
          <? 
            foreach($pr_contests as $contest): 
            $winnerObject->read($contest->project_winner_id);
            $contest = $contestObject->load($contest) 
          ?>
            <? 
              $contest->initializeProject( $contest->project_type_id, $contest->budget_type_id );
              $timeRemaining = $contest->remainingTime();
              if( $contest->status('Draft') )
                if( $contest->isType('dt_project') )
                  $link = site_url('designtourney/projects/new/'.$this->$contest->id);
                else
                  $link = site_url( contest_uri( $contest ) . 'projects/create/'.$contest->project_type_id.'/'.$contest->budget_type_id.'/'.$contest->id );
            
              elseif( ($contest->status('Wrap Up') and $contest->winnersSelected() and $this->dt_user->mustCompleteWrapUp($contest)) )
                $link = site_url( contest_uri( $contest ) . 'projects/wrap-up/'.$contest->id );
              else
                $link = site_url( contest_uri( $contest ) . 'project/'.url_title($contest->name).'/entries/'.$contest->id );
            ?>
            <? $counter++ ?>
            <? if($counter == count($pr_contests)): ?>
            <tr class="last-child">
            <? else: ?>
            <tr>
            <? endif ?>
            
            <td>
              <? $short_name = $contest->_html->name ?>
              <? if (strlen($short_name) > 25): ?>
                <? $short_name = substr($short_name, 0, 25) . '...' ?>
              <? endif ?>
              <a class="bluelink" href="<?= $link ?>" title = "<?= $contest->_html->name ?>"><?= $short_name ?></a>
            </td>
            <td><a class="bluetext number" href = " <?= site_url( contest_uri( $contest ) . 'project/'.url_title($contest->name).'/entries/'.$contest->id ) ?> "><?= $contest->numberOfEntries() ?></span></td>
            <td><a class="bluetext number" href = " <?= $link ?> "><?= $contest->commentsCount() ?></span></td>
            <? if ( $contest->status('Open') ): ?>
              <td><?= $timeRemaining ?></td>
              <td class=" status-icon"><span class="icon-status-green icon-left status">Open</span></td>
            <? elseif ($contest->status('Wrap Up')): ?> 
              <td> <?= $timeRemaining ?> 
              <? if ($dt_user->mustCompleteWrapUp($contest) ):  ?>
                <? if(!$winnerObject->fileUploaded()) :?>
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
              <td class="status-icon"><span class="icon-status-yellow icon-left status">Wrap-up</span></td>
            <? elseif ($contest->status('Complete')): ?>
              <td> <?= dateShort($contest->end_date()) ?></td>
              <td class="status-icon"><span class="icon-status-red icon-left status">Closed</span></td>
            <? endif ?>
            </tr>
            <? endforeach ?>
          </tbody>
        </table>
      </div>
      <? endif ?>

      <div class="foot">
        <div class="bluetext"><a href="<?= site_url('designtourney/projects/mine/provider') ?>" class="bluelink">View All</a></div>
        <span class="divide"></span>
        <div class="bluetext"><a href="<?= site_url('/browse/Design-Contests:(DESIGN)/') ?>" class="bluelink last">Browse Contests</a></div>
      </div>
    </div>
    
    <? // PROVIDER - JOBS ?>
    <div class="widget">
      <div class="widget-header">
        <img class="type" src="<?= site_url('application/images/widget/dashboard-widgets-jobs.png')?>" alt="" />
        <h4>Jobs I am Working On
        <span class="status">
          ( <?= $hire = $this->fr_user->numberOfJobsApplied('hired') ?> 
          <?= ($hire != 1)? 'Jobs' : 'Job' ?> )
        </span>
        </h4>
        <? if( count($pr_jobs) > 0 ): ?>
          <span class="down-arrow"></span>
        <? endif ?>
      </div>

      <? if( count($pr_jobs) > 0 ): ?>
      <div class="widget-dropdown">
        <table>
          <thead>
          <tr>
            <th class="title">Title</th>
            <th class="applicants"><span class="icon-entries-small">applicants</span></th>
            <th class="status"><span class="icon-time-small">status</span></th>
            <th class="status-icon">&nbsp;</th>
          </tr>
          <tr><th colspan = '4'><hr></th></tr> 
          </thead>
          <tfoot>
          <tr><th colspan = '4'><hr></th></tr>
          </tfoot>
          <tbody>
            <? $counter = 0 ?>
            <? foreach ($pr_jobs as $job) :
            $job = $jobObject->load($job);
            $candidate = $job->candidate($this->auth_user);
            ?>
            <? $counter++ ?>
              <? if($counter == count($pr_jobs)): ?>
              <tr class="last-child">
              <? else: ?>
              <tr>
              <? endif ?>
              <? $link = site_url('freelance/assignments/view/'. $candidate->assignment()->id); ?>
              <td>
                <? $short_name = $job->_html->title ?>
                  <? if (strlen($short_name) > 25): ?>
                    <? $short_name = substr($short_name, 0, 25) . '...' ?>
                  <? endif ?>
                <a class="bluelink" href="<?= $link ?>" title = "View Your Contract For <?= $job->_html->title ?>"><?= $short_name ?></a><br />
              </td>
              <td><a class="bluetext number" href = " <?= $link ?> "><?= $job->numberOfCandidates() ?></span></td>
              <td><span><?= $candidate->lastActivity(); ?></span>
              <? if( $candidate->is('finalized') ): ?>
                <a class="action yellow tiny" href="<?= site_url('freelance/assignments/feedback/'.$candidate->assignment()->id) ?>">provide feedback!</a>
              <? endif ?>
              </td>
              <td></td>
            </tr>
            <? endforeach ?>
          </tbody>
        </table>
      </div>
      <? endif ?>
      
      <div class="foot">
        <div class="bluetext"><a href="<?= site_url('freelance/applications/mine/hired') ?>" class="bluelink">View All</a></div>
        <span class="divide"></span>
        <div class="bluetext"><a href="<?= site_url('browse/Freelance-Jobs:(FREELANCE)/') ?>" class="bluelink">Browse Jobs</a></div>
      </div>
    </div>
    
    <? // PROVIDER - JOB APPLICATIONS ?>
    <div class="widget">
      <div class="widget-header">
        <img class="type" src="<?= site_url('application/images/widget/dashboard-widgets-jobs.png')?>" alt="" />
        <h4>Jobs I Applied To
        <span class="status">
          ( <?= $hire = $this->fr_user->numberOfJobsApplied('invited') ?> 
          <?= ($hire != 1)? 'Invitations' : 'Invitation' ?>
          <span class="divide"></span>
          <?= $applied = $this->fr_user->numberOfJobsApplied('application') ?> <?= ($applied != 1)? 'Applications' : 'Application' ?> )
        </span>
        </h4>
        <? if( count($pr_applications) > 0 ): ?>
          <span class="down-arrow"></span>
        <? endif ?>
      </div>

      <? if( count($pr_applications) > 0 ): ?>
      <div class="widget-dropdown">
        <table>
          <thead>
          <tr>
            <th class="title">Title</th>
            <th class="applicants"><span class="icon-entries-small">applicants</span></th>
            <th class="status"><span class="icon-time-small">status</span></th>
            <th class="status-icon">job&nbsp;posting</th>
          </tr>
          <tr><th colspan = '4'><hr></th></tr> 
          </thead>
          <tfoot>
          <tr><th colspan = '4'><hr></th></tr>
          </tfoot>
          <tbody>
            <? $counter = 0 ?>
            <? foreach ($pr_applications as $job) :
              $job = $jobObject->load($job);
              $candidate = $job->candidate($this->auth_user);
              $counter++ 
            ?>
              <? if($counter == count($pr_applications)): ?>
              <tr class="last-child">
              <? else: ?>
              <tr>
              <? endif ?>
              <? $link = site_url('freelance/applications/view/'.$job->id); ?>
              <td>
                <? $short_name = $job->_html->title ?>
                  <? if (strlen($short_name) > 25): ?>
                    <? $short_name = substr($short_name, 0, 25) . '...' ?>
                  <? endif ?>
                <a class="bluelink" href="<?= $link ?>"  title = "View Your Application For <?= $job->_html->title ?>"><?= $short_name ?></a><br />
              </td>
              <td><a class="bluetext number" href = " <?= $link ?> "><?= $job->numberOfCandidates() ?></span></td>
              <td><span><?= $candidate->lastActivity(); ?></span>
              <? if( $candidate->is('pending') ): ?>
                <a class="action yellow tiny" href="<?= site_url('freelance/applications/hireConfirm/'.$job->id)?>">accept offer!</a>
              <? elseif( $candidate->is('invited') ): ?>
                <a class="action yellow tiny" href="<?= site_url('freelance/applications/create/'.$job->id) ?>">accept</a>
                <a class="action yellow tiny" href="<?= site_url('freelance/applications/withdraw/'.$job->id) ?>">decline</a>
              <? endif ?>
              </td>
              <td><span class="<?= $candidate->job()->getStatusIcon() ?> icon-left status status-icon"><?= $candidate->job()->status() ?></span></td>
            </tr>
            <? endforeach ?>
          </tbody>
        </table>
      </div>
      <? endif ?>
      
      <div class="foot">
        <div class="bluetext"><a href="<?= site_url('freelance/applications/') ?>" class="bluelink">View All</a></div>
        <span class="divide"></span>
        <div class="bluetext"><a href="<?= site_url('browse/Freelance-Jobs:(FREELANCE)/') ?>" class="bluelink">Browse Jobs</a></div>
      </div>
    </div>
    <? endif ?>

    <? if( !$this->auth_user->hasRole('provider') and !$this->auth_user->hasRole('client') ):
        // nothing else on the dashboard, no prior activity - new user 
        $dashboard_placeholder = true;
      ?>
      <div class="span-19 contests last">
        <h2 class="center last">Welcome to HiretheWorld</h2>
          <hr class="space" />
        <h3 class="align-center last">Your shiny new HiretheWorld account lets you work <em>or</em> get work done - <strong>when</strong> you want, <strong>where</strong> you want and <strong>how</strong> you want.</h3>
        <hr class="space">
        <div class="span-19 frame grey align-center append-bottom last">
          <hr class="space" />
          <div class="text-padding">
            <h4 class="prepend-top">We have two innovative ways to get your work done online: A Creative Contest, where hundreds of talented professionals strive to submit work that best meets your needs - or you can hire an individual contractor to complete any task that can be done online.</h3>
          </div>
          <a class="action large center" href="<?= site_url('freelance/jobs/mine/active') ?>" title="Get Work Done">Get Your Work Done Now</a>
          <hr class="space" />
        </div>
        <div class="span-19 frame grey align-center last">
          <hr class="space" />
          <div class="text-padding">
            <h4 class="prepend-top">We also have two great ways to find work: look through $1000s of dollars worth of contracts available online right now, then just <em>apply and start earning</em>. Don’t see a job that fits you? Use our job filter to subscribe to your ideal contract and <em>we’ll alert you</em> when your perfect jobs get posted.</h3>
          </div>
          <a class="action large center" href="<?= site_url('freelance/applications/mine/open') ?>" title="Browse Jobs and Contests">Start Working &amp; Earning Money</a>
          <hr class="space" />
        </div>
      </div>

    <? endif; ?>
  </div>

  <? if( !$dashboard_placeholder ): ?>
    <div class="span-4 last">
      <div class="widget help">
        <h4>Welcome to Your New Dashboard and Navigation System</h4>
        <p>As first suggested by our community, we've been working hard to integrate creative contests and individual jobs into one seamless user interface.</p>
        <p>We want to thank all of the community members who helped give us feedback on the new system prior to launch through our forum!</p>
        <p>To help ease your transition over to the new system, we've provided two video tutorials for you, showing how it works.</p>
        <p>There's one for <a href="http://youtu.be/AS4KfLT7y-8" target="__blank">employers</a>, and one for <a href="http://youtu.be/-5NRNar3K_s" target="__blank">contractors</a>.</p>
        <p>We look forward to hearing all of your thoughts and feedback in the <a href="/forum">forums</a>. We'll see you there!</p>
        <img src="/application/images/dashboard/help-widget-logo.png" alt="HireTheWorld" />
      </div>
    </div>
  <? endif; ?>
</div>
