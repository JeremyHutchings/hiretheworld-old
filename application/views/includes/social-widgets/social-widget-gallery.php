<?
  $share_ref = $assets['share_ref'];
  $share_link = $assets['share_link'];

  if( empty($share_ref) )
    $share_ref = 'unspecified';
  if( empty( $share_link ) )
    $share_link = current_url();
?>
<div class="social-widget pending social-sharing-widget-hor prepend-top-small">
  <span class="data-holder hidden" data-url="<?= $share_link ?>" data-count-tw="horizontal" data-counter-li="right" data-onsuccess-li="linkedInClicks"></span>
  <a href="#" class="action hidden tiny yellow share span-2">Share</a>
  <div class="g-plus-box" style="width: 65px; float: left">
    <g:plusone href="<?= $share_link ?>" size="medium" callback="captureClicks"></g:plusone>
  </div>
  <div class="fb-like-box" style="float:left;">
    <div class="fb-like" data-send="false" data-layout="button_count" data-show-face="false" data-href="<?= $share_link ?>" data-ref="<?= $share_ref ?>"></div>
  </div>
</div>