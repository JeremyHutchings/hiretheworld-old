<?= form_hidden('expand-img', site_url('application/images/expand.png')) ?>
<?= form_hidden('collapse-img', site_url('application/images/collapse.png')) ?>
<html><body>
<div class="span-14 append-bottom" id="results">
  <div class="span-7">
    <a href="#" class="action small expand-all">Expand All</a>
    <a href="#" class="action small collapse-all">Collapse All</a>
  </div>
  <div class="span-7 align-right last">
    <div class="pagination right"><?= $links ?></div>
  </div>
  <? foreach ( $projects as $proj ): ?>
    <? $proj = $system_project->load($proj) ?>
    <? $proj->obj = $proj->project_factory() ?>
    <div class="result <?= $user_filter->inStatusGroup('OPEN', $proj->project_global_status) ? 'open' : 'closed' ?>">
      <? if ( $proj->project_type != $this->config->item('sites')->freelance ): ?>
        <? if ( $proj->obj->getContestTypeString() == 'Design Contest' ): ?>
          <? $icon_src = site_url('application/images/job-type-design.png') ?>
          <? $proj_url = site_url('designtourney/project/'.url_title($proj->project_name).'/brief/'.$proj->obj->id) ?>
          <? $submit_url = site_url('designtourney/entries/add/'.$proj->obj->id) ?>
        <? elseif ( $proj->obj->getContestTypeString() == 'Idea Contest' ): ?>
          <? $icon_src = site_url('application/images/job-type-idea.png') ?>
          <? $proj_url = site_url('idea-contests/project/'.url_title($proj->project_name).'/brief/'.$proj->obj->id) ?>
          <? $submit_url = site_url('idea-contests/entries/add/'.$proj->obj->id) ?>
        <? elseif ( $proj->obj->getContestTypeString() == 'Video Contest' ): ?>
          <? $icon_src = site_url('application/images/job-type-video.png') ?>
          <? $proj_url = site_url('viral-contests/brief/'.url_title($proj->project_name).'/'.$proj->obj->id) ?>
          <? $submit_url = site_url('viral-contests/contests/upload-entry/'.$proj->obj->id) ?>
        <? endif ?>
        <div class="span-13">
          <img src="<?= $icon_src ?>" class="project-icon" />
          <a href="<?= $proj_url ?>" class="large"><?= $proj->project_name ?></a>
          <div class="small">
            <a href="#">Contest</a> &raquo;
            <a href="#"><?= $proj->obj->getContestTypeString() ?></a> &raquo;
            <a href="#"><?= $proj->obj->projectType()->category()->name ?></a> &raquo;
            <a href="#"><?= $proj->obj->projectType()->name ?></a>
          </div>
        </div>
        <div class="span-13 prepend-top">
          <div class="span-3">
            <div class="small">
              <img src="<?= site_url('application/images/browse-icons-prize.png') ?>" />
              Prize
            </div>
            <div class="giant"><?= money($proj->project_total, true) ?></div>
          </div>
          <div class="span-4">
            <div class="small">
              <img src="<?= site_url('application/images/browse-icons-time.png') ?>" />
              Time Remaining
            </div>
            <div class="giant"><?= $proj->obj->remainingTime() ?></div>
          </div>
          <div class="span-3">
            <div class="small">
              <img src="<?= site_url('application/images/browse-icons-entries.png') ?>" />
              Entries
            </div>
            <div class="giant"><?= $proj->project_entries ?></div>
          </div>
          <div class="span-3 last">
            <a href="<?= $submit_url ?>" class="small action right span-2">Submit Entry</a>
          </div>
          <div class="prepend-top span-13 last hidden public-description">
            <?= $proj->obj->public_description ?>
          </div>
          <img src="<?= site_url('application/images/expand.png') ?>" class="description-toggler" />
        </div>
      <? else: ?>
        <div class="span-13">
          <? if ( $proj->obj->isHourly() ): ?>
            <? $icon_src = site_url('application/images/job-type-hourly.png') ?>
          <? elseif ( $proj->obj->isFixed() ): ?>
            <? $icon_src = site_url('application/images/job-type-fixed.png') ?>
          <? endif ?>
          <img src="<?= $icon_src ?>" class="project-icon" />
          <a href="<?= site_url('freelance/jobs/view/'.$proj->obj->id) ?>" class="large"><?= $proj->project_name ?></a>
          <div class="small">
            <a href="#">Job</a> &raquo;
            <a href="#"><?= $proj->obj->subcategory()->category()->name ?></a> &raquo;
            <a href="#"><?= $proj->obj->subcategory()->name ?></a>
          </div>
        </div>
        <div class="span-13 prepend-top">
          <div class="span-3">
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
          <div class="span-3 last">
            <a href="<? site_url('freelance/applications/create/'.$proj->obj->id) ?>" class="small action right span-2">Apply</a>
          </div>
          <div class="prepend-top span-13 last hidden public-description">
            <?= $proj->obj->description ?>
          </div>
          <img src="<?= site_url('application/images/expand.png') ?>" class="description-toggler" />
        </div>
      <? endif ?>
    </div>
  <? endforeach ?>
</div>
<div class="span-4 last" id="user-filters">
  <b>Default Filters</b><br>
  <a href="<?= site_url('asdf') ?>">All</a><br>
  <a href="<?= site_url('asdf') ?>">All Contests</a><br>
  <a href="<?= site_url('asdf') ?>">All Jobs</a><br><br>
  <b>Custom Filters</b><br>
  <?= empty($filters) ? 'Your custom filters will go here!' : '' ?>
  <? foreach ( $filters as $f ): ?>
    <a href="<?= site_url('projects/browse/'.$this->auth_user->user_name.'/'.$f->name) ?>"><?= $f->name ?></a><br>
  <? endforeach ?>
</div>
</body></html>