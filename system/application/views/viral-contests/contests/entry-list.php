<div class="span-8 portalBlock last">
	<div class="span-8 portalHeader last">
		<span>View more videos in this contest:</span>
	</div>
	<div class="span-8 pagination last links">
		<?= $this->pagination->create_links(); ?>
	</div>
	<div class="span-8 last portalContent">
		<? foreach($entries as $entry): $entry = $entryObject->load($entry) ?>
		<? list($width, $height) = getimagesize($entry->thumbnail());?>
			<div class="span-4 last preview">
				<div class="hover-info span-4 last">
					<strong><?= $entry->title ?></strong>
					<br />
					Rank: <?= $entry->viralRank() ?>
					<br />
					<?= $entry->user()->user_name ?>
				</div>
				<div class="now-playing span-4 last">
					Now Playing
				</div>
				<img src="<?= $entry->thumbnail() ?> " class="preview" alt="<?= $entry->identifier ?>" title="<?= $entry->title ?>"/>
				<?= form_hidden('rank',$entry->viralRank()) ?>
				<?= form_hidden('rating',$entry->rating) ?>
				<?= ($this->auth_user->owns( $entry->contest() ))? form_hidden('allow_rating',1) : form_hidden('allow_rating',0) ?>
				<?= form_hidden('date',date("F j, Y ", strtotime($entry->date))) ?>
				<?= form_hidden('user',$entry->user()->user_name) ?>
				<?= form_hidden('views',$entry->numberOfViews()) ?>
				<?= form_hidden('comments',$entry->numberOfComments()) ?>
				<?= form_hidden('entry_id',$entry->id) ?>
				<?= form_hidden('public_vote',$entry->publicVote($this->auth_user, $this->session->userdata('ip_address'))->rating) ?>
				<?= form_hidden('facebook-share-url',shorten( $entry->shareUrl('facebook.com')->url) ) ?>
				<?= form_hidden('email-share-url',shorten( $entry->shareUrl('email')->url) ) ?>
				<?= form_hidden('other-share-url',shorten( $entry->shareUrl('other')->url) ) ?>
				<?= form_hidden('enable-charts',time_compare( date('Y-m-d'), '>', strtotime( $entry->date.' +1 day' ) ) ) ?>
			</div>
		<? endforeach; ?>
	</div>
</div>
