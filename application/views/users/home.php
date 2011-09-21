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

<? $participated = $this->dt_user->numberOfTourneysStarted() > 0 || $this->auth_user->numberOfJobs() > 0 ?>
<? $finished_part_1 = $this->auth_user->hasCompleted('registration') ?>
<? $finished_part_2 = $this->auth_user->minProfileCompleteness() ?>

<? if ( $this->auth_user->isProvider() and !( $participated or ( $finished_part_1 and $finished_part_2 ) ) ): // FREELANCER AFTER-REGISTRATION DASHBOARD ?>
  <div id="dashboard" class="container prepend-top">
    <div class="span-15">
      <div class="portalBlock span-15">
        <div class="portalHeader">
          <h3>Create your account!</h3>
        </div>
        <div class="portalContent">
          <p class="span-14">Complete Steps 1 and 2 to compete in HiretheWorld contests. Complete Step 3 to earn money on an hourly or contract basis.</p>
          <div class="span-14 part">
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
          <hr class="span-14" />
          <div class="span-14 part">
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
          <hr class="span-14" />
        </div>
      </div>
    </div>
  </div>
<? else: ?>
  <div id="dashboard" class="container prepend-top">
    <div class="span-15">
      <? if ( !$this->auth_user->hasCompleted('registration') ): // EMPLOYER AFTER-REGISTRATION DASHBOARD ?>
        <div class="portalBlock span-15">
          <div class="portalHeader">
            <h3><?= $this->auth_user->hasCompleted('contact') ? 'You\'re Almost Done!' : 'Thanks for Registering!' ?></h3>
          </div>
          <div class="portalContent">
            <p class="span-14">
              <? if ( $this->auth_user->hasCompleted('contact') and $this->dt_user->numberOfTourneysStarted() > 0 ): ?>
                Don't worry! Your contest has been successfully saved. We just need you to confirm your email before moving on to payment.
                This is done to ensure that you get your receipt. Please check your email inbox for our confirmation email!
              <? elseif ( $this->auth_user->hasCompleted('contact') and $this->auth_user->numberOfJobs() > 0 ): ?>
                Don't worry! Your job posting has been successfully saved. We just need you to confirm your email before publishing your job post.
                This is done to ensure that you will get the appropriate notifications when freelancers apply for your job. Please check your email inbox for our confirmation email!
              <? else: ?>
                Awesome! We have created an account for you but we'd love to know you a little better. Follow the links below to fill out your profile.
                (This will only take a minute of your time &mdash; we promise.) Once your profile is complete, you will be able to proceed with posting jobs and running contests.
              <? endif ?>
            </p>
            <div class="span-14">
              <ul class="checklist">
                <li class="<?= $this->auth_user->hasCompleted('company') ? 'done' : 'new' ?>">
                  <a href="<?= site_url('users/contact-information/home') ?>">Fill out your personal information.</a>
                </li>
                <li class="<?= $this->auth_user->confirmed ? 'done' : 'new' ?>">
                  <a href="#" id="confirm-email">Confirm your email address.</a>
                </li>
              </ul>
            </div>
          </div>
          <div class="portalFoot span-14">
            <? if ( $this->auth_user->isClient() ): ?>
              <a class="action" href="<?= site_url('designtourney/projects/new/')?>">Start a New Contest</a>
              <span class="divider"> or </span>
              <a class="action" href="<?= site_url('freelance/jobs/create/')?>">Post a New Job</a>
            <? elseif ( $this->auth_user->isProvider() ): ?>
              <a class="action" href="<?= site_url('browse/Design-Contests:(DESIGN)/')?>">View Current Contests</a>
              <span class="divider"> or </span>
              <a class="action" href="<?= site_url('freelance/jobs/browse-by-category/')?>">Search for Job</a>
            <? endif ?>
          </div>
        </div>
      <? else: // NOTIFICATIONS ?>
        <div class="portalBlock span-15">
          <div class="portalHeader">
            <h3>Latest Notifications</h3>
          </div>
          <div class="portalContent">
            <? if ( count( $notifications ) > 0 ): ?>
              <? foreach ( $notifications as $notification ): ?>
                <div class="<?= $notification->read ? '' : 'bold' ?>">
                  <a href="<?= site_url('notifications/delete/'.$notification->id.'/home') ?>" title="Delete Notification" class="span-1">
                    <img src="<?= site_url('application/images/icon/list-item-delete.png') ?>" />
                  </a>
                  <a href="<?= site_url('notification/'.$notification->id) ?>" title="view notification" class="notification span-10"><?= _htmltransform($notification->body) ?></a>
                  <div class="span-3 align-right">
                    <?= dateShort( $notification->date ) ?>
                  </div>
                </div>
                <hr class="span-14 prepend-top" />
              <? endforeach ?>
            <? else: ?>
              <p class="span-14">You have no new notifications.<p>
            <? endif ?>
            <div class="span-14 align-right append-bottom">
              <a href="<?= site_url('notifications') ?>">All Notifications</a>
              <span class="divider">|</span>
              <a href="<?= site_url('messages') ?>">Inbox</a>
            </div>
          </div>
        </div>
      <? endif ?>
      <div class="portalBlock span-15">
        <? if ( $this->auth_user->isProvider() ): // FREELANCER JOB APPLICATIONS ?>
          <div class="portalHeader">
            <h3>My Recent Job Applications</h3>
          </div>
          <div class="portalContent">
            <p class="span-3">Interviews:<br />Sent Applications:</p>
            <p class="span-11 bold">
              <a href="<?= site_url('freelance/applications/interviewing') ?>"><?= $fr_user->numberOfApplications('interviewing') ?></a><br />
              <a href="<?= site_url('freelance/applications/applied') ?>"><?= $fr_user->numberOfApplications('applied') ?></a>
            </p>
          </div>
          <div class="portalFoot span-14 align-right">
            <a href="<?= site_url('freelance/jobs/browse-by-category') ?>" class="action last">Search for Jobs</a>
          </div>
        <? else: // EMPLOYER JOB POSTINGS ?>
          <div class="portalHeader">
            <h3>My Recent Job Postings</h3>
          </div>
          <div class="portalContent">
            <? if ( count($jobs) > 0 ): ?>
              <? foreach ( $jobs as $job ): ?>
                <? $job = $jobObject->load($job) ?>
                <p class="span-9">
                  <a href="<?= site_url('freelance/jobs/'.$job->id) ?>" title="View Job Summary"><?= $job->_html->title ?></a><br />
                  Number of applicants:
                  <a href="<?= site_url('freelance/jobs/view/'.$job->id) ?>" title="View Applicants"><?= $job->numberOfCandidates() ?></a>
                </p>
                <p class="span-5"><strong><?= $job->visibility() ?></strong><br /><?= $job->status() ?></p>
              <? endforeach ?>
            <? else: ?>
              <p class="span-14">You haven't posted any new jobs recently.</p>
            <? endif ?>
          </div>
          <div class="portalFoot span-14 align-right">
            <a href="<?= site_url('contractors/browse-by-category') ?>" class="action silver">Search Contractors</a>
            <span class="divider">or</span>
            <a href="<?= site_url('freelance/jobs/create') ?>" class="action last">Post a New Job</a>
          </div>
        <? endif ?>
      </div>
      
      
      <div class="widget">

        <!-- Contest -->
        <div class="widget grey">
          <img class = "type" src="<?= site_url('application/images/widget/dashboard-widgets-contests.png')?>" />
          <h4>
            Contests I Am Managing 
          </h4>
          <span class = "status">(<?= count($dt_user->contests('Open')) ?> Open
          <div class="divide">&nbsp;</div>
          <?= count($dt_user->contests('Wrap Up')) ?> Wrap Up
          <div class="divide">&nbsp;</div>
          <?= count($dt_user->contests('Complete')) ?> Closed)</span>
          
          <div class ="down-arrow">
           
          </div>
        </div>

        
          <ul>
          <? if ( count($contests) > 0 ): ?>
            <div class = "dropdown">
            <table width = '100%'>
              <tr>
                <td class = "grey" width = '35%'>Title
                </td>
                <td><span class = "icon-entries-small grey">entries</span>
                </td>
                <td><span class = "icon-comments-small grey">comments</span>
                </td>
                <td colspan = '2'><span class = "icon-time-small grey">time remaining/date ended</span>
                </td>
              </tr>
              
              <tr>
                <td colspan = '5'>
                  <hr>
                </td>
              </tr>
              
              <? foreach($contests as $contest): $contest = $contestObject->load($contest) ?>
                <? if($dt_user->owns($contest)): // contests I am managing ?>
                  <tr>
                    <? $default_href = site_url(contest_uri($contest).'project/'.url_title($contest->name).'/entries/'.$contest->id) ?>
                    <td>
                      <? $short_name = $contest->_html->name ?>
                      <? if (strlen($short_name) > 25): ?>
                        <? $short_name = substr($short_name, 0, 25) . '...' ?>
                      <? endif ?>
                      <a class = "bluelink" href="<?= $default_href ?>"><?= $short_name ?></a>
                    </td>
                    
                    <td><span class = "bluetext">
                      <?= $contest->numberOfEntries() ?></span>
                    </td>
                    <td><span class = "bluetext"><?= $contest->commentsCount() ?></span>
                    </td>
                    <? if ( $contest->status('Open') ): ?>
                      <td class = "time"> <?= $contest->remainingTime() ?>
                      <? if ($contest->numberOfEntries() > 0): ?>
                        <a class="action yellow tiny" href="<?= site_url(contest_uri($contest).'entries/rate/'.$contest->id) ?>">rate your entries!</a>
                      <? endif ?>
                      </td>
                        
                      <td>
                        <span class = "icon-status-green icon-left status">Open</span>
                      </td>
                    <? elseif ($contest->status('Wrap Up')): ?> 
                      <td class = "time"> 0 
                        <? if (!$contest->winnersSelected() and $contest->numberOfEntries() > 0): ?>
                          <a class = "action yellow tiny" href = "<?= site_url(contest_uri($contest).'projects/wrap-up/'.$contest->id) ?>" >pick a winner!</a>
                        <? elseif( $contest->winnersSelected()): ?>
                          <? if(!$this->auth_user->rated($contest) and $contest->requiresRating())  : ?>
                          <a class="action yellow tiny" href="<?= site_url(contest_uri($contest).'projects/wrap-up/'.$contest->id) ?>">provide feedback</a>
                          <? endif ?>
                          
                        <? endif ?>
                      </td>
                      <td>
                        <span class = "icon-status-yellow icon-left status">Wrap-up</span>
                      </td>
                    <? elseif ($contest->status('Complete')): ?>
                      <td class = "time"> <?= dateShort($contest->end_date()) ?>
                      </td>
                      <td>
                        <span class = "icon-status-red icon-left status">Closed</span>
                      </td>
                    <? endif ?>
                  </tr>
                <? endif ?>
              <? endforeach ?>
              
              <tr>
                <td colspan = '5'>
                  <hr>
                </td>
              </tr>
            </table>
          </div>
        
  
        <? endif ?>
        </ul>
        <div class = "foot">
          <div class = "bluetext"><a href = "#" class = "bluelink">View All </a></div>
          <div class="divide">&nbsp;</div>
          <div class = "bluetext"><a class = "bluelink" href="<?= site_url('designtourney/projects/new/') ?>" class="action last">Start a New Contest</a></div>
        </div>
      </div>

      <p />
      
      <div class="widget">
        <!-- Job -->
        <div class="widget grey">
          <img class = "type" src="<?= site_url('application/images/widget/dashboard-widgets-jobs.png')?>" />
          <h4>
            Jobs I Am Managing 
          </h4>
          <span class = "status">(<?= $fr_user->numberOfJobs('open', true); ?> Open
          <div class="divide">&nbsp;</div>
          <?= $fr_user->numberOfJobs('closed', true); ?> Closed)</span>
          
          <div class ="down-arrow">
           
          </div>
        </div>

         
          <ul>
            <? if ( count($jobs) > 0 ): ?>
            <div class = "dropdown">
                <table width = '100%'>
                  <tr>
                    <td class = "grey" width = '35%'>
                      Title
                    </td>
                    <td><span class = "icon-entries-small grey">applicants</span>
                    </td>
                    <td colspan = '2' ><span class = "icon-time-small grey">status</span>
                    </td>
                  </tr>
                  
                 <tr>
                    <td colspan = '4'>
                      <hr>
                    </td>
                  </tr>
                  
                 
                    <? foreach ( $jobs as $job ): ?>
                      <? $job = $jobObject->load($job) ?>
                        <tr>
                          <td>
                            <? $short_name = $job->_html->title ?>
                              <? if (strlen($short_name) > 30): ?>
                                <? $short_name = substr($short_name, 0, 30) . '...' ?>
                              <? endif ?>
                            <a class = 'bluelink' href="<?= site_url('freelance/jobs/'.$job->id) ?>" title="View Job Summary"><?= $short_name ?></a><br />
                          </td>
                          <td><span class = "bluetext">
                            <?= $job->numberOfCandidates() ?></span>
                          </td>
                          
                          <td><span class = "time" width = '30%'>
                            <?= $job->status() ?></span>
                          </td>
                          
                          <? if($job->is('pending') or $job->isPrivate()) :?>
                            <td>
                            <span class = "icon-status-green icon-left status">Private</span>
                            </td>
                            
                          <? elseif ($job->is('open')) :?>
                            <td >
                            <span class = "icon-status-green icon-left status">Public</span>
                            </td>
                          <? else :?>
                            <td>
                              <span class = "icon-status-red icon-left status">Closed</span>
                            </td>
                          <? endif ?>
                    <? endforeach ?>

                  <tr>
                    <td colspan = '4'>
                      <hr>
                    </td>
                  </tr>
                </table>
              </div>
        <? endif ?>
        </ul>
        <div class = "foot">
          <div class = "bluetext"><a href = "#" class = "bluelink">View All </a></div>
          <div class="divide">&nbsp;</div>
          <div class = "bluetext"><a href = "<?= site_url('freelance/jobs/create/') ?>" class = "bluelink"> Post a New Job</a></div>
        </div>
      </div>
       
      <p />
      
      
      <div class="widget">

        <!-- Contest -->
        <div class="widget grey">
          <img class = "type" src="<?= site_url('application/images/widget/dashboard-widgets-contests.png')?>" />
          <h4>
            Contests Entries
          </h4>
          <span class = "status">(1 Open 
          <div class="divide">&nbsp;</div>
          1 Wrap Up
          <div class="divide">&nbsp;</div>
          3 Closed)</span>
          
          <div class ="down-arrow">
            
          </div>
        </div>

        
          <ul>
          <? if ( count($contests) > 0 ): ?>
            
            <div class = "dropdown">
            <table width = '100%'>
              <tr>
                <td class = "grey" width = '35%'>Title
                </td>
                <td><span class = "icon-entries-small grey">entries</span>
                </td>
                <td><span class = "icon-comments-small grey">comments</span>
                </td>
                <td colspan = '2'><span class = "icon-time-small grey">time remaining/date ended</span>
                </td>
              </tr>
              
              <tr>
                <td colspan = '5'>
                  <hr>
                </td>
              </tr>
              
              <? foreach($contests as $contest): $contest = $contestObject->load($contest) ?>
                <? if(!$dt_user->owns($contest)): // contests entries ?>
                  <tr>
                    <? $default_href = site_url(contest_uri($contest).'project/'.url_title($contest->name).'/entries/'.$contest->id) ?>
                    <td>
                      <? $short_name = $contest->_html->name ?>
                      <? if (strlen($short_name) > 30): ?>
                        <? $short_name = substr($short_name, 0, 30) . '...' ?>
                      <? endif ?>
                      <a class = "bluelink" href="<?= $default_href ?>"><?= $short_name ?></a>
                    </td>
                    
                    <td><span class = "bluetext">
                      <?= $contest->numberOfEntries() ?></span>
                    </td>
                    <td><span class = "bluetext"><?= $contest->commentsCount() ?></span>
                    </td>
                    <? if ( $contest->status('Open') ): ?>
                      <td><span class = "time"> <?= $contest->remainingTime() ?></span>
                      </td>
                      
                      <td>
                        <span class = "icon-status-green icon-left status">Open</span>
                      </td>
                    <? elseif ($contest->status('Wrap Up')): ?> 
                      <td class = "time"> 0 
                        <? if ($dt_user->wins($contest) ):  ?>
                          <? if(!$contest->fileUploaded()) :?>
                            
                            <a class="action yellow tiny" href="<?= site_url(contest_uri($contest).'projects/wrap-up/'.$contest->id) ?>">
                            
                              <?= $contest->getContestType() == category::$_TYPES['dt_project'] ? "upload files!" : "click here!" ?>
                             
                            </a>
                            
                            
                          <? elseif(!$this->auth_user->rated($contest) and $contest->requiresRating()) : ?>
                          <a class="action yellow tiny" href="<?= site_url(contest_uri($contest).'projects/wrap-up/'.$contest->id) ?>">
                          
                           <?= $contest->getContestType() == category::$_TYPES['dt_project'] ? "provide feedback!" : "click here!" ?>
                           
                          </a>
                          <? elseif(!$this->auth_user->rated($contest->owner())): ?>
                            <? if($contest->getContestType() == category::$_TYPES['dt_project']) :?>
                             Waiting for the contest holder to reply&nbsp;
                                <a class="action yellow tiny" href="<?= site_url(contest_uri($contest).'projects/wrap-up/'.$contest->id) ?>">
                            
                              upload more files!
                             
                            </a>
                            <? else: ?>
                             <a class="action yellow tiny" href="<?= site_url(contest_uri($contest).'projects/wrap-up/'.$contest->id) ?>">
                            
                             click here!
                             
                            </a>
                            <? endif ?>
                         <? endif ?>
              
                        <? endif ?>
                      </td>
                      <td>
                        <span class = "icon-status-yellow icon-left status">Wrap-up</span>
                      </td>
                    <? elseif ($contest->status('Complete')): ?>
                      <td class = "time"> <?= dateShort($contest->end_date()) ?>
                      </td>
                      <td>
                        <span class = "icon-status-red icon-left status">Closed</span>
                      </td>
                    <? endif ?>
                  </tr>
                <? endif ?>
              <? endforeach ?>
              
              <tr>
                <td colspan = '5'>
                  <hr>
                </td>
              </tr>
            </table>
          </div>
        <? endif ?>
        </ul>
        
        <div class = "foot">
          <div class = "bluetext"><a href = "#" class = "bluelink">View All </a></div>
          <div class="divide">&nbsp;</div>
          <div class = "bluetext"><a class = "bluelink" href="<?= site_url('browse/OPEN/') ?>" class="action last">Browse Jobs &#38; Contests</a></div>
        </div>
      </div>
      
      <p />
      
      <div class="widget">
        <!-- Job -->
        <div class="widget grey">
          <img class = "type" src="<?= site_url('application/images/widget/dashboard-widgets-jobs.png')?>" />
          <h4>
            My Job Applications
          </h4>
          <span class = "status">(1 Open 
          <div class="divide">&nbsp;</div>
          3 Closed)</span>
          
          <div class ="down-arrow">
            
          </div>
        </div>

         
          <ul>
            <? if ( count($jobs) > 0 ): ?>
            <div class = "dropdown">
                <table width = '100%'>
                  <tr>
                    <td class = "grey" width = '35%'>
                      Title
                    </td>
                    <td><span class = "icon-entries-small grey" width = '25%'>applicants</span>
                    </td>
                    <td colspan = '2'><span class = "icon-time-small grey" width = '35%'>status</span>
                    </td>
                  </tr>
                  
                 <tr>
                    <td colspan = '4'>
                      <hr>
                    </td>
                  </tr>
                  
                 
                    <? foreach ( $jobs as $job ): ?>
                      <? $job = $jobObject->load($job) ?>
                      <? if (!$fr_user->owns($job)) :?>
                        <tr>
                          <td>
                            <? $short_name = $job->_html->title ?>
                              <? if (strlen($short_name) > 30): ?>
                                <? $short_name = substr($short_name, 0, 30) . '...' ?>
                              <? endif ?>
                            <a href="<?= site_url('freelance/jobs/'.$job->id) ?>" title="View Job Summary"><?= $job->_html->title ?></a><br />
                          </td>
                          <td><span class = "bluetext">
                            <?= $job->numberOfCandidates() ?></span>
                          </td>
                          
                          <td><span class = "time">
                            <?= $job->status('short') ?></span>
                          </td>
                          
                          <? if($job->is('pending') or $job->isPrivate()) :?>
                            <td>
                            <span class = "icon-status-green icon-left status">Private</span>
                            </td>
                            
                          <? elseif ($job->is('open')) :?>
                            <td>
                            <span class = "icon-status-green icon-left status">Public</span>
                            </td>
                          <? else :?>
                            <td>
                              <span class = "icon-status-red icon-left status">Closed</span>
                            </td>
                          </tr>
                        <? endif ?>
                      <? endif ?>
                    <? endforeach ?>
                  
                 
                  
                  <tr>
                    <td colspan = '4'>
                      <hr>
                    </td>
                  </tr>
                </table>
              </div>
        <? endif ?>
        </ul>
        <div class = "foot">
          <div class = "bluetext"><a href = "#" class = "bluelink">View All </a></div>
          <div class="divide">&nbsp;</div>
          <div class = "bluetext"><a href = "<?= site_url('browse/OPEN/') ?>" class = "bluelink">Browse Jobs &#38; Contests</a></div>
        </div>
      </div>
      
      <div class="portalBlock span-15">
        <div class="portalHeader">
          <h3>My Recent Contests</h3>
        </div>
        <div class="portalContent">
          <? if ( count($contests) > 0 ): // RECENT CONTESTS ?>
            <? foreach($contests as $contest): $contest = $contestObject->load($contest) ?>
              <p class="span-9">
                <? $default_href = site_url(contest_uri($contest).'project/'.url_title($contest->name).'/entries/'.$contest->id) ?>
                <? if ( $contest->status('Open') ): ?>
                  <? if ( $contest->published() ): ?>
                    <a href="<?= $default_href ?>"><?= $contest->_html->name ?></a>
                  <? elseif ( $dt_user->owns($contest) ): ?>
                    <a href="<?= site_url(contest_uri($contest).'projects/preview/'.$contest->id) ?>"><?= $contest->_html->name ?></a>
                  <? endif ?>
                <? elseif ( $contest->status('Draft') and $dt_user->owns($contest) ): ?>
                  <? if( $contest->isType('dt_project') ): ?>
                    <a href="<?= site_url(contest_uri($contest).'projects/new/'.$contest->id) ?>"><?= $contest->_html->name ?></a>
                  <? else: ?>
                    <a href="<?= site_url(contest_uri($contest).'projects/create/'.$contest->project_type_id.'/'.$contest->budget_type_id.'/'.$contest->id) ?>"><?= $contest->_html->name ?></a>
                  <? endif ?>
                <? elseif ( $contest->status('Wrap Up') and $contest->winnersSelected() or $contest->status('Complete') ): ?>
                  <? if ( $dt_user->owns($contest) or $dt_user->wins($contest) ): ?>
                    <a href="<?= site_url(contest_uri($contest).'projects/wrap-up/'.$contest->id) ?>"><?= $contest->_html->name ?></a>
                  <? else: ?>
                    <a href="<?= $default_href ?>"><?= $contest->_html->name ?></a>
                  <? endif ?>
                <? elseif ( $contest->status('Wrap Up') ): ?>
                  <? if ( $dt_user->owns($contest) ): ?>
                    <a href="<?= site_url(contest_uri($contest).'entries/rate/'.$contest->id) ?>"><?= $contest->_html->name ?></a>
                  <? else: ?>
                    <a href="<?= $default_href ?>"><?= $contest->_html->name ?></a>
                  <? endif ?>
                <? else: ?>
                  <a href="<?= $default_href ?>"><?= $contest->_html->name ?></a>
                <? endif ?>
                <br />
                <? if( $this->auth_user->isClient() ): ?>
                  Number of entries:
                  <a href="<?= site_url(contest_uri($contest).'project/'.url_title($contest->name).'/entries/'.$contest->id) ?>"><?= $contest->numberOfEntries() ?></a>
                  <br />
                  <? if ( $contest->status('Open') and $contest->numberOfEntries() > 0 ): ?>
                    <a class="action yellow tiny" href="<?= site_url(contest_uri($contest).'entries/rate/'.$contest->id) ?>">rate your entries!</a>
                  <? endif ?>
                <? elseif ( $contest->status('Wrap Up') and $dt_user->wins($contest) ): ?>
                 <? //if($contest->requiresRating()) :?>
                  <? if(!$contest->fileUploaded()) :?>
                    <a class="action yellow tiny" href="<?= site_url(contest_uri($contest).'projects/wrap-up/'.$contest->id) ?>">
                    
                      <?= $contest->getContestType() == category::$_TYPES['dt_project'] ? "upload files!" : "click here!" ?>
                     
                    </a>
                    
                    
                  <? elseif(!$this->auth_user->rated($contest) and $contest->requiresRating()) : ?>
                  <a class="action yellow tiny" href="<?= site_url(contest_uri($contest).'projects/wrap-up/'.$contest->id) ?>">
                  
                   <?= $contest->getContestType() == category::$_TYPES['dt_project'] ? "provide feedback!" : "click here!" ?>
                   
                  </a>
                  <? elseif(!$this->auth_user->rated($contest->owner())): ?>
                    <? if($contest->getContestType() == category::$_TYPES['dt_project']) :?>
                     Waiting for the contest holder to reply&nbsp;
                        <a class="action yellow tiny" href="<?= site_url(contest_uri($contest).'projects/wrap-up/'.$contest->id) ?>">
                    
                      upload more files!
                     
                    </a>
                    <? else: ?>
                     <a class="action yellow tiny" href="<?= site_url(contest_uri($contest).'projects/wrap-up/'.$contest->id) ?>">
                    
                     click here!
                     
                    </a>
                    <? endif ?>
                    
                 
                  
                  <? //endif ?>
                 <? endif ?>
               <? endif ?>
              </p>
              <p class="span-5">
                <strong>Status:</strong>
                <? if ( $contest->status('Wrap Up') ): ?>
                  <span class="red"><?= $dt_user->wins($contest) ? 'Congrats! You Won!' : 'Wrap Up' ?></span>
                <? elseif ( $contest->status('Open') ): ?>
                  <? if ( !$contest->published() ): ?>
                    Draft
                  <? else: ?>
                    <? $date = diff($contest->end_date()) ?>
                    <span class="<?= $date->days < 1 ? 'red' : '' ?>">
                      <?= $date->days ?> d <?= $date->hours ?> h remaining
                    </span>
                  <? endif ?>
                <? elseif ($contest->status('Draft')): ?>
                  Draft
                <? else: ?>
                  Complete
                <? endif ?>
              </p>
            <? endforeach ?>
          <? else: ?>
            <p class="span-14">
              <?= $this->auth_user->isClient() ? 'You haven\'t started any contests recently.' : 'You\'re not participating in any contests right now.' ?>
            </p>
          <? endif ?>
        </div>
        <div class="portalFoot span-14 align-right">
          <? if ( $this->auth_user->isClient() ): ?>
            <a href="<?= site_url('designtourney/projects/new/') ?>" class="action last">Start a New Contest</a>
          <? elseif( $this->auth_user->isProvider() ): ?>
            <a href="<?= site_url('browse/Design-Contests:(DESIGN)') ?>" class="action last">View Current Contests</a>
          <? endif ?>
        </div>
      </div>
    </div>
    <div class="span-9 last">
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
      <? if ( $this->auth_user->hasCompleted('registration') ): // FREELANCER CONTRACTS ?>
        <div class="portalBlock span-9">
          <div class="portalHeader">
            <h3>Current Contracts</h3>
          </div>
          <div class="portalContent">
            <? if ( count($assignments) > 0 ): ?>
              <? foreach ( $assignments as $assignment ):?>
                <? $assignment = $assignmentObject->load($assignment) ?>
                <div class="span-6">
                  <a href="<?= site_url('freelance/assignments/view/'.$assignment->id) ?>"><?= $assignment->job()->_html->title ?></a><br />
                  <strong>Status: </strong><?= $assignment->status() ?><br />
                  <strong>Paid to Date: </strong><?= money($assignment->paidToDate($this->auth_user)) ?><br />
                  <a href="<?= site_url('freelance/assignments/view/'.$assignment->id).'/#message-form' ?>" title="Send Message">[Send Message]</a>
                  <? if( $this->auth_user->id == $assignment->job()->owner_id ): ?>
                  <a href="<?= site_url('freelance/assignments/view/'.$assignment->id) ?>" title="Manage Contract">[Manage Contract]</a>
                  <? endif ?>
                </div>
                <div class="span-2 align-center">
                  <? $person = $this->auth_user->isClient() ? $assignment->provider() : $assignment->client() ?>
                  <? $badge = $person->htwApproved() ?>
                  <? $type = $this->auth_user->isClient() ? 'freelancer-profile' : 'employer-profile' ?>
                  <a href="<?= site_url($type.'/'.$person->_html->user_name) ?>" class="profile">
                    <img src="<?= $person->avatar() ?>" class="avatar" />
                    <? if ( $badge ): ?>
                      <img src="<?= $badge->small_url() ?>" class="badge" />
                    <? endif ?>
                  </a>
                  <a href="<?= site_url($type.'/'.$person->_html->user_name) ?>"><?= $person->_html->displayName() ?></a>
                </div>
                <? if( $assignment->finalPaymentIsWithheld() ): ?>
                  <div class="span-8">
                    <a class="action yellow right" href="<?= site_url('freelance/assignments/feedback/'.$assignment->id) ?>">leave feedback!</a>
                  </div>
                <? endif ?>
                <hr class="span-8 prepend-top" />
              <? endforeach ?>
            <? else: ?>
              <p class="span-8">You have no active contracts.</p>
            <? endif ?>
            <div class="span-8 align-right append-bottom">
              <a href="<?= site_url('freelance/assignments') ?>">View Contracts</a>
            </div>
          </div>
        </div>
      <? endif ?>
      <? if ( $this->auth_user->hasCompleted('registration') ): // PAYMENTS ?>
        <div class="portalBlock span-9">
          <div class="portalHeader">
            <h3>Payments</h3>
          </div>
          <div class="portalContent">
            <? if ( $this->auth_user->isProvider() and count($this->auth_user->withdrawalMethods()) == 0 ): ?>
              <a class="span-8 red" href="<?= site_url('financials/withdrawals') ?>">Add a withdrawal method now.</a>
            <? elseif ( $this->auth_user->isClient() and count($this->auth_user->paymentMethods()) == 0 ): ?>
              <p class="span-8">If you want to hire someone, you need a verified payment method.</p>
              <a class="span-8" href="<?= site_url('financials/payments') ?>">Please enter your payment method now.</a>
            <? endif ?>
            <div class="span-8 append-bottom prepend-top">
              <div class="span-4">Balance:</div>
              <div class="span-4 last"><?= money($this->auth_user->balance($now)) ?></div>
              <div class="span-4">
                <?= $this->auth_user->isProvider() ? 'Available for Withdrawal:' : 'Pending Transactions:' ?>
              </div>
              <div class="span-4 last"><?= money($this->auth_user->balance($now, 1)) ?></div>
            </div>
            <div class="span-8 align-right append-bottom">
              <a href="<?= site_url('financials') ?>">View Financial Activities</a>
            </div>
          </div>
        </div>
      <? endif ?>
      <div class="portalBlock span-9">
        <div class="portalHeader">
          <h3>Help Center</h3>
        </div>
        <div class="portalContent">
          <ul>
            <li>
              <a href="http://hiretheworld.zendesk.com/entries/471006-what-is-hiretheworld" target="_blank">
                What is HiretheWorld?
              </a>
            </li>
            <li>
              <a href="http://hiretheworld.zendesk.com/entries/471302-what-should-i-sign-up-as" target="_blank">
                What should I sign up as?
              </a>
            </li>
            <li>
              <a href="http://hiretheworld.zendesk.com/entries/471364-how-can-i-can-contact-hiretheworld" target="_blank">
                How can I contact HiretheWorld?
              </a>
            </li>
            <? if ( $this->auth_user->isProvider() ): ?>
              <li>
                <a href="http://hiretheworld.zendesk.com/entries/472357-what-does-it-cost-to-be-freelancer" target="_blank">
                  What does it cost to be freelancer?
                </a>
              </li>
              <li>
                <a href="http://hiretheworld.zendesk.com/entries/472458-i-won-how-do-i-get-paid" target="_blank">
                  I won! How do I get paid?
                </a>
              </li>
              <li>
                <a href="http://hiretheworld.zendesk.com/entries/472466-as-a-design-freelancer-what-format-am-i-required-to-submit-entries-in" target="_blank">
                  As a Design Freelancer, what format am I required to submit entries in?
                </a>
              </li>
            <? else: ?>
              <li>
                <a href="http://hiretheworld.zendesk.com/entries/471372-does-hiretheworld-provide-a-legal-contract-for-contests-and-freelance-jobs" target="_blank">
                  Does HiretheWorld provide a legal contract for contests and freelance jobs?
                </a>
              </li>
              <li>
                <a href="http://hiretheworld.zendesk.com/entries/471379-how-does-a-contest-work" target="_blank">
                  How does a contest work?
                </a>
              </li>
              <li>
                <a href="http://hiretheworld.zendesk.com/entries/471447-how-can-i-ensure-that-my-contest-will-receive-a-lot-of-entries" target="_blank">
                  How can I ensure that my contest will receive a lot of entries?
                </a>
              </li>
              <li>
                <a href="http://hiretheworld.zendesk.com/entries/472326-what-is-the-design-contest-guarantee" target="_blank">
                  What is the Design Contest Guarantee?
                </a>
              </li>
            <? endif ?>
          </ul>
          <div class="span-8 align-right append-bottom">
            <a href="http://hiretheworld.zendesk.com/entries/481729-frequently-asked-questions" target="_blank">View All</a>
          </div>
        </div>
      </div>
    </div>
  </div>
<? endif ?>
