<? if($edit): ?>
<div class="keywords span-13" id = "section-container">
    <div id = "sub-section">
      <input type="hidden" name="section_name" value="keywords" />
      <div class="hidden" id="body-add"></div>
      <div itemprop="description"   <?= empty($keyword_description_html) ? 'class="hidden"' : ''?> id = "body"><?= $keyword_description_html?></div>
      <div class="left highlight hidden" id="body-edit"></div>
      <div id="add-message" <?= !empty($keyword_description_html) ? 'class="hidden edit-info"' : 'class="edit-info"'?> ><a href="#" class="edit-info" id="edit-info">Tell the world what skills you have...</i></a></div>
    </div>
</div>
<? elseif(!empty($keyword_description_html)): ?>
<div class="keywords span-13" id = "section-container">
    <div id = "sub-section">
      <div itemprop="description"  class = "left" id = "body"><?= $keyword_description_html?></div>
  </div>
</div>
<? endif ?>

