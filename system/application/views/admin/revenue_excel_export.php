<?php
header("Content-type: application/octet-stream");
header("Content-Disposition: attachment; filename=revenue[".$start_date."-".$end_date."].xls");
header("Pragma: no-cache");
header("Expires: 0");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>Revenue Report</head>
	<body>
		<div id="revenue">
          <div id="header-yellow">
            <div class="container">
              <div class="span-24">
                <h1>Revenue Report</h1>
              </div>
              <div class="span-24 append-bottom">
                <h3>Showing stats from <?= format($start_date,'M j, Y') ?> to <?= format($end_date,'M j, Y') ?></h3>
              </div>
              </div>
            </div>
          </div>
          <div id="content">
            <div class="container">
              <div class="span-24 prepend-top last">
                <div class="span-15">
                  <table class="span-15">
                    <tr>
                      <th class="first">Product</th>
                      <th class="span-3">Revenue</th>
                      <th class="span-3">COGS</th>
                      <th class="span-3">Taxes</th>
                      <th class="span-3 last">HTW Income</th>
                    </tr>
                    <tr class="clickable">
                      <td class="first"><strong>Design Contests</strong></td>
                      <td class="span-3"><?= money($dt['revenue']) ?></td>
                      <td class="span-3"><?= money($dt['cogs']) ?></td>
                      <td class="span-3"><?= money($dt['tax']) ?></td>
                      <td class="span-3 last"><strong><?= money($dt['income']) ?></strong></td>
                    </tr>
                    <tr class="hidden">
                      <td colspan="5">
                        <table class="">
                          <? foreach($projectTypes as $projectType):  ?>
                            <tr>
                              <td class="first"><?= $projectType->name ?></td>
                              <td class="span-3"><?= money($dt[$projectType->id]['revenue']) ?></td>
                              <td class="span-3"><?= money($dt[$projectType->id]['cogs']) ?></td>
                              <td class="span-3"><?= money($dt[$projectType->id]['tax']) ?></td>
                              <td class="span-3 last"><?= money($dt[$projectType->id]['income']) ?></td>
                            </tr>
                          <? endforeach ?>
                        </table>
                      </td>
                    </tr>
                    <tr>
                      <td class="first"><strong>Freelance</strong></td>
                      <td class="span-3"><?= money(0) ?></td>
                      <td class="span-3"><?= money(0) ?></td>
                      <td class="span-3"><?= money(0) ?></td>
                      <td class="span-3 last"><?= money(0) ?></td>
                    </tr>
                    <tr>
                      <td class="first"><strong>Total</strong></td>
                      <td class="span-3"><?= money($dt['revenue']) ?></td>
                      <td class="span-3"><?= money($dt['cogs']) ?></td>
                      <td class="span-3"><?= money($dt['tax']) ?></td>
                      <td class="span-3 last"><strong><?= money($dt['income']) ?></strong></td>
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
                      <?= money($withdrawal_fees['total'] + $dt['income']) ?>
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
                            <strong>- <?= $category->name ?></strong>: 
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
                </div>
                <div class="span-5 last">
                    <h3>Latest Burn Rates</h3>
                  <table>
                   <? foreach( $categories as $category ): ?>
                     <? if( isset( $expenses[$category->id]->amount ) ): $monthly_burn += $expenses[$category->id]->amount ?>
                  		<tr>
                  			<td><strong><?= $category->name ?></strong></td>
                  			<td><?= money($expenses[$category->id]->amount) ?></td>
                  		</tr>
                     <? endif ?>
                   <? endforeach ?>
                  </table>
                  <table>
                   <tr>
                   	<td><strong>Monthly Burn</strong></td>
                   	<td><?= money($monthly_burn) ?></td>
                   </tr>
                   <tr>
                   	<td><strong>Weekly Burn</strong></td>
                   	<td><?= money($monthly_burn* 12 / 52) ?></td>
                   </tr>
                   <tr>
                   	<td><strong>Daily Burn</strong></td>
                   	<td><?= money($monthly_burn* 12 / 365) ?></td>
                   </tr>
                  </table>
                </div>
                <div class="span-4 last">
                    <h3>Latest Income</h3>
                  <table>
                   <tr>
                   	<td><strong>Last Month</strong></td>
                   	<td><?= money($dt['monthly_income'] + $withdrawal_fees['monthly']) ?></td>
                   </tr>
                   <tr>
                   	<td><strong>Last Week</strong></td>
                   	<td><?= money($dt['weekly_income'] + $withdrawal_fees['weekly']) ?></td>
                   </tr>
                   <tr>
                   	<td><strong>Last Day</strong></td>
                   	<td><?= money($dt['daily_income'] + $withdrawal_fees['daily']) ?></td>
                   </tr>
                  </table>
                </div>
                <div class="span-5 prepend-top">
                 <h3>Total Numbers</h3>
                 <table>
                 	<tr>
                 		<td><strong>Design Contests</strong></td>
                 		<td><?=$numDesignContests ?></td>
                 	</tr>
                 	<tr>
                 		<td><strong>Freelancers</strong></td>
                 		<td><?=0 ?></td>
                 	</tr>
                 </table>
                </div>
              </div>
              <div>
              <? if($month_count >= 4){
               $increment = "Month";
              }
              elseif($week_count >=4){
               $increment = "Week";
              }
              else{
               $increment = "Day";
              }
              ?>
              <h3>Company Performance By <?=$increment?>s</h3>
              <table>
              	<tr>
              		<th><?=$increment?></th>
              		<th>Revenue</th>
              		<th>Income</th>
              		<th>Number of Completed Contests</th>
              	</tr>
              	<? if($month_count >= 4): ?>
        		  <? for($i=0; $i<$month_count; $i++): ?>
        		  	<tr>
            	      <td><?=$chartDataObject->monthObjects[$i]->getName()?></td>
            	      <td><?=$chartDataObject->monthObjects[$i]->getRevenue()?></td>
            	      <td><?=$chartDataObject->monthObjects[$i]->getIncome()?></td>
            	      <td><?=$chartDataObject->monthObjects[$i]->getNumCompletedContests()?></td>
            	    </tr>
        	      <? endfor ?>
               <? elseif($week_count >=4): ?>
        		  <? for($i=0; $i<$week_count; $i++): ?>
            	      <tr>
            	      <td><?=$chartDataObject->weekObjects[$i]->getName()?></td>
            	      <td><?=$chartDataObject->weekObjects[$i]->getRevenue()?></td>
            	      <td><?=$chartDataObject->weekObjects[$i]->getIncome()?></td>
            	      <td><?=$chartDataObject->weekObjects[$i]->getNumCompletedContests()?></td>
            	    </tr>
        	      <? endfor ?>
               	<? elseif($day_count >=2): ?>
        		  <? for($i=0; $i<$day_count; $i++): ?>
            		 <tr>
            	      <td><?=$chartDataObject->dayObjects[$i]->getName()?></td>
            	      <td><?=$chartDataObject->dayObjects[$i]->getRevenue()?></td>
            	      <td><?=$chartDataObject->dayObjects[$i]->getIncome()?></td>
            	      <td><?=$chartDataObject->dayObjects[$i]->getNumCompletedContests()?></td>
            	    </tr>
        	      <? endfor ?>
        	     <? endif?>
              </table>
              </div>
              <div id="chart_div2" class="span-24 prepend-top"></div>
            </div>
          </div>
        </div><div id="revenue">
          <div id="header-yellow">
            <div class="container">
              <div class="span-24">
                <h1>Revenue Report</h1>
              </div>
              <div class="span-24 append-bottom">
                <h3>Showing stats from <?= format($start_date,'M j, Y') ?> to <?= format($end_date,'M j, Y') ?></h3>
              </div>
              </div>
            </div>
          </div>
          <div id="content">
            <div class="container">
              <div class="span-24 prepend-top last">
                <div class="span-15">
                  <table class="span-15">
                    <tr>
                      <th class="first">Product</th>
                      <th class="span-3">Revenue</th>
                      <th class="span-3">COGS</th>
                      <th class="span-3">Taxes</th>
                      <th class="span-3 last">HTW Income</th>
                    </tr>
                    <tr class="clickable">
                      <td class="first"><strong>Design Contests</strong></td>
                      <td class="span-3"><?= money($dt['revenue']) ?></td>
                      <td class="span-3"><?= money($dt['cogs']) ?></td>
                      <td class="span-3"><?= money($dt['tax']) ?></td>
                      <td class="span-3 last"><strong><?= money($dt['income']) ?></strong></td>
                    </tr>
                    <tr class="hidden">
                      <td colspan="5">
                        <table class="">
                          <? foreach($projectTypes as $projectType):  ?>
                            <tr>
                              <td class="first"><?= $projectType->name ?></td>
                              <td class="span-3"><?= money($dt[$projectType->id]['revenue']) ?></td>
                              <td class="span-3"><?= money($dt[$projectType->id]['cogs']) ?></td>
                              <td class="span-3"><?= money($dt[$projectType->id]['tax']) ?></td>
                              <td class="span-3 last"><?= money($dt[$projectType->id]['income']) ?></td>
                            </tr>
                          <? endforeach ?>
                        </table>
                      </td>
                    </tr>
                    <tr>
                      <td class="first"><strong>Freelance</strong></td>
                      <td class="span-3"><?= money(0) ?></td>
                      <td class="span-3"><?= money(0) ?></td>
                      <td class="span-3"><?= money(0) ?></td>
                      <td class="span-3 last"><?= money(0) ?></td>
                    </tr>
                    <tr>
                      <td class="first"><strong>Total</strong></td>
                      <td class="span-3"><?= money($dt['revenue']) ?></td>
                      <td class="span-3"><?= money($dt['cogs']) ?></td>
                      <td class="span-3"><?= money($dt['tax']) ?></td>
                      <td class="span-3 last"><strong><?= money($dt['income']) ?></strong></td>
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
                      <?= money($withdrawal_fees['total'] + $dt['income']) ?>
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
                            <strong>- <?= $category->name ?></strong>: 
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
                </div>
                <div class="span-5 last">
                    <h3>Latest Burn Rates</h3>
                  <table>
                   <? foreach( $categories as $category ): ?>
                     <? if( isset( $expenses[$category->id]->amount ) ): $monthly_burn += $expenses[$category->id]->amount ?>
                  		<tr>
                  			<td><strong><?= $category->name ?></strong></td>
                  			<td><?= money($expenses[$category->id]->amount) ?></td>
                  		</tr>
                     <? endif ?>
                   <? endforeach ?>
                  </table>
                  <table>
                   <tr>
                   	<td><strong>Monthly Burn</strong></td>
                   	<td><?= money($monthly_burn) ?></td>
                   </tr>
                   <tr>
                   	<td><strong>Weekly Burn</strong></td>
                   	<td><?= money($monthly_burn* 12 / 52) ?></td>
                   </tr>
                   <tr>
                   	<td><strong>Daily Burn</strong></td>
                   	<td><?= money($monthly_burn* 12 / 365) ?></td>
                   </tr>
                  </table>
                </div>
                <div class="span-4 last">
                    <h3>Latest Income</h3>
                  <table>
                   <tr>
                   	<td><strong>Last Month</strong></td>
                   	<td><?= money($dt['monthly_income'] + $withdrawal_fees['monthly']) ?></td>
                   </tr>
                   <tr>
                   	<td><strong>Last Week</strong></td>
                   	<td><?= money($dt['weekly_income'] + $withdrawal_fees['weekly']) ?></td>
                   </tr>
                   <tr>
                   	<td><strong>Last Day</strong></td>
                   	<td><?= money($dt['daily_income'] + $withdrawal_fees['daily']) ?></td>
                   </tr>
                  </table>
                </div>
                <div class="span-5 prepend-top">
                 <h3>Total Numbers</h3>
                 <table>
                 	<tr>
                 		<td><strong>Design Contests</strong></td>
                 		<td><?=$numDesignContests ?></td>
                 	</tr>
                 	<tr>
                 		<td><strong>Freelancers</strong></td>
                 		<td><?=0 ?></td>
                 	</tr>
                 </table>
                </div>
              </div>
              <div>
              <? if($month_count >= 4){
               $increment = "Month";
              }
              elseif($week_count >=4){
               $increment = "Week";
              }
              else{
               $increment = "Day";
              }
              ?>
              <h3>Company Performance By <?=$increment?>s</h3>
              <table>
              	<tr>
              		<th><?=$increment?></th>
              		<th>Revenue</th>
              		<th>Income</th>
              		<th>Number of Completed Contests</th>
              	</tr>
              	<? if($month_count >= 4): ?>
        		  <? for($i=0; $i<$month_count; $i++): ?>
        		  	<tr>
            	      <td><?=$chartDataObject->monthObjects[$i]->getName()?></td>
            	      <td><?=$chartDataObject->monthObjects[$i]->getRevenue()?></td>
            	      <td><?=$chartDataObject->monthObjects[$i]->getIncome()?></td>
            	      <td><?=$chartDataObject->monthObjects[$i]->getNumCompletedContests()?></td>
            	    </tr>
        	      <? endfor ?>
               <? elseif($week_count >=4): ?>
        		  <? for($i=0; $i<$week_count; $i++): ?>
            	      <tr>
            	      <td><?=$chartDataObject->weekObjects[$i]->getName()?></td>
            	      <td><?=$chartDataObject->weekObjects[$i]->getRevenue()?></td>
            	      <td><?=$chartDataObject->weekObjects[$i]->getIncome()?></td>
            	      <td><?=$chartDataObject->weekObjects[$i]->getNumCompletedContests()?></td>
            	    </tr>
        	      <? endfor ?>
               	<? elseif($day_count >=2): ?>
        		  <? for($i=0; $i<$day_count; $i++): ?>
            		 <tr>
            	      <td><?=$chartDataObject->dayObjects[$i]->getName()?></td>
            	      <td><?=$chartDataObject->dayObjects[$i]->getRevenue()?></td>
            	      <td><?=$chartDataObject->dayObjects[$i]->getIncome()?></td>
            	      <td><?=$chartDataObject->dayObjects[$i]->getNumCompletedContests()?></td>
            	    </tr>
        	      <? endfor ?>
        	     <? endif?>
              </table>
              </div>
              <div id="chart_div2" class="span-24 prepend-top"></div>
            </div>
          </div>
        </div>
	</body>
</html>