<div id="contest-preview">
  <div id="header-yellow">
    <div class="container">
      <h1>Payment Details</h1>
    </div>
  </div>
  <div id="content">
    <div class="container">
      <img src="<?= site_url('application/images/brief-progressbar-step3.png') ?>" alt="step 3" />
      <div class="span-24 prepend-top">
        <div class="span-20">
          <h2 class="align-left">Payment Details</h2>
        </div>
        <div class="span-4 align-right last">
          <a href="<?= site_url('viral-contests/contests/create/'.$contest->contestType()) ?>" class="action large edit">Edit Contest</a>
        </div>
      </div>
      <table class="plain summary">
        <tr>
          <th class="span-7">Prize</th>
          <td><?= money( $contest->prizeAmount() ) ?></td>
        </tr>
        <tr>
          <th>Listing Fee</th>
          <td><?= money( $contest->listingFee() ) ?></td>
        </tr>
        <? foreach ( $contest->features() as $feature ): ?>
          <tr>
            <th class="span-7"><?= $feature->label ?></th>
            <td><?= money( $feature->cost ) ?></td>
          </tr>
        <? endforeach ?>
      </table>
      <hr />
      <table class="plain summary">
        <tr>
          <th class="span-7">Subtotal</th>
          <td><?= money( $contest->cost()->subtotal ) ?></td>
        </tr>
        <tr>
          <th>Tax</th>
          <td><?= money( $contest->tax() ) ?></td>
        </tr>
        <tr>
          <th>Total</th>
          <td><?= money( $contest->cost()->total ) ?></td>
        </tr>
      </table>
      <div class="span-24 prepend-top">
        <a href="<?= site_url('viral-contests/contests/pay/'.$contest->id) ?>" id="pay-with-cc" class="action large">Pay with Credit Card</a>
        <a href="#" id="pay-with-paypal" class="action large">Pay with Paypal</a>
        <?= $paypal_form ?>
      </div>
      <div class="span-24 prepend-top">
        <div class="span-5 align-center" title="Pay using Visa or Master">
          <img src="<?= site_url('application/images/visa.png') ?>" alt="Visa" />
          <img src="<?= site_url('application/images/master.png') ?>" alt="Master" />
        </div>
        <div class="span-4 align-center" title="Pay using American Express or checkout through PayPal">
          <img src="<?= site_url('application/images/amex.png') ?>" alt="AMEX" />
          <img src="<?= site_url('application/images/paypal.png') ?>" alt="PayPal" />
        </div>
      </div>
      <div id="payment-box" class="span-24 hidden">
        <form id="payment-form" method="post" action="#">
          <? foreach( $this->auth_user->paymentMethods() as $paymentMethod ): $paymentMethod = $paymentMethodObject->load( $paymentMethod ) ?>
            <div class="span-24 last">
              <div class="span-2">
                <?= form_radio(array('name'=>'payment_method_id','id'=>'payment_method_id','value'=>$paymentMethod->id,'checked'=>$paymentMethod->is( paymentMethod:: $_STATUSES['active']),'class'=>'required')) ?>
              </div>
              <div class="span-22 last">
                <?= form_label('Pay using '.$paymentMethod->cardType().' ending in '.$paymentMethod->_html->identifier, 'payment_method_id') ?>
              </div>
            </div>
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
          <? if( isset($addOns) ): ?>
            <?= form_hidden('amount',$amount + $tax ) ?>
            <?= form_hidden('addOns',$addOns) ?>
          <? else: ?>
            <?= form_hidden('amount',$contest->cost()->total) ?>
          <? endif ?>
        </form>
      </div>
    </div>
  </div>
</div>
