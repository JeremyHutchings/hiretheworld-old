<div id="contest-page" class="container">
  <div class="span-24">
    <h1><?=$category ?> Design Made Easy</h1>
    <p class="page-description"><em>Why rely on only one <?=strtolower($type) ?> designer for your project when you can have 1000's of <?=strtolower($type) ?> designers work on your <?=strtolower($category) ?> project?</em></p>

    <? if(!empty($main_contests)): ?>
      <h2>Example <?=$category ?> Contests</h2>
      <div id="main-contests" class="span-24 prepend-top">
        <? foreach ($main_contests as $index => $contest): $contestObject->read($contest)?>
          <? $winners = $contestObject->getUniqueEntries() ?>
          <div class="span-24 main-contest">
            <div class="span-24">
              <?=getContestPosting($contestObject, 'large')?>
            </div>
          </div>
        <? endforeach ?>
      </div>
    <? endif ?>

    <div class="span-24 append-bottom credibility">
      <h2>What do you get when you use HiretheWorld for your <?=$category ?> project?</h2>
      <div class="span-8">
        <h4>Experience</h4>
        <p class="number"><? include('mkt/static/includes/credibility_numbers/entries.txt') ?></p>
        <p>Designs Completed Total</p>
      </div>
      <div class="span-8 v-divider last">
        <h4>Choice</h4>
        <p class="number"><? include('mkt/static/includes/credibility_numbers/entries-per-contest.txt') ?></p>
        <p>Average Designs/Contests</p>
      </div>
      <div class="span-8 v-divider last">
        <a href="http://localhost/designtourney/projects/new/" class="action large start-btn">Get Started Now</a>
      </div>
    </div>
    <hr>
    <div class="span-24 append-bottom">
      <h2>Other Design Contests</h2>
      <div class="span-16 last">
        <? $this->load->view('scalable-content/contest-keywords') ?>
      </div>
      <div class="span-7 v-divider last map">
        <h3><a href="<?= site_url('browse/people') ?>">Designers in <strong class="number"><? include('mkt/static/includes/credibility_numbers/countries.txt') ?></strong> countries</a></h3>
        <a href="<?= site_url('browse/people') ?>"><img src="<?=site_url('mkt/images/home4/htw-users-chart.png') ?>" /></a>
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
        <? foreach ($contests as $index => $contest): $contestObject->read($contest)?>
          <div class="span-24 prepend-top">
            <?=getContestPosting($contestObject) ?>
          </div>
        <? endforeach ?>
      </div>
    <? endif ?>

    <div class="span-24 did-you-know">
      <h2>Did you know?</h2>
      <h3>Our clients use design contests for all of their graphic design needs, including:</h3>
      <table class="span-24">
        </tbody>
          <tr>
            <td id="logo-design">
              <a href="<?= site_url('logo-design') ?>"><b>Logo Design</b><img src="<?= site_url('mkt/images/how-it-works/did-you-know/did-you-know-logo.png') ?>" /></a>
            </td>
            <td id="web-design">
              <a href="<?= site_url('website-design') ?>"><b>Website Design</b><img src="<?= site_url('mkt/images/how-it-works/did-you-know/did-you-know-web.png') ?>" /></a>
            </td>
            <td id="stationery-design">
              <a href="<?= site_url('stationery-design') ?>"><b>Stationery Design</b><img src="<?= site_url('mkt/images/how-it-works/did-you-know/did-you-know-stationery.png') ?>" /></a>
            </td>
          </tr>
          <tr class="bottom">
            <td id="book-cover-design">
              <a href="<?= site_url('book-cover-design') ?>"><b>Book Cover Design</b><img src="<?= site_url('mkt/images/how-it-works/did-you-know/did-you-know-book.png') ?>" /></a>
            </td>
            <td id="print-design">
              <a href="<?= site_url('print-design') ?>"><b>Print Design</b><img src="<?= site_url('mkt/images/how-it-works/did-you-know/did-you-know-print.png') ?>" /></a>
            </td>
            <td id="packaging-design">
              <a href="<?= site_url('packaging-design') ?>"><b>Packaging Design</b><img src="<?= site_url('mkt/images/how-it-works/did-you-know/did-you-know-packaging.png') ?>" /></a>
            </td>
          </tr>
        </tbody>
      </table>
      <div id="other-designs">
        <a href=<?= site_url('browse/projects/DESIGN') ?>>Banner Ad Design</a>,
        <a href=<?= site_url('browse/projects/DESIGN') ?>>Twitter Page Design</a>,
        <a href=<?= site_url('browse/projects/DESIGN') ?>>Clothing Design</a>,
        <a href=<?= site_url('browse/projects/DESIGN') ?>>Button &amp; Icon Design</a>,
        <a href=<?= site_url('browse/projects/DESIGN') ?>>and more!</a>
      </div>
    </div>
  </div>
</div>