<table>
  <tr>
    <th>Clicker</th>
    <th># Clicks</th>
    <th>Actions</th>
  </tr>
  <? foreach( $clicks as $click ): ?>
    <tr id="clicker_<?= $click->clicker_id ?>">
      <td>
        <a href="<?= site_url('admin/loginAs/'.$click->clicker_id) ?>">
          <?= $click->user_name ?>
        </a>
      </td>
      <td><?= $click->clicks ?></td>
      <td>
        <a href="<?= site_url('admin/social/?clicker_id='.$click->clicker_id, true) ?>#clicker_<?= $click->clicker_id ?>">Breakdown</a>
      </td>
    </tr>
  <? endforeach ?>
</table>