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
                <?= form_label(form_checkbox('status[]', $key, $key === 1, 'id="status-'.$key.'"').$val, 'status-'.$key) ?>
              <? endforeach ?>
            </div>
            <h1>Contest Filters</h1>
            <div class="options">
              <h1>Contest Categories</h1>
              <div id="contest-categories">
                <?
                  foreach ($contest_categories as $type_id => $type)
                  {
                    echo form_label(form_checkbox('contest_category['.$type_id.']', $type_id, $type->state, 'id="contest-category-'.$type_id.'"').$type->label, 'contest-category-'.$type_id);

                    foreach ($type->subcategories as $cat_id => $cat)
                    {
                      echo form_label(form_checkbox('contest_category['.$type_id.']['.$cat_id.']', $cat_id, $cat->state, 'id="contest-category-'.$type_id.'-'.$cat_id.'"').$cat->label, 'contest-category-'.$type_id.'-'.$cat_id, array('class'=>'nested-1 hidden'));

                      foreach ($cat->subcategories as $subcat_id => $subcat)
                      {
                        echo form_label(form_checkbox('contest_category['.$type_id.']['.$cat_id.']['.$subcat_id.']', $subcat_id, $subcat->state, 'id="contest-category-'.$type_id.'-'.$cat_id.'-'.$subcat_id.'"').$subcat->label, 'contest-category-'.$type_id.'-'.$cat_id.'-'.$subcat_id, array('class'=>'nested-2 hidden'));
                      }

                    }

                  }
                ?>
<? /*
                <? foreach ( $contest_categories as $cat ): ?>
                  <?= form_label(form_checkbox('contest_category['.$cat->id.']', $cat->id, $cat->id === 0, 'id="contest-category-'.$cat->id.'"').$cat->label, 'contest-category-'.$cat->id) ?>
                  <? foreach ( $cat->subcategories as $sub_cat ): ?>
                    <? $catObj->load($sub_cat) ?>
                    <?= form_label(form_checkbox('contest_category['.$cat->id.']['.$catObj->id.']', $catObj->id, false, 'id="contest-category-'.$cat->id.'-'.$catObj->id.'"').$catObj->name, 'contest-category-'.$cat->id.'-'.$catObj->id, array('class'=>'nested-1 hidden')) ?>
                    <? $projectTypes = $catObj->projectTypes() ?>
                    <? foreach ( $projectTypes as $projectType ): ?>
                      <? $projectTypeObj->load($projectType) ?>
                      <?= form_label(form_checkbox('contest_category['.$cat->id.']['.$catObj->id.']['.$projectTypeObj->id.']', $projectTypeObj->id, false, 'id="contest-category-'.$cat->id.'-'.$catObj->id.'-'.$projectTypeObj->id.'"').$projectTypeObj->name, 'contest-category-'.$cat->id.'-'.$catObj->id.'-'.$projectTypeObj->id, array('class'=>'nested-2 hidden')) ?>
                    <? endforeach ?>
                  <? endforeach ?>
                <? endforeach ?>
*/ ?>
              </div>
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
<? /*
                <? foreach ( $job_categories as $cat ): ?>
                  <? $cat = $catObj->load($cat) ?>
                  <?= form_label(form_checkbox('job_category['.$cat->id.']', $cat->id, $cat->id === 0, 'id="job-category-'.$cat->id.'"').$cat->name, 'job-category-'.$cat->id) ?>
                  <? foreach($cat->subCategories(true) as $sub_cat): ?>
                    <? $sub_cat = $subcatObj->load($sub_cat) ?>
                    <?= form_label(form_checkbox('job_category['.$cat->id.']['.$sub_cat->id.']', $sub_cat->id, false, 'id="job-category-'.$cat->id.'-'.$sub_cat->id.'"').$sub_cat->name, 'job-category-'.$cat->id.'-'.$sub_cat->id, array('class'=>'nested-1 hidden')) ?>
                  <? endforeach ?>
                <? endforeach ?>
*/ ?>
              </div>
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