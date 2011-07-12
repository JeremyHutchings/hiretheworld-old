<div id="users">
    <div id="header-yellow">
      <div class="container">
        <div class="span-24">
          <h1>Users</h1>
        </div>
        <div class="span-24 append-bottom">
          <h3>Showing stats from <?= format($start_date,'M j, Y') ?> to <?= format($end_date,'M j, Y') ?></h3>
      </div>
        <div class="span-4 last append-bottom">
        <a href="#" id="filter-link" class="action">Change Date Range</a>
      </div>
      <div class="span-24 hidden append-bottom" id="filter-content">
        <div class="span-24">
          <div class="span-3">
            <a href="<?= site_url('admin/users/'.date('Y-m-d',subtract_date(1,'day')).'/'.date('Y-m-d')) ?>">Last 1 Day</a>
          </div>
          <div class="span-3">
            <a href="<?= site_url('admin/users/'.date('Y-m-d',subtract_date(1,'week')).'/'.date('Y-m-d')) ?>">Last Week</a>
          </div>
          <div class="span-3">
            <a href="<?= site_url('admin/users/'.date('Y-m-d',subtract_date(1,'month')).'/'.date('Y-m-d')) ?>">Last Month</a>
          </div>
          <div class="span-3">
            <a href="<?= site_url('admin/users/'.date('Y-m-d',subtract_date(2,'months')).'/'.date('Y-m-d')) ?>">Last 2 Months</a>
          </div>
          <div class="span-3">
            <a href="<?= site_url('admin/users/'.date('Y-m-d',subtract_date(3,'months')).'/'.date('Y-m-d')) ?>">Last 3 Months</a>
          </div>
          <div class="span-3">
            <a href="<?= site_url('admin/users/'.date('Y-m-d',subtract_date(6,'months')).'/'.date('Y-m-d')) ?>">Last 6 Months</a>
          </div>
          <div class="span-3">
            <a href="<?= site_url('admin/users/'.date('Y-m-d',subtract_date(12,'months')).'/'.date('Y-m-d')) ?>">Last Year</a>
          </div>
        </div>
        <div class="span-24 last prepend-top">
          <div class="span-24">
            <div class="span-3">
              <?= form_label('Start Date:') ?>
            </div>
            <div class="span-3">
              <?= form_input('start_date',date('Y-m-d',strtotime($start_date)),'class="span-3 date"') ?>
            </div>
          </div>
          <div class="span-24">
            <div class="span-3">
              <?= form_label('End Date:') ?>
            </div>
            <div class="span-3">
              <?= form_input('end_date',date('Y-m-d',strtotime($end_date)),'class="span-3 date"') ?>
            </div>
            <div class="span-2">
              <a href="#" class="action" id="submit-date">Go</a>
            </div>
          </div>
        </div>
      </div>
        <div id="sub-tabs" class="span-24">
          <ul>
            <li class="current"><a href="<?= site_url('admin/users') ?>">Users</a></li>
            <li><a href="<?= site_url('admin/withdrawals') ?>">Withdrawals</a></li>
            <li><a href="<?= site_url('admin/unpaidProjects') ?>">Unpaid Projects</a></li>
            <li><a href="<?= site_url('admin/revenue') ?>">Revenue</a></li>
            <li><a href="<?= site_url('admin/refunds') ?>">Refunds</a></li>
            <li><a href="<?= site_url('admin/financial_summary') ?>">Financials</a></li>
            <li><a href="<?= site_url('admin/leaderboard') ?>">Leaderboard</a></li>
            <li><a href="<?= site_url('admin/jobs') ?>">Jobs</a></li>
          </ul>
        </div>
      </div>
      </div>

    <div id="content">
      <div class="container">
         <div class="span-24 prepend-top last">
            <div class="span-24">
                <table class="span-24">
              <tr>
                <th class="first span-12" COLSPAN="2">Freelancers</th>
                <th COLSPAN="2" class="span-12 last">Active Freelancers (logged in within 30 days before <?= format($end_date,'M j, Y') ?>)</th>
              </tr>
              <tr>
                <td class="first"><strong>Total New Freelancers</strong></td>
                <td><?=$total_new_users ?></td>
                <td><strong>Total Active New Freelancers</strong></td>
                <td><?=$total_active_new_users ?></td>
              </tr>
              <tr>
                <td class="first" COLSPAN="2"><div id="chart_div1"></div></td>
                <td COLSPAN="2"><div id="chart_div2"></div> *Note: The graph displays the number of active users at the time, not those who are still active today.</td>
              </tr>
              <tr>
                <td class="first"><strong>Total Freelancers</strong></td>
                <td><?=$total_users ?></td>
                <td><strong>Total Active Freelancers</strong></td>
                <td><?=$total_active_users ?></td>
              </tr>
              <tr>
                <td class="first" COLSPAN="2"><div id="chart_div3"></div></td>
                <td COLSPAN="2"><div id="chart_div4"></div> *Note: The graph displays the number of active users at the time, not those who are still active today.</td>
              </tr>
            </table>
          </div>
          <div class="user-breakdown">
            <a href="#" class="expand">[ + ]</a>
            <a href="#" class="collapse hidden">[ - ]</a>
            <strong>Users Subcategory Breakdown</strong>
            <div class="users-subcategories hidden">
              <table class="span-24">
                  <tr>
                    <th class="first span-8">Category</th>
                    <th class="span-4">Total</th>
                    <th class="span-4" >Total New</th>
                    <th class="span-4">Total Active</th>
                    <th class="span-4">Total New Active</th>
                  </tr>
                  <?foreach($categories as $category):?>
                  <tr>
                    <td class="first"><strong><?=$category?></strong></td>
                    <td><?=$total_categories[$category]?></td>
                    <td><?=$total_new_categories[$category]?></td>
                    <td><?=$total_active_categories[$category]?></td>
                    <td><?=$total_new_active_categories[$category]?></td>
                  </tr>
                  <? endforeach ?>
                </table>
              </div>
          </div>
      </div>
  </div>
   <div class="container">
    <div class="users">
      <a href="#" class="expand-list">[ + ]</a>
      <a href="#" class="collapse-list hidden">[ - ]</a>
      <strong>User List</strong>
      <div class="user-list hidden">
        <p>You know the drill: Click on a user to login as them; click on a letter to skip to user names starting with that letter; press ctrl+f to search.</p>
        <? #echo '<pre>'.var_export($users, true).'</pre>'; ?>
        <?
          $this_segment = $users['0']['first_char'];
          $segments = '<div class="span-22"><a name="top" /><h3><a href="#'.$this_segment.'">'.$this_segment.'</a></h3> &middot; ';
          $user_list = '<div class="portalBlock span-5">';
          $user_list .= '<div class="portalHeader span-5"><h3><a name="'.$this_segment.'">'.$this_segment.'</a></h3></div>';
          $user_list .= '<div class="portalContent span-5">';
          
          foreach($users as $user):
            if ($user['first_char'] <> $this_segment) {
              $user_list .= '</div>';
              $user_list .= '</div>';
              $this_segment = $user['first_char'];
              $segments .= '<h3><a href="#'.$this_segment.'">'.$this_segment.'</a></h3> &middot; ';
              $user_list .= '<div class="portalBlock span-5">';
              $user_list .= '<div class="portalHeader span-5"><h3><a name="'.$this_segment.'">'.$this_segment.'</a></h3> <a href="#top" title="Back to Top">&uarr;</a></div>';
              $user_list .= '<div class="portalContent span-5">';
              $sep = '';
            }
            $user_list .= '<a href="'.HTW.'admin/loginAs/'.$user['id'].'/" target="_blank">'.$user['user_name'].'</a> &middot; ';
          endforeach;
          $user_list .= '</div>';
          $user_list .= '</div>';
          $segments .= '</div>';

          echo $segments;
          echo '<br /><br /><hr />';
          echo $user_list;
        ?>
      </div>
    </div>
    <div class="export-buttons">
      <strong>CRM Usage:</strong>
      <div class="span-4 append-last">
          <a href="<?= site_url('admin/exportAccountsToExcel/'.date('Y-m-d',strtotime($start_date)).'/'.date('Y-m-d',strtotime($end_date))) ?>" class="action">Export Accounts Data</a>
          <a href="<?= site_url('admin/exportContactsToExcel/'.date('Y-m-d',strtotime($start_date)).'/'.date('Y-m-d',strtotime($end_date))) ?>" class="action">Export Contacts Data</a>
          </div>
    </div>
    
  </div>
  
</div>
<script type="text/javascript" src="https://www.google.com/jsapi"></script>
<script type="text/javascript"><!--
  google.load("visualization", "1", {packages:["corechart"]});
  google.setOnLoadCallback(drawChart);
    function drawChart() {
      <? $data = array("1", "2", "3", "4")?>
      <? foreach ($data as $d): ?>
        var <?="data".$d?> = new google.visualization.DataTable();
      <? endforeach ?>
      <? 
      if($month_count >= 4){
       $interval = 'Months';
       $rows = $month_count;
      }
      elseif($week_count >=3){
       $interval = 'Weeks';
       $rows = $week_count;
      }
      elseif($day_count >=2){
       $interval = 'Days';
       $rows = $day_count;
      }?> 
      <? foreach ($data as $d): ?>
          <?="data".$d?>.addColumn('string', <?="'".$interval."'"?>);
          <? 
          switch ($d){
           case "1":
            echo "data".$d.".addColumn('number', 'Total New Freelancers');";
            break;
           case "2":
            echo "data".$d.".addColumn('number', 'Total Active New Freelancers');";
            break;
           case "3":
            echo "data".$d.".addColumn('number', 'Total Freelancers');";
            break; 
           case "4":
            echo "data".$d.".addColumn('number', 'Total Active Freelancers');";
            break;
          }?>
          <?="data".$d?>.addRows(<?=$rows?>);
    <? endforeach ?>
    <? for($i=0; $i<$rows; $i++): ?>
        <? foreach ($data as $d): ?>
           <?="data".$d?>.setValue(<?=$i?>, 0, <?=$gchart_xname[$i]?>);
        <? endforeach ?>
          data1.setValue(<?=$i?>, 1,<?=$gchart_total_new[$i]?>);
        data2.setValue(<?=$i?>, 1,<?=$gchart_total_new_active[$i]?>);
        data3.setValue(<?=$i?>, 1,<?=$gchart_total[$i]?>);
        data4.setValue(<?=$i?>, 1,<?=$gchart_total_active[$i]?>);
    <? endfor ?>
    <? foreach ($data as $d):?>
      var <?="chart".$d?> = new google.visualization.LineChart(document.getElementById(<?="'chart_div".$d."'"?>));
      <?="chart".$d?>.draw(<?="data".$d?>, {width: 400, height: 200, title: <?="'Company Performance by ".$interval."'"?>});
      <? endforeach ?>
      }
--></script>