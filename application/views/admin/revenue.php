<? $this->load->view('admin/date-filter') ?>
<div id="content">
  <div id="report" class="span-24 prepend-top last">
    <h2>Revenue</h2>
    <table>
      <thead>
        <tr>
          <th class="span-5" rowspan="2">Item</th>
          <? $period->set($start_date) ?>
          <? foreach( $period as $key => $name ) : ?>
            <th><?= $name ?></th>
          <? endforeach ?>
        </tr>
      </thead>

      <tbody>
        <? $sections = array(
          'contests'  => 'Design Contests', 
          'freelance' => 'Freelance Projects', 
          'total'     => 'TOTAL'); ?>
        <? foreach( $sections as $section => $caption ): ?>

        <? if( $section == 'total' ): ?>
          </tbody>
          <tfoot>
        <? endif ?>

        <tr>
          <td>
            <strong><?= $caption ?></strong>
            <br/>..... HTW Revenue
            <br/>..... Taxes
          </td>

          <? $period->rewind() ?>
          <? foreach( $period as $key => $name ) : ?>
            <td>
              <strong><?= money($revenue[$key]['total'][$section]) ?></strong>
              <br/><?= money($revenue[$key]['revenue'][$section]) ?>
              <br/><?= money($revenue[$key]['taxes'][$section]) ?>
            </td>
          <? endforeach ?>
        </tr>

        <? endforeach ?>
      </tfoot>
    </table>

    <br/>
    <select id="chart-type-select">
      <option value="revenue" <?= $chart_type=='Revenue' ? 'selected' : ''?>>Revenue</option>
      <option value="taxes" <?= $chart_type=='Taxes' ? 'selected' : ''?>>Taxes</option>
      <option value="value" <?= $chart_type=='Value' ? 'selected' : ''?>>Project Value</option>
    </select>
    <div id="revenue_chart"></div>
  </div>
  <a class="action export-btn  multi-click" href="#">export</a>
</div>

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
        $rows = count($gchart['total']);
      ?>
      <? foreach ($data as $d): ?>
        <?="data" . $d?>.addColumn('string', <?="'".$interval."'"?>);
        <?
        switch ($d){
         case "1":
          echo "data".$d.".addColumn('number', 'Freelance');";
          echo "data".$d.".addColumn('number', 'Contests');";
          echo "data".$d.".addColumn('number', 'Total');";
          break;
        }?>
        <?="data".$d?>.addRows(<?=$rows?>);
    <? endforeach ?>
    <? for( $i = 0; $i < $rows; $i ++ ): ?>
        <? foreach( $data as $d ): ?>
           <?="data".$d?>.setValue(<?=$i?>, 0, '<?= $gchart_xname[$i] ?>');
        <? endforeach ?>
        data1.setValue(<?=$i?>, 1, <?= $gchart['freelance'][$i] ?>);
        data1.setValue(<?=$i?>, 2, <?= $gchart['contests'][$i] ?>);
        data1.setValue(<?=$i?>, 3, <?= $gchart['total'][$i] ?>);
    <? endfor ?>

    var chart1 = new google.visualization.LineChart(document.getElementById("revenue_chart"));
    chart1.draw(data1, {width: 700, height: 300, title: <?="'" . $chart_type . " by " . $interval . "'"?>});
  }
--></script>