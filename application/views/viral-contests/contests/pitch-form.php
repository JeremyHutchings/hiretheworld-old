<? $this->load->view('contests/header') ?>
<div class="container prepend-top" id="submit-pitch">
  <hr/>
  <h2 class="align-left">Submit a Pitch</h2>
  <div class="note prepend-top append-bottom">
    <div class="append-bottom">
      A pitch is your opportunity to sell the employer on your video concept.
    </div>
    <div class="append-bottom">
      It is not a requirement to send a pitch before <a href="<?= site_url('viral-contests/contests/upload-entry/'.$contest->id) ?>" target="_blank">submitting a video entry</a>, but you may find it beneficial to run through your concept with the employer if you are concerned about your entry being refused.
    </div>
    <div>
      Employers are not required to provide feedback to every pitch so make it short and sweet!
    </div>
  </div>
    <?= form_open( site_url('viral-contests/contests/processPitch'), array('enctype'=>'multipart/form-data', 'id'=>'pitch-form') ) ?>
      <div class="span-24">
        <div class="span-4 append-1 align-right">
          <?= form_label('Title <span class="red">*</span>', 'title', array('class'=>'span-4 medium')) ?>
          <span class="chars_left title">75 characters left</span>
        </div>
        <? $help = 'A catchy title for your concept will attract the employer more and increase your chances of some quality feedback!' ?>
        <?= form_input('title', null, 'class="help required span-8" maxlength="75" title="'.$help.'"') ?>
      </div>
      <div class="span-24 prepend-top">
        <div class="span-4 append-1 align-right">
          <?= form_label('Description <span class="red">*</span>', 'description', array('class'=>'span-4 medium')) ?>
          <span class="chars_left description">1000 characters left</span>
        </div>
        <? $help = 'This should be a brief and concise description of your video concept. If you wish to include a script or other materials, please attach it below. You only have 1000 characters, use them wisely!' ?>
        <?= form_textarea('description', null, 'class="help required span-12" maxlength=1000 title="'.$help.'"') ?>
      </div>
      <div class="span-24 prepend-top">
        <div class="span-4 append-1 align-right">
          <?= form_label('Video Specs', 'specs', array('class'=>'span-4 medium')) ?>
        </div>
        <? foreach ( $spec_categories as $category ): ?>
          <? $category = $categoryObject->load($category) ?>
          <div class="span-4 last">
            <div class="medium">
              <?= $category->name ?>
            </div>
            <? foreach ( $category->videoSpecs() as $spec ): ?>
              <? $spec = $specObject->load($spec) ?>
              <div class="span-4 last">
                <?= form_checkbox(array('name'=>'specs[]', 'id'=>'specs-'.$spec->id), $spec->id) ?>
                <?= form_label($spec->name, 'specs-'.$spec->id) ?>
              </div>
            <? endforeach ?>
          </div>
        <? endforeach ?>
      </div>
      <div class="span-24 prepend-top">
        <div class="span-4 append-1 align-right">
          <?= form_label('Upload File','file',array('class'=>'span-4 medium')) ?>
        </div>
        <?= form_upload('file') ?>
      </div>
      <div class="span-24 prepend-top">
        <div class="span-4 append-1 align-right">
          <?= form_label('Additional URLs', 'additional_info', array('class'=>'span-4 medium')) ?>
        </div>
        <? $help = 'You can provide samples of work you\'ve done in the past, scripts of your video concept, or even a one minute video pitch!' ?>
        <?= form_textarea('additional_info', null, 'class="help span-12" title="'.$help.'"') ?>
      </div>
      <div class="prepend-5 span-19 last prepend-top">
        <?= form_checkbox( array('name'=>'agree', 'id'=>'agree'), null, false, 'class="required"') ?>
        <?= form_label('I have read, understood and agree to the <a href="#dont-have-this-yet">terms of use, official rules, and submission agreement</a><span class="red">*</span>', 'agree') ?>
        <div class="prepend-top">
          <a href="#" class="action large" id="submit-form">Submit Pitch</a>
        </div>
      </div>
    <div class="span-24 prepend-top append-bottom">
      All <span class="red">*</span> items are required before entry submission.<br/>
    </div>
    <? form_close() ?>
</div>