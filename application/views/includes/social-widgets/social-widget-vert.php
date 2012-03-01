<?
  $share_ref = $assets['share_ref'];
  $sahre_link = $assets['share_link'];

  if( empty($share_ref) )
    $share_ref = 'unspecified';
  if( empty( $share_link ) )
    $share_link = current_url();
?>
<div class="social-sharing-widget span-24 append-bottom">
  <fb:like
    send="false"
    layout="box_count"
    show_faces="false"
    ref="<?= $share_ref ?>"
    href="<?= $share_link ?>"
    ></fb:like>
  <g:plusone size="tall" href="<?= $share_link ?>"></g:plusone>
  <script type="IN/Share" data-counter="top" data-url="<?= $share_link ?>"></script>
  <a href="https://twitter.com/share" class="twitter-share-button" data-count="vertical">Tweet</a>
</div>