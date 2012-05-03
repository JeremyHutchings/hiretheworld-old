<h3><?= $subject ?></h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>User <?= $uname ?>'s payment verification has failed for the following payment method:</p>
<p>Card ending in <?= $cending ?>.
<p>They have: <?= $tries_left ?> of 3 tries left.</p>
<p><?= $locked?></p>
<hr />
