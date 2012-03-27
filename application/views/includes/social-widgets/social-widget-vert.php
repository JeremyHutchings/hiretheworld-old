<?
  $share_ref = $assets['share_ref'];
  $share_link = $assets['share_link'];

  if( empty($share_ref) )
    $share_ref = 'unspecified';
  if( empty( $share_link ) )
    $share_link = current_url();
?>
<div class="social-widget pending social-sharing-widget-vert span-24 append-bottom">
  <span class="data-holder hidden" data-url="<?= $share_link ?>" data-count-tw="vertical" data-text-tw="<?= $og_title ?>" data-counter-li="top" data-onsuccess-li="linkedInClicks"></span>
  <a href="#" class="action hidden tiny yellow share span-2">Share</a>
  <div class="fb-like-box" style="margin-right: 5px; float:left">
    <div class="fb-like" data-send="false" data-layout="box_count" data-show-face="false" data-href="<?= $share_link ?>" data-ref="<?= $share_ref ?>"></div>
  </div>
  <div class="g-plus-box" style="margin-right: 10px; float:left; margin-top: 2px">
    <g:plusone size="tall" href="<?= $share_link ?>" callback="captureClicks"></g:plusone>
  </div>
  <div class="linkedin-share-box" style="margin-right: 10px; float:left">
  </div>
  <div class="tweet-box" style="margin-right: 10px; float:left">
  </div>
</div>