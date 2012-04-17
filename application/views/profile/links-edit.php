<form id="links-form" action="<?= site_url('users/processLink') ?>" method="post">
  <div class="container span-15">
      <?= form_input('link_id', empty($linksData)?'':$linksData->id, 'class="hidden"') ?>
      <div class="span-3 bold prepend-top1 last">
        Application Name:
      </div>
      <?= form_input('link_name',empty($linksData)?'':$linksData->link_name,'class="required span-4" maxlength="50"') ?>
  </div>
  <div class="span-15 align-right prepend-top">
    <a href="#" class="action multi-click cancel-links small">Cancel</a>
    <? if(!empty($linksData)): ?>
      <a href="#" class="action multi-click delete-links small">Delete</a>
    <? endif ?>
    <a class="btn-submit-links action multi-click small" href="#">Save</a>
  </div>
</form>
