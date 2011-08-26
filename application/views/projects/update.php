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
        <div class="project span-13">
          <img src="<?= site_url('application/images/job-type-design.png') ?>" class="project-icon" />
          <a href="" class="large"><?= $proj->project_name ?></a>
          <div class="small">
            <a href="#"><?= get_class($proj->obj) ?></a> > 
            <a href="#"><?= $proj->obj->projectType()->name ?></a>
          </div>
        </div>
        <div class="project-info span-13">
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
            <a href="<?= site_url() ?>" class="small action right last">Submit Entry</a>
          </div>
        </div>
      <? else: ?>
        <div class="job">
          <img src="<?= site_url('application/images/job-type-design.png') ?>" class="project-icon" />
          <a href="" class="large"><?= $proj->project_name ?></a>
          <div class="small">
            <a href="#"><?= get_class($proj->obj) ?></a>
            <a href="#">asdf</a>
          </div>
        </div>
        <div class="project-info">
          <div>
            <div class="small">
              <img src="<?= site_url('application/images/browse-icons-prize.png') ?>" />
              Budget
            </div>
            <div class="giant"><?= money($proj->project_total, true) ?></div>
          </div>
          <div>
            <div class="small">
              <img src="<?= site_url('application/images/browse-icons-time.png') ?>" />
              Estimated End Date
            </div>
            <div class="giant"><?= date('M j, Y', strtotime($proj->obj->estimated_end_date)) ?></div>
          </div>
          <div>
            <div class="small">
              <img src="<?= site_url('application/images/browse-icons-entries.png') ?>" />
              Entries
            </div>
            <div class="giant"><?= $proj->project_entries ?></div>
          </div>
          <a href="<?= site_url() ?>" class="small action right last">
            Submit Entry
          </a>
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