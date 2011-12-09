<div class="portalBlock span-24">
  <div class="portalHeaderEdit span-24">
    <h3><?= ($portfolio->id)?'Edit Portfolio Item':'Add a Portfolio Item' ?></h3>
    <div class="portalButtons">
      <a href="<?= HTW.'freelancer-profile/'.$this->auth_user->_html->user_name.'/portfolio' ?>" class="action">Cancel</a>
      <a href="#" class="action save-portfolio">Save</a>
    </div>
  </div>
  <div class="portalContent container span-24">
    <form id="portfolio-item-form" method="post" action="<?= HTW.'users/updatePortfolioItem' ?>" enctype="multipart/form-data">
      <div class="span-22 prepend-1 append-1 append-bottom">
        <div class="span-5 align-right header-lg">
          <?= form_label('Date:','ddate') ?>
        </div>
        <div class="span-9 last">
          <?= form_input('ddate',set_value('estimated_end_date',format($portfolio->ddate,'Y-m-d')),'class="required date"') ?>
        </div>
      </div>
      <div class="span-22 prepend-1 append-1 append-bottom">
        <div class="span-5 align-right header-lg">
          <?= form_label('Project Title:','title') ?>
        </div>
        <div class="span-15 last">
          <?= form_input('title',$portfolio->title,'class="required span-15" maxlength="128"') ?>
        </div>
      </div>
      <div class="span-22 prepend-1 append-1 last append-bottom">
        <div class="span-5 align-right header-lg">
          <?= form_label('Category:','category') ?>
        </div>
        <div class="span-10 last">
          <?= form_dropdown('category',$categories,$portfolio->category,'class="required"') ?>
        </div>
      </div>
      <div class="span-22 prepend-1 append-1 last append-bottom">
        <div class="span-5 align-right header-lg">
          <?= form_label('Featured','featured') ?>
        </div>
        <div class="span-12 last">
        <input type="checkbox" name="featured" id="featured" value="1" id="<?=$portfolio->featured==1?>" />
        <label for="featured">I want to show this on my profile page as my featured portfolio item.</label>
        </div>
      </div>
      <div class="span-22 prepend-1 append-1 last append-bottom">
        <div class="span-5 align-right header-sm">
        <?= form_label('Image:','image') ?>
        </div>
        <div class="span-10 last">
        <? if( $portfolio->file()->exists() ): ?>
            <div class="span-10 last" id="file-container">
              <div class="span-9">
                <a href="<?= $portfolio->file()->link() ?>" title="image"><?= $portfolio->file()->name ?></a>
              </div>
            </div>
        <? endif ?>
        <?= form_upload('image') ?><br />
        <span class="hint">File size should be less than 50 MB.</span>
        </div>
      </div>
      <div class="span-22 prepend-1 append-1 append-bottom">
        <div class="span-5 align-right header-lg">
          <?= form_label('Project URL:','url') ?>
        </div>
        <div class="span-15 last">
          <?= form_input('url',$portfolio->url,'class="span-15"') ?>
        </div>
      </div>
      <div class="span-22 prepend-1 append-1">
        <div class="span-5 align-right header-lg">
          <?= form_label('Description:','url') ?>
        </div>
        <div class="span-15 last">
          <?= form_textarea('description',$portfolio->description,'class="span-15"') ?>
        </div>
      </div>
      <?= form_hidden('id',$portfolio->id) ?>
      <?= form_hidden('user_id',$this->auth_user->id) ?>
    </form>
		<div class="span-24 right prepend-top">
			<div class="span-18 last">&nbsp;</div>
			<div class="span-3 last">
				<a href="<?= HTW.'freelancer-profile/'.$this->auth_user->_html->user_name.'/portfolio' ?>" class="action">Cancel</a>
			</div>
			<div class="span-3 last">
        <a href="#" class="action save-portfolio">Save</a>
			</div>
		</div>
  </div>
</div>
