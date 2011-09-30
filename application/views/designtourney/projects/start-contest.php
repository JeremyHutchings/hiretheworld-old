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
?>
<div id="start-contest">
  <?= form_hidden('project_id',$project->id) ?>
  <div class="span-24 box">
    <div class="span-18 last ribbon-img blue">
      <span class="ribbon-img-left"></span>
      <h1> You are creating a: <?=_htmltransform($project_type->name)?> Design Contest </h1>
      <p>Not what what you want? <a href="<?= site_url('designtourney/projects/new/?step=1', true) ?>" id="go-back">Go back and choose a different design contest.</a></p>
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
      	<label for="public_description" class="span-16 last append-8">Contest Summary ( This will be publicly available. Summarize your contest in one or two sentences )</label>
        <span class="contest-summary append-1"><?=  $project->_html->public_description ?></span>
      	<a href="#" id="edit-contest-summary" class="edit-contest-name">Edit?</a>
        <br />
        <?= form_textarea('public_description', $project->public_description, 'class="hidden span-15 required" maxlength="300"') ?>
      </div>
      <hr class="append-bottom" />
      <? if( $balance_credit < $project->amount() ): ?>
        <div class="payment-details span-24 append-bottom">
          <div class="span-23 last">
            <div class="prepend-2 span-1">
              <?= form_radio(array('name'=>'payment_type','id'=>'pay-with-cc','value'=>'', 'checked'=>true)) ?>
            </div>
            <div class="span-3">
              <?= form_label('<img src="/application/images/visa.png"/><img src="/application/images/master.png"/>', 'add')  ?>
            </div>
            <div class="prepend-2 span-1">
              <?= form_radio(array('name'=>'payment_type','id'=>'pay-with-paypal','value'=>'','checked'=>false)) ?>
            </div>
            <div class ="span-4">
              <?= form_label('<img src="/application/images/amex.png"/><img src="/application/images/paypal.png"/>', 'paypal')  ?>
            </div>
          </div>
          <div id="cc-section" class="span-23 append-bottom">
            <? $count = 1; ?>
            <? foreach( $this->auth_user->paymentMethods() as $paymentMethod ): $paymentMethod = $paymentMethodObject->load( $paymentMethod ) ?>
              <div class="span-23 last">
                <div class="span-1 prepend-2">
                  <?= form_radio(array('name'=>'payment_method_id','id'=>'payment_method_id'.$count,'value'=>$paymentMethod->id,'checked'=>$paymentMethod->is(paymentMethod::$_STATUSES['active']),'class'=>'required')) ?>
                </div>
                <div class="span-20 last">
                  <?= form_label('Pay using '.$paymentMethod->cardType().' ending in '.$paymentMethod->_html->identifier, 'payment_method_id'.$count) ?>
                </div>
              </div>
              <? $count++ ?>
            <? endforeach ?>
            <div class="span-23 prepend-top">
              <div class="span-1 prepend-2">
                <?= form_radio(array('name'=>'payment_method_id','id'=>'payment_method_id_new','value'=>'','checked'=>count( $this->auth_user->paymentMethods() ) == 0,'class'=>'required')) ?>
              </div>
              <div class="span-20 last">
                <?= form_label('Add a new Visa or Master Card', 'payment_method_id'.$count) ?>
              </div>
            </div>
            <div class="span-23" id="new-card">
              <div class="span-23">
                <div class="span-4 text-right">
                  <?= form_label('Card Owner','cardOwner') ?>
                </div>
                <div class="span-19 last">
                  <?= form_input('cardOwner','', 'class="nosave"') ?>
                </div>
              </div>
              <div class="span-23">
                <div class="span-4 text-right">
                  <?= form_label('Card Number','cardNumber') ?>
                </div>
                <div class="span-19 last">
                  <?= form_input('cardNumber','','class="digits forget nosave"') ?>
                </div>
              </div>
              <div class="span-23">
                <div class="span-4 text-right">
                  <?= form_label('Expiry','expMonth') ?>
                </div>
                <div class="span-19 last">
                  <?= form_dropdown('expMonth',$months, '', 'class="nosave"') ?>
                  <?= form_dropdown('expYear',$years, '', 'class="nosave"') ?>
                </div>
              </div>
              <div class="span-23">
                <div class="span-4 text-right">
                  <?= form_label('CVD / CVV','CVDNumber') ?>
                </div>
                <div class="span-19 last">
                  <?= form_input('CVDNumber','','class="digits forget nosave"') ?>
                </div>
              </div>
              <div class="span-23">
                <div class="span-4 text-right">
                  <?= form_label('Country','countryCode') ?>
                </div>
                <div class="span-19 last">
                  <?= form_dropdown('countryCode',$countries,$this->auth_user->address()->country()->_html->code, 'class="nosave"') ?>
                </div>
              </div>
              <div class="span-23">
                <div class="span-4 text-right">
                  <?= form_label('Address 1','address1') ?>
                </div>
                <div class="span-19 last">
                  <?= form_input('address1','', 'class="nosave"') ?>
                </div>
              </div>
              <div class="span-23">
                <div class="span-4 text-right">
                  <?= form_label('Address 2','address2') ?>
                </div>
                <div class="span-19 last">
                  <?= form_input('address2','', 'class="nosave"') ?>
                </div>
              </div>
              <div class="span-23">
                <div class="span-4 text-right">
                  <?= form_label('City','city') ?>
                </div>
                <div class="span-19 last">
                  <?= form_input('city','', 'class="nosave"') ?>
                </div>
              </div>
              <div class="span-23">
                <div class="hidden province">
                  <div class="span-4 text-right">
                    <?= form_label('State / Province','provinceCode') ?>
                  </div>
                  <div class="span-19 last">
                    <select name="provinceCode" class="nosave"></select>
                  </div>
                </div>
              </div>
              <div class="span-23">
                <div class="span-4 text-right">
                  <?= form_label('Zip / Postal Code','postalCode') ?>
                </div>
                <div class="span-19 last">
                  <?= form_input('postalCode','', 'class="nosave"') ?>
                </div>
              </div>
              <div class="span-23">
                <div class="span-4 text-right">
                  <?= form_label('Phone','phone') ?>
                </div>
                <div class="span-19 last">
                  <?= form_input('phone','','class="digits nosave"') ?>
                </div>
              </div>
            </div>
          </div>
          <div id="paypal-section" class="hide span-23">
            <div class="span-23 prepend-top">
              <div class="span-4 text-right">
                <?= form_label('Country','paypal-country') ?>
              </div>
              <div class="span-19 last">
                <?= form_dropdown('paypal-country',$countries,$this->auth_user->address()->country()->_html->code, 'class="nosave"') ?>
              </div>
              <div class="span-23">
                <div class="province hidden">
                  <div class="span-4 text-right">
                    <?= form_label('State / Province','paypal-province') ?>
                  </div>
                  <div class="span-19 last">
                    <select name="paypal-province" class="nosave"></select>
                  </div>
                </div>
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
          </div>
          <div class="span-1 append-14 last">
            <a href="#" class="help">( ? )</a>
          </div>
          <div class="tooltip span-10 append-13 last">
            <div class="span-6"><?= $budgetType['name'] ?> package</div>
            <div class="span-4 last"><?= money( $price ) ?></div>
            <? if( $bonus > 0 ): ?>
              <div class="span-6">1st place bonus prize</div>
              <div class="span-4 last"><?= money( $bonus ) ?></div>
            <? endif ?>
            <? for( $i = 1; $i < count( $project->prizes() ); $i++ ): ?>
              <div class="span-6"><?= ordinal( $i + 1 ) ?> place prize</div>
              <div class="span-4 last"><?= money( $project->prize( $i + 1 )->amount ) ?></div>
            <? endfor ?>
            <hr />
            <? foreach( $project->features('paid') as $feature ): ?>
              <div class="span-6"><?= $feature['name'] ?></div>
              <div class="span-4 last"><?= money( $feature['price'] ) ?></div>
              <hr />
            <? endforeach ?>
          </div>
        </div>
        
        <div class="text-right span-8">
          <div class="span-3">- promo discount</div>
          <div class="span-4 promo-amount"><?= money( $project->adjustment() ) ?></div>
        </div>
        <div class="span-5 append-9 last"><a href="#" id="add-promo-code">Insert a promo code</a></div>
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
        <hr class="append-bottom"/>
        <div class="large">Contact Information</div>
        <div class="span-23 append-bottom">
          <div class="span-2 text-right">
            <?= form_label('Email:','email','class="forget nosave"') ?>
          </div>
          <div class="span-19 last">
            <?= form_input('email','') ?>
          </div>
        </div>
      <? else: ?>
        <?= form_hidden('email',$this->auth_user->email_address) ?>
      <? endif ?>
      <div class="span-24 align-left prepend-top append-bottom">
        <? if( $balance_credit < $project->amount() ): ?>
          <a href="#" id="from-start-contest" class="action confirm last">Pay and Start Your Contest!</a>
        <? else: ?>
          <a href="#" id="from-start-contest" class="action confirm last">Start Your Contest!</a>
        <? endif ?>
        <a href="#" class="action save silver cancel">Save for Later</a>
      </div>
    </div>
    <div class="satisfaction-guaranteed-banner append-bottom span-24">
      <img src="<?=HTW."application/images/banner-satisfaction-guarantee.png"?>"/>
    </div>
  </div>
</div>
