<?
  $share_ref = $assets['share_ref'];
  $share_link = $assets['share_link'];

  if( empty($share_ref) )
    $share_ref = 'unspecified';
  if( empty( $share_link ) )
    $share_link = current_url();
?>
<div class="social-sharing-widget-vert left prepend-top" style="clear:left">
  <div class="g-plus-box" style="float:left; width: 60px; margin-right: 5px;">
    <g:plusone size="medium" href="<?= $share_link ?>" callback="function(param){ captureClicks(param, 'gp'); }"></g:plusone>
  </div>
  <div class="tweet-box" style="float:left; width: 77px; margin-right: 5px;">
    <a href="https://twitter.com/share" class="twitter-share-button" data-count="horizontal">Tweet</a>
  </div>
  <div class="linkedin-share-box" style="float:left; margin-right: 5px;">
    <script type="IN/Share" data-counter="right" data-url="<?= $share_link ?>" data-onsuccess="linkedInClicks"></script>
  </div>
  <div class="fb-like-box" style="float:left; margin-right: 5px;">
    <div class="fb-like" data-send="false" data-layout="button_count" data-show-face="false" data-href="<?= $share_link ?>" data-ref="<?= $share_ref ?>"></div>
  </div>
</div>