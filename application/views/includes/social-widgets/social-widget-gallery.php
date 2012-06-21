<?
  $share_ref = $assets['share_ref'];
  $share_link = $assets['share_link'];

  if( empty($share_ref) )
    $share_ref = 'unspecified';
  if( empty( $share_link ) )
    $share_link = current_page();
?>
<div class="social-widget pending social-sharing-widget-gal prepend-top-small">
  <span class="data-holder hidden" data-url="<?= $share_link ?>" data-count-tw="horizontal" data-counter-li="right" data-onsuccess-li="linkedInClicks"></span>
  <a href="#" class="share share-icon-ie small">Share</a>
  <div class="g-plus-box">
    <div class="g-plusone" data-size="medium" data-href="<?= $share_link ?>" data-callback="googleClicks"></div>
  </div>
  <div class="fb-like-box">
    <div class="fb-like" data-send="false" data-layout="button_count" data-show-face="false" data-href="<?= $share_link ?>" data-ref="<?= $share_ref ?>"></div>
  </div>
</div>