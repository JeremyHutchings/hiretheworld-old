<div class="span-24 listFilter">
  <div class="span-3">
    <a href="<?= HTW.'freelance/applications/all' ?>" title="All Applications" class="<?= ($filter_tab=='all')? 'current':'' ?>">All</a>
  </div>
  <div class="span-3">
    <a href="<?= HTW.'freelance/applications/interviewing' ?>" title="Interview in Process" class="<?= ($filter_tab=='interviewing')? 'current':'' ?>">Interviewing</a>
  </div>
  <div class="span-3">
    <a href="<?= HTW.'freelance/applications/applied' ?>" title="Sent Applications" class="<?= ($filter_tab=='applied')? 'current':'' ?>">Applied</a>
  </div>
  <div class="span-3">
    <a href="<?= HTW.'freelance/applications/invited' ?>" title="Invitations to Interview" class="<?= ($filter_tab=='invited')? 'current':'' ?>">Invited</a>
  </div>
  <div class="span-3">
    <a href="<?= HTW.'freelance/applications/archive' ?>" title="Archive" class="<?= ($filter_tab=='archive')? 'current':'' ?>">Archive</a>
  </div>
</div>