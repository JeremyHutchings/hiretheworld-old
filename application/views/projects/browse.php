<div id="header-yellow">
  <div class="container">
    <h1>Find Work</h1>
    <div id="sub-tabs">
      <ul>
        <li class="current"><a href="<?= site_url('projects') ?>">Find Work</a></li>
        <li><a href="<?= site_url('projects') ?>">Browse Freelancers</a></li>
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
              <? foreach ( array(1=>'Open', 2=>'Closed') as $key=>$val ): ?>
                <?= form_label(form_checkbox('status', $key, $key === 1, 'id="status-'.$key.'"').$val, 'status'.$key) ?>
              <? endforeach ?>
            </div>
            <h1>Contest Filters</h1>
            <div class="options">
              <h1>Contest Categories</h1>
              <?= form_label(form_checkbox('contest-category', 1, true, 'id="contest-category-1"').'All Contests', 'contest-category-1') ?>
              <?= form_label(form_checkbox('contest-category', 2, false, 'id="contest-category-2"').'Design Contests', 'contest-category-2') ?>
              <? foreach ( $dt_cats as $dt_cat ): ?>
                <? $catObj->load($dt_cat); ?>
                <?= form_label(form_checkbox('dt-category', $catObj->id, true, 'id="dt-category-'.$catObj->id.'"').$catObj->name, 'dt-category-'.$catObj->id, array('class'=>'prepend-half hidden')) ?>
                <? $projectTypes = $catObj->projectTypes() ?>
                <span class="dt-category-<?= $catObj->id ?>">
                  <? foreach ( $projectTypes as $projectType ): ?>
                    <? $projectTypeObj->load($projectType) ?>
                    <?= form_label(form_checkbox('dt-project-type', $projectTypeObj->id, true, 'id="dt-project-type-'.$projectTypeObj->id.'"').$projectTypeObj->name, 'dt-project-type-'.$projectTypeObj->id, array('class'=>'prepend-1 hidden')) ?>
                  <? endforeach ?>
                </span>
              <? endforeach ?>
              <?= form_label(form_checkbox('contest-category', 3, false, 'id="contest-category-3"').'Video Contests', 'contest-category-3') ?>
              <?= form_label(form_checkbox('contest-category', 4, false, 'id="contest-category-4"').'Idea Contests', 'contest-category-4') ?>
            </div>
            <div class="options">
              <h1>End Date</h1>
              <div id="end-date" class="value-slider"></div>
              <span id="end-date-values">< 14 Days Left</span>
              <?= form_hidden('end-date') ?>
            </div>
            <div class="options">
              <h1>Budget Range</h1>
              <div id="budget-range" class="value-slider"></div>
              <span id="budget-range-values">$150 - $500</span>
              <?= form_hidden('budget-range') ?>
            </div>
            <h1>Job Filters</h1>
            <div class="options">
              <h1>Job Categories</h1>
              <? foreach ( array(1=>'All Job Categories', 2=>'Administrative Support Jobs', 3=>'Design Jobs', 4=>'Software & Web Development', 5=>'Video and Multimedia Jobs') as $key=>$val ): ?>
                <?= form_label(form_checkbox('job-category', $key, $key === 1, 'id="job-category-'.$key.'"').$val, 'job-category-'.$key) ?>
              <? endforeach ?>
            </div>
            <div class="options">
              <h1>Job Type</h1>
              <? foreach ( array(1=>'All Types', 2=>'Hourly Pricing', 3=>'Fixed Pricing') as $key=>$val ): ?>
                <?= form_label(form_checkbox('job-type', $key, $key === 1, 'id="job-type-'.$key.'"').$val, 'job-type-'.$key) ?>
              <? endforeach ?>
            </div>
            <div class="options">
              <h1>Workload</h1>
              <? foreach ( array(1=>'All Workload', 2=>'As Needed: < 10 hrs/week', 3=>'Part Time: 10-30 hrs/week', 'Full Time: 30+ hrs/week') as $key=>$val ): ?>
                <?= form_label(form_checkbox('workload', $key, $key === 1, 'id="workload-'.$key.'"').$val, 'workload-'.$key) ?>
              <? endforeach ?>
            </div>
            <div class="options">
              <h1>Duration</h1>
              <? foreach ( array(1=>'All Duration', 2=>'Ongoing / More than 6 months', 3=>'3 to 6 months', 4=>'1 to 3 months', 5=>'Less than 1 month', 6=>'Less than 1 week') as $key=>$val ): ?>
                <?= form_label(form_checkbox('duration', $key, $key === 1, 'id="duration-'.$key.'"').$val, 'duration-'.$key) ?>
              <? endforeach ?>
            </div>
            <div class="options">
              <h1>Posted Since</h1>
              <? foreach ( array(1=>'All timeframe', 2=>'Last 24 Hours', 3=>'Last 3 Days', 4=>'Last 7 Days', 5=>'Last 14 Days', 6=>'Last 30 Days') as $key=>$val ): ?>
                <?= form_label(form_checkbox('posted-since', $key, $key === 1, 'id="posted-since-'.$key.'"').$val, 'posted-since-'.$key) ?>
              <? endforeach ?>
            </div>
            <div class="align-right">
              <a href="#" class="save">Save Search Filter</a>
            </div>
          <?= form_close() ?>
        </div>
      </div>
    </div>
    <div class="span-18 last">
    </div>
  </div>
</div>