<?
  $share_ref = $assets['share_ref'];
  $sahre_link = $assets['share_link'];

  if( empty($share_ref) )
    $share_ref = 'unspecified';
  if( empty( $share_link ) )
    $share_link = current_url();
?>
<div class="social-sharing-widget-vert left prepend-top" style="clear:left">
  <div class="g-plus-box" style="float:left; width: 60px; margin-right: 5px;">
    <g:plusone size="medium" href="<?= $share_link ?>"></g:plusone>
  </div>
  <div class="tweet-box" style="float:left; width: 77px; margin-right: 5px;">
    <a href="https://twitter.com/share" class="twitter-share-button" data-count="horizontal">Tweet</a>
  </div>
  <div class="linkedin-share-box" style="float:left; margin-right: 5px;">
    <script type="IN/Share" data-counter="right" data-url="<?= $share_link ?>"></script>
  </div>
  <div class="fb-like-box" style="float:left; margin-right: 5px;">
    <fb:like
      send="false"
      layout="button_count"
      show_faces="false"
      ref="<?= $share_ref ?>"
      href="<?= $share_link ?>"
      >
    </fb:like>
  </div>
</div>