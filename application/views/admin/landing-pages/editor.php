<div id="landing-editor" class="container">
  <?= form_open('', array('id' => 'edit-form')) ?>
    <div id="controls">
      <div id="buttons">
        <?=form_label('Page:', 'page_id') ?>
        <?=form_dropdown('page_id', $page_list, $page_id, 'id='.'page_id') ?>
        <?=form_label('Layout:', 'layout') ?>
        <?=form_dropdown('layout', $layout_list, $page_layout, 'id='.'layout'.($mode != 'edit' && $mode != 'new' ? ' disabled="disabled"' : '')) ?>
        <? if($mode == 'new'): ?>
          <?=form_label('Name:', 'name') ?>
          <?=form_input('name', '', 'id='.'name') ?>
          <a id="save-button" href="<?=site_url('admin/new_landing_pages')?>" class="action small multi-click">Create</a>
        <? else: ?>
          <?=form_label('URL:', 'url') ?>
          <?=form_input('url', $page_url, 'id='.'url'.($mode != 'edit' ? ' disabled="disabled"' : '')) ?>
          <a id="<?= ($mode != 'edit' ? 'edit-button' : 'save-button') ?>" href="<?= $mode != 'edit' ? site_url('admin/new_landing_pages/'.$page_id.'/edit') : site_url('admin/new_landing_pages')?>" class="action small multi-click"><?= ($mode != 'edit' ? 'Edit' : 'Save') ?></a><br/>
          <? $this->load->view('admin/landing-pages/'.$page_layout.'-config') ?>
        <? endif ?>
      </div>
    </div>
    <div id="page-container">
      <? if($mode != 'new'): ?>
        <div id="page-content" class="span-24">
          <? include('mkt/static/includes/common-meta-tags.php'); ?>
          <link rel="stylesheet" href="<?=$css_path?>/did-you-know.css" type="text/css" />
          <? $this->load->view($page) ?>
        </div>
      <? endif ?>
    </div>
  <?= form_close() ?>
</div>