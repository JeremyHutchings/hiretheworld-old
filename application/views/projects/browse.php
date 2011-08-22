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
              <? foreach ( array(1=>'Open', 2=>'Closed') as $key=>$val ): ?>
                <?= form_label(form_checkbox('status[]', $key, $key === 1, 'id="status-'.$key.'"').$val, 'status'.$key) ?>
              <? endforeach ?>
            </div>
            <h1>Contest Filters</h1>
            <div class="options">
              <h1>Contest Categories</h1>
              <?= form_label(form_checkbox('contest-category[]', 1, true, 'id="contest-category-1"').'All Contests', 'contest-category-1') ?>
              <?= form_label(form_checkbox('contest-category[]', 2, false, 'id="contest-category-2"').'Design Contests', 'contest-category-2') ?>
              <? foreach ( $dt_cats as $dt_cat ): ?>
                <? $catObj->load($dt_cat); ?>
                <?= form_label(form_checkbox('dt-category[]', $catObj->id, false, 'id="dt-category-'.$catObj->id.'"').$catObj->name, 'dt-category-'.$catObj->id, array('class'=>'prepend-half hidden')) ?>
                <? $projectTypes = $catObj->projectTypes() ?>
                <span class="dt-category-<?= $catObj->id ?>">
                  <? foreach ( $projectTypes as $projectType ): ?>
                    <? $projectTypeObj->load($projectType) ?>
                    <?= form_label(form_checkbox('dt-project-type[]', $projectTypeObj->id, false, 'id="dt-project-type-'.$projectTypeObj->id.'"').$projectTypeObj->name, 'dt-project-type-'.$projectTypeObj->id, array('class'=>'prepend-1 hidden')) ?>
                  <? endforeach ?>
                </span>
              <? endforeach ?>
              <?= form_label(form_checkbox('contest-category[]', 3, false, 'id="contest-category-3"').'Video Contests', 'contest-category-3') ?>
              <?= form_label(form_checkbox('contest-category[]', 4, false, 'id="contest-category-4"').'Idea Contests', 'contest-category-4') ?>
              <? foreach ( $it_cats as $it_cat ): ?>
                <? $catObj->load($it_cat); ?>
                <?= form_label(form_checkbox('it-category[]', $catObj->id, false, 'id="it-category-'.$catObj->id.'"').$catObj->name, 'it-category-'.$catObj->id, array('class'=>'prepend-half hidden')) ?>
                <? $projectTypes = $catObj->projectTypes() ?>
                <span class="it-category-<?= $catObj->id ?>">
                  <? foreach ( $projectTypes as $projectType ): ?>
                    <? $projectTypeObj->load($projectType) ?>
                    <?= form_label(form_checkbox('it-project-type[]', $projectTypeObj->id, false, 'id="it-project-type-'.$projectTypeObj->id.'"').$projectTypeObj->name, 'it-project-type-'.$projectTypeObj->id, array('class'=>'prepend-1 hidden')) ?>
                  <? endforeach ?>
                </span>
              <? endforeach ?>
            </div>
            <div class="options">
              <? $default = 14 ?>
              <h1>End Date</h1>
              <div id="end-date" class="value-slider"></div>
              <span id="end-date-values">< <?= $default ?> Days Left</span>
              <?= form_hidden('end-date', $default) ?>
            </div>
            <div class="options">
              <? $default = array(150, 500) ?>
              <h1>Budget Range</h1>
              <div id="budget-range" class="value-slider"></div>
              <span id="budget-range-values">$<?= $default[0] ?> - $<?= $default[1] ?></span>
              <?= form_hidden('budget-range', $default[0].','.$default[1]) ?>
            </div>
            <h1>Job Filters</h1>
            <div class="options">
              <h1>Job Categories</h1>
              <? foreach ( array(1=>'All Job Categories', 2=>'Administrative Support Jobs', 3=>'Design Jobs', 4=>'Software & Web Development', 5=>'Video and Multimedia Jobs') as $key=>$val ): ?>
                <?= form_label(form_checkbox('job-category[]', $key, $key === 1, 'id="job-category-'.$key.'"').$val, 'job-category-'.$key) ?>
              <? endforeach ?>
            </div>
            <div class="options">
              <h1>Job Type</h1>
              <? foreach ( array(1=>'All Types', 2=>'Hourly Pricing', 3=>'Fixed Pricing') as $key=>$val ): ?>
                <?= form_label(form_checkbox('job-type[]', $key, $key === 1, 'id="job-type-'.$key.'"').$val, 'job-type-'.$key) ?>
              <? endforeach ?>
            </div>
            <div class="options">
              <? $default = 20 ?>
              <h1>Workload</h1>
              <div id="workload" class="value-slider"></div>
              <span id="workload-values"><?= $default ?> hrs/week</span>
              <?= form_hidden('workload', $default) ?>
            </div>
            <div class="options">
              <h1>Duration</h1>
              <? foreach ( array(1=>'All Duration', 2=>'Ongoing / More than 6 months', 3=>'3 to 6 months', 4=>'1 to 3 months', 5=>'Less than 1 month', 6=>'Less than 1 week') as $key=>$val ): ?>
                <?= form_label(form_checkbox('duration', $key, $key === 1, 'id="duration-'.$key.'"').$val, 'duration-'.$key) ?>
              <? endforeach ?>
            </div>
            <div class="options">
              <? $default = 14 ?>
              <h1>Posted Since</h1>
              <div id="posted-since" class="value-slider"></div>
              <span id="posted-since-values">Last <?= $default ?> Days</span>
              <?= form_hidden('posted-since', $default) ?>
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