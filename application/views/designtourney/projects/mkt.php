<? if( $page =='view' and !$this->auth_user->loggedIn() or ($this->project->winnersSelected() and !$this->auth_user->mustCompleteWrapUp($project)  and !$this->auth_user->isAdministrator() )): ?>
  <?
    $projectTypeName = $project->projectType()->name;
    $projectTypeId = $project->projectType()->id;
    $projectId = $this->project->id;
    $button_label = $project->projectType()->_html->name;
    $mkt_count = $this->project->countExampleProjects($projectTypeId);
    if($mkt_count==0)
    {
      $mkt_count = $this->project->countExampleProjects();
      $rand = rand(0, $mkt_count-2);
      $mkt_designs = $this->project->exampleProjects(null, 1, $rand, $projectId);
      $projectTypeName='';
    }
    else
    {
      $rand = rand(0, $mkt_count-2);
      $mkt_designs = $this->project->exampleProjects($projectTypeId, 1, $rand, $projectId);
    }
    if($mkt_designs){
      $contest = $this->project->load($mkt_designs[0]);
      $entries = $project->getUniqueEntries(4);
      if(count($entries)<4)
      {
        $filter = array();
        foreach ($entries as $value)
          array_push($filter, $value->id);
        $entries = array_merge($entries, $project->getMoreEntries($filter, 4-count($entries)));
      }
      $example_contest_link = site_url('designtourney/project').url_title($project->name).'/'.$project->id;
      $example_contest_winner = get_link($this->config->item('container_bucket'), $project->thumbsBucket().'/'.$entries[0]->id.$entries[0]->extension);
      $example_contest_runner_0 = get_link($this->config->item('container_bucket'), $project->thumbsBucket().'/'.$entries[1]->id.$entries[1]->extension);
      $example_contest_runner_1 = get_link($this->config->item('container_bucket'), $project->thumbsBucket().'/'.$entries[2]->id.$entries[2]->extension);
      $example_contest_runner_2 = get_link($this->config->item('container_bucket'), $project->thumbsBucket().'/'.$entries[3]->id.$entries[3]->extension);
      }
  ?>
  <? if ($mkt_count): ?>
    <div id="other-logos" class="span-24 append-bottom">
      <h2 class="append-bottom">
        Example <?= $projectTypeName ?> Design Contests
      </h2>
      <div id="primary" class="span-8 last">
        <div class="example-design">
          <a href= <?= $example_contest_link ?> >
            <div class="winner">
              <img src= <?= $example_contest_winner ?> />
            </div>
          </a>
        </div>
      </div>
      <div id="secondary" class="span-16 last">
        <div class="example-design span-16 last">
          <a href= <?= $example_contest_link ?> >
            <div class="runner-up">
              <img class="first" src= <?= $example_contest_runner_0 ?> />
            </div>
          </a>
          <a href= <?= $example_contest_link ?> >
            <div class="runner-up">
              <img src= <?= $example_contest_runner_1 ?> />
            </div>
          </a>
          <a href= <?= $example_contest_link ?> >
            <div class="runner-up">
              <img src= <?= $example_contest_runner_2 ?> />
            </div>
          </a>
        </div>
        <a href="<?= site_url('graphic-design/examples/all') ?>" class="curve-arrow span-16 align-center">see more example design contests</a>
      </div>
    </div>
  <? endif ?>
  <div class="span-24 prepend-top frame border how-it-works">
      <h2>How Design Contests Work</h2>
      <ul class="center">
        <a href="<?= site_url('how-it-works/contests-employers') ?>"><li><img alt="list" src="<?= site_url('application/images/homepage-icons_18.png')?>" >Tell your Design <br /> Community what you need</li></a>
        <a href="<?= site_url('how-it-works/contests-employers') ?>"><li><img alt="world" src="<?= site_url('application/images/howitworks-contests-icons_06.png')?>" >Receive Designs <br /> From Around the World</li></a>
        <a href="<?= site_url('how-it-works/contests-employers') ?>"><li><img alt="speech bubble" src="<?= site_url('application/images/closed-contests_11.png')?>" >Give Feedback To Guide <br /> Designers Towards Your Goal</li></a>
        <a href="<?= site_url('how-it-works/contests-employers') ?>"><li class="last"><img alt="ribbon" src="<?= site_url('application/images/howitworks-contests-icons_03.png')?>" >Choose Your <br /> Favourite</li></a>
      </ul>
      <a href="<?= site_url('how-it-works/contests-employers') ?>" id="learn-more" class="align-right">Learn more</a>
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
      <a href=<?= site_url('browse/Design-Contests~(ALL-DESIGN)') ?>>Banner Ad Design</a>,
      <a href=<?= site_url('browse/Design-Contests~(ALL-DESIGN)') ?>>Twitter Page Design</a>,
      <a href=<?= site_url('browse/Design-Contests~(ALL-DESIGN)') ?>>Clothing Design</a>,
      <a href=<?= site_url('browse/Design-Contests~(ALL-DESIGN)') ?>>Button &amp; Icon Design</a>,
      <a href=<?= site_url('browse/Design-Contests~(ALL-DESIGN)') ?>>and more!</a>
    </div>
  </div>
  <? $contests = $this->project->exampleProjects( $projectTypeId , 10, 0, $projectId) ?>
  <? if(count($contests)<10): ?>
  <? $typeIds=array('1','33','13','17','18','9','11','34','7','15','35') ?>
  <? $key=array_search($projectTypeId, $typeIds); unset($typeIds[$key]) ?>
  <? $contests = array_merge($contests, $this->project->exampleProjects( $typeIds, 10-count($contests))) ?>
  <? $projectTypeName = '' ?>
  <? endif ?>
    <div id="featured" class="prepend-top append-bottom clear">
      <h2>Featured <?= $projectTypeName ?> Design Contests</h2>
    </div>
    <div class="design-contests">
      <table class="span-24">
        <thead>
          <tr>
            <th colspan="2" class="first"><?= $projectTypeName ?> Design Contest</th>
            <th class="prize">Prize Amounts</th>
            <th class="entries">Entries</th>
          </tr>
        </thead>
        <? foreach( $contests as $featured_contest ): $featured_contest = $projectObject->load($featured_contest) ?>
          <tr>
            <td class="span-2 center thumb">
              <a href="<?= site_url('designtourney/project/'.url_title( $featured_contest->name ).'/'.$featured_contest->id) ?>"><img src="<?= get_link($this->config->item('container_bucket'), $featured_contest->thumbsBucket('small').'/'.$featured_contest->winners(1)->entry()->name()) ?>" width="60" height="60" alt="<?= $featured_contest->owner()->_html->user_name ?>'s new design" /></a>
            </td>
            <td class="span-16 last">
              <div class="title"><a href="<?= site_url('designtourney/project/'.url_title( $featured_contest->name ).'/'.$featured_contest->id) ?>"><?= $featured_contest->_html->name ?></a></div>
              <div class="desc"><a href="<?= site_url('designtourney/project/'.url_title( $featured_contest->name ).'/'.$featured_contest->id) ?>">
              <?= $featured_contest->_html->product_description ?></a></div>
            </td>
            <td class="span-3 prize">
              <a href="<?= site_url('designtourney/project/'.url_title( $featured_contest->name ).'/'.$featured_contest->id) ?>"><?= $featured_contest->combinedPrizeAmounts() ?></a>
            </td>
            <td class="span-3 last entries">
              <a href="<?= site_url('designtourney/project/'.url_title( $featured_contest->name ).'/'.$featured_contest->id) ?>"><?= $featured_contest->numberOfEntries(null, array('dt_entries.deleted' => 0)) ?></a>
            </td>
          </tr>
        <? endforeach ?>
      </table>
    </div>
    <? // LOGO CONTESTS ?>
    <? if( $project->projectType()->name == 'Logo' ): ?>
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
  <? endif ?>

  <div class="align-center clear">
    <a class="action append-bottom medium" href="<?= site_url('designtourney/projects/new') . '?pti=' . $projectTypeId . '&amp;step=2' ?>">Start a <?= $button_label ?> Design Contest!</a>
  </div>
<? endif ?>
