<? if( $owns and $edit ): ?>
  <a href="#" class="hidden action-tab span-7 append-bottom portfolio-upload last">Upload Items</a>
<? elseif( $owns and !$edit): ?>
  <a href="#" class="action-tab span-7 append-bottom last">Invite This Freelancer</a>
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
    <a href="#" class="action-tab span-7 append-bottom invite-button last">Invite This Freelancer</a>
    <div class="invited-message-box span-7 hidden">
      <a id="invited-x-text" class="invited-x" href="#">X</a>
    </div>
    <div class = "span-6 hidden append-bottom" id = "invite-box">
      <div class = "span-6 header-xlg ">Invite freelancer to work</div>
      <?= form_label('Project Opening', 'job_id', array('class'=>'span-6')) ?>
      <?= form_dropdown('job_id', $filteredJobs, '', 'class="span-6 append-bottom required"') ?>
      <?= form_hidden('candidate_id',$user->id) ?>
      <?= form_label('Message (Optional)', 'invite_msg', array('class'=>'span-6')) ?>
      <?= form_textarea('invite_msg','','class = "span-6 append" maxlength = "500"') ?>
      <div class = "span-7 prepend-top align-center">
        <div class = "span-3">
          <a href = "#" class = "action multi-click cancel-invitation">Cancel</a>
        </div>
        <div class = "span-3">
          <a href = "#" class = "action multi-click send-invitation">Invite</a>
        </div>
      </div>
      <div class = "prepend-3 span-7 hidden red" id = "disabled-tooltip">You can only invite freelancers once the project is approved.</div>
    </div>
  <? else: ?>
  <a href="<?=site_url('freelance/jobs/create')?>" class="action-tab span-7 append-bottom">Start a Project and Invite</a>
  <? endif ?>
<? endif ?>

<div id="checklist">
  <? if( $owns and $edit ): ?>
    <? $this->load->view('profile/checklist') ?>
  <? endif ?>
</div>

<div class ="span-7" id = "portfolio-sidebar-container">
  <? $this->load->view('profile/featuredPortfolio') ?>
</div>
