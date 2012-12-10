<?if( isset($entries) ) : ?>
  <? $rate_link = hot_or_not_share($project, $code) . $entries[0]->id ?>
  <div class="entries-container">
    <? foreach($entries as $entry) : ?>
      <? $entryObject->load($entry) ?>
      <div class="entry">
        <a <?= ($is_preview) ? 'class="js-start-rating-btn"' : '' ?> href="<?= hot_or_not_share($project, $code) . $entryObject->id ?>" ><img src="<?= $entryObject->file()->thumb() ?>" /></a>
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
  <div class="pagination pagination-centered">
    <?= $this->pagination->create_links() ?>
  </div>
<?endif?>