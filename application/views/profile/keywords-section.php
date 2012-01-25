<? if($edit): ?>
<div class="keywords span-13" id = "section-container">
    <div id = "sub-section">
      <input type="hidden" name="section_name" value="keywords" />
      <div class="hidden" id="body-add"></div>
      <div itemprop="description"  class = "left" id = "body"><?= $keyword_description_html?></div>
      <div class="left highlight hidden" id="body-edit"></div>
      <div id="add-message" <?= !empty($keyword_description_html) ? 'class="hidden"' : ''?> ><a href="#" class="edit-info" id="edit-info">Tell the world what skills you have...</i></a></div>
    </div>
</div>
<? elseif(isset($user->hourly_rate) && $user->hourly_rate != 0): ?>
  Hourly Rate: $<?= $hourly_rate ?> USD
<? endif ?>

