<div id='buttons'>
  <br/>
  <a href="<?= site_url('admin/mkt/contest/1') ?>" class="action<?= isset($projects) ? ' current' : '' ?>">Contests</a>
  <a href="<?= site_url('admin/mkt/job/1') ?>" class="action<?= isset($jobs) ? ' current' : '' ?>">Jobs</a>
  <a href="<?= site_url('admin/mkt/users/1') ?>" class="action<?= isset($users) ? ' current' : '' ?>">Users</a>
</div>

<?
  if(isset($projects))
    $this->load->view('admin/mkt-contest');
  elseif(isset($jobs))
    $this->load->view('admin/mkt-jobs');
  elseif(isset($users))
    $this->load->view('admin/mkt-users');
?>