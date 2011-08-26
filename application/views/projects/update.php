<html><body>
<div class="span-14" id="results">
  <div class="pagination"><?= $links ?></div>
    <a href="#">Expand All</a>
    <a href="#">Collapse All</a>
  <? foreach ( $projects as $proj ): ?>
    <? $proj = (object)$proj ?>
    <div class="result <?= $user_filter->inStatusGroup('OPEN', $proj->project_global_status) ? 'open' : 'closed' ?>">
      <img src="<?= site_url('application/images/job-type-design.png') ?>" class="project-icon" />
      <a href="" class="large"><?= $proj->project_name ?></a>
      <div class="small">Design Contest: Logo</div>
      <br>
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
          <div class="giant">June of never</div>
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