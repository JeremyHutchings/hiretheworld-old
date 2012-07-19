<div id="seo-page" class="container">
  <div class="span-24">
    <h1>Get your<?=(empty($geographic) ? '' : ' '.ucwords(strtolower($geographic))).(empty($niche) ? '' : ' '.ucwords(strtolower($niche))).(empty($type) ? '' : ' '.ucwords(strtolower($type))) ?> design!</h1>
    <p><em>Why rely on only one graphic designer for your design when you can have 1000's of designers work on your project?</em></p>
    <div id="main-contests" class="span-24 prepend-top append-bottom">
      <? foreach ($main_contests as $index => $contest): $contestObject->read($contest)?>
        <? $winners = $contestObject->getUniqueEntries() ?>
        <div class="span-24 main-contest">
          <div class="span-24">
            <?=getPosting($contestObject->systemproject(), false) ?>
          </div>
          <div class="span-24">
            <? foreach ($winners as $winner): ?> 
              <? if(!empty($winners)): ?>
                <? $entryObject->read($winner->id) ?>
                <img src="<?= $entryObject->file()->thumb() ?>" width="220" height="220"/>
              <? endif ?> 
            <? endforeach ?>
          </div>
        </div>
      <? endforeach ?>
    </div>

    <div class="span-24 prepend-top append-bottom">
      <div class="span-8">
        <span>Experience</span>
        <span><? include('mkt/static/includes/credibility_numbers/entries.txt') ?></span>
        <span>Designs Completed Total</span>
      </div>
      <div class="span-8">
        <span>Choice</span>
        <span><? include('mkt/static/includes/credibility_numbers/entries-per-contest.txt') ?></span>
        <span>Average Designs/Contests</span>
      </div>
      <div class="span-8 last">
        <a href="http://localhost/designtourney/projects/new/" class="action large">Get Started Now</a>
      </div>
    </div>

    <div class="span-24 prepend-top append-bottom">
      <div class="span-16">
        <ul class="tagcloud">
          <? foreach ($keywords as $url => $text): ?>
            <li><a class="taglink" href="<?=site_url('scalable_content/contestPage/'.$url) ?>">
                  <?=$text ?> Design
                </a></li>
          <? endforeach ?>
        </ul>
      </div>
      <div class="span-8 last">
        <h3><a href="<?= site_url('browse/people') ?>">Freelancers in <strong class="number"><? include('mkt/static/includes/credibility_numbers/countries.txt') ?></strong> countries</a></h3>
        <a href="<?= site_url('browse/people') ?>"><img src="<?=site_url('mkt/images/home4/htw-users-chart.png') ?>" /></a>
      </div>
    </div>

    <div class="span-24 prepend-top append-bottom">
      <? $this->load->view('includes/featured-in') ?>
    </div>

    <div id="contests" class="span-24 prepend-top append-bottom">
      <h2>More Examples</h2>
      <? foreach ($contests as $index => $contest): $contestObject->read($contest)?>
        <? $winners = $contestObject->getUniqueEntries() ?>
        <div class="span-24">
          <div class="span-24">
            <?=getPosting($contestObject->systemproject(), false) ?>
          </div>
          <div class="span-24">
            <? foreach ($winners as $winner): ?> 
              <? if(!empty($winners)): ?>
                <? $entryObject->read($winner->id) ?>
                <img src="<?= $entryObject->file()->thumb() ?>" width="220" height="220"/>
              <? endif ?> 
            <? endforeach ?>
          </div>
        </div>
      <? endforeach ?>
    </div>

    <div class="span-24 prepend-top did-you-know">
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