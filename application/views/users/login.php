<div id="content" class="container">
  <div class="span-24 prepend-top append-bottom last">
    <div class="login-header span-12">
      <h1>Welcome back to Hiretheworld</h1>
      <span>Think outside the office.</span>
      <div id="businesspeople-image">
        <img src="<?= site_url('application/images/line-of-businesspeople-small.png') ?>" alt="Business people" />
      </div>
    </div>
    <form id="login-form" action="<?= site_url('users/login/process') ?>" method="post">
      <div class="login-box span-18">
        <div class="clear prepend-top">
          <div class="span-4 append-bottom align-right">
            <?= form_label('Username:','user_name', array('class'=>'font-dark')) ?>
          </div>
          <div class="span-6 append-bottom last">
            <?= form_input('user_name', set_value('user_name'),'class="login-input required"') ?>
          </div>
        </div>
        
        <div class="clear">
          <div class="span-4 append-bottom align-right">
            <?= form_label('Password:','password', array('class'=>'font-dark')) ?>
          </div>
          <div class="span-6 append-bottom last">
            <?= form_password('password','','class="login-input required"') ?>
          </div>
        </div>
        
        <div id="login-submit" class="login-submit span-10 prepend-third last">
          <a class="btn-login action-right right" href="#">Login</a>
        </div>
        
        <div class="span-10 prepend-third align-right">
          <a href="<?= site_url('users/forgot') ?>" class="font-blue">Forgot your password?</a>
        </div>
        
        <div class="span-10 prepend-third align-right">
          <span>New to HiretheWorld? <a href="<?= site_url('users/register') ?>">Register here</a></span>
        </div>
        
      </div>
      <?= form_submit('submit_button','','class="hidden"') ?>
    </form>
  </div>
</div>
