<div class="err-msg span-24 last">
<?= validation_errors() ?>
<?= $error ?>
</div>
<link rel="stylesheet" href="<?= '/system/application/css/projects/view.css' ?>" type="text/css"/>
<link rel="stylesheet" href="<?= '/system/application/css/entries/entry.css' ?>" type="text/css"/>

<div class="entries-list white-background span-24 last">
<formaction="<?= HTW.'designtourney/project/process/upload' ?>" method="post" enctype="multipart/form-data"  id="form-form">

	<? if(count($won_entries) > 0): ?>
		<?
      $bucket = $this->project->thumbsBucket('small');
      $container = $this->config->item('container_bucket');
    ?>
    <div class="span-24">
      <div class="span-8">
    		<?= form_label('Which entry are you uploading files for?','entry', array('class'=>'font-dark')) ?>
      </div>
      <div class="span-15 last">
				<? foreach($won_entries as $winning_entry): ?>
					<? $entry = $entryObject->load($winning_entry); ?>
          
          <img src="<?= get_link($container,$bucket.'/'.$entry->name()); ?>" />
          <?= form_radio('picked_entry', $winning_entry->id); ?>
          <? //form_upload(array('size'=>'76','name'=>'file')) ?>
        <? endforeach ?>
      </div>
    </div>
	<? endif ?>
  <div class="span-24">
    <div class="span-8">
	<?= form_label('Upload your winning entry','name', array('class'=>'font-dark')) ?>
    <span class="font-dark">The only accepted format is a zip file</span>
    </div>
    <div class="span-15 last">
    <?= form_upload(array('size'=>'76','name'=>'file')) ?>
    </div>
  </div>
  
  <div class="span-24">
    <div class="span-21" style="margin-left:20px;">
	<?= form_label('I Accept the "AGREEMENT OF DESIGN TRANSFER OF RIGHTS" Contract','accept', array('class'=>'font-dark span-16')) ?>
	<div class="span-5" style="text-align:left">
		<a href="<?= '/system/application/contracts/designtourney-contract-'.$winning_entry->id.'.pdf' ?>">Preview</a>
	</div>
    </div>
    <div class="span-1 last">
    <?= form_checkbox('accept','1',set_checkbox('accept','1')) ?>
    </div>
  </div>

    <?= form_hidden('project_id',$project->id) ?>
	<?= form_hidden('uploaded','1') ?>
   
    
    <div class="append-1 span-24 last">
    <div class="content-button right"><a class="btn-submit" href="#" onclick="form.submit();return false;"> </a></div>
    </div>
  

</form>
  </div>








