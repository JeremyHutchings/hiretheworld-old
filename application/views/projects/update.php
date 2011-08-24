<? $debug = false ?>
<pre><?= print_r($post) ?></pre>
<? $projects = $list //array_slice($list, 0, 7) ?>
<? foreach ( $projects as $proj ): ?>
  <? $proj = (object)$proj ?>
  <div class="result">
    <div class="<?= $proj->project_status == 2 ? 'open' : 'closed' ?>" title="open design contest">
      <img src="<?= site_url('application/images/employers-profile-icons-design.png') ?>" title="design contest" class="project-icon" />
      <a href="" class="large"><?= $proj->project_name ?></a>
      <div class="small">Design Contest: Logo</div>
    </div>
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
      <a href="<?= site_url() ?>" class="small action">
        Submit Entry
      <a>
    </div>
    <pre><? $debug and var_dump($proj) ?></pre>
  </div>
<? endforeach ?>