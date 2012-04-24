<div class="align-center prepend-top">
  <table id="error_table">
    <thead>
      <tr>
        <th>Time</th>
        <th>Version</th>
        <th>Severity</th>
        <th>User</th>
        <th>IP</th>
        <th>Error</th>
        <th>Stacktrace</th>
        <th>System Information</th>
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
