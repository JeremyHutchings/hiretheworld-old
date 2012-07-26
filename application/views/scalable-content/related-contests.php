<div id="related-contest-page" class="container">
  <div class="span-24">
    <? foreach ($pages as $page): ?>
      <h2><?= $page->url_fragment ?></h2>
      <br/>
    <? endforeach ?>
  </div>
</div>