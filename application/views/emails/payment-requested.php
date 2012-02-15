<h3>Escrow Requested</h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>Your contractor has completed his/her work and has requested you release funds from "<a href="<?= site_url('freelance/assignments/view/' . $assignment->id, true) ?>"><?= $assignment->application()->provider_title ?></a>". If this request is appropriate please deposit the amount requested by clicking <a href="<?= site_url('freelance/assignments/makePayment/' . $assignment->id, true) ?>">here</a>. If you feel this request is unnecessary or inaccurate, please contact your contractor to clarify the situation by clicking <a href="<?= site_url('freelance/assignments/discussion/' . $assignment->id, true) ?>">here</a>.</p>
