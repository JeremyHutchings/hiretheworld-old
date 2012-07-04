<form action="<?= site_url('users/processLogin/true/true') ?>" method="post" id="login-form-form" enctype="multipart/form-data">
  <p class="right"><a class="signup-link action silver small last" href="#" style="color: #06C;">Signup</a></p>
  <h1>Login</h1>
  <hr />
  <h5 class="hidden" id="login-error">Invalid Username or Password</h5>
  <fieldset>
    <ul>
      <li class="fieldrow">
        <hr class="spacer placeholder-labels hidden"/>
        <label for="user_name", class="placeholder-labels hidden">Username:</label>
        <br class="placeholder-labels hidden"/>
        <?= form_input( array(
          'id' => 'user_name',
          'name' => 'user_name',
          'class' => 'required',
          'maxlength' => 60,
          'placeholder' => 'Username'
        ) ) ?>
      </li>
      <li class="fieldrow under">
        <hr class="spacer placeholder-labels hidden"/>
        <label for="password", class="placeholder-labels hidden">Password:</label>
        <br class="placeholder-labels hidden"/>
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
      'id' => 'log-in-button',
      'name' => 'log-in-button',
      'class' => 'action-right right',
      'value' => 'Login'
    ) ) ?>
</form>