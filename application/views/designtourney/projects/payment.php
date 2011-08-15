<div id="contest-preview">
  <div id="header-yellow">
    <div class="container">
      <h1>Payment Details</h1>
    </div>
  </div>
  <div id="content">
    <div class="container">
      <? if( !$project->published() ): ?>
        <div class="span-24 prepend-top">
          <img src="<?= site_url('application/images/brief-progressbar-step3.png') ?>" alt="step 1" />
        </div>
        <div class="span-24 prepend-top">
          <div class="span-15">
            <h3>Payment Details</h3>
          </div>
          <div class="span-9 align-right last">
            <a href="<?= HTW.'designtourney/projects/create/'.$project->projectType()->id.'/'.$budgetType['id'].'/'.$project->id ?>" class="action large">
              Edit Contest
            </a>
          </div>
        </div>
        
        <div class="span-24">
          <table class="plain summary">
            <tbody>
              <tr>
                <th class="span-7">Prize</th>
                <td><?= money($project->combinedPrizeAmounts()) ?></td>
              </tr>
              <tr>
                <th>Listing Fee</th>
                <td><?= money($budgetType['fee']) ?></td>
              </tr>
            </tbody>
            <tbody>
              <? foreach( $project->features('paid') as $feature ): ?>
                <tr>
                  <th class="span-7"><?= $feature['name'] ?></th>
                  <td><?= money($feature['price']) ?></td>
                </tr>
              <? endforeach ?>
              <? foreach( $project->features('existing') as $feature ): ?>
                <? if( $project->is($feature) ): ?>
                  <tr>
                    <th class="span-7"><?= $feature['name'] ?></th>
                    <td><em>Included</em></td>
                  </tr>
                <? endif ?>
              <? endforeach ?>
            </tbody>
          </table>
          <hr />
          <table class="plain summary">
            <tbody>
              <tr>
                <th class="span-7">Subtotal</th>
                <td><?= money($project->amount( false, false )) ?></td>
              </tr>
              <? if ($project->hasPromoCode()): ?>
                <tr>
                  <th>Promotional discount</th>
                  <td><?= money($project->adjustment()) ?></td>
                </tr>
              <? endif ?>
              <? if (round($project->tax(),2) > 0): ?>
              <tr>
                <th>Tax</th>
                <td><?= money($project->tax()) ?></td>
              </tr>
              <? endif ?>
              <? if (round($balance_credit,2) > 0): ?>
                <tr>
                  <th class="span-7">Existing Credits</th>
                  <td><?= money($balance_credit) ?></td>
                </tr>
              <? endif ?>
              <tr>
                <th>Total</th>
                <td><?= ( $project->amount() - $balance_credit ) > 0 ? money( $project->amount() - $balance_credit ) : money(0) ?>
                </td>
              </tr>
              <tr>
                <td>
                  <a href="#" id="add-promo-code">I have a promo code</a>
                </td>
                <td class="hidden">
                  <form id="promo-form" method="post">
                    <?= form_input('promo_code','','class="span-2"') ?><a href="#" id="apply-code">apply</a>
                  </form>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        <? if ( $project->amount() > $balance_credit ): ?>
          <div class="span-24 prepend-top">
            <a href="<?= HTW.'designtourney/projects/pay/'.$project->id ?>" id="pay-with-cc" class="action large">Pay with Credit Card</a>
            <a href="#" id="pay-with-paypal" class="action large">Pay with Paypal</a>
            <?= $paypal_form ?>
          </div>
          <div class="span-24">
            <div class="span-5 prepend-1" title="Pay using Visa or Master">
              <img src="<?= site_url('application/images/visa.png') ?>" alt="Visa" />
              <img src="<?= site_url('application/images/master.png') ?>" alt="Master" />
            </div>
            <div class="span-5 append-13 last" title="Pay using American Express or checkout through PayPal">
              <img src="<?= site_url('application/images/amex.png') ?>" alt="AMEX" />
              <img src="<?= site_url('application/images/paypal.png') ?>" alt="PayPal" />
            </div>
          </div>
            <? elseif ( $project->amount() <= $balance_credit ): ?>
              <form id="publish-form" method="post" action="<?= HTW.'designtourney/projects/pay/'.$project->id ?>">
                <?= form_hidden('email',$this->auth_user->email_address) ?>
                <?= form_hidden('orderNumber','Design-Contest-'.time()) ?>
                <?= form_hidden('amount',$project->amount()) ?>
              </form>
              
              <a href="#" class="action large" id="publish-contest">Publish Contest</a>          
        <? endif ?>
      <? else: ?>
        <div class="span-24 prepend-top">
          <div class="span-24">
            <div class="span-15">
              <h3>Payment Details</h3>
            </div>
            <div class="span-9 align-right last">
              <a href="<?= HTW.'designtourney/projects/add-ons/'.$project->id ?>" class="action large">
                Edit Add-Ons
              </a>
            </div>
          </div>
          <? if( $newPrize > 0 ): ?>
            <div class="span-24">
              <div class="span-7">
                <?= form_label('Prize') ?>
              </div>
              <div class="span-17 last">
                <?= money($newPrize) ?>
              </div>
            </div>
          <? endif ?>
          <? if( $features ): ?>
            <? foreach( $features as $feature_id ): ?>
              <? if( !in_array($feature_id, $budgetType['features']) ): ?>
                <? $feature = $project->feature($feature_id); ?>
                <div class="span-7">
                  <strong><?= $feature['name'] ?></strong>
                </div>
                <div class="span-17 last">
                  <?= money($feature['price']) ?>
                </div>
              <? endif ?>
            <? endforeach ?>
          <? endif ?>
          <? if( $extend ): ?>
            <div class="span-7">
              <?= form_label('Extension fee') ?>
            </div>
            <div class="span-17 last">
              <?= money(project::$_EXTENSION_FEE) ?>
            </div>
          <? endif ?>
          <div class="span-24 prepend-top">
            <hr />
          </div>
          <div class="span-24">
            <div class="span-7">
              <?= form_label('Subtotal') ?>
            </div>
            <div class="span-17 last">
              <?= money($amount) ?>
            </div>
          </div>
          <? if( $tax > 0 ): ?>
          <div class="span-24">
            <div class="span-7">
              <?= form_label('Tax') ?>
            </div>
            <div class="span-17 last">
              <?= money($tax) ?>
            </div>
          </div>
          <? endif ?>
          <? if( round($balance_credit,2) > 0 ): ?>
            <div class="span-24">
              <div class="span-7">
                <strong>Existing Credits</strong>
              </div>
              <div class="span-17 last">
                <?= money($balance_credit) ?>
              </div>
            </div>
          <? endif ?>
          <div class="span-24">
            <div class="span-7">
              <?= form_label('Total') ?>
            </div>
            <div class="span-17 last">
              <?= money($amount + $tax - $balance_credit) ?>
            </div>
          </div>
        </div>
        <? if ( ( $amount + $tax ) > $balance_credit ): ?>
          <div class="span-24 prepend-top">
            <a href="<?= HTW.'designtourney/projects/pay/'.$project->id.'/credit card/features' ?>" id="pay-with-cc" class="action large">Pay with Credit Card</a>
            <a href="#" id="pay-with-paypal" class="action large">Pay with Paypal</a>
            <?= $paypal_form ?>
          </div>
          <div class="span-24">
            <div class="span-5 prepend-1" title="Pay using Visa or Master">
              <img src="<?= site_url('application/images/visa.png') ?>" alt="Visa" />
              <img src="<?= site_url('application/images/master.png') ?>" alt="Master" />
            </div>
            <div class="span-5 append-13 last" title="Pay using American Express or checkout through PayPal">
              <img src="<?= site_url('application/images/amex.png') ?>" alt="AMEX" />
              <img src="<?= site_url('application/images/paypal.png') ?>" alt="PayPal" />
            </div>
          </div>
        <? elseif ( ( $amount + $tax ) <= $balance_credit ): ?>
          <div class="span-24 prepend-top">
            <form id="publish-form" method="post" action="<?= HTW.'designtourney/projects/pay/'.$project->id.'/credit card/features' ?>">
              <?= form_hidden('email',$this->auth_user->email_address) ?>
              <?= form_hidden('orderNumber','Design-Contest-'.time()) ?>
              <?= form_hidden('amount',$amount + $tax) ?>
              <?= form_hidden('addOns',$custom) ?>
            </form>
            <a href="#" class="action large" id="publish-contest">Purchase Add-Ons</a>
          </div>
        <? endif ?>
      <? endif ?>
      <div id="payment-box" class="span-24 hidden">
        <form id="payment-form" method="post" action="#">
          <? $count = 1 ?>
          <? foreach( $this->auth_user->paymentMethods() as $paymentMethod ): $paymentMethod = $paymentMethodObject->load( $paymentMethod ) ?>
            <div class="span-24 last">
              <div class="span-2">
                <?= form_radio(array('name'=>'payment_method_id','id'=>'payment_method_id'.$count,'value'=>$paymentMethod->id,'checked'=>$paymentMethod->is(paymentMethod::$_STATUSES['active']),'class'=>'required')) ?>
              </div>
              <div class="span-22 last">
                <?= form_label('Pay using '.$paymentMethod->cardType().' ending in '.$paymentMethod->_html->identifier, 'payment_method_id'.$count) ?>
              </div>
            </div>
          <? $count++ ?>
          <? endforeach ?>
          <div class="span-24 last">
            <div class="span-2">
              <?= form_radio(array('name'=>'payment_method_id','id'=>'add','value'=>'','checked'=>count( $this->auth_user->paymentMethods() ) == 0)) ?>
            </div>
            <div class="span-22 last">
              <?= form_label('Add a new Card', 'add')  ?>
            </div>
          </div>
          <div id="new-card" class="hidden">
            <div class="span-24 prepend-top">
              <div class="span-4">
                <?= form_label('Card Owner','cardOwner') ?>
              </div>
              <div class="span-20 last">
                <?= form_input('cardOwner','') ?>
              </div>
            </div>
            <div class="span-24 prepend-top">
              <div class="span-4">
                <?= form_label('Card Number','cardNumber') ?>
              </div>
              <div class="span-20 last">
                <?= form_input('cardNumber','','class="digits forget"') ?>
              </div>
            </div>
            <div class="span-24 prepend-top">
              <div class="span-4">
                <?= form_label('Expiry','expMonth') ?>
              </div>
              <div class="span-20 last">
                <?= form_dropdown('expMonth',$months,'','class="span-3"') ?>
                <?= form_dropdown('expYear',$years,'','class="span-3"') ?>
              </div>
            </div>
            <div class="span-24 prepend-top">
              <div class="span-4">
                <?= form_label('CVD / CVV','CVDNumber') ?>
              </div>
              <div class="span-20 last">
                <?= form_input('CVDNumber','','class="digits forget"') ?>
              </div>
            </div>
            <div class="span-24 prepend-top">
              <div class="span-4">
                <?= form_label('Country','countryCode') ?>
              </div>
              <div class="span-20 last">
                <?= form_dropdown('countryCode',$countries,$this->auth_user->address()->country()->_html->code) ?>
              </div>
            </div>
            <div class="span-24 prepend-top">
              <div class="span-4">
                <?= form_label('Address 1','address1') ?>
              </div>
              <div class="span-20 last">
                <?= form_input('address1','') ?>
              </div>
            </div>
            <div class="span-24 prepend-top">
              <div class="span-4">
                <?= form_label('Address 2','address2') ?>
              </div>
              <div class="span-20 last">
                <?= form_input('address2','') ?>
              </div>
            </div>
            <div class="span-24 prepend-top">
              <div class="span-4">
                <?= form_label('City','city') ?>
              </div>
              <div class="span-20 last">
                <?= form_input('city','') ?>
              </div>
            </div>
            <div class="span-24 prepend-top">
              <div id="province" class="hidden">
                <div class="span-4">
                  <?= form_label('State / Province','provinceCode') ?>
                </div>
                <div class="span-20 last">
                  <select name="provinceCode"></select>
                </div>
              </div>
            </div>
            <div class="span-24 prepend-top">
              <div class="span-4">
                <?= form_label('Zip / Postal Code','postalCode') ?>
              </div>
              <div class="span-20 last">
                <?= form_input('postalCode','') ?>
              </div>
            </div>
            <div class="span-24 prepend-top">
              <div class="span-4">
                <?= form_label('Phone','phone') ?>
              </div>
              <div class="span-20 last">
                <?= form_input('phone','','class="digits"') ?>
              </div>
            </div>
          </div>
          <div class="span-24 prepend-top last">
            <a href="#" class="action large" id="submit-payment">Submit Payment</a>
          </div>
          <?= form_hidden('email',$this->auth_user->email_address) ?>
          <?= form_hidden('orderNumber','Design-Contest-'.time()) ?>
          <? if( $addOns_exist ): ?>
            <?= form_hidden('amount',$amount + $tax) ?>
            <?= form_hidden('addOns',$custom) ?>
          <? else: ?>
            <?= form_hidden('amount',$project->amount()) ?>
          <? endif ?>
        </form>
      </div>
    </div>
  </div>
</div>
