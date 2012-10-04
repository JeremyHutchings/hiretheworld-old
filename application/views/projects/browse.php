<?
  $auto_design = UserFilter::subcategoryBreadcrumbs(2, 0);
  $auto_video = UserFilter::subcategoryBreadcrumbs(5, 0);
  $auto_idea = UserFilter::subcategoryBreadcrumbs(4, 0);
  $auto_freelance = UserFilter::subcategoryBreadcrumbs(3, 0);

  // default 'all jobs and contests' tab should be the 'ALL' default if
  // not logged in, and 'OPEN' if logged in
  // default behaviour of 'all' is dependent on if the current user is
  // a provider or not
  $defaultTab = '';
  if ($this->auth_user->exists())
  {
    $defaultTab = ($this->auth_user->hasRole('provider')) ? 'OPEN' : 'ALL';
  }

  $tabs = array();
  $tabs[] = (object)array('text' => 'All Projects &amp; Contests', 'auto' => $defaultTab);
  $tabs[] = $auto_design[1];
  $tabs[] = $auto_freelance[0];
  //$tabs[] = $auto_video[1];
  //$tabs[] = $auto_idea[1];
?>
<?
  foreach ($tabs as $tab)
  {
    if( $this->auth_user->hasSubscribed( $user_filter, 50004 ) )
    $url = site_url('browse/' . $tab->auto);
    $text = $tab->text;
    $cur_url = site_url($uri);

    //echo "<li$current><a href=\"$url\">$text</a></li>";
  }
?>
<div id="browse" class="prepend-top">
  <div class="confirm-delete-dialog">
    Do you really want to delete this filter?
  </div>
  <div class="container">
    <div class="portalBlock span-6">
      <div class="portalHeader">
        <h3>Filters</h3>
      </div>
      <div class="portalContent">
        <?= form_open(site_url('projects/update'), array('id'=>'filter')) ?>
          <input id="postdata" class="hidden" />
          <input id="thispage" name="thispage" class="hidden" />
          <div class="options top">
            <h1>Contests</h1>
            <div id="contest-categories">
              <?
                foreach ($contest_categories as $type_id => $type)
                {
                  echo form_label(form_checkbox('contest_category['.$type_id.']', $type_id, $type->state, 'id="contest-category-'.$type_id.'"').$type->label, 'contest-category-'.$type_id);

                  foreach ($type->subcategories as $cat_id => $cat)
                  {
                    // we don't want to show contest categories anymore
                    //echo form_label(form_checkbox('contest_category['.$type_id.']['.$cat_id.']', $cat_id, $cat->state, 'id="contest-category-'.$type_id.'-'.$cat_id.'"').$cat->label, 'contest-category-'.$type_id.'-'.$cat_id, array('class'=>'nested-1 hidden'));

                    foreach ($cat->subcategories as $subcat_id => $subcat)
                    {
                      echo form_label(form_checkbox('contest_category['.$type_id.']['.$cat_id.']['.$subcat_id.']', $subcat_id, $subcat->state, 'id="contest-category-'.$type_id.'-'.$cat_id.'-'.$subcat_id.'"').$subcat->label, 'contest-category-'.$type_id.'-'.$cat_id.'-'.$subcat_id, array('class'=>'nested-1 hidden'));
                    }

                  }

                }
              ?>
            </div>
          </div>
          <div class="options">
            <h1>Projects</h1>
            <div id="job-categories">
              <?
                foreach ($job_categories as $cat_id => $cat)
                {
                  echo form_label(form_checkbox('job_category['.$cat_id.']', $cat_id, $cat->state, 'id="job-category-'.$cat_id.'"').$cat->label, 'job-category-'.$cat_id);

                  foreach($cat->subcategories as $subcat_id => $subcat)
                  {
                    echo form_label(form_checkbox('job_category['.$cat_id.']['.$subcat_id.']', $subcat_id, $subcat->state, 'id="job-category-'.$cat_id.'-'.$subcat_id.'"').$subcat->label, 'job-category-'.$cat_id.'-'.$subcat_id, array('class'=>'nested-1 hidden'));
                  }

                }
              ?>
            </div>
          </div>
          <div class="options">
            <?
              $default_low = $user_filter->amount_low;
              $default_low = ($default_low > 0) ? $default_low : 150;

              $default_high = $user_filter->amount_high;
              $default_high = ($default_high > 0) ? $default_high : 5000;

              $minlbl = ($default_low > 150) ? '$' . $default_low : '$0';
              $maxlbl = ($default_high < 5000) ? '$' . $default_high : 'unlimited';
            ?>
            <h1>Budget Range</h1>
            <div id="budget-range" class="value-slider" minval="<?= $default_low ?>" maxval="<?= $default_high ?>"></div>
            <span id="budget-range-values"><?= $minlbl ?> - <?= $maxlbl ?></span>
            <?= form_hidden('budget_range', $default_low.','.$default_high) ?>
          </div>
          <div class="options">
            <?
              $default = $user_filter->time_high;
              $default = ($default > 0) ? $default / (24 * 60 * 60) : 30;

              $maxlbl = '';
              if ($default <= 1)
              {
                $maxlbl = '< 1 Day Left';
              }
              else if ($default < 30)
              {
                $maxlbl = '< ' . $default . ' Days Left';
              }
              else
              {
                $maxlbl = 'all future dates';
              }
            ?>
            <h1>Contest End / Project Posted Days</h1>
            <div id="end-date" class="value-slider" maxval="<?= $default ?>"></div>
            <span id="end-date-values"><?= $maxlbl ?></span>
            <?= form_hidden('end_date', $default) ?>
          </div>
          <div class="options">
            <?
              $default = $user_filter->modified_high;
              $default = ($default > 0) ? $default / (24 * 60 * 60) : 30;

              $maxlbl = '';
              if ($default <= 1)
              {
                $maxlbl = 'Yesterday';
              }
              else if ($default < 30)
              {
                $maxlbl = 'Last ' + $default + ' Days';
              }
              else
              {
                $maxlbl = 'all past dates';
              }
            ?>
            <h1>Last Modified</h1>
            <div id="posted-since" class="value-slider" maxval="<?= $default ?>"></div>
            <span id="posted-since-values"><?= $maxlbl ?></span>
            <?= form_hidden('posted_since', $default) ?>
          </div>
          <? if ( false ): // TODO: currently don't have these fields available DAVID ?>
            <div class="options">
              <h1>Project Type</h1>
              <?
                foreach ( array(1=>'All Types', 2=>'Hourly Pricing', 3=>'Fixed Pricing') as $key=>$val )
                {
                  echo form_label(form_checkbox('job_type[]', $key, $key === 1, 'id="job-type-'.$key.'"').$val, 'job-type-'.$key);
                }
              ?>
            </div>
            <div class="options">
              <? $default = 20 ?>
              <h1>Workload</h1>
              <div id="workload" class="value-slider"></div>
              <span id="workload-values"><?= $default ?> hrs/week</span>
              <?= form_hidden('workload', $default) ?>
            </div>
            <div class="options">
              <? $default = 12 ?>
              <h1>Duration</h1>
              <div id="duration" class="value-slider"></div>
              <span id="duration-values"><?= $default ?> hrs/week</span>
              <?= form_hidden('duration', $default) ?>
            </div>
          <? endif ?>
          <div class="options">
            <h1>Status</h1>
            <?
              foreach ( array(1 => 'Open', 2 => 'Closed') as $key=>$val )
              {
                echo form_label(form_checkbox('status[]', $key, $user_filter->inStatusGroup($key), 'id="status-'.$key.'"').$val, 'status-'.$key);
              }
            ?>
          </div>
      </div>
    </div>
    <h1 id="header_title"><?= $header_title ?></h1>
    <? if ($this->auth_user->exists() ) : ?>
      <div class="span-14 filter-form">
        <h4>Save this Custom Filter:</h4>
        <?= form_label('Filter Name:', 'filter_name') ?>
        <div class="span-7">
          <?= form_input(array('name'=>'filter_name', 'maxlength' => 60, 'class' => 'span-8', 'id' => 'filter_name')) ?>
          <?= form_checkbox(array('name' => 'email', 'checked' => '', 'value' => 'checked', 'id' => 'email')) ?>
          <?= form_label('Subscribe to Email', 'email') ?>
        </div>
        <a href="<?= site_url('projects/saveFilter') ?>" class="action multi-click align-right right save-filter">Save</a>
      </div>
    <? endif ?>
    <?= form_close() ?>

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
          <!-- <a class="action wrap span-3" href="<?= site_url("start-a-design-project") ?>">Post Your<br>Project Now</a> -->
          <div class="span-4 prepend-top">
            <? $this->load->view('announcements/announcement-widget') ?>
          </div>
        </div>
      <? endif ?>
    </div>
    <div class="span-14 last" id="list">
      <?
        // include the first page in the original render instead of
        // pulling it in through ajax
        $update_data['embedded'] = true;
        $this->load->view($update_view, $update_data);
      ?>
    </div>
  </div>
</div>