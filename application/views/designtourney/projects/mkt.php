<? if( $project->winnersSelected() and !$this->auth_user->isAdministrator() ): ?>
  <?
    $projectTypeName = $project->projectType()->name;
    switch ($projectTypeName)
    {
      case 'Book Cover' :
      case 'Button & Icon' :
      case 'Logo' :
      case 'Package Graphics' :
      case 'Print' :
      case 'Stationery' :
        $mkt_designs = $this->project->mktProjects($projectTypeName);
        $button_label = $project->projectType()->_html->name;
        break;
      case 'Custom' :
        $mkt_designs = $this->project->mktProjects($projectTypeName);
        $button_label = 'Custom Design';
        break;
      case 'Web Page' :
        $mkt_designs = $this->project->mktProjects('website');
        $button_label = $project->projectType()->_html->name;
        break;
      default :
        $mkt_designs = array();
        $button_label = 'Design';
    }
  ?>
  <? if (count($mkt_designs)): ?>
    <div class="button-container align-center clear">
      <a class="action medium" href="<?= site_url('designtourney/projects/new') ?>">Get Your Perfect <?= $button_label ?> Now</a>
    </div>
  <? endif ?>
  <hr />
  <? if (count($mkt_designs)): ?>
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
              <a href="<?= site_url('designtourney/project/'.url_title( $mkt_design->_uri->name ).'/entries/'.$mkt_design->id) ?>">
                <img src="<?= get_link($this->config->item('container_bucket'), $mkt_design->bucket().'/'.$mkt_design->winners(1)->entry()->name()) ?>" alt="<?= $mkt_design->owner()->_html->user_name ?>'s new logo" width="350px" />
              </a>
            </div>
          <? endif ?>
        <? endif ?>
        <? $count++ ?>
      <? endforeach ?>
    </div>
  <? endif ?>

  <? // LOGO CONTESTS ?>
  <? if( $project->projectType()->name == 'Logo' ): ?>
    <div class="prepend-top append-bottom"><h3>Featured Logo Design Contests</h3></div>
    <div class="design-contests">
      <table class="span-24">
        <thead>
          <tr>
            <th colspan="2" class="first">Logo Design Contest</th>
            <th class="prize">Prize Amounts</th>
            <th class="entries">Entries</th>
          </tr>
        </thead>
        <? foreach( $this->project->featuredProjects( 'logo' ) as $featured_logo ): $featured_logo = $projectObject->load($featured_logo) ?>
          <tr>
            <td class="span-2 center thumb">
              <a href="<?= site_url('designtourney/project/'.url_title( $featured_logo->name ).'/entries/'.$featured_logo->id) ?>"><img src="<?= get_link($this->config->item('container_bucket'), $featured_logo->thumbsBucket('small').'/'.$featured_logo->winners(1)->entry()->name()) ?>" width="60" height="60" alt="<?= $featured_logo->owner()->_html->user_name ?>'s new logo" /></a>
            </td>
            <td class="span-16 last">
              <div class="title"><a href="<?= site_url('designtourney/project/'.url_title( $featured_logo->name ).'/entries/'.$featured_logo->id) ?>"><?= $featured_logo->_html->name ?></a></div>
              <div class="desc"><a href="<?= site_url('designtourney/project/'.url_title( $featured_logo->name ).'/entries/'.$featured_logo->id) ?>">
              <?= $featured_logo->_html->product_description ?></a></div>
            </td>
            <td class="span-3 prize">
              <a href="<?= site_url('designtourney/project/'.url_title( $featured_logo->name ).'/entries/'.$featured_logo->id) ?>"><?= $featured_logo->combinedPrizeAmounts() ?></a>
            </td>
            <td class="span-3 last entries">
              <a href="<?= site_url('designtourney/project/'.url_title( $featured_logo->name ).'/entries/'.$featured_logo->id) ?>"><?= $featured_logo->numberOfEntries(null, array('dt_entries.deleted' => 0)) ?></a>
            </td>
          </tr>
        <? endforeach ?>
      </table>
    </div>
    <div class="span-24 questions append-bottom prepend-top">
      <div class="append-bottom">
        <h3>Questions about how to get your own unique logo design?</h3>
      </div>
      <div class="span-12 append-bottom">
        <strong>Can I use the same design contest process for more than just logo design?</strong><br />
        <span class="blue-exclamation">Yes!</span>
        We've had many happy customers use our process to create great business websites as well as business cards and stationery.
      </div>
      <div class="span-12 last append-bottom">
        <strong>How many design entries will I get to choose from?</strong><br />
        At the moment we average over 125 designs per contest.  This number varies depending on the prize amount and goes up dramatically if you are actively providing quality feedback.  More feedback = more designs!
      </div>
      <div class="span-12">
        <strong>If I just want to work with one designer, is that ok?</strong><br />
        <span class="blue-exclamation">Yes!</span>
        If you have a favorite graphic designer that you would like to have dedicate his full time to your logo project, you can do that by either <a href=<?= site_url('contractors/browse-by-category') ?> >hiring them directly</a> via their profile or by <a href=<?= site_url('freelance/jobs/create') ?> >posting a project</a> and inviting them to apply.
      </div>
      <div class="span-12 last">
        <strong>I really like a specific concept, but need to get a few tweaks done... is that ok?</strong><br />
        <span class="blue-exclamation">Yes!</span>
        After you select the winner of your contest you can ask for finishing touches from the winning designer until you are 100% satisfied.
      </div>
    </div>

  <? // WEBSITE CONTESTS ?>
  <? elseif( $project->projectType()->name == 'Small Website' or $project->projectType()->name == 'Large Website' ): ?>
    <div class="prepend-top append-bottom"><h3>Featured Website Design Contests</h3></div>
    <div class="design-contests">
      <table class="span-24">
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
              <a href="<?= site_url('designtourney/project/'.url_title( $featured_website->name ).'/entries/'.$featured_website->id) ?>"><img src="<?= get_link($this->config->item('container_bucket'), $featured_website->thumbsBucket().'/'.$featured_website->winners(1)->entry()->name()) ?>" width="60" height="60" alt="<?= $featured_website->owner()->_html->user_name ?>'s new website" /></a>
            </td>
            <td class="span-16 last">
              <div class="title"><a href="<?= site_url('designtourney/project/'.url_title( $featured_website->name ).'/entries/'.$featured_website->id) ?>"><?= $featured_website->_html->name ?></a></div>
              <div class="desc"><a href="<?= site_url('designtourney/project/'.url_title( $featured_website->name ).'/entries/'.$featured_website->id) ?>"><?= $featured_website->_html->product_description ?></a></div>
            </td>
            <td class="span-3 prize">
              <a href="<?= site_url('designtourney/project/'.url_title( $featured_website->name ).'/entries/'.$featured_website->id) ?>"><?="$".$featured_website->combinedPrizeAmounts() ?></a>
            </td>
            <td class="span-3 last entries">
              <a href="<?= site_url('designtourney/project/'.url_title( $featured_website->name ).'/entries/'.$featured_website->id) ?>"><?= $featured_website->numberOfEntries() ?></a>
            </td>
          </tr>
        <? endforeach ?>
      </table>
    </div>
  <? endif ?>

  <div class="align-center">
    <a class="action large" href="<?= site_url('designtourney/projects/new') ?>">Get Your Perfect <?= $button_label ?> Now!</a>
  </div>
    <div class="span-24 prepend-top append-bottom did-you-know">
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
        <a href="#">Banner Ad Design</a>,
        <a href="#">Twitter Page Design</a>,
        <a href="#">Clothing Design</a>,
        <a href="#">Button &amp; Icon Design</a>,
        <a href="#">and more!</a>
      </div>
    </div>
<? endif ?>
