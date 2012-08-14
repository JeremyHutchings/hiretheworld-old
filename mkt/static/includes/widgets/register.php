<div class="border">
  <h3>Sign Up Today - <em>Free!</em></h3>
  <div class="register-box">
    <form method="post" action="<?= site_url('users/add') ?>" id="register-form">
      <fieldset>
        <ul>
          <li class="fieldrow">
            <input id="user_name" class="register-input jesusbig required" type="text" placeholder="Create a username" maxlength="20" value="" name="user_name">
          </li>
          <li class="fieldrow">
            <input id="email_address" class="register-input jesusbig required email" type="text" placeholder="Enter your email" value="" name="email_address">
          </li>
          <li class="fieldrow">
            <input id="password" class="register-input jesusbig required" type="password" placeholder="Create a password" value="" name="password" autocomplete="off">
          </li>
          <li class="fieldrow">
            <input id="confirm_password" class="register-input jesusbig required" type="password" placeholder="Reenter the password" value="" name="confirm_password" autocomplete="off">
          </li>
        </ul>
      </fieldset>
      <div class="agreement">
        <input id="user_agreement" class="required" type="checkbox" value="0" name="user_agreement">
        <label for="user_agreement">
        I agree to HiretheWorld's User Agreement.
        <br>
        <a target="_blank" href="https://htwdev.s3.amazonaws.com/user_agreement.pdf">Preview User Agreement</a>
        </label>
      </div>
      <a href="#" class="btn-submit action medium" onclick="_gaq.push(['_trackPageview', '/homepage_v'+hv+'/widgets/sign_up/button_click']);">Sign Up Now</a>
      <input type="hidden" value="0" name="confirmed">
    </form>
  </div>
</div>
