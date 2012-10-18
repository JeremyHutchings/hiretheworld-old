<? $feedback = $user->feedbackFull() ?>
<div class ="span-6 right feedback dark-grey frame append-bottom" id="right-header">

  <div class="span-3 align-center" id="contests-won">
    <div class="span-3 bold header-lg">Contests Won</div>
    <div class="span-3 bold header-xlg"><?= $user->earnStats('d')->count ?></div>
  </div>

  <div class="span-3 align-center last" id="">
    <div class="span-3 bold header-lg">Feedback</div>
    <div class="span-3 bold header-xlg">
      <? if(!empty($feedback)): ?>
        <? $stars = 0 ?>
        <div class = "span-3 hidden star-ratings">
          <? foreach ($feedback as $cur): ?>
            <div itemscope="itemscope" itemtype="http://schema.org/AggregateRating" class="span-7 last">
              <div itemprop="name" class="span-3 last"><?= _htmltransform($cur->name) ?></div>
              <div class="span-3 align-right"><?= starRating(round($cur->value)) ?></div>
              <? $stars += $cur->value ?>
              <meta itemprop="ratingValue" content="<?= round($cur->value) ?>" />
              <meta itemprop="bestRating" content="5" />
              <meta itemprop="reviewCount" content="<?= round($cur->rating_count) ?>" />
            </div>
          <? endforeach ?>
        </div>
        <? if(count($feedback) > 0): ?>
          <div class="span-3 align-right detail-star-rating"><?= starRating(round($stars/count($feedback))) ?></div>
        <? else: ?>
          <div class="span-3 align-right detail-star-rating"><?= starRating(0) ?></div>
        <? endif ?>
      <? endif ?>
    </div>
  </div>

  <div class="span-3 align-center" id="">
    <div class="span-3 bold header-lg">Design Entries</div>
    <div class="span-3 bold header-xlg">117</div>
  </div>

  <div class="span-3 align-center last" id="">
    <div class="span-3 bold header-lg">Total Earned</div>
    <div class="span-3 bold header-xlg"><?= money($user->totalEarned()) ?></div>
  </div>
</div>

<p id="last-seen">Last Seen: <abbr class="timeago" title="<?= $user->last_active ?>"><?= $user->last_active ?></abbr></p>
<p id="member-since">Member Since: <?= dateShort($user->registration_date) ?></p>