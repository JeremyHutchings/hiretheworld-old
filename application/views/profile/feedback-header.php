<? $feedback = $user->feedbackFull() ?>
<div class="" id="profile-feedback-infobox">

  <div class="info-container" id="stars">
    <div class="">Feedback:</div>
    <div class="">
      <? if(!empty($feedback)): ?>
        <? $stars = 0 ?>
        <div class="hidden star-ratings">
          <? foreach ($feedback as $cur): ?>
            <div itemscope="itemscope" itemtype="http://schema.org/AggregateRating" class="span3">
              <div itemprop="name" class="span3"><?= _htmltransform($cur->name) ?></div>
              <div class=""><?= starRating(round($cur->value)) ?></div>
              <? $stars += $cur->value ?>
              <meta itemprop="ratingValue" content="<?= round($cur->value) ?>" />
              <meta itemprop="bestRating" content="5" />
              <meta itemprop="reviewCount" content="<?= round($cur->rating_count) ?>" />
            </div>
          <? endforeach ?>
        </div>
        <? if(count($feedback) > 0): ?>
          <div class=" detail-star-rating"><?= starRating(round($stars/count($feedback))) ?></div>
        <? else: ?>
          <div class=" detail-star-rating"><?= starRating(0) ?></div>
        <? endif ?>
      <? endif ?>
      <a id="feedback-link" href="#"><small><?= $numberOfActivities ?> customer review<? if ($numberOfActivities > 1): echo 's'; endif; ?></small></a>
    </div>
  </div>

  <div class="info-container" id="contests-won">
    <div class="">Contests Won:</div>
    <div class=""><?= $user->earnStats('d')->count ?></div>
  </div>

  <div class="info-container" id="design-entries">
    <div class="">Design Entries:</div>
    <div class="">117</div>
  </div>

  <div class="info-container" id="total-earned">
    <div class="">Total Earned:</div>
    <div class=""><?= money($user->totalEarned()) ?></div>
  </div>
</div>

