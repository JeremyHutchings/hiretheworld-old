<? $this->load->view('admin/date-filter') ?>
<div id="revenue">
  <div id="content">
    <div class="container">
      <div class="span-24 prepend-top last">
        <div id="report" class="span-20">
          <table class="span-20">
            <thead>
              <tr>
                <th class="first">Product</th>
                <th class="span-3"># Projects</th>
                <th class="span-3" colspan="2">Revenue</th>
                <th class="span-3">COGS</th>
                <th class="span-3">Taxes</th>
                <th class="span-3 last" colspan="2">HTW Income</th>
              </tr>
              <tr>
                <th colspan="2"></th>
                <th class="span-1">Total</th>
                <th class="span-1">Average</th>
                <th colspan="2"></th>
                <th class="span-3">Total</th>
                <th class="span-3">Average</th>
              </tr>
            </thead>

            <? // Design Contests  // ?>
            <? if( isset($breakdown['contests']) && is_array($breakdown['contests']) ) : ?>
              <? $amounts = admin_revenue_parts($summary['contests']) ?>
              <tr class="clickable" >
                <td><strong><?= wordwrap('Design Contests') ?></strong></td>
                <td><strong><?= $summary['contests']['proj_cnt'] ?></strong></td>
                <td><strong><?= wordwrap(money($amounts['revenue']), 15, "<br>", true) ?></strong></td>
                <td><strong><?= wordwrap(money($amounts['revenue'] / $summary['contests']['proj_cnt'] ), 15, "<br>", true) ?></strong></td>
                <td><strong><?= wordwrap(money($amounts['cogs']), 15, "<br>", true) ?></strong></td>
                <td><strong><?= wordwrap(money($amounts['taxes']), 15, "<br>", true) ?></strong></td>
                <td><strong><?= wordwrap(money($amounts['income']), 15, "<br>", true) ?></strong></td>
                <td><strong><?= wordwrap(money($amounts['income'] / $summary['contests']['proj_cnt'] ), 15, "<br>", true) ?></strong></td>
              </tr>
              <tr class="hidden">
                <td colspan="8">
                  <table> 
                    <? foreach($breakdown['contests'] as $project_type=>$data): ?>
                      <? $amounts = admin_revenue_parts($data) ?>
                      <tr>
                        <td class="span-3"><?= $contest_types[$project_type] ?></td>
                        <td class="span-3"><?= $data['proj_cnt'] ?></td>
                        <td class="span-3"><?= wordwrap(money($amounts['revenue']), 15, "<br>", true) ?></td>
                        <td class="span-3"><?= wordwrap(money($amounts['revenue'] / $data['proj_cnt']) , 15, "<br>", true) ?></td>
                        <td class="span-3"><?= wordwrap(money($amounts['cogs']), 15, "<br>", true) ?></td>
                        <td class="span-3"><?= wordwrap(money($amounts['taxes']), 15, "<br>", true) ?></td>
                        <td class="span-3"><?= wordwrap(money($amounts['income']), 15, "<br>", true) ?></td>
                        <td class="span-3 last"><?= wordwrap(money($amounts['income'] / $data['proj_cnt']), 15, "<br>", true) ?></td>
                      </tr>
                    <? endforeach ?>
                  </table>
                </td>
              </tr>
            <? endif ?>

            <? if( isset($breakdown['freelance']) && is_array($breakdown['freelance']) ) : ?>
              <? $amounts = admin_revenue_parts($summary['freelance']) ?>
              <tr class="clickable" >
                <td><strong>Freelancer</strong></td>
                <td><strong><?= $summary['freelance']['proj_cnt'] ?></strong></td>
                <td><strong><?= wordwrap(money($amounts['revenue']), 15, "<br>", true) ?></strong></td>
                <td><strong><?= wordwrap(money($amounts['revenue'] / $summary['freelance']['proj_cnt'] ), 15, "<br>", true) ?></strong></td>
                <td><strong><?= wordwrap(money($amounts['cogs']), 15, "<br>", true) ?></strong></td>
                <td><strong><?= wordwrap(money($amounts['taxes']), 15, "<br>", true) ?></strong></td>
                <td><strong><?= wordwrap(money($amounts['income']), 15, "<br>", true) ?></strong></td>
                <td><strong><?= wordwrap(money($amounts['income'] / $summary['freelance']['proj_cnt'] ), 15, "<br>", true) ?></strong></td>
              </tr>
              <tr class="hidden">
                <td colspan="8">
                  <table class="span-19"> 
                    <? foreach($breakdown['freelance'] as $project_type=>$data): ?>
                      <? $amounts = admin_revenue_parts($data) ?>
                      <tr>
                        <td class="first"><?= wordwrap($job_types[$project_type]) ?></td>
                        <td class="span-3"><?= $data['proj_cnt'] ?></td>
                        <td class="span-3"><?= wordwrap(money($amounts['revenue']), 15, "<br>", true) ?></td>
                        <td class="span-3"><?= wordwrap(money($amounts['revenue'] / $data['proj_cnt'] ), 15, "<br>", true) ?></td>
                        <td class="span-3"><?= wordwrap(money($amounts['cogs']), 15, "<br>", true) ?></td>
                        <td class="span-3"><?= wordwrap(money($amounts['taxes']), 15, "<br>", true) ?></td>
                        <td class="span-3"><?= wordwrap(money($amounts['income']), 15, "<br>", true) ?></td>
                        <td class="span-3"><?= wordwrap(money($amounts['income'] / $data['proj_cnt'] ), 15, "<br>", true) ?></td>
                      </tr>
                    <? endforeach ?>
                  </table>
                </td>
              </tr>
            <? endif ?>

            <? $amounts = admin_revenue_parts($summary['total']) ?>
            <? $num_contests = isset($summary['contests']['proj_cnt']) ?  $summary['contests']['proj_cnt'] : 0 ?>
            <? $num_freelance = isset($summary['freelance']['proj_cnt']) ?  $summary['freelance']['proj_cnt'] : 0 ?>
            <? $total_projects = $num_contests + $num_freelance; ?>
            <tr class="total">
              <td><strong>Total</strong></td>
              <td><strong><?= $total_projects ?></strong></td>
              <td><strong><?= wordwrap(money($amounts['revenue']), 15, "<br>", true) ?></strong></td>
              <td><strong><?= wordwrap(money($amounts['revenue'] / $total_projects), 15, "<br>", true) ?></strong></td>
              <td><strong><?= wordwrap(money($amounts['cogs']), 15, "<br>", true) ?></strong></td>
              <td><strong><?= wordwrap(money($amounts['taxes']), 15, "<br>", true) ?></strong></td>
              <td><strong><?= wordwrap(money($amounts['income']), 15, "<br>", true) ?></strong></td>
              <td><strong><?= wordwrap(money($amounts['income'] / $total_projects), 15, "<br>", true) ?></strong></td>
            </tr>
          </table>
        </div>
      </div>
    </div>
    <select id="chart-type-select">
      <option value="revenue" <?= $chart_type=='Revenue' ? 'selected' : ''?>>Revenue</option>
      <option value="taxes" <?= $chart_type=='Taxes' ? 'selected' : ''?>>Taxes</option>
      <option value="income" <?= $chart_type=='Income' ? 'selected' : ''?>>HTW Income</option>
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
        $rows = count($gchart_total);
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
    <? for($i=0; $i<$rows; $i++): ?>
        <? foreach ($data as $d): ?>
           <?="data".$d?>.setValue(<?=$i?>, 0, '<?=$gchart_xname[$i]?>');
        <? endforeach ?>
        data1.setValue(<?=$i?>, 1,<?=$gchart_freelance[$i]?>);
        data1.setValue(<?=$i?>, 2,<?=$gchart_contests[$i]?>);
        data1.setValue(<?=$i?>, 3,<?=$gchart_total[$i]?>);

    <? endfor ?>

    var chart1 = new google.visualization.LineChart(document.getElementById("revenue_chart"));
    chart1.draw(data1, {width: 700, height: 300, title: <?="'" . $chart_type . " by " . $interval . "'"?>});
  }
--></script>