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
  $tabs[] = (object)array('text' => 'All Jobs &amp; Contests', 'auto' => $defaultTab);
  $tabs[] = $auto_design[1];
  $tabs[] = $auto_freelance[0];
  //$tabs[] = $auto_video[1];
  //$tabs[] = $auto_idea[1];
  $tabs[] = (object)array('text' => 'Custom Filter', 'auto' => '');
?>
<div id="header-yellow">
  <div class="container">
    <h1>Find Work</h1>
    <div id="sub-tabs">
      <ul>
      <?
        $hasCurrent = false;
        foreach ($tabs as $tab)
        {
          $url = site_url('browse/' . $tab->auto);
          $text = $tab->text;
          $cur_url = site_url($uri);

          $current = '';
          if (!$hasCurrent &&
              (($url == $cur_url) || ($text == 'Custom Filter')))
          {
            $hasCurrent = true;
            $current = ' class="current"';
          }

          $custom_id = ($text == 'Custom Filter') ? ' id="custom_filter_tab"' : '';
          echo "<li$current$custom_id><a href=\"$url\">$text</a></li>";
        }
      ?>
      </ul>
    </div>
  </div>
</div>
<div id="browse" class="prepend-top">
  <div class="confirm-delete-dialog">
    Do you really want to delete this filter?
  </div>
  <div class="container">
    <div class="span-6">
      <div class="portalBlock span-6">
        <div class="portalHeader">
          <h1>Filter</h1>
        </div>
        <div class="portalContent">
          <?= form_open(site_url('projects/update'), array('id'=>'filter')) ?>
            <input id="postdata" class="hidden" />
            <input id="thispage" name="thispage" class="hidden" />
            <? if ($this->auth_user->exists()): ?>
              <div class="filter-form">
                <?= form_input(array('name'=>'filter_name', 'class'=>'hidden', 'maxlength' => 60)) ?>
                <a href="<?= site_url('projects/saveFilter') ?>" class="save-filter">Save Search Filter</a>
              </div>
            <? endif ?>
            <div class="options">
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
              <h1>Jobs</h1>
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
              <h1>Contest End / Job Posted Days</h1>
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
                <h1>Job Type</h1>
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
          <?= form_close() ?>
        </div>
      </div>
    </div>
    <div class="span-18 last" id="list">
      <?
        // include the first page in the original render instead of
        // pulling it in through ajax
        $update_data['embedded'] = true;
        $this->load->view($update_view, $update_data);
      ?>
    </div>
  </div>
</div>