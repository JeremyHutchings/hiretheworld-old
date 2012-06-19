<form id="signup-form-form" action="<?= site_url('ajax/autoRegister') ?>" method="post" enctype="multipart/form-data">
  <p class="right"><a class="login-link" href="#" style="color: #06C;">Login</a></p>
  <h1>Sign Up for Free</h1>
  <fieldset>
    <ul>
      <li class="fieldrow">
         <a href="<?= site_url('users/fbLogin') ?>" class="fb-login">&nbsp;</a>
      </li>
      <li class="fieldrow">LinkedIn</li>
      <li class="fieldrow">Twitter</li>
    </ul>
  </fieldset>
  <hr />
  <h5 class="hidden" id="signup-error"></h5>
  <fieldset>
    <ul>
      <li class="fieldrow">
        <?= form_input( array(
          'id' => 'email_address',
          'name' => 'email_address',
          'class' => 'required',
          'maxlength' => 60,
          'placeholder' => 'Email Address',
          'type' => 'email'
        ) ) ?>
      </li>
      <li class="fieldrow under">
        <?= form_password( array(
          'id' => 'password',
          'name' => 'password',
          'class' => 'required',
          'maxlength' => 60,
          'placeholder' => 'Password'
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