<?
  $columns = array(
    'subscribed_users'      => 'number'
  );

  $total = array();
  foreach( $columns as $key => $value ) $total[$key] = 0;
?>
<div id="report" class="span-24 prepend-top last">
  <table class="span-14">
    <thead>
      <tr>
        <th class="first span-1" rowspan="2">ID</th>
        <th class="span-7" rowspan="2">Event Group</th>
        <th class="span-6" colspan="4">Subscribed Users</th>
      </tr>
      <tr>
        <th colspan="2">Email</th>
        <th colspan="2">Sharing</th>
      </tr>
    </thead>
    <tbody>
    <? foreach( $notifications as $cur ): ?>
      <? foreach( $total as $key => $value ) $total[$key] += $cur->$key; ?>
      <tr>
        <td class="first"><?= $cur->event_id ?></td>
        <td><?= $cur->event_name ?></td>
        <td><?= $cur->subscribed_users ?></td>
        <td><?= round(100*$cur->subscribed_users/$cur->total_users,0) ?>%</td>
        <td><?= $cur->sharing_users ?></td>
        <td><?= round(100*$cur->sharing_users/$cur->total_users,0) ?>%</td>
      </tr>
    <? endforeach ?>
    </tbody>
    <? if( isset($campaign) ): ?>
    <tfoot>
      <tr>
        <td class="first"><strong>TOTAL</strong></td>
        <? foreach( $columns as $key => $value ): ?>
          <? if ($value != 'no_total'): ?>
            <? if( $value == 'money' ): ?>
            <td><strong><?= ($total[$key] == 0)?' ':money($total[$key]) ?></strong></td>
            <? else: ?>
            <td><strong><?= ($total[$key] == 0)?' ':$total[$key] ?></strong></td>
            <? endif ?>
          <? else: ?>
            <td></td>
          <? endif ?>
        <? endforeach ?>
        <td></td>
      </tr>
    </tfoot>
    <? endif ?>
  </table>
</div>
