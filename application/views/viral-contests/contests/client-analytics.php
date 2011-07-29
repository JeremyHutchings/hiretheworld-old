<? $this->load->view('contests/header') ?>
<div class="container prepend-top" id="client-analytics">
  <? $this->load->view('contests/admin-header') ?>
  <?= form_hidden('rank-analytics-url', site_url('viral-contests/contests/rankAnalytics')) ?>
  <?= form_hidden('view-analytics-url', site_url('viral-contests/contests/viewAnalytics')) ?>
  <div class="span-24 prepend-top">
    <h2 class="align-left">Contest Statistics</h2>
  </div>
  <? if ( $contest->has('videos', 'approved') > 0 ): ?>
    <div class="span-24 last align-right contest-datepickers">
      <?= form_input( array('class'=>'datepicker', 'name'=>'total_points_start', 'value'=>$contest->date('ul')) ) ?>
      to
      <?= form_input( array('class'=>'datepicker', 'name'=>'total_points_end', 'value'=>date('F j, Y')) ) ?>
    </div>
    <div class="span-24 chart-area" id="contest-chart"></div>
    <div class="span-24 last align-right views-datepickers">
      <?= form_input( array('class'=>'datepicker', 'name'=>'total_points_start', 'value'=>$contest->date('ul')) ) ?>
      to
      <?= form_input( array('class'=>'datepicker', 'name'=>'total_points_end', 'value'=>date('F j, Y')) ) ?>
    </div>
    <div class="span-24 chart-area" id="views-chart"></div>
    <div class="span-24 analytics-title">
      <h2 class="align-left">Virality Rank Statistics</h2>
    </div>
    <div class="span-24 append-bottom">
      <div class="span-24 last rank-stats append-bottom">
        <div class="span-2 last table-titles">
          <table class="span-2 last">
            <tr>
              <td class="weekly-winner-title">Weekly Winner</td>
            </tr>
            <tr>
              <td class="overall-winner-title">Overall Winner</td>
            </tr>
          </table>
        </div>
        <div class="span-22 portalBlock last">
          <? $week_width = 850 / $contest->duration('week', array('ul', 'tracking_period')) ?>
          <div class="portalHeader span-22 last weeks">
            <table>
              <tr>
                <? for( $week_number = 1; $week_number <= $contest->duration('week', array('ul_period','tracking_period')); $week_number++ ): ?>
                  <td style=" width: <?= round(870/$contest->duration('week',array('ul_period','tracking_period')),1) ?>px;">Week <?= $week_number ?></td>
                <? endfor ?>
              </tr>
            </table>
          </div>
          <div class="portalContent span-22 last">
            <table class="weekly-winners-row span-22 last">
              <tr>
                <? for( $week_number = 1; $week_number <= $contest->duration('week',array('ul_period','tracking_period')); $week_number++ ): $winner = $contest->weeklyWinner($week_number) ?>
                  <td style="width: <?= round(870/$contest->duration('week',array('ul_period','tracking_period')),1) ?>px;" class="weekly-winners">
                  <? if( $winner->exists() ): ?>
                    <a href="<?= HTW.'viral-contests/contests/entries/'.$contest->id.'#'.$winner->identifier ?>">
                      <img src="<?= $winner->thumbnail() ?>" />
                    </a>
                    <a href="<?= HTW.'freelancer-profile/'.$winner->user()->_html->user_name ?>">
                      <?= wordwrap($winner->user()->_html->user_name, 13, '<br/>', true) ?>
                    </a>
                  <? else: ?>
                    --
                  <? endif ?>
                  </td>
                <? endfor ?>
              </tr>
            </table>
            <table class="overall-winners-row">
              <tr>
                <? for( $week_number = 1; $week_number <= $contest->duration('week',array('ul_period','tracking_period')); $week_number++ ): ?>
                  <?
                    $date = strtotime( $contest->date('ul_period') );
                    $date = date('Y-m-d H:i:s', strtotime('+ '.$week_number.' weeks',$date));
                    $leader = $contest->leader($date);
                  ?>
                  <td style="width: <?= round(870/$contest->duration('week',array('ul_period','tracking_period')),1) ?>px;" class="overall-winners">
                    <? if( $date > $today ): ?>
                      --
                    <? elseif( $leader->exists() ): ?>
                      <img src="<?= $contest->leader($date)->thumbnail() ?>" />
                      <a href="<?= HTW.'freelancer-profile/'.$leader->user()->_html->user_name ?>"><?= wordwrap($leader->user()->_html->user_name, 13, '<br/>', true) ?></a>
                    <? else: ?>
                      --
                    <? endif ?>
                  </td>
                <? endfor ?>
              </tr>
            </table>
          </div>
        </div>
      </div>
      <div class="span-8">
        <span class="analytics-category">
          <img src="<?= site_url('application/images/viral-analytics-icons-countries.png') ?>" />
          Top Countries
        </span>
        <div class="portalBlock">
          <div class="portalHeader">
            <span class="rank-cell">Rank</span>
            <span class="name-cell">Country</span>
            <span class="number-cell">Views</span>
          </div>
          <div class="portalContent">
            <? $results = $contest->topCountries(); $c = 1;?>
            <? foreach( $results as $country=>$views ): ?>
              <div class="rank-cell cell-item"><?= $c++ ?></div>
              <div class="name-cell cell-item"><?= $country ?></div>
              <div class="number-cell cell-item"><?= $views ?></div>
            <? endforeach; ?>
          </div>
        </div>
      </div>
      <div class="span-8">
        <span class="analytics-category">
          <img src="<?= site_url('application/images/viral-analytics-icons-votes.png') ?>" />
          Top Client Rating
        </span>
        <div class="portalBlock">
          <div class="portalHeader">
            <span class="rank-cell">Rank</span>
            <span class="name-cell">Entry</span>
            <span class="number-cell">Rating</span>
          </div>
          <div class="portalContent">
            <? $results = $contest->topClientRating(); $c = 1;?>
            <? foreach( $results as $entry_array ): ?>
              <? foreach( $entry_array as $entry ): ?>
                <div class="rank-cell cell-item"><?= $c++ ?></div>
                <div class="name-cell cell-item">
                  <? $entry = $entryObject->load($entry) ?>
                  <a href="<?= HTW.'viral-contests/contests/entries/'.$contest->id.'#'.$entry->_html->identifier ?>">
                    <img src="<?= $entry->thumbnail() ?>" />
                  </a>
                  <a href="<?= HTW.'freelancer-profile/'.$entry->user()->_html->user_name?>">
                    <?= wordwrap($entry->user()->_html->user_name, 13, '<br/>', true) ?>
                  </a>
                </div>
                <div class="number-cell cell-item">
                  <img src="/application/images/stars/stars-<?= $entry->rating ?>.png" />
                </div>
              <? endforeach ?>
            <? endforeach; ?>
          </div>
        </div>
      </div>
      <div class="span-8 last">
        <span class="analytics-category">
          <img src="/application/images/viral-analytics-icons-commented.png" />
          Most Commented Videos
        </span>
        <div class="portalBlock">
          <div class="portalHeader">
            <span class="rank-cell">Rank</span>
            <span class="name-cell">Entry</span>
            <span class="number-cell">Comments</span>
          </div>
          <div class="portalContent">
            <? $results = $contest->mostCommentedVideos(); $c = 1;?>
            <? foreach( $results as $entry_array ): ?>
              <? foreach( $entry_array as $entry ): ?>
                <div class="rank-cell cell-item"><?= $c++ ?></div>
                <div class="name-cell cell-item">
                  <? $entry = $entryObject->load($entry) ?>
                  <a href="<?= HTW.'viral-contests/contests/entries/'.$contest->id.'#'.$entry->_html->identifier ?>">
                    <img src="<?= $entry->thumbnail() ?>" />
                  </a>
                  <a href="<?= HTW.'freelancer-profile/'.$entry->user()->_html->user_name?>">
                    <?= wordwrap($entry->user()->_html->user_name, 13, '<br/>', true) ?>
                  </a>
                </div>
                <div class="number-cell cell-item"><?= $entry->numberOfComments() ?></div>
              <? endforeach ?>
            <? endforeach; ?>
          </div>
        </div>
      </div>
      <div class="span-8">
        <span class="analytics-category">
          <img src="<?= site_url('application/images/viral-analytics-icons-views.png') ?>" />
          Top Views
        </span>
        <div class="portalBlock">
          <div class="portalHeader">
            <span class="rank-cell">Rank</span>
            <span class="name-cell">Entry</span>
            <span class="number-cell">Views</span>
          </div>
          <div class="portalContent">
            <? $results = $contest->topViews(); $c = 1;?>
            <? foreach( $results as $entry_array ): ?>
              <? foreach( $entry_array as $entry ): ?>
                <div class="rank-cell cell-item"><?= $c++ ?></div>
                <div class="name-cell cell-item">
                  <? $entry = $entryObject->load($entry) ?>
                  <a href="<?= HTW.'viral-contests/contests/entries/'.$contest->id.'#'.$entry->_html->identifier ?>">
                    <img src="<?= $entry->thumbnail() ?>" />
                  </a>
                  <a href="<?= HTW.'freelancer-profile/'.$entry->user()->_html->user_name?>">
                    <?= wordwrap($entry->user()->_html->user_name, 13, '<br/>', true) ?>
                  </a>
                </div>
                <div class="number-cell cell-item"><?= $entry->numberOfViews() ?></div>
              <? endforeach ?>
            <? endforeach; ?>
          </div>
        </div>
      </div>
      <div class="span-8">
        <span class="analytics-category">
          <img src="<?= site_url('application/images/viral-analytics-icons-shares.png') ?>" />
          Top Social Points
        </span>
        <div class="portalBlock">
          <div class="portalHeader">
            <span class="rank-cell">Rank</span>
            <span class="name-cell">Entry</span>
            <span class="number-cell">Points</span>
          </div>
          <div class="portalContent">
            <? $results = $contest->topSocial(); $c = 1;?>
            <? foreach( $results as $entry_array ): ?>
              <? foreach( $entry_array as $entry ): ?>
                <div class="rank-cell cell-item"><?= $c++ ?></div>
                <div class="name-cell cell-item">
                  <? $entry = $entryObject->load($entry) ?>
                  <a href="<?= HTW.'viral-contests/contests/entries/'.$contest->id.'#'.$entry->_html->identifier ?>">
                    <img src="<?= $entry->thumbnail() ?>" />
                  </a>
                  <a href="<?= HTW.'freelancer-profile/'.$entry->user()->_html->user_name?>">
                    <?= wordwrap($entry->user()->_html->user_name, 13, '<br/>', true) ?>
                  </a>
                </div>
                <div class="number-cell cell-item"><?= $entry->socialPoints( $entry->date, $today ) ?></div>
              <? endforeach ?>
            <? endforeach; ?>
          </div>
        </div>
      </div>
      <div class="span-8 last">
        <span class="analytics-category">
          <img src="<?= site_url('application/images/viral-analytics-icons-votes.png') ?>" />
          Top Feedback Points
        </span>
        <div class="portalBlock">
          <div class="portalHeader">
            <span class="rank-cell">Rank</span>
            <span class="name-cell">Entry</span>
            <span class="number-cell">Points</span>
          </div>
          <div class="portalContent">
            <? $results = $contest->topFeedback(); $c = 1;?>
            <? foreach( $results as $entry_array ): ?>
              <? foreach( $entry_array as $entry ): ?>
                <div class="rank-cell cell-item"><?= $c++ ?></div>
                <div class="name-cell cell-item">
                  <? $entry = $entryObject->load($entry) ?>
                  <a href="<?= HTW.'viral-contests/contests/entries/'.$contest->id.'#'.$entry->_html->identifier ?>">
                    <img src="<?= $entry->thumbnail() ?>" />
                  </a>
                  <a href="<?= HTW.'freelancer-profile/'.$entry->user()->_html->user_name?>">
                    <?= wordwrap($entry->user()->_html->user_name, 13, '<br/>', true) ?>
                  </a>
                </div>
                <div class="number-cell cell-item"><?= $entry->feedbackPoints($entry->date,$today) ?></div>
              <? endforeach ?>
            <? endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  <? else: ?>
    <span>There are currently no entries in your queue.</span>
  <? endif ?>
</div>
