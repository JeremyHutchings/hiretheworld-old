<div id="browse">
	<div id="content" class="container prepend-top">
		<div class="span-6">
			<? if(!$ajax): ?>
				<? $this->load->view('users/browse-filter') ?>
			<? endif ?>
		</div>
		<h1>Browse Freelancers</h1>
		<div class="span-18 last" id="user-list">
			<? if($this->pagination->total_rows > 1): ?>
				<div class="pagination right"><?= $this->pagination->create_links(); ?></div>
			<? endif ?>
			<?= form_hidden('page_number',$page_number) ?>
			<?= form_hidden('filter_name',$filter_name) ?>
			<? foreach ($users as $user): $user = $userObject->read($user->user_id) ?>
		      <div class="span-18">
		        <?=getBrowseProfile($user) ?>
		      </div>
		    <? endforeach ?>
		    <? if($this->pagination->total_rows > 1): ?>
		    	<div class="pagination right"><?= $this->pagination->create_links(); ?></div>
		    <? endif ?>
		</div>
	</div>
</div>