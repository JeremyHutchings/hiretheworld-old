<h3>HiretheWorld Account Information and Email Activation</h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Hello <?= ($user->first_name) ? $user->_html->first_name : $user->_html->user_name ?>,</p>
<p>
  Thank you for signing up with <a href="<?= site_url() ?>">HiretheWorld</a>.
</p>
<p>
  We have created an account for you with the following credentials:<br />
  <strong>Username: </strong> <?= $user_name ?><br />
  <strong>Password: </strong> <?= $temp_password ?>
</p>
<p>
  You can change your password at anytime, by <a href="<?= email_url('settings/password', false, $email_address) ?>">clicking here</a>:<br />
  <a href="<?= email_url('settings/password', false, $email_address) ?>"><?= site_url('settings/password') ?></a>
</p>
<p>
  To activate your account, please click the following link:<br />
  <a href="<?= email_url('users/activate/'.md5($user->user_name).'.'.$user->id, false, $email_address) ?>">
    <?= site_url('users/activate/'.md5($user->user_name).'.'.$user->id) ?>
  </a>
</p>
