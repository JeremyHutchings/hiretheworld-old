<div id="content" class="login-container">
  <div class="container">

    <div class="row">
      <div class="page-header">
        <h1 class="span12">Sign In</h1>
      </div>
    </div>

    <div class="row">
      <div class="span12">
        <div class="well well-white">

          <form id="login-form" action="<?= site_url('users/login/process') ?>" method="post">

            <div class="row">
              <div class="span5 offset3 pagination-centered">
                <a class="btn btn-large btn-fb fb-login" href="<?= site_url('users/fbLogin') ?>"><i class="icon-fb"></i> Connect with Facebook</a>
              </div>
            </div>

            <div class="row">
              <div class="span11 pagination-centered">
                <hr class="hr-or">
                <div class="hr-or">
                  OR
                </div>
              </div>
            </div>

            <div class="row">
              <div class="span5 offset3">
                <?= form_input(array('name'=>'user_name', 'value'=>set_value('user_name'), 'class'=>'span5 required', 'placeholder'=>"Email or Username")) ?>
              </div>
            </div>

            <div class="row">
              <div class="span5 offset3">
                <?= form_password(array('name'=>'password', 'value'=>'', 'class'=>'span5 required', 'placeholder'=>"Password")) ?>
              </div>
            </div>

            <div class="row">
              <div class="span2 offset3">
                <button type="submit" class="btn btn-primary btn-large" id="login-link">Sign In</button>
              </div>
              <div class="span3">
                <a href="<?= site_url('users/forgot') ?>" class="small-font pull-right">Forgot your password?</a>
              </div>
            </div>

            <div class="row">
              <div class="span5 offset3">
                <p class="bold-font well pagination-centered">
                  New to HiretheWorld?
                  &nbsp;
                  <a href="<?= site_url('users/signup') ?>">Sign up for Free!</a>
                </p>
              </div>
              <div class="span3 tips visible-desktop">
                <div class="free-to-signup handwriting arrow-left slanted-up">
                Free to sign up!
                </div>
              </div>
            </div>

            <?= form_submit('submit_button','','class="hidden"') ?>

          </form>

        </div>
      </div>
    </div>

  </div>
</div>
