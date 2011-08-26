<html><body>
<div class="span-14" id="results">
  <div class="pagination"><?= $links ?></div>
    <a href="#">Expand All</a>
    <a href="#">Collapse All</a>
  <? foreach ( $projects as $proj ): ?>
    <? $proj = $system_project->load($proj) ?>
    <? $proj->obj = $proj->project_factory() ?>
    <? $class = get_class($proj->obj) ?>
    <div class="result <?= $user_filter->inStatusGroup('OPEN', $proj->project_global_status) ? 'open' : 'closed' ?>">
      <? if ( $class == 'Project' ): ?>
        <div class="span-13">
          <? if ( $proj->obj->getContestTypeString() == 'Design Contest' ): ?>
            <img src="<?= site_url('application/images/job-type-design.png') ?>" class="project-icon" />
          <? elseif ( $proj->obj->getContestTypeString() == 'Idea Contest' ): ?>
            <img src="<?= site_url('application/images/job-type-idea.png') ?>" class="project-icon" />
          <? elseif ( $proj->obj->getContestTypeString() == 'Video Contest' ): ?>
            <img src="<?= site_url('application/images/job-type-video.png') ?>" class="project-icon" />
          <? endif ?>
          <a href="" class="large"><?= $proj->project_name ?></a>
          <div class="small">
            <a href="#">Contest</a> &raquo;
            <a href="#"><?= $proj->obj->getContestTypeString() ?></a> &raquo;
            <a href="#"><?= $proj->obj->projectType()->category()->name ?></a> &raquo;
            <a href="#"><?= $proj->obj->projectType()->name ?></a>
          </div>
        </div>
        <div class="span-13 prepend-top">
          <div class="span-2">
            <div class="small">
              <img src="<?= site_url('application/images/browse-icons-prize.png') ?>" />Prize
            </div>
            <div class="giant"><?= money($proj->project_total, true) ?></div>
          </div>
          <div class="span-4">
            <div class="small">
              <img src="<?= site_url('application/images/browse-icons-time.png') ?>" />Time Remaining
            </div>
            <div class="giant"><?= $proj->obj->remainingTime() ?></div>
          </div>
          <div class="span-3">
            <div class="small">
              <img src="<?= site_url('application/images/browse-icons-entries.png') ?>" />Entries
            </div>
            <div class="giant"><?= $proj->project_entries ?></div>
          </div>
          <div class="span-4 last">
            <a href="<?= site_url() ?>" class="small action right span-2 last">Submit Entry</a>
          </div>
        </div>
      <? else: ?>
        <div class="span-13">
          <? if ( $proj->obj->isHourly() ): ?>
            <img src="<?= site_url('application/images/job-type-hourly.png') ?>" class="project-icon" />
          <? elseif ( $proj->obj->isFixed() ): ?>
            <img src="<?= site_url('application/images/job-type-fixed.png') ?>" class="project-icon" />
          <? endif ?>
          <a href="" class="large"><?= $proj->project_name ?></a>
          <div class="small">
            <a href="#">Job</a> &raquo;
            <a href="#"><?= $proj->obj->subcategory()->category()->name ?></a> &raquo;
            <a href="#"><?= $proj->obj->subcategory()->name ?></a>
          </div>
        </div>
        <div class="span-13 prepend-top">
          <div class="span-2">
            <div class="small">
              <img src="<?= site_url('application/images/browse-icons-prize.png') ?>" />Budget
            </div>
            <div class="giant">
              <?= money($proj->obj->budget, true) ?>
              <? if ( $proj->obj->isHourly() ): ?>
                <span class="hourly">/hr</span>
              <? endif ?>
            </div>
          </div>
          <div class="span-4">
            <div class="small">
              <img src="<?= site_url('application/images/browse-icons-time.png') ?>" />Estimated End Date
            </div>
            <div class="giant"><?= date('M j, Y', strtotime($proj->obj->estimated_end_date)) ?></div>
          </div>
          <div class="span-3">
            <div class="small">
              <img src="<?= site_url('application/images/browse-icons-entries.png') ?>" />Applicants
            </div>
            <div class="giant"><?= $proj->project_entries ?></div>
          </div>
          <div class="span-4 last">
            <a href="<?= site_url() ?>" class="small action right last span-2">Apply</a>
          </div>
        </div>
      <? endif ?>
    </div>
  <? endforeach ?>
</div>
<div class="span-4 last" id="user-filters">
  <b>Default Filters</b><br>
  <a href="<?= site_url() ?>">All</a><br>
  <a href="<?= site_url() ?>">All Contests</a><br>
  <a href="<?= site_url() ?>">All Jobs</a><br><br>
  <b>Custom Filters</b><br>
  <a href="<?= site_url() ?>">All</a><br>
  <a href="<?= site_url() ?>">All Contests</a><br>
  <a href="<?= site_url() ?>">All Jobs</a><br>
</div>
</body></html>