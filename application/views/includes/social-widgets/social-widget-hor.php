<?
  $share_ref = $assets['share_ref'];
  $share_link = $assets['share_link'];

  if( empty($share_ref) )
    $share_ref = 'unspecified';
  if( empty( $share_link ) )
    $share_link = current_url();
?>
<div class="social-sharing-widget-hor prepend-top-small right">
  <div class="g-plus-box" style="float:right; width: 58px">
    <g:plusone href="<?= $share_link ?>" size="medium"></g:plusone>
  </div>
  <div class="fb-like-box" style="float:right;overflow:hidden">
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