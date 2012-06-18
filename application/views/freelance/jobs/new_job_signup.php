<h1>Sign Up for Free</h1>
<form action="">
  <fieldset>
    <ul>
      <li class="fieldrow">Facecbook</li>
      <li class="fieldrow">LinkedIn</li>
      <li class="fieldrow">Twitter</li>
    </ul>
  </fieldset>
  <hr />
  <fieldset>
    <ul>
      <li class="fieldrow">
        <?= form_input( array(
          'id' => 'email_address',
          'name' => 'email_address',
          'class' => 'required',
          'maxlength' => 60,
          'placeholder' => 'Email Address'
        ) ) ?>
      </li>
      <li class="fieldrow">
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
</form>