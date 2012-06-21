<form id="signup-form-form" action="<?= site_url('ajax/autoRegister') ?>" method="post" enctype="multipart/form-data">
  <p class="right"><a class="login-link action silver small last" href="#" style="color: #06C;">Login</a></p>
  <h1>Sign Up for Free</h1>
  <hr />
  <fieldset id="new-user-external">
    <div class="new-user-title-import span-6 last">Import from:</div>
    <ul>
      <li class="fieldrow">
         <a href="<?= site_url('users/fbLogin') ?>" class="fb-login">&nbsp;</a>
      </li>
      <li class="fieldrow inactive">LinkedIn</li>
      <li class="fieldrow inactive">Twitter</li>
    </ul>
  </fieldset>
  <h5 class="hidden" id="signup-error"></h5>
  <fieldset id="new-user-form">
    <img class="htw-logo" src="/application/images/htw-avatar-small.png" alt="HiretheWorld.com" /><div class="new-user-title-htw span-6 last">Create a new HiretheWorld account</div>
    <ul>
      <li class="fieldrow">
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
        <?= form_password( array(
          'id' => 'password',
          'name' => 'password',
          'class' => 'required user-pass',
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