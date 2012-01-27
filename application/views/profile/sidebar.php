<? if($owns and $edit): ?>
  <a href="#" class="hidden action-tab span-7 append-bottom portfolio-upload">Upload Items</a>
<? elseif( $owns and !$edit): ?>
  <a href="#" class="action-tab span-7 append-bottom">Invite This Contractor</a>
<? else: ?>
  <?
    // manually create the dropdown list here because we want to exclude users who have withdrawn
    $filteredJobs = array();
    foreach ($openJobs as $k => $v)
      if ( !isset($openRestrictedJobs[$k]) )
      {
        $filteredJobs[$k] = $v;
      }
      elseif ( !in_array($user->id, $openRestrictedJobs[$k]) )
      {
        if ( !isset($openRestrictedJobs[$k]) )
        {
          $filteredJobs[$k] = $v;
        }
        elseif ( !in_array($user->id, $openRestrictedJobs[$k]) )
        {
          $filteredJobs[$k] = $v;
        }
      }
  ?>
  <? if(count($filteredJobs) > 1): ?>
    <a href="#" class="action-tab span-7 append-bottom invite-button">Invite This Contractor</a>
    <div class="invited-message-box span-7 hidden">
      <a id="invited-x-text" class="invited-x" href="#">X</a>
    </div>
    <div class = "span-6 hidden append-bottom" id = "invite-box">
      <div class = "span-6 header-xlg ">Invite contractor to work</div>
      <?= form_label('Job Opening', 'job_id', array('class'=>'span-6')) ?>
      <?= form_dropdown('job_id', $filteredJobs, '', 'class="span-6 append-bottom required"') ?>
      <?= form_hidden('candidate_id',$user->id) ?>
      <?= form_label('Message (Optional)', 'invite_msg', array('class'=>'span-6')) ?>
      <?= form_textarea('invite_msg','','class = "span-6 append" maxlength = "500"') ?>
      <div class = "span-7 prepend-top align-center">
        <div class = "span-3">
          <a href = "#" class = "action cancel-invitation">Cancel</a>
        </div>
        <div class = "span-3">
          <a href = "#" class = "action send-invitation">Invite</a>
        </div>
      </div>
      <div class = "prepend-3 span-7 hidden red" id = "disabled-tooltip">You can only invite contractors once the job is approved.</div>
    </div>
  <? else: ?>
  <a href="<?=site_url('freelance/jobs/create')?>" class="action-tab span-7 append-bottom">Post a Job and Invite</a>
  <? endif ?>
<? endif ?>

<div id="checklist">
  <? if($owns and $edit)
       $this->load->view('profile/checklist') ?>
</div>

<? if ( count($portfolioObj->all($user)) > 0 ): ?>
  <div class ="span-7 portfolio" id = "sidebar-container">
    <div class = "span-7 header-lg header">
      <div class = "prepend-half">Portfolio</div>
    </div>
    <div class="span-7 align-center last">
      <? $featuredItem = portfolio::featuredItem($user); ?>
      <!-- <ul>
        <li class="portfolioPlaceholder"></li>
        <li class="portfolioPlaceholder"></li>
        <li class="portfolioPlaceholder"></li>
        <li class="portfolioPlaceholder"></li>
      </ul> -->

      <div class = "portfolioFrame center prepend-top">
        <? if( $featuredItem->exists() ): ?>
          <img src="<?= get_link($this->config->item('container_bucket'),portfolio::$_FILE_THUMB_BUCKET.'/'.$featuredItem->id.'.png') ?>"  class="portfolioFeatured" />
        <? endif ?>
      </div>
    </div>
    <div class="span-6 align-right last prepend-third">
      <a href="#" class = "view-tabs" id = "portfolio">
      <b>View entire Portfolio</b>
      </a>
    </div>
  </div>
<? endif ?>