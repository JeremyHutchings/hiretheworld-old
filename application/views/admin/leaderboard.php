<div id="header-yellow">
  <div class="container">
  	<div class="span-24">
    	<h1>Crowd Leaderboard for Videographers</h1>
    </div>
    <div class="span-24 append-bottom">
        <h3>Showing stats from <?= format($start_date,'M j, Y') ?> to <?= format($end_date,'M j, Y') ?></h3>
    </div>
    <div class="span-5 last append-bottom">
        <a href="#" class="action" id="filter-link">Change Date Range</a>
    </div>
      <div class="span-24 hidden append-bottom" id="filter-content">
        <div class="span-24">
          <div class="span-2">
            <a href="<?= site_url('admin/leaderboard/'.date('Y-m-d',subtract_date(1,'day')).'/'.date('Y-m-d')) ?>">Last 1 Day</a>
          </div>
          <div class="span-2">
            <a href="<?= site_url('admin/leaderboard/'.date('Y-m-d',subtract_date(1,'week')).'/'.date('Y-m-d')) ?>">Last Week</a>
          </div>
          <div class="span-2">
            <a href="<?= site_url('admin/leaderboard/'.date('Y-m-d',subtract_date(1,'month')).'/'.date('Y-m-d')) ?>">Last Month</a>
          </div>
          <div class="span-3">
            <a href="<?= site_url('admin/leaderboard/'.date('Y-m-d',subtract_date(2,'months')).'/'.date('Y-m-d')) ?>">Last 2 Months</a>
          </div>
          <div class="span-3">
            <a href="<?= site_url('admin/leaderboard/'.date('Y-m-d',subtract_date(3,'months')).'/'.date('Y-m-d')) ?>">Last 3 Months</a>
          </div>
          <div class="span-3">
            <a href="<?= site_url('admin/leaderboard/'.date('Y-m-d',subtract_date(6,'months')).'/'.date('Y-m-d')) ?>">Last 6 Months</a>
          </div>
          <div class="span-2">
            <a href="<?= site_url('admin/leaderboard/'.date('Y-m-d',subtract_date(12,'months')).'/'.date('Y-m-d')) ?>">Last Year</a>
          </div>
          <div class="span-6">
            <a href="<?= site_url('admin/leaderboard/') ?>">The Start of Videographer Recruitment</a>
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
        <li><a href="<?= site_url('admin/users') ?>">Users</a></li>
        <li><a href="<?= site_url('admin/withdrawals') ?>">Withdrawals</a></li>
        <li><a href="<?= site_url('admin/unpaidProjects') ?>">Unpaid Projects</a></li>
        <li><a href="<?= site_url('admin/revenue') ?>">Revenue</a></li>
        <li><a href="<?= site_url('admin/refunds') ?>">Refunds</a></li>
        <li><a href="<?= site_url('admin/financial_summary') ?>">Financials</a></li>
        <li class="current"><a href="<?= site_url('admin/leaderboard') ?>">Leaderboard</a></li>
        <li><a href="<?=site_url('admin/jobs') ?>">Jobs</a></li>
      </ul>
    </div>
  </div>
</div>
<div id="content">
	<div class="container">
		<div class="span-22 prepend-1 prepend-top append-1 last">
			<table class="span-22 last">
				<tr>
					<th class="first">Rank</th>
					<th>Name</th>
					<th>Recruits</th>
					<th>Percentage</th>
				</tr>
				<? 	$leaderboardObject->sortByRank();
					foreach ($leaderboardObject->_participants as $participant):?>
				<tr>
					<td class="first"><?=$participant->getRank()?></td>
					<td><?=$participant->getName()?></td>
					<td><?=$participant->getAmount()?></td>
					<td><?=$participant->getPercent()?></td>
				</tr>
				<? endforeach ?>
				<tr>
				<td class="summary"></td>
				<td class="summary">Total:</td>
				<td class="summary"><?=$leaderboardObject->getTotal()?></td>
				<td class="summary"></td>
				</tr>
			</table>
	    </div>
	    <div id="chart_div"></div>
	    <div id="chart_div2"></div>
	</div>
</div>
<script type="text/javascript" src="https://www.google.com/jsapi"></script>
<script type="text/javascript"><!--
      google.load("visualization", "1", {packages:["corechart"]});
      google.setOnLoadCallback(drawChart);
      function drawChart() {
        var data = new google.visualization.DataTable();
        data.addColumn('string', 'Participants');
        data.addColumn('number', 'Recruits');
        data.addRows(<?= count($leaderboardObject->_participants)?>);
        var i = 0;
		<? foreach ($leaderboardObject->_participants as $participant):?>
        	data.setValue(i, 0, <?="'".$participant->getName()."'"?>);
        	data.setValue(i, 1, <?=$participant->getAmount()?>);
        	i++;
        <? endforeach ?>
        var chart = new google.visualization.ColumnChart(document.getElementById('chart_div'));
        chart.draw(data, {width: 800, height: 400, title: 'Crowd Leaderboard for Videographers',
                          hAxis: {title: 'Participants', titleTextStyle: {color: 'red'}}
                         });
      }
--></script>
<script type="text/javascript"><!--
	google.load("visualization", "1", {packages:["corechart"]});
	google.setOnLoadCallback(drawChart);
    function drawChart() {
      var data = new google.visualization.DataTable();
      <? if($month_count >= 4): ?>
		  data.addColumn('string', 'Month');
		  <? foreach($leaderboardObject->_participants as $participant):?>
	      	data.addColumn('number', <?="'".$participant->getName()."'" ?>);
	      <? endforeach ?>
	      data.addColumn('number', 'Total');
	      data.addRows(<?=$month_count?>);
		  <? for($i=0; $i<$month_count; $i++): ?>
		  	<? $leaderboardObject->detAmounts(date('Y-m-d',add_date($i,'month',strtotime($start_date))), date('Y-m-d',add_date($i+1,'month',strtotime($start_date))))?>
			<? $leaderboardObject->detTotal()?>
    	    data.setValue(<?=$i?>, 0, <?="'".date('M',add_date($i,'month',strtotime($start_date)))."'"?>);
    	  	<? $j = 1 ?>
		    <? foreach($leaderboardObject->_participants as $participant):?>
  	      		data.setValue(<?=$i?>, <?=$j?>,<?=$participant->getAmount() ?>);
  	      		<? $j++ ?>
  	        <? endforeach ?>
  	        data.setValue(<?=$i?>, <?=$j?>,<?=$leaderboardObject->getTotal()?>);
	      <? endfor ?>
          var chart = new google.visualization.LineChart(document.getElementById('chart_div2'));
          chart.draw(data, {width: 800, height: 400, title: 'Company Performance By Months'});

       <? elseif($week_count >=3): ?>
       	  data.addColumn('string', 'Week');
		  <? foreach($leaderboardObject->_participants as $participant):?>
	      	data.addColumn('number', <?="'".$participant->getName()."'" ?>);
	      <? endforeach ?>
	      data.addColumn('number', 'Total');
	      data.addRows(<?=$week_count?>);
		  <? for($i=0; $i<$week_count; $i++): ?>
		    <? $leaderboardObject->detAmounts(date('Y-m-d',add_date($i,'week',strtotime($start_date))), date('Y-m-d',add_date($i+1,'week',strtotime($start_date))))?>
		    <? $leaderboardObject->detTotal()?>
		  	data.setValue(<?=$i?>, 0, <?="'Week of ".date('Y-m-d',add_date($i,'week',strtotime($start_date)))."'"?>);
 	    	<? $j = 1 ?>
		    <? foreach($leaderboardObject->_participants as $participant):?>
	      		data.setValue(<?=$i?>, <?=$j?>,<?=$participant->getAmount() ?>);
	      		<? $j++ ?>
	        <? endforeach ?>
	        data.setValue(<?=$i?>, <?=$j?>,<?=$leaderboardObject->getTotal()?>);
	      <? endfor ?>
       	  var chart = new google.visualization.LineChart(document.getElementById('chart_div2'));
       	  chart.draw(data, {width: 800, height: 400, title: 'Company Performance By Weeks'});

       	<? elseif($day_count >=2): ?>
       	data.addColumn('string', 'Day');
		  <? foreach($leaderboardObject->_participants as $participant):?>
	      	data.addColumn('number', <?="'".$participant->getName()."'" ?>);
	      <? endforeach ?>
	      data.addColumn('number', 'Total');
	      data.addRows(<?=$day_count?>);
		  <? for($i=0; $i<$day_count; $i++): ?>
		    <? $leaderboardObject->detAmounts(date('Y-m-d',add_date($i,'day',strtotime($start_date))), date('Y-m-d',add_date($i+1,'day',strtotime($start_date))))?>
		    <? $leaderboardObject->detTotal()?>
  	    	data.setValue(<?=$i?>, 0, <?="'".date('Y-m-d',add_date($i,'day', strtotime($start_date)))."'"?>);
  	    	<? $j = 1 ?>
		    <? foreach($leaderboardObject->_participants as $participant):?>
	      		data.setValue(<?=$i?>, <?=$j?>,<?=$participant->getAmount() ?>);
	      		<? $j++ ?>
	        <? endforeach ?>
	        data.setValue(<?=$i?>, <?=$j?>,<?=$leaderboardObject->getTotal()?>);
	      <? endfor ?>
     	  var chart = new google.visualization.LineChart(document.getElementById('chart_div2'));
     	  chart.draw(data, {width: 800, height: 400, title: 'Company Performance By Days'});
       <? endif ?>
      }
--></script>