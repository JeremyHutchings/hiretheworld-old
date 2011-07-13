<div id="header-yellow">
  <div class="container">
    <h1>Fill Out Your Contest Information</h1>
  </div>
</div>
<div id="content" class="container prepend-top">
  <img src="<?= site_url('application/images/brief-progressbar-step1.png'); ?>" />
  <?=
    form_open(
      'viral-contests/contests/process',
      array(
        'enctype'=>'multipart/form-data',
        'id'=>'vt'
      ),
      array(
        'contest_type'=>$type,
        'video_length'=>30
      )
    );
  ?>
    <div class="right prepend-top">
      <a href="#" class="action large save">Save for later</a>
      <a href="#" class="action large confirm last">Continue to next step</a>
    </div>
    <div class="span-24 section prepend-top">
      <div class="section-head span-24 append-bottom">
        <div class="contest-type span-3">
          <?= $type; ?> Contest
        </div>
        <div class="section-title">
          Basic Contest Information
        </div>
      </div>
      <div class="section-body span-24 append-bottom">
        <div class="span-24 append-bottom prepend-top">
          <?= form_label('Contest Name', 'contest_name', array('class'=>'giant prepend-2 append-1 span-5')); ?>
          <?= form_input(array('name'=>'contest_name', 'class'=>'giant span-14 last', 'placeholder'=>'Contest Name')); ?>
        </div>
        <div class="span-24 append-bottom">
          <?= form_label('Contest Deadline', 'contest_deadline', array('class'=>'medium prepend-2 append-1 span-5')); ?>
          <?= form_input(array('name'=>'contest_deadline', 'class'=>'medium span-2 last', 'placeholder'=>'days')); ?>
          <span class="unit">days</span>
        </div>
        <div class="span-24 append-bottom prepend-top">
          <div class="span-7 prepend-third last">
            <div class="option">
              <?= form_label('Type of Video', 'video_type', array('class'=>'medium span-7')); ?>
              <div class="span-7 last">
                <?= form_radio('video_type', 'no_preference', true); ?>
                <span>No Preference</span>
              </div>
              <div class="span-7 last">
                <?= form_radio('video_type', 'filmed', false); ?>
                <span>
                  <img src="<?= HTW.'application/images/video-type-fil.png'; ?>" />
                  Filmed
                </span>
              </div>
              <div class="span-7 last">
                <?= form_radio('video_type', 'animated', false); ?>
                <span>
                  <img src="<?= HTW.'application/images/video-type-ani.png'; ?>" />
                  Animated
                </span>
              </div>
              <div class="span-7 last">
                <?= form_radio('video_type', 'motion_typography', false); ?>
                <span>
                  <img src="<?= HTW.'application/images/video-type-typ.png'; ?>" />
                  Motion Typography
                </span>
              </div>
            </div>
          </div>
          <div class="span-7 prepend-1 last">
            <div class="option">
              <?= form_label('Length of Video', 'video_length', array('class'=>'medium span-7')); ?>
              <div class="slider prepend-quarter span-6">
                Drag the slider:
                <div id="video-length-slider" class="span-6 prepend-top"></div>
                <div class="digital">00:30</div>
                <div class="span-3 center">minutes</div>
                <div class="span-3 last center">seconds</div>
              </div>
            </div>
          </div>
          <div class="span-7 prepend-1 last">
            <div class="option">
              <?= form_label('Your Budget', 'contest_budget', array('class'=>'medium span-7')); ?>
              <div class="prizes prepend-quarter span-6">
                <div class="span-3 append-bottom">
                  Prize 1
                </div>
                <div class="span-3 append-bottom last">
                  <?= form_input(array('name'=>'contest_prize', 'class'=>'span-3 last')); ?>
                </div>
                <div class="span-3 append-bottom">
                  Prize 2 (optional)
                </div>
                <div class="span-3 append-bottom last">
                  <?= form_input(array('name'=>'addit_prize_1', 'class'=>'span-3 last')); ?>
                </div>
              </div>
              <a href="#" class="prepend-quarter more_awards">(+) Add an award</a>
            </div>
          </div>
          <div class="span-23 last prepend-1 prepend-top">
            <div class="align-right span-6">
              <strong class="enable_pitches">If you have no script, would you like videographers to have the ability to submit pitches before creating a video?</strong>
              <br />
              (Extra $50)
            </div>
            <div class="prepend-1 span-5">
              <?= form_radio('enable_pitches', 0, false); ?>
              <span>No thanks, I have a script.</span>
            </div>
            <div class="span-11 last">
              <?= form_radio('enable_pitches', 1, false); ?>
              <span>Yes please, I'd like to hear ideas from talented videographers.</span>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="right prepend-top">
      <a href="#" class="action large save">Save for later</a>
      <a href="#" class="action large confirm last">Confirm and pay</a>
    </div>
    <div class="span-24 section prepend-top">
      <div class="section-head span-24 append-bottom">
        <div class="contest-type span-3">
          <?= $type; ?> Contest
        </div>
        <div class="section-title">
          Company Information
        </div>
      </div>
      <div class="section-body span-24 append-bottom">
        <div class="span-7 prepend-1 align-right append-bottom">
          <?= form_label('Subject of your Video Campaign', 'campaign_subject', array('class'=>'span-8')); ?>
        </div>
        <div class="span-15 prepend-1 last append-bottom">
          <?= form_dropdown(); ?>
        </div>
        <div class="span-7 prepend-1 align-right append-bottom">
          <?= form_label('Public Description of the Project<br /><span class="chars_left">(200 characters remaining)</span>', 'campaign_subject', array('class'=>'span-8')); ?>
        </div>
        <div class="span-15 prepend-1 last append-bottom">
          <?= form_textarea(); ?>
        </div>
        <div class="span-7 prepend-1 align-right">
          <?= form_label('Public Description of the Project<br /><span class="chars_left">(300 characters remaining)</span>', 'campaign_subject', array('class'=>'span-8')); ?>
        </div>
        <div class="span-15 prepend-1 last">
          <?= form_textarea(); ?>
        </div>
      </div>
    </div>
    <div class="right prepend-top">
      <a href="#" class="action large save">Save for later</a>
      <a href="#" class="action large confirm last">Confirm and pay</a>
    </div>
    <div class="span-24 section prepend-top">
      <div class="section-head span-24 append-bottom">
        <div class="contest-type span-3">
          <?= $type; ?> Contest
        </div>
        <div class="section-title">
          Video Message
        </div>
      </div>
      <div class="section-body span-24 append-bottom">
        <div class="prepend-1 span-7 align-right append-bottom">
          <?= form_label('Would you like to suggest a theme for your video?<br /><span class="chars_left">(300 characters remaining)</span>', 'campaign_subject', array('class'=>'span-8')); ?>
        </div>
        <div class="span-15 prepend-1 last append-bottom">
          <?= form_textarea(); ?>
        </div>
        <div class="span-7 prepend-1 align-right append-bottom">
          <?= form_label('Primary Key Message of Your Campaign<br /><span class="input_description">If you had only one sentence to communicate your key message to your target audience, what would it be?</span><br /><span class="chars_left">(300 characters remaining)</span>', 'campaign_subject', array('class'=>'span-8')); ?>
        </div>
        <div class="span-15 prepend-1 last append-bottom">
          <?= form_textarea(); ?>
        </div>
        <div class="span-7 prepend-1 align-right append-bottom">
          <?= form_label('Secondary Key Message of Your Campaign<br /><span class="chars_left">(200 characters remaining)</span>', 'campaign_subject', array('class'=>'span-8')); ?>
        </div>
        <div class="span-15 prepend-1 last append-bottom">
          <?= form_textarea(); ?>
        </div>
        <div class="span-7 prepend-1 align-right append-bottom">
          <?= form_label('Target Market<br /><span class="input_description">Describe the audience that you are trying to target with your campaign.</span><br /><span class="chars_left">(500 characters remaining)</span>', 'campaign_subject', array('class'=>'span-8')); ?>
        </div>
        <div class="span-15 prepend-1 last append-bottom">
          <?= form_textarea(); ?>
Geographic: Global, North America, Europe, Australia, Asia, South America, Africa, Middle East
Specific Country (subcategory?? Some easy way of selecting)
Age:
Sex:
Income:
Psychographics:
(Interests, activities, opinion)
Other Insights about your target market:

        </div>
        <div class="span-7 prepend-1 align-right append-bottom">
          <?= form_label('Desired Action<br /><span class="input_description">Describe the desired action you would like the audience to take after watching your video.</span><br /><span class="chars_left">(500 characters remaining)</span>', 'campaign_subject', array('class'=>'span-8')); ?>
        </div>
        <div class="span-15 prepend-1 last append-bottom">
          <?= form_textarea(); ?>
        </div>
      </div>
    </div>
    <div class="right prepend-top">
      <a href="#" class="action large save">Save for later</a>
      <a href="#" class="action large confirm last">Confirm and pay</a>
    </div>
    <div class="span-24 section prepend-top">
      <div class="section-head span-24 append-bottom">
        <div class="contest-type span-3">
          <?= $type; ?> Contest
        </div>
        <div class="section-title">
          Contest Materials and Specifications
        </div>
      </div>
      <div class="section-body span-24 append-bottom">
        <div class="span-8 align-right">
          <?= form_label('Public Description of the Project<br /><span class="chars_left">(300 characters remaining)</span>', 'campaign_subject', array('class'=>'span-8')); ?>
        </div>
        <div class="span-15 prepend-1 last">
          <?= form_textarea(); ?>
        </div>
        <div class="span-8 align-right">
          <?= form_label('Public Description of the Project<br /><span class="chars_left">(300 characters remaining)</span>', 'campaign_subject', array('class'=>'span-8')); ?>
        </div>
        <div class="span-15 prepend-1 last">
          <?= form_textarea(); ?>
        </div>
        <div class="span-8 align-right">
          <?= form_label('Public Description of the Project<br /><span class="chars_left">(300 characters remaining)</span>', 'campaign_subject', array('class'=>'span-8')); ?>
        </div>
        <div class="span-15 prepend-1 last">
          <?= form_textarea(); ?>
        </div>
        <div class="span-8 align-right">
          <?= form_label('Brand Information<br /><span class="chars_left">(300 characters remaining)</span>', 'campaign_subject', array('class'=>'span-8')); ?>
        </div>
        <div class="span-15 prepend-1 last">
          <?= form_textarea(); ?>
        </div>
      </div>
    </div>
    <div class="right prepend-top">
      <a href="#" class="action large save">Save for later</a>
      <a href="#" class="action large confirm last">Confirm and pay</a>
    </div>
  <?= form_close(); ?>
</div>