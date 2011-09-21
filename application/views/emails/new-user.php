<h3>HiretheWorld Account Information and Email Activation</h3>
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
  You can change your password at anytime, by <a href="<?= site_url('users/changePassword') ?>">clicking here</a>:<br />
  <a href="<?= site_url('users/changePassword') ?>"><?= site_url('users/changePassword') ?></a>
</p>
<p>
  To activate your account, please click the following link:<br />
  <a href="<?= site_url('users/activate/'.md5($user->user_name).'.'.$user->id) ?>">
    <?= site_url('users/activate/'.md5($user->user_name).'.'.$user->id) ?>
  </a>
</p>
