<?
  $thumbBucket = portfolio::$_FILE_THUMB_BUCKET;
  $container = $this->config->item('container_bucket');
?>
<div class = "center align-center portfolio-box" id = "body">
  <?= form_hidden('field_id', $portfolio->id) ?>
  <? $thumbnail = get_link($container, $thumbBucket.'/'.$portfolio->id.'.png'); ?>
  <?= form_hidden('link', $portfolio->file()->exists() ? $portfolio->file()->link() : '') ?>
  <a href="#" class = "portfolio-detail">
    <div class = "align-center portfolioFrame">
      <div class = "portfolio-cell">
        <img src = "<?=$thumbnail?>" />
      </div>
    </div>
  </a>
  <? if($edit): ?>
    <a href = "#" class = "action small edit-portfolio">Edit</a>
    <a href = "#" class = "action small delete-portfolio-item">Delete</a>
  <? endif ?>
</div>
<? if( $edit ): ?><div class = "span-16 highlight hidden" id = "body-edit"></div><? endif ?>
