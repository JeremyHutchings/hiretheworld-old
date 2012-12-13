<? $address = $this->auth_user->address(); ?>
<div class="span-24 frame border container" id="posting-type">
  <div class="boxContent">

    <div class="span-22">
      <div class="span-22 append-bottom">
        <h2 class="center hidden">Supercharge Your Project Posting &amp; Get More Applications</h2>
      </div>
      <ul id="posting-levels">
        <? if( count( $this->auth_user->paymentMethods('active') ) === 0 && count( $this->auth_user->paymentMethods('inProgress') ) === 0  ): ?>
          <li id="basic" class="span-7">
            <div class="posting-type">
              Basic
              <?= zenhelp('free', 'A free posting allows you to post your project, but you\'ll still need to verify your payment method before hiring a designer.') ?>
            </div>
            <div class="posting-level-top">Free</div>
            <div class="posting-level-bottom"></div>

            <div class="features">
              <? if( empty($address->country_id) ): ?>
                <a href="<?= site_url('freelance/jobs/create/'.$job->id.'?step=3', true) ?>" class="button action budget_type" id="<?= $job->budgetType('basic')->id ?>">Post a Basic Project</a>
              <? else: ?>
                <a href="<?= site_url('freelance/jobs/pay/'.$job->id) ?>" class="button action budget_type" id="<?= $job->budgetType('basic')->id ?>">Post a Basic Project</a>
              <? endif ?>
            </div>
          </li>
        <? endif ?>

        <? if( count( $this->auth_user->paymentMethods('active') ) > 0 || count( $this->auth_user->paymentMethods('inProgress') ) > 0 ) $class="space-left"; else $class=''; ?>
        <li id="verified" class="span-7 <?= $class ?>">
        <? if( count( $this->auth_user->paymentMethods('active') ) === 0 && count( $this->auth_user->paymentMethods('inProgress') ) === 0  ): ?>
          <div class="posting-type">
      Verified
      <?= zenhelp('verified', 'A verified posting uses a $10 deposit towards your project to verify your payment method immediately. This allows you to hire faster and shows designers you are committed to this project.') ?>
      </div>
          <div class="posting-level-top">
              $10 deposit
              <p class="fine-print">$10 is credited towards your project</p>
            </div>
          <? else: ?>
            <div class="posting-type">
              Verified
              <?= zenhelp('verified', 'A verified posting allows you to hire faster and shows designers you are committed to this project.') ?>
            </div>
            <div class="posting-level-top">
              Free
            </div>
          <? endif ?>
          <div class="posting-level-bottom"></div>

          <div class="features">
            <ul>
              <li>Verified Payment</li>
              <li>Faster Process</li>
              <li>More Applicants</li>
            </ul>
            <? if( count( $this->auth_user->paymentMethods('active') ) === 0 && count( $this->auth_user->paymentMethods('inProgress') ) === 0  || empty($address->country_id)): ?>
              <a href="<?= site_url('freelance/jobs/create/'.$job->id.'?step=3', true) ?>" class="button action budget_type" id="<?= $job->budgetType('verified')->id ?>">Post a Verified Project</a>
            <? else: ?>
              <a href="<?= site_url('freelance/jobs/pay/'.$job->id) ?>" class="button action budget_type" id="<?= $job->budgetType('verified')->id ?>">Post a Verified Project</a>
            <? endif ?>
          </div>
        </li>

        <li id="highlighted" class="span-7 hidden last append-bottom">
          <? if( count( $this->auth_user->paymentMethods('active') ) === 0 && count( $this->auth_user->paymentMethods('inProgress') ) === 0  ): ?>
          <div class="posting-type">
              Highlighted
              <?= zenhelp('highlighted', 'A highlighted posting gets your project featured at the top of all project searches so designers can\'t miss it. <br/><br/>$10 of your payment acts as a deposit towards your project to verify your payment method immediately: allowing you to hire faster and show designers your committment to your project.') ?>
            </div>
          <div class="posting-level-top">
              $30
              <p class="fine-print">$10 is credited towards your project</p>
              <? if ($job->private): ?>
              <p class="fine-print smalltext">Note: Choosing this option will make your project public.</p>
            <? endif ?>
            </div>
          <? else: ?>
            <div class="posting-type">
              Highlighted
              <?= zenhelp('highlighted', 'A highlighted posting gets your project featured at the top of all project searches so designers can\'t miss it.') ?>
            </div>
            <div class="posting-level-top">
              $20
              <? if ($job->private): ?>
              <p class="fine-print smalltext">Note: Choosing this option will make your project public.</p>
            <? endif ?>
            </div>
          <? endif ?>
          <div class="posting-level-bottom"></div>
          <div class="features">
            <ul>
              <li>Highlighted Posting</li>
              <li>Verified Payment</li>
              <li>Faster Process</li>
              <li><em>Way</em> More Applicants</li>
            </ul>
            <a href="<?= site_url('freelance/jobs/create/'.$job->id.'?step=3', true) ?>" class="button action budget_type" id="<?= $job->budgetType('highlighted')->id ?>">Post a Highlighted Project</a>
          </div>
        </li>
      <ul>

    </div>
    <? //echo '<p>By posting your project, you agree to the HiretheWorld <a href="#">terms of service</a>.</p>' ?>
  </div>
</div>
