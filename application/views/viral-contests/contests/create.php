<div id="header-yellow">
  <div class="container">
    <h1>Fill Out Your Contest Information</h1>
  </div>
</div>
<div id="content" class="container prepend-top">
  <img src="<?= site_url('application/images/brief-progressbar-step1.png'); ?>" />
  <?= form_open('viral-contests/contests/process', array('enctype'=>'multipart/form-data'), array('contest_type'=>$type)); ?>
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
          <?= form_input(array('name'=>'contest_name', 'class'=>'giant span-14 last')); ?>
        </div>
        <div class="span-24 append-bottom">
          <?= form_label('Contest Deadline', 'contest_deadline', array('class'=>'medium prepend-2 append-1 span-5')); ?>
          <?= form_input(array('name'=>'contest_deadline', 'class'=>'medium span-2 last')); ?>
          <span class="unit">days</span>
        </div>
        <div class="span-24 append-bottom prepend-top">
          <div class="span-7 prepend-third last">
            <div class="option">
              <?= form_label('Type of Video', 'video_type', array('class'=>'medium span-7')); ?>
							<div class="span-7 last">
								<?= form_radio('video_type', 'no_preference', true, 'class="span-2"'); ?>
								No Preference
							</div>
							<div class="span-7 last">
								<?= form_radio('video_type', 'filmed', false, 'class="span-2"'); ?>
								<img src="<?= HTW.'application/images/contest-winner-ribbon.png'; ?>" />
								Filmed
							</div>
							<div class="span-7 last">
								<?= form_radio('video_type', 'animated', false, 'class="span-2"'); ?>
								<img src="<?= HTW.'application/images/contest-winner-ribbon.png'; ?>" />
								Animated
							</div>
							<div class="span-7 last">
								<?= form_radio('video_type', 'motion_typography', false, 'class="span-2"'); ?>
								<img src="<?= HTW.'application/images/contest-winner-ribbon.png'; ?>" />
								Motion Typography
							</div>
            </div>
          </div>
          <div class="span-7 prepend-1 last">
            <div class="option">
							<?= form_label('Length of Video', 'video_length', array('class'=>'medium span-7')); ?>
							<div class="slider prepend-1 span-5">
								Drag the slider:
								<div id="video-length-slider" class="span-5 prepend-top"></div>
								<div class="digital">00:30</div>
							</div>
            </div>
          </div>
          <div class="span-7 prepend-1 last">
            <div class="option">
							<?= form_label('Your Budget', 'contest_budget', array('class'=>'medium span-7')); ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  <?= form_close(); ?>
</div>