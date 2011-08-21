<div id="report" class="span-24 prepend-top last">
  <table class="span-24">
    <thead>
      <tr>
        <th class="first span-8" rowspan=2>Campaign</th>
        <th class="span-4" rowspan=2>Registered Users</th>
        <th colspan=2>Active Users</th>
        <th colspan=2>Contests</th>
        <th colspan=2>Jobs</th>
      </tr>
      <tr>
        <th class="span-3">Contractors</th>
        <th class="span-3">Employers</th>
        <th class="span-3">Started</th>
        <th class="span-3">Total Budget</th>
        <th class="span-3">Posted</th>
        <th class="span-3">Total Budget</th>
      </tr>
    </thead>
    <tbody>
    <? foreach( $columns as $key => $value ) $total[$key] = 0; ?>
    <? foreach( $report as $cur ): if( is_null($cur->campaign) ) continue; ?>
      <tr>
      <? foreach( $groups as $group_name ): ?>
        <td class="first item"><strong><?= $cur->$group_name ?></strong></td>
      <? endforeach ?>
      <? foreach( $columns as $key => $value ): ?>
        <? if( $value == 'money' ): ?>
        <td><?= ($cur->$key == 0)?'':money($cur->$key) ?></td>
        <? else: ?>
        <td><?= ($cur->$key == 0)?'':$cur->$key ?></td>
        <? endif ?>
      <?  $total[$key] += $cur->$key;  ?>
      <? endforeach ?>
      </tr>
    <? endforeach ?>
    </tbody>
    <tfoot>
      <tr>
        <td class="first"><strong>TOTAL</strong></td>
        <? foreach( $columns as $key => $value ): ?>
        <? if( $value == 'money' ): ?>
        <td><strong><?= ($total[$key] == 0)?' ':money($total[$key]) ?></strong></td>
        <? else: ?>
        <td><strong><?= ($total[$key] == 0)?' ':$total[$key] ?></strong></td>
        <? endif ?>
        <? endforeach ?>
      </tr>
    </tfoot>
  </table>
</div>
