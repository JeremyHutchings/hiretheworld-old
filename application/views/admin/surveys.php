<div class="block-background span-24">
  <div class="prepend-1 prepend-top span-23 last">
	  <h1>Client Feedback</h1>
  </div>
  <? if( isset($date_start) and isset($date_end)): ?>
	<p class="font-dark prepend-1 span-23">Displaying projects for <strong> <?= format($date_start,'F Y') ?> </strong></p>
	<? $checked = ''; ?>
<? else: ?>
	<p class="font-dark prepend-1 span-23">Displaying all projects</p>
	<? $checked = 'checked="checked"'; ?>
<? endif ?>
<form method="post" action="<?= site_url('admin/surveys') ?>">
	<div class="font-dark prepend-1">All:
		<input type="checkbox" name="all" value="1" <?= $checked ?>/>
	</div>
	<div class="font-dark prepend-1">Month: 
		<select name="month">
		<? for($i=1; $i<=12; $i++): ?>
			<? if( $checked == '' and $i == format($date_start,'m') ) $selected = 'selected="selected"'; else $selected = ''; ?>
			<option value="<?= $i ?>" <?= $selected ?>> <?= date('F',mktime(0,0,0,$i,1,date('Y'))) ?> </option>
		<? endfor ?>
		</select>
	</div>
	<div class="font-dark prepend-1">Year: 
		<select name="year">
		<? for($i=date('Y')-10; $i<=date('Y'); $i++): ?>
		<? if( $checked == '' and $i == format($date_start,'Y') ) $selected = 'selected="selected"'; else $selected = ''; ?>
			<option value="<?= $i ?>" <?= $selected ?>> <?= date('Y',mktime(0,0,0,1,1,$i)) ?> </option>
		<? endfor ?>
		</select>
	</div>
	<input type="submit" name="submit" value="Submit" />
</form>
<form id="excel-clients-form" action="<?= site_url('admin/surveys/excel/') ?>" method="post">
	<input type="submit" name="export-clients" value="Export to Excel" />
</form>

  <? foreach($surveys as $survey): ?>
  <? $survey = $surveyObject->load($survey); ?>
  <div class="span-24">
      <div class="span-3 prepend-1">Project</div>
      <div class="span-20 last"><?= _htmltransform($survey->project()->name) ?></div>

      <div class="span-3 prepend-1"> Client</div>
      <div class="span-20 last"><?= _htmltransform($survey->project()->owner()->user_name) ?></div>
      
      <div class="span-3 prepend-1"> Address</div>
      <div class="span-20 last"><?= _htmltransform($survey->address()) ?></div>

      <div class="span-3 prepend-1">Feedback</div>
      <div class="span-20 last"><?= nl2br(_htmltransform($survey->feedback)) ?></div>
  </div>
  <hr />
<? endforeach ?>
</div>
