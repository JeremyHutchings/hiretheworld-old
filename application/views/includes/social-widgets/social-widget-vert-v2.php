<?
  $share_ref = $assets['share_ref'];
  $share_link = $assets['share_link'];

  if( empty($share_ref) )
    $share_ref = 'unspecified';
  if( empty( $share_link ) )
    $share_link = current_page();

  if( empty( $og_title) )
    $og_title = '';
  if( empty($object_type) )
    $object_type = '';
?>
<div class="row">
  <div class="span">
    <div class="social-widget non-pending social-sharing-widget-vert">
      <span class="data-holder hidden" data-url="<?= $share_link ?>" data-count-tw="vertical" data-text-tw="<?= $og_title ?>" data-counter-li="top" data-onsuccess-li="linkedInClicks"></span>
      <div class="row">
        <div class="fb-like-box span">
          <div class="fb-like" data-send="false" data-layout="box_count" data-show-face="false" data-href="<?= $share_link ?>" data-ref="<?= $share_ref ?>"></div>
        </div>
        <div class="g-plus-box span">
          <div class="g-plusone" data-size="tall" data-href="<?= $share_link ?>" data-callback="googleClicks"></div>
        </div>
        <div class="linkedin-share-box span">
        </div>
        <div class="tweet-box span">
        </div>
      </div>
    </div>
    <?= form_hidden('share_ref', $share_ref) ?>
    <?= form_hidden('share_link', $share_link) ?>
    <?= form_hidden('og_title', $og_title) ?>
    <? if( !empty($object_type) && !empty($object_id) ): ?>
      <?= form_hidden('objectType', $object_type) ?>
      <?= form_hidden('objectId', $object_id) ?>
    <? endif ?>
  </div>
</div>