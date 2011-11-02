<? $this->load->view('users/login-register-filter') ?>
<div id="content" class="container">
  <div class="span-24 prepend-top append-bottom last">
    <form id="login-form" action="<?= site_url('users/login/process') ?>" method="post">
      <div class="login-box span-18">
        <div class="span-7 append-bottom">
          <?= form_label('User Name:','user_name', array('class'=>'font-dark')) ?>
        </div>
        <div class="span-5 append-bottom last">
          <?= form_input('user_name', set_value('user_name'),'class="login-input required"') ?>
        </div>
        <div class="span-7 append-bottom">
          <?= form_label('Password:','password', array('class'=>'font-dark')) ?>
        </div>
        <div class="span-5 append-bottom last">
          <?= form_password('password','','class="login-input required"') ?>
        </div>

        <div class="span-7 append-bottom">
          <a href="<?= site_url('users/forgot') ?>" class="font-blue">Forgot your password?</a>
        </div>

        <div class="span-5 append-bottom last">
          <a class="btn-login action-right right" href="#">Login</a>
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
