<? if (empty($user->about)): ?>
  <? if ($owns): ?>
    Tell us who you are in 100 characters or less
  <? else: ?>
  <? endif ?>
<? else: ?>
  <div class="span-11" id="about">
    <?= nl2br($user->_html->about) ?>
  </div>
<? endif ?>
