<? if ( $this->auth_user->isProvider() and $this->dt_user->numberOfTourneysStarted() == 0 and $this->auth_user->numberOfJobs() == 0 ): ?>
  <div id="dashboard" class="container prepend-top">
    <div class="span-15 append-9 last">
      <div class="portalBlock span-15">
        <div class="portalHeader">
          <h3>Create your account!</h3>
        </div>
        <div class="portalContent">
          <p class="span-14">
            Complete Steps 1 and 2 to compete in HiretheWorld contests. Complete Step 3 to earn money on an hourly or contract basis.
          <p>
          <div class="span-7">
            <ul>
              <li class="<?= $this->auth_user->hasCompleted('contact') ? 'done' : 'new' ?>">
                <a href="">Step 1: Fill out your personal information.</a>
              </li>
              <li class="<?= $this->auth_user->confirmed ? 'done' : 'new' ?>">
                <a href="">Step 2: Confirm your email.</a>
              </li>
            </ul>
          </div>
          <div class="span-7">
            <a href="" class="action right">Compete in Contests</a>
          </div>
          <hr class="span-14" />
          <div class="span-14">
            <ul>
              <li class="<?= $this->auth_user->profileCompleteness() >= 0.75 ? 'done' : 'new' ?>">
                <a href="">Step 3: Create an attractive profile to work with the best employers.</a>
              </li>
            </ul>
          </div>
          <div class="span-6 prepend-1">
            <div id="completeness-bar">
              <div id="completeness-progress" style="width: <?= $this->auth_user->profileCompleteness() * 100 ?>%"></div>
            </div>
            <p class="small">
              Your current profile completeness is <?= $this->auth_user->profileCompleteness() * 100 ?>%<br />
              Minimum 75% is required.
            </p>
          </div>
          <div class="span-7">
            <a href="" class="action right">Find Work</a>
          </div>
          <hr class="span-14" />
        </div>
      </div>
    </div>
  </div>
<? else: ?>




<? if ($this->auth_user->isProvider()) $completeness = $this->auth_user->profileCompleteness(); else $completeness = 1; ?>
<input id="completeness" type="hidden" value="<?= $completeness ?>" />
<div id="confirm-email-box" class="hidden">
  <?= form_hidden('user_id',$this->auth_user->id) ?>
  <div class="span-18">
    <p>
      We have already sent you a confirmation email to <strong><?= $this->auth_user->_html->email_address ?></strong>.
    </p>
    <p>
      If you haven't received it:
    </p>
    <ol>
      <li>
        Please wait a few minutes. Emails could take some time to arrive.
      </li>
      <li>
        Check your Spam folders. If you find it there, make sure you add us to your address book so we don't get flagged again.
      </li>
      <li>
        If the above email address is incorrect, type the correct one in the box below
      </li>
    </ol>
  </div>
  <div class="span-18 prepend-top">
    <form id="email-form" method="post" action="<?= site_url('users/updateEmail') ?>">
      <div class="span-2">
        <?= form_label('Email') ?>
      </div>
      <div class="span-6 last">
        <?= form_input('email_address',$this->auth_user->email_address,'class="required email"') ?>
      </div>
      <div class="span-3 last">
        <a href="#" class="action" id="submit-form">Resend</a>
      </div>
    </form>
  </div>
</div>
<div id="header-yellow">
  <div class="container">
    <h1>
      My World
    </h1>
  </div>
</div>
<div id="dashboard" class="container prepend-top">
  <div class="span-15">
    <? if (!$this->auth_user->hasCompleted('registration')): ?>
      <div id="registrationDashboard" class="portalBlock span-15">
        <div class="portalHeader">
          <? if ($this->auth_user->hasCompleted('contact')): ?>
            <h3>
              You're Almost Done!
            </h3>
          <? else: ?>
            <h3>
              Thanks for Registering!
            </h3>
          <? endif ?>
        </div>
        <div class="portalContent span-15">
          <div class="span-15 urgent">
            <div class="urgent-content header-lg">
              <? if( $this->auth_user->isClient() ): ?>
                <? if ($this->auth_user->hasCompleted('contact') and ($this->dt_user->numberOfTourneysStarted()>0)): ?>
                  <p class="urgent-content-p">
                    Don't worry! Your contest has been successfully saved.  We just need you to confirm your email before moving on to payment. This is done to ensure that you get your receipt. Please check your email inbox for our confirmation email!
                  </p>
                <? elseif ($this->auth_user->hasCompleted('contact') and ($this->auth_user->numberOfJobs()>0)): ?>
                  <p class="urgent-content-p">
                    Don't worry! Your job posting has been successfully saved.  We just need you to confirm your email before publishing your job post. This is done to ensure that you will get the appropriate notifications when freelancers apply for your job. Please check your email inbox for our confirmation email!
                  </p>
                <? else: ?>
                  <p class="urgent-content-p">
                    Awesome! We have created an account for you but we'd love to know you a little better. Follow the links below to fill out your profile. (This will only take a minute of your time &mdash; we promise.) Once your profile is complete, you will be able to proceed with posting jobs and running contests.
                  </p>
                <? endif; ?>
              <? else: ?>
                <p class="urgent-content-p">
                  Awesome! We'd love to get to know you a little better. Follow the links below to fill out your profile. (This will only take a minute &mdash; we promise.) Once your profile is complete, you will be able to browse for jobs and start on your HiretheWorld career!
                </p>
              <? endif ?>
              </div>
          </div>
          <div class="span-15">
            <ul>
              <? if( $this->auth_user->isClient() ): ?>
                <li class="<?= ($this->auth_user->hasCompleted('company'))? 'done' : 'new' ?>">
                  <a href="<?= site_url('users/contactInformation') ?>" title="Contact Information">Fill Out Your Contact Information</a>
                </li>
                <li class="<?= ($this->auth_user->confirmed)? 'done' : 'new' ?>">
                  <a href="<?= site_url('users/confirm-email') ?>" title="Confirm Your Email" id="confirm-email">Confirm Your Email</a>
                </li>
              <? elseif( $this->auth_user->isProvider() ): ?>
                <li class="<?= ($this->auth_user->hasCompleted('contact'))? 'done' : 'new' ?>">
                  <a href="<?= site_url('users/contact-information/home') ?>" title="Fill Out Your Personal Information">Fill Out Your Personal Information</a>
                </li>
                <? if (false): // if( $this->auth_user->isInterestedIn('freelance') ): don't use this for now; interests is combined into contactInfo page ?>
                  <li class="<?= ($this->auth_user->hasCompleted('interests'))? 'done' : 'new' ?>">
                    <a href="<?= site_url('users/interests/home') ?>" title="Set Up Your Profile">Set Up Your Profile</a>
                  </li>
                <? endif ?>
                <li class="<?= ($this->auth_user->confirmed)? 'done' : 'new' ?>">
                  <a href="<?= site_url('users/confirm-email') ?>" title="Confirm Your Email" id="confirm-email">Confirm Your Email</a>
                </li>
              <? endif; ?>
            </ul>
          </div>
        </div>
        <div class="span-15 portalFoot">
          <? if( $this->auth_user->isClient() ): ?>
            <div class="register-footer">
              <a class="action large" href="<?= site_url('designtourney/projects/new/')?>">Start a New Contest</a>
              <span class="inline-block">
                or
              </span>
              <a class="action large" href="<?= site_url('freelance/jobs/create/')?>">Post a New Job</a>
            </div>
          <? elseif( $this->auth_user->isProvider() ): ?>
            <div class="register-footer">
              <a class="action large" href="<?= site_url('designtourney/projects/open/')?>">View Current Contests</a>
              <span class="inline-block">
                or
              </span>
              <a class="action large" href="<?= site_url('freelance/jobs/browse-by-category/')?>">Search for Job</a>
            </div>
          <? endif; ?>
        </div>
      </div>
    <? else: // NOTIFICATIONS ?>
      <div class="portalBlock span-15" id="wgtNotifications">
        <div class="portalHeader span-15">
          <h3>
            Latest Notifications
          </h3>
        </div>
        <div class="portalContent span-15">
          <? if( count($notifications) > 0): ?>
            <? foreach($notifications as $notification): ?>
              <div class="span-14 <?= $notification->read ? '' : 'bold' ?>">
                <div title="Delete Notification" class="span-1 last">
                  <a href="<?= site_url('notifications/delete/'.$notification->id.'/home') ?>"><img src="<?= HTW.'application/images/icon/list-item-delete.png' ?>" /></a>
                </div>
                <div class="span-10 last">
                  <a href="<?= site_url('notification/'.$notification->id) ?>" title="view notification" class="notification"><?= _htmltransform($notification->body) ?></a>
                </div>
                <div class="span-3 last align-right">
                  <?= dateShort($notification->date) ?>
                </div>
              </div>
              <hr class="span-14 prepend-top" />
            <? endforeach ?>
          <? else: ?>
              You have no new notifications.
          <? endif; ?>
          <div class="span-4 prepend-10 bottomLink">
            <a href="<?= site_url('notifications') ?>">All Notifications</a>
            |
            <a href="<?= site_url('messages') ?>">Inbox</a>
          </div>
        </div>
      </div>
    <? endif; ?>
    <? if( $this->auth_user->isProvider() ): // MY JOB APPLICATIONS ?>
      <div id="myJobApplications" class="portalBlock span-15">
        <div class="portalHeader span-15">
          <h3>
            My Recent Job Applications
          </h3>
        </div>
        <div class="portalContent span-15">
          <div class="span-7">
            <div class="span-3 last">
              Interviews:
            </div>
            <div class="span-2 last">
              <a href="<?= site_url('freelance/applications/interviewing') ?>"><?= $fr_user->numberOfApplications('interviewing') ?></a>
            </div>
            <div class="span-3 last">
              Sent Applications:
            </div>
            <div class="span-2 last">
              <a href="<?= site_url('freelance/applications/applied') ?>"><?= $fr_user->numberOfApplications('applied') ?></a>
            </div>
          </div>
        </div>
        <div class="portalFoot span-15 align-right">
          <a href="<?= site_url('freelance/jobs/browse-by-category/') ?>" class="action">Search for Jobs</a>
        </div>
      </div>
    <? endif; ?>
    <? if( $this->auth_user->isClient() ): // MY JOB POSTINGS ?>
      <div id="wgtJobPostings" class="portalBlock span-15">
        <div class="portalHeader span-15">
          <h3>
            My Recent Job Postings
          </h3>
        </div>
        <div class="portalContent span-15">
          <? if( count($jobs) > 0): ?>
            <? $hr = false; ?>
            <? foreach($jobs as $job): $job = $jobObject->load($job); ?>
              <? $hr ? '<hr class="span-14 prepend-top" />' : '' ?>
              <div class="span-14">
                <div class="span-10 last">
                  <a href="<?= site_url('freelance/jobs/'.$job->id) ?>" title="View Job Summary"><?= $job->_html->title ?></a>
                  <br/>Number of applicants:
                  <a href="<?= site_url('freelance/jobs/view/'.$job->id) ?>" title="View Applicants"><?= $job->numberOfCandidates() ?></a>
                </div>
                <div class="span-4 last">
                  <strong><?= $job->visibility() ?></strong>
                  <br/><?= $job->status() ?>
                </div>
              </div>
              <? $hr = true; ?>
            <? endforeach; ?>
          <? else: ?>
            You haven't posted any new jobs recently.
          <? endif ?>
        </div>
        <div class="portalFoot span-15 align-right">
          <a href="<?= site_url('contractors/browse-by-category/') ?>" class="otheraction">Search Contractors</a>
          <a href="<?= site_url('freelance/jobs/create/') ?>" class="action">Post a New Job</a>
        </div>
      </div>
    <? endif; // MY CONTESTS ?>
    <div id="wgtContests" class="portalBlock span-15">
      <div class="portalHeader span-15">
        <h3>
          My Recent Contests
        </h3>
      </div>
      <div class="portalContent span-15">
        <? if( count($contests) > 0 ): ?>
          <? $hr = false; ?>
          <? foreach($contests as $contest): $contest = $contestObject->load($contest) ?>
            <? $hr ? '<hr class="span-14 prepend-top" />' : '' ?>
            <div class="span-14">
              <div class="span-8 contests">
                <? if( $contest->status('Open') ): ?>
                  <? if( $contest->published() ): ?>
                    <a href="<?= site_url( contest_uri( $contest ) . 'project/'.url_title($contest->name).'/entries/'.$contest->id ) ?>"><?= $contest->_html->name ?></a>
                  <? elseif( $dt_user->owns($contest) ): ?>
                    <a href="<?= site_url( contest_uri( $contest ) . 'projects/preview/'.$contest->id ) ?>"><?= $contest->_html->name ?></a>
                  <? endif; ?>
                <? elseif( $contest->status('Draft') and $dt_user->owns($contest) ): ?>
                  <a href="<?= site_url( contest_uri( $contest ) . 'projects/create/'.$contest->project_type_id.'/'.$contest->budget_type_id.'/'.$contest->id ) ?>" title="View Brief"><?= $contest->_html->name ?></a>
                <? elseif( $contest->status('Wrap Up') and $contest->winnersSelected() or $contest->status('Complete') ): ?>
                  <? if( $dt_user->owns($contest) or $dt_user->wins($contest) ): ?>
                    <a href="<?= site_url( contest_uri( $contest ) . 'projects/wrap-up/'.$contest->id ) ?>"><?= $contest->_html->name ?></a>
                  <? else : ?>
                    <a href="<?= site_url( contest_uri( $contest ) . 'project/'.url_title($contest->name).'/entries/'.$contest->id ) ?>"><?= $contest->_html->name ?></a>
                  <? endif; ?>
                <? elseif( $contest->status('Wrap Up') ): ?>
                  <? if( $dt_user->owns($contest) ): ?>
                    <a href="<?= site_url( contest_uri( $contest ) . 'entries/rate/'.$contest->id ) ?>"><?= $contest->_html->name ?></a>
                  <? else : ?>
                    <a href="<?= site_url( contest_uri( $contest ) . 'project/'.url_title($contest->name).'/entries/'.$contest->id ) ?>"><?= $contest->_html->name ?></a>
                  <? endif; ?>
                <? else: ?>
                  <a href="<?= site_url( contest_uri( $contest ) . 'project/'.url_title($contest->name).'/entries/'.$contest->id ) ?>"><?= $contest->_html->name ?></a>
                <? endif; ?>
              </div>
              <div class="span-6 last align-right">
                <strong>
                  Status:
                </strong>
                <? if( $contest->status('Wrap Up') ): ?>
                  <? if( $dt_user->wins($contest) ): ?>
                    Congrats! You Won!
                  <? else: ?>
                    <span class="status wrap-up">
                      Wrap Up
                    </span>
                  <? endif ?>
                <? elseif( $contest->status('Open') ): ?>
                  <? if( !$contest->published() ): ?>
                    Draft
                  <? else: ?>
                    <? $date = diff($contest->end_date()); ?>
                    <?  ?>
                    <span class="status <?= ($date->days < 1) ? 'almost' : ''; ?>">
                      <?= $date->days.' d '.$date->hours.' h remaining' ?>
                    </span>
                  <? endif; ?>
                <? elseif ($contest->status('Draft')): ?>
                  Draft
                <? else: ?>
                  Complete
                <? endif ?>
              </div>
              <? if( $this->auth_user->isClient() ): ?>
                <div class="span-4">
                  Number of entries:
                </div>
                <div class="span-1">
                  <?= ($contest->numberOfEntries() == 0) ? '0' : '<a href="'.site_url( contest_uri( $contest ) . 'project/'.url_title($contest->name).'/entries/'.$contest->id ).'">'.$contest->numberOfEntries().'</a>'?>
                </div>
                <? if( $contest->status('Open') and $contest->numberOfEntries() > 0 ): ?>
                  <a class="span-3 button yellow" href="<?= site_url( contest_uri( $contest ) . 'entries/rate/'.$contest->id ) ?>">rate your entries!</a>
                <? endif; ?>
              <? elseif ( $contest->status('Wrap Up') and $dt_user->wins($contest) ): ?>
                <div class="span-3 prepend-11 align-right last">
                  <a class="span-3 button yellow" href="<?= site_url( contest_uri( $contest ) . 'projects/wrap-up/'.$contest->id ) ?>"><?= ($contest->getContestType() === category::$_TYPES['dt_project']) ? "upload files!" : "click here!" ?></a>
                </div>
              <? endif ?>
            </div>
            <? $hr = true; ?>
          <? endforeach; ?>
        <? else: ?>
          <? if( $this->auth_user->isClient() ): ?>
            You haven't started any contests recently.
          <? else: ?>
            You're not participating in any contests right now.
          <? endif; ?>
        <? endif; ?>
      </div>
      <div class="portalFoot span-15 align-right">
        <? if ( $this->auth_user->isClient() ): ?>
          <a href="<?= HTW.'designtourney/projects/new/' ?>" class="action" title="Start a Contest">Start a New Contest</a>
        <? elseif( $this->auth_user->isProvider() ): ?>
          <a href="<?= HTW.'designtourney/projects/open/' ?>" class="action" title="View Current Contests">View Current Contests</a>
        <? endif ?>
      </div>
    </div>
  </div>
  <div class="span-9 last">
    <? if( $this->auth_user->isProvider() and round($completeness*100,0) < 100 ): // PROFILE COMPLETENESS ?>
      <div id="wgtProfileCompleteness" class="append-bottom">
        <span>
          Profile Completeness: <?= round($completeness*100,0) ?>%
        </span>
        <div class="progress">
          <div class="progressFill hide"></div>
        </div>
        <span>
          <a href="<?= site_url('freelancer-profile/'.$this->auth_user->_html->user_name) ?>">Complete your profile</a>
          to improve your chances of getting an interview.
        </span>
      </div>
    <? endif ?>
    <? if( $this->auth_user->hasCompleted('registration')): // MY CONTRACTS ?>
      <div id="wgtContracts" class="portalBlock span-9">
        <div class="portalHeader"><h3>Current Contracts</h3></div>
        <div class="portalContent">
          <? if( count($assignments) > 0 ): ?>
            <? $hr = false; ?>
              <? foreach( $assignments as $assignment ): $assignment = $assignmentObject->load($assignment); ?>
                <?= $hr ? '<hr class="prepend-top" />' : '' ?>
                  <div class="span-4">
                    <a href="<?= site_url('freelance/assignments/view/'.$assignment->id) ?>" title="View Contract"><?= $assignment->job()->_html->title ?></a>
                  </div>
                  <div class="span-4 align-right last">
                    <strong>Status:</strong>
                    <?= $assignment->status() ?>
                  </div>
                  <div class="span-5">
                    Paid to Date: <?= money($assignment->paidToDate($this->auth_user)) ?>
                  </div>
                  <div class="span-3 align-right last">
                    <? if( $assignment->finalPaymentIsWithheld() ): ?>
                      <a class="span-3 button yellow" href="<?= site_url('freelance/assignments/feedback/'.$assignment->id) ?>">leave feedback!</a>
                    <? endif ?>
                  </div>
                  <div class="span-8 approval-profile-box" id="home_current_contracts">
                    <? if( $this->auth_user->isClient() )
                      {
                        $person = $assignment->provider();
                        $profileType = 'freelancer';
                      }
                      else
                      {
                        $person = $assignment->client();
                        $profileType = 'employer';
                      }
                    ?>
                    <a href="<?= site_url($profileType.'-profile/'.$person->_html->user_name) ?>"><img src="<?= $person->avatar() ?>" class="freelancer-avatar" width="40" height="40" /><?= $person->_html->displayName() ?></a>
                    <? $badge = $person->htwApproved() ?>
                    <? if ($badge): ?>
                      <img src="<?= $badge->small_url(); ?>" class="approval_badge" id="home_current_contracts"/>
                    <? endif ?>
                  </div>
                <? $hr = true; ?>
              <? endforeach ?>
          <? else: ?>
            You have no active contracts.
          <? endif ?>
          <div class="span-8">
            <a class="bottomLink append-bottom" href="<?= site_url('freelance/assignments') ?>">View Contracts</a>
          </div>
        </div>
      </div>
    <? endif; ?>
    <? if( $this->auth_user->hasCompleted('registration') ): // PAYMENTS ?>
      <div id="wgtPayments" class="portalBlock span-9">
        <div class="portalHeader">
          <h3>
            Payments
          </h3>
        </div>
        <div class="portalContent">
          <? if ($this->auth_user->isProvider() and count($this->auth_user->withdrawalMethods()) == 0): ?>
            <div class="urgent span-9">
              <a href="<?= site_url('financials/withdrawals/')?>">Add a withdrawal method now.</a>
            </div>
          <? elseif ($this->auth_user->isClient() and count($this->auth_user->paymentMethods()) == 0): ?>
            <div class="urgent span-9">
              <p>
                If you want to hire someone, you need a verified payment method.
              </p>
              <a href="<?= site_url('financials/payments/')?>">Please enter your payment method now.</a>
            </div>
          <? endif; ?>
          <table class="plain">
            <tr>
              <td>
                Balance:
              </td>
              <td>
                <?= money($this->auth_user->balance($now)) ?>
              </td>
            </tr>
            <? if ($this->auth_user->isProvider()): ?>
              <tr>
                <td>
                  Available for Withdrawal:
                </td>
                <td>
                  <?= money($this->auth_user->balance($now, 1)) ?>
                </td>
              </tr>
            <? elseif ($this->auth_user->isClient()): ?>
              <tr>
                <td>
                  Pending Transactions:
                </td>
                <td>
                  <?= money($this->auth_user->balance($now, 1)) ?>
                </td>
              </tr>
            <? endif; ?>
          </table>
          <a class="bottomLink append-bottom" href="<?= site_url('financials/') ?>">View Financial Activities</a>
        </div>
      </div>
    <? endif; // HELP ?>
    <div id="wgtHelp" class="portalBlock span-9">
      <div class="portalHeader span-9">
        <h3>
          Help Center
        </h3>
      </div>
      <div class="portalContent span-8">
        <ul>
          <li>
            <a href="http://hiretheworld.zendesk.com/entries/471006-what-is-hiretheworld" target="_blank">What is HiretheWorld?</a>
          </li>
          <li>
            <a href="http://hiretheworld.zendesk.com/entries/471302-what-should-i-sign-up-as" target="_blank">What should I sign up as?</a>
          </li>
          <li>
            <a href="http://hiretheworld.zendesk.com/entries/471364-how-can-i-can-contact-hiretheworld" target="_blank">How can I contact HiretheWorld?</a>
          </li>
          <? if ($this->auth_user->isProvider()): ?>
            <li>
              <a href="http://hiretheworld.zendesk.com/entries/472357-what-does-it-cost-to-be-freelancer" target="_blank">What does it cost to be freelancer?</a>
            </li>
            <li>
              <a href="http://hiretheworld.zendesk.com/entries/472458-i-won-how-do-i-get-paid" target="_blank">I won! How do I get paid?</a>
            </li>
            <li>
              <a href="http://hiretheworld.zendesk.com/entries/472466-as-a-design-freelancer-what-format-am-i-required-to-submit-entries-in" target="_blank">As a Design Freelancer, what format am I required to submit entries in?</a>
            </li>
          <? elseif ($this->auth_user->isClient()): ?>
            <li>
              <a href="http://hiretheworld.zendesk.com/entries/471372-does-hiretheworld-provide-a-legal-contract-for-contests-and-freelance-jobs" target="_blank">Does HiretheWorld provide a legal contract for contests and freelance jobs?</a>
            </li>
            <li>
              <a href="http://hiretheworld.zendesk.com/entries/471379-how-does-a-contest-work" target="_blank">How does a contest work?</a>
            </li>
            <li>
              <a href="http://hiretheworld.zendesk.com/entries/471447-how-can-i-ensure-that-my-contest-will-receive-a-lot-of-entries" target="_blank">How can I ensure that my contest will receive a lot of entries?</a>
            </li>
            <li>
              <a href="http://hiretheworld.zendesk.com/entries/472326-what-is-the-design-contest-guarantee" target="_blank">What is the Design Contest Guarantee?</a>
            </li>
          <? endif; ?>
        </ul>
        <a class="bottomLink" href="http://hiretheworld.zendesk.com/entries/481729-frequently-asked-questions" target="_blank">View All</a>
      </div>
    </div>
  </div>
</div>
<? endif ?>