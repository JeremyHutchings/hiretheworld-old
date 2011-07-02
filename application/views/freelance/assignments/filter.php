<div class="span-24 listFilter">
  <div class="span-3">
    <a href="<?= HTW.'freelance/assignments/active' ?>" title="Active Assignments" class="<?= ($filter_tab=='active')? 'current':'' ?>">Active</a>
  </div>
  <div class="span-3">
    <a href="<?= HTW.'freelance/assignments/pending' ?>" title="Pending Assignments" class="<?= ($filter_tab=='pending')? 'current':'' ?>">Pending</a>
  </div>
  <div class="span-3">
    <a href="<?= HTW.'freelance/assignments/ended' ?>" title="Ended Assignments" class="<?= ($filter_tab=='ended')? 'current':'' ?>">Ended</a>
  </div>
</div>