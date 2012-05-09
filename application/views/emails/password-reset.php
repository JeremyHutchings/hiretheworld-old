<h3>Password Reset</h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  We have reset your password. Your new password is <?= $user->_password ?>
</p>
<p>Your username is <?= $user->_html->user_name ?></p>
<p>After you log in, you can change your password by going to the <a href="<?= email_url('settings', false, $email_address) ?>">settings page</a> in your account.</p>
