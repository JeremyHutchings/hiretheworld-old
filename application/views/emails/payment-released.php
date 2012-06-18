<? $min_ammount = 10; ?>
<h3>Funds Released</h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Hello <?= $user->_html->first_name ?>,</p>
<p><?= $assignment->client()->_html->displayName(true, false) ?> has made a payment for "<a href="<?= email_url($email_address, 'freelance/assignments/view/' . $assignment->id, true) ?>"><?= $assignment->application()->provider_title ?></a>".</p>
<? if( $amount < $min_ammount): ?>
  <p>The funds will be avaliable to you within 24 hours.</p>
<? endif ?>
