<div id="project-header">
  <div id="header-yellow">
    <div class="container">
      <h1 class="word-wrap span-15">
        <?= $job->_html->title ?>
      </h1>
      
      
      <? if( !$this->auth_user->loggedIn() ): ?>
      
        <a href="<?= site_url('users/register/?register_action=post-a-job') ?>" class="action-right right">Register and Post Your Job Now!</a>
      
      <? elseif ($this->auth_user->owns($job)): ?>
      
        <ul class="links right">
          <? if( $job->is('draft') ): ?>
            <li><a href="<?= HTW.'freelance/jobs/edit/'.$job->id ?>" class="update">Edit Job</a></li>
            <li><a href="<?= HTW.'freelance/jobs/delete/'.$job->id ?>" class="delete">Delete</a></li>
          <? elseif( $job->is('canceled') or $job->is('ended') ): ?>
            <li><a href="<?= HTW.'freelance/jobs/repost/'.$job->id ?>" class="repost">Repost</a></li>
          <? else: // pending and open ?>
            <li><a href="<?= HTW.'freelance/jobs/edit/'.$job->id ?>" class="update">Edit Job</a></li>
            <li><a href="<?= HTW.'freelance/jobs/cancel/'.$job->id ?>" class="close">Cancel Job</a></li>
            <? if( $job->private ): ?>
            <li><a href="<?= HTW.'freelance/jobs/changeVisibility/'.$job->id ?>" class="private">Make Public</a></li>
            <? else: ?>
            <li><a href="<?= HTW.'freelance/jobs/changeVisibility/'.$job->id ?>" class="private">Make Private</a></li>
            <? endif ?>
          <? endif ?>
        </ul>
      <? endif ?>
      <div class="span-9">
      <ul class="project-info">
        <li><strong>Posted by:&nbsp;&nbsp;
          <a itemprop = "url" href="<?= HTW.'employer-profile/'.$job->owner()->_html->user_name ?>" ><span itemprop="name"><?= $job->owner()->_html->displayName() ?></span></a>
          </strong>
            
        </li>
      </ul>
        
      </div>
      
      <div id="sub-tabs" class = "span-24">
      <? // SUBNAVIGATION ?>
      <ul>
        <li class=" <?= ($filter == 'description')? 'current':'' ?>">
          <a href="<?= site_url('freelance/jobs/view/'. $job->id) ?>" title="Job Brief">Brief</a>
        </li>
        <? if( $this->auth_user->isAdministrator() or $job->allowInterview($this->auth_user) ): ?>
          <li class="<?= ($filter == 'applicants')? 'current':'' ?>">
            <a href="<?= site_url('freelance/jobs/view/'. $job->id).'/applicants/active' ?>" title="Job Applicants">Applicants</a>
          </li>
          <li class="<?= ($filter == 'workroom')? 'current':'' ?>">

            <a href="<?= site_url('freelance/jobs/view/'. $job->id).'/workroom/hired' ?>" title="Work Room">Work Room</a>
          </li>
        <? elseif( $this->auth_user->hasApplied($job) ): ?>
          <li class="<?= ($filter == 'application')? 'current':'' ?>">
            <a href="<?= site_url('freelance/jobs/view/'. $job->id).'/application' ?>" title="Job Application">Application</a>
          </li>
        <? endif?>
      </ul>
    </div>
    </div>
  </div>
  <div class="container">
    <? if ($job->deleted): ?>
    <div class="span-17">
      <strong class="red big-text">This job is deleted</strong>
    </div>
    <? endif ?>

    
  
    <? // USER WAS HIRED FOR THIS JOB BUT NOT CONFIRMED ?>
    <? if( !$this->auth_user->owns($job) and isset($application) and $application->is('pending') ): ?>
      <div id="notification-message-container">
        <div class="notification-message-container notification-class-general">
          <div class="notification-message-content">
            <strong>Congratulations!</strong><br />
            <div class="span-17">
              <a href="<?= HTW.'employer-profile/'.$job->owner()->_html->user_name ?>"><strong><? echo $job->owner()->_html->displayName(); ?></strong></a> wants to hire you for this job. Do you wish to accept the assignment?
            </div>
            <div style="padding-bottom:39px">
              <a href="<?= HTW.'freelance/applications/hireConfirm/'.$job->id ?>" class="action span-1">Yes</a>
              <a href="<?= HTW.'freelance/applications/declineJobOffer/'.$job->id ?>" class="action span-1 reject-offer withdraw">No</a>
            </div>
          </div>
        </div>
      </div>
    <? endif ?>
    <? // EMPLOYER INCLUDED MESSAGE WHEN S/HE INVITED FREELANCER ?>
    <? if( isset($invMsg) ): ?>
      <div id="notification-message-container">
        <div class="notification-message-container notification-class-general">
          <a class="notification-message-x" href="#">X</a>
          <div class="notification-message-content">
            <strong>When <?= $job->owner()->_html->displayName() ?> invited you to apply for this job, they added the following message:</strong><br />
            <?= $invMsg ?>
          </div>
        </div>
      </div>
    <? endif ?>
    <div class="span-24 prepend-top">
      <div class="span-5"><strong>Category:</strong></div>
      <div class="span-4"><strong>Visibility:</strong></div>
      <div class="span-5"><strong><?= $job->type(); ?>:</strong></div>
      <? if ($job->isHourly()): ?>
        <div class="span-5"><strong>Estimated Delivery:</strong></div>
      <? elseif ($job->isFixed()): ?>
        <div class="span-5"><strong>Estimated Start Date:</strong></div>
      <? endif ?>
    </div>
    <div class="span-24">
      <div class="span-5">
        <?= $job->subcategory()->category()->_html->name ?>
        <br /><strong>Subcategory</strong>
        <br/><?= $job->subcategory()->_html->name ?>
      </div>
      <div class="span-4"><?= $job->visibility() ?>
      </div>
      <div class="span-5 big-text"><?= money($job->budget,true) ?></div>
      <? if ($job->isHourly()): ?>        
        <div class="span-5 append-4 last"><?= $job->duration() ?></div>
        <div class="span-5"><strong>Estimated Workload:</strong></div>
        <div class="span-5 append-4 last"><?= $job->workload() ?></div>
      <? elseif ($job->isFixed()): ?>
        <div class="span-5 append-4 last"><?= dateShort($job->estimated_start_date) ?></div>
        <div class="span-5"><strong>Estimated End Date:</strong></div>
        <div class="span-5 append-4 last"><?= dateShort($job->estimated_end_date) ?></div>
      <? endif ?>
    </div>
  </div>
</div>

  
<div id="content" class="container">
  <div class="span-24 prepend-top append-bottom last"><hr /></div>
    <div class="span-24">

    
    <? if ($this->auth_user->isAdministrator() or $job->allowInterview($this->auth_user) ): ?>
      
      <? if($filter == 'applicants') :?>
        <? $this->load->view('freelance/jobs/candidates') ?>
      <? endif ?>

      <? if($filter == 'workroom') :?>
        <? $this->load->view('freelance/jobs/workroom') ?>
      <? else: ?>
        <? $this->load->view('freelance/jobs/description') ?>
      <? endif ?>

    <? // FREELANCER APPLICATION VIEW ?>
    <? elseif( $this->auth_user->hasApplied($job) ): ?>
      <? if($filter == 'application') :?>
        <? $this->load->view('freelance/jobs/application') ?>
      <? else: ?>
        <? $this->load->view('freelance/jobs/description') ?>
      <? endif ?>
    <? $this->load->view('freelance/jobs/description') ?>    
    <? endif ?>

  </div>
</div>
