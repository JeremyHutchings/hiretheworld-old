<div class="white-background span-24 last">
<h2>Success!</h2>

<p>Thank you for your payment. Your project is now open to our designers.</p>

<? if ($info): ?>
<p>You can print this page for your reference:</p>
<p><code>
	Order Total : $<?= $info['mc_gross'] ?> <?= $info['mc_currency'] ?>
	<br />
	Paid to : <?= isset($info['business'])? $info['business'] : ''?>
	<br />
	Paypal Reference #: <?= $info['txn_id'] ?>
	<br />
	Designtourney Reference #: <?= $info['item_number'] ?>
</code></p>
<? endif ?>
</div>