<? $feedback = $user->feedbackFull() ?>
<div class ="span-6 right feedback dark-grey frame" id="right-header">

  <div class="span-3 align-center" id="contests-won">
    <div class="span-3 bold header-lg">Contests Won</div>
    <div class="span-3 bold header-xlg"><?= $user->earnStats('d')->count ?></div>
  </div>

  <div class="span-3 align-center last" id="">
    <div class="span-3 bold header-lg">Feedback</div>
    <div class="span-3 bold header-xlg">
      <? if(!empty($feedback)): ?>
        <? $stars = 0 ?>
        <div class = "span-7 hidden star-ratings">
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

<!--

    <div class="span-3 last">Member Since</div>
    <div class="span-3 last align-right"></div>
    <hr>
    <div class="span-3 last">Last Worked</div>
    <div class="span-3 last align-right">
      <? if(strtotime($user->lastWorked()) > 0) :?>
        <?= dateShort($user->lastWorked()) ?>
      <? else : ?>
        -
      <? endif ?>
    </div>
    <hr>
    <div class="span-4 last">Active Projects</div>
    <div class="span-2 last align-right"><?= $fr_user->numberOfAssignments('in-progress') + $fr_user->numberOfContracts('in-progress') ?></div>
    <hr>
    <div class="span-3 last">Total Earned</div>
    <div class="span-3 last align-right"></div>
    <hr>
    <div class="span-3 last">Total Spent</div>
    <div class="span-3 last align-right"><?= money($user->totalSpent()) ?></div>
  </div>
  <? if($numberOfActivities > 0 || $edit): ?>
    <div class="span-6 align-right last">
      <a href="#"  class = "view-tabs" id = "feedback">
        View All Feedback &#38; History
      </a>
    </div>
  <? endif ?>

-->

</div>

<p id="last-seen">Last Seen: </p>
<p id="member-since">Member Since: <?= dateShort($user->registration_date) ?></p>