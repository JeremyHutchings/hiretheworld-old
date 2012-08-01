<? $project_types = prepare_for_dropdown($this->db->select('name, id')->where('category_id !=', 32)->get('dt_project_types')->result(), 'name', 'id', 'All', 'all') ?>
<? $niche_list = prepare_for_dropdown($this->db->select('niche_name, id')->order_by('niche_name')->get('mkt_metadata_niches')->result(), 'niche_name', 'id', 'All', 'all') ?>

<?=form_label('main_image'.':', 'main_image') ?>
<?=form_input('page_config[main_image]', (empty($page_data['page_config']['main_image']) ? '' : $page_data['page_config']['main_image']), 'id='.'"main_image"'.($mode != 'edit' ? ' disabled="disabled"' : '')) ?>
<?=form_label('main_image_alt'.':', 'main_image_alt') ?>
<?=form_input('page_config[main_image_alt]', (empty($page_data['page_config']['main_image_alt']) ? '' : $page_data['page_config']['main_image_alt']), 'id='.'"main_image_alt"'.($mode != 'edit' ? ' disabled="disabled"' : '')) ?>
<?=form_label('geographic:', 'geographic') ?>
<?=form_input('page_config[geographic]', (empty($page_data['page_config']['geographic']) ? '' : $page_data['page_config']['geographic']), 'id='.'"geographic"'.($mode != 'edit' ? ' disabled="disabled"' : '')) ?>
<br/>
<?=form_label('niche'.':', 'niche') ?>
<?=form_dropdown('page_config[niche]', $niche_list, (empty($page_data['page_config']['niche']) ? '' : $page_data['page_config']['niche']), 'id='.'"niche"'.($mode != 'edit' ? ' disabled="disabled"' : '')) ?>
<?=form_label('project_type_id'.':', 'project_type_id') ?>
<?=form_dropdown('page_config[project_type_id]', $project_types, (empty($page_data['page_config']['project_type_id']) ? '' : $page_data['page_config']['project_type_id']), 'id='.'"project_type_id"'.($mode != 'edit' ? ' disabled="disabled"' : '')) ?>
<?=form_label('contest_ids'.':', 'contest_ids') ?>
<?=form_input('page_config[contest_ids]', (empty($page_data['page_config']['contest_ids']) ? '' : $page_data['page_config']['contest_ids']), 'id='.'"contest_ids"'.($mode != 'edit' ? ' disabled="disabled"' : '')) ?>

<? if($mode == 'edit'): ?>
  <a href="#" id="add-contests" class="action small multi-click">Add</a>

  <div id="contest-selection" class="hidden">
    <?=form_label('Niche:', 'niche_list') ?>
    <?=form_dropdown('niche_list', $niche_list, '', 'id="niche_list"') ?>
    <?=form_label('Contest Type:', 'project_type_id') ?>
    <?=form_dropdown('niche_type', $project_types, '', 'id="niche_type"') ?>
    <br/>
    <div id="contest-list"></div>
  </div>
<? endif ?>
