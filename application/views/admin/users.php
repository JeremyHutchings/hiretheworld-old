<? $this->load->view('admin/date-filter') ?>
<div id="report" class="container">
  <div class="span-24 prepend-top last">
    <table class="span-24">
      <thead>
        <tr>
          <th class="first">Total users registered:</th>
          <th><?=$total_users ?></th>
          <th>New users registered since <?= format($start_date,'M j, Y') ?>:</th>
          <th><?=$total_new_users ?></th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td class="first" colspan="2"><div id="chart_div3"></div></td>
          <td class="first" colspan="2"><div id="chart_div1"></div></td>
        </tr>
      </tbody>
    </table>
  </div>
  <h2>Expert Categories Breakdown</h2>(the numbers indicate how many contractors have chosen each category as their area of expertise)
  <div class="users-subcategories">
    <table class="span-24">
      <thead>
        <tr>
          <th rowspan=2 class="first span-14">Category</th>
          <th colspan=2>Total</th>
          <th colspan=3><?= format($start_date,'M j, Y') ?> - <?= format($end_date,'M j, Y') ?></th>
        </tr>
        <tr>
          <th class="span-2">All</th>
          <th class="span-2">Active</th>
          <th class="span-2">New</th>
          <th class="span-2">Active</th>
          <th class="span-2">New Active</th>
        </tr>
      </thead>
      <? foreach( $categories as $category ): ?>
      <tbody>
        <tr>
          <? if ( $category->category ): ?>
          <td class="first"><strong><?= $category->category ?></strong></td>
          <td>
            <? $filter = array('category_id='.$category->category_id) ?>
            <a href="<?= site_url('admin/listUsers').'?'.implode('&',$filter) ?>">
              <?= $category->total_users ?>
            </a>
          </td>
          <td>
            <? $filter = array('category_id='.$category->category_id, 'activity[entries]=on', 'activity[applications]=on') ?>
            <a href="<?= site_url('admin/listUsers').'?'.implode('&',$filter) ?>">
              <?= $category->total_active_users ?>
            </a>
          </td>
          <td>
            <? $filter = array('category_id='.$category->category_id, 'registration_date[min]='.$start_date, 'registration_date[max]='.$end_date) ?>
            <a href="<?= site_url('admin/listUsers').'?'.implode('&',$filter) ?>">
              <?= $category->new_users ?>
            </a>
          </td>
          <td>
            <? $filter = array('category_id='.$category->category_id, 'activity[entries]=on', 'activity[applications]=on', 'last_record[min]='.$start_date, 'last_record[max]='.$end_date) ?>
            <a href="<?= site_url('admin/listUsers').'?'.implode('&',$filter) ?>">
              <?= $category->active_users ?>
            </a>
          </td>
          <td>
            <? $filter = array('category_id='.$category->category_id, 'activity[entries]=on', 'activity[applications]=on', 'registration_date[min]='.$start_date, 'registration_date[max]='.$end_date, 'last_record[min]='.$start_date, 'last_record[max]='.$end_date) ?>
            <a href="<?= site_url('admin/listUsers').'?'.implode('&',$filter) ?>">
              <?= $category->new_active_users ?>
            </a>
          </td>
          <? endif ?>
        </tr>
      <? endforeach ?>
      </tbody>
      <tfoot>
        <td class="first"><strong>ALL USERS (including those without expert categories chosen)</strong></td>
        <td><strong><?= $total->total_users ?></strong></td>
        <td><strong><?= $total->total_active_users ?></strong></td>
        <td><strong><?= $total->new_users ?></strong></td>
        <td><strong><?= $total->active_users ?></strong></td>
        <td><strong><?= $total->new_active_users ?></strong></td>
      </tfoot>
    </table>
  </div>
</div>

<script type="text/javascript" src="https://www.google.com/jsapi"></script>
<script type="text/javascript"><!--
  google.load("visualization", "1", {packages:["corechart"]});
  google.setOnLoadCallback(drawChart);
    function drawChart() {
      <? $data = array("1", "3")?>
      <? foreach ($data as $d): ?>
        var <?="data".$d?> = new google.visualization.DataTable();
      <? endforeach ?>
      <? 
        $interval = $chartInterval;
        $rows = count($gchart_total);
      ?> 
      <? foreach ($data as $d): ?>
        <?="data".$d?>.addColumn('string', <?="'".$interval."'"?>);
        <? 
        switch ($d){
         case "1":
          echo "data".$d.".addColumn('number', 'New Users');";
          break;
         case "3":
          echo "data".$d.".addColumn('number', 'Total Users');";
          break; 
        }?>
        <?="data".$d?>.addRows(<?=$rows?>);
    <? endforeach ?>
    <? for($i=0; $i<$rows; $i++): ?>
        <? foreach ($data as $d): ?>
           <?="data".$d?>.setValue(<?=$i?>, 0, '<?=$gchart_xname[$i]?>');
        <? endforeach ?>
        data1.setValue(<?=$i?>, 1,<?=$gchart_total_new[$i]?>);
        data3.setValue(<?=$i?>, 1,<?=$gchart_total[$i]?>);
    <? endfor ?>
    var chart1 = new google.visualization.LineChart(document.getElementById("chart_div1"));
    chart1.draw(data1, {width: 400, height: 200, title: <?="'Average New Users per Day by ".$interval."'"?>});
    var chart3 = new google.visualization.LineChart(document.getElementById("chart_div3"));
    chart3.draw(data3, {width: 400, height: 200, title: <?="'Total Number of Users by ".$interval."'"?>});
  }
--></script>