<div class = "center align-center portfolio-box" id = "body">
  <?= form_hidden('field_id', $portfolio->id) ?>
  <?= form_hidden('link', $portfolio->file()->exists() ? $portfolio->file()->link() : '') ?>
  <a href="#" class = "portfolio-detail">
    <div class = "align-center portfolioFrame">
      <div class = "portfolio-cell">
        <? if($portfolio->file()->isImage()): ?>
          <img src = "<?= $portfolio->file()->thumb() ?>" />
        <? else: ?>
          <img src = "<?= site_url('/application/images/file-formats/'.$portfolio->file()->iconImage()) ?>" />
        <? endif ?>
      </div>
    </div>
  </a>
  <? if($edit): ?>
    <a href = "#" class = "action multi-click small edit-portfolio">Edit</a>
    <a href = "#" class = "action multi-click small delete-portfolio-item">Delete</a>
  <? endif ?>
</div>
<? if( $edit ): ?><div class = "span-16 highlight hidden" id = "body-edit"></div><? endif ?>
