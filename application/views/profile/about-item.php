<? if(!empty($user->about) or $owns): ?>
  <div class="span-16" id="about">
    <?= nl2br($user->_html->about) ?>
  </div>
  <? if($bodyedit): ?><div class="left highlight hidden" id="body-edit"></div><? endif ?>
<? endif ?>
