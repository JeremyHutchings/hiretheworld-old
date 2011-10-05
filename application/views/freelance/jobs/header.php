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


  
<div id="page-header" itemscope="itemscope" itemtype="http://schema.org/Event">
  <div id = "page-title" class = "container span-24">
    <h1 class="word-wrap">
      <?= $job->_html->title ?>
    </h1>
    <div class = "span-16">Posted by: 
      <span itemprop="performers" itemscope="itemscope" itemType="http://schema.org/Person">
        <a itemprop="url" rel="author" href="<?= site_url('employer-profile/'.$job->owner()->_html->user_name) ?>">
          <span itemprop="name"><?= $job->owner()->_html->displayName() ?></span></a>
      </span>
      <? if( $this->auth_user->canMessage($job->owner()) ): ?>
       ( <a href="#" id="send-message">Send Message</a> )
      <? endif ?>
       &nbsp; in &nbsp;
       <?= $job->subcategory()->category()->_html->name ?> &#62; 
       <?= $job->subcategory()->_html->name ?>
    </div> 
  </div>
  
    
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
            <a href="<?= site_url('employer-profile/'.$job->owner()->_html->user_name) ?>"><strong><? echo $job->owner()->_html->displayName(); ?></strong></a> wants to hire you for this job. Do you wish to accept the assignment?
          </div>
          <div style="padding-bottom:39px">
            <a href="<?= site_url('freelance/applications/hireConfirm/'.$job->id) ?>" class="action span-1">Yes</a>
            <a href="<?= site_url('freelance/applications/declineJobOffer/'.$job->id) ?>" class="action span-1 reject-offer withdraw">No</a>
          </div>
        </div>
      </div>
    </div>
  <? endif ?>
      
  <div id="status-bar"  class="frame toolbar grey span-23 append-bottom last">
    <table class="statusbar span-19 last">
      <thead>
        <tr>
          <th><span class="icon-prize">terms
          </span></th>
          <th><span class="icon-entries">applicants</span></th>
          <th class = "last-child"><span class="icon-time">applications deadline</span></th>
        </tr>
      </thead>    
      <tbody>
        <tr>
          <td><?= ($job->isFixed())? 'Fixed - ' : 'Hourly - ' ?><?= money($job->budget,true) ?></td>
          <td><?= $job->numberOfAssignments() ?></td>
          <td class = "last-child">
          <?= date('M d, Y', strtotime($job->estimated_end_date)) ?>
          </td>
        </tr>
      </tbody>
    </table>
  </div>

  <? // SUBNAVIGATION ?>
  <ul id="tabs" class="buttons dark-grey">
  
    <li class="first <?= ($page == 'brief')? 'current' :'' ?>">
      <a href = "<?= site_url('freelance/jobs/'.$job->id) ?>">Job Posting</a>
    </li>
    <? if ($this->auth_user->hasApplied($job)): ?>
    <li class="last <?= ($page == 'application')? 'current' :'' ?>">
        <a href = "<?= site_url('freelance/jobs/application/'.$job->id) ?>">Your Application</a>
    </li>
    <? elseif ($this->auth_user->owns($job)) :?>
    <li class="">
        <a href = "#">Applicants</a>
    </li>
    <li class="">
        <a href = "#">Invitations</a>
    </li>
    <li class="last ">
        <a href = "#">Rejected</a>
    </li>
    <? endif ?>
  </ul>

</div>