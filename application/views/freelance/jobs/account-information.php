<? $budgetType = $job->budgetType(); $budgetType = $budgetTypeObj->load( $budgetType ); ?>
<div class="span-24 box container" id="account-info">
  <div class="boxContent">

    <div class="span-23">
      <div class="span-23">
        <? if( !$this->auth_user->loggedIn() ): ?>
          <h2>Last Step!</h2>
        <? elseif( count( $this->auth_user->paymentMethods('active') ) === 0 ): ?>
          <h2>Payment Information</h2>
        <? endif ?>
      </div>

      <? if( !$this->auth_user->loggedIn() ) : ?>
        <p class="prepend-top span-23">It looks like this is your first time visiting HiretheWorld, so we'll need a few pieces of information before we post your job.</p>
        <p>Already have a HiretheWorld account? <a href="<?= site_url('/users/login') ?>">Login here.</a></p>
        <p>Check out our <a href="http://hiretheworld.zendesk.com/entries/20691726-what-is-hiretheworld-s-privacy-policy" target="_blank">Privacy Policy</a>.</p>
        <? if( $total == 0 ): ?>
          <div class="span-12 prepend-top append-bottom">
            <?= form_label('First & Last Name', 'cardOwner') // TODO jquery to add asterisk if field is required ?>
            <?= form_input( array('name'=>'cardOwner', 'id'=>'cardOwner', 'class'=>'required account-info nosave') ) ?>
          </div>
        <? endif ?>
        <div class="span-12 append-bottom">
          <?= form_label('Email', 'email') ?>
          <?= form_input( array('name'=>'email', 'class'=>'required account-info cc-info email nosave', 'id'=>'email') ) ?>
        </div>

        <div class="span-12 append-bottom">
          <?= form_label('Username', 'user_name') ?>
          <?= form_input('user_name', '', 'class="required account-info nosave" id="user_name" maxlength="20"') ?>
        </div>

        <div class="span-12 append-bottom">
          <?= form_label('Password', 'password') ?>
          <?= form_password('password', '', 'class="required account-info nosave" id="password"') ?>
        </div>

        <div class="span-12 append-bottom">
          <?= form_label('Retype Password', 'confirm_password') ?>
          <?= form_password('confirm_password', '', 'class="required nosave" id="confirm_password"') ?>
        </div>

        <? if( $total == 0 ): ?>
          <div class="span-12 append-bottom">
            <?= form_label('Country', 'countryCode') ?>
            <?= form_dropdown( 'countryCode', $countries, '', 'class="required nosave account-info cc-info" id="countryCode"') ?>
          </div>
          <div class="span-12 append-bottom hidden" id="province">
            <?= form_label('State / Province', 'provinceCode') ?>
            <select name="provinceCode" id="provinceCode" class="nosave account-info needed cc-info"></select>
          </div>
        <? endif ?>

        <? if( $total == 0 ): ?>
          <div class="span-15 append-bottom">
            <?= form_label('Phone Number', 'country_code') ?></th>
            <?= form_input('country_code', '', 'class="country-code digits nosave required" id="country_code"') ?>
            <?= form_input('area_code', '', 'class="area-code digits nosave required" id="area_code"') ?>
            <?= form_input('number', '', 'class="local-number digits nosave required" id="number"') ?>
            <?= form_hidden('phone', '') ?>
          <div class="span-15 append-bottom">
            <div class="country-code hint">(Country Code)</div>
            <div class="area-code hint">(Area Code)</div>
            <div class="local-number hint">(Dialing Number)</div>
            <p class="hint clear">We will only contact you when needed to make sure your job is successful.</p>
          </div>
          </div>
        <? endif?>
      <? else: ?>
        <?= form_hidden('email', $this->auth_user->email_address) ?>
      <? endif ?>

      <? if( $total > 0 ): ?>
        <hr />
        <? if( $this->auth_user->loggedIn() and count( $this->auth_user->paymentMethods() ) > 0 ): ?>
          <? $count = 1; $hidden = 'hidden'; ?>
          <? foreach( $this->auth_user->paymentMethods() as $paymentMethod ): $paymentMethod = $paymentMethodObj->load( $paymentMethod ) ?>
            <div class="span-15 append-bottom pmi">
              <?= form_radio(array('name'=>'payment_method_id','id'=>'payment_method_id'.$count,'value'=>$paymentMethod->id,'checked'=>$paymentMethod->is(paymentMethod::$_STATUSES['active']),'class'=>'required cc-info')) ?>
              <?= form_label('Pay using '.$paymentMethod->cardType().' ending in '.$paymentMethod->identifier, 'payment_method_id'.$count) ?>
            </div>
            <? $count++ ?>
          <? endforeach ?>
          <div class="span-15 append-bottom pmi">
            <?= form_radio(array('name'=>'payment_method_id','id'=>'payment_method_id_new','value'=>'','checked'=>count( $this->auth_user->paymentMethods() ) == 0,'class'=>'required')) ?>
            <?= form_label('Add a new Visa or Master Card', 'payment_method_id_new') ?>
          </div>
        <? else: $hidden = '' ?>
        <? endif ?>
        <div id="new-card" class="<?= $hidden ?>">
          <div class="span-12 append-bottom">
            <?= form_label('Full Name', 'cardOwner') ?>
            <?= form_input( array('name'=>'cardOwner', 'id'=>'cardOwner', 'class'=>'needed nosave account-info cc-info') ) ?>
            <div id="name-help" class="zenhelp">
              <img src=<?=site_url('application/images/icon/help.png') ?> alt="Help!"/>
              <div class="hidden zenhelp-content">Enter the name that appears on your card</div>
            </div>
          </div>
          <div class="span-12 append-bottom">
            <?= form_label('Card Number', 'cardNumber') ?>
            <?= form_input( array('name'=>'cardNumber', 'id'=>'cardNumber', 'class'=>'needed digits nosave cc-info') ) ?>
            <div id="card-help" class="zenhelp">
              <img src=<?=site_url('application/images/icon/help.png') ?> alt="Help!"/>
              <div class="hidden zenhelp-content">Enter the card number without spaces</div>
            </div>
          </div>
          <div class="span-12 append-bottom">
            <?= form_label('CVD / CVV Number', 'CVDNumber') ?>
            <?= form_input( array('name'=>'CVDNumber', 'id'=>'CVDNumber', 'class'=>'needed digits nosave cc-info') ) ?>
            <div id="cvd-help" class="zenhelp">
              <img src=<?=site_url('application/images/icon/help.png') ?> alt="Help!"/>
              <div class="hidden zenhelp-content">The CVD/CVV is a 3 digit number that appears on the back of your card</div>
            </div>
          </div>
          <div class="span-12 append-bottom">
            <?= form_label('Expiry', 'expMonth') ?>
            <?= form_dropdown( 'expMonth', $months, '', 'class="needed nosave cc-info" id="expMonth"' ) ?>
            <?= form_dropdown( 'expYear', $years, '', 'class="needed nosave cc-info" id="expYear"' ) ?>
            <div id="expiry-help" class="zenhelp">
              <img src=<?=site_url('application/images/icon/help.png') ?> alt="Help!"/>
              <div class="hidden zenhelp-content">Please enter the expiry date as it appears on your card</div>
            </div>
          </div>
          <div class="span-12 append-bottom">
            <?= form_label('Address', 'address1') ?>
            <?= form_input( array('name'=>'address1', 'id'=>'address1', 'class'=>'needed nosave account-info cc-info', 'maxlength'=>30) ) ?>
            <?= form_input( array('name'=>'address2', 'id'=>'address2', 'maxlength'=>30, 'placeholder'=>'Optional', 'class="nosave account-info cc-info"') ) ?>
            <div id="address-help" class="zenhelp">
              <img src=<?=site_url('application/images/icon/help.png') ?> alt="Help!"/>
              <div class="hidden zenhelp-content">Please enter the address you used to apply for your card</div>
            </div>
          </div>
          <div class="span-12 append-bottom">
            <?= form_label('City', 'city') ?>
            <?= form_input( array('name'=>'city', 'id'=>'city', 'class'=>'needed nosave account-info cc-info') ) ?>
          </div>
          <div class="span-12 append-bottom">
            <?= form_label('Country', 'countryCode') ?>
            <?= form_dropdown( 'countryCode', $countries, '', 'class="needed nosave account-info cc-info" id="countryCode"') ?>
          </div>
          <div class="span-12 append-bottom hidden" id="province">
          </div>
          <div class="span-12 append-bottom">
            <?= form_label('Zip / Postal Code', 'postalCode') ?>
            <?= form_input( array('name'=>'postalCode', 'id'=>'postalCode', 'class'=>'needed nosave account-info cc-info') ) ?>
          </div>
          <div class="span-15 append-bottom">
            <?= form_label('Phone Number', 'country_code') ?></th>
            <?= form_input('country_code', '', 'class="needed country-code digits" id="country_code"') ?>
            <?= form_input('area_code', '', 'class="needed area-code digits" id="area_code"') ?>
            <?= form_input('number', '', 'class="needed local-number digits" id="number"') ?>
            <div class="country-code hint">(Country Code)</div>
            <div class="area-code hint">(Area Code)</div>
            <div class="local-number hint">(Dialing Number)</div>
            <?= form_hidden('phone', '') ?>
            <div id="phone-help" class="zenhelp">
              <img src=<?=site_url('application/images/icon/help.png') ?> alt="Help!"/>
              <div class="hidden zenhelp-content">Please enter only digits</div>
            </div>
          </div>
        </div>
        <div class="span-12 append-bottom">
          <? if( $total  > 0 ): ?>
            <h2 class="span-5 last total">Total: <?= money( $total ) ?></h2>
            <a href="#" id="price-breakdown-link" class="help"><img src=<?=site_url('application/images/icon/help.png') ?> alt="Help!"/></a>
            <div class="hidden help-content span-3">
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
              <? if( count( $this->auth_user->paymentMethods('active') ) == 0 and $budgetType->deposit > 0 ): ?>
                <strong>Verification Deposit: <?= money( $budgetType->deposit ) ?></strong>
                <br />
              <? endif ?>
              <? if( $balance_credits > 0 ): ?>
                <strong class="existing-credits">
                  Existing Credits: <?= money( - $balance_credits ) ?>
                </strong>
              <? endif ?>
            </div>
          <? endif ?>
        </div>
      <? endif ?>
    </div>

    <p>By clicking Post My Job, you agree to the HiretheWorld <a href="#">terms of service</a>.</p>
    <div class="span-24 align-left prepend-top append-bottom">
      <a href="#" class="action save silver" id="save-for-later">Save for later</a>
      <a href="#" id="post-job" class="action confirm">Post my Job!</a>
    </div>


  </div>
</div>
