<?
  $share_ref = $assets['share_ref'];
  $sahre_link = $assets['share_link'];

  if( empty($share_ref) )
    $share_ref = 'unspecified';
  if( empty( $share_link ) )
    $share_link = current_url();
?>
<div class="social-sharing-widget-vert span-24 append-bottom">
  <div class="fb-like-box" style="margin-right: 5px; float:left">
    <fb:like
      send="false"
      layout="button_count"
      show_faces="false"
      ref="<?= $share_ref ?>"
      href="<?= $share_link ?>"
      >
    </fb:like>
  </div>
  <div class="g-plus-box" style="margin-right: 10px; float:left; margin-top: 2px">
    <g:plusone size="medium" href="<?= $share_link ?>"></g:plusone>
  </div>
  <div class="linkedin-share-box" style="margin-right: 10px; float:left">
    <script type="IN/Share" data-counter="right" data-url="<?= $share_link ?>"></script>
  </div>
  <div class="tweet-box" style="margin-right: 10px; float:left">
    <a href="https://twitter.com/share" class="twitter-share-button" data-count="horizontal">Tweet</a>
  </div>
</div>