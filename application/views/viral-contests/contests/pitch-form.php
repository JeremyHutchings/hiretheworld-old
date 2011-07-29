<? $this->load->view('contests/header') ?>
<div class="container prepend-top" id="submit-pitch">
	<hr/>
	<h2 class="align-left">Submit a Pitch</h2>
	<div class="note prepend-top append-bottom">
		<div class="append-bottom">
			A pitch is your opportunity to sell the employer on your video concept.
      It is not a requirement to send a pitch before <a href="<?= site_url('viral-contests/contests/upload-entry/'.$contest->id) ?>" target="_blank">submitting a video entry,</a> but you may find it beneficial to run through your concept with the employer if you are concerned about your entry being refused.
      Employers are not required to provide feedback to every pitch so make it short and sweet!
    </div>
	</div>
	<div class="span-24 prepend-top">
    <?= form_open( site_url('viral-contests/contests/processPitch'), array('enctype'=>'multipart/form-data', 'id'=>'vpitch-form') ) ?>
			<div class="span-24">
				<div class="span-4 append-1">
					<?= form_label('Title','title',array('class'=>'span-4 required')) ?>
					<p class="counter">
						75 characters left
					</p>
				</div>
				<?= form_input('title','','class="help required span-8 limit" maxlength="75" title="A catchy title for your concept will attract	 the employer more and increase your chances of some quality feedback!"') ?>
			</div>
			<div class="span-24 last">
				<div class="span-4 append-1">
					<?= form_label('Description','description',array('class'=>'span-4 required')) ?>
					<p class="counter span-4">1000 characters left</p>
				</div>
				<?= form_textarea('description','','class="help limit required span-8" maxlength="1000" title="This should be a brief and concise description of your video concept. If you wish to include a script or other materials, please attach it below. You only have 1000 characters, use them wisely!"') ?>
			</div>
			<div class="span-24 last prepend-top">
				<div class="span-4 append-1">
					<?= form_label('Video Specs','specs',array('class'=>'span-4')) ?>
				</div>
				<? foreach( $spec_categories as $category ): $category = $categoryObject->load($category) ?>
					<div class="category">
						<strong class="category-label"><?= $category->_html->name ?></strong>
						<? foreach( $category->videoSpecs() as $spec ): $spec = $specObject->load($spec) ?>
							<div class="span-4">
								<?= form_checkbox( array('name'=>'specs[]','id'=>'specs-'.$spec->id), $spec->id, false) ?>
								<?= form_label($spec->_html->name, 'specs-'.$spec->id, array('style'=>'font-size:13px') ) ?>
							</div>
						<? endforeach ?>
					</div>
				<? endforeach ?>
			</div>
			<div class="span-24 last prepend-top">
				<div class="span-4 append-1">
					<?= form_label('Upload File','file',array('class'=>'span-4')) ?>
				</div>
				<?= form_upload('file') ?>
			</div>
			<div class="span-24 prepend-top">
				<div class="span-4 append-1">
					<?= form_label('Additional URLs','additional_info',array('class'=>'span-4')) ?>
				</div>
				<?= form_textarea('additional_info','','class="help span-8" title="You can provide samples of work you\'ve done in the past, scripts of your video concept, or even a one minute video pitch!"') ?>
			</div>
			<div class="prepend-5 span-19 legal-agreement prepend-top">
				<?= form_checkbox(array('name'=>'agree','id'=>'agree'),'',false,'class="required"') ?>
				<?= form_label('I have read, understood and agree to the <a href="#dont-have-this-yet">terms of use, official rules, and submission agreement</a> <span>*</span>','agree',array('class'=>'small')) ?>
			</div>
			<div class="prepend-5 span-4 action prepend-top append-bottom">
				<a href="#" class="action large" id="submit-form">
					Submit Pitch
				</a>
			</div>
			<div class="span-24 prepend-top">
				All <span>*</span> are required items before the submit pitch button works.
			</div>
			<?= form_hidden('contest_id', $contest->id) ?>
		</form>
	</div>
</div>