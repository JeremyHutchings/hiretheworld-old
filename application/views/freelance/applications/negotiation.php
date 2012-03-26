<div id="content" class="container negotiation">
  <h1 class="heading span-24">Contract Proposal</h1>
  <p class="contract-note span-24">
  	<? if( $editting ) : ?>
  		By clicking Send Offer, you agree to the terms and the contract will be sent to the freelancer to review. <br />
  		If they accept within the time frame you propose, the contract will begin immediately.
  	<? else : ?>
  		By clicking confirm, you agree to the terms and the contract will begin.
  	<? endif ?>
  </p>

  <? $employer = $job->owner();
		 $now = new DateTime(date('Y-m-d H:i:s'));
		 $expiry = new DateTime($latest_terms->expiry_date);
		 $time_diff = $expiry->diff($now);
		 $expired = ($time_diff->days < 0);

		 $changed = array();
		 foreach( contract_terms::$_TERMS_FIELDS as $field )
		 {
		 		if( $prev_terms->$field !== null && $latest_terms->$field !== $prev_terms->$field )
		 		{
		 			$changed[$field] = true;
		 		}
		 		else
		 		{
		 			$changed[$field] = false;
		 		}
		 }


    if( $latest_terms->user_id == $this->auth_user->id )
    {
      $changed_by = 'my-change';
      $changed_text = '<div class="changed-by">Your change</div>';
    }
    else
    {
      $changed_by = 'their-change';
      $changed_text = '<div class="changed-by">Their change</div>';      
    }
	?>
  <div class="span-24">
  	<div id="contract" class="container span-17">
			<div class = "span-17 last contract-header">
				<div class = "span-17 last top">
					<div class="span-1 align-center" id = "avatar-container">
						<a href="<?= site_url('profile/').$employer->_uri->user_name ?>" class="font-blue">
							<img src="<?= $employer->avatar(68) ?>" class="avatar"  alt ="&nbsp"/>
						</a>
					</div>
					<div class="span-8 last contract-employer">
						Employer: <br />
						<h2><?= $employer->_html->displayName(false) ?></h2>
					</div>
					<div class="span-8 last">
		        <div class="span-1 last">
		          <? $country = $employer->address()->country(); ?>
		          <img src="<?= site_url('application/images/flags/' . $country->_uri->flag()) ?>" alt="flag of <?= $country->_html->name ?>" title="<?= $country->_html->name ?>" />
		        </div>
		        <div class="left"><?= $country->_html->name ?></div>	
		        <div class="divider"></div>	        
					</div>
					<? if( !$editting ) : ?>
		        <div class="offer-status">
		            <div class="offer-title">offer good for</div>
		            <div class="offer-expiry">
		              <? if( !$expired ) : ?>
		                <?= $time_diff->format('%a days') ?>
		              <? else : ?>
		                Expired
		              <? endif ?>
		            </div>
		        </div>
		      <? endif ?>	
				</div>
			</div>

			<? // Contract Body // ?>
	<? if( $editting ) : ?>
		<form action="<?= site_url('freelancer/applications/createOffer') ?>" method="post" >
			<?= form_hidden('application_id', $application->id) ?>
			<?= form_hidden('job_id', $job->id) ?>
		<? endif ?>
			<div class="contract-body span-17">
				<div class="term-row <?= $changed['position_title'] ? $changed_by : '' ?>">
					<div class="term-title">Position Title:</div>
					<div class="term-value">
						<? $position_title = isset($latest_terms->position_title) ? $latest_terms->position_title : $job->title ?>
						<?= $editting ? '<input type="text" value="' . $position_title . '" name="position_title" id="position_title"/>' : $position_title ?>
					</div>
					<?= $changed['position_title'] ? $changed_text : '' ?>
				</div>
				<div class="term-row <?= $changed['job_type'] ? $changed_by : '' ?>">
					<div class="term-title">Job Type:</div>
					<div class="term-value">
						<? if( $editting ) : ?>
							<select name="job_type">
								<? foreach( contract_terms::$_JOB_TYPES as $val=>$type ) : ?>
									<option <?= $latest_terms->job_type == $val ? 'selected' : ''?> value="<?=$val?>"><?= $type ?></option>
								<? endforeach ?>
							</select>
						<? else : ?>
							<?= $latest_terms->type() ?>
						<? endif ?>
					</div>
					<?= $changed['job_type'] ? $changed_text : '' ?>
				</div>
				<? if( $latest_terms->isHourly() ) : ?>
					<div class="term-row <?= $changed['bid'] ? $changed_by : '' ?>">
						<div class="term-title">Rate:</div>
						<div class="term-value">
							<?= $editting ? '$ <input type="text" value="' . $latest_terms->bid() . '" name="bid" id="bid"/> /hr' : money($latest_terms->bid(), true) ?>
						</div>
						<?= $changed['bid'] ? $changed_text : '' ?>
					</div>
				<? elseif ( $latest_terms->isPerUnit() ) : ?>
					<div class="term-row <?= ($changed['bid'] || $changed['unit_name']) ? $changed_by : '' ?>">
						<div class="term-title">Rate:</div>
						<div class="term-value">
							<? $unit = isset($latest_terms->unit_name) ? $latest_terms->unit_name : 'unit' ?>
							<? if( $editting ) : ?>
								$ <input type="text" value="<?= $latest_terms->bid() ?>" name="bid" id="bid"/> / <input type="text" value="<?= $unit ?>" name="unit_name" id="unit_name"/> 
							<? else : ?>
							 <?= money($latest_terms->bid(), true) ?>/<?=$unit ?>
							<? endif ?>
						</div>
						<?= $changed['bid'] ? $changed_text : '' ?>
					</div>
				<? else : ?>
					<div class="term-row <?= $changed['bid'] ? $changed_by : '' ?>">
						<div class="term-title">Budget:</div>
						<div class="term-value">
							<?= $editting ? '$ <input type="text" value="' . $latest_terms->bid() . '" name="bid" id="bid"/> /hr' : money($latest_terms->bid(), true) ?>
						</div>
						<?= $changed['bid'] ? $changed_text : '' ?>
					</div>
				<? endif ?>
				<div class="term-row <?= $changed['upfront_payment'] ? $changed_by : '' ?>">
					<div class="term-title">Initial Escrow Deposit:</div>
					<div class="term-value">
						<? if( $editting ) : ?>
								$ <input type="text" value="<?= $latest_terms->upfront_payment ?>" name="upfront_payment" id="upfront_payment"/> or % <input type="text" value="<?= $latest_terms->upfrontPaymentPercent() ?>" id="upfront_percent"/>
						<? else : ?>
						 <?= $latest_terms->upfrontPayment() ?>
						<? endif ?>
					</div>
					<?= $changed['upfront_payment'] ? $changed_text : '' ?>
				</div>
				<div class="term-row <?= $changed['estimated_end_date'] ? $changed_by : '' ?>">
					<div class="term-title">Deadline:</div>
					<div class="term-value">
						<? $deadline = date('M j, Y', strtotime($latest_terms->estimated_end_date)) ?>
						<? if( $editting ) : ?>
							<input type="text" name="deadline" id="deadlline" value="<?= $deadline ?>" />
						<? else : ?>
							<?=  $deadline ?>
						<? endif ?>
					</div>
					<?= $changed['estimated_end_date'] ? $changed_text : '' ?>
				</div>
				<div class="term-row <?= $changed['project_timeline'] ? $changed_by : '' ?>">
					<div class="term-title">Auto-billing:</div>
					<div class="term-value">
						<? if( $editting ) : ?>
							<select multiple id="project_timeline" name="project_timeline[]">
								<? foreach( contract_terms::$_TIMELINE_SETTINGS as $val=>$name ) : ?>
									<option value="<?= $val ?>"><?= $name ?></option>
								<? endforeach ?>
							</select>
						<? else : ?>
							<?= contract_terms::$_TIMELINE_SETTINGS[$latest_terms->project_timeline] ?>
						<? endif ?>
					</div>
					<?= $changed['project_timeline'] ? $changed_text : '' ?>
				</div>
				<div class="term-row">
					<div class="term-title">Job Description:</div>
					<div class="term-value"><?= $this->job->_html->description ?></div>
				</div>
				<div class="term-row">
					<div class="term-title">Deliverables:</div>
					<div class="term-value"><?= $this->job->_html->deliverables ?></div>
				</div>
				<? if( $editting ) : ?>
					<div class="term-row">
						<div class="term-title">Make Offer Good for:</div>
						<div class="term-value">
							<select name="good_for" id="good_for">
								<option value="1">24 hours</option>
								<option value="2">2 days</option>
								<option value="3">3 days</option>
								<option value="4">4 days</option>
								<option value="5">5 days</option>
								<option value="6">6 days</option>
								<option value="7">7 days</option>
							</select>
						</div>
					</div>
				<? endif ?>
			</div>
			<div class="confirm">
				<? if( $this->auth_user->owns($job) ) : ?>
					<?= $application->provider()->_html->displayName(false) ?> is ready to work!
				<? endif ?>
			</div>
	<? if( $editting ) : ?>
		</form>
	<? endif ?>
		</div>
		<div class="span-20 contract-actions">
			<? if( $editting ) : ?>
				<a href="#">Cancel</a>
			<? else : ?>
				<a href="#">Decline Offer</a> | <a href="#">Counter Offer</a>
			<? endif?>
		</div>
  </div>
</div>