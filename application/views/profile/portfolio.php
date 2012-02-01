<?
  $thumbBucket = $portfolioObj::$_FILE_THUMB_BUCKET;
  $container = $this->config->item('container_bucket');
?>

<div class = "span-16 last portfolio" id = "section-container">
  <? if($edit): ?>
    <div class="align-right span-16">
      <a href ="#" class="portfolio-upload action small last append-bottom hidden" id = "add-info">Upload Items</a>
    </div>
  <? endif ?>
  <div class = "span-16 last" id="sub-section">
    <?= form_hidden('section_name', 'portfolio') ?>
    <? if( $edit ): ?><div class = "span-15 highlight hidden" id = "body-add"></div><? endif ?>

    <? if(!empty($portfolio)): ?>
      <? foreach ($portfolio as $cur): $cur = $portfolioObj->load($cur); ?>
        <?= $this->load->view('profile/portfolio-item', array('portfolio' => $cur, 'edit' => $edit)) ?>
      <? endforeach ?>
    <? endif ?>
  <div id="add-message" <?= !empty($portfolio) ? 'class="hidden"' : '' ?>><?= $this->load->view('profile/portfolio-message'); ?></div>
  </div>
</div>

<div class = "span-16 hidden" id = "portfolio-detail">
</div>

<div id="overlay" class="overlay"></div>