<div id="start-new-contest">
  <div class="container">
    <!--- Page Header Starts -->
    <div class="page-header">
      <div class="row">
        <h1 class="span10">Post Your <?= $project_type_name ?> Design Contest</h1>
        <div class="span2 text-right guarantee-badge">
          <img src="https://ddx0up2kmekjw.cloudfront.net/images/new-wrapper/money-back.png" alt="100% Money Back Guarantee" />
        </div>

      </div>
    </div>

    <!-- Progress Steps Start -->
    <div class="row" id="steps">
      <div class="inactive span">
        <span class="step first">1</span>
        <a href="<?= site_url('start-a-design-contest/'.$project_type_url_name.'/'.$project->id) ?>">What Do You Need?</a>
      </div>
      <div class="inactive span">
        <span class="step">2</span>
        <a href="<?= site_url('start-a-design-contest/'.$project_type_url_name.'/'.$project->id.'/?step=2') ?>">Design Brief</a>
      </div>
      <div class="active span">
        <span class="step">3</span>
        Review &amp; Finalize
      </div>
    </div>

    <div class="row" id="project-brief-step-three">
      <div class="span12">
        <div class="well well-white" id="brief-data">
          <div class="row">
            <p class="span11 return">
              <a href="<?= site_url('start-a-design-contest/'.$project_type_url_name.'/'.$project->id.'/?step=2') ?>" id="return-link"><i class="icon-arrow-left"></i> Want to change the project brief?</a>
            </p>
          </div>
          <div class="row" id="project-summary">
            <div class="span11">
              <h3>Project Summary</h3>
            </div>
            <div class="span11">
              <div class="well">
                <h3>
                  <small class=""><strong>Project Name</strong></small>
                  <br />
                  <span id="project-name">
                    <?= $project->name ?>
                  </span>
                  <form id="step-three-form" class="hide">
                    <?
                      if( $project_type_name == 'custom' )
                        $has = 'Design';
                      else
                        $has = $project_type_name.' Design';
                    ?>
                    <?= form_input( array('name'=>'name', 'id'=>'name', 'class'=>'input-xxlarge required', 'value'=>$project->name, 'has'=>$has) ) ?>
                    <?= form_hidden('project_type_id', $project_type_id) ?>
                    <?= form_hidden('project_id', $project->id) ?>
                    <a href="#" id="save-name" class="edit-link">Save</a>
                  </form>
                  <a href="#" id="edit-name" class="edit-link pull-right">Edit</a>
                </h3>
                <hr />
                <h4>
                  <i class="icon-check"></i>
                  <? if( $project->has('nda') || $project->has('see') ) : ?>
                    <span id="privacy-text">Private Project ( <?= money( $project->feature('nda', true)->price, true ) ?> )</span>
                    <a href="#" class="edit-privacy-link edit-link pull-right" data-content="For a $49 fee, you can hide your project from search engines and require designers to sign an NDA before viewing your project details." data-alternate-text="Make Private">Make Public</a>
                  <? else : ?>
                    <span id="privacy-text">Public Project</span>
                    <a href="#" class="edit-privacy-link edit-link make-private pull-right" data-title="Stealth Mode" data-content="For a $49 fee, you can hide your project from search engines and require designers to sign an NDA before viewing your project details." data-alternate-text="Make Public">Make Private</a>
                  <? endif ?>
                </h4>
                <hr />
                <?
                  $budgetType = $project->budgetType();
                  if( $budgetType )
                    $budgetType = (object) $budgetType;
                ?>
                <h4 class="<?= $budgetType? '' : 'hide' ?>">
                  <i class="icon-check"></i>
                  <span class="package-type"><?= ($budgetType)? $budgetType->name : '' ?> ( <?= ($budgetType)? money( $project->minimumPrize() * $budgetType->prize_multiplier + $budgetType->fee, true ) : '' ?> )</span>
                  <a href="#" id="edit-package" class="edit-link pull-right">Edit</a>
                </h4>
              </div>
            </div>
          </div>

          <hr />

          <div class="row <?= $budgetType? 'hide' : '' ?>" id="pricing-packages">
            <div class="span11">
              <h3>Select a Package</h3>
            </div>
            <div class="span11">
              <div class="row">
                <div class="span10" id="selection-boxes">
                  <? $basic = $project->budgetType( 'budget' ); ?>
                  <a href="#" id="basic-package" data-package-type="Basic" data-price="<?= money( $project->minimumPrize() * $basic->prize_multiplier + $basic->fee, true ) ?>" data-budget-type-id="<?= $basic->id ?>" class="select-package span3">
                    <div class="selection-box">
                      <div class="row">
                        <div class="span3">
                          <h1>Budget</h1>
                          <p class="small">Great designs at an unbeatable price</p>
                          <hr />
                          <p class="details">40+ Designs</p>
                          <hr />
                          <p class="details">Some Professional and Elite designers</p>
                        </div>
                      </div>
                      <div class="row">
                        <div class="span3 bottom">
                          <p><?= money( $project->minimumPrize() * $basic->prize_multiplier + $basic->fee, true ) ?></p>
                        </div>
                      </div>
                    </div>
                  </a>

                  <? $standard = $project->budgetType( 'Standard' ); ?>
                  <a href="#" id="standard-package" data-package-type="Standard" data-price="<?= money( $project->minimumPrize() * $standard->prize_multiplier + $standard->fee, true ) ?>" data-budget-type-id="<?= $standard->id ?>" class="select-package span3">
                    <div class="selection-box most-popular">
                      <div class="row">
                        <div class="span3">
                          <h1>Professional</h1>
                          <p class="small">Attract better designers without breaking the bank</p>
                          <hr />
                          <p class="details">85+ Designs</p>
                          <hr />
                          <p class="details">Professional and Elite Designers only</p>
                        </div>
                      </div>
                      <div class="row">
                        <div class="span3 bottom">
                          <p><?= money( $project->minimumPrize() * $standard->prize_multiplier + $standard->fee, true ) ?></p>
                        </div>
                      </div>
                    </div>
                  </a>

                  <? $pro = $project->budgetType( 'pro' ); ?>
                  <a href="#" id="pro-package" data-package-type="Pro" data-price="<?= money( $project->minimumPrize() * $pro->prize_multiplier + $pro->fee, true ) ?>" data-budget-type-id="<?= $pro->id ?>" class="select-package span3">
                    <div class="selection-box">
                      <div class="row">
                        <div class="span3">
                          <h1>Elite</h1>
                          <p class="small">An exclusive contest with only our best designers</p>
                          <hr />
                          <p class="details">Unlimited revisions</p>
                          <hr />
                          <p class="details">Elite Designers only</p>
                          <hr />
                          <p class="details">Free upgrades</p>
                        </div>
                      </div>
                      <div class="row">
                        <div class="span3 bottom">
                          <p><?= money( $project->minimumPrize() * $pro->prize_multiplier + $pro->fee, true ) ?></p>
                        </div>
                      </div>
                    </div>
                  </a>
                </div>
              </div>
            </div>
            <?= form_hidden('budget_type_id') ?>
          </div>

          <!-- Payment method -->
          <div class="row <?= $budgetType? '' : 'hide' ?>" id="payment-methods">
            <div class="span11">
              <h3>Select your Payment Method</h3>
            </div>
            <div class="span11">
              <div class="row">
                <div class="span6" id="pm-options">
                  <div class="row">

                    <a href="#" id="pay-with-cc" class="select-pm span3">
                      <div class="selection-box">
                        <div class="row">
                          <div class="span3">
                            <img src="https://ddx0up2kmekjw.cloudfront.net/images/new-wrapper/visa.png" alt="Visa Logo" class="payment-method" />
                            <img src="https://ddx0up2kmekjw.cloudfront.net/images/new-wrapper/mastercard.png" alt="Mastercard Logo" class="payment-method" />
                          </div>
                        </div>
                        <div class="row">
                          <div class="span3 bottom">
                            <p>Visa, Mastercard</p>
                          </div>
                        </div>
                      </div>
                    </a>

                    <a href="#" id="pay-with-paypal" class="select-pm span3">
                      <div class="selection-box">
                        <div class="row">
                          <div class="span3">
                            <img src="https://ddx0up2kmekjw.cloudfront.net/images/new-wrapper/paypal.png" alt="PayPal Logo" class="payment-method" />
                            <img src="https://ddx0up2kmekjw.cloudfront.net/images/new-wrapper/american-express.png" alt="American Express Logo" class="payment-method" />
                          </div>
                        </div>
                        <div class="row">
                          <div class="span3 bottom">
                            <p>PayPal, American Express</p>
                          </div>
                        </div>
                      </div>
                    </a>

                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Payment Details -->
          <div class="row">
            <div class="span11">
              <form id="payment-form-cc" action="<?= site_url('designtourney/projects/pay/'.$project->id.'/') ?>" method="post" class="hide">
                <div class="row" id="payment-box-cc">
                  <? if( count($project->owner()->paymentMethods()) > 0 ): ?>
                    <div id="existing-pm" class="hide">
                      <? foreach( $project->owner()->paymentMethods() as $pm ): $pm = $pmObj->load( $pm ) ?>
                      <?
                        if( ($pm->is('active') || $pm->is('inProgress')) && ($pm->tried < PaymentMethod::$_VERIFICATION_TRIES_LIMIT) )
                          $checked = true;
                        else
                          $checked = false;
                      ?>
                        <div class="span11">
                          <label>
                            <?= form_radio( array('name'=>'payment_method_id', 'value'=>$pm->id, 'checked'=>$checked) ) ?>
                            Pay using <?= $pm->cardType() ?> ending in <?= $pm->identifier ?>
                          </label>
                        </div>
                      <? endforeach ?>
                      <div class="span11">
                        <label>
                          <?= form_radio( array('name'=>'payment_method_id', 'id'=>'new-pm', 'checked'=>false) ) ?>
                          Add a new Visa or Master Card
                        </label>
                      </div>
                    </div>
                  <? endif ?>
                  <div class="<?= count($project->owner()->paymentMethods()) > 0 ? 'hide' : '' ?>" id="new-card">
                    <div class="span11" id="credit-card-info">
                      <h3 class="span6">Payment Details</h3>
                      <div class="span5">
                        <?= form_input( array('name'=>'cardOwner', 'id'=>'cardOwner', 'value'=>$this->auth_user->first_name.' '.$this->auth_user->last_name, 'class'=>'span5 required', 'placeholder'=>'Name on Card') ) ?>
                        <?= form_label('Card Number', 'cardNumber') ?>
                        <?= form_input( array('name'=>'cardNumber', 'id'=>'cardNumber', 'class'=>'limitedcreditcard required forget span5', 'maxlength'=>16, 'placeholder'=>'Card Number') ) ?>
                        <div class="row">
                          <?= form_label('Expiration', 'expMonth', array('class'=>'span2')) ?>
                          <?= form_label('Security Code', 'CVDNumber', array('class'=>'span3 text-right hidden-phone')) ?>
                        </div>
                        <?
                          // WACKIEST BUG in IE. I have no idea why, but the first dropdown is always messed up
                          // with our styles ( can't figure out where or why ). So I'm just adding a dropdown
                          // that is hidden
                        ?>
                        <?= form_dropdown( 'iehack', array(), null,  'id="idhack" class="hidden span2"' ) ?>
                        <?= form_dropdown( 'expMonth', $exp_months, null, 'id="expMonth" class="required span1"' ) ?>
                        <?= form_dropdown( 'expYear', $exp_years, null,  'id="expYear" class="required span2"' ) ?>
                        <?= form_label('Security Code', 'CVDNumber', array('class'=>'visible-phone span3')) ?>
                        <?= form_input( array('name'=>'CVDNumber', 'id'=>'CVDNumber', 'class'=>'required digits forget span1 pull-right', 'maxlength'=>3) ) ?>
                      </div>
                    </div>
                    <div class="span11">
                      <hr />
                    </div>
                    <div class="span11" id="billing-info">
                      <h3>Billing Information</h3>
                      <div class="row">
                        <div class="span7">
                          <?= form_input( array('name'=>'address1', 'id'=>'address1', 'value'=>$this->auth_user->address()->street, 'placeholder'=>'Address', 'class'=>'required span6', 'maxlength'=>30) ) ?>
                          <?= form_input( array('name'=>'address2', 'id'=>'address2', 'class'=>'span6', 'placeholder'=>'Address (Optional)', 'maxlength'=>30) ) ?>
                          <?= form_input( array('name'=>'city', 'id'=>'city', 'class'=>'span3 required', 'placeholder'=>'City', 'value'=>$this->auth_user->address()->city) ) ?>
                          <?= form_dropdown( 'countryCode', $countries, $this->auth_user->address()->country_id, 'id="countryCode-cc" class="span3 required"' ) ?>
                          <?= form_dropdown( 'provinceCode-select', array(), null, 'id="provinceCode-select-cc" class="span3 hide provinceCode required"' ) ?>
                          <?= form_input( array('name'=>'provinceCode-input', 'id'=>'provinceCode-input-cc', 'class'=>'span3 provinceCode', 'placeholder'=>'Province/State') ) ?>
                          <?= form_input( array('name'=>'postalCode', 'id'=>'postalCode', 'class'=>'span3 required', 'value'=>$this->auth_user->address()->zip_code, 'placeholder'=>'Postal/Zip Code') ) ?>
                          <?= form_input( array('name'=>'phone', 'id'=>'phone-cc', 'value'=>$this->auth_user->address()->phone_number, 'class'=>'required span6', 'placeholder'=>'Phone Number', 'accept'=>"[0-9 -]+") ) ?>
                        </div>
                      </div>
                    </div>
                  </div>
                  <?= form_hidden('provinceCode', '--') ?>
                </div>
                <div class="row">
                  <div class="span11">
                    <button type="submit" class="btn btn-success btn-xlarge pull-right" id="pay-and-start">Pay &amp; Start Project</button>
                  </div>
                </div>
                <?= form_hidden('email', $project->owner()->email_address) ?>
              </form>
              <form id="payment-form-paypal" class="hide">
                <h3>Billing Information</h3>
                <div id="payment-box-paypal">
                  <?= form_dropdown( 'countryCode', $countries, $this->auth_user->address()->country_id, 'id="countryCode-paypal" class="required span3"' ) ?>
                  <?= form_dropdown( 'provinceCode-select', array(), null, 'id="provinceCode-select-paypal" class="hide provinceCode required span3"' ) ?>
                  <?= form_input( array('name'=>'provinceCode-input', 'id'=>'provinceCode-input-paypal', 'class'=>'input-large provinceCode span3', 'placeholder'=>'Province/State') ) ?>
                  <?= form_input( array('name'=>'phone', 'id'=>'phone-paypal', 'value'=>$this->auth_user->address()->phone_number, 'class'=>'required span6', 'placeholder'=>'Phone Number', 'accept'=>"[0-9 -]+") ) ?>
                </div>
                <div class="row">
                  <div class="span11">
                    <button type="submit" class="btn btn-success btn-xlarge pull-right" id="continue-to-paypal">Continue to PayPal</button>
                  </div>
                </div>
              </form>
            </div>
          </div>
          <div class="row">
            <div id="price-information" class="offset7 span4 hide">
              <div class="row">
                <div class="span1 visible-desktop">
                  <img src="https://ddx0up2kmekjw.cloudfront.net/images/new-wrapper/arrow-right-big.png" alt="arrow right" />
                </div>
                <div class="span3 offset1" id="total-price">
                  <h4>Total Project Price</h4>
                  <h2 id="total-amount">
                    <? if( $budgetType ): ?>
                      <?= money( $project->amount() ) ?>
                    <? endif ?>
                  </h2>
                  <h5 id="package-amount">
                    <? if( $budgetType ): ?>
                      <?= $budgetType->name ?> package: <?= money( $budgetType->fee + $project->combinedPrizeAmounts(), true ) ?>
                    <? endif ?>
                  </h5>
                  <h5 id="privacy-amount">
                    <? if( $project->has('see') || $project->has('nda') ): ?>
                      Privacy option: <?= money( $project->feature('nda', true)->price, true ) ?>
                    <? endif ?>
                  </h5>
                  <h5 id="discount-amount">
                    <? if( $project->adjustment() < 0 ): ?>
                      Discount: <?= money( $project->adjustment() ) ?>
                    <? endif ?>
                  </h5>
                  <h5 id="tax-amount">
                    <? if( $project->tax() > 0 ): ?>
                      Tax: <?= money( $project->tax() ) ?>
                    <? endif ?>
                  </h5>
                  <h5 id="account-balance-amount">
                    <? if( $balance_credit > 0 ): ?>
                      Current balance: <?= money( $balance_credit ) ?>
                    <? endif ?>
                  </h5>
                  <? if( !$project->hasPromoCode() ): ?>
                    <a href="#" id="promo-link">Add a promo code</a>
                    <span class="hide" id="promo-box">
                      <form id="promo-code-form">
                        <?= form_input( array('name'=>'promo_code', 'id'=>'promo_code', 'class'=>'input-small') ) ?>
                        <a href="#" id="save-promo">Apply</a>
                      </form>
                    </span>
                  <? endif ?>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Contact Us -->
        <div class="row tips" id="contact-us">
          <p class="span2 offset3 handwriting slanted arrow-right-on-bb visible-desktop">
                Got questions?
          <p class="phone-number span3">
            1 888 771 9675
            <br />
            <small>9am to 5pm PST</small>
          </p>
          <p class="span2 handwriting arrow-left-on-bb text-center visible-desktop">
            We're here to help!
          </p>
        </div>
      </div>
    </div>

    <!-- Just some space at the bottom -->
    <div class="span big-space"></div>
  </div>
</div>