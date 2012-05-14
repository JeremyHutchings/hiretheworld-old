<? $budgetType = $job->budgetType(); $budgetType = $budgetTypeObj->load( $budgetType ); ?>
<? $address = $this->auth_user->address(); ?>

<div class="span-24 frame border container" id="account-info">
  <div class="boxContent">

    <div class="span-23">
      <div class="span-23">
        <? if( !$this->auth_user->loggedIn() ): ?>
          <h2>Last Step!</h2>
        <? elseif( count( $this->auth_user->paymentMethods('active') ) === 0 && $job->budget_type_id !== '7'): ?>
          <h2>Payment Information</h2>
          <p>To verify your payment method, your card will be charged two amounts. This acts as a deposit toward your first project and allows your project to skip the moderation process. Click <a href="https://hiretheworld.zendesk.com/entries/21134383-payment-method-verification">here</a> to learn more about verification.</p>
        <? endif ?>
      </div>

      <? if ($total > 0): ?>
        <hr />
        <?= $this->load->view('forms/payment_methods') ?>
          <div class="span-16">
            <? if( $total > 0 ): ?>
              <h2 class="span-5 last total">Total: <?= money( $total ) ?> <a href="#" id="price-help" class="zenhelp" title='
              <div>
                <? if( $budgetType->fee > 0 ): ?>
                  <strong>Posting fee: <?= money( $budgetType->fee ) ?></strong>
                  <br />
                  <strong class="tax">
                    <? if( $job->tax() > 0 ): ?>
                      Tax: <?= money( $job->tax() ) ?>
                      <br />
                    <? endif ?>
                  </strong>
                <? endif ?>
                <? if( count( $this->auth_user->paymentMethods('active') ) == 0 && count( $this->auth_user->paymentMethods('inProgress')) == 0 and $budgetType->deposit > 0 ): ?>
                  <strong>Verification Deposit: <?= money( $budgetType->deposit ) ?></strong>
                  <br />
                <? endif ?>
                <? if( $balance_credits > 0 ): ?>
                  <strong class="existing-credits">
                    Existing Credits: <?= money( - $balance_credits ) ?>
                  </strong>
                <? endif ?>
              </div>'></a></h2>
            <? endif ?>
          </div>
        </div>
      <? endif ?>

      <? if( !$this->auth_user->loggedIn()) : ?>
        <p class="prepend-top span-23">It looks like this is your first time visiting HiretheWorld, so we'll need a few pieces of information before we post your project.</p>
        <p>Already have a HiretheWorld account? <a href="<?= site_url('/users/login') ?>">Login here.</a></p>
        <p>Check out our <a href="http://hiretheworld.zendesk.com/entries/20691726-what-is-hiretheworld-s-privacy-policy" target="_blank">Privacy Policy</a>.</p>
      <? else: ?>
        <?= form_hidden('email', $this->auth_user->email_address) ?>
      <? endif ?>

      <?= $this->load->view('forms/registration') ?>

      <div class="span-16">By clicking Post My Project, you agree to the HiretheWorld <a href="https://<?= $this->config->item('container_bucket') ?>.s3.amazonaws.com/user_agreement.pdf" target="_blank">terms of service</a>.</div>
      <div class="span-16 align-left prepend-top append-bottom">
        <a href="#" class="action multi-click save silver" id="save-for-later">Save for later</a>
        <a href="#" id="post-job" class="action confirm">Post my Project!</a>
      </div>
    </div>
  </div>
</div>
