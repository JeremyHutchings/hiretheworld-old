<h3>Password Reset</h3>
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  We have reset your password. Your new password is <?= $user->_password ?>
</p>
<p>Your username is <?= $user->_html->user_name ?></p>
<p>After you log in, you can change your password by going to your <a href="<?= site_url('profile/'.$user->_html->user_name) ?>">profile</a>.</p>
