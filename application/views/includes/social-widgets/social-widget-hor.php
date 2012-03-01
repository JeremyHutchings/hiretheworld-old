<?
  $share_ref = $assets['share_ref'];
  $share_link = $assets['share_link'];

  if( empty($share_ref) )
    $share_ref = 'unspecified';
  if( empty( $share_link ) )
    $share_link = current_url();
?>
<div class="social-sharing-widget">
  <fb:like
    send="false"
    layout="button_count"
    show_faces="false"
    ref="<?= $share_ref ?>"
    href="<?= $share_link ?>"
    ></fb:like>
</div>