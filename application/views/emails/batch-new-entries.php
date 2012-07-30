<h3>New Entries Received!</h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
Your design contest "<?= $contest->_html->name ?>" has received <? if($count > 1): ?> <?= $count ?> new entries <? else: ?> a new entry <? endif ?>. Be sure to visit your design contest to provide feedback to your designers to help guide them toward a wonderful result!
</p>
