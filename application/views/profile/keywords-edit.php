<form id="keywords-form" action="<?= site_url('users/processProfileKeyword') ?>" method="post">
  <?= form_textarea(array('name' => 'keyword_description', 'id' => 'keyword_description', 'maxlength'=>200, 'class'=>'span-12','value'=>$keyword_description, 'class'=>'char-limit')) ?>
</form>
<div class = "span-12 align-right prepend-small2" id = "update-btn-container">
  <? $chars = 200 - strlen( $keyword_description ); ?>
  <label for="keyword_description" class="left chars"><span class="char-count"><?= $chars ?></span> characters remaining</label>
  <a href = "#" class = "btn-submit-keywords action multi-click small narrow">Update</a>
  <a href="#" class="cancel cancel-keywords action multi-click small narrow">Cancel</a>
</div>
