<hr class="prepend-top span-22"/>
<h2>Payment Details</h2>

<div class="amounts prepend-top">
  <div class="span-10 amount-title">Subtotal</div>
  <div class="span-10 amount" id="subtotal">$0.00</div>

  <div class="span-10 amount-title">Tax</div>
  <div class="span-10 amount" id="tax">$0.00</div>

  <div id="credits-div" class="hidden">
    <div class="span-10 amount-title">Existing Credits</div>
    <div class="span-10 amount" id="credits">- $0.00</div>
  </div>

  <div class="span-10 amount-title"><strong>Total</strong></div>
  <div class="span-10 amount" id="total">$0.00</div>
</div>

<div class="span-22 prepnd-top-large ">
  <?= form_hidden('feature_selected','') ?>
  <a href="<?= createProjectURL($project) ?>" class="left action multi-click cancel-btn">Cancel</a>
</div>

<div id="payment-choice" class="hidden">
  <div class="span-24 prepend-top">
    <a href="<?= site_url('designtourney/projects/pay/'.$project->id.'/credit card/features') ?>" id="pay-with-cc" class="action multi-click">Pay with Credit Card</a>
    <a href="#" id="pay-with-paypal" class="action multi-click">Pay with Paypal</a>
    <div id="paypal-container">
    </div>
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
</div>

<div id="no-payment-container" class="hidden">
  <div class="span-22 prepend-top">
    <form id="publish-form" method="post" action="<?= site_url('designtourney/projects/pay/'.$project->id.'/credit card/features') ?>">
      <?= form_hidden('email',$this->auth_user->email_address) ?>
      <?= form_hidden('orderNumber','Design-Contest-'.time()) ?>
      <?= form_hidden('amount',0) ?>
      <?= form_hidden('addOns','') ?>
    </form>
    <a href="#" class="action" id="publish-contest">Purchase Add-Ons</a>
  </div>
</div>

<div id="payment-box" class="span-22 hidden container">
  <form id="payment-form" method="post" action="#">
    <?= $this->load->view('forms/payment_methods.php') ?>
    <div class="span-22 prepend-top last">
      <a href="#" class="action" id="submit-payment">Submit Payment</a>
    </div>
    <?= form_hidden('email',$this->auth_user->email_address) ?>
    <?= form_hidden('orderNumber','Design-Contest-'.time()) ?>
    <?= form_hidden('amount',0) ?>
    <?= form_hidden('addOns','') ?>
  </form>
</div>
