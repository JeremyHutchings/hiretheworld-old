<h3>Escrow Funded</h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>Your employer has deposited the funds you requested into escrow for "<a href="<?= email_url($email_address, 'freelance/assignments/view/' . $assignment->id, true) ?>"><?= $assignment->application()->provider_title ?></a>".</p>
