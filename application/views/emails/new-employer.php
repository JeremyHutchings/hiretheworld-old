<div style="width: 600px; float: left; border: 1px solid #ececec; border-radius: 10px; font-family: sans-serif; color: #555; font-size: 14px;">
  <h1 style="background-color: #ececec; margin-top: 0; padding: 10px; border-top-right-radius: 10px; border-top-left-radius: 10px;">Welcome to <img src="/mkt/images/new-wrapper/logo.png" style="vertical-align: middle;" /></h1>
  <p style="padding-left: 10px;">
    <strong>Hi <?= $user->first_name ?>!</strong>
  </p>
  <p style="padding-left: 10px;">
    Thanks for registering with HiretheWorld. You now have access to thousands of elite designers in over 132 countries.
  </p>
  <p style="padding-left: 10px;">
    Once you start your contest, your design needs will be instantly broadcast around the globe. Our designers are located in every timezone, so you can expect to see results within hours.
  </p>
  <p style="padding-left: 10px;">
    <? if( isset($project) ): ?>
      To start your contest, finish your design brief by clicking <a href="<?= site_url('designtourney/projects/edit/'.$project->id) ?>">here</a>.
    <? else: ?>
      To start your contest, click <a href="<?= site_url('start-a-design-contest') ?>">here</a>.
    <? endif ?>
  </p>

  <h2 style="text-align: center; margin-bottom: 5px;">Your login details</h2>
  <div style="background-color: #ececec; width: 300px; margin: 0 auto 10px auto; padding: 10px;">
    <p style="margin: 0">Username: <span style="color: #39AEF1"><?= $user->user_name ?></span></p>
  </div>

  <p style="padding-left: 10px; clear: left;">
    A few reasons why we've completed over 60,000 designs:
  </p>
  <p style="padding-left: 10px; clear: left; margin-bottom: 10px; line-height: 45px;">
    <img src="/application/images/emails/best_value.png" style="float: left; margin-right: 5px;" /> World's Best Value - Get over 100 designs but only pay for the one you love.
  </p>
  <p style="padding-left: 10px; clear: left; margin-bottom: 10px; line-height: 45px;">
    <img src="/application/images/emails/risk_free.png" style="float: left; margin-right: 5px;" /> Risk-free - Don't love your design? Our money-back guarantee has you covered!
  </p>
  <p style="padding-left: 10px; clear: left; margin-bottom: 10px; line-height: 45px;">
    <img src="/application/images/emails/customized.png" style="float: left; margin-right: 5px;" /> Customized - Our community tailors their designs to your unique specifications.
  </p>
  <p style="padding-left: 10px; clear: left; margin-bottom: 10px; line-height: 45px;">
    <img src="/application/images/emails/contact_us.png" style="float: left; margin-right: 5px;" /> We'll be right here! - Contact us if you have questsions - we love our customers.
  </p>

  <h2 style="text-align: center; margin-top: 40px;">Our community can handle all of your design needs</h2>
  <p style="padding-left: 20px; width: 190px;; float:left">
    <a href="<?= site_url('start-a-design-contest/logo') ?>">Logo Design</a>
  </p>
  <p style="width: 180px; float:left">
    <a href="<?= site_url('start-a-design-contest/website') ?>">Web Design</a>
  </p>
  <p style="width: 180px; float:right;">
    <a href="<?= site_url('start-a-design-contest/business-card') ?>">Business Card Design</a>
  </p>
  <p style="padding-left: 20px; width: 190px;; float:left">
    <a href="<?= site_url('start-a-design-contest/book-cover') ?>">Book Cover Design</a>
  </p>
  <p style="width: 180px; float:left">
    <a href="<?= site_url('start-a-design-contest/brochure') ?>">Brochure Design</a>
  </p>
  <p style="width: 180px; float:right;">
    <a href="<?= site_url('start-a-design-contest/packaging') ?>">Packaging Design</a>
  </p>
  <p style="padding-left: 20px; width: 190px;; float:left">
    <a href="<?= site_url('start-a-design-contest/clothing') ?>">Clothing Design</a>
  </p>
  <p style="width: 180px; float:left">
    <a href="<?= site_url('start-a-design-contest/twitter') ?>">Twitter Background Design</a>
  </p>
  <p style="width: 180px; float:right;">
    <a href="<?= site_url('start-a-design-contest/button-icon') ?>">Buttons & Icons Design</a>
  </p>
  <p style="padding-left: 20px; width: 190px;; float:left">
    <a href="<?= site_url('start-a-design-contest/banner') ?>">Banner Ad Design</a>
  </p>
  <p style="width: 180px; float:left">
    <a href="<?= site_url('start-a-design-contest/website') ?>">Blog Design</a>
  </p>
  <p style="width: 180px; float:right;">
    <a href="<?= site_url('start-a-design-contest/custom') ?>">Custom Design</a>
  </p>
</div>
