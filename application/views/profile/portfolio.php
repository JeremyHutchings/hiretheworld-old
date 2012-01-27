<?
  $thumbBucket = $portfolioObj::$_FILE_THUMB_BUCKET;
  $container = $this->config->item('container_bucket');
?>

<div class = "span-16 last portfolio" id = "section-container">
  <? if($edit): ?>
    <div class="align-right span-15">
      <a href ="#" class="portfolio-upload action small last append-bottom hidden" id = "add-info">Upload Items</a>
    </div>
  <? endif ?>
  <div class = "span-16" id="sub-section">
    <?= form_hidden('section_name', 'portfolio') ?>
    <? if( $edit ): ?><div class = "span-15 highlight hidden" id = "body-add"></div><? endif ?>

    <div class = "span-16" id = "portfolio-item-container">
    <? if(empty($portfolio)): ?>

    <? else: ?>
      <? foreach ($portfolio as $cur): $cur = $portfolioObj->load($cur); ?>
        <div class = "center align-center portfolio-box" id = "body">
          <?= form_hidden('field_id', $cur->id) ?>
          <? $thumbnail = get_link($container, $thumbBucket.'/'.$cur->id.'.png');
          ?>
          <?= form_hidden('link', $cur->file()->exists()?$cur->file()->link():'') ?>
          <a href="#" class = "portfolio-detail">
            <div class = "align-center portfolioFrame">
              <img src = "<?=$thumbnail?>" />
            </div>
          </a>
          <? if( $edit ): ?>
            <a href = "#" class = "action small edit-portfolio">Edit</a>
            <a href = "#" class = "action small delete-portfolio">Delete</a>
          <? endif ?>
        </div>
        <? if( $edit ): ?><div class = "span-15 highlight hidden" id = "body-edit"></div><? endif ?>
      <? endforeach ?>
    <? endif ?>

      <div id="add-message" <?= !empty($portfolio) ? 'class="hidden"' : '' ?>><?= $this->load->view('profile/portfolio-message'); ?></div>
    </div>
  </div>
</div>

<div class = "span-16 hidden" id = "portfolio-detail">
</div>

<div id="overlay" class="overlay" style="background: black; opacity: 0.5; height: 100%; width: 100%; position: fixed; display: none; left: 0px; top: 0px; z-index: 2000; "></div>