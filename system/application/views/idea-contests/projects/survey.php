<div class="err-msg span-24 last">
<?= validation_errors() ?>
</div>
<form id="survey-form" action="<?= HTW.'idea-contests/projects/processSurvey' ?>" method="post">
	<div class="span-22 prepend-1 font-dark last prepend-top">
		<p>Please fill out the information below to download your files:</p>
	</div>
  
  <div class="span-24 font-blue">
		<div class="span-5 prepend-1">
			<?= form_label('First Name','first_name') ?>
		</div>
		<div class="span-5 space last">
			<?= form_input('first_name',set_value('first_name')) ?>
		</div>
	</div>

 <div class="span-24 font-blue">
		<div class="span-5 prepend-1">
			<?= form_label('Last Name','last_name') ?>
		</div>
		<div class="span-5 space last">
			<?= form_input('last_name',set_value('last_name')) ?>
		</div>
	</div>

	<div class="span-24 font-blue">
		<div class="span-5 prepend-1">
			<?= form_label('Street Address','address') ?>
		</div>
		<div class="span-5 space last">
			<?= form_input('address',set_value('address')) ?>
		</div>
	</div>
	
	<div class="span-24 font-blue">
		<div class="span-5 prepend-1">
			<?= form_label('City','city') ?>
		</div>
		<div class="span-5 space last">
			<?= form_input('city',set_value('city')) ?>
		</div>
	</div>
	
	<div class="span-24 font-blue">
		<div class="span-5 prepend-1">
			<?= form_label('Province / State','state') ?>
		</div>
		<div class="span-5 space last">
			<?= form_input('state',set_value('state')) ?>
		</div>
	</div>
	
	<div class="span-24 font-blue">
		<div class="span-5 prepend-1">
			<?= form_label('Zip / Postal Code','zip_code') ?>
		</div>
		<div class="span-5 space last">
			<?= form_input('zip_code',set_value('zip_code')) ?>
		</div>
	</div>
	
	<div class="span-24 font-blue">
		<div class="span-5 prepend-1">
			<?= form_label('Country','country') ?>
		</div>
		<div class="span-5 space last">
			<?= form_input('country',set_value('country',$this->project->owner()->country()->name)) ?>
		</div>
	</div>
	
	<div class="span-24 font-blue">
		<div class="span-5 prepend-1">
			<?= form_label('How did you hear about us','referral_id') ?>
		</div>
		<div class="span-5 space last">
			<?= form_dropdown('referral_id',$referrals,set_value('referral_id')) ?>
		</div>
	</div>
	<div class="span-22 font-blue prepend-1">
		<div class="span-23 font-dark last">
			<p>We have integrated many client feedbacks into our site since launch. We appreciate any comment you may have for us.</p>
		</div>
		<?= form_label('Do you have any feedback for us?','feedback') ?>
	</div>
	<div class="span-7 space last prepend-1">
		<?= form_textarea('feedback',set_value('feedback')) ?>
	</div>
	<div class="span-24 last">
		<div class="content-button right">
			<?= form_hidden('project_id',$project->id) ?>
			<?= form_hidden('user_id',$project->owner()->id) ?>
			<a class="btn-post-comment" href="#" onclick="survey.submit();return false;"> </a>
		</div>  
  </div>
</form>
