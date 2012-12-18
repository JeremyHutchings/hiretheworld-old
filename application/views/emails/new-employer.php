<div style="font-size:14px;color:#555;font-family:sans-serif;border-radius:10px;float:left;width:600px;border-style:solid;border-width:1px;">
  <h1 style="color:#888;border-top-left-radius:10px;border-top-right-radius:10px;margin-top:0;background-color:#ececec;padding-bottom:10px;padding-left:30px;padding-right:0 ;padding-top:10px;">Welcome to <img src="https://ddx0up2kmekjw.cloudfront.net/images/emails/logo.png" style="vertical-align:top;" />
</h1>
  <p style="padding-left:20px;">
    <strong>Hi <?= $user->first_name ?>!</strong>
  </p>
  <p style="padding-left:20px;">
    Thanks for registering with HiretheWorld. You now have access to thousands of elite designers in over 132 countries.
  </p>
  <p style="padding-left:20px;">
    Once you start your project, your design needs will be instantly broadcast around the globe. Our designers are located in every timezone, so you can expect to see results within hours.
  </p>
  <p style="padding-left:20px;">
    <? if( !empty($project) && $project->exists() ): ?>
      To begin your design project, finish your design brief by clicking <a href="<?= site_url('designtourney/projects/edit/'.$project->id) ?>" style="color:#39AEF1;">here</a>.
    <? else: ?>
      To begin your design project, click <a href="<?= site_url('start-a-design-contest') ?>" style="color:#39AEF1;">here</a>.
    <? endif ?>
  </p>
  <h2 style="margin-bottom:5px;text-align:center;">Your login details</h2>
  <div style="width:300px;background-color:#ececec;padding-bottom:10px;padding-left:10px;padding-right:10px;padding-top:10px;margin-bottom:10px;margin-left:150px;margin-right:150px;margin-top:0 ;">
    <p style="margin-bottom:0;margin-left:0;margin-right:0;margin-top:0;">Username: <span style="color:#39AEF1;"><?= $user->user_name ?></span></p>
  </div>
  <p style="clear:left;padding-left:20px;">
    A few reasons why we've completed over 60,000 designs:
  </p>
  <p style="line-height:45px;margin-bottom:10px;clear:left;padding-left:20px;">
    <img src="https://ddx0up2kmekjw.cloudfront.net/images/emails/best_value.png" style="margin-right:5px;float:left;" /> World's Best Value - Get over 100 designs but only pay for the one you love.
  </p>
  <p style="line-height:45px;margin-bottom:10px;clear:left;padding-left:20px;">
    <img src="https://ddx0up2kmekjw.cloudfront.net/images/emails/risk_free.png" style="margin-right:5px;float:left;" /> Risk-free - Don't love your design? Our money-back guarantee has you covered!
  </p>
  <p style="line-height:45px;margin-bottom:10px;clear:left;padding-left:20px;">
    <img src="https://ddx0up2kmekjw.cloudfront.net/images/emails/customized.png" style="margin-right:5px;float:left;" /> Customized - Our community tailors their designs to your unique specifications.
  </p>
  <p style="line-height:45px;margin-bottom:10px;clear:left;padding-left:20px;">
    <img src="https://ddx0up2kmekjw.cloudfront.net/images/emails/contact_us.png" style="margin-right:5px;float:left;" /> We'll be right here! - Contact us if you have questsions - we love our customers.
  </p>
  <h2 style="margin-top:40px;text-align:center;">Our community can handle all of your design needs</h2>
  <p style="margin-bottom:10px;float:left;width:190px;padding-left:20px; height: 25px;">
    <img src="https://ddx0up2kmekjw.cloudfront.net/images/new-wrapper/logo-icon.jpg" style="border:none; width: 17px; vertical-align: bottom;" />
    <a href="<?= site_url('start-a-design-contest/logo') ?>" style="color:#39AEF1;">Logo Design</a>
  </p>
  <p style="margin-bottom:10px;float:left;width:195px; height: 25px;">
    <img src="https://ddx0up2kmekjw.cloudfront.net/images/new-wrapper/website-icon.png" style="border:none; width: 17px; vertical-align: bottom;" />
    <a href="<?= site_url('start-a-design-contest/website') ?>" style="color:#39AEF1;">Web Design</a>
  </p>
  <p style="margin-bottom:10px;float:right;width:180px; height: 25px;">
    <img src="https://ddx0up2kmekjw.cloudfront.net/images/new-wrapper/business-card-icon.png" style="border:none; width: 17px; vertical-align: bottom;" />
    <a href="<?= site_url('start-a-design-contest/business-card') ?>" style="color:#39AEF1;">Business Card Design</a>
  </p>
  <p style="margin-bottom:10px;float:left;width:190px;padding-left:20px; height: 25px;">
    <img src="https://ddx0up2kmekjw.cloudfront.net/images/new-wrapper/bookcover-icon.jpg" style="border:none; width: 17px; vertical-align: bottom;" />
    <a href="<?= site_url('start-a-design-contest/book-cover') ?>" style="color:#39AEF1;">Book Cover Design</a>
  </p>
  <p style="margin-bottom:10px;float:left;width:195px; height: 25px;">
    <img src="https://ddx0up2kmekjw.cloudfront.net/images/new-wrapper/print-icon.png" style="border:none; width: 17px; vertical-align: bottom;" />
    <a href="<?= site_url('start-a-design-contest/brochure') ?>" style="color:#39AEF1;">Brochure Design</a>
  </p>
  <p style="margin-bottom:10px;float:right;width:180px; height: 25px;">
    <img src="https://ddx0up2kmekjw.cloudfront.net/images/new-wrapper/packaging-icon.png" style="border:none; width: 17px; vertical-align: bottom;" />
    <a href="<?= site_url('start-a-design-contest/packaging') ?>" style="color:#39AEF1;">Packaging Design</a>
  </p>
  <p style="margin-bottom:10px;float:left;width:190px;padding-left:20px; height: 25px;">
    <img src="https://ddx0up2kmekjw.cloudfront.net/images/new-wrapper/clothing-icon.jpg" style="border:none; width: 17px; vertical-align: bottom;" />
    <a href="<?= site_url('start-a-design-contest/clothing') ?>" style="color:#39AEF1;">Clothing Design</a>
  </p>
  <p style="margin-bottom:10px;float:left;width:195px; height: 25px;">
    <img src="https://ddx0up2kmekjw.cloudfront.net/images/new-wrapper/twitter-icon.jpg" style="border:none; width: 17px; vertical-align: bottom;" />
    <a href="<?= site_url('start-a-design-contest/twitter') ?>" style="color:#39AEF1;">Twitter Background Design</a>
  </p>
  <p style="margin-bottom:10px;float:right;width:180px; height: 25px;">
    <img src="https://ddx0up2kmekjw.cloudfront.net/images/new-wrapper/buttons-icons-icon.jpg" style="border:none; width: 17px; vertical-align: bottom;" />
    <a href="<?= site_url('start-a-design-contest/button-icon') ?>" style="color:#39AEF1;">Buttons & Icons Design</a>
  </p>
  <p style="margin-bottom:10px;float:left;width:190px;padding-left:20px; height: 25px;">
    <img src="https://ddx0up2kmekjw.cloudfront.net/images/new-wrapper/banners-icon.jpg" style="border:none; width: 17px; vertical-align: bottom;" />
    <a href="<?= site_url('start-a-design-contest/banner') ?>" style="color:#39AEF1;">Banner Ad Design</a>
  </p>
  <p style="margin-bottom:10px;float:left;width:195px; height: 25px;">
    <img src="https://ddx0up2kmekjw.cloudfront.net/images/new-wrapper/website-icon.png" style="border:none; width: 17px; vertical-align: bottom;" />
    <a href="<?= site_url('start-a-design-contest/website') ?>" style="color:#39AEF1;">Blog Design</a>
  </p>
  <p style="margin-bottom:10px;float:right;width:180px; height: 25px;">
    <img src="https://ddx0up2kmekjw.cloudfront.net/images/new-wrapper/custom-icon.jpg" style="border:none; width: 17px; vertical-align: bottom;" />
    <a href="<?= site_url('start-a-design-contest/custom') ?>" style="color:#39AEF1;">Custom Design</a>
  </p>
  <div style="border-bottom-left-radius:10px;border-bottom-right-radius:10px;width:600px;float:left;background-color:#ececec;">
    <p style="float:left;width:150px;padding-bottom:10px;padding-left:20px;padding-right:0 ;padding-top:10px;">
      <img src="https://ddx0up2kmekjw.cloudfront.net/images/emails/logo-gray.png" style="width:100px;" /></p>
    <p style="float:left;width:89px;padding-bottom:10px;padding-left:0;padding-right:0;padding-top:10px;">
      <a href="<?= site_url('contact-us') ?>" style="text-decoration:none;color:#888;">Contact Us</a>
    </p>
    <p style="float:left;width:50px;padding-bottom:10px;padding-left:0;padding-right:0;padding-top:10px;">
      <a href="<?= site_url('blog') ?>" style="text-decoration:none;color:#888;">Blog</a>
    </p>
    <p style="float:left;width:100px;padding-bottom:10px;padding-left:0;padding-right:0;padding-top:10px;">
      <a href="<?= site_url('how-it-works/contests-employers') ?>" style="text-decoration:none;color:#888;">How It Works</a>
    </p>
    <p style="float:left;width:100px;padding-bottom:10px;padding-left:0;padding-right:0;padding-top:10px;">
      <a href="<?= site_url('graphic-design/examples/all') ?>" style="text-decoration:none;color:#888;">Gallery</a>
    </p>
    <p style="margin-right:5px;float:right;padding-bottom:10px;padding-left:0;padding-right:0;padding-top:10px;">
      <a href="http://facebook.com/hiretheworld" style="margin-right:3px;text-decoration:none;">
        <img src="https://ddx0up2kmekjw.cloudfront.net/images/emails/facebook.png" style="height:16px;border-style:none;" /></a>
      <a href="http://twitter.com/hiretheworld" style="margin-right:3px;text-decoration:none;">
        <img src="https://ddx0up2kmekjw.cloudfront.net/images/emails/twitter.png" style="height:16px;border-style:none;" /></a>
      <a href="http://hiretheworld.com/blog" style="margin-right:3px;text-decoration:none;">
        <img src="https://ddx0up2kmekjw.cloudfront.net/images/emails/subscribe.png" style="height:16px;border-style:none;" /></a>
    </p>
  </div>
</div>