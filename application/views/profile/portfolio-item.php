<div class = "span-15">
  <a href = "#" id = "show-portfolio">&#171;Back</a>
</div>
<div class = "span-15 align-center" id = "image-container">
  <a href = "<?= $link?>" target="_blank">
    <img src = "<?= $link ?>" />
  </a>
</div>
<div class = "span-15">
  <? if(!empty($portfolio->title)): ?>
    <div class = "span-15 header-lg">Title</div>
    <div class = "span-15">
      <?= $portfolio->title ?>
    </div>
  <? endif ?>
  <? if(!empty($portfolio->description)): ?>
    <div class = "span-15 header-lg">Description</div>
    <div class = "span-15">
      <?= $portfolio->description ?>
    </div>
  <? endif ?>
  <? if(!empty($portfolio->category)): ?>
    <div class = "span-15 header-lg">Category</div>
    <div class = "span-15">
      <?
        $category->read($portfolio->category);
        echo $category->name;
      ?>
    </div>
  <? endif ?>
  <? if(!empty($portfolio->url)): ?>
    <div class = "span-15 header-lg">URL</div>
    <div class = "span-15">
      <a href = "<?= $portfolio->url ?>"><?= $portfolio->url ?></a>
    </div>
  <? endif ?>
</div>