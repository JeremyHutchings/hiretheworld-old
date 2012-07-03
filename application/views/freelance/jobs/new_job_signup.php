<form id="signup-form-form" action="<?= site_url('ajax/autoRegister') ?>" method="post" enctype="multipart/form-data">
  <p class="right"><a class="login-link action silver small last" href="#" style="color: #06C;">Login</a></p>
  <h1><img class="htw-logo" src="/application/images/htw-avatar-small.png" alt="HiretheWorld.com" />Sign Up for Free</h1>
  <hr />
  <fieldset>
      <legend class="freelance-application-fallr-text">
        Save time by logging in or signing up with Facebook:
      </legend>
    <ul>
      <li class="fieldrow">
         <a href="<?= site_url('users/fbLogin') ?>" class="fb-login">&nbsp;</a>
      </li>
    </ul>
  </fieldset>
  <h5 class="hidden" id="signup-error"></h5>
  <hr />
  <fieldset>
    <legend>or, sign up manually:</legend>
    <ul>
      <li class="fieldrow">
        <label for="email_address", class="placeholder-labels hidden">Email:</label>
        <hr class="spacer placeholder-labels hidden"/>
        <?= form_input( array(
          'id' => 'email_address',
          'name' => 'email_address',
          'class' => 'required user-email',
          'maxlength' => 60,
          'placeholder' => 'Email Address',
          'type' => 'email'
        ) ) ?>
      </li>
      <li class="fieldrow under">
        <hr class="spacer placeholder-labels hidden"/>
        <label for="signup-pass", class="placeholder-labels hidden">Password:</label>
        <br class="placeholder-labels hidden"/>
        <?= form_password( array(
          'id' => 'signup-pass',
          'name' => 'password',
          'class' => 'required user-pass',
          'maxlength' => 60,
          'placeholder' => 'Password'
        ) ) ?>
      </li>
      <li class="fieldrow under">
      <hr class="spacer placeholder-labels hidden"/>
      <label for="confirm_password", class="placeholder-labels hidden">Confirm Password:</label>
      <br class="placeholder-labels hidden"/>
       <?= form_password( array(
        'id'=>'confirm_password', 
        'name'=>'confirm_password', 
        'class'=>'required pass-confirm', 
        'maxlength' => 60,
        'placeholder'=>"Confirm Password"
      ) ) ?>
      </li>
    </ul>
  </fieldset>
    <?= form_submit( array(
      'id' => 'sign-up-button',
      'name' => 'sign-up-button',
      'class' => 'action-right right',
      'value' => 'Sign Up'
    ) ) ?>
</form>