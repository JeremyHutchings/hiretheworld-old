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
								<?= form_radio('video_type', 'no_preference', true); ?>
								No Preference
							</div>
							<div class="span-7 last">
								<?= form_radio('video_type', 'filmed', false); ?>
								<img src="<?= HTW.'application/images/video-type-fil.png'; ?>" />
								Filmed
							</div>
							<div class="span-7 last">
								<?= form_radio('video_type', 'animated', false); ?>
								<img src="<?= HTW.'application/images/video-type-ani.png'; ?>" />
								Animated
							</div>
							<div class="span-7 last">
								<?= form_radio('video_type', 'motion_typography', false); ?>
								<img src="<?= HTW.'application/images/video-type-typ.png'; ?>" />
								Motion Typography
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
								<div class="span-3">Prize 1</div>
								<div class="span-3 last"><?= form_input(array('name'=>'contest_prize', 'class'=>'span-3 last')); ?></div>
								<div class="span-3">Prize 2 (optional)</div>
								<div class="span-3 last"><?= form_input(array('name'=>'addit_prize_1', 'class'=>'span-3 last')); ?></div>
								<a href="#">(+) Add an award</a>
							</div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="right prepend-top">
      <a href="#" class="action large save">Save for later</a>
      <a href="#" class="action large confirm last">Continue to next step</a>
    </div>
  <?= form_close(); ?>
</div>