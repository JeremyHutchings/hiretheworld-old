<?
  function ascending($o, $ordering, $asc)
  {
    if($ordering == $o && $asc != 'true')
    {
      return 'true';
    }
    else
    {
      return 'false';
    }
  }
?>
<?= $this->load->view('admin/pagination') ?>
<div class="align-center prepend-top">
  <table id="error_table">
    <thead>
      <tr>
        <th><a href="<?=site_url('admin/client_software_errors/time/'.ascending('time', $ordering, $asc).'/')?>">Time</a></th>
        <th><a href="<?=site_url('admin/client_software_errors/version/'.ascending('version', $ordering, $asc).'/')?>">Version</a></th>
        <th><a href="<?=site_url('admin/client_software_errors/severity/'.ascending('severity', $ordering, $asc).'/')?>">Severity</a></th>
        <th><a href="<?=site_url('admin/client_software_errors/user_id/'.ascending('user_id', $ordering, $asc).'/')?>">User</a></th>
        <th><a href="<?=site_url('admin/client_software_errors/ip/'.ascending('ip', $ordering, $asc).'/')?>">IP</a></th>
        <th><a href="<?=site_url('admin/client_software_errors/error/'.ascending('error', $ordering, $asc).'/')?>">Error</a></th>
        <th><a href="<?=site_url('admin/client_software_errors/severity/'.ascending('severity', $ordering, $asc).'/')?>">Stacktrace</a></th>
        <th><a href="<?=site_url('admin/client_software_errors/system_information/'.ascending('system_information', $ordering, $asc).'/')?>">System Information</a></th>
      </tr>
    </thead>
    <? foreach ($query->result() as $row): ?>
    <tbody>
      <tr>
        <td><?= $row->time ?></td>
        <td><?= $row->version ?></td>
        <td><?= $row->severity ?></td>
        <td><?= $row->user_id ?></td>
        <td><?= $row->ip ?></td>
        <td><?= $row->error ?></td>
        <td><?= $row->stacktrace ?></td>
        <td><?= $row->system_information ?></td>
      </tr>
    </tbody>
    <? endforeach ?>
  </table>
</div>
<?= $this->load->view('admin/pagination') ?>
