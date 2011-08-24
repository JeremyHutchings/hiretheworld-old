<div class="span-14" id="results">
  <? $projects = array_slice($list, 0, 7) ?>
  <? foreach ( $projects as $proj ): ?>
    <? $proj = (object)$proj ?>
    <?
      $systemProject->read($proj->project_id);
      $jobObj = $systemProject->project_factory();
    var_dump($jobObj);
    echo "<p>{$proj->project_id}</p>";
    ?>
    <div class="result <?= $proj->project_status == 2 ? 'open' : 'closed' ?>">
      <img src="<?= site_url('application/images/employers-profile-icons-design.png') ?>" class="project-icon" />
      <a href="" class="large"><?= $proj->project_name ?></a>
      <div class="small">Design Contest: Logo</div>
      <br>
      <div class="project-info">
        <div class="budget">
          <div class="small">Budget</div>
          <div class="giant"><?= money($proj->project_total) ?></div>
        </div>
        <div class="end-date">
          <div class="small">Estimated End Date</div>
          <div class="giant">June of never</div>
        </div>
        <div class="entries">
          <div class="small">Entries</div>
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
  <a href="">All</a><br>
  <a href="">All Contests</a><br>
  <a href="">All Jobs</a><br><br>
  <b>Custom Filters</b><br>
  <a href="">All</a><br>
  <a href="">All Contests</a><br>
  <a href="">All Jobs</a><br>
</div>