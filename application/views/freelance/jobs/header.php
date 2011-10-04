<? // POP-UP MESSAGE WINDOW ?>
<div id="message-box" class="hidden">
  <form id="message-form" method="post" action="<?= site_url('messages/send') ?>" enctype="multipart/form-data">
    <div class="span-3">
      <?= form_label('Subject','subject') ?>
    </div>
    <div class="span-6 last">
      <?= form_input('subject','','class="span-6 last required"') ?>
    </div>
    <div class="span-9 last">
      <?= form_textarea('body','','class="span-9 last required"') ?>
    </div>
    <div class="span-3">
      <?= form_label('Attachment') ?>
    </div>
    <div class="span-6 last">
      <?= form_upload('attachment') ?>
    </div>
    <?= form_hidden('receiver_name',$job->owner()->_html->displayName()) ?>
    <?= form_hidden('receiver_id',$job->owner()->id) ?>
    <?= form_hidden('ajax','1') ?>
  </form>
</div>

<div id="project-header">
  
    <div class="container">


      
      
      
      <? if( !$this->auth_user->loggedIn() ): ?>
      
        <a href="<?= site_url('users/register/?register_action=post-a-job') ?>" class="action-right right">Register and Post Your Job Now!</a>
      
      <? elseif ($this->auth_user->owns($job)): ?>
      
        <ul class="links right">
          <? if( $job->is('draft') ): ?>
            <li><a href="<?= site_url('freelance/jobs/edit/'.$job->id) ?>" class="update">Edit Job</a></li>
            <li><a href="<?= site_url('freelance/jobs/delete/'.$job->id) ?>" class="delete">Delete</a></li>
          <? elseif( $job->is('canceled') or $job->is('ended') ): ?>
            <li><a href="<?= site_url('freelance/jobs/repost/'.$job->id) ?>" class="repost">Repost</a></li>
          <? else: // pending and open ?>
            <li><a href="<?= site_url('freelance/jobs/edit/'.$job->id) ?>" class="update">Edit Job</a></li>
            <li><a href="<?= site_url('freelance/jobs/cancel/'.$job->id) ?>" class="close">Cancel Job</a></li>
            <? endif ?>
            <? if( $job->private ): ?>
            <li><a href="<?= site_url('freelance/jobs/changeVisibility/'.$job->id) ?>" class="private">Make Public</a></li>
            <? else: ?>
            <li><a href="<?= site_url('freelance/jobs/changeVisibility/'.$job->id) ?>" class="private">Make Private</a></li>
            <? endif ?>
        </ul>
      <? endif ?>

      <? if( $job->file()->exists() ): ?>
        <div class="span-17">
          <?= form_label('Attachment') ?><br/>
          <a href="<?= $job->file()->link() ?>" title="file"><?= $job->file()->name ?></a>
        </div>

      <? endif?>
      
      
      
      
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
    </div>
    <? endif ?>

    <? // FREELANCER APPLICATION VIEW ?>
    <? if( $this->auth_user->hasApplied($job) ): ?>
      <div class="span-24 last header-xlg"><strong>Your Application</strong></div>
      <div class="span-23 box last prepend-top">
        <div id="applicationCover" class="span-16">
          <div class="span-16 header-lg">Cover Letter:</div>
          <div class="span-16 header-sm"><?= nl2br($application->_html->cover_letter) ?></div>
          <? if( $application->file()->exists() ): ?>
          <div class="span-16 last header-sm">
            <a href="<?= $application->file()->link() ?>" title="file">
              <?= $application->file()->name ?>
            </a>
          </div>
          <? endif ?>
        </div>
      </div>
    <? endif ?>
    
    <div class="span-24">
    <div id = "page-title" class = "container span-24">
    <h1 class="word-wrap span-15">
        <?= $job->_html->title ?>
      </h1>
      </div>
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
          <div id="status-bar"  class="frame toolbar grey span-23 append-bottom last">
    <? // ACTION LINKS ?>
    <ul>
    
      <li><a href="#" id="showStats" class="icon-statistics statistics">Show Statistics</a></li>
   
   
        <li><a href="#" id="vote" class="mail icon-colleagues" rel="#ask_div">Ask Your Colleagues</a></li>
        
        <li><a href="#" class="close icon-delete">Close Contest Early</a></li>
      
    </ul>
    
    <table class="statusbar span-19 last">
      <thead>
        <tr>
          <th><span class="icon-prize">prize</span></th>
          <th><span class="icon-entries">entries</span></th>
          <th><span class="icon-time">time remaining</span></th>
          <th class="last-child"><span class="icon-rated">last rated</span></th>
        </tr>
      </thead>    
      <tbody>
        <tr>
          <td>123</td>
          <td>11331</td>
          <td>131313133</td>
          <td class = "last-child">
          
            Not rated yet
          
          </td>
        </tr>
      </tbody>
    </table>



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
    </div>
  </div>
</div>