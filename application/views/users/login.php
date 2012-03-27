<div id="content" class="container">
  <div class="span-24 prepend-top append-bottom last">
    <div class="login-header span-12">
      <h1>Welcome back to HiretheWorld!</h1>
      <span>Think outside the office.</span>
      <div id="businesspeople-image">
        <img src="<?= site_url('application/images/line-of-businesspeople-small.png') ?>" alt="Business people" />
      </div>
    </div>
    <form id="login-form" action="<?= site_url('users/login/process') ?>" method="post">
      <div class="login-box">
        <fieldset>
          <ul>
            <li class="fieldrow">
              <?= form_label('Username:','user_name', array('class'=>'font-dark')) ?>
              <?= form_input('user_name', set_value('user_name'),'class="login-input jesusbig required"') ?>
              <?= form_hidden('login_action', $login_action) ?>
            </li>
            <li class="fieldrow">
              <?= form_label('Password:','password', array('class'=>'font-dark')) ?>
              <?= form_password('password','','class="login-input jesusbig required"') ?>
            </li>
          </ul>
        </fieldset>
        <div class="login-submit span-10 prepend-third last">
          <a class="btn-login action align-right medium right" href="#">Login</a>
        </div>
        <div class="login-submit span-10 prepend-third last">
          <a href="<?= site_url('users/fbLogin') ?>" class="fb-login">&nbsp;</a><br />
        </div>

        <div class="span-10 prepend-third align-right">
          <a href="<?= site_url('users/forgot') ?>" class="font-blue">Forgot your password?</a>
        </div>

        <div class="span-10 prepend-third align-right">
          <span>New to HiretheWorld? <a href="<?= site_url('users/signup') ?>">Sign Up here</a></span>
        </div>

      </div>
      <?= form_submit('submit_button','','class="hidden"') ?>
    </form>
  </div>
</div>
