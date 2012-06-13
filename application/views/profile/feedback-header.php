<? $feedback = $user->feedbackFull() ?>
<div class ="span-6 right feedback" id="right-header">
  <div class = "span-6 header-lg" id="feedback-header">
    <div class = "left15">Feedback &#38; History</div>
  </div>
  <div class="span-6 left15" id="feedback-list">
    <? if(!empty($feedback)): ?>
      <div class="span-6 last left15">
        <div class='span-6 last'>
          <div class="span-3 bold last">Average Rating</div>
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
        </div>
      </div>
      <hr>
    <? endif ?>
    <div class="span-4 last bold">Number of Reviews</div>
    <div class="span-2 last align-right bold"><?= $numberOfActivities ?></div>
    <hr>
    <div class="span-4 last bold">Contests Won</div>
    <div class="span-2 last align-right bold"><?= $dt_user->numberOfTourneysWon() ?></div>
    <hr>
    <div class="span-4 last bold">Projects Completed</div>
    <div class="span-2 last align-right bold"><?= $fr_user->numberOfAssignments('completed') ?></div>
    <hr>
    <div class="span-3 last">Member Since</div>
    <div class="span-3 last align-right"><?= dateShort($user->registration_date) ?></div>
    <hr>
    <div class="span-3 last">Last Worked</div>
    <div class="span-3 last align-right">
      <? if(strtotime($user->lastWorked()) > 0) :?>
        <?= dateShort($user->lastWorked()) ?>
      <? else : ?>
        <?= $user->lastWorked() ?>
      <? endif ?>
    </div>
    <hr>
    <div class="span-4 last">Active Projects</div>
    <div class="span-2 last align-right"><?= $fr_user->numberOfAssignments('in-progress') + $fr_user->numberOfContracts('in-progress') ?></div>
    <hr>
    <div class="span-3 last">Total Earned</div>
    <div class="span-3 last align-right"><?= money($user->totalEarned()) ?></div>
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
</div>
