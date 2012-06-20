<?
  $project->obj = $project->project_factory();

  $breadcrumbs = UserFilter::subcategoryBreadcrumbs($project->project_type, $project->project_subcategory_id);
  $breadcrumbStr = '';
  foreach ($breadcrumbs as $breadcrumb)
  {
    $url = site_url('browse/' . $breadcrumb->auto);

    $breadcrumbStr .= ($breadcrumbStr != '') ? ' &#187; ' : '';
    $breadcrumbStr.= "<a href=\"$url\">{$breadcrumb->text}</a>";
  }

  if ($project->project_type != $this->config->item('sites')->freelance)
  {
    // contests
    $contest_type_string = $project->obj->getContestTypeString();
    switch ($contest_type_string)
    {
      case 'Design Contest' :
        $icon_src = site_url('application/images/icon-contests-design.png');
        $icon_alt = $contest_type_string;
        $proj_url = createProjectURL($project->obj->id);
        $submit_url = site_url('designtourney/entries/add/' . $project->obj->id);
        break;
      case 'Idea Contest' :
        $icon_src = site_url('application/images/icon-contests-idea.png');
        $icon_alt = $contest_type_string;
        $proj_url = site_url('idea-contests/project/' . url_title($project->project_name) . '/brief/' . $project->obj->id);
        $submit_url = site_url('idea-contests/entries/add/' . $project->obj->id);
        break;
      case 'Video Contest' :
        $icon_src = site_url('application/images/icon-contests-video.png');
        $icon_alt = $contest_type_string;
        $proj_url = site_url('viral-contests/entries/' . url_title($project->project_name) . '/' . $project->obj->id);
        $submit_url = site_url('viral-contests/contests/upload-entry/' . $project->obj->id);
        break;
    }

  }
  else
  {
    // freelance
    if ($project->obj->isHourly())
    {
      $icon_src = site_url('application/images/icon-jobs-hourly.png');
      $icon_alt = 'Hourly Freelance Project';
    }
    elseif ($project->obj->isFixed())
    {
      $icon_src = site_url('application/images/icon-jobs-fixed.png');
      $icon_alt = 'Fixed Freelance Project';
    }
    elseif ($project->obj->isPerUnit())
    {
      $icon_src = site_url('application/images/icon-jobs-perunit.png');
      $icon_alt = 'Per Unit Freelance Project';
    }

  }

  // Hot or not public is set whenever unlock is set
  $dt_user->load($this->auth_user);

  if($project->project_type != $this->config->item('sites')->freelance)
    $show_hon = ( $project->obj->isHoNUnlocked() && ($project->obj->hot_or_not_public != NULL || ($project->obj->hot_or_not_designers != NULL && $dt_user->designedFor($project->obj))));
  else
    $show_hon = false;

  $isOpen = $user_filter->inStatusGroup('OPEN', $project->project_global_status);

  if($showStatus)
    $icon_alt = ($isOpen ? 'Open ' : 'Close ') . $icon_alt;

  $resultClasses = array();
  $featuredOverlay = '';

  $resultClasses[] = 'project-posting';
  if($showStatus)
    $resultClasses[] = $isOpen ? 'open' : 'closed';
  if ($project->project_featured and $isOpen)  {
    $featuredOverlay = '<div class="overlay">Featured</div>';
    $resultClasses[] = 'featured';
  }

  if ($project->project_display & SystemProject::$_DISPLAY_OPTIONS['highlight'] and $isOpen)
  {
    $resultClasses[] = 'highlight';
  }

  if( $show_hon )
  {
    $resultClasses[] = 'has-dj';
  }
?>
<div class="<?= implode(' ', $resultClasses) ?>"><?= $featuredOverlay ?>
  <?= form_hidden('expand-img', site_url('application/images/icon/expand.png')) ?>
  <?= form_hidden('collapse-img', site_url('application/images/icon/collapse.png')) ?>
  <? if ( $project->project_type != $this->config->item('sites')->freelance ): ?>
    <div class="title-box">
      <img src="<?= $icon_src ?>" alt="<?= $icon_alt ?>" title="<?= $icon_alt ?>" class="project-icon" />
      <a href="<?= $proj_url ?>" class="large"><?= $project->project_name ?></a>
      <?
        // handle NDA and SEE
        $lockText = '';
        if ($project->obj->has('nda'))
        {
          $lockText = 'NDA required';
        }

        if ($project->obj->has('see') && (!$this->auth_user->exists()))
        {
          $lockText .= ($lockText == '') ? '' : '; ';
          $lockText .= 'Log in required';
        }
      ?>
      <? if ($lockText != ''): ?>
        <img src="<?= site_url('application/images/job-locked.png') ?>" alt="<?= $lockText ?>" title="<?= $lockText ?>" class="lock-icon" />
      <? endif ?>
      <div class="small">
        <?= $breadcrumbStr ?>
      </div>
    </div>
    <div class="project-info">
      <div class="span-3-5 v-divider">
        <div class="small">
          <img src="<?= site_url('application/images/browse-icons-prize.png') ?>" alt="" />
          Prize
        </div>
        <div class="giant"><?= money($project->project_total, true) ?></div>
        </div>
      <div class="span-4 v-divider">
        <?
          // only use the first bit of remaining time
          if ($isOpen)
          {
            $remainingLabel = 'Time Remaining';
            $remainingTime = $project->obj->remainingTime();
            if (preg_match('/^(\d+)\s*(\w+)/', $remainingTime, $matches))
            {
              $remainingTime = "{$matches[1]} {$matches[2]}";
            }
          }
          else
          {
            $remainingLabel = 'Date Ended';
            $remainingTime = date('M j, Y', strtotime($project->obj->end_date()));
          }
        ?>
        <div class="small">
          <img src="<?= site_url('application/images/browse-icons-time.png') ?>" alt="" />
          <?= $remainingLabel ?>
        </div>
        <div class="giant"><?= $remainingTime ?></div>
      </div>
      <div class="span-2-5 last">
        <div class="small">
          <img src="<?= site_url('application/images/browse-icons-entries.png') ?>" alt="" />
          Entries
        </div>
        <div class="giant"><?= $project->obj->numberOfEntries(null, array('dt_entries.deleted' => 0)) ?></div>
      </div>
      <? if( !$this->auth_user->owns($project->obj) ): ?>
      <div class="span-2 last action-div">
        <? if( $show_hon ) : ?>
          <a href="<?= hot_or_not_share($project->obj, '') ?>" class="action small yellow align-right design-jury-btn">
            Design Jury Open<br />
            <span class="small">help rate the entries</span>
          </a>
        <? endif ?>
        <a href="<?= $isOpen ? $submit_url : $proj_url ?>" class="small action align-right span-2 submit-entry-btn <?= !$show_hon ? 'push-down' : '' ?> "><?= $isOpen ? 'Submit Entry' : 'View Contest' ?></a>
      </div>
      <? endif ?>
    </div>
    <div class="prepend-top last hidden public-description">
      <?= nl2br($project->obj->_html->public_description) ?>
    </div>
    <img src="<?= site_url('application/images/icon/expand.png') ?>" class="description-toggler" alt="" />
  <? else: ?>
    <div class="title-box">
      <img src="<?= $icon_src ?>" alt="<?= $icon_alt ?>" title="<?= $icon_alt ?>" class="project-icon" />
      <a href="<?= createFreelanceJobURL($project->obj->id) ?>" class="large"><?= $project->project_name ?></a>
      <div class="small">
        <?= $breadcrumbStr ?>
      </div>
    </div>
    <div class="project-info">
      <div class="span-3-5 v-divider">
        <div class="small">
          <img src="<?= site_url('application/images/browse-icons-prize.png') ?>" alt="" />Budget
        </div>
        <?
          $owner = $this->load->model_temp('htw_user', true);
          $owner->read($project->obj->owner_id);
        ?>
        <? if ($owner->hasVerifiedPaymentMethod()): ?>
          <div class="green giant">
            <?= money($project->obj->budget, true) ?>
            <? if ( $project->obj->isHourly() ): ?>
              <span class="hourly">/hr</span>
            <? elseif ($project->obj->isPerUnit() ): ?>
              <span class="hourly">/unit</span> <!-- has hourly class so it has the same visual style as /hr -->
            <? endif ?>
            <img src="<?= site_url('application/images/badges/PV-badge.png') ?>" alt="Verified" title="Payment Method Verified" class="payment-verified-icon" />
        <? else: ?>
          <div class="giant">
            <?= money($project->obj->budget, true) ?>
            <? if ( $project->obj->isHourly() ): ?>
              <span class="hourly">/hr</span>
            <? elseif ($project->obj->isPerUnit() ): ?>
              <span class="hourly">/unit</span> <!-- has hourly class so it has the same visual style as /hr -->
            <? endif ?>
        <? endif ?>
          </div>
      </div>
      <div class="span-4 v-divider">
        <div class="small">
          <img src="<?= site_url('application/images/browse-icons-time.png') ?>" alt="" />Publish Date
        </div>
        <div class="giant"><?= date('M j, Y', strtotime($project->project_date)) ?></div>
      </div>
      <div class="span-2-5 last">
        <div class="small">
          <img src="<?= site_url('application/images/browse-icons-entries.png') ?>" alt="" />Applicants
        </div>
        <div class="giant"><?= $project->obj->numberOfCandidates('active') ?></div>
      </div>
      <div class="span-2 last action-div">
      <? if( !$this->auth_user->owns($project->obj) ): ?>
        <? if( $isOpen ): ?>
          <? if( $this->auth_user->childModel('fr_user')->hasApplied($project->obj) ): ?>
            <a href="<?= site_url('freelance/applications/view') . '/'.$project->obj->id ?>" class="span-2 action link small prepend-half"><img src = "<?= site_url('/application/images/check.png') ?>" />Applied</a>
          <? else: ?>
            <a href="<?= site_url('freelance/applications/create') . '/'.$project->obj->id ?>" class="small action align-right span-2 apply-btn push-down">Apply</a>
          <? endif ?>
        <? else: ?>
          <a href="<?= createFreelanceJobURL($project->obj->id) ?>" class="small action align-right span-2">View Project</a>
        <? endif ?>
      <? endif ?>
      </div>
    </div>
    <div class="prepend-top hidden public-description">
      <?= nl2br($project->obj->_html->description) ?>
    </div>
    <img src="<?= site_url('application/images/icon/expand.png') ?>" class="description-toggler" alt="" />
  <? endif ?>
</div>