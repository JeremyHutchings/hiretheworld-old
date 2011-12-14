<div class = "span-23 last portfolio" id = "section-container">
  <div class = "span-5 last">
    &nbsp
    <!-- <a href="#" class = "span-2">View Sets</a>
    <a href="#" class = "span-2">View All</a> -->
  </div>
  <? if($edit): ?>
    <div class="align-right span-18">
      <!-- <span class="icon-lock span-2 last">Privacy</span> -->
      <a href ="#" class="action small last append-bottom" id = "add-info">Upload Items</a>
    </div>
  <? endif ?>


  <div class = "span-23" id="sub-section">
    <?= form_hidden('section_name', 'portfolio') ?>
    <? if( $edit ): ?>
      <div class = "span-23 highlight hidden" id = "body-add">
      </div>
    <? endif ?>
    <?
      $bucket = $portfolioObj::$_FILE_BUCKET;
      $thumbBucket = $portfolioObj::$_FILE_THUMB_BUCKET;
      $container = $this->config->item('container_bucket');
    ?>
    <div class = "span-23" id = "portfolio-item-container">
      <? foreach ($portfolio as $cur): $cur = $portfolioObj->load($cur); ?>
        <div class = "center" id = "portfolio-box">
          <? $thumbnail = get_link($container, $thumbBucket.'/'.$cur->id.'.png');
          ?>
          <?= form_hidden('link', $cur->file()->exists()?$cur->file()->link():'') ?>
          <div class = "align-center portfolioFrame">
            <a href="#" class = "portfolio-detail" id="<?= $cur->id ?>">
              <img src = "<?=$thumbnail?>" />
            </a>
          </div>
        </div>
        <? if( $edit ): ?>
          <div class = "span-23 highlight hidden" id = "body-edit">
          </div>
        <? endif ?>
      <? endforeach ?>
      </div>
  </div>
</div>

<div class = "span-23 idden" id = "portfolio-detail">
</div>

<div id="overlay" class="overlay" style="background: black; opacity: 0.5; height: 100%; width: 100%; position: fixed; display: none; left: 0px; top: 0px; z-index: 2000; "></div>


