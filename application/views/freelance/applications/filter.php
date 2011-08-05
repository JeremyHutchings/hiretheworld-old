<div class="span-24 listFilter">
  <div class="span-3">
    <a href="<?= HTW.'freelance/applications/all' ?>" title="All Applications" class="<?= ($filter_tab=='all')? 'current':'' ?>">
      All<? $cnt = $this->auth_user->numberOfApplications('all'); if ($cnt>0) echo ' ('.$cnt.')'; ?>
    </a>
  </div>
  <div class="span-4">
    <a href="<?= HTW.'freelance/applications/interviewing' ?>" title="Interview in Process" class="<?= ($filter_tab=='interviewing')? 'current':'' ?>">
      Interviewing<? $cnt = $this->auth_user->numberOfApplications('interviewing'); if ($cnt>0) echo ' ('.$cnt.')'; ?>
    </a>
  </div>
  <div class="span-3">
    <a href="<?= HTW.'freelance/applications/applied' ?>" title="Sent Applications" class="<?= ($filter_tab=='applied')? 'current':'' ?>">
      Applied<? $cnt = $this->auth_user->numberOfApplications('applied'); if ($cnt>0) echo ' ('.$cnt.')'; ?>
    </a>
  </div>
  <div class="span-3">
    <a href="<?= HTW.'freelance/applications/invited' ?>" title="Invitations to Interview" class="<?= ($filter_tab=='invited')? 'current':'' ?>">
      Invited<? $cnt = $this->auth_user->numberOfApplications('invited'); if ($cnt>0) echo ' ('.$cnt.')'; ?>
    </a>
  </div>
  <div class="span-3">
    <a href="<?= HTW.'freelance/applications/archive' ?>" title="Archive" class="<?= ($filter_tab=='archive')? 'current':'' ?>">
      Archive<? $cnt = $this->auth_user->numberOfApplications('archived'); if ($cnt>0) echo ' ('.$cnt.')'; ?>
    </a>
  </div>
</div>