<?
  $review_word = ($numberOfActivities > 1) ? 'reviews' : 'review';

  $score = $user->feedbackScore('provider');
  $review_type = "customer $review_word";

  // if there is no provider score, try to get score as employer
  if (empty($score))
  {
    $score = $user->feedbackScore('client');
    $review_type = "project $review_word";
  }
?>
<div id="profile-feedback-infobox">

  <div class="info-container" id="avg-rating">
    <div class="info-label">Average Rating:</div>
    <div id="stars">
      <? if($score > 0): ?>
        <div><?= starRating($score) ?></div>
        <a id="feedback-link" href="<?= site_url("profile/{$user->user_name}/feedback") ?>"><small><?= $numberOfActivities ?> <?= $review_type ?></small></a>
      <? else: ?>
        Unrated
      <? endif ?>
    </div>
  </div>

  <div class="info-container" id="love">
    <div class="info-label">Love:</div>
    <div id="hearts"><i class="icon-heart"></i> <?= Project_Love::countForUser($user->id) ?></div>
  </div>

  <div class="info-container" id="contests-won">
    <div class="info-label">Contests Won:</div>
    <div><?= $user->earnStats('d')->count ?></div>
  </div>

  <div class="info-container" id="design-entries">
    <div class="info-label">Design Entries:</div>
    <div><?= $dt_user->numberOfEntries(NULL, true, true) ?></div>
  </div>

  <div class="info-container" id="total-earned">
    <div class="info-label">Total Earned:</div>
    <div><?= money($user->earnStats('d')->total) ?></div>
  </div>
</div>

