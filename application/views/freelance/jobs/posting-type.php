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
            <div class="posting-level-top">Free
              <div id="free-help" class="zenhelp">
                <img src=<?=site_url('application/images/icon/help.png') ?> alt="Help!"/>
                <div class="hidden zenhelp-content">A free posting allows you to post a job, but you’ll still need to verify your payment method before hiring a contractor.</div>
              </div>
            </div>
            <div class="posting-level-bottom"></div>

            <div class="features">
              <p>Post a job and verify your payment method later.</p>
              <? if( $this->auth_user->loggedIn() ): ?>
                <a href="<?= site_url('freelance/jobs/pay/'.$job->id) ?>" class="button action budget_type" id="<?= $job->budgetType('basic')->id ?>">Post a Basic Job</a>
              <? else: ?>
                <a href="<?= site_url('freelance/jobs/create/?step=3', true) ?>" class="button action budget_type" id="<?= $job->budgetType('basic')->id ?>">Post a Basic Job</a>
              <? endif ?>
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
              <div id="verified-help" class="zenhelp">
                <img src=<?=site_url('application/images/icon/help.png') ?> alt="Help!"/>
                <div class="hidden zenhelp-content">A verified posting uses a $10 deposit towards your job to verify your payment method immediately. This allows you to hire faster but it also shows applicants you are committed to this job.</div>
              </div>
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
            <? if( count( $this->auth_user->paymentMethods('active') ) === 0 ): ?>
              <a href="<?= site_url('freelance/jobs/create/?step=3', true) ?>" class="button action budget_type" id="<?= $job->budgetType('verified')->id ?>">Post a Verified Job</a>
            <? else: ?>
              <a href="<?= site_url('freelance/jobs/pay/'.$job->id) ?>" class="button action budget_type" id="<?= $job->budgetType('verified')->id ?>">Post a Verified Job</a>
            <? endif ?>
          </div>
        </li>

        <li id="highlighted" class="span-7 last append-bottom">
          <div class="posting-type">Highlighted</div>
          <div class="posting-level-top">
            <? if( count( $this->auth_user->paymentMethods('active') ) === 0 ): ?>
              $30
              <p class="fine-print">$10 is credited towards your job</p>
              <div id="highlighted-help" class="zenhelp">
                <img src=<?=site_url('application/images/icon/help.png') ?> alt="Help!"/>
                <div class="hidden zenhelp-content">A highlighted posting gets your job featured at the top of all job searches so contractors can’t miss it. <br/><br/>$10 of your payment acts as a deposit towards your job to verify your payment method immediately allowing you to hire faster and show applicants you are committed to your job.</div>
              </div>
            <? else: ?>
              $20
              <div id="highlighted-help" class="zenhelp">
                <img src=<?=site_url('application/images/icon/help.png') ?> alt="Help!"/>
                <div class="hidden zenhelp-content">A highlighted posting gets your job featured at the top of all job searches so contractors can’t miss it.</div>
              </div>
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

    <!--<p>By posting your job, you agree to the HiretheWorld <a href="#">terms of service</a>.</p>-->
  </div>
</div>
