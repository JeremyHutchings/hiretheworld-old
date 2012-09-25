<? $dt_user = $this->auth_user->childModel('dt_user'); ?>
<? $fr_user = $this->auth_user->childModel('fr_user'); ?>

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

    <? /****************** How Did You Hear About Us *****************/ ?>
    <? if( $this->auth_user->showHeardMessage() ): ?>
      <div class="widget" id="heard-about-us-message">
      <div class="widget-header prepend-quarter">
        <h4>How did you hear about HiretheWorld?</h4>
        <div class="close-x">X</div>
        <span class="down-arrow"></span>
      </div>
      <div class="widget-dropdown append-bottom ">
        <div>It's completely optional, but we'd really appreciate it! Thanks! </div>
        <?= form_open(site_url('ajax/saveHeardAboutUs'), 'id="heard-system-message"'); ?>
        <?= form_dropdown('heard_id', prepare_for_dropdown( htw_user::heardAboutSources(), 'name', 'id' ), null, 'class = "span-5"'); ?>
        <?= form_input(array('name' => 'custom_response', 'id' => 'custom_response', 'class' => 'hidden span-5 ', 'placeholder'=>'Additional Details (Optional)')); ?>
        <?= form_submit('submit', 'Submit', 'class="hidden"'); ?>
        <?= form_close(); ?>
      </div>
      </div>
    <? endif ?>

    <? /****************** Email Verification Notification *****************/ ?>
    <? if( $this->auth_user->showEmailVerify() ): ?>
      <div class="widget" id="email-verify-message">
      <div class="widget-header prepend-quarter">
        <h4>We've been sending you emails!</h4>
        <div class="close-x">X</div>
        <span class="down-arrow"></span>
      </div>
      <div class="widget-dropdown">
        <div>
          Have you been getting them?
          <div>
            <a href="#" class="action small" id="email-verify-yes">Yes</a>
            <a href="#" class="action small multi-click" id="email-verify-no">No</a>
          </div>
        </div>
      </div>
      </div>
    <? endif ?>

    <? /****************** Widget *****************/ ?>
    <? if ( count($cl_contests) > 0 or count($cl_jobs) > 0 or $this->auth_user->hasRole('client') or ($this->auth_user->getUserSystemMessage('destiny_page', 1)) ): ?>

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
              $link = site_url( contest_uri( $contest ) . 'project/'.url_title($contest->name).'/'.$contest->id );
            ?>

            <td>
              <? $short_name = $contest->_html->name ?>
              <? if (strlen($short_name) > 25): ?>
                <? $short_name = substr($short_name, 0, 25) . '...' ?>
              <? endif ?>
              <a class="bluelink" href="<?= $link ?>" title = "<?= $contest->_html->name ?>"><?= $short_name ?></a>
            </td>
            <td><a class="bluetext number" href = "<?= site_url(contest_uri( $contest ) . 'project/' . url_title($contest->name) . '//' . $contest->id) ?>"><?= $contest->numberOfEntries(null, array('dt_entries.deleted' => 0)) ?></a></td>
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
                <?
                  elseif
                  (
                    $contest->winnersSelected() &&
                    (!$contest->rating()->ratedBy($this->auth_user)) &&
                    $contest->requiresRating()
                  ):
                ?>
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

    <? if (count($cl_jobs) > 0): ?>

    <? // CLIENT - JOBS ?>
    <div class="widget">
      <div class="widget-header">
        <img class="type" src="<?= site_url('application/images/widget/dashboard-widgets-jobs.png')?>" alt="" />
        <h4>Projects I Am Managing
        <span class="status">
          ( <?= $fr_user->numberOfJobs('draft', true) + $fr_user->numberOfJobs('invited_draft', true); ?> Draft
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
            <th class="status-icon">&nbsp;</th>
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
            <? $liveAssignments = $job->numberOfAssignments('in-progress') ?>
            <? if($counter == count($cl_jobs) or $liveAssignments > 0): ?>
            <tr class="last-child">
            <? else: ?>
            <tr>
            <? endif ?>
              <? if($this->job->is('draft') && !empty($this->job->hire_me_user_to_invite)): ?>
                <? $link = site_url('profile/'.$this->job->hire_me_user_to_invite.'/'.$this->job->id).'#hire-me'; ?>
              <? elseif($this->job->is('draft') && $this->job->P2H1_version == 1): ?>
                <? $link = site_url('freelance/jobs/new_job/'.$job->id.'/?step=1'); ?>
              <? else: ?>
                <? $link = site_url('freelance/jobs/applicants/'.$job->id); ?>
              <? endif ?>
              <td>
                <? $short_name = $job->_html->title ?>
                  <? if (strlen($short_name) > 25): ?>
                    <? $short_name = substr($short_name, 0, 25) . '...' ?>
                  <? endif ?>
                <a class="bluelink" href=" <?= $link ?>" title = "View Project Summary For <?= $job->_html->title ?>"><?= $short_name ?></a>
              </td>
              <td>
                <a class="bluetext number" href="<?= $link ?>"><?= $job->numberOfCandidates() ?></a>
              </td>
              <? if( !$liveAssignments ): ?>
                <td><?= $job->lastActivity() ?></td>
                <td><span class="<?= $job->getStatusIcon() ?> icon-left status status-icon"><?= $job->status() ?></span></td>
              <? else: ?>
                <td colspan="2">&nbsp;</td>
              <? endif ?>
            </tr>
            <? if( $liveAssignments > 0 ): ?>
              <? foreach( $job->assignments('in-progress') as $assignment ): ?>
              <?
                  $assignment = $assignmentObject->load($assignment);
                  $person = $assignment->provider();
                  $title = $assignment->application()->_html->provider_title;

                  $employer_id = $assignment->client()->id;
                  $freelancer_id = $assignment->application()->provider_id;
                  $project_id = $assignment->project_get_project_id();

                  $employer_paid = Ledger::summary($employer_id, $project_id, Ledger::$_TYPE['default'], null, null, Ledger::$_ATTR['default']);
                  $employer_tax = Ledger::summary($employer_id, $project_id, Ledger::$_TYPE['taxes'], null, null, Ledger::$_ATTR['default']);
                  $freelancer_paid = Ledger::summary($freelancer_id, $project_id);

                  $to_date = new stdClass;
                  $to_date->total = $employer_paid->debit;
                  $to_date->raw = $employer_paid->debit - $employer_tax->debit;
                  $to_date->escrow = $freelancer_paid->credit;
              ?>
              <tr class="contract">
                <td colspan="2">
                  <a href="<?= site_url('freelance/assignments/view/'.$assignment->id) ?>" title="View Workroom">
                    <div style="position:relative;">
                      <img src="<?= $person->avatar(40) ?>" class="contract avatar" alt="" />

                      <? $badge = $person->getBadge('htw-approved'); ?>
                      <? if( $badge ): ?>
                        <img src="<?= $badge->small_url(); ?>" class="badge">
                        <div class="help-content hidden"><?= $badge->_html->description ?></div>
                      <? endif ?>
                    </div>
                  </a>
                  <a href="<?= site_url('freelance/assignments/view/'.$assignment->id) ?>" title="View Workroom" class="username">
                    <?= $person->_html->displayName(false) ?>
                    <?= ( $title and $title != $job->title ) ? ', '.$title : '' ?>
                  </a>
                  <div>
                    <a href="<?= site_url('freelance/assignments/discussion/'.$assignment->id).'#message-form' ?>" class="icon-messages" title="send message"></a>
                    <a href="<?= site_url('freelance/assignments/payments/'.$assignment->id) ?>" class="icon-payments" title="paid to date: <?= money($to_date->raw) ?>"></a>
                  </div>
                </td>
                <td>
                  <?= $assignment->_html->lastActivity() ?><br />
                  <div class="action-container">
                    <? if (Ledger::listTransactionIds($employer_id, $project_id, false, Ledger::$_STATUS['proposed'], null, false, false, false, Ledger::$_ATTR['cancelled'] | Ledger::$_ATTR['completed'] | Ledger::$_ATTR['reversed'])): ?>
                      <a class="action yellow tiny" href="<?= site_url('freelance/assignments/payments/'.$assignment->id) ?>">
                        view payment requests
                      </a>
                    <? else: ?>
                      &nbsp;
                    <? endif ?>
                  </div>
                </td>
                <td>
                  <span class="<?= $assignment->application()->getStatusIcon() ?> icon-left status status-icon">
                    <?= $assignment->status() ?>
                  </span>
                </td>
              </tr>
              <? endforeach ?>
            <? endif ?>
          <? endforeach ?>
          </tbody>
        </table>
      </div>
      <? endif ?>

      <div class="foot">
        <div class="bluetext"><a href="<?= site_url('freelance/jobs/mine/active') ?>" class="bluelink">View All</a></div>
        <span class="divide"></span>
        <div class="bluetext"><a href="<?= site_url('start-a-design-project') ?>" class="bluelink"> Post a New Project</a></div>
      </div>
    </div>
    <? endif ?>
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
          <?
          $counter = 0;
          foreach($pr_contests as $contest):
            $winnerObject->read($contest->project_winner_id);
            $contest = $contestObject->load($contest);
            $contest->initializeProject( $contest->project_type_id, $contest->budget_type_id );

            if( ($contest->status('Wrap Up') and $contest->winnersSelected() and $this->dt_user->mustCompleteWrapUp($contest)) )
              $link = site_url( contest_uri( $contest ) . 'projects/wrap-up/'.$contest->id );
            else
              $link = site_url( contest_uri( $contest ) . 'project/'.url_title($contest->name).'/'.$contest->id );

            $short_name = $contest->_html->name;
            if (strlen($short_name) > 25) $short_name = substr($short_name, 0, 25) . '...';

            $counter++
          ?>
            <tr<?= ( $counter == count($pr_contests) ) ? ' class="last-child"' : '' ?>>

            <td>
              <a class="bluelink" href="<?= $link ?>" title = "<?= $contest->_html->name ?>"><?= $short_name ?></a>
            </td>
            <td>
              <a class="bluetext number" href = " <?= site_url( contest_uri( $contest ) . 'project/'.url_title($contest->name).'/'.$contest->id ) ?> "><?= $contest->numberOfEntries() ?></a>
            </td>
            <td>
              <a class="bluetext number" href = " <?= $link ?> "><?= $contest->commentsCount() ?></a>
            </td>
            <? if( $contest->status('Open') ): ?>
              <td><?= $contest->remainingTime() ?></td>
              <td class=" status-icon"><span class="icon-status-green icon-left status">Open</span></td>
            <? elseif( $contest->status('Wrap Up') ): ?>
              <td>
              <? if( $dt_user->wins($contest) ):  ?>
                You Won!
              <? else: ?>
                Contest Ended
              <? endif ?>
              <? if( $dt_user->mustCompleteWrapUp($contest) ):  ?>
                <? if( !$winnerObject->fileUploaded() ): ?>
                  <br /><a class="action yellow tiny" href="<?= site_url(contest_uri($contest).'projects/wrap-up/'.$contest->id) ?>">
                    <?= $contest->getContestType() == category::$_TYPES['dt_project'] ? "upload files!" : "click here!" ?>
                  </a>
                <? elseif ((!$contest->rating()->ratedBy($this->auth_user)) && $contest->requiresRating()): ?>
                  <br /><a class="action yellow tiny" href="<?= site_url(contest_uri($contest).'projects/wrap-up/'.$contest->id) ?>">
                    <?= $contest->getContestType() == category::$_TYPES['dt_project'] ? "provide feedback!" : "click here!" ?>
                  </a>
                <? endif ?>
              <? endif ?>
              </td>
              <td class="status-icon"><span class="icon-status-yellow icon-left status">Wrap-up</span></td>
            <? elseif( $contest->status('Complete') ): ?>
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
        <div class="bluetext"><a href="<?= site_url('/browse/projects/DESIGN/') ?>" class="bluelink last">Browse Contests</a></div>
      </div>
    </div>

    <? // PROVIDER - JOBS ?>
    <div class="widget">
      <div class="widget-header">
        <img class="type" src="<?= site_url('application/images/widget/dashboard-widgets-jobs.png')?>" alt="" />
        <h4>Projects I am Working On
        <span class="status">
          ( <?= $fr_user->numberOfAssignments('in-progress') ?> In Progress
          <span class="divide"></span>
          <?= $fr_user->numberOfAssignments('completed') ?> Completed )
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
              <? if( $candidate->is('completed') ): ?>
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
        <div class="bluetext"><a href="<?= site_url('browse/projects/FREELANCE/') ?>" class="bluelink">Browse Projects</a></div>
      </div>
    </div>

    <? // PROVIDER - JOB APPLICATIONS ?>
    <div class="widget">
      <div class="widget-header">
        <img class="type" src="<?= site_url('application/images/widget/dashboard-widgets-jobs.png')?>" alt="" />
        <h4>Projects I have applied to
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
            <th class="status-icon">project&nbsp;posting</th>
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
                <br/><a class="action yellow tiny" href="<?= site_url('freelance/applications/view/'.$job->id)?>">view offer</a>
              <? elseif( $candidate->is('invited') ): ?>
                <br/><a class="action yellow tiny" href="<?= site_url('freelance/applications/create/'.$job->id) ?>">accept</a>
                <a class="action yellow tiny" href="<?= site_url('freelance/applications/declineInvitation/'.$job->id) ?>">decline</a>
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
        <div class="bluetext"><a href="<?= site_url('browse/projects/FREELANCE/') ?>" class="bluelink">Browse Projects</a></div>
      </div>
    </div>
    <? endif ?>

    <? $totals = $this->auth_user->getReferralTotals() ?>
    <? if( (count($pr_contests) > 0 or count($pr_jobs) > 0 or count($pr_applications) > 0 or $this->auth_user->hasRole('provider')) || !(($this->auth_user->countEmailInvites() == 0) && ($this->auth_user->countReferrals() == 0) && ($totals['total'] == 0)) ): ?>

    <? // Affiliate Program ?>
      <div class="widget">
        <div class="widget-header">
          <img class="type" src="<?= site_url('application/images/widget/dashboard-widgets-jobs.png')?>" alt="" />
          <h4>HiretheWorld Affiliate Program
          <span class="status">
            ( <?=money($totals['total']) ?> Total Income )
          </span>
          </h4>
          <span class="down-arrow"></span>
        </div>

        <div class="widget-dropdown">
          <table>
            <thead>
            <tr>
              <th class="affiliate-headings">Email Invites</th>
              <th class="affiliate-headings">Registrations</th>
              <th class="affiliate-headings">Employer Income</th>
              <th class="affiliate-headings">Designer Income</th>
            </tr>
            <tr><th colspan = '4'><hr></th></tr>
            </thead>
            <tfoot>
            <tr><th colspan = '4'><hr></th></tr>
            </tfoot>
            <tbody>
              <td class="affiliate-result bold"><?=$this->auth_user->countEmailInvites() ?></td>
              <td class="affiliate-result bold"><?=$this->auth_user->countReferrals() ?></td>
              <td class="affiliate-result bold"><?=money($totals['employer'] + $totals['contest']) ?></td>
              <td class="affiliate-result bold"><?=money($totals['freelancer']) ?></td>
            </tbody>
          </table>
        </div>
        <? if (($this->auth_user->countEmailInvites() == 0) && ($this->auth_user->countReferrals() == 0) && ($totals['total'] == 0)): ?>
          <div class="foot affiliate-foot">
            It looks like you haven't started using our affiliate program!  If you would like to learn how to make money by referring your friends and colleagues to HiretheWorld, <div class="bluetext"><a href="<?= site_url('referrals/affiliate-program/') ?>" class="bluelink">CLICK HERE</a></div>.
          </div>
        <? else: ?>
          <div class="foot">
            <div class="bluetext"><a href="<?= site_url('referrals/affiliate-program/') ?>" class="bluelink">Affiliate Details</a></div>
          </div>
        <? endif ?>
      </div>
      <? endif ?>

    <? // Contest Contest Widget ?>
    <? $ci = &get_instance();
    $rowcount = $ci->db->where('inviter_id', $this->auth_user->id)->get('users_cc_referrals')->num_rows(); ?>
    <? if ($rowcount > 0): ?>
      <div class="widget">
        <div class="widget-header">
          <img class="type" src="<?= site_url('application/images/widget/dashboard-widgets-book.png')?>" alt="" />
          <h4>Book Cover Contest Contest
          <span class="status">
            ( Total Ballots: <?= $rowcount ?> )
          </span>
          </h4>
          <span class="down-arrow"></span>
        </div>

        <div class="widget-dropdown">
          <table>
            <thead>
            <tr>
              <th>Referral URL</th>
            </tr>
            <tr><th colspan = '4'><hr></th></tr>
            </thead>
            <tbody>
              <td><b><?=$this->auth_user->getReferralLink().'cc/' ?></b><br/>
              Use this URL to gain more ballots in this contest!  See details <div class="bluetext"><a href="<?= site_url('referrals/contestContest/') ?>" class="bluelink">HERE</a></div>!</td>
            </tbody>
          </table>
        </div>
      </div>
    <? endif ?>

  </div>

  <? if( $this->auth_user->isProvider() ): ?>
    <div class="span-5 last widgets">
      <script type="text/javascript"><!--
    		google_ad_client = "ca-pub-4434149182844741";
        /* HTW Test 2 */
        google_ad_slot = "6906138868";
        google_ad_width = 200;
        google_ad_height = 200;
        //-->
	   </script>
	   <script type="text/javascript"
        src="https://pagead2.googlesyndication.com/pagead/show_ads.js">
      </script>
      <script type="text/javascript"><!--
    		google_ad_client = "ca-pub-4434149182844741";
    		/* HTW Test 1 */
    		google_ad_slot = "3452596133";
    		google_ad_width = 200;
    		google_ad_height = 200;
		    //-->
      </script>
      <script type="text/javascript"
        src="https://pagead2.googlesyndication.com/pagead/show_ads.js">
      </script>
    </div>
  <? endif ?>
</div>
