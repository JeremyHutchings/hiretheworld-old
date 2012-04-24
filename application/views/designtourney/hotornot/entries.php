<?if( isset($entries) ) : ?>
  <div class="pagination right append-bottom prepend-top"><?= $this->pagination->create_links() ?></div>
  <div class="entries-container">
    <? foreach($entries as $entry) : ?>
      <? $entryObject->load($entry) ?>
      <div class="entry">
        <a href="<?= site_url('designtourney/hotornot/' . $project->id . '/' . $code . '/' . $entryObject->id) ?>" ><img src="<?= $entryObject->file()->thumb() ?>" /></a>
        <? $userVote = $entryObject->userVote($voter['user']) ?>
        <? if( $userVote ) : ?>
          <? $avg_votes = $entryObject->getAverageVoteRating() ?>
          <div class="rating">
            <div class="user-rating"><?= $userVote->rating ?></div>
            <div class="average-rating"><?= round($avg_votes->avg, 1) ?></div>
          </div>
        <? else : ?>
          <div class="unrated"><strong>unrated</strong></div>
        <? endif ?>
      </div>
    <? endforeach ?>
  </div>
  <div class="pagination right append-bottom prepend-top"><?= $this->pagination->create_links() ?></div>
<?endif?>