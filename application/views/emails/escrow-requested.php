<h3>Escrow Requested</h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Hello <?= $user->_html->first_name ?>,</p>
<p><?= $requester->_html->displayName(true, true) ?> has requested you deposit funds into escrow for "<a href="<?= email_url($email_address, 'freelance/assignments/view/' . $assignment->id, true) ?>"><?= $assignment->application()->provider_title ?></a>". To review this request, please click <a href="<?= email_url($email_address, 'freelance/assignments/payments/' . $assignment->id, true) ?>">here</a>.</p>
