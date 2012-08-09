
<div id="content" class="container">
  <?= form_hidden('needsToPay', $needsToPay) ?>
  <div id="account_information">
    <div class="span-24 frame border prepend-top append-bottom">
      <div class="boxContent">
      <div class="span-10 prepend-7">
        <?= form_open('freelance/jobs/pay/'.$job_id.'/false/true/') ?>
          <? if($needsToPay): ?>
            <div class="span-10">
              <?= $this->load->view('forms/new_job_payment_methods') ?>
            </div>
        <? endif ?>
          <div class="span-10">
            <?= $this->load->view('forms/new_job_registration') ?>
          </div>
        <? if($needsToPay): ?>
          <div class="span-13 append-bottom checkbox">
            <div class="span-9 first left">
                <?= form_label('I understand my payment method will be charged <span class="bold total">' . money( $total ) . '</span>', 'agree') ?>
                <?= zenhelp(false, 'Learn more about <a href="https://hiretheworld.zendesk.com/entries/21134383-payment-method-verification">verification</a>') ?>
            </div>
            <div class="span-1 last">
                <?= form_checkbox('agree', '', false, 'class="required valign-bottom noqtip" id="agree" tabindex="16"') ?>
            </div>
            <div class="span-10 left">
                (This amount will appear as two charges on your credit card statement.  You will need to find and enter these two charges to finish verifying your payment method.)
            </div>
          </div>
         <div class="hidden" id="fee"><?= $fee ?></div>
          <? if( count( $this->auth_user->paymentMethods('active') ) == 0 && count( $this->auth_user->paymentMethods('inProgress')) == 0 and $deposit > 0 ): ?>
            <div class="hidden" id="deposit"><?= $deposit ?></div>
          <? else: ?>
            <div class="hidden" id="deposit">0</div>
          <? endif ?>
          <div class="hidden" id="credits"><?= $credits ?></div>
          <h2 class="span-10 last total">Total: <span class="total"><?= money( $total ) ?></span> <a href="#" id="price-help" class="zenhelp" title='
                    <div>
                      <? if( $budgetType->fee > 0 ): ?>
                        <strong>Posting fee: <?= money( $fee ) ?></strong>
                        <br />
                        <strong class="tax">
                            Tax: <span class="tax"><?= money( $job->tax() ) ?></span>
                            <br />
                        </strong>
                      <? endif ?>
                      <? if( count( $this->auth_user->paymentMethods('active') ) == 0 && count( $this->auth_user->paymentMethods('inProgress')) == 0 and $deposit > 0 ): ?>
                        <strong>Verification Deposit: <?= money( $deposit ) ?></strong>
                        <br />
                      <? endif ?>
                      <? if( $credits > 0 ): ?>
                        <strong class="existing-credits">
                          Existing Credits: <?= money( - $credits ) ?>
                        </strong>
                      <? endif ?>
                    </div>'></a></h2>
        <? endif ?>

      <div class="span-16">By clicking Post My Project, you agree to the HiretheWorld <a href="https://<?= $this->config->item('container_bucket') ?>.s3.amazonaws.com/user_agreement.pdf" target="_blank">terms of service</a>.</div>
      <div class="span-10 prepend-top prepend-5">
            <input type="submit" id="post-job" value="Post My Project" class="action-right"/>
        </div>
        <?= form_close() ?>
        </div>
      </div>
    </div>
  </div>
</div>