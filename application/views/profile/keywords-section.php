<div class="keywords span-13" id = "section-container">
    <div id = "sub-section">
      <? if($edit): ?>
        <input type="hidden" name="section_name" value="keywords" />
        <div class="hidden" id="body-add"></div>
        <div id="add-message" <?= !empty($keyword_description_html) ? 'class="hidden add-info"' : 'class="add-info"'?> ><a href="#" class="add-info" id="edit-info">Tell the world what skills you have...</i></a></div>
      <? endif ?>
      <?= $this->load->view_escaped('profile/keywords-item', array('keyword_description_html' => $keyword_description_html, 'edit' => $edit)) ?>
    </div>
</div>