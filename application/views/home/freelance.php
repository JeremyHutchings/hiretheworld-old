<div id="freelance-landing">
	<div class="container" id="content">
		<div class="span-24">
			<div class="frame border slide">
				<div class="span-15 top-text">
					<h1>Access Hundreds of Employers</h1>
				</div>
				<div class="span-12">
					<ul class="one-line blue-ok">
						<li>Work from anywhere</li>
						<li>Use hourly tracking software and escrow</li>
						<li>Receive payment by Paypal, Payoneer, or Western Union</li>
					</ul>
				</div>
				<a href="<?= site_url('users/signup') ?>" class="action large wide">Sign Up Now!</a>
			</div>
		</div>
		<div class="span-24 projects">
				<h2 class="left">Latest Projects:</h2>
				  <div class="span-24 top">
			      <? foreach ($projects as $index => $project): $job = $jobObject->read($project['project_job_id'])?>
			        <div class="span-12<?=($index % 2 == 0 ? '' : ' last') ?>">
			          <?=getPosting($job->systemproject()) ?>
			        </div>
			      <? endforeach ?>
			    </div>
	  </div>
	  <div class="button-container center span-24">
	  	<h3>Start Working &amp; Earning on HiretheWorld today - <a href="<?= site_url('users/signup') ?>" class="action">Sign Up Now - it's Free!</a></h3>
	  </div>
	</div>
</div>