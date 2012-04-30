<?if( isset($entries) ) : ?>
  <? $rate_link = hot_or_not_share($project, $code) . $entries[0]->id ?>
  <div class="pagination right append-bottom prepend-top"><?= $this->pagination->create_links() ?></div>
  <div class="entries-container">
    <? $count = 1 ?>
    <? foreach($entries as $entry) : ?>
      <? $entryObject->load($entry) ?>
      <? if ( $count == 8 && $is_preview ) : ?>
        <a href="<?= $rate_link ?>" class="multi-click js-start-rating-btn action big-start-rating">Start<br />Rating</a>
      <? endif ?>
        <div class="entry">
          <a href="<?= hot_or_not_share($project, $code) . $entryObject->id ?>" ><img src="<?= $entryObject->file()->thumb() ?>" /></a>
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
      <? $count++; ?>
    <? endforeach ?>
  </div>
  <div class="pagination right append-bottom prepend-top"><?= $this->pagination->create_links() ?></div>
<?endif?>