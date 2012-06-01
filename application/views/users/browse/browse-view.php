<div id="browse">
	<div id="content" class="container prepend-top">
		<div class="span-6">
			<? $this->load->view('users/browse/browse-filter') ?>
		</div>
		<div class="span-18 last">
			<? foreach ($users as $index => $user): $user = $userObject->read($user->id) ?>
	      <div class="span-18">
	        <?= $user->getMiniProfile(true, false) ?>
	      </div>
	    <? endforeach ?>
		</div>
	</div>
</div>