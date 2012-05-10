<?= form_hidden('organization_name', $project->organization_name) ?>
<?
  if
  (
    strtolower( $project->projectType()->name ) != 'custom design'
    and
    strtolower( $project->projectType()->name ) != 'custom'
  )
    $has = 'has="'.$project->projectType()->name.' Design"';
  else
    $has = '';

  $country = set_value('countryCode', $this->auth_user->address()->country()->code);
  $province = set_value('state');
  if(empty($province))
    $province = set_value('provinceCode', $this->auth_user->address()->state);

  if(!empty($country))
    $provinces = $this->province->getByCountryCode($country);
  else
    $provinces = array();

  if(!empty($provinces))
    $provinces = prepare_for_dropdown($provinces, 'name', 'code');
?>

<div id="start-contest">
  <?= form_hidden('project_id',$project->id) ?>
  <div class="span-24 frame border">

    <div class="span-18 last ribbon-img blue">
      <span class="ribbon-img-left"></span>
      <h1> You are creating <?=_htmltransform($project_type->name)?> Design Contest <?= $project_type->name == 'Web Page' ? "(Uncoded)" : ""; ?></h1>
      <p>Not what you want? <a href="<?= site_url('designtourney/projects/new/?step=1', true) ?>" id="go-back">Go back and choose a different design contest.</a></p>
      <span class="ribbon-img-right"></span>
    </div>

    <div class="boxContent">

      <div class="span-23 prepend-top append-bottom">
        <h2> Your Contest is Ready to Start!</h2>
        <span> You may edit the title for your contest but you must have the words '<?= $project->projectType()->name ?> Design' so designers can easily see what your contest is.<br/>  Keep in mind this is the first thing designers will see. </span>
      </div>

      <div class="button-container silver span-19 append-bottom">
        <label for="name" class="span-10 last append-10">Contest Title:</label>
        <span class="contest-name append-1"><?= $project->name ?></span>
        <a href="#" id="edit-contest-name" class="edit-contest-name">Edit?</a>
        <br />
        <?= form_input('name',strip_tags( $project->name ),'class="hidden span-15 required" '.$has.' maxlength="100"') ?>
      </div>

      <div class="button-container silver span-19 append-bottom">
        <label for="public_description" class="span-16 last append-8">Contest Summary (This will be publicly available. Summarize your contest in one or two sentences.)</label>
        <span class="contest-summary append-1"><?=  $project->_html->public_description ?></span>
        <a href="#" id="edit-contest-summary" class="edit-contest-name">Edit?</a>
        <br />
        <?= form_textarea('public_description', $project->public_description, 'class="hidden span-15 required" maxlength="300"') ?>
      </div>

      <hr class="append-bottom" />

      <? if( $balance_credit < $project->amount() ): ?>
        <div class="payment-details span-24 append-bottom">

          <div class="span-23 append-bottom">
            <div class="prepend-4 span-1">
              <?= form_radio(array('name'=>'payment_type','id'=>'pay-with-cc','value'=>'', 'checked'=>true)) ?>
            </div>
            <div class="span-3">
              <?= form_label('<img src="/application/images/visa.png" alt="Visa"/><img src="/application/images/master.png" alt="Mastercard" />', 'add')  ?>
            </div>
            <div class="prepend-1 span-1">
              <?= form_radio(array('name'=>'payment_type','id'=>'pay-with-paypal','value'=>'','checked'=>false)) ?>
            </div>
            <div class="span-4">
              <?= form_label('<img src="/application/images/amex.png" alt="American Express"/><img src="/application/images/paypal.png" alt="Paypal"/>', 'paypal')  ?>
            </div>
            <?= zenhelp('payment', 'We accept Visa, MasterCard and Paypal. We can accept American Express indirectly if you use your card to fund your Paypal account and use your Paypal account to pay us.') ?>
          </div>

          <div id="cc-section" class="span-23 append-bottom">
            <?
              $count = 1;
              $count_verified = 0;
              $select_inprogress = (!$this->auth_user->hasVerifiedPaymentMethod());
            ?>
            <? foreach( $this->auth_user->paymentMethods() as $paymentMethod ): $paymentMethod = $paymentMethodObject->load( $paymentMethod ) ?>
              <div class="span-23 last">
                <div class="prepend-4 span-1">
                  <?
                    $radio_properties = array(
                      'name' => 'payment_method_id',
                      'id' => 'payment_method_id'.$count,
                      'value' => $paymentMethod->id,
                    );

                    if ($paymentMethod->is('active') || $paymentMethod->is('inProgress'))
                    {
                      $count_verified++;
                      $radio_properties['class'] = 'required';
                    }
                    else
                    {
                      $radio_properties['disabled'] = 'disabled';
                    }

                    if ($select_inprogress && $paymentMethod->is('inProgress'))
                    {
                      $radio_properties['checked'] = true;
                      $select_inprogress = false;
                    }
                    else
                    {
                      $radio_properties['checked'] = $paymentMethod->isVerified() && $paymentMethod->isPrimary();
                    }

                    echo form_radio($radio_properties);
                  ?>
                </div>
                <div class="span-17 last">
                  <? if (isset($radio_properties['disabled'])): ?>
                    <?= form_label('Unverified '.$paymentMethod->cardType().' ending in '.$paymentMethod->identifier, 'payment_method_id'.$count) ?>
                    <?= zenhelp(false, 'This payment method is unverified.  You need to <a href="' . site_url('financials/payments') . '">complete verification</a> in order to continue using this payment method') ?>
                  <? else: ?>
                    <?= form_label('Pay using '.$paymentMethod->cardType().' ending in '.$paymentMethod->identifier, 'payment_method_id'.$count) ?>
                  <? endif ?>
                </div>
              </div>
              <? $count++ ?>
            <? endforeach ?>

            <div class="span-23 prepend-top">
              <div class="prepend-4 span-1">
                <?= form_radio(array('name' => 'payment_method_id', 'id' => 'payment_method_id_new', 'value' => '', 'checked' => ($count_verified == 0), 'class' => 'required')) ?>
              </div>
              <div class="span-17 last">
                <?= form_label('Add a new Visa or Master Card', 'payment_method_id_new') ?>
              </div>
            </div>

            <div class="span-23" id="new-card">
              <?= $this->load->view('forms/new_credit_card') ?>
            </div>
          </div>

          <div id="paypal-section" class="hide span-23">
            <div class="span-12 append-bottom">
              <div class="span-4 left first">
                <?= form_label('Country', 'paypal-country') ?>
              </div>
              <div class="span-8 left last">
                <?= form_dropdown( 'paypal-country', $countries, $country, 'class="nosave needed required"') ?>
              </div>
            </div>
            <div id="paypal_province_input_div" class="<?= empty($country) ? 'hidden' : '' ?> province span-12 append-bottom">
              <div class="span-4 left first">
                <?= form_label('State / Province','paypal-province') ?>
              </div>
              <div class="span-8 left last">
                <? if(count($provinces) > 0): ?>
                  <?= form_dropdown( 'paypal-province', $provinces, $province, 'class="required needed nosave account-info"') ?>
                <? else: ?>
                  <?= form_input( array('name'=>'state', 'value' => set_value('state'), 'class'=>'account-info') ) ?>
                <? endif ?>
              </div>
            </div>
          </div>
        </div>

      <? endif ?>
      <div class="price-summary append-bottom">
        <?
          $budgetType = $project->budgetType();
          $price = round( $project->minimumPrize() * $budgetType['prize_multiplier'] + $budgetType['fee'] );
          $bonus = $project->prize(1)->amount - round( $project->minimumPrize() * $budgetType['prize_multiplier'] );
        ?>
        <div class="span-23">
          <div class="large text-right span-8">
            <div class="span-3">Sub-total</div>
            <div class="span-4"><?= money( $project->amount(false, false) ) ?></div>
            <a href="#" class="zenhelp" title="
              <div class='span-8 last' id='help-text'>
                <div class='span-4'><?= $budgetType['name'] ?> package</div>
                <div class='span-4 last'><?= money( $price ) ?></div>
                <? if( $bonus > 0 ): ?>
                  <div class='span-4'>1st place bonus prize</div>
                  <div class='span-4 last'><?= money( $bonus ) ?></div>
                <? endif ?>
                <? for( $i = 1; $i < count( $project->prizes() ); $i++ ): ?>
                  <div class='span-4'><?= ordinal( $i + 1 ) ?> place prize</div>
                  <div class='span-4 last'><?= money( $project->prize( $i + 1 )->amount ) ?></div>
                <? endfor ?>
                <hr />
                <? foreach( $project->features('paid') as $feature ): ?>
                  <div class='span-4'><?= $feature['name'] ?></div>
                  <div class='span-4 last'><?= money( $feature['price'] ) ?></div>
                  <hr />
                <? endforeach ?>
              </div>
            "></a>
          </div>
        </div>

        <div class="text-right span-8">
          <div class="span-3">- promo discount</div>
          <div class="span-4 promo-amount"><?= money( $project->adjustment() ) ?></div>
          <?= zenhelp('promo', 'Enter your promotional code to get a percentage discount off your contest fees.') ?>
        </div>
        <div class="span-5 append-9 last">
          <a href="#" id="add-promo-code">Insert a promo code</a>
        </div>
        <div class="tax text-right span-23">
          <div class="span-3">+ tax</div>
          <div class="span-4 tax-amount"><?= money( $project->tax() ) ?></div>
        </div>
        <? if( $balance_credit > 0 ): ?>
          <div class="text-right span-23">
            <div class="span-3">- current balance</div>
            <div class="span-4 balance-amount"><?= money( $balance_credit ) ?></div>
          </div>
        <? endif ?>
        <hr class="span-7" />
        <div class="large text-right span-23">
          <div class="span-3">Total</div>
          <? ( $project->amount() - $balance_credit < 0 )? $total_amount = 0 : $total_amount = $project->amount() - $balance_credit; ?>
          <div class="span-4"><strong class="total-amount"><?= money( $total_amount ) ?></strong></div>
        </div>
      </div>

      <? if( !$this->auth_user->loggedIn() ): ?>
        <hr class="span-23 prepend-top append-bottom"/>
        <fieldset class="span-23">
          <legend class="large">Contact Information</legend>
          <p>
            <a href="<?= site_url('users/fbLogin') ?>" class="fb-login">&nbsp;</a>
          </p>
          <p>
            <strong>OR</strong>
          </p>
          <?= form_label('Email:', 'email_address', 'class="forget nosave"') ?>
          <?= form_input('email_address', '', 'id="email_address" class="jesusbig required"') ?>
        </fieldset>
      <? else: ?>
        <?= form_hidden('email_address',$this->auth_user->email_address) ?>
      <? endif ?>

      <div class="span-24 align-left append-bottom">
        <a href="#" class="action multi-click save silver cancel">Save for Later</a>
        <? if( $balance_credit < $project->amount() ): ?>
          <a href="#" id="from-start-contest" class="action confirm last">Pay and Start Your Contest!</a>
        <? else: ?>
          <a href="#" id="from-start-contest" class="action confirm last">Start Your Contest!</a>
        <? endif ?>
      </div>
    </div>
    <div class="satisfaction-guaranteed-banner append-bottom span-24">
      <img src="<?=site_url("application/images/banner-satisfaction-guarantee.png")?>"/>
    </div>
  </div>
</div>
