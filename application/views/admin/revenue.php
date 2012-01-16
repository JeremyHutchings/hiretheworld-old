<div id="revenue">
  <div id="header-yellow">
    <div class="container">
      <div class="span-24">
        <h1>Revenue Report</h1>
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
            <a href="<?= site_url('admin/revenue/'.date('Y-m-d',subtract_date(1,'day')).'/'.date('Y-m-d')) ?>">Last 1 Day</a>
          </div>
          <div class="span-3">
            <a href="<?= site_url('admin/revenue/'.date('Y-m-d',subtract_date(1,'week')).'/'.date('Y-m-d')) ?>">Last Week</a>
          </div>
          <div class="span-3">
            <a href="<?= site_url('admin/revenue/'.date('Y-m-d',subtract_date(1,'month')).'/'.date('Y-m-d')) ?>">Last Month</a>
          </div>
          <div class="span-3">
            <a href="<?= site_url('admin/revenue/'.date('Y-m-d',subtract_date(2,'months')).'/'.date('Y-m-d')) ?>">Last 2 Months</a>
          </div>
          <div class="span-3">
            <a href="<?= site_url('admin/revenue/'.date('Y-m-d',subtract_date(3,'months')).'/'.date('Y-m-d')) ?>">Last 3 Months</a>
          </div>
          <div class="span-3">
            <a href="<?= site_url('admin/revenue/'.date('Y-m-d',subtract_date(6,'months')).'/'.date('Y-m-d')) ?>">Last 6 Months</a>
          </div>
          <div class="span-3">
            <a href="<?= site_url('admin/revenue/'.date('Y-m-d',subtract_date(12,'months')).'/'.date('Y-m-d')) ?>">Last Year</a>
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
      <? $this->load->view('admin/admin-header') ?>
    </div>
  </div>
  <div id="content">
    <div class="container">
      <div class="span-24 prepend-top last">
        <div class="span-18">
          <table class="span-18">
            <tr>
              <th class="first">Product</th>
              <th class="span-3"># Transactions</th>
              <th class="span-3">Revenue</th>
              <th class="span-3">COGS</th>
              <th class="span-3">Taxes</th>
              <th class="span-3 last">HTW Income</th>
              <th class="span-2 last">HTW Spendings</th>
            </tr>
            <tr class="clickable">
              <td class="first"><strong>Design Contests</strong></td>
              <td class="span-3"><?= $dt['transactions'] ?></td>
              <td class="span-3"><?= wordwrap(money($dt['revenue']), 15, "<br>", true) ?></td>
              <td class="span-3"><?= wordwrap(money($dt['cogs']), 15, "<br>", true) ?></td>
              <td class="span-3"><?= wordwrap(money($dt['tax']), 15, "<br>", true) ?></td>
              <td class="span-3 last"><strong><?= wordwrap(money($dt['income']), 15, "<br>", true) ?></strong></td>
              <td class="span-2"><?= wordwrap(money($dt['spendings']), 15, "<br>", true) ?></td>
            </tr>
            <tr class="hidden">
              <td colspan="7">
                <table class="">
                  <? foreach($sortedProjectTypes as $projectType): ?>
                    <? if ($projectType['type'] == category::$_TYPES['dt_project']) : ?>
                    <tr>
                      <td class="first"><?= $projectType['name'] ?></td>
                      <td class="span-3"><?= $projectType['transactions'] ?></td>
                      <td class="span-3"><?= wordwrap(money($projectType['revenue']), 15, "<br>", true) ?></td>
                      <td class="span-3"><?= wordwrap(money($projectType['cogs']), 15, "<br>", true) ?></td>
                      <td class="span-3"><?= wordwrap(money($projectType['tax']), 15, "<br>", true) ?></td>
                      <td class="span-3 last"><?= wordwrap(money($projectType['income']), 15, "<br>", true) ?></td>
                      <td class="span-2"><?= wordwrap(money($projectType['spendings']), 15, "<br>", true) ?></td>
                    </tr>
                    <? endif ?>
                  <? endforeach ?>
                </table>
              </td>
            </tr>
            <tr class="clickable">
              <td class="first"><strong>Idea Contests</strong></td>
              <td class="span-3"><?= $ic['transactions'] ?></td>
              <td class="span-3"><?= wordwrap(money($ic['revenue']), 15, "<br>", true) ?></td>
              <td class="span-3"><?= wordwrap(money($ic['cogs']), 15, "<br>", true) ?></td>
              <td class="span-3"><?= wordwrap(money($ic['tax']), 15, "<br>", true) ?></td>
              <td class="span-3 last"><strong><?= wordwrap(money($ic['income']), 15, "<br>", true) ?></strong></td>
              <td class="span-2"><?= wordwrap(money($ic['spendings']), 15, "<br>", true) ?></td>
            </tr>
            <tr class="hidden">
              <td colspan="7">
                <table>
                  <? foreach($sortedProjectTypes as $projectType): ?>
                    <? if ($projectType['type'] == category::$_TYPES['idea_contest']) : ?>
                    <tr>
                      <td class="first"><?= $projectType['name'] ?></td>
                      <td class="span-3"><?= $projectType['transactions'] ?></td>
                      <td class="span-3"><?= wordwrap(money($projectType['revenue']), 15, "<br>", true) ?></td>
                      <td class="span-3"><?= wordwrap(money($projectType['cogs']), 15, "<br>", true) ?></td>
                      <td class="span-3"><?= wordwrap(money($projectType['tax']), 15, "<br>", true) ?></td>
                      <td class="span-3"><?= wordwrap(money($projectType['income']), 15, "<br>", true) ?></td>
                      <td class="span-2 last"><?= wordwrap(money($projectType['spendings']), 15, "<br>", true) ?></td>
                    </tr>
                    <? endif ?>
                  <? endforeach ?>
                </table>
              </td>
            </tr>
            <tr class="clickable">
              <td class="first"><strong>Freelance</strong></td>
              <td class="span-3"><?= $fr['transactions'] ?></td>
              <td class="span-3"><?= wordwrap(money($fr['revenue']), 15, "<br>", true) ?></td>
              <td class="span-3"><?= wordwrap(money($fr['cogs']), 15, "<br>", true) ?></td>
              <td class="span-3"><?= wordwrap(money($fr['tax']), 15, "<br>", true) ?></td>
              <td class="span-3 last"><strong><?= wordwrap(money($fr['income']), 15, "<br>", true) ?></strong></td>
              <td class="span-2"><?= wordwrap(money($fr['spendings']), 15, "<br>", true) ?></td>
            </tr>
            <tr class="hidden">
              <td colspan="7">
                <table class="">
                  <? foreach($sortedSubcategories as $sortedSubcategory):  ?>
                    <tr>
                      <td class="first"><?= $sortedSubcategory['name'] ?></td>
                      <td class="span-3"><?= $sortedSubcategory['transactions'] ?></td>
                      <td class="span-3"><?= wordwrap(money($sortedSubcategory['revenue']), 15, "<br>", true) ?></td>
                      <td class="span-3"><?= wordwrap(money($sortedSubcategory['cogs']), 15, "<br>", true) ?></td>
                      <td class="span-3"><?= wordwrap(money($sortedSubcategory['tax']), 15, "<br>", true) ?></td>
                      <td class="span-3 last"><?= wordwrap(money($sortedSubcategory['income']), 15, "<br>", true) ?></td>
                      <td class="span-2"><?= wordwrap(money($sortedSubcategory['spendings']), 15, "<br>", true) ?></td>
                    </tr>
                  <? endforeach ?>
                </table>
              </td>
            </tr>
            <tr>
              <td class="first"><strong>Total</strong></td>
              <td class="span-3"><?= $dt['transactions'] + $ic['transactions'] + $fr['transactions'] ?></td>
              <td class="span-3"><?= wordwrap(money($dt['revenue']+$ic['revenue']+$fr['revenue']), 15, "<br>", true) ?></td>
              <td class="span-3"><?= wordwrap(money($dt['cogs']+$ic['cogs']+$fr['cogs']), 15, "<br>", true) ?></td>
              <td class="span-3"><?= wordwrap(money($dt['tax']+$ic['tax']+$fr['tax']), 15, "<br>", true) ?></td>
              <td class="span-3 last"><strong><?= wordwrap(money($dt['income']+$ic['income']+$fr['income']), 15, "<br>", true) ?></strong></td>
              <td class="span-2"><?= wordwrap(money($dt['spendings']+$ic['spendings']+$fr['spendings']), 15, "<br>", true) ?></td>
            </tr>
          </table>
          <div class="span-15">
            <div class="span-5 prepend-7">
              <strong>+ Withdrawal Fees: </strong>
            </div>
            <div class="span-3 last">
              <?= money($withdrawal_fees['total']) ?>
            </div>
          </div>
          <div class="span-15">
            <div class="span-5 prepend-7">
              <strong>= Total Income: </strong>
            </div>
            <div class="span-3 last">
              <?= money($withdrawal_fees['total'] + $dt['income']+$ic['income']+$fr['income']) ?>
            </div>
          </div>
          <? if( $data_unavailable ): ?>
            <div class="span-8 prepend-7">
              <strong>Expenses are not available for this time period</strong>
            </div>
          <? else : ?>
            <div clas="span-15">
              <? foreach( $categories as $category ): ?>
                <? if( $expenses[$category->id] > 0 ): ?>
                  <div class="span-5 prepend-7">
                    <strong>- <?= _htmltransform($category->name) ?></strong>:
                  </div>
                  <div class="span-3 last">
                    <?= money( $expenses[$category->id] ) ?>
                  </div>
                <? endif ?>
              <? endforeach ?>
            </div>
            <div class="span-15 prepend-top">
              <div class="span-5 prepend-7">
                <strong>= EBITDA: </strong>
              </div>
              <div class="span-3 last">
                <?= money( $withdrawal_fees['total'] + $dt['income'] - $expenses['total'] ) ?>
              </div>
            </div>
          <? endif ?>
          <div class="span-15 prepend-top">
            <div class="span-4 append-11">
              <a href="#" id="add-expense" class="action">Add Expense</a>
            </div>
            <div class="span-15 hidden prepend-top box" id="expense-container">
              <form id="expense-form" action="<?= site_url('admin/addExpense') ?>" method="post">
                <div class="span-15">
                  <div class="span-3">
                    <?= form_label('Category') ?>
                  </div>
                  <div class="span-10">
                    <?= form_dropdown('category_id',$form_categories) ?>
                    <a href="#" id="add-category">( + ) Add</a>
                  </div>
                </div>
                <div class="span-15 prepend-top">
                  <div class="span-3">
                    <?= form_label('Amount') ?>
                  </div>
                  <div class="span-12 last">
                    <?= form_input('amount') ?>
                  </div>
                </div>
                <div class="span-15 prepend-top">
                  <div class="span-3">
                    <?= form_label('Date') ?>
                  </div>
                  <div class="span-5">
                    <?= form_dropdown('month',$months,date('m')-1) ?>
                    <?= form_dropdown('year',$years,date('Y')) ?>
                  </div>
                </div>
                <div class="span-2 prepend-13 last">
                  <a href="#" id="submit-expenses" class="action">Submit</a>
                </div>
              </form>
            </div>
          </div>
        </div>
        <div class="span-5 last">
          <div class="span-5 prepend-top last">
            <h3>Latest Burn Rates</h3>
          </div>
          <? foreach( $categories as $category ): ?>
            <? if( isset( $expenses[$category->id]->amount ) ): $monthly_burn += $expenses[$category->id]->amount ?>
              <div class="span-5">
                <div class="span-3">
                  <strong><?= _htmltransform($category->name) ?></strong>
                </div>
                <div class="span-2 last">
                  <?= money($expenses[$category->id]->amount) ?>
                </div>
              </div>
            <? endif ?>
          <? endforeach ?>
          <div class="span-5 prepend-top">
            <div class="span-3">
              <strong>Monthly Burn</strong>
            </div>
            <div class="span-2 last">
              <?= money($monthly_burn) ?>
            </div>
            <div class="span-3">
              <strong>Weekly Burn</strong>
            </div>
            <div class="span-2 last">
              <?= money($monthly_burn * 12 / 52) ?>
            </div>
            <div class="span-3">
              <strong>Daily Burn</strong>
            </div>
            <div class="span-2 last">
              <?= money($monthly_burn * 12 / 365) ?>
            </div>
          </div>
        </div>
        <div class="span-4 last">
          <div class="span-4 prepend-top last">
            <h3>Latest Income</h3>
          </div>
          <div class="span-4 prepend-top">
            <div class="span-2">
              <strong>Last Month</strong>
            </div>
            <div class="span-2 last">
              <?= money($dt['monthly_income'] + $fr['monthly_income'] + $withdrawal_fees['monthly']) ?>
            </div>
            <div class="span-2">
              <strong>Last Week</strong>
            </div>
            <div class="span-2 last">
              <?= money($dt['weekly_income'] + $fr['weekly_income'] + $withdrawal_fees['weekly']) ?>
            </div>
            <div class="span-2">
              <strong>Last Day</strong>
            </div>
            <div class="span-2 last">
              <?= money($dt['daily_income'] + $fr['daily_income'] + $withdrawal_fees['daily']) ?>
            </div>
          </div>
        </div>
        <div class="span-5 prepend-top">
         <h3>Total Numbers</h3>
         	<div class="span-3">
              <strong>Design Contests</strong>
            </div>
            <div class="span-2 last">
              <?= $numDesignContests ?>
            </div>
            <div class="span-3">
              <strong>Idea Contests</strong>
            </div>
            <div class="span-2 last">
              <?= $numIdeaContests ?>
            </div>
            <div class="span-3">
              <strong>Ongoing Freelance Assignments</strong>
            </div>
            <div class="span-2 last">
              <?= $numFreelanceAssignments ?>
            </div>
        </div>
      </div>
      <div id="chart_div" class="span-24 prepend-top"></div>
      <div id="chart_div2" class="span-24 prepend-top"></div>
      <div class="span-4 append-11">
      	<a href="<?= site_url('admin/exportRevenueToExcel/'.date('Y-m-d',strtotime($start_date)).'/'.date('Y-m-d',strtotime($end_date))) ?>" class="action">Export Data</a>
      </div>
    </div>
  </div>
</div>
<script type="text/javascript" src="https://www.google.com/jsapi"></script>
<script type="text/javascript"><!--
	google.load("visualization", "1", {packages:["corechart"]});
	google.setOnLoadCallback(drawChart);
    function drawChart() {
      var data = new google.visualization.DataTable();
      <? if($month_count >= 4): ?>
        data.addColumn('string', 'Month');
	      data.addColumn('number', 'Revenue');
	      data.addColumn('number', 'Income');
	      data.addColumn('number', 'Number of Completed Contests');
	      data.addRows(<?=$month_count?>);
        <? for($i=0; $i<$month_count; $i++): ?>
    	    data.setValue(<?=$i?>, 0, <?="'".$chartDataObject->monthObjects[$i]['name']."'"?>);
    	    data.setValue(<?=$i?>, 1, <?=$chartDataObject->monthObjects[$i]['revenue']['total']?>);
    	    data.setValue(<?=$i?>, 2, <?=$chartDataObject->monthObjects[$i]['income']['total']?>);
    	    data.setValue(<?=$i?>, 3, <?=$chartDataObject->monthObjects[$i]['count']['total']?>);
	      <? endfor ?>
          var chart = new google.visualization.LineChart(document.getElementById('chart_div'));
          chart.draw(data, {width: 800, height: 400, title: 'Company Performance By Months'});

      <? elseif($week_count >=3): ?>
       	data.addColumn('string', 'Week');
	      data.addColumn('number', 'Revenue');
	      data.addColumn('number', 'Income');
	      data.addColumn('number', 'Number of Completed Contests');
	      data.addRows(<?=$week_count?>);
        <? for($i=0; $i<$week_count; $i++): ?>
    	    data.setValue(<?=$i?>, 0, <?="'".$chartDataObject->weekObjects[$i]['name']."'"?>);
    	    data.setValue(<?=$i?>, 1, <?=$chartDataObject->weekObjects[$i]['revenue']['total']?>);
    	    data.setValue(<?=$i?>, 2, <?=$chartDataObject->weekObjects[$i]['income']['total']?>);
    	    data.setValue(<?=$i?>, 3, <?=$chartDataObject->weekObjects[$i]['count']['total']?>);
	      <? endfor ?>
       	var chart = new google.visualization.LineChart(document.getElementById('chart_div'));
       	chart.draw(data, {width: 800, height: 400, title: 'Company Performance By Weeks'});

      <? elseif($day_count >=2): ?>
     	  data.addColumn('string', 'Day');
	      data.addColumn('number', 'Revenue');
	      data.addColumn('number', 'Income');
	      data.addColumn('number', 'Number of Completed Contests');
	      data.addRows(<?=$day_count?>);
        <? for($i=0; $i<$day_count; $i++): ?>
    		  data.setValue(<?=$i?>, 0, <?="'".$chartDataObject->dayObjects[$i]['name']."'"?>);
    	    data.setValue(<?=$i?>, 1, <?=$chartDataObject->dayObjects[$i]['revenue']['total']?>);
    	    data.setValue(<?=$i?>, 2, <?=$chartDataObject->dayObjects[$i]['income']['total']?>);
    	    data.setValue(<?=$i?>, 3, <?=$chartDataObject->dayObjects[$i]['count']['total']?>);
	      <? endfor ?>
     	  var chart = new google.visualization.LineChart(document.getElementById('chart_div'));
     	  chart.draw(data, {width: 800, height: 400, title: 'Company Performance By Days'});
      <? endif ?>
      }
--></script>
<script type="text/javascript"><!--
	google.load("visualization", "1", {packages:["corechart"]});
	google.setOnLoadCallback(drawChart);
    function drawChart() {
      var data = new google.visualization.DataTable();
      <? if($month_count >= 4): ?>
        data.addColumn('string', 'Month');
	      data.addColumn('number', 'Number of Completed Contests');
        data.addColumn('number', 'Number of Completed Design Contests');
        data.addColumn('number', 'Number of Completed Idea Contests');
	      data.addRows(<?=$month_count?>);
        <? for($i=0; $i<$month_count; $i++): ?>
          data.setValue(<?=$i?>, 0, <?="'".$chartDataObject->monthObjects[$i]['name']."'"?>);
          data.setValue(<?=$i?>, 1, <?=$chartDataObject->monthObjects[$i]['count']['total']?>);
          data.setValue(<?=$i?>, 2, <?=$chartDataObject->monthObjects[$i]['count'][category::$_TYPES['dt_project']]?>);
          data.setValue(<?=$i?>, 3, <?=$chartDataObject->monthObjects[$i]['count'][category::$_TYPES['idea_contest']]?>);
	      <? endfor ?>

        var chart = new google.visualization.LineChart(document.getElementById('chart_div2'));
        chart.draw(data, {width: 800, height: 400, title: 'Company Performance By Months'});
      <? elseif($week_count >=3): ?>
       	data.addColumn('string', 'Week');
	      data.addColumn('number', 'Number of Completed Contests');
        data.addColumn('number', 'Number of Completed Design Contests');
        data.addColumn('number', 'Number of Completed Idea Contests');
	      data.addRows(<?=$week_count?>);
        <? for($i=0; $i<$week_count; $i++): ?>
    	    data.setValue(<?=$i?>, 0, <?="'".$chartDataObject->weekObjects[$i]['name']."'"?>);
          data.setValue(<?=$i?>, 1, <?=$chartDataObject->weekObjects[$i]['count']['total']?>);
          data.setValue(<?=$i?>, 2, <?=$chartDataObject->weekObjects[$i]['count'][category::$_TYPES['dt_project']]?>);
          data.setValue(<?=$i?>, 3, <?=$chartDataObject->weekObjects[$i]['count'][category::$_TYPES['idea_contest']]?>);
        <? endfor ?>
       	var chart = new google.visualization.LineChart(document.getElementById('chart_div2'));
       	chart.draw(data, {width: 800, height: 400, title: 'Company Performance By Weeks'});

      <? elseif($day_count >=2): ?>
   	  	data.addColumn('string', 'Day');
   	    data.addColumn('number', 'Number of Completed Contests');
        data.addColumn('number', 'Number of Completed Design Contests');
        data.addColumn('number', 'Number of Completed Idea Contests');
   	    data.addRows(<?=$day_count?>);
   		  <? for($i=0; $i<$day_count; $i++): ?>
     		  data.setValue(<?=$i?>, 0, <?="'".$chartDataObject->dayObjects[$i]['name']."'"?>);
          data.setValue(<?=$i?>, 1, <?=$chartDataObject->dayObjects[$i]['count']['total']?>);
          data.setValue(<?=$i?>, 2, <?=$chartDataObject->dayObjects[$i]['count'][category::$_TYPES['dt_project']]?>);
          data.setValue(<?=$i?>, 3, <?=$chartDataObject->dayObjects[$i]['count'][category::$_TYPES['idea_contest']]?>);
   	    <? endfor ?>
      	var chart = new google.visualization.LineChart(document.getElementById('chart_div2'));
      	chart.draw(data, {width: 800, height: 400, title: 'Company Performance By Days'});
      <? endif ?>
      }
--></script>
