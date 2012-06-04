<? if (!isset($embedded)): ?>
<html>
  <head>
  </head>
<body>
<? endif ?>
<?= form_hidden('expand-img', site_url('application/images/icon/expand.png')) ?>
<?= form_hidden('collapse-img', site_url('application/images/icon/collapse.png')) ?>
<!-- BEGIN CONTENT -->
<?
  // redirect to the 'real' page if this is a page fragment 'landing'
  // page
  $per_page = $this->input->get('per_page');
  $per_page = ($per_page) ? '?per_page=' . $per_page : '';
  $action = site_url('browse') . $per_page;
?>
<? if (empty($filter) && empty($username)): ?>
<form class="hidden" id="re-render-form" action="<?= $action ?>" method="post">
  <?= form_hidden('json_data', $postdata) ?>
</form>
<? endif ?>
<script>
  if (document.getElementById('ie7-compat-dummy') == null)
  {
    <? if (!empty($filter)): ?>
      location.replace("<?= site_url('browse/' . $username . '/' . $filter . $per_page) ?>");
    <? elseif (!empty($username)): ?>
      location.replace("<?= site_url('browse/' . $username . $per_page) ?>");
    <? else: ?>
      document.getElementById('re-render-form').submit();
    <? endif ?>
  }
</script>
<div id="post-data" class="hidden"><?= $postdata ?></div>
<div id="this-page" class="hidden"><?= $thispage ?></div>
<div class="span-14 append-bottom" id="results">
  <? if (!empty($projects)): ?>
    <div class="expand-buttons last">
      <a href="#" class="action multi-click small expand-all">Expand All</a>
      <a href="#" class="action multi-click small last collapse-all">Collapse All</a>
      <? if ($resultCount == 1): ?>
        <span class="results"><?= $resultCount ?> Result</span>
      <? else: ?>
        <span class="results"><?= $resultCount ?> Results</span>
      <? endif ?>
    </div>
    <div class="span-7 align-right last">
      <div class="pagination right"><?= $links ?></div>
    </div>
  <? else: ?>
    <?
      $subscribe_link = '';
      if( !$this->auth_user->hasSubscribed( $user_filter, 50004 ) )
      {
        $sub_icon = '<img src="'.site_url('application/images/icon/list-item-email.png').'" alt="subscribed" title="You are receiving email notifications for this filter." class="sub-icon" />';

        $subscribe_link = '<a href="'. site_url('subscriptions/add/UserFilter/50004/'.$user_filter->id) .'" class="subscribe-button">'. $sub_icon .' Email me when something shows up</a>';
      }
    ?>
    <div id="no-results">
      <span>Sorry, we currently don't have any projects or contests that match this filter.</span>
      <? if ($this->auth_user->exists()): ?>
        <span>If you give it a name and save it for later, we can email you when something shows up.</span>
      <? endif ?>
      <? if( empty($search_term) ): ?>
        <div id="sub-link">
          <?= form_open('sub-push-form') ?>
            <?= $subscribe_link ?>
          <?= form_close() ?>
      <? endif ?>
      </div>
    </div>
  <? endif ?>
  <? $dt_user = $this->load->model_temp('dt_user', true); ?>
  <? foreach ( $projects as $proj ): ?>
    <?
      $proj = $system_project->load($proj);
      $proj->obj = $proj->project_factory();

      $breadcrumbs = UserFilter::subcategoryBreadcrumbs($proj->project_type, $proj->project_subcategory_id);
      $breadcrumbStr = '';
      foreach ($breadcrumbs as $breadcrumb)
      {
        $url = site_url('browse/' . $breadcrumb->auto);

        $breadcrumbStr .= ($breadcrumbStr != '') ? ' &#187; ' : '';
        $breadcrumbStr.= "<a href=\"$url\">{$breadcrumb->text}</a>";
      }

      if ($proj->project_type != $this->config->item('sites')->freelance)
      {
        // contests
        $contest_type_string = $proj->obj->getContestTypeString();
        switch ($contest_type_string)
        {
          case 'Design Contest' :
            $icon_src = site_url('application/images/icon-contests-design.png');
            $icon_alt = $contest_type_string;
            $proj_url = createProjectURL($proj->obj->id);
            $submit_url = site_url('designtourney/entries/add/' . $proj->obj->id);
            break;
          case 'Idea Contest' :
            $icon_src = site_url('application/images/icon-contests-idea.png');
            $icon_alt = $contest_type_string;
            $proj_url = site_url('idea-contests/project/' . url_title($proj->project_name) . '/brief/' . $proj->obj->id);
            $submit_url = site_url('idea-contests/entries/add/' . $proj->obj->id);
            break;
          case 'Video Contest' :
            $icon_src = site_url('application/images/icon-contests-video.png');
            $icon_alt = $contest_type_string;
            $proj_url = site_url('viral-contests/entries/' . url_title($proj->project_name) . '/' . $proj->obj->id);
            $submit_url = site_url('viral-contests/contests/upload-entry/' . $proj->obj->id);
            break;
        }

      }
      else
      {
        // freelance
        if ($proj->obj->isHourly())
        {
          $icon_src = site_url('application/images/icon-jobs-hourly.png');
          $icon_alt = 'Hourly Freelance Project';
        }
        elseif ($proj->obj->isFixed())
        {
          $icon_src = site_url('application/images/icon-jobs-fixed.png');
          $icon_alt = 'Fixed Freelance Project';
        }
        elseif ($proj->obj->isPerUnit())
        {
          $icon_src = site_url('application/images/icon-jobs-perunit.png');
          $icon_alt = 'Per Unit Freelance Project';
        }

      }

      // Hot or not public is set whenever unlock is set
      $dt_user->load($this->auth_user);

      if($proj->project_type != $this->config->item('sites')->freelance)
        $show_hon = ( $proj->obj->isHoNUnlocked() && ($proj->obj->hot_or_not_public != NULL || ($proj->obj->hot_or_not_designers != NULL && $dt_user->designedFor($proj->obj))));
      else
        $show_hon = false;

      $isOpen = $user_filter->inStatusGroup('OPEN', $proj->project_global_status);
      $icon_alt = ($isOpen ? 'Open ' : 'Close ') . $icon_alt;

      $resultClasses = array();
      $featuredOverlay = '';

      $resultClasses[] = 'result';
      $resultClasses[] = $isOpen ? 'open' : 'closed';
      if ($proj->project_featured and $isOpen)  {
        $featuredOverlay = '<div class="overlay">Featured</div>';
        $resultClasses[] = 'featured';
      }

      if ($proj->project_display & SystemProject::$_DISPLAY_OPTIONS['highlight'] and $isOpen)
      {
        $resultClasses[] = 'highlight';
      }

      if( $show_hon )
      {
        $resultClasses[] = 'has-dj';
      }
    ?>
    <div class="<?= implode(' ', $resultClasses) ?>"><?= $featuredOverlay ?>
      <? if ( $proj->project_type != $this->config->item('sites')->freelance ): ?>
        <div class="span-13">
          <img src="<?= $icon_src ?>" alt="<?= $icon_alt ?>" title="<?= $icon_alt ?>" class="project-icon" />
          <a href="<?= $proj_url ?>" class="large"><?= $proj->project_name ?></a>
          <?
            // handle NDA and SEE
            $lockText = '';
            if ($proj->obj->has('nda'))
            {
              $lockText = 'NDA required';
            }

            if ($proj->obj->has('see') && (!$this->auth_user->exists()))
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
        <div class="span-13 prepend-top">
          <div class="span-3-5 v-divider">
            <div class="small">
              <img src="<?= site_url('application/images/browse-icons-prize.png') ?>" alt="" />
              Prize
            </div>
            <div class="giant"><?= money($proj->project_total, true) ?></div>
            </div>
          <div class="span-4 v-divider">
            <?
              // only use the first bit of remaining time
              if ($isOpen)
              {
                $remainingLabel = 'Time Remaining';
                $remainingTime = $proj->obj->remainingTime();
                if (preg_match('/^(\d+)\s*(\w+)/', $remainingTime, $matches))
                {
                  $remainingTime = "{$matches[1]} {$matches[2]}";
                }
              }
              else
              {
                $remainingLabel = 'Date Ended';
                $remainingTime = date('M j, Y', strtotime($proj->obj->end_date()));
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
            <div class="giant"><?= $proj->obj->numberOfEntries(null, array('dt_entries.deleted' => 0)) ?></div>
          </div>
          <? if( !$this->auth_user->owns($proj->obj) ): ?>
          <div class="span-2 last action-div">
            <? if( $show_hon ) : ?>
              <a href="<?= hot_or_not_share($proj->obj, '') ?>" class="action small yellow align-right design-jury-btn">
                Design Jury Open<br />
                <span class="small">help rate the entries</span>
              </a>
            <? endif ?>
            <a href="<?= $isOpen ? $submit_url : $proj_url ?>" class="small action align-right span-2 submit-entry-btn <?= !$show_hon ? 'push-down' : '' ?> "><?= $isOpen ? 'Submit Entry' : 'View Contest' ?></a>
          </div>
          <? endif ?>
          <div class="prepend-top span-13 last hidden public-description">
            <?= nl2br($proj->obj->_html->public_description) ?>
          </div>
          <img src="<?= site_url('application/images/icon/expand.png') ?>" class="description-toggler" alt="" />
        </div>
      <? else: ?>
        <div class="span-13">
          <img src="<?= $icon_src ?>" alt="<?= $icon_alt ?>" title="<?= $icon_alt ?>" class="project-icon" />
          <a href="<?= createFreelanceJobURL($proj->obj->id) ?>" class="large"><?= $proj->project_name ?></a>
          <div class="small">
            <?= $breadcrumbStr ?>
          </div>
        </div>
        <div class="span-13 prepend-top">
          <div class="span-3-5 v-divider">
            <div class="small">
              <img src="<?= site_url('application/images/browse-icons-prize.png') ?>" alt="" />Budget
            </div>
            <?
              $owner = $this->load->model_temp('htw_user', true);
              $owner->read($proj->obj->owner_id);
            ?>
            <? if ($owner->hasVerifiedPaymentMethod()): ?>
              <div class="green giant">
                <?= money($proj->obj->budget, true) ?>
                <? if ( $proj->obj->isHourly() ): ?>
                  <span class="hourly">/hr</span>
                <? elseif ($proj->obj->isPerUnit() ): ?>
                  <span class="hourly">/unit</span> <!-- has hourly class so it has the same visual style as /hr -->
                <? endif ?>
                <img src="<?= site_url('application/images/badges/PV-badge.png') ?>" alt="Verified" title="Payment Method Verified" class="payment-verified-icon" />
            <? else: ?>
              <div class="giant">
                <?= money($proj->obj->budget, true) ?>
                <? if ( $proj->obj->isHourly() ): ?>
                  <span class="hourly">/hr</span>
                <? elseif ($proj->obj->isPerUnit() ): ?>
                  <span class="hourly">/unit</span> <!-- has hourly class so it has the same visual style as /hr -->
                <? endif ?>
            <? endif ?>
              </div>
          </div>
          <div class="span-4 v-divider">
            <div class="small">
              <img src="<?= site_url('application/images/browse-icons-time.png') ?>" alt="" />Publish Date
            </div>
            <div class="giant"><?= date('M j, Y', strtotime($proj->project_date)) ?></div>
          </div>
          <div class="span-2-5 last">
            <div class="small">
              <img src="<?= site_url('application/images/browse-icons-entries.png') ?>" alt="" />Applicants
            </div>
            <div class="giant"><?= $proj->obj->numberOfCandidates('active') ?></div>
          </div>
          <div class="span-2 last">
          <? if( !$this->auth_user->owns($proj->obj) ): ?>
            <? if( $isOpen ): ?>
              <? if( $this->auth_user->childModel('fr_user')->hasApplied($proj->obj) ): ?>
                <a href="<?= site_url('freelance/applications/view') . '/'.$proj->obj->id ?>" class="span-2 action link small prepend-half"><img src = "<?= site_url('/application/images/check.png') ?>" />Applied</a>
              <? else: ?>
                <a href="<?= site_url('freelance/applications/create') . '/'.$proj->obj->id ?>" class="small action align-right span-2 apply-btn push-down">Apply</a>
              <? endif ?>
            <? else: ?>
              <a href="<?= createFreelanceJobURL($proj->obj->id) ?>" class="small action-right span-2">View Project</a>
            <? endif ?>
          <? endif ?>
          </div>
          <div class="prepend-top span-13 last hidden public-description">
            <?= nl2br($proj->obj->_html->description) ?>
          </div>
          <img src="<?= site_url('application/images/icon/expand.png') ?>" class="description-toggler" alt="" />
        </div>
      <? endif ?>
    </div>
  <? endforeach ?>
  <div class="span-14 prepend-top align-right last">
    <div class="pagination right"><?= $links ?></div>
  </div>
</div>
<div id="filters-sidebar" class="span-4 last">
  <input id="search_term" value="<?= $search_term ?>" class="hidden" />
  <div class="span-4 last">
    <?= form_input( array('name'=>'search_projects', 'id'=>'search_projects', 'placeholder'=>'Search Projects', 'class'=>'span-4') ) ?>
  </div>
  <? if ($this->auth_user->exists()): ?>
    <?= form_open('edit-filter-form') ?>
      <div class="span-4 last prepend-top" id="default-filters">
        <h4 class="span-4 last"><b>Default Filters</b></h4>
            <?
        // <div class="hidden qtip-content-ALL">
        //   <div class="user-filter-tooltip">
              // $user_filter->defaultFilter("ALL");
              // if( $this->auth_user->hasSubscribed( $user_filter, 50004 ) )
              // {
              //   $current_action = site_url('subscriptions/removeAdded/UserFilter/50004/0/');
              //   $next_action = site_url('subscriptions/add/UserFilter/50004/');
              //   $current_email_text = 'Turn Email Off';
              //   $next_email_text = 'Turn Email On';
              //   $next_email_src = site_url('application/images/icon/list-item-email-off.png');
              //   $current_email_class = 'email-on';
              //   $next_email_class = 'email-off';
              //   $sub_icon = '<img src="'.site_url('application/images/icon/list-item-email.png').'" alt="subscribed" title="You are receiving email notifications for this filter." class="sub-icon" next_src="'.$next_email_src.'" />';
              // }
              // else
              // {
              //   $current_action = site_url('subscriptions/add/UserFilter/50004/');
              //   $next_action = site_url('subscriptions/removeAdded/UserFilter/50004/0/');
              //   $current_email_text = 'Turn Email On';
              //   $next_email_text = 'Turn Email Off';
              //   $next_email_src = site_url('application/images/icon/list-item-email.png');
              //   $current_email_class = 'email-off';
              //   $next_email_class = 'email-on';
              //   $sub_icon = '<img src="'.site_url('application/images/icon/list-item-email-off.png').'" alt="not subscribed" title="You\'re not receiving email notifications for this filter." class="sub-icon" next_src="'.$next_email_src.'" />';
              // }
        //   </div>
        // </div>
            ?>
        <span class="span-4 last"><a href="<?= site_url('browse/OPEN') ?>" id="OPEN">All</a></span>
        <span class="span-4 last"><a href="<?= site_url('browse/DESIGN') ?>" id="DESIGN">Design Contests</a></span>
        <span class="span-4 last"><a href="<?= site_url('browse/FREELANCE') ?>" id="FREELANCE">Projects</a></span>
      </div>
      <div class="span-4 last" id="user-filters">
        <h4 class="span-4 last"><b>Custom Filters</b></h4>
        <?
          if (empty($filters))
          {
            echo 'Your custom filters will go here!';
          }

          foreach ($filters as $f)
          {
            $user_filter->load( $f );
            // If the user has subscribed to get emails for this filter ( 50004 is the message type for the transition to open ):
            if( $this->auth_user->hasSubscribed( $user_filter, 50004 ) )
            {
              $current_action = site_url('subscriptions/removeAdded/UserFilter/50004/'.$user_filter->id);
              $next_action = site_url('subscriptions/add/UserFilter/50004/'.$user_filter->id);
              $current_email_text = 'Turn Email Off';
              $next_email_text = 'Turn Email On';
              $next_email_src = site_url('application/images/icon/list-item-email-off.png');
              $current_email_class = 'email-on';
              $next_email_class = 'email-off';
              $sub_icon = '<img src="'.site_url('application/images/icon/list-item-email.png').'" alt="subscribed" title="You are receiving email notifications for this filter." class="sub-icon" next_src="'.$next_email_src.'" />';
            }
            else
            {
              $current_action = site_url('subscriptions/add/UserFilter/50004/'.$user_filter->id);
              $next_action = site_url('subscriptions/removeAdded/UserFilter/50004/'.$user_filter->id);
              $current_email_text = 'Turn Email On';
              $next_email_text = 'Turn Email Off';
              $next_email_src = site_url('application/images/icon/list-item-email.png');
              $current_email_class = 'email-off';
              $next_email_class = 'email-on';
              $sub_icon = '<img src="'.site_url('application/images/icon/list-item-email-off.png').'" alt="not subscribed" title="You\'re not receiving email notifications for this filter." class="sub-icon" next_src="'.$next_email_src.'" />';
            }

            // This is the content of the qTip
            echo '
              <div class="hidden qtip-content-' . $user_filter->id . '">
                <div class="user-filter-tooltip">
                  <a class="subscribe-link" href="' . $current_action . '" next_url="' . $next_action . '" next_text="' . $next_email_text . '" filter_id = "' . $user_filter->id . '" title="Subscribe to this filter">
                    <span class="user-filter-email-icon-placeholder email-text ' . $current_email_class . '" current_email_class="' . $current_email_class . '" next_email_class="' . $next_email_class . '" title="Subscribe to this filter">' . $current_email_text . '</span>
                  </a>
                  <span class="user-filter-icon-divider">|</span>
                  <a class="delete-filter" href="' . $user_filter->id . '">
                    <span class="user-filter-delete-icon-placeholder" title="Delete this filter"></span>
                  </a>
                  <span class="user-filter-icon-divider">|</span>
                  <a class="rename-filter" href="' . $user_filter->id . '">
                    <span class="user-filter-pencil-icon-placeholder" title="Edit this filter"></span>
                  </a>
                </div>
              </div>';

            echo '<span class="span-4 last">' . $sub_icon . '<a href="' . site_url('browse/' . $this->auth_user->user_name . '/' . $user_filter->_uri->name) . '" id="' . $user_filter->_html->id . '" current_action="' . $current_action . '" next_action="' . $next_action . '">' . $user_filter->_html->name . '</a></span>';
          }
        ?>
      </div>
      <div id="user-filters-rename" class="span-4 last hidden">
        <?= form_input('filter_name', '', 'class="span-4" maxlength="60"') ?>
        <div class="span-4">
          <a href="#" class="action small narrow new-name-filter">Save</a>
          <a href="#" class="action small narrow new-name-cancel">Cancel</a>
        </div>
      </div>
    <?= form_close() ?>
      <div class="span-4 prepend-top">
        <? $this->load->view('announcements/announcement-widget') ?>
      </div>
  <? else: ?>
    <div class="logged-out-spacer"></div>
    <div class="span-4 append-bottom last" id="default-filters">
      <h4 class="span-4 last"><b>Default Filters</b></h4>
      <span class="span-4 last"><a href="<?= site_url('browse/OPEN') ?>" id="OPEN">All</a></span>
      <span class="span-4 last"><a href="<?= site_url('browse/DESIGN') ?>" id="DESIGN">Design Contests</a></span>
      <span class="span-4 last"><a href="<?= site_url('browse/FREELANCE') ?>" id="FREELANCE">Projects</a></span>
    </div>
    <div class="span-4 prepend-top last" id="user-filters">
      <a class="action wrap span-3" href="<?= site_url("freelance/jobs/create") ?>">Post Your<br>Project Now</a>
      <div class="span-4 prepend-top">
        <? $this->load->view('announcements/announcement-widget') ?>
      </div>
    </div>
  <? endif ?>
</div>
<!-- END CONTENT -->
<? if (!isset($embedded)): ?>
</body>
</html>
<? endif ?>
