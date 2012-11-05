<? $feedback = $user->feedbackFull() ?>
<? $score = $user->feedbackScore('client') ?>
<div class="" id="profile-feedback-infobox">

  <div class="info-container" id="avg-rating">
    <div>Average Rating:</div>
    <div id="stars">
      <? if($score > 0): ?>
        <div><?= $score ?></div>
        <a id="feedback-link" href="#"><small><?= $numberOfActivities ?> customer review<? if ($numberOfActivities > 1): echo 's'; endif; ?></small></a>
      <? else: ?>
        Unrated
      <? endif ?>
    </div>
  </div>

  <div class="info-container" id="love">
    <div>Love:</div>
    <div id="hearts"><?= $user->earnStats('d')->count ?></div>
  </div>

  <div class="info-container" id="contests-won">
    <div>Contests Won:</div>
    <div><?= $user->earnStats('d')->count ?></div>
  </div>

  <div class="info-container" id="design-entries">
    <div>Design Entries:</div>
    <div><?= $dt_user->numberOfEntries() ?></div>
  </div>

  <div class="info-container" id="total-earned">
    <div>Total Earned:</div>
    <div><?= money($user->earnStats('d')->total) ?></div>
  </div>
</div>

