<?
  $share_ref = $assets['share_ref'];
  $share_link = $assets['share_link'];

  if( empty($share_ref) )
    $share_ref = 'unspecified';
  if( empty( $share_link ) )
    $share_link = current_page();

  if( empty( $og_title) )
    $og_title = '';
  if( !isset( $incentives_class ) )
    $incentives_class = 'span-24';
  if( empty($object_type) )
    $object_type = '';
  if( !isset($box_span) )
    $box_span = 'span-24';
?>
<div class="<?= $box_span ?> append-bottom">
  <div class="social-widget pending social-sharing-widget-vert <?= $incentives_class ?>">
    <? if( !empty($incentives_html) ): ?>
      <div class="incentives-msg">
        <?= $incentives_html ?>
        <? if( !empty($incentives_fallr_content) ): ?>
          <div class="hidden fallr-incentives-content">
            <?= $incentives_fallr_content ?>
          </div>
        <? endif ?>
      </div>
    <? endif ?>
    <span class="data-holder hidden" data-url="<?= $share_link ?>" data-count-tw="vertical" data-text-tw="<?= $og_title ?>" data-counter-li="top" data-onsuccess-li="linkedInClicks"></span>
    <a href="#" class="share share-icon-ie large">Share</a>
    <div class="fb-like-box">
      <div class="fb-like" data-send="false" data-layout="box_count" data-show-face="false" data-href="<?= $share_link ?>" data-ref="<?= $share_ref ?>"></div>
    </div>
    <div class="g-plus-box">
      <div class="g-plusone" data-size="tall" data-href="<?= $share_link ?>" data-callback="googleClicks"></div>
    </div>
    <div class="linkedin-share-box">
    </div>
    <div class="tweet-box">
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