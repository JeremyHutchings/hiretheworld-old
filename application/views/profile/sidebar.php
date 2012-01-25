<!-- <a href="#" class="icon-facebook">Share on Facebook</a>
<a href="#" class="icon-twitter">Share On Twitter</a> -->
<? if($owns and $edit): ?>
  <a href="<?= site_url('profile/'.$user->user_name.'/true') ?>" class="action span-6 append-bottom">Preview Your Profile</a>
<? elseif( $owns and !$edit): ?>
  <a href="<?= site_url('profile/'.$user->user_name) ?>" class="action span-6 append-bottom">Edit Your Profile</a>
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
    <a href="#" class="action span-6 append-bottom invite-button">Invite This Contractor</a>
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
  <a href="<?=site_url('freelance/jobs/create')?>" class="action span-6 append-bottom">Post a Job and Invite</a>
  <? endif ?>
<? endif ?>

<div id="checklist">
  <? if($owns and $edit)
       $this->load->view('profile/updateChecklist') ?>
</div>

<? if ( $edit or ( count($portfolioObj->all($user)) > 0 ) ): ?>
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
<? $feedback = $user->feedbackFull() ?>
<? if ( $edit or ( !empty($feedback) ) ): ?>
  <div class ="span-7 prepend-top feedback" id = "sidebar-container">
    <div class = "span-7 header-lg header">
      <div class = "left15">Feedback &#38; History</div>
    </div>

      <? if(empty($feedback)): ?>
      <div class="span-7 last left15 prepend-top append-bottom">
        <div class='span-7 last'>
          This user has not received any feedback
        </div>
      </div>
      <? else: ?>
      <div class="span-7 last left15 prepend-top">
        <div class='span-7 last'>
          <? $feedback = $user->feedbackFull() ?>
          <? foreach ($feedback as $cur): ?>
            <div itemscope="itemscope" itemtype="http://schema.org/AggregateRating" class="span-7 last">
              <div itemprop="name" class="span-3 last"><?= _htmltransform($cur->name) ?></div>
              <div class="span-3 align-right"><?= starRating(round($cur->value)) ?></div>
              <meta itemprop="ratingValue" content="<?= round($cur->value) ?>" />
              <meta itemprop="bestRating" content="5" />
              <meta itemprop="reviewCount" content="<?= round($cur->rating_count) ?>" />
            </div>
          <? endforeach ?>
        </div>
      </div>
      <div class="span-6 align-right last prepend-small append-bottom">
        <a href="#"  class = "view-tabs" id = "feedback">
        <b>View All Feedback &#38; History</b>
        </a>
      </div>
      <? endif ?>



    <div class="span-7 last left15">
        <div class="span-3 last bold">Contests Won</div>
        <div class="span-3 last align-right bold"><?= $dt_user->numberOfTourneysWon() ?></div>
        <hr>
        <div class="span-3 last bold">Jobs Completed</div>
        <div class="span-3 last align-right bold"><?= $fr_user->numberOfAssignments('completed') ?></div>
        <hr>
        <div class="span-3 last">Member Since</div>
        <div class="span-3 last align-right"><?= dateShort($user->registration_date) ?></div>
        <hr>
        <div class="span-3 last">Last Worked</div>
        <div class="span-3 last align-right"><?= dateShort($user->last_active) ?></div>
        <hr>
        <div class="span-3 last">Active Assignments</div>
        <div class="span-3 last align-right"><?= $fr_user->numberOfAssignments('in progress') ?></div>
        <hr>
        <div class="span-3 last">Total Earned</div>
        <div class="span-3 last align-right"><?= money($user->totalEarned()) ?></div>
      </div>
    </div>
<? endif ?>