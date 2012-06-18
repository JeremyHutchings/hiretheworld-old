<form id="job-form" action="<?= site_url('freelance/jobs/save') ?>" method="post" enctype="multipart/form-data">
  <h1>Login or Sign Up for Free</h1>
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
  <fieldset>
    <ul>
      <li class="fieldrow">
        <?= form_input( array(
          'id' => 'email_address',
          'name' => 'email_address',
          'class' => 'required jesusbig',
          'maxlength' => 60,
          'placeholder' => 'Email Address',
          'type' => 'email'
        ) ) ?>
      </li>
      <li class="fieldrow">
        <?= form_password( array(
          'id' => 'password',
          'name' => 'password',
          'class' => 'required jesusbig',
          'maxlength' => 60,
          'placeholder' => 'Password'
        ) ) ?>
      </li>
    </ul>
  </fieldset>
</form>