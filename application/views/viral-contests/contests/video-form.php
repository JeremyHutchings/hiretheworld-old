<? $this->load->view('contests/header') ?>
<div class="container prepend-top" id="submit-video">
  <hr/>
  <h2 class="align-left">Submit an Entry</h2>
  <div class="note prepend-top append-bottom">
    <div class="append-bottom">
      A reminder to double check the instructions in the <a href="<?= site_url('viral-contests/contests/brief/'.$contest->id) ?>" target="_blank">contest brief</a> before submitting to guarantee your entry approval!
    </div>
    <div class="append-bottom">
      After you submit your entry, the employer will first approve the video before it becomes an official entry for the contest.
      This extra step is made to ensure that uploaded entries are appropriate for the intended audiences.
      If you are concerned about your entry being refused, you can choose to <a href="<?= site_url('viral-contests/contests/submit-pitch/'.$contest->id) ?>" target="_blank">submit a pitch</a> first.
    </div>
    <div>
      You will receive a notification in your dashboard once your video has been approved, at which point you can begin sharing your video to your family and friends!
    </div>
  </div>
  <?= form_open( site_url('viral-contests/entries/getYoutubeCredits'), array('enctype'=>'multipart/form-data', 'id'=>'video-form') ) ?>
    <div class="span-24">
      <div class="span-4 append-1 align-right">
        <?= form_label('Title <span class="red">*</span>', 'title', array('class'=>'span-4 medium')) ?>
        <span class="chars_left title">60 characters left</span>
      </div>
      <?= form_input('title', null, 'class="required span-8 limit" maxlength=60') ?>
    </div>
    <div class="span-24 prepend-top">
      <div class="span-4 append-1 align-right">
        <?= form_label('Description <span class="red">*</span>', 'description', array('class'=>'span-4 medium')) ?>
        <span class="chars_left description">5000 characters left</span>
      </div>
      <?= form_textarea('description', null, 'class="required span-12" maxlength=5000') ?>
    </div>
    <div class="span-24 prepend-top">
      <div class="span-4 append-1 align-right">
        <?= form_label('Tags <span class="red">*</span>', 'tags', array('class'=>'span-4 medium')) ?>
        <span class="chars_left tags">500 characters left</span>
      </div>
      <?= form_textarea('tags', null, 'class="required span-12 help" maxlength=500 title="Please leave a comma between tags.<br/>i.e. Viral Contest, Sports, Baseball"') ?>
    </div>
    <div class="span-24 prepend-top">
      <div class="span-4 append-1 align-right">
        <?= form_label('Genre <span class="red">*</span>', 'genre', array('class'=>'span-4 medium')) ?>
      </div>
      <?= form_dropdown('genre_id', $genres, null, 'class="required span-8"') ?>
    </div>
    <div class="span-24 prepend-top">
      <div class="span-4 append-1 align-right">
        <?= form_label('Rating <span class="red">*</span>', 'rating', array('class'=>'span-4 medium')) ?>
      </div>
      <?= form_dropdown('rating_id', $ratings, null, 'class="required span-8"') ?>
    </div>
    <div class="span-24 prepend-top">
      <div class="span-4 append-1 align-right">
        <?= form_label('Upload File <span class="red">*</span>', 'video', array('class'=>'span-4 medium')) ?>
      </div>
      <?= form_upload('file', null, 'class="required"') ?>
      <div class="span-8 prepend-5 prepend-top">
        The maximum video size that can be uploaded is 2GB.
        Don't worry, if your video is selected as a winner and original or larger sized formats are required, they will be transferred directly to the employer without this size cap.
      </div>
      <div class="span-8 prepend-5 prepend-top">
        The employer is accepting these file formats:
        <div class="bold">
          <?= $contest->fileFormats() ?>
        </div>
      </div>
    </div>
    <div class="span-24 prepend-top">
      <div class="span-4 append-1 align-right">
        <?= form_label('Upload Thumbnail Image <span class="red">*</span>', 'thumbnail', array('class'=>'span-4 medium')) ?>
      </div>
      <?= form_upload('thumbnail', null, 'class="required" id="thumbnail"') ?>
    </div>
    <div class="prepend-5 span-19 last prepend-top">
      <?= form_checkbox( array('name'=>'inc_animation','id'=>'inc_animation'), null, false, 'class="required"') ?>
      <?= form_label('I have included the required HiretheWorld logo.', 'inc_animation'); ?>
      <span class="red">**</span>
      <div class="prepend-top">
        <a href="#" class="action large" id="submit-form">Submit Entry</a>
      </div>
    </div>
    <div class="span-24 prepend-top append-bottom">
      All <span class="red">*</span> items are required before entry submission.<br/>
      <span class="red">**</span> If the HiretheWorld logo is not included, your submission will be invalid.
    </div>
  <? form_close() ?>
</div>