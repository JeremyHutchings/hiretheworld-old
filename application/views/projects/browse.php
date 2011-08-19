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
              <? foreach ( array(1=>'All Contests', 2=>'Design Contests', 3=>'Video Contests', 4=>'Idea Contests') as $key=>$val ): ?>
                <?= form_label(form_checkbox('contest-category', $key, $key === 1, 'id="contest-category-'.$key.'"').$val, 'contest-category-'.$key) ?>
              <? endforeach ?>
            </div>
            <div class="options">
              <h1>End Date</h1>
              <? foreach ( array(1=>'All End Dates', 2=>'< 30 Days', 3=>'< 14 Days', 4=>'< 7 Days', 5=>'< 3 Days', 6=>'1 Day Left') as $key=>$val ): ?>
                <?= form_label(form_checkbox('end-date', $key, $key === 1, 'id="end-date-'.$key.'"').$val, 'end-date-'.$key) ?>
              <? endforeach ?>
            </div>
            <div class="options">
              <h1>Budget Range</h1>
              <div class="span-15 value-slider-container last">
    <div class="span-3"><label>Start</label></div>
      <div class="span-8 value-slider ui-slider ui-slider-horizontal ui-widget ui-widget-content ui-corner-all">
        <a href="#" class="ui-slider-handle ui-state-default ui-corner-all"></a>
        <div class="value-labels label-count-3">
          <span class="first">0%</span>
          <span>50%</span>
          <span class="last">100%</span>
        </div>
      </div>
    <div class="span-3 last"><label>End</label></div>
  </div>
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
      <pre><?= print_r($list[13]) ?></pre>
    </div>
  </div>
</div>