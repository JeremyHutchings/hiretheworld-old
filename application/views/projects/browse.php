<div id="header-yellow">
  <div class="container">
    <h1>Find Work</h1>
    <div id="sub-tabs">
      <ul>
        <li class="current"><a href="<?= site_url('projects') ?>">All Contests</a></li>
        <li><a href="<?= site_url('projects') ?>">Design Contests</a></li>
        <li><a href="<?= site_url('projects') ?>">Video Contests</a></li>
        <li><a href="<?= site_url('projects') ?>">Idea Contests</a></li>
        <li><a href="<?= site_url('projects') ?>">Browse Freelancers</a></li>
        <li><a href="<?= site_url('projects') ?>">Custom Filter</a></li>
      </ul>
    </div>
  </div>
</div>
<div id="content" class="prepend-top">
  <div class="container">
    <div class="span-6">
      <h3>All Open Contests and Jobs</h3>
      <div class="portalBlock prepend-top span-6">
        <div class="portalHeader">
          <h1>Filter</h1>
        </div>
        <div class="portalContent">
          <?= form_open(site_url('projects/update'), array('id'=>'filter')) ?>
            <div class="align-right">
              <?= form_dropdown('filters', array(1=>'View Saved Search Filter')) ?>
              <a href="#" class="save">Save Search Filter</a>
            </div>
            <div class="options">
              <h1>Status</h1>
              <?
                foreach ( array(1=>'Open', 2=>'Closed') as $key=>$val )
                {
                  echo form_label(form_checkbox('status[]', $key, $key === 1, 'id="status-'.$key.'"').$val, 'status'.$key);
                }
              ?>
            </div>
            <h1>Contest Filters</h1>
            <div class="options" id="categories">
              <h1>Contest Categories</h1>
              <?
                $category_num = 0;
                echo form_label(form_checkbox('contest_category[]', $category_num, true, "id=\"contest-category-$category_num\" class=\"all\"").'All Contests', "contest-category-$category_num");

                $category_num = $categories['dt_project'];
                echo form_label(form_checkbox('contest_category[]', $category_num, false, "id=\"contest-category-$category_num\"").'Design Contests', "contest-category-$category_num");

                foreach ( $dt_cats as $dt_cat )
                {
                  $catObj->load($dt_cat);
                  echo form_label(form_checkbox('dt_category[]', $catObj->id, false, 'id="dt-category-'.$catObj->id.'"').$catObj->name, 'dt-category-'.$catObj->id, array('class'=>'nested-1 hidden'));
                  $projectTypes = $catObj->projectTypes();

                  echo "<span class=\"dt-category-{$catObj->id}\">";
                  foreach ( $projectTypes as $projectType )
                  {
                    $projectTypeObj->load($projectType);
                    echo form_label(form_checkbox('dt_project_type[]', $projectTypeObj->id, false, 'id="dt-project-type-'.$projectTypeObj->id.'"').$projectTypeObj->name, 'dt-project-type-'.$projectTypeObj->id, array('class'=>'nested-2 hidden'));
                  }
                  echo "</span>";
                }

                $category_num = $categories['video_contest'];
                echo form_label(form_checkbox('contest_category[]', $category_num, false, "id=\"contest-category-$category_num\"").'Video Contests', "contest-category-$category_num");

                $category_num = $categories['idea_contest'];
                echo form_label(form_checkbox('contest_category[]', $category_num, false, "id=\"contest-category-$category_num\"").'Idea Contests', "contest-category-$category_num");

                foreach ( $it_cats as $it_cat )
                {
                  $catObj->load($it_cat);
                  echo form_label(form_checkbox('it_category[]', $catObj->id, false, 'id="it-category-'.$catObj->id.'"').$catObj->name, 'it-category-'.$catObj->id, array('class'=>'nested-1 hidden'));
                  $projectTypes = $catObj->projectTypes();

                  echo "<span class=\"it-category-{$catObj->id}\">";
                  foreach ( $projectTypes as $projectType )
                  {
                    $projectTypeObj->load($projectType);
                    echo form_label(form_checkbox('it_project_type[]', $projectTypeObj->id, false, 'id="it-project-type-'.$projectTypeObj->id.'"').$projectTypeObj->name, 'it-project-type-'.$projectTypeObj->id, array('class'=>'nested-2 hidden'));
                  }
                  echo "</span>";
                }
              ?>
            </div>
            <div class="options">
              <? $default = 14 ?>
              <h1>End Date</h1>
              <div id="end-date" class="value-slider"></div>
              <span id="end-date-values">< <?= $default ?> Days Left</span>
              <?= form_hidden('end_date', $default) ?>
            </div>
            <div class="options">
              <? $default = array(150, 500) ?>
              <h1>Budget Range</h1>
              <div id="budget-range" class="value-slider"></div>
              <span id="budget-range-values">$<?= $default[0] ?> - $<?= $default[1] ?></span>
              <?= form_hidden('budget_range', $default[0].','.$default[1]) ?>
            </div>
            <h1>Job Filters</h1>
            <div class="options">
              <h1>Job Categories</h1>
              <?
                foreach ( array(1=>'All Job Categories', 2=>'Administrative Support Jobs', 3=>'Design Jobs', 4=>'Software & Web Development', 5=>'Video and Multimedia Jobs') as $key=>$val )
                {
                  echo form_label(form_checkbox('job_category[]', $key, $key === 1, 'id="job-category-'.$key.'"').$val, 'job-category-'.$key);
                }
              ?>
            </div>
<!--
<? // TODO: currently don't have these fields available ?>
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
-->
            <div class="options">
              <? $default = 14 ?>
              <h1>Last Modified</h1>
              <div id="posted-since" class="value-slider"></div>
              <span id="posted-since-values">Last <?= $default ?> Days</span>
              <?= form_hidden('posted_since', $default) ?>
            </div>
            <div class="align-right">
              <a href="#" class="save">Save Search Filter</a>
            </div>
          <?= form_close() ?>
        </div>
      </div>
    </div>
    <div class="span-18 last" id="list">
    </div>
  </div>
</div>