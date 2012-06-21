<div id="browse">
  <div id="content" class="container prepend-top">
    <div class="span-6">
      <? if(!$ajax): ?>
        <? $this->load->view('projects/browse/browse-filter') ?>
      <? endif ?>
    </div>
    <div class="span-14 last" id="user-list">
      <h1>Browse Projects</h1>
      <? if($this->pagination->total_rows > 0): ?>
      <div class="top-controls">
        <a href="#" class="action multi-click small expand-all">Expand All</a>
        <a href="#" class="action multi-click small last collapse-all">Collapse All</a>
        <?=$projectCount ?> results
        <span class="pagination right"><?= $this->pagination->create_links(); ?></span></div>
        <?= form_hidden('page_number',$page_number) ?>
        <?= form_hidden('filter_name',$filter_name) ?>
        <? foreach ($projects as $project): $project = $projectObject->read($project->project_id) ?>
          <div class="span-14 last">
            <?=getPosting($project) ?>
          </div>
        <? endforeach ?>
        <div class="pagination right"><?= $this->pagination->create_links(); ?></div>
      <? else: ?>
        <div>No matches found</div>
      <? endif ?>
    </div>
    <div id="filters-sidebar" class="span-4 last">
      <input id="search_term" value="<?= $search_term ?>" class="hidden" />
      <div class="span-4 last">
        <?= form_input( array('name'=>'search_projects', 'id'=>'search_projects', 'placeholder'=>'Search Projects', 'class'=>'span-4') ) ?>
      </div>
      <? if ($this->auth_user->exists()): ?>
        <?= form_open('edit-filter-form') ?>
          <div class="span-4 last prepend-top" id="default-filters">
            <h4 class="span-4 last"><b>Default Filters</b></h4>
            <span class="span-4 last"><a href="<?= site_url('browse/OPEN') ?>" id="OPEN">All</a></span>
            <span class="span-4 last"><a href="<?= site_url('browse/DESIGN') ?>" id="DESIGN">Design Contests</a></span>
            <span class="span-4 last"><a href="<?= site_url('browse/FREELANCE') ?>" id="FREELANCE">Projects</a></span>
          </div>
          <div class="span-4 prepend-top">
            <? $this->load->view('announcements/announcement-widget') ?>
          </div>
      <? else: ?>
        <div class="logged-out-spacer"></div>
        <div class="span-4 append-bottom last" id="default-filters">
          <h4 class="span-4 last"><b>Default Filters</b></h4>
          <span class="span-4 last"><a href="<?= site_url('browse/OPEN') ?>" id="OPEN">All</a></span>
          <span class="span-4 last"><a href="<?= site_url('browse/DESIGN') ?>" id="DESIGN">Design Contests</a></span>
          <span class="span-4 last"><a href="<?= site_url('browse/FREELANCE') ?>" id="FREELANCE">Projects</a></span>
        </div>
        <div class="span-4 prepend-top last" id="user-filters">
          <a class="action wrap span-3" href="<?= site_url("freelance/jobs/create") ?>">Post Your<br>Project Now</a>
          <div class="span-4 prepend-top">
            <? $this->load->view('announcements/announcement-widget') ?>
          </div>
        </div>
      <? endif ?>
    </div>
  </div>
</div>