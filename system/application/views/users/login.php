<? $this->load->view('users/login-register-filter') ?>
<div id="content" class="container">
  <div class="span-24 prepend-top append-bottom last">
    <form id="login-form" action="<?= site_url('users/login/process') ?>" method="post">
      <div class="login-box span-18">
        <div class="span-7 append-bottom">
          <?= form_label('User Name:','user_name', array('class'=>'font-dark')) ?>
        </div>
        <div class="span-5 append-bottom last">
          <? ( isset($error) and $error == htw_user::$_LOGIN_ERRORS['invalid username'] )? $class="error":$class="" ?>
          <?= form_input('user_name', set_value('user_name'),'class="login-input required '.$class.'"') ?>
          <? if( isset($error) and $error == htw_user::$_LOGIN_ERRORS['invalid username'] ): ?>
            <label class="error" generated="true">Invalid user name</label>
          <? endif ?>
        </div>

        <div class="span-7 append-bottom">
          <?= form_label('Password:','password', array('class'=>'font-dark')) ?>
        </div>
        <div class="span-5 append-bottom last">
          <? ( isset($error) and $error == htw_user::$_LOGIN_ERRORS['invalid password'] )? $class="error":$class="" ?>
          <?= form_password('password','','class="login-input required '.$class.'"') ?>
          <? if( isset($error) and $error == htw_user::$_LOGIN_ERRORS['invalid password'] ): ?>
            <label class="error" generated="true">Invalid password</label>
          <? endif ?>
        </div>

        <div class="span-7 append-bottom">
          <a href="<?= site_url('users/forgot') ?>" class="font-blue">Forgot your password?</a>
        </div>

        <div class="span-5 append-bottom last">
          <a class="btn-login action-right large right" href="#">Login</a>
        </div>
      </div>
      <?= form_submit('submit_button','','class="hidden"') ?>

      <div class="new-to-hiretheworld right">
        <a href="<?= site_url('users/register') ?>">New to hiretheworld.com?</a>
        <div class="new-register-CTA">
          <a href="<?= site_url('users/register') ?>">Register now</a>
        </div>
      </div>
    </form>
  </div>
</div>
