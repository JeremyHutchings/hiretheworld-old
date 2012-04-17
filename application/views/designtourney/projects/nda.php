<div id="header-yellow">
	<div class="container">
		<h1>This contest is private</h1>
	</div>
</div>
<div id="content">
  <div class="container">
		<div class="span-24 last prepend-top">
			Before you can participate in this design contest, you need to read and agree to the employer's non-disclosure agreement (NDA). After you read it, it's easy: just click "I ACCEPT". Remember that once you sign the NDA, you agree not to talk about this project with anyone else and also agree not to display any of the work you submit to this contest anywhere.
		</div>

		<div class="span-24 last">
			<form id="nda-form" action="<?= site_url('designtourney/projects/signNDA') ?>" method="post">
				<div class="span-12">
					<?= form_label('I agree to the employer\'s Non Disclosure Agreement','user_agreement') ?>
					<br />
					<a href="<?= site_url('designtourney/projects/viewNDA/'.$project->id) ?>">View the NDA Agreement</a>
				</div>
				<div class="span-12 last">
					<?= form_checkbox(array('name'=>'user_agreement','id'=>'user_agreement','value'=>'1','checked'=>false,'class'=>'required')) ?>
				</div>
				<div class="span-24 align-right last">
					<a href="#" class="action" id="submit-nda">I ACCEPT</a>
				</div>
				<?= form_hidden('id',$project->id) ?>
			</form>
		</div>
	</div>
</div>
