<?=form_label('page_title'.':', 'page_title') ?>
<?=form_input('page_config[page_title]', $page_data['page_config']['page_title'], 'id='.'"page_title"'.($mode != 'edit' ? ' disabled="disabled"' : '')) ?>
<?=form_label('page_description'.':', 'page_description') ?>
<?=form_input('page_config[page_description]', $page_data['page_config']['page_description'], 'id='.'"page_description"'.($mode != 'edit' ? ' disabled="disabled"' : '')) ?>
<?=form_label('main_image'.':', 'main_image') ?>
<?=form_input('page_config[main_image]', $page_data['page_config']['main_image'], 'id='.'"main_image"'.($mode != 'edit' ? ' disabled="disabled"' : '')) ?>
<br/>
<?=form_label('main_image_alt'.':', 'main_image_alt') ?>
<?=form_input('page_config[main_image_alt]', $page_data['page_config']['main_image_alt'], 'id='.'"main_image_alt"'.($mode != 'edit' ? ' disabled="disabled"' : '')) ?>
<?=form_label('niche'.':', 'niche') ?>
<?=form_input('page_config[niche]', $page_data['page_config']['niche'], 'id='.'"niche"'.($mode != 'edit' ? ' disabled="disabled"' : '')) ?>
<?=form_label('project_type_id'.':', 'project_type_id') ?>
<?=form_input('page_config[project_type_id]', $page_data['page_config']['project_type_id'], 'id='.'"project_type_id"'.($mode != 'edit' ? ' disabled="disabled"' : '')) ?>
<br/>
<?=form_label('contest_ids'.':', 'contest_ids') ?>
<?=form_input('page_config[contest_ids]', $page_data['page_config']['contest_ids'], 'id='.'"contest_ids"'.($mode != 'edit' ? ' disabled="disabled"' : '')) ?>
