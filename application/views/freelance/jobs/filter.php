<div class="span-24 listFilter">
  <div class="span-3">
    <a href="<?= HTW.'freelance/jobs/open' ?>" title="Open Job Postings" class="<?= ($filter_tab=='open')? 'current':'' ?>">Open</a>
  </div>
  <div class="span-3">
    <a href="<?= HTW.'freelance/jobs/filled' ?>" title="Filled Job Postings" class="<?= ($filter_tab=='filled')? 'current':'' ?>">Filled</a>
  </div>
  <div class="span-3">
    <a href="<?= HTW.'freelance/jobs/closed' ?>" title="Closed Job Postings" class="<?= ($filter_tab=='closed')? 'current':'' ?>">Closed</a>
  </div>
  <div class="span-3">
    <a href="<?= HTW.'freelance/jobs/draft' ?>" title="Job Posting Drafts" class="<?= ($filter_tab=='draft')? 'current':'' ?>">Draft</a>
  </div>
  <div class="span-4 prepend-8 last">
    <a href="<?= HTW.'freelance/jobs/create/' ?>" class="action">Post a Job</a>
  </div>
</div>
