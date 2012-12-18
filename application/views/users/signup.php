<div id="content" class="registration-container">
  <div class="container">

    <div class="row">
      <div class="page-header">
        <h1 class="span12">Sign Up</h1>
      </div>
    </div>

    <div class="row">
      <div class="span12">
        <div class="well well-white">

          <form id="register-form" action="<?= site_url('users/add') ?>" method="post">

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
                <?= form_input(array('name'=>'first_name', 'value'=>set_value('user_name', $first_name), 'class'=>'span5 register-input required', 'id'=>'first_name', 'maxlength'=>20, 'placeholder'=>"First Name")) ?>
              </div>
            </div>

            <div class="row">
              <div class="span5 offset3">
                <?= form_input(array('name'=>'last_name', 'value'=>set_value('user_name', $last_name), 'class'=>'span5 register-input required', 'id'=>'last_name', 'maxlength'=>20, 'placeholder'=>"Last Name")) ?>
              </div>
            </div>

            <div class="row">
              <div class="span5 offset3">
                <?= form_input(array('name'=>'email_address', 'value'=>set_value('email_address', $email_address), 'class'=>'span5 register-input required email', 'id'=>'email_address', 'placeholder'=>"Email Address")) ?>
              </div>
            </div>

            <div class="row">
              <div class="span5 offset3">
                <?= form_input(array('name'=>'user_name', 'value'=>set_value('user_name',$user_name), 'class'=>'span5 register-input', 'id'=>'user_name', 'maxlength'=>20, 'placeholder'=>"User Name")) ?>
              </div>
            </div>

            <div class="row">
              <div class="span5 offset3">
                <?= form_password(array('name'=>'password', 'value'=>'', 'class'=>'span5 register-input required', 'id'=>'password', 'placeholder'=>"Password")) ?>
              </div>
            </div>

            <? if ($this->session->userdata('hire_id')): ?>
              <?= form_hidden('user_type_id', 1) ?>
            <? else: ?>
              <div class="row">
                <div class="span5 offset3">
                  <div class="row">
                    <div class="span5">
                      <?= form_label(form_radio(array('name'=>'user_type_id', 'id'=>'user_type_id_1', 'value'=>'1', 'checked'=>true)) . 'I need something designed', 'user_type_id_1') ?>
                    </div>
                  </div>
                  <div class="row">
                    <div class="span5">
                      <?= form_label(form_radio(array('name'=>'user_type_id', 'id'=>'user_type_id_2', 'value'=>'2', 'checked'=>false)) . 'I am a designer', 'user_type_id_2') ?>
                    </div>
                  </div>
                </div>
              </div>
            <? endif ?>

            <div class="row">
              <div class="span3 tips visible-desktop">
                <div class="span2 pull-right free-to-signup handwriting arrow-right-down slanted-down">
                Free to sign up!
                </div>
              </div>
              <div class="span5">
                <button type="button" class="btn btn-submit btn-primary btn-large" id="signup-form-button">Create Account</button>
              </div>
            </div>

            <div class="row">
              <div class="span5 offset3">
                <p class="bold-font well pagination-centered">
                  Already have an account?
                  &nbsp;
                  <a href="<?= site_url('users/login') ?>">Log In Now</a>
                </p>
              </div>
            </div>

          </form>

        </div>
      </div>
    </div>

  </div>
</div>
