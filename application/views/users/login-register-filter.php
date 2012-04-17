<div id="header-yellow">
  <div class="container">
    <div id="need-help-banner">
      <div id="need-help-text">Need Help? </div>
      <div id="need-help-phone">1-888-771-9675</div>
      <div id="need-help-phone-hours">9am-4:30 PST Mon-Fri</div>
    </div>
    <? if( $page == 'login' ): ?>
      <h1>Login to your Account</h1>
    <? elseif( $page == 'register' ): ?>
      <h1>Sign Up for an Account!</h1>
    <? endif ?>
    <div id="sub-tabs">
      <ul>
        <li class="<?= ($page=='login')? 'current':'' ?>">
          <a href="<?= site_url('users/login') ?>" title="Login">Login</a>
        </li>
        <li class="<?= ($page=='register')? 'current':'' ?>">
          <a href="<?= site_url('users/signup') ?>" title="Register">Sign Up</a>
        </li>
    </div>
  </div>
</div>
