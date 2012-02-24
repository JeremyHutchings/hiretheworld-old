<div class = "span-15">
  <a href = "#" id = "show-portfolio">&#171;Back</a>
</div>
<div class = "span-15 align-center" id = "image-container">
  <a href = "<?= $link?>" target="_blank">
    <? if($portfolio->file()->isImage()): ?>
      <img src = "<?= $link ?>" />
    <? else: ?>
      <img class="default-image" src = "<?= site_url('/application/images/file-formats/'.$portfolio->file()->iconImage()) ?>" />
    <? endif ?>
  </a>
</div>
<div class = "span-15">
  <? if(!empty($portfolio->title)): ?>
    <h3 class = "span-15 header-lg">Title</h3>
    <div class = "span-15">
      <?= $portfolio->title ?>
    </div>
  <? endif ?>
  <? if(!empty($portfolio->description)): ?>
    <h3 class = "span-15 header-lg">Description</h3>
    <div class = "span-15">
      <?= nl2br($portfolio->_html->description) ?>
    </div>
  <? endif ?>
  <? if(!empty($portfolio->category)): ?>
    <h3 class = "span-15 header-lg">Category</h3>
    <div class = "span-15">
      <?
        $category->read($portfolio->_html->category);
        echo $category->name;
      ?>
    </div>
  <? endif ?>
  <? if(!empty($portfolio->url)): ?>
    <h3 class = "span-15 header-lg">URL</h3>
    <div class = "span-15">
      <?= auto_link( $portfolio->url,'url',true) ?>
    </div>
  <? endif ?>
</div>
