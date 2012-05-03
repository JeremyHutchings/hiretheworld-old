<h2>Shared Content Stats</h2>
<table id="content_stats">
  <tr>
    <th>Content</th>
    <th># Clicks ( <?= $total_clicks ?> )</th>
    <th>Actions</th>
  </tr>
  <? foreach( $content_clicks as $click ): $content_data = 'page_'.$click->page ?>
    <tr>
      <td><?= socialclick::getPage( $click->page )->name ?></td>
      <td><?= $click->clicks ?></td>
      <td><a href="<?= site_url('admin/social/?page='.$click->page, true) ?>#page_<?= $click->page ?>">Breakdown</a></td>
    </tr>
    <? if( isset( $$content_data ) ): ?>
      <tr>
        <td colspan="3">
          <table>
            <tr>
              <th>Clicker ( <?= $content_clickers ?> )</th>
              <th># Clicks</th>
              <th>Medium</th>
              <th>Originating Page</th>
            </tr>
            <? foreach ( $$content_data as $data ): ?>
              <tr>
                <td><?= $data->clicker_name ?></td>
                <td><?= $data->clicks ?></td>
                <td><?= socialclick::getType( $data->type )->name ?></td>
                <td><?= str_replace('-', ' ', $data->ref) ?></td>
              </tr>
            <? endforeach ?>
          </table>
        </td>
      </tr>
    <? endif ?>
  <? endforeach ?>
</table>
<hr />
<h2>Clicker Stats</h2>
<table id="clicker_stats">
  <tr>
    <th>Clicker ( <?= $total_clickers ?> )</th>
    <th># Clicks ( <?= $total_clicks ?> )</th>
    <th>Actions</th>
  </tr>
  <? foreach( $clicker_clicks as $click ): ?>
    <?
      if( is_null($click->clicker_id) )
        $clicker_data = 'clicker_logged_out';
      else
        $clicker_data = 'clicker_'.$click->clicker_id;
    ?>
    <tr id="clicker_<?= $click->clicker_id ?>">
      <td>
        <? if( !empty($click->clicker_id) ): $clicker_id = $click->clicker_id ?>
          <a href="<?= site_url('admin/loginAs/'.$click->clicker_id) ?>">
            <?= $click->user_name ?>
          </a>
        <? else : $clicker_id = 'logged_out' ?>
          <?= $click->user_name ?>
        <? endif ?>
      </td>
      <td><?= $click->clicks ?></td>
      <td>
        <a href="<?= site_url('admin/social/?clicker_id='.$clicker_id, true) ?>#clicker_<?= $clicker_id ?>">Breakdown</a>
      </td>
      <? if( isset( $$clicker_data ) ): ?>
        <tr>
          <td colspan="3">
            <table>
              <tr>
                <th>Content</th>
                <th>Content Owner</th>
                <th>Medium</th>
                <th>Originating Page</th>
              </tr>
              <? foreach( $$clicker_data as $data ): ?>
                <tr>
                  <td><?= socialclick::getPage( $data->page )->name ?></td>
                  <td><?= $data->owner_name ?></td>
                  <td><?= socialclick::getType( $data->type )->name ?></td>
                  <td><?= str_replace('-', ' ', $data->ref) ?></td>
                </tr>
              <? endforeach ?>
            </table>
          </td>
        </tr>
      <? endif ?>
    </tr>
  <? endforeach ?>
</table>