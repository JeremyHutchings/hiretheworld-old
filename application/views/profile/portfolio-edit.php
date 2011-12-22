<div class="span-23 append-bottom">
  <h3><?= ($portfolio->id)?'Edit Portfolio Item':'Add a Portfolio Item' ?></h3>
</div>
<div class="portalContent container span-23">
  <form id="portfolio-form" method="post" action="<?= site_url('users/processPortfolio') ?>" enctype="multipart/form-data">
    <div class="span-22 append-bottom">
      <div class="span-4 align-right prepend-top1">
        <?= form_label('Date:','ddate') ?>
      </div>
      <div class="span-9 last">
        <?= form_input('ddate',set_value('estimated_end_date',format($portfolio->ddate,'Y-m-d')),'class="required date"') ?>
      </div>
    </div>
    <div class="span-22 append-bottom">
      <div class="span-4 align-right prepend-top1">
        <?= form_label('Project Title:','title') ?>
      </div>
      <div class="span-15 last">
        <?= form_input('title',$portfolio->title,'class="required span-15" maxlength="128"') ?>
      </div>
    </div>
    <div class="span-22 last append-bottom">
      <div class="span-4 align-right">
        <?= form_label('Category:','category') ?>
      </div>
      <div class="span-10 last">
        <?= form_dropdown('category',$categories,$portfolio->category,'class="required"') ?>
      </div>
    </div>
    <div class="span-22 last append-bottom">
      <div class="span-4 align-right prepend-top1">
        <?= form_label('Featured','featured') ?>
      </div>
      <div class="span-12 last">
      <input type="checkbox" name="featured" id="featured" value="1" id="<?=$portfolio->featured==1?>" />
      <label for="featured">I want to show this on my profile page as my featured portfolio item.</label>
      </div>
    </div>
    <div class="span-22 last append-bottom">
      <div class="span-4 align-right prepend-top1">
      <?= form_label('Image:','image') ?>
      </div>
      <div class="span-10 last">
      <? if( $portfolio->file()->exists() ): ?>
          <div class="span-10 last" id="file-container">
            <div class="span-9">
              <a href="<?= $portfolio->file()->link() ?>" title="image"><?= $portfolio->file()->name ?></a>
            </div>
          </div>
          <?= form_upload(array('name'=>'image')) ?><br />
      <span class="hint">File size should be less than 50 MB.</span>
      <? else: ?>
        <?= form_upload(array('name'=>'image', 'class'=>'required')) ?><br />
      <span class="hint">File size should be less than 50 MB.</span>
      </div>
      <? endif ?>
    </div>
    <div class="span-22 append-bottom">
      <div class="span-4 align-right prepend-top1">
        <?= form_label('Project URL:','url') ?>
      </div>
      <div class="span-15 last">
        <?= form_input('url',$portfolio->url,'class="span-15"') ?>
      </div>
    </div>
    <div class="span-22">
      <div class="span-4 align-right prepend-top1">
        <?= form_label('Description:','url') ?>
      </div>
      <div class="span-15 last">
        <?= form_textarea('description',$portfolio->description,'class="span-15"') ?>
      </div>
    </div>
    <?= form_hidden('id',$portfolio->id) ?>
    <?= form_hidden('user_id',$this->auth_user->id) ?>
  </form>
	<div class="span-23 align-right prepend-top">
    <a href="#" class="action cancel-portfolio small">Cancel</a>
    <? if(!empty($skillData)): ?>
      <a href="#" class="action delete-portfolio small">Delete</a>
    <? endif ?>
    <a class="btn-submit-portfolio action small" href="#">Save</a>
  </div>
</div>

