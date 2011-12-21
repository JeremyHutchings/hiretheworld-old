<div id="feedback" class="span-15 container">
<?= form_hidden('username', $user->user_name) ?>
<?= form_hidden('thispage') ?>
<?= form_hidden('current_filter') ?>
<?= form_hidden('current_order') ?>
  <div class = "span-14 last frame append-bottom">
    <div class = "span-7 last">
      <? $feedback = $user->feedbackFull() ?>
      <? if(empty($feedback)): ?>
        <div class ="span-7 header-lg append-bottom">Feedback Average
        </div>
        <div class='span-7 last'>
          This user has not received any feedback.
        </div>
      <? else: ?>
        <div class ="span-7 last append-bottom">
          <div class = "header-lg span-7">Feedback Average</div>
          Based on 
          <?= $numberOfActivities ?> review<?=($numberOfActivities>1)?'s':''?>.
        </div>
        <div class='span-7 last'>
          <? foreach ($feedback as $cur): ?>
            <div itemscope="itemscope" itemtype="http://schema.org/AggregateRating" class="span-7 last">
              <div itemprop="name" class="span-3 last"><?= _htmltransform($cur->name) ?></div>
              <div class="span-3 align-right"><?= starRating(round($cur->value)) ?></div>
              <meta itemprop="ratingValue" content="<?= round($cur->value) ?>" />
              <meta itemprop="bestRating" content="5" />
              <meta itemprop="reviewCount" content="<?= round($cur->rating_count) ?>" />
            </div>
          <? endforeach ?>
        </div>
      <? endif ?>
    </div>
    <div class="span-7 last">
      <div class="span-4 last">Member Since</div>
      <div class="span-3 last">&nbsp;<?= dateShort($user->registration_date) ?></div>
      <hr>
      <div class="span-4 last">Last Worked</div>
      <div class="span-3 last">&nbsp;<?= dateShort($user->last_active) ?></div>
      <hr>
      <div class="span-4 last">Contest Participated In</div>
      <div class="span-3 last">&nbsp;<?= $dt_user->numberOfTourneysParticipated() ?></div>
      <hr>
      <div class="span-4 last">Contests Won</div>
      <div class="span-3 last">&nbsp;<?= $dt_user->numberOfTourneysWon() ?></div>
      <hr>
      <div class="span-4 last">Completed Assignments</div>
      <div class="span-3 last">&nbsp;<?= $fr_user->numberOfAssignments('completed') ?></div>
      <hr>
      <div class="span-4 last">Active Assignments</div>
      <div class="span-3 last">&nbsp;<?= $fr_user->numberOfAssignments('in progress') ?></div>
      <hr>
      <div class="span-4 last">Total Earned</div>
      <div class="span-3 last">&nbsp;<?= money($user->totalEarned()) ?></div>
    </div>
  </div>

  <div class="span-14" id="list">
    <?
      // include the first page in the original render instead of
      // pulling it in through ajax
      $update_data['embedded'] = true;
      $this->load->view($update_view, $update_data);
    ?>
  </div>
</div>

