<p>
Hi, <?= $assignment->owner()->displayName(true, false) ?>
<p>
<p>
You have been auto billed for <?= $bill_time->string ?> of work by <?= $assignment->provider()->displayName(true, false) ?>.
You have <?= Operation::$_REVIEW_PERIOD_LENGTH ?> days to review and dispute this bill.
</p>
<p>
Thanks!
</p>