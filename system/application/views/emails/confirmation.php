<h3>Email Confirmation</h3>
<p>Hello <?= $user->first_name ?>,</p>
<p>
  Thank you for signing up with <a href="<?= site_url() ?>">HiretheWorld</a>. To activate your account, please click the following link:<br />
  <a href="<?= site_url('users/activate/'.md5($user->user_name).'.'.$user->id) ?>">
    <?= site_url('users/activate/'.md5($user->user_name).'.'.$user->id) ?>
  </a>
</p>
