<? if( $project->winnersSelected() ): ?>
  <div class="button-container align-center clear">
    <a class="action medium" href="<?= site_url('designtourney/projects/new') ?>">Get Your Perfect <?= $project->projectType()->_html->name ?> Now</a>
  </div>
  <hr />

  <? if( $project->projectType()->_html->name == 'Logo' ): ?>
    <? $mkt_designs = $this->project->mktProjects('logo') ?>
  <? elseif( $project->projectType()->_html->name == 'Stationery' ): ?>
    <? $mkt_designs = $this->project->mktProjects( 'stationery' ) ?>
  <? elseif( $project->projectType()->_html->name == 'Print' ): ?>
    <? $mkt_designs = $this->project->mktProjects( 'print' ) ?>
  <? elseif( $project->projectType()->_html->name == 'Book Cover' ): ?>
    <? $mkt_designs = $this->project->mktProjects( 'book cover' ) ?>
  <? elseif( $project->projectType()->_html->name == 'Icons and Buttons' ): ?>
    <? $mkt_designs = $this->project->mktProjects( 'icons and buttons' ) ?>
  <? elseif( $project->projectType()->_html->name == 'Web Page' ): ?>
    <? $mkt_designs = $this->project->mktProjects( 'website' ) ?>
  <? elseif( $project->projectType()->_html->name == 'Package Graphics' ): ?>
    <? $mkt_designs = $this->project->mktProjects( 'package graphics' ) ?>
  <? endif ?>
  <? if( $page == 'entries' ): ?>
    <h3>Other Superb <?= $project->projectType()->_html->name ?> Designs from Our Awesome <?= $project->projectType()->_html->name ?> Designers</h3>
  <? elseif( $page == 'brief' ): ?>
    <h3>Other Superb <?= $project->projectType()->_html->name ?> Designs Purchased Through Our <?= $project->projectType()->_html->name ?> Contest Process</h3>
  <? endif ?>
  <div class="span-24 prepend-top append-bottom examples">
    <? $count = 1 ?>
    <? foreach( $mkt_designs as $mkt_design ): $mkt_design = $projectObject->load($mkt_design) ?>
      <? if( $count < 5 ):  // show only 4 out of the max. 5 marketing-ready designs, in case 1/5 is the same contest as the page's contest  ?>
        <? if( $mkt_design->id != $project->id ): ?>
          <div class="example-design <?= ($count != count($mkt_designs)) ? ('span-12 '.(($count%2) ? 'last' : '')) : '' ?>">
            <a href="<?= site_url('designtourney/project/'.url_title( $mkt_design->_html->name ).'/entries/'.$mkt_design->id) ?>">
              <img src="<?= get_link($this->config->item('container_bucket'), $mkt_design->bucket().'/'.$mkt_design->winners(1)->entry()->name()) ?>" alt="<?= $mkt_design->owner()->_html->user_name ?>'s new logo" width="350px" />
            </a>
          </div>
        <? endif ?>
      <? endif ?>
      <? $count++ ?>
    <? endforeach ?>
  </div>

  <? // LOGO CONTESTS ?>
  <? if( $project->projectType()->_html->name == 'Logo' ): ?>
    <div class="prepend-top append-bottom"><h3>Featured Logo Design Contests</h3></div>
    <table class="design-contests span-24">
      <thead>
        <tr>
          <th colspan="2" class="first">Logo Design Contest</th>
          <th class="prize">Prize Amounts</th>
          <th class="entries">Entries</th>
        </tr>
      </thead>
      <? foreach( $this->project->featuredProjects( 'logo' ) as $featured_logo ): $featured_logo = $projectObject->load($featured_logo) ?>
        <tr>
          <td class="span-2 center">
            <a href="<?= site_url('designtourney/project/'.url_title( $featured_logo->_html->name ).'/entries/'.$featured_logo->id) ?>" class="tooltip-left"><img src="<?= get_link($this->config->item('container_bucket'), $featured_logo->thumbsBucket('small').'/'.$featured_logo->winners(1)->entry()->name()) ?>" width="60" height="60" alt="<?= $featured_logo->owner()->_html->user_name ?>'s new logo" /></a>
            <div class="tooltip"><a href="<?= site_url('designtourney/project/'.url_title( $featured_logo->_html->name ).'/entries/'.$featured_logo->id) ?>" class="tooltip-left"><img src="<?= get_link($this->config->item('container_bucket'), $featured_logo->thumbsBucket().'/'.$featured_logo->winners(1)->entry()->name()) ?>" width="300" height="300" alt="<?= $featured_logo->owner()->_html->user_name ?>'s new logo" /></a></div>
          </td>
          <td class="span-16 last">
            <div class="title"><a href="<?= site_url('designtourney/project/'.url_title( $featured_logo->_html->name ).'/entries/'.$featured_logo->id) ?>"><?= $featured_logo->_html->name ?></a></div>
            <div><a href="<?= site_url('designtourney/project/'.url_title( $featured_logo->_html->name ).'/entries/'.$featured_logo->id) ?>"><?= $featured_logo->_html->product_description ?></a></div>
          </td>
          <td class="span-3 prize">
            <a href="<?= site_url('designtourney/project/'.url_title( $featured_logo->_html->name ).'/entries/'.$featured_logo->id) ?>"><?= $featured_logo->combinedPrizeAmounts() ?></a>
          </td>
          <td class="span-3 last entries">
            <a href="<?= site_url('designtourney/project/'.url_title( $featured_logo->_html->name ).'/entries/'.$featured_logo->id) ?>"><?= $featured_logo->numberOfEntries() ?></a>
          </td>
        </tr>
      <? endforeach ?>
    </table>
    <div class="span-24 questions append-bottom prepend-top">
      <div class="append-bottom">
        <h3>Questions about how to get your own unique logo design?</h3>
      </div>
      <div class="span-12 append-bottom">
        <strong>Can I use the same design contest process for more than just logo design?</strong><br />
        <span class="blue-exclamation">Yes!</span>
        We've had many happy customers use our process to create great business websites as well as business cards and stationery.  Check out other types of design contests below.
      </div>
      <div class="span-12 last append-bottom">
        <strong>How many design entries will I get to choose from?</strong><br />
        At the moment we average over 125 designs per contest.  This number varies depending on the prize amount and goes up dramatically if you are actively providing quality feedback.  More feedback = more designs!
      </div>
      <div class="span-12">
        <strong>If I just want to work with one designer, is that ok?</strong><br />
        <span class="blue-exclamation">Yes!</span>
        If you have a favorite graphic designer that you would like to have dedicate his full time to your logo project, you can do that by either hiring them directly via their profile or by posting a job and inviting them to apply.
      </div>
      <div class="span-12 last">
        <strong>I really like a specific concept, but need to get a few tweaks done... is that ok?</strong><br />
        <span class="blue-exclamation">Yes!</span>
        After you select the winner of your contest you can ask for finishing touches from the winning designer until you are 100% satisfied.
      </div>
    </div>

  <? // WEBSITE CONTESTS ?>
  <? elseif( $project->projectType()->_html->name == 'Small Website' or $project->projectType()->_html->name == 'Large Website' ): ?>
    <div class="prepend-top append-bottom"><h3>Featured Website Design Contests</h3></div>
    <table class="design-contests span-24">
      <thead>
        <tr>
          <th colspan="2" class="first">Website Design Contest</th>
          <th class="prize">Prize Amounts</th>
          <th class="entries">Entries</th>
        </tr>
      </thead>
      <? foreach( $this->project->featuredProjects( 'website' ) as $featured_website ): $featured_website = $projectObject->load($featured_website) ?>
        <tr>
          <td class="span-2 center">
            <a href="<?= site_url('designtourney/project/'.url_title( $featured_website->_html->name ).'/entries/'.$featured_website->id) ?>"><img src="<?= get_link($this->config->item('container_bucket'), $featured_website->thumbsBucket().'/'.$featured_website->winners(1)->entry()->name()) ?>" width="60" height="60" alt="<?= $featured_website->owner()->_html->user_name ?>'s new website" /></a>
          </td>
          <td class="span-16 last">
            <div class="title"><a href="<?= site_url('designtourney/project/'.url_title( $featured_website->_html->name ).'/entries/'.$featured_website->id) ?>"><?= $featured_website->_html->name ?></a></div>
            <div><a href="<?= site_url('designtourney/project/'.url_title( $featured_website->_html->name ).'/entries/'.$featured_website->id) ?>"><?= $featured_website->_html->product_description ?></a></div>
          </td>
          <td class="span-3 prize">
            <a href="<?= site_url('designtourney/project/'.url_title( $featured_website->_html->name ).'/entries/'.$featured_website->id) ?>"><?= $featured_website->combinedPrizeAmounts() ?></a>
          </td>
          <td class="span-3 last entries">
            <a href="<?= site_url('designtourney/project/'.url_title( $featured_website->_html->name ).'/entries/'.$featured_website->id) ?>"><?= $featured_website->numberOfEntries() ?></a>
          </td>
        </tr>
      <? endforeach ?>
    </table>
  <? endif ?>

  <div class="align-center">
    <a class="action large" href="<?= site_url('designtourney/projects/new') ?>">Get Your Perfect <?= $project->projectType()->_html->name ?> Now!</a>
  </div>
  <div class="span-23 prepend-top button-container silver more append-bottom">
    <em>Did you know?</em>  You can also use design contests for your:
    <ul class="links">
      <? if( $project->projectType()->_html->name != 'Logo' ): ?><li><a href="/logo-design">Logos</a></li><? endif ?>
      <? if( $project->projectType()->_html->name != 'Stationery' ): ?><li><a href="/stationery-design">Stationery</a></li><? endif ?>
      <? if( $project->projectType()->_html->name != 'Print' ): ?><li><a href="/print-design">Print</a></li><? endif ?>
      <? if( $project->projectType()->_html->name != 'Book Cover' ): ?><li><a href="/book-cover-design">Book Covers</a></li><? endif ?>
      <? if( $project->projectType()->_html->name != 'Icons and Buttons' ): ?><li><a href="/icons-buttons-design">Icons &amp; Buttons</a></li><? endif ?>
      <? if( $project->projectType()->_html->name != 'Small Website' and $project->projectType()->_html->name != 'Large Website' ): ?><li><a href="/website-design">Websites</a></li><? endif ?>
      <? if( $project->projectType()->_html->name != 'Package Graphics' ): ?><li><a href="/packaging-design">Package Graphics</a></li><? endif ?>
    </ul>
  </div>
<? endif ?>
