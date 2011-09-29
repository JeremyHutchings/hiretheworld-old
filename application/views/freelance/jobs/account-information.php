<div class="span-24 box container">
  <div class="boxContent">

    <div class="span-22">
      <div class="span-22 append-bottom">
        <h2>Last Step!</h2>
      </div>

      <p>It looks like this is your first time visiting HiretheWorld, so we'll need a few pieces of information before we post your job.</p>
      <p>Already have a HiretheWorld account? <a href="<?= site_url('/users/login') ?>">Login here.</a></p>
      <p>Check out our <a href="#">Privacy Policy</a>.</p>

      <div class="span-12 append-bottom">
        <?= form_label('First Name', 'first_name') // TODO jquery to add asterisk if field is required ?>
        <?= form_input('first_name', '', 'class="required"') ?>
      </div>

      <div class="span-12 append-bottom">
        <?= form_label('Last Name', 'last_name') ?>
        <?= form_input('last_name', '', '') ?>
      </div>

      <div class="span-12 append-bottom">
        <?= form_label('Email', 'email') ?>
        <?= form_input('email', '', 'class="required"') ?>
      </div>

      <div class="span-12 append-bottom">
        <?= form_label('Username', 'username') ?>
        <?= form_input('username', '', 'class="required"') ?>
      </div>

      <div class="span-12 append-bottom">
        <?= form_label('Password', 'password') ?>
        <?= form_input('password', '', 'class="required"') ?>
      </div>

      <div class="span-12 append-bottom">
        <?= form_label('Retype Password', 'confirm_password') ?>
        <?= form_input('confirm_password', '', 'class="required"') ?>
      </div>

      <div class="span-15 append-bottom">
        <?= form_label('Phone Number', 'country_code') ?></th>
        <?= form_input('country_code', '', 'class="country-code required digits"') ?>
        <?= form_input('area_code', '', 'class="area-code required digits"') ?>
        <?= form_input('number', '', 'class="local-number required digits"') ?>
        <?= form_hidden('phone_number', '') ?>
        <div class="country-code hint">(Country Code)</div>
        <div class="area-code hint">(Area Code)</div>
        <div class="local-number hint">(Dialing Number)</div>
        <p class="hint clear">We will only contact you when needed to make sure your job is successful.</p>
      </div>
    </div>

    <p>By clicking Post My Job, you agree to the HiretheWorld <a href="#">terms of service</a>.</p>

    <div class="span-24 align-left prepend-top append-bottom">
      <a href="#" class="action save silver cancel">Back</a>
      <a href="#" id="from-create-brief" class="action confirm">Post my Job!</a>
    </div>


  </div>
</div>
