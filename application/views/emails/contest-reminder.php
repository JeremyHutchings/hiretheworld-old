<div style="width: 600px; float: left; border: 1px solid #ececec; border-radius: 10px; font-family: sans-serif; color: #555; font-size: 14px;">
  <div style="background-color: #ececec; margin-top: 0; padding: 10px 0 10px 30px; border-top-right-radius: 10px; border-top-left-radius: 10px; color: #888;"><img src="<?= site_url('mkt/images/new-wrapper/logo.png') ?>" style="vertical-align: top;" /></div>
  <p style="padding-left: 20px;">
    <strong>You are only minutes away from starting your first contest!</strong>
  </p>
  <p style="padding-left: 20px; line-height: 25px;">
    Thanks for starting your "<?= $project->projectType()->name ?>" project on HiretheWorld. Log in to your account, finalize your brief and complete payment. You can expect to start getting entries within just a few hours.
  </p>
  <p>
    <img src="<?= site_url('application/images/emails/contest_progress.png') ?>" />
  </p>
  <p style="padding-left: 20px; text-align: center;">
    Log in and complete your order <a href="<?= site_url('designtourney/projects/edit/'.$project->id) ?>" style="color: #39AEF1">here</a>
  </p>

  <h2 style="text-align: center;">
    <a href="<?= site_url('designtourney/projects/edit/'.$project->id) ?>" style="color: #39AEF1">Start your design contest now</a>
  </h2>
  <p style="text-align: center;">
    <img src="<?= site_url('application/images/emails/mastercard.gif') ?>" />
    <img src="<?= site_url('application/images/emails/visa.gif') ?>" />
    <img src="<?= site_url('application/images/emails/paypal.gif') ?>" />
  </p>
  <p style="padding-left: 20px;">
    Once payment is complete your project will be launched and desigers will begin working!
  </p>
  <p style="padding-left: 20px;">
    Thanks,
  </p>
  <p style="padding-left: 20px;">
    The HiretheWorld Team
  </p>
  <p style="text-align: center; margin-top: 20px; margin-bottom: 5px;">
    <strong>Not Sure?</strong>
    <br />
    Contact our friendly customer service team and we'll help you out.
    <br />
    <h2 style="text-align: center; margin-top: 0;">
      <a href="<?= site_url('contact-us') ?>" style="color: #39AEF1">Contact Us</a>
    </h2>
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
