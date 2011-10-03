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

<? $dt_user = $this->auth_user->childModel('dt_user'); ?>
<? $fr_user = $this->auth_user->childModel('fr_user'); ?>
<? $participated = $dt_user->numberOfContests('provider', 'all') > 0 || $fr_user->numberOfJobsApplied() > 0 ?>
<? $finished_part_1 = $this->auth_user->hasCompleted('registration') ?>
<? $finished_part_2 = $this->auth_user->minProfileCompleteness() ?>
<? $dashboard_placeholder = false; ?>

<div id="dashboard" class="container prepend-top">
  <div class="span-5">
    <? $this->load->view('includes/sidebar', $sidebar); ?>
  </div>
  <div class="span-14">  
  <? if ( $this->auth_user->hasRole('provider') and !( $participated or ( $finished_part_1 and $finished_part_2 ) ) ): ?>
  <? // FREELANCER AFTER-REGISTRATION DASHBOARD ?>
    <div class="portalBlock">
      <div class="portalHeader">
        <h3>Create your account!</h3>
      </div>
      <div class="portalContent">
        <p>Complete Steps 1 and 2 to compete in HiretheWorld contests. Complete Step 3 to earn money on an hourly or contract basis.</p>
        <div class="part">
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
        <hr />
        <div class="part">
          <ul class="checklist">
            <li class="<?= $this->auth_user->minProfileCompleteness() ? 'done' : 'new' ?>">
              <a href="<?= site_url('freelancer-profile/'.$this->auth_user->user_name) ?>">Step 3: Create an attractive profile to work with the best employers.</a>
            </li>
          </ul>
          <div class="span-6 prepend-1">
            <div class="completeness-bar thin">
              <div class="completeness-progress" style="width: <?= $this->auth_user->profileCompleteness() * 100 ?>%"></div>
            </div>
            <div class="small">
              Your current profile completeness is <?= $this->auth_user->profileCompleteness() * 100 ?>%. A minimum of 75% is required to earn money on an hourly or contract basis.
            </div>
          </div>
          <a href="<?= site_url('freelance/jobs/browse-by-category') ?>" class="action <?= $finished_part_2 ? '' : 'disabled' ?>">Find Work</a>
        </div>
        <hr />
      </div>
    </div>
  <? endif ?>
  
    <? /****************** Notifictaions *****************/ ?>
    <? if( count($notifications) > 0 ): ?>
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
    <? if ( count($cl_contests) > 0 or count($cl_jobs) > 0 or ($this->auth_user->hasRole('client') and count($pr_contests) == 0 and count($pr_jobs) == 0 ) ): ?>
    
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
              <a class="bluelink" href="<?= $link ?>"><?= $short_name ?></a>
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
          ( <?= $fr_user->numberOfJobs('negotiation', true); ?> Posted
          <span class="divide"></span>
          <?= $fr_user->numberOfJobs('hired', true); ?> In Progress
          <span class="divide"></span>
          <?= $fr_user->numberOfJobs('archive', true); ?> in Archive )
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
                <a class="bluelink" href=" <?= $link ?>" title="View Job Summary"><?= $short_name ?></a>
              </td>
              <td><a class="bluetext number" href = "<?= $link ?>"><?= $job->numberOfCandidates() ?></span></td>
              <td><span><?= $job->lastActivity() ?></span></td>
              <td><span class="<?= $job->getStatusIcon() ?> icon-left status status-icon"><?= $job->status('posting') ?></span></td>
            </tr>
            <? if( $job->is('hired') or $job->is('ended') ): ?>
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
                      <img src="<?= $badge->small_url(); ?>" class="approval_badge" alt="" />
                    <? endif ?>
                  </a>
                </div>
                <div class="contract-title span-5 last">
                  <a href="<?= site_url('freelance/assignments/view/'.$assignment->id) ?>" title="View Contract">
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
  
    <? if( count($pr_contests) > 0 or count($pr_jobs) > 0 or ($this->auth_user->hasRole('provider') and count($cl_contests) == 0 and count($cl_jobs) == 0) ): ?>
    
    <? // PROVIDER - CONTESTS ?>
    <div class="widget">  
      <div class="widget-header">
        <img class="type" src="<?= site_url('application/images/widget/dashboard-widgets-contests.png')?>" alt="" />
        <h4>Contests Entries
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
          <? foreach($pr_contests as $contest): $contest = $contestObject->load($contest) ?>
            <? 
              $timeRemaining = $contest->remainingTime();
              if( $contest->status('Draft') )
                if( $contest->isType('dt_project') )
                  $link = site_url('designtourney/projects/new/'.$this->$contest->id);
                else
                  $link = site_url( contest_uri( $contest ) . 'projects/create/'.$contest->project_type_id.'/'.$contest->budget_type_id.'/'.$contest->id );
            
              elseif( ($contest->status('Wrap Up') and $contest->winnersSelected()) )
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
              <a class="bluelink" href="<?= $link ?>"><?= $short_name ?></a>
            </td>
            <td><a class="bluetext number" href = " <?= site_url( contest_uri( $contest ) . 'project/'.url_title($contest->name).'/entries/'.$contest->id ) ?> "><?= $contest->numberOfEntries() ?></span></td>
            <td><a class="bluetext number" href = " <?= $link ?> "><?= $contest->commentsCount() ?></span></td>
            <? if ( $contest->status('Open') ): ?>
              <td><?= $timeRemaining ?></td>
              <td class=" status-icon"><span class="icon-status-green icon-left status">Open</span></td>
            <? elseif ($contest->status('Wrap Up')): ?> 
              <td> <?= $timeRemaining ?> 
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
    
    <? // PROVIDER - JOB APPLICATIONS ?>
    <div class="widget">
      <div class="widget-header">
        <img class="type" src="<?= site_url('application/images/widget/dashboard-widgets-jobs.png')?>" alt="" />
        <h4>My Work
        <span class="status">
          ( <?= $hire = $this->fr_user->numberOfJobsApplied('hired') ?> 
          <?= ($hire != 1)? 'Jobs' : 'Job' ?>
          <span class="divide"></span>
          <?= $applied = $this->fr_user->numberOfJobsApplied('open') ?> <?= ($applied != 1)? 'Applications' : 'Application' ?>
          <span class="divide"></span>
          <?= $this->fr_user->numberOfJobsApplied('archive') ?> in Archive )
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
            <th class="status-icon">job&nbsp;posting</th>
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
              <? $link = site_url('freelance/jobs/view/'.$job->id); ?>
              <td>
                <? $short_name = $job->_html->title ?>
                  <? if (strlen($short_name) > 25): ?>
                    <? $short_name = substr($short_name, 0, 25) . '...' ?>
                  <? endif ?>
                <a class="bluelink" href="<?= $link ?>" title="View Job Summary"><?= $short_name ?></a><br />
              </td>
              <td><a class="bluetext number" href = " <?= $link ?> "><?= $job->numberOfCandidates() ?></span></td>
              <td><span><?= $candidate->lastActivity(); ?></span>
              <? if($candidate->is('pending')): ?>
                <a class="action yellow tiny" href="<?= $link ?>">accept offer!</a>
              <? endif ?>
              </td>
              <td><span class="<?= $candidate->job()->getStatusIcon() ?> icon-left status status-icon"><?= $candidate->job()->status('posting') ?></span></td>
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
        <h3 class="align-center last">Your shiny new HiretheWorld account lets you work <em>or</em> get work done - <strong>when</strong> you want, <strong>where</strong> you want and <strong>how</strong> you want.</h3>
        <hr class="space">
        <div class="span-19 frame align-center append-bottom last">
          <hr class="space" />
          <h3 class="prepend-top">We have two innovative ways to get your work done online: A Creative Contest, where hundreds of talented professionals strive to submit work that best meets your needs - or you can hire an individual contractor to complete any task that can be done online.</h3>
          <hr class="space" />
          <a class="action large center" href="<?= site_url('freelance/jobs/mine/active') ?>" title="Get Work Done">Get Your Work Done Now</a>
          <hr class="space" />
        </div>
        <div class="span-19 frame align-center last">
          <hr class="space" />
          <h3 class="prepend-top">We also have two great ways to find work: look through $1000s of dollars worth of contracts available online right now, then just <em>apply and start earning</em>. Don’t see a job that fits you? Use our job filter to subscribe to your ideal contract and <em>we’ll alert you</em> when your perfect jobs get posted.</h3>
          <hr class="space" />
          <a class="action large center" href="<?= site_url('freelance/applications/mine/open') ?>" title="Browse Jobs and Contests">Start Working &amp; Earning Money</a>
          <hr class="space" />
        </div>
      </div>

    <? endif; ?>
  </div>

  <? if( !$dashboard_placeholder ): ?>
    <div class="span-4 last">
      <div class="widget help">
        <h4>Welcome to your new Dashboard and Navigation System</h4>
        <p>We’ve worked hard to integrate creative contests and individual jobs into one seamless user interface.</p>
        <p>We thank all of our community members who helped give us feedback on the new system prior to it’s launch (in our <a href="/forum/">forum</a>).</p>
        <p>For now we’ve put the <a href="#">product specs for the dashboard here</a> - these describe where all of your stuff is. We'll be replacing this document with an instructional video for employers and contractors soon.</p>
        <p>Thanks for your help!</p>
        <img src="/application/images/dashboard/help-widget-logo.png" alt="HireTheWorld" />
      </div>
    </div>
  <? endif; ?>
</div>
