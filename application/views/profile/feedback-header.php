<? $feedback = $user->feedbackFull() ?>
<div class="feedback" id="profile-feedback-infobox">

  <div class="" id="">
    <div class="">Feedback:</div>
    <div class="span3 align-right">
      <? if(!empty($feedback)): ?>
        <? $stars = 0 ?>
        <div class="span3 hidden star-ratings">
          <? foreach ($feedback as $cur): ?>
            <div itemscope="itemscope" itemtype="http://schema.org/AggregateRating" class="span3">
              <div itemprop="name" class="span3"><?= _htmltransform($cur->name) ?></div>
              <div class="span-3 align-right"><?= starRating(round($cur->value)) ?></div>
              <? $stars += $cur->value ?>
              <meta itemprop="ratingValue" content="<?= round($cur->value) ?>" />
              <meta itemprop="bestRating" content="5" />
              <meta itemprop="reviewCount" content="<?= round($cur->rating_count) ?>" />
            </div>
          <? endforeach ?>
        </div>
        <? if(count($feedback) > 0): ?>
          <div class="span3 align-right detail-star-rating"><?= starRating(round($stars/count($feedback))) ?></div>
        <? else: ?>
          <div class="span3 align-right detail-star-rating"><?= starRating(0) ?></div>
        <? endif ?>
      <? endif ?>
      <a id="feedback-link" href="#"><small>4 customer reviews</small></a>
    </div>
  </div>

  <div class="" id="contests-won">
    <div class="">Contests Won:</div>
    <div class=""><?= $user->earnStats('d')->count ?></div>
  </div>

  <div class="" id="">
    <div class="">Design Entries:</div>
    <div class="">117</div>
  </div>

  <div class="" id="">
    <div class="">Total Earned:</div>
    <div class=""><?= money($user->totalEarned()) ?></div>
  </div>
</div>

<p id="last-seen">Last Seen: <abbr class="timeago" title="<?= $user->last_active ?>"><?= $user->last_active ?></abbr></p>
<p id="member-since">Member Since: <?= dateShort($user->registration_date) ?></p>
