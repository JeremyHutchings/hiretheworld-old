<div class="span-22 prepend-1 append-1 white-background last">
<form id="pdf-form" action="<?= site_url('idea-contests/entries/generatepdf') ?>" method="post" enctype="multipart/form-data">

	<div class="span-24">
	<?= form_label('Which entries would you like to include in the PDF file?','rating', array('class'=>'pdf-label')) ?>
	</div>
	<div class="input span-24">
		<div class="span-3">
			<?= form_label('5 Star','5_star',array('class'=>'pdf-label prepend-1')) ?>
		</div>
		<div class="span-1 last">
			<?= form_checkbox(array('name'=>'5_star','id'=>'5_star','value'=>5)) ?>
		</div>
	</div>
	<div class="input span-24">
		<div class="span-3">
			<?= form_label('4 Star','4_star',array('class'=>'pdf-label prepend-1')) ?>
		</div>
		<div class="span-1 last">
			<?= form_checkbox(array('name'=>'4_star','id'=>'4_star','value'=>4)) ?>
		</div>
	</div>
	<div class="input span-24">
		<div class="span-3">
			<?= form_label('3 Star','3_star',array('class'=>'pdf-label prepend-1')) ?>
		</div>
		<div class="span-1 last">
			<?= form_checkbox(array('name'=>'3_star','id'=>'3_star','value'=>3)) ?>
		</div>
	</div>
	<div class="input span-24">
		<div class="span-3">
			<?= form_label('2 Star','2_star',array('class'=>'pdf-label prepend-1')) ?>
		</div>
		<div class="span-1 last">
			<?= form_checkbox(array('name'=>'2_star','id'=>'2_star','value'=>2)) ?>
		</div>
	</div>
	<div class="input span-24">
		<div class="span-3">
			<?= form_label('1 Star','1_star',array('class'=>'pdf-label prepend-1')) ?>
		</div>
		<div class="span-1 last">
			<?= form_checkbox(array('name'=>'1_star','id'=>'1_star','value'=>1)) ?>
		</div>
	</div>
	<div class="input span-24">
		<div class="span-3">
			<?= form_label('Unrated','unrated',array('class'=>'pdf-label prepend-1')) ?>
		</div>
		<div class="span-1 last">
			<?= form_checkbox(array('name'=>'unrated','id'=>'unrated','value'=>1)) ?>
		</div>
	</div>
	<div class="span-24 title">
	<?= form_label('Select your firm logo','', array('class'=>'pdf-label')) ?>
	</div>
	<? foreach( $firm_logos as $logo ): ?>
	<div class="input span-24">
		<div class="span-1 last  prepend-1">
			<?= form_radio(array('name'=>'image','id'=>'image','value'=>$logo->image) ?>
		</div>
		<div class="span-21">
			<?= form_label('<a href="'.'firmlogos/'.$logo->image.'">'.$logo->name.'</a> [ <a href="'.site_url('idea-contests/projects/removeLogo/'.$project->id.'/'.$logo->image).'">delete</a> ]','image',array('class'=>'pdf-label')) ?>
		</div>
	</div>
	<? endforeach ?>
	<div class="input span-24">
		<div class="span-5">
			<?= form_label('Upload a new logo','upload',array('class'=>'pdf-label prepend-1')) ?>
		</div>
		<div class="span-1 last">
			<?= form_upload(array('type'=>'file','size'=>'76','name'=>'upload'),'Browse') ?>
		</div>
	</div>
</div>
<div class="blog-block span-24 last">
	<?= form_hidden('project_id',$project->id) ?>


	<div class="prepend-1 span-3">
<a class="action btn-generate" onclick="pdf.submit();return false;" href="#">generate</a>
</div>

</form>
</div>