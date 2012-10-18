<div class="keywords span-13 prepend-top" id = "section-container">
    <div id = "sub-section">
      <? if($edit): ?>
        <input type="hidden" name="section_name" value="keywords" />
        <div class="hidden" id="body-add"></div>
        <div id="add-message" <?= !empty($keyword_description_html) ? 'class="hidden add-info"' : 'class="add-info"'?> ><a href="#" class="add-info" id="edit-info">Tell us about yourself in 100 words or less</i></a></div>
      <? endif ?>
      <?= $this->load->view_escaped('profile/keywords-item', array('keyword_description_html' => $keyword_description_html, 'edit' => $edit)) ?>
    </div>
</div>