<div class="span-24 white-background">
  <div class="span-3 prepend-top prepend-1">
    <a href="<?= site_url('team/active') ?>" title="Active Team" class="filter <?= ($page=='active')? 'active':'' ?>">active</a>
  </div>
  <div class="span-3 prepend-top">
    <a href="<?= site_url('team/previous') ?>" title="Previous Team Members" class="filter <?= ($page=='previous')? 'active':'' ?>">previous</a>
  </div>
  <div class="span-3 prepend-top">
    <a href="<?= site_url('team/all') ?>" title="All Team Members" class="filter <?= ($page=='all')? 'active':'' ?>">all</a>
  </div>
</div>
<div class="span-24 white-background">
  <div class="span-22 prepend-1 append-1 last prepend-top append-bottom">
    <h3>My Team &raquo; <?= ucfirst($page) ?> Members</h3>
  </div>
</div>
