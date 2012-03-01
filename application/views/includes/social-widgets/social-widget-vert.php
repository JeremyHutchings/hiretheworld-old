<?
  $fb_ref = $assets['fb_ref'];
  $fb_link = $assets['fb_link'];

  if( empty($fb_ref) )
    $fb_ref = 'unspecified';
  if( empty( $fb_link ) )
    $fb_link = current_url();
?>
<div class="social-sharing-widget span-24 append-bottom">
  <fb:like
    send="false"
    layout="box_count"
    show_faces="false"
    ref="<?= $fb_ref ?>"
    href="<?= $fb_link ?>"
    ></fb:like>
</div>