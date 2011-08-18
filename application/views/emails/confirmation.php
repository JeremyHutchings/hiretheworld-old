<h3>Email Confirmation</h3>
<p>Hello <?= $user->_html->first_name ?>,</p>
<? if ( !$changing ): ?>
  <p>
    Thank you for signing up with <a href="<?= site_url() ?>">HiretheWorld</a>. To activate your account, please click the following link:<br />
    <a href="<?= site_url('users/activate/'.md5($user->user_name).'.'.$user->id) ?>">
      <?= site_url('users/activate/'.md5($user->user_name).'.'.$user->id) ?>
    </a>
  </p>
<? else: ?>
  <p>
    <?= $user->user_name ?> has requested to change their email address to <?= $user->email_address ?>.
    If you recognize this activity and would like to complete the process, click the link below:
    <br />
    <a href="<?= site_url('users/confirm-email/'.$url) ?>">
      <?= site_url('users/confirm-email/'.$url) ?>
    </a>
  </p>
  <p>
    If you don't approve of this request, no further action is required.
  </p>
<? endif ?>