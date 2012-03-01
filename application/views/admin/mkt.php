<br />
<ul id='tabs' class="buttons dark-grey">
  <li class="first <?= isset($projects) ? ' current' : '' ?>"><a href="<?= site_url('admin/mkt/contest/'.$selected.'/1') ?>">Contests</a></li>
  <li class="<?= isset($jobs) ? ' current' : '' ?>"><a href="<?= site_url('admin/mkt/job/'.$selected.'/1') ?>">Jobs</a></li>
  <li class="last <?= isset($users) ? 'current' : '' ?>"><a href="<?= site_url('admin/mkt/users/'.$selected.'/1') ?>">Users</a></li>
</ul>

<br class="clear" />
<br />
<?
  $section = 'contest';
  if(isset($jobs))
    $section = 'job';
  if(isset($users))
    $section = 'users';
?>

<?= form_open('') ?>
<?= form_label('Show Items Selected For Marketing', 'selected') ?>
<?= form_radio(array('name' => 'selected', 'id' => 'selected', 'checked' => ($selected == 'selected'))); ?>
<?= form_hidden('url_selected', site_url('admin/mkt/'.$section.'/selected/1')); ?>
<br />
<?= form_label('Show Items Rejected For Marketing', 'rejected') ?>
<?= form_radio(array('name' => 'rejected', 'id' => 'selected', 'checked' => ($selected == 'rejected'))); ?>
<?= form_hidden('url_rejected', site_url('admin/mkt/'.$section.'/rejected/1')); ?>
<br />
<?= form_label('Show Items Waiting For Selection For Marketing', 'not_selected') ?>
<?= form_radio(array('name' => 'not_selected', 'id' => 'selected', 'checked' => ($selected == 'waiting'))); ?>
<?= form_hidden('url_not_selected', site_url('admin/mkt/'.$section.'/waiting/1')); ?>
<?= form_close() ?>

<?
  if(isset($projects))
    $this->load->view('admin/mkt-contest');
  elseif(isset($jobs))
    $this->load->view('admin/mkt-jobs');
  elseif(isset($users))
    $this->load->view('admin/mkt-users');
?>
