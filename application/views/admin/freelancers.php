<? $this->load->view('admin/date-filter') ?>
<div id="content">
  <div id="report" class="span-24 prepend-top last">
    <h2>Freelancers Stats</h2>
    <table>
      <thead>
        <tr>
          <th class="span-4">Freelancer Accounts</th>
          <?
          $period->set($start_date);
          do
          {
            echo '<th>' .$period->name() .'</th>';
          }
          while( $period->next() );
          ?>
        </tr>
      </thead>
      <tbody>

        <? // TOTAL USERS // ?>
        <tr>
          <td><strong>Total HTW Users</strong></td>
          <? $period->set($start_date) ?>
          <? foreach( $period as $key=>$name ) : ?>
            <td><?= ( isset($total_users_key[$key]) ) ? $total_users_key[$key] : ' ' ?></td>
          <? endforeach ?>
        </tr>

        <? // NEW INACTIVE FREELANCERS // ?>
        <tr>
          <td><strong>New Prospective Freelancers</strong></td>
          <? $period->set($start_date) ?>
          <? do { ?>
            <? $num = 0 ?>
            <? foreach ( $new_inactive_freelancers as $index=>$cur ) : ?>
              <? if( $cur->array_key == $period->key() ) : ?>
                <? $num = $cur->cnt ?>
                <? unset($new_inactive_freelancers[$index]) ?>
                <? break ?>
              <? endif ?>
            <? endforeach ?>
            <td>
              <?
              $filter = array(
                'prospective_freelancer[min]='.$period->firstDate(),
                'prospective_freelancer[max]='.$period->lastDate());
               ?>
              <a href="<?= site_url('admin/listUsers').'?'.implode('&',$filter) ?>"><?= $num ?></a>
            </td>
          <? } while( $period->next() ) ; ?>
        </tr>

        <? // TOTAL FREELANCERS // ?>
        <tr>
          <td><strong>Total Freelancers</strong></td>
          <? $period->set($start_date) ?>
          <? foreach( $period as $key=>$name ) : ?>
            <td>
              <? if( isset($total_freelancers_key[$key]) ): ?>
              <?
              $filter = array(
                'activity[entries]=on',
                'activity[applications]=on');
               ?>
              <a href="<?= site_url('admin/listUsers').'?'.implode('&',$filter) ?>">
                <?= $total_freelancers_key[$key] ?>
              </a>
            <? else: ?>
              &nbsp;
            <? endif; ?>
            </td>
          <? endforeach ; ?>
        </tr>

        <? foreach($skills as $skill) : ?>
          <? if($skill == 'total') : ?>
            <tr class="clickable total details-skills">
              <td class="top-line"><strong>Skills Breakdown</strong></td>
          <? else : ?>
            <tr class="hidden breakdown details-skills">
              <td>&nbsp;&nbsp;<?= $skill ?></td>
          <? endif ?>
            <? $period->set($start_date) ?>
            <? foreach( $period as $key=>$name ) : ?>
              <td class="<?= $skill == 'total' ? 'top-line' : '' ?>">
                <? if( isset($freelancer_skill_breakdown[$key][$skill]) ) : ?>
                <?
                $filter = array(
                  'registration_date[min]='.$period->firstDate(),
                  'registration_date[max]='.$period->lastDate(),
                  'skill='. urlencode($skill),
                  'freelancers_only=on');
                 ?>
                  <? if($skill != 'total') : ?>
                    <a title="<?= $skill ?>" href="<?= site_url('admin/listUsers') . '?' . implode('&', $filter) ?>"><?= $freelancer_skill_breakdown[$key][$skill] ?></a>
                  <? else : ?>
                    <?= $freelancer_skill_breakdown[$key][$skill] ?>
                  <? endif ?>
                <? else : ?>
                 &nbsp;
                <? endif ?>
              </td>
            <? endforeach ?>
          </tr>
        <? endforeach ?>

        <? // PERCENTAGE FREELANCERS // ?>
        <tr>
          <td class="top-line"><strong>Percent of Users</strong></td>
          <? $period->set($start_date) ?>
          <? foreach( $period as $key=>$name ) : ?>
            <td class="top-line">
              <? if( isset($total_freelancers_key[$key]) && isset($total_users_key[$key]) ) : ?>
                <?= round(($total_freelancers_key[$key] / $total_users_key[$key] ) * 100, 0) . '%' ?>
              <? else : ?>
                0
              <? endif ?>
            </td>
          <? endforeach ?>
        </tr>

        <? // ACTIVE FREELANCERS // ?>
        <tr>
          <td><strong>&nbsp;&nbsp;Active</strong></td>
          <? $period->set($start_date) ?>
          <? do { ?>
            <? $num = 0 ?>
            <? foreach ( $active_freelancers as $index=>$cur ) : ?>
              <? if( $cur->array_key == $period->key() ) : ?>
                <? $num = $cur->cnt ?>
                <? unset($active_freelancers[$index]) ?>
                <? break ?>
              <? endif ?>
            <? endforeach ?>
            <td>
              <?
              $filter = array(
                'active_freelancer[min]='.$period->firstDate(),
                'active_freelancer[max]='.$period->lastDate());
               ?>
              <a href="<?= site_url('admin/listUsers').'?'.implode('&',$filter) ?>"><?= $num ?></a>
            </td>
          <? } while( $period->next() ) ; ?>
        </tr>

        <? // NEW FREELANCERS // ?>
        <tr>
          <td><strong>&nbsp;&nbsp;New</strong></td>
          <? $period->set($start_date) ?>
          <? do { ?>
            <? $num = 0 ?>
            <? foreach ( $new_freelancers as $index=>$cur ) : ?>
              <? if( $cur->array_key == $period->key() ) : ?>
                <? $num = $cur->cnt ?>
                <? unset($new_freelancers[$index]) ?>
                <? break ?>
              <? endif ?>
            <? endforeach ?>
            <td>
              <?
              $filter = array(
                'active_freelancer[min]='.$period->firstDate(),
                'active_freelancer[max]='.$period->lastDate(),
                'active_freelancer[new]=on');
               ?>
              <a href="<?= site_url('admin/listUsers').'?'.implode('&',$filter) ?>"><?= $num ?></a>
            </td>
          <? } while( $period->next() ) ; ?>
        </tr>

        <? // REPEAT FREELANCERS // ?>
        <tr>
          <td><strong>&nbsp;&nbsp;Repeat</strong></td>
          <? $period->set($start_date) ?>
          <? do { ?>
            <? $num = 0 ?>
            <? foreach ( $repeat_freelancers as $index=>$cur ) : ?>
              <? if( $cur->array_key == $period->key() ) : ?>
                <? $num = $cur->cnt ?>
                <? unset($repeat_freelancers[$index]) ?>
                <? break ?>
              <? endif ?>
            <? endforeach ?>
            <td>
              <?
              $filter = array(
                'active_freelancer[min]='.$period->firstDate(),
                'active_freelancer[max]='.$period->lastDate(),
                'active_freelancer[repeat]=on');
               ?>
              <a href="<?= site_url('admin/listUsers').'?'.implode('&',$filter) ?>"><?= $num ?></a>
            </td>
          <? } while( $period->next() ) ; ?>
        </tr>

      </tbody>
    </table>
  </div>
</div>

<div id="freelancers_chart"></div>

  <script type="text/javascript" src="https://www.google.com/jsapi"></script>
  <script type="text/javascript"><!--
    google.load("visualization", "1", {packages:["corechart"]});
    google.setOnLoadCallback(drawChart);
      function drawChart() {
        <? $data = array("1")?>
        <? foreach ($data as $d): ?>
          var <?="data" . $d?> = new google.visualization.DataTable();
        <? endforeach ?>
        <?
          $interval = $chartInterval;
          $rows = count($gchart_freelancers['new']);
        ?>
        <? foreach ($data as $d): ?>
          <?="data" . $d?>.addColumn('string', <?="'".$interval."'"?>);
          <?
          switch ($d){
           case "1":
            echo "data".$d.".addColumn('number', 'New Freelances');";
            echo "data".$d.".addColumn('number', 'New Prospective Freelances');";
            break;
          }?>
          <?="data".$d?>.addRows(<?=$rows?>);
      <? endforeach ?>
      <? for( $i = 0; $i < $rows; $i ++ ): ?>
          <? foreach( $data as $d ): ?>
             <?="data".$d?>.setValue(<?=$i?>, 0, '<?= $gchart_xname_freelancers[$i] ?>');
          <? endforeach ?>
          data1.setValue(<?=$i?>, 1, <?= $gchart_freelancers['new'][$i] ?>);
          data1.setValue(<?=$i?>, 2, <?= $gchart_freelancers['inactive'][$i] ?>);
      <? endfor ?>

      var chart1 = new google.visualization.LineChart(document.getElementById("freelancers_chart"));
      chart1.draw(data1, {width: 700, height: 300, title: <?="'New freelancers by " . $interval . "'"?>});
    }
  --></script>