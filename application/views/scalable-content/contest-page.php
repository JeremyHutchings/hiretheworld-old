<div id="contest-page" class="container">
  <div class="span-24">
    <h1><?=$category ?> Design Made Easy</h1>
    <p class="page-description"><em>Why rely on only one <?=strtolower($type) ?> designer for your project when you can have 1000's of <?=strtolower($type) ?> designers work on your <?=strtolower($category) ?> project?</em></p>

    <? if(!empty($main_contests)): ?>
      <h2>Example <?=$category ?> Contests</h2>
      <div id="main-contests" class="span-24 prepend-top">
        <? foreach ($main_contests as $index => $contest): ?>
          <?
            $contestObject->read($contest);
            if ($contestObject->has('see') || $contestObject->has('nda'))
            {
              continue;
            }

            $winners = $contestObject->getUniqueEntries();
          ?>
          <div class="span-24 main-contest">
            <div class="span-24">
              <?=getContestPosting($contestObject, 'large', site_url('how-it-works/contests-employers'))?>
            </div>
          </div>
        <? endforeach ?>
      </div>
    <? else: ?>
      <div id="examples" class="span-24">
        <div id="example-text">
          <div class="span-10"><h2>World Class Design at<br/><span class="yellow">Affordable Prices</span></h2></div>
          <div class="span-10 last v-divider"><p>Getting quality graphic design can be<br/>expensive - but it doesn't have to be - <br/>Our contests start at <span class="yellow">$265</span></p></div>
        </div>
      </div>
    <? endif ?>

    <div class="span-24 append-bottom credibility">
      <h2>What do you get when you use HiretheWorld for your <?=$category ?> project?</h2>
      <div class="span-8">
        <h4>Experience:</h4>
        <p class="number"><? include('mkt/static/includes/credibility_numbers/entries.txt') ?></p>
        <p>Designs Completed Total</p>
      </div>
      <div class="span-8 v-divider last">
        <h4>Choice:</h4>
        <p class="number"><? include('mkt/static/includes/credibility_numbers/entries-per-contest.txt') ?></p>
        <p>Average Designs/Contest</p>
      </div>
      <div class="span-8 v-divider last">
        <a href="<?=site_url('designtourney/projects/new') ?>" class="action large start-btn">Get Started Now</a>
      </div>
    </div>
    <hr>
    <div class="span-24 append-bottom">
      <h2>Other Design Contests</h2>
      <div class="span-16 last">
        <? $this->load->view('scalable-content/contest-keywords') ?>
      </div>
      <div class="span-7 v-divider last map">
        <h3>Designers in <strong class="number"><? include('mkt/static/includes/credibility_numbers/countries.txt') ?></strong> countries</h3>
        <img src="<?=site_url('mkt/images/home4/htw-users-chart.png') ?>" />
      </div>
    </div>
    <hr>
    <div class="span-24 append-bottom">
      <? $this->load->view('includes/featured-in') ?>
    </div>
    <hr>

    <? if(!empty($contests)): ?>
      <div id="contests" class="span-24 append-bottom">
        <h2><?=(empty($main_contests) ? '' : 'More ')?>Example Design Contests</h2>
        <? foreach ($contests as $index => $contest): ?>
          <?
            $contestObject->read($contest);
            if ($contestObject->has('see') || $contestObject->has('nda'))
            {
              continue;
            }
          ?>
          <div class="span-24 prepend-top">
            <?=getContestPosting($contestObject, 'small', site_url('how-it-works/contests-employers')) ?>
          </div>
        <? endforeach ?>
      </div>
    <? endif ?>

    <? $this->load->view('includes/did-you-know') ?>
  </div>
</div>