<? if(!empty($user->about)): ?>
  <div class="span-16" id = "body">
    <? if($edit): ?>
      <a href="#" class="icon icon-profile-edit right" id = "edit-info">Edit</a>
    <? endif ?>
    <?= nl2br($user->_html->about) ?>
  </div>
  <? if($bodyedit): ?><div class="left highlight hidden" id="body-edit"></div><? endif ?>
<? endif ?>