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
      <? $this->load->view('admin/admin-header'); ?>
    </div>
  </div>

  <div id="content">
    <div class="container">
      <div class="span-24 prepend-top last">
        <div class="span-24">
          <table class="span-24">
            <tr>
              <th class="first span-12" COLSPAN="4">Users Registered</th>
            </tr>
            <tr>
              <td class="first"><strong>Total users registered as of <?= format($end_date,'M j, Y') ?>:</strong></td>
              <td><?=$total_users ?></td>
              <td><strong>New users registered since <?= format($start_date,'M j, Y') ?>:</strong></td>
              <td><?=$total_new_users ?></td>
            </tr>
            <tr>
              <td class="first" COLSPAN="2"><div id="chart_div3"></div></td>
              <td class="first" COLSPAN="2"><div id="chart_div1"></div></td>
            </tr>
          </table>
        </div>
        <h2>Expert Categories Breakdown</h2>(the numbers indicate how many people have chosen each category as their area of expertise)
        <div class="users-subcategories">
          <table class="span-24">
            <tr>
              <th class="first span-8">Category</th>
              <th class="span-4">Total</th>
              <th class="span-4">New</th>
            </tr>
            <? foreach( $categories as $category ): ?>
            <tr>
              <? if ( !$category->category ): ?>
              <td class="first"><strong>TOTAL</strong></td>
              <td><strong><?= $category->total_users ?></strong></td>
              <td><strong><?= $category->new_users ?></strong></td>
              <? else: ?>
              <td class="first"><strong><?= $category->category ?></strong></td>
              <td>
                <a href="<?= site_url('admin/listUsers/category/'.$category->category_id) ?>">
                  <?= $category->total_users ?>
                </a>
              </td>
              <td>
                <a href="<?= site_url('admin/listUsers/category/'.$category->category_id.'/'.$start_date.'/'.$end_date) ?>">
                  <?= $category->new_users ?>
                </a>
              </td>
              <? endif ?>
            </tr>
            <? endforeach ?>
          </table>
        </div>
        <h2>Campaigns Breakdown</h2>
        <div class="users-campaigns">
          <table class="span-24">
            <tr>
              <th class="first span-8">Campaign</th>
              <th class="span-4">Total</th>
              <th class="span-4">New</th>
            </tr>
            <? foreach( $campaigns as $campaign ): ?>
            <tr>
              <? if ( !$campaign->campaign ): ?>
              <td class="first"><strong>TOTAL</strong></td>
              <td><strong><?= $campaign->total_users ?></strong></td>
              <td><strong><?= $campaign->new_users ?></strong></td>
              <? else: ?>
              <td class="first"><strong><?= $campaign->campaign ?></strong></td>
              <td>
                <a href="<?= site_url('admin/listUsers/campaign/'.$campaign->campaign_id) ?>">
                  <?= $campaign->total_users ?>
                </a>
              </td>
              <td>
                <a href="<?= site_url('admin/listUsers/campaign/'.$campaign->campaign_id.'/'.$start_date.'/'.$end_date) ?>">
                  <?= $campaign->new_users ?>
                </a>
              </td>
              <? endif ?>
            </tr>
            <? endforeach ?>
          </table>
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
          <? //echo '<pre>'.var_export($users, true).'</pre>'; 
            $this_segment = $users['0']['first_char'];
            $segments = '<div class="span-22"><a name="top" /><h3><a href="#'.$this_segment.'">'.$this_segment.'</a></h3> &middot; ';
            $user_list = '<div class="portalBlock span-5">';
            $user_list .= '<div class="portalHeader span-5"><h3><a name="'.$this_segment.'">'.$this_segment.'</a></h3></div>';
            $user_list .= '<div class="portalContent span-5">';
            
            foreach($users as $user)
            {
              if ($user['first_char'] <> $this_segment)
              {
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
            }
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
    <? foreach ($data as $d):?>
      var <?="chart".$d?> = new google.visualization.LineChart(document.getElementById(<?="'chart_div".$d."'"?>));
      <?="chart".$d?>.draw(<?="data".$d?>, {width: 400, height: 200, title: <?="'Number of Users by ".$interval."'"?>});
      <? endforeach ?>
      }
--></script>