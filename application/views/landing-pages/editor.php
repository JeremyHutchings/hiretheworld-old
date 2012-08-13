<div id="landing-editor" class="container">
  <?= form_open('', array('id' => 'edit-form')) ?>
    <div id="menu">
      <div id="controls">
        <div class="span-22 fields">
          <?=form_label('Page:', 'page_id') ?>
          <?=form_dropdown('page_id', $page_list, $page_id, 'id='.'page_id') ?>
          <?=form_label('Layout:', 'layout') ?>
          <?=form_dropdown('layout', $layout_list, $page_layout, 'id='.'layout'.($mode != 'edit' && $mode != 'new' ? ' disabled="disabled"' : '')) ?>
          <? if($mode == 'new'): ?>
            <?=form_label('Name:', 'name') ?>
            <?=form_input('name', '', 'id='.'name') ?><br/>
            <?=form_label('Content:', 'content_id') ?>
            <?=form_dropdown('content_id', $content_list, 'none', 'id='.'content_id') ?>
          <? else: ?>
            <?=form_label('URL:', 'url') ?>
            <?=form_input('url', $page_url, 'id='.'url'.($mode != 'edit' ? ' disabled="disabled"' : '')) ?>
            <br/>
            <?=form_label('Title:', 'title') ?>
            <?=form_input('title', $title, 'id='.'"title"'.($mode != 'edit' ? ' disabled="disabled"' : '')) ?>
            <?=form_label('Description:', 'description') ?>
            <?=form_input('description', $description, 'id='.'"description"'.($mode != 'edit' ? ' disabled="disabled"' : '')) ?>
            <?=form_label('Keywords:', 'keywords') ?>
            <?=form_input('keywords', $keywords, 'id='.'"keywords"'.($mode != 'edit' ? ' disabled="disabled"' : '')) ?>
            <br/>
            <? $this->load->view('landing-pages/'.$page_layout.'-config') ?>
          <? endif ?>
        </div>
        <div class="span-2 last buttons">
          <? if($mode == 'new'): ?>
            <a id="save-button" href="<?=site_url('landing_pages/editor')?>" class="action small multi-click">Create</a>
          <? else: ?>
            <a id="<?= ($mode != 'edit' ? 'edit-button' : 'save-button') ?>" href="<?= $mode != 'edit' ? site_url('landing_pages/editor/'.$page_id.'/edit') : site_url('landing_pages/editor')?>" class="action small multi-click"><?= ($mode != 'edit' ? 'Edit' : 'Save') ?></a>
            <? if($mode != 'edit'): ?>
              <a id="seo-button" href="<?=site_url('landing_pages/seo_check/'.$page_id) ?>" class="action small multi-click">SEO</a>
              <a id="publish-button" href="<?=site_url('landing_pages/publish/'.$page_id) ?>" class="action small multi-click"><?=$published == 0 ? 'Publish' : 'Unpublish' ?></a>
              <? if($published == 1): ?>
                <a id="view-button" href="<?=site_url('design/'.$page_url) ?>" class="action small multi-click" target="_blank">View</a>
              <? endif ?>
            <? endif ?>
          <? endif ?>
        </div>
      </div>
    </div>
    <div id="page-container">
      <? if($mode != 'new'): ?>
        <div id="page-content" class="span-24">
          <? $this->load->view($page) ?>
        </div>
      <? endif ?>
    </div>
  <?= form_close() ?>
</div>