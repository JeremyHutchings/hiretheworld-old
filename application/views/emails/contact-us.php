<p><?= $message ?><p>
<br />
<p> --- <p>
<hr />
<p>Contact Information<br />
  Name: <?= $name ?><br />
  <? if( isset( $user_name ) and !empty($user_name) ): ?>
    Username: <?= $user_name ?><br />
  <? endif ?>
  Email: <?= $email ?><br />
  Phone: <?= (empty($phone)) ? 'not provided' : $phone ?>
</p>