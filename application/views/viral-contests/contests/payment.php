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
  </div>
</div>