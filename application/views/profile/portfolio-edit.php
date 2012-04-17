<div class="span-15 append-bottom">
  <h3><?= ($portfolio->id)?'Edit Portfolio Item':'Add a Portfolio Item' ?></h3>
</div>
<div class="portalContent container span-23">
  <form id="portfolio-form" method="post" action="<?= site_url('users/processPortfolio') ?>" enctype="multipart/form-data">
    <div class="span-14 append-bottom">
      <div class="span-3 align-right prepend-top1">
        <?= form_label('Date:','ddate') ?>
      </div>
      <div class="span-11 last">
        <?= form_input('ddate',set_value('estimated_end_date',format($portfolio->ddate,'Y-m-d')),'class="required dateISO"') ?>
      </div>
    </div>
    <div class="span-14 append-bottom">
      <div class="span-3 align-right prepend-top1">
        <?= form_label('Project Title:','title') ?>
      </div>
      <div class="span-11 last">
        <?= form_input('title',$portfolio->title,'class="required span-11" maxlength="128"') ?>
      </div>
    </div>
    <div class="span-14 last append-bottom">
      <div class="span-3 align-right">
        <?= form_label('Category:','category') ?>
      </div>
      <div class="span-11 last">
        <?= form_dropdown('category',$categories,$portfolio->category,'class="required"') ?>
      </div>
    </div>
    <div class="span-14 last append-bottom">
      <div class="span-3 align-right prepend-top1">
        <?= form_label('Featured','featured') ?>
      </div>
      <div class="span-11 last">
      <input type="checkbox" name="featured" id="featured" value="1" <?= $portfolio->featured == 1 ? 'checked="checked"' : ''?> />
      <label for="featured">I want to show this on my profile page as my featured portfolio item.</label>
      </div>
    </div>
    <div class="span-14 last append-bottom">
      <div class="span-3 align-right prepend-top1">
      <?= form_label('Image:','image') ?>
      </div>
      <div class="span-11 last">
      <? if( $portfolio->file()->exists() ): ?>
          <div class="span-8 last" id="file-container">
            <div class="span-6">
              <a href="<?= $portfolio->file()->link() ?>" title=""><?= $portfolio->file()->name ?></a>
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
    <div class="span-14 append-bottom">
      <div class="span-3 align-right prepend-top1">
        <?= form_label('Project URL:','url') ?>
      </div>
      <div class="span-11 last">
        <?= form_input(array('name' => 'url', 'id' => 'url', 'maxlength'=>250, 'value' => $portfolio->url, 'class' => 'span-11')) ?>
      </div>
    </div>
    <div class="span-14">
      <div class="span-3 align-right prepend-top1">
        <?= form_label('Description:','url') ?>
      </div>
      <div class="span-11 last">
        <?= form_textarea(array('name' => 'description', 'value' => $portfolio->description, 'maxlength'=> 500, 'class' => 'char-limit span-11')) ?>
        <label for="description" class="left chars"><span class="char-count">500</span> characters remaining</label>
      </div>
    </div>
    <?= form_hidden('id',$portfolio->id) ?>
    <?= form_hidden('user_id',$this->auth_user->id) ?>
    <div class="span-14 align-right prepend-top">
      <a href="#" class="action multi-click cancel cancel-portfolio small">Cancel</a>
      <? if($portfolio->id): ?>
        <a href="#" class="action multi-click delete-portfolio small">Delete</a>
      <? endif ?>
      <a class="btn-submit-portfolio action multi-click small" href="#">Save</a>
    </div>
  </form>
</div>

