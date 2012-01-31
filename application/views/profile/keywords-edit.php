<form id="keywords-form" action="<?= site_url('users/processProfileKeyword') ?>" method="post">
  <?= form_textarea(array('name' => 'keyword_description', 'id' => 'keyword_description', 'maxlength'=>200, 'class'=>'span-12','value'=>$keyword_description)) ?>
</form>
<div class = "span-12 align-right prepend-small2" id = "update-btn-container">
  <a href = "#" class = "btn-submit-keywords action small narrow">Update</a>
  <a href="#" class="cancel cancel-keywords action small narrow">Cancel</a>
</div>