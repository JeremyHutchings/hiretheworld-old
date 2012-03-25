<div class="login-form container">
  <div class="login-error append-bottom span-14 center hidden"></div>
  <form action="<?= site_url('users/processLogin/true/true') ?>" method="post" id="login-form">
    <div class="append-bottom span-10">
      <div class="append-bottom">
        <div class="span-3 align-right">
          <?= form_label("Username:", 'user_name') ?>
        </div>
        <?= form_input(array('name' => 'user_name', 'class' => 'required span-5')) ?>
      </div>
      <div class="append-bottom">
        <div class="span-3 align-right">
          <?= form_label("Password:", 'password') ?>
        </div>
        <?= form_password(array('name' => 'password', 'class' => 'required span-5')) ?>
      </div>
      <div class="span-8 prepend-quarter align-right">
        <?= form_submit('login', 'Login', 'class="action small"') ?>
      </div>
    </div>
  </form>
  <div class="span-4">
    <a href="<?= site_url('users/fbLogin') ?>" class="fb-login">&nbsp;</a><br />
    <a href="<?= site_url('users/forgot') ?>">Forgot Password?</a><br />
  </div>
</div>
