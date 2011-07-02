<? $this->load->view('contests/header') ?>
<div class="container prepend-top" id="submit-video">
<hr>
	<h1>
		Submit an Entry
	</h1>
	<div class="note prepend-top append-bottom">
		<p>
			A reminder to double check the instructions in the <a href="<?= HTW.'viral-contests/contests/brief'.$contest->id ?>">contest brief</a> before submitting to guarantee your entry approval!
		</p>
		<p>
			After you submit your entry, the employer will first approve the video before it becomes an official entry for the contest. This extra step is made to ensure that entries uploaded are appropriate for the intended audiences. If you are concerned about your entry being refused, you can choose to <a href="<?= HTW.'viral-contests/contests/submit-pitch'.$contest->id ?>">submit a pitch first.</a>
		</p>
		<p>
			You will receive a notification in your dashboard once your video has been approved, at which 
			point you can begin sharing your video to your family and friends!
		</p>
	</div>
	<div class="span-24 prepend-top">
		<form id="video-form" method="post" action="<?= HTW.'viral-contests/entries/getYoutubeCredits' ?>" enctype="multipart/form-data">
			<div class="span-24">
				<div class="span-4 append-1">
					<?= form_label('Title','title',array('class'=>'span-4 required')); ?>
					<p class="counter">
						60 characters left
					</p>
				</div>
				<?= form_input('title','','class="required span-8 limit" maxlength=60') ?>
			</div>
			<div class="span-24 prepend-top">
				<div class="span-4 append-1">
					<?= form_label('Description','description',array('class'=>'span-4 append-1 required', 'id'=>'description')); ?>
					<p class="counter" id="min75">
						Minimum 75 characters<br>
						Maximum 5000 characters
					</p>
				</div>
				<?= form_textarea('description','','id="special" class="required span-8"'); ?>
			</div>			
			<div class="span-24 prepend-top">
				<div class="span-4 append-1">
					<?= form_label('Tags','tags',array('class'=>'span-4 required')) ?>
					<p class="counter" id="min75">
						Maximum 500 characters
					</p>
				</div>
				<?= form_textarea('tags','','class="help required span-8" title="Please leave a comma between tags.<br> ie. Video Contest, Sports, Baseball,"') ?>
			</div>
			<div class="span-24 prepend-top">
				<div class="span-4 append-1">
					<?= form_label('Genre','genre',array('class'=>'span-4 required')) ?>
				</div>
				<?= form_dropdown('genre_id',$genres,'','class="required span-8"') ?>
			</div>
			<div class="span-24 prepend-top">
				<div class="span-4 append-1">
					<?= form_label('Rating','rating',array('class'=>'span-4 required')) ?>
				</div>
				<?= form_dropdown('rating_id',$ratings,'','class="required span-8"') ?>
			</div>
			<div class="span-24 prepend-top">
				<div class="span-4 append-1">
					<?= form_label('Upload File','video',array('class'=>'span-4 required')) ?>
				</div>
				<?= form_upload('file','','class="required" id="video-file"') ?>
				<div class="span-24"></div>
				<div class="span-8 prepend-5">
					The maximum video size that can be uploaded is 2GB. Don't worry, 
					if your video is selected as a winner and original or larger sized formats are required, 
					they will be transferred directly to the employer without this size cap. To see what 
					file formats we accept, 
					<a href="http://hiretheworld.zendesk.com/entries/20024977-what-kind-of-video-formats-are-accepted" target="_blank">click here</a>.
				</div>
			</div>
			<div class="span-24 prepend-top">
				<div class="span-4 append-1">
					<?= form_label('Upload Thumbnail Image','thumbnail',array('class'=>'span-4 required')) ?>
				</div>
				<?= form_upload('thumbnail','','class="required" id="thumbnail"') ?>
			</div>
			<div class="prepend-5 span-19 legal-agreement prepend-top push append-bottom">
				<div class="prepend-top">
					<?= form_checkbox('inc_animation', '', FALSE,'class="required"');?>
					<?= form_label('I have included the required HiretheWorld logo <span>**</span>','inc_animation',array('class'=>'small')) ?>
				</div>
				<div class="span-4 action prepend-top">
					<a href="#" class="action large" id="submit-form">Submit Entry</a>
				</div>
			</div>
			<div class="span-24 prepend-top">
				All <span>*</span> are required items before the submit entry button works.
				<br>
				<span>**</span> If the logo or animation is not included, your submission may be invalid.
			</div>
			<?= form_hidden('contest_id',$contest->id) ?>
			<?= form_hidden('user_id',$this->auth_user->id) ?>
		</form>
	</div>
</div>