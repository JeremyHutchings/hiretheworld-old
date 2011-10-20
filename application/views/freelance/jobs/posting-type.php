<div class="span-24 box container" id="posting-type">
  <div class="boxContent">

    <div class="span-22">
      <div class="span-22 append-bottom">
        <h2 class="center">Supercharge Your Job Posting and Get More Applications</h2>
      </div>

      <ul id="posting-levels">
        <? if( count( $this->auth_user->paymentMethods('active') ) === 0 ): ?>
          <li id="basic" class="span-7">
            <div class="posting-type">Basic</div>
            <div class="posting-level-top">Free</div>
            <div class="posting-level-bottom"></div>

            <div class="features">
              <p>Post a job and verify your payment method later.</p>
              <a href="<?= site_url('freelance/jobs/create/?step=3', true) ?>" class="button action budget_type" id="<?= $job->budgetType('basic')->id ?>">Post a Basic Job</a>
            </div>
          </li>
        <? endif ?>

        <? if( count( $this->auth_user->paymentMethods('active') ) > 0 ) $class="space-left"; else $class=''; ?>
        <li id="verified" class="span-7 <?= $class ?>">
          <div class="posting-type">Verified</div>
          <div class="posting-level-top">
            <? if( count( $this->auth_user->paymentMethods('active') ) === 0 ): ?>
              $10 deposit
              <p class="fine-print">$10 is credited towards your job</p>
            <? else: ?>
              Free
            <? endif ?>
          </div>
          <div class="posting-level-bottom"></div>

          <div class="features">
            <? if( count( $this->auth_user->paymentMethods('active') ) === 0 ): ?>
              <p>All employers eventually need to verify their payment method. Have it done now to accelerate the hiring process and show applicants you are committed to your job.</p>
            <? else: ?>
              <p>You already have a verified payment method with us. Take advantage of the verified posting type.</p>
            <? endif ?>
            <ul>
              <li>Verified Payment</li>
              <li>Faster Process</li>
              <li>More Applicants</li>
            </ul>
            <a href="<?= site_url('freelance/jobs/create/?step=3', true) ?>" class="button action budget_type" id="<?= $job->budgetType('verified')->id ?>">Post a Verified Job</a>
          </div>
        </li>

        <li id="highlighted" class="span-7 last append-bottom">
          <div class="posting-type">Highlighted</div>
          <div class="posting-level-top">
            <? if( count( $this->auth_user->paymentMethods('active') ) === 0 ): ?>
              $30 
              <p class="fine-print">$10 is credited towards your job</p>
            <? else: ?>
              $20 
            <? endif ?>
          </div>
          <div class="posting-level-bottom"></div>

          <div class="features">
            <p>Have your job featured at the top of all HiretheWorld job searches so that contractors can't miss it. This is in addition to all the benefits that come with verifying your payment method.</p>
            <ul>
              <li>Highlighted Posting</li>
              <li>Verified Payment</li>
              <li>Faster Process</li>
              <li><em>Way</em> More Applicants</li>
            </ul>
            <a href="<?= site_url('freelance/jobs/create/?step=3', true) ?>" class="button action budget_type" id="<?= $job->budgetType('highlighted')->id ?>">Post a Highlighted Job</a>
          </div>
        </li>
      <ul>

    </div>

  </div>
</div>
