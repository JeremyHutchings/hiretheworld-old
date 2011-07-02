<? if( count($project_funds) > 0): ?>
	 <h3 class="span-23 prepend-1 prepend-top">
		Winning Projects
	</h3>
  <table class="tablesorter span-24">
  <thead>
	<tr>
	  <th class="span-10">Source</th>
		<th class="span-4">Amount</th>
		<th class="span-5">Date</th>
		<th class="span-2">Status</th>
		<th class="span-3 last">Action</th>
	</tr>
  </thead>
  <tbody>
	<? foreach($project_funds as $fund): ?>
		<tr>
			<td class="span-10"><a href="<?= site_url('designtourney/project/'.url_title($fund->project_name).'/brief/'.$fund->project_id) ?>"><?= $fund->project_name ?></a></td>
			<td class="span-4">$<?= number_format($fund->amount,2) ?></td>	
			<td class="span-5"><?= format($fund->date,'M j, Y') ?></td>	
	    <? 
        if( $fund->status == user::$_FUND_REQUEST_CHAR )
          $status = 'Requested';
        elseif( $fund->status == user::$_FUND_PAID_CHAR )
          $status = 'Paid';
        else
          $status = 'Not Paid';
      ?>
			<td class="span-2 last"><?= $status ?></td>
			<td class="span-3 last">
			<? if( $status != 'Paid' ): ?>
				<a href="<?= site_url('admin/payUser/'.$fund->user_id.'/'.$fund->project_id) ?>" title="Pay User">Pay</a>
			<? else: ?>
				&nbsp;
			<? endif ?>
			</td>	
    </tr>
	<? endforeach ?>
  </tbody>
  </table>
  <? endif ?>
  
  <? if( count($affiliate_funds) > 0): ?>
	<h3 class="span-23 prepend-1 prepend-top">
		Affiliate Program
	</h3>
  <table class="tablesorter span-24">
  <thead>
	<tr>
	  <th class="span-10">Source</th>
		<th class="span-4">Amount</th>
		<th class="span-2">Code</th>
		<th class="span-4">Date</th>
		<th class="span-2">Status</th>
		<th class="span-2 last">Action</th>
	</tr>
  </thead>
  <tbody>
	<? foreach($affiliate_funds as $fund): ?>
		<tr>
			<td class="span-10"><a href="<?= site_url('designtourney/project/'.url_title($fund->project_name).'/brief/'.$fund->project_id) ?>"><?= $fund->project_name ?></a></td>
			<td class="span-4">$<?= number_format($fund->amount,2) ?></td>	
			<td class="span-2"><a href="<?= site_url('affiliate') ?>"><?= $fund->code ?></a></td>
			<td class="span-4"><?= format($fund->date,'M j, Y') ?></td>
      <? 
        if( $fund->status == user::$_FUND_REQUEST_CHAR )
          $status = 'Requested';
        elseif( $fund->status == user::$_FUND_PAID_CHAR )
          $status = 'Paid';
        else
          $status = 'Not Paid';
      ?>
			<td class="span-2 last"><?= $status ?></td>
			<td class="span-3 last">
			<? if( $status != 'Paid' ): ?>
				<a href="<?= site_url('admin/payUser/'.$fund->user_id.'/'.$fund->project_id) ?>" title="Pay User">Pay</a>
			<? else: ?>
				&nbsp;
			<? endif ?>
			</td>
		</tr>
	<? endforeach ?>
  </tbody>
  </table>
  <? endif ?>
  
  <? if( count($referral_funds) > 0): ?>
  <h3 class="span-23 prepend-1 prepend-top">
		Referral Program
	</h3>
  <table class="tablesorter span-24">
  <thead>
	<tr>
	  	<th class="span-10">Source</th>
		<th class="span-4">Amount</th>
		<th class="span-5">Date</th>
		<th class="span-2">Status</th>
		<th class="span-3 last">Action</th>
	</tr>
  </thead>
  <tbody>
	<? foreach($referral_funds as $fund): ?>
		<tr>
			<td class="span-10"><a href="<?= site_url('designtourney/project/'.url_title($fund->project_name).'/brief/'.$fund->project_id) ?>"><?= $fund->project_name ?></a></td>
			<td class="span-4">$<?= number_format($fund->amount,2) ?></td>	
			<td class="span-5"><?= format($fund->date,'M j, Y') ?></td>
      <? 
        if( $fund->status == user::$_FUND_REQUEST_CHAR )
          $status = 'Requested';
        elseif( $fund->status == user::$_FUND_PAID_CHAR )
          $status = 'Paid';
        else
          $status = 'Not Paid';
      ?>
			<td class="span-2 last"><?= $status ?></td>
			<td class="span-3 last">
			<? if( $status != 'Paid' ): ?>
				<a href="<?= site_url('admin/payUser/'.$fund->user_id.'/'.$fund->project_id) ?>" title="Pay User">Pay</a>
			<? else: ?>
				&nbsp;
			<? endif ?>
			</td>
		</tr>
	<? endforeach ?>
  </tbody>
  </table>
<? endif ?>

