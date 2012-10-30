<div style="width: 600px; float: left; border: 1px solid #ececec; border-radius: 10px; font-family: sans-serif; color: #555; font-size: 14px;">
  <h1 style="background-color: #ececec; margin-top: 0; padding: 10px 0 10px 30px; border-top-right-radius: 10px; border-top-left-radius: 10px; color: #888;">Welcome to <img src="<?= site_url('mkt/images/new-wrapper/logo.png') ?>" style="vertical-align: top;" /></h1>
  <p style="padding-left: 20px;">
    <strong>Hi <?= $user->first_name ?>!</strong>
  </p>
  <p style="padding-left: 20px;">
    Thanks for registering with HiretheWorld. You now have access to thousands of elite designers in over 132 countries.
  </p>
  <p style="padding-left: 20px;">
    Once you start your contest, your design needs will be instantly broadcast around the globe. Our designers are located in every timezone, so you can expect to see results within hours.
  </p>
  <p style="padding-left: 20px;">
    <? if( isset($project) && $project->exists() ): ?>
      To start your contest, finish your design brief by clicking <a href="<?= site_url('designtourney/projects/edit/'.$project->id) ?>" style="color: #39AEF1">here</a>.
    <? else: ?>
      To start your contest, click <a href="<?= site_url('start-a-design-contest') ?>" style="color: #39AEF1">here</a>.
    <? endif ?>
  </p>

  <h2 style="text-align: center; margin-bottom: 5px;">Your login details</h2>
  <div style="background-color: #ececec; width: 300px; margin: 0 150px 10px 150px; padding: 10px;">
    <p style="margin: 0">Username: <span style="color: #39AEF1"><?= $user->user_name ?></span></p>
  </div>

  <p style="padding-left: 20px; clear: left;">
    A few reasons why we've completed over 60,000 designs:
  </p>
  <p style="padding-left: 20px; clear: left; margin-bottom: 10px; line-height: 45px;">
    <img src="<?= site_url('/application/images/emails/best_value.png') ?>" style="float: left; margin-right: 5px;" /> World's Best Value - Get over 100 designs but only pay for the one you love.
  </p>
  <p style="padding-left: 20px; clear: left; margin-bottom: 10px; line-height: 45px;">
    <img src="<?= site_url('/application/images/emails/risk_free.png') ?>" style="float: left; margin-right: 5px;" /> Risk-free - Don't love your design? Our money-back guarantee has you covered!
  </p>
  <p style="padding-left: 20px; clear: left; margin-bottom: 10px; line-height: 45px;">
    <img src="<?= site_url('/application/images/emails/customized.png') ?>" style="float: left; margin-right: 5px;" /> Customized - Our community tailors their designs to your unique specifications.
  </p>
  <p style="padding-left: 20px; clear: left; margin-bottom: 10px; line-height: 45px;">
    <img src="<?= site_url('/application/images/emails/contact_us.png') ?>" style="float: left; margin-right: 5px;" /> We'll be right here! - Contact us if you have questsions - we love our customers.
  </p>

  <h2 style="text-align: center; margin-top: 40px;">Our community can handle all of your design needs</h2>
  <p style="padding-left: 20px; width: 190px;; float:left; margin-bottom: 10px;">
    <a href="<?= site_url('start-a-design-contest/logo') ?>" style="color: #39AEF1">Logo Design</a>
  </p>
  <p style="width: 180px; float:left; margin-bottom: 10px;">
    <a href="<?= site_url('start-a-design-contest/website') ?>" style="color: #39AEF1">Web Design</a>
  </p>
  <p style="width: 180px; float:right; margin-bottom: 10px;">
    <a href="<?= site_url('start-a-design-contest/business-card') ?>" style="color: #39AEF1">Business Card Design</a>
  </p>
  <p style="padding-left: 20px; width: 190px;; float:left; margin-bottom: 10px;">
    <a href="<?= site_url('start-a-design-contest/book-cover') ?>" style="color: #39AEF1">Book Cover Design</a>
  </p>
  <p style="width: 180px; float:left; margin-bottom: 10px;">
    <a href="<?= site_url('start-a-design-contest/brochure') ?>" style="color: #39AEF1">Brochure Design</a>
  </p>
  <p style="width: 180px; float:right; margin-bottom: 10px;">
    <a href="<?= site_url('start-a-design-contest/packaging') ?>" style="color: #39AEF1">Packaging Design</a>
  </p>
  <p style="padding-left: 20px; width: 190px;; float:left; margin-bottom: 10px;">
    <a href="<?= site_url('start-a-design-contest/clothing') ?>" style="color: #39AEF1">Clothing Design</a>
  </p>
  <p style="width: 180px; float:left; margin-bottom: 10px;">
    <a href="<?= site_url('start-a-design-contest/twitter') ?>" style="color: #39AEF1">Twitter Background Design</a>
  </p>
  <p style="width: 180px; float:right; margin-bottom: 10px;">
    <a href="<?= site_url('start-a-design-contest/button-icon') ?>" style="color: #39AEF1">Buttons & Icons Design</a>
  </p>
  <p style="padding-left: 20px; width: 190px;; float:left; margin-bottom: 10px;">
    <a href="<?= site_url('start-a-design-contest/banner') ?>" style="color: #39AEF1">Banner Ad Design</a>
  </p>
  <p style="width: 180px; float:left; margin-bottom: 10px;">
    <a href="<?= site_url('start-a-design-contest/website') ?>" style="color: #39AEF1">Blog Design</a>
  </p>
  <p style="width: 180px; float:right; margin-bottom: 10px;">
    <a href="<?= site_url('start-a-design-contest/custom') ?>" style="color: #39AEF1">Custom Design</a>
  </p>

  <div style="background-color: #ececec; float: left; width: 600px; border-bottom-right-radius: 10px; border-bottom-left-radius: 10px;">
    <p style="padding: 10px 0 10px 20px; width: 150px; float: left;">
      <img src="<?= site_url('/mkt/images/new-wrapper/logo-gray.png') ?>" style="width: 100px;" />
    </p>
    <p style="padding: 10px 0; width: 89px; float:left;">
      <a href="<?= site_url('contact-us') ?>" style=" color: #888; text-decoration: none;">Contact Us</a>
    </p>
    <p style="padding: 10px 0; width: 50px; float:left;">
      <a href="<?= site_url('contact-us') ?>" style=" color: #888; text-decoration: none;">Blog</a>
    </p>
    <p style="padding: 10px 0; width: 100px; float:left;">
      <a href="<?= site_url('contact-us') ?>" style=" color: #888; text-decoration: none;">How It Works</a>
    </p>
    <p style="padding: 10px 0; width: 100px; float:left;">
      <a href="<?= site_url('contact-us') ?>" style=" color: #888; text-decoration: none;">Gallery</a>
    </p>
    <p style="padding: 10px 0; float:right; margin-right: 5px;">
      <a href="http://facebook.com/hiretheworld" style="text-decoration: none; margin-right: 3px;">
        <img src="<?= site_url('/application/images/emails/facebook.png') ?>" style="height: 16px;" />
      </a>
      <a href="http://twitter.com/hiretheworld" style="text-decoration: none; margin-right: 3px;">
        <img src="<?= site_url('/application/images/emails/twitter.png') ?>" style="height: 16px;" />
      </a>
      <a href="http://hiretheworld.com/blog" style="text-decoration: none; margin-right: 3px;">
        <img src="<?= site_url('/application/images/emails/subscribe.png') ?>" style="height: 16px;" />
      </a>
    </p>
  </div>
</div>
