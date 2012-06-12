<div id="browse">
	<div id="content" class="container prepend-top">
		<div class="span-6">
			<? if(!$ajax): ?>
				<? $this->load->view('users/browse/browse-filter') ?>
			<? endif ?>
		</div>
		<div class="span-18 last" id="user-list">
			<? foreach ($users as $user): $user = $userObject->read($user->user_id) ?>
	      <div class="span-18">
	        <?= $user->getBrowseProfile() ?>
	      </div>
	    <? endforeach ?>
		</div>
	</div>
</div>