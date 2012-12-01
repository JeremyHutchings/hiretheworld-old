<? if( $page =='view' and !$this->auth_user->loggedIn() or ($this->project->winnersSelected() and !$this->auth_user->mustCompleteWrapUp($project)  and !$this->auth_user->isAdministrator() )): ?>
  <?
    $projectTypeName = $project->projectType()->name;
    $projectTypeId = $project->projectType()->id;
    $projectTypeUrlName = $project->projectType()->url_name;
    $projectId = $this->project->id;
    $button_label = $project->projectType()->_html->name;
    $mkt_count = $this->project->countExampleProjects($projectTypeId) - 1;
    if ($mkt_count == 0)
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

    if (count($mkt_designs))
    {
      $contest = $this->project->load($mkt_designs[0]);
      $entries = $project->getUniqueEntries(4);
      if(count($entries)<4)
      {
        $filter = array();
        foreach ($entries as $value)
          array_push($filter, $value->id);
        $entries = array_merge($entries, $project->getMoreEntries($filter, 4-count($entries)));
      }

      $example_contest_link = createProjectURL($project);
      $entry = $entryObject->load($entries[0]);
      $example_contest_winner = $entry->file()->thumb();
      $entry = $entryObject->load($entries[1]);
      $example_contest_runner_0 = $entry->file()->thumb();
      $entry = $entryObject->load($entries[2]);
      $example_contest_runner_1 = $entry->file()->thumb();
      $entry = $entryObject->load($entries[3]);
      $example_contest_runner_2 = $entry->file()->thumb();
    }
  ?>
  <? if (count($mkt_designs)): ?>
    <div id="other-logos" class="span-full">
      <h2>
        Example <?= $projectTypeName ?> Design Contests
      </h2>
      <div class="row">
        <div id="primary" class="span">
          <div class="example-design">
            <a href= <?= $example_contest_link ?> >
              <div class="winner">
                <img src= <?= $example_contest_winner ?> />
              </div>
            </a>
          </div>
        </div>
        <div id="secondary" class="span">
          <div class="row">
            <div class="example-design span last">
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
          </div>
          <a href="<?= site_url('graphic-design/examples/all') ?>" class="curve-arrow span-16 align-center">see more example design contests</a>
        </div>
      </div>
    </div>
  <? endif ?>

  <? if(!empty($keywords)): ?>
    <div class="span-24 append-bottom">
      <h2>Related Design Contests</h2>
      <div class="span-24 last">
        <? $this->load->view('scalable-content/contest-keywords') ?>
      </div>
    </div>
  <? endif ?>
  <div class="span space-above frame border how-it-works">
      <h2>How Design Contests Work</h2>
      <ul class="center">
        <a href="<?= site_url('how-it-works/contests-employers') ?>"><li><img alt="list" src="<?= site_url('application/images/homepage-icons_18.png')?>" >Tell your Design <br /> Community what you need</li></a>
        <a href="<?= site_url('how-it-works/contests-employers') ?>"><li><img alt="world" src="<?= site_url('application/images/howitworks-contests-icons_06.png')?>" >Receive Designs <br /> From Around the World</li></a>
        <a href="<?= site_url('how-it-works/contests-employers') ?>"><li><img alt="speech bubble" src="<?= site_url('application/images/closed-contests_11.png')?>" >Give Feedback To Guide <br /> Designers Towards Your Goal</li></a>
        <a href="<?= site_url('how-it-works/contests-employers') ?>"><li class="last"><img alt="ribbon" src="<?= site_url('application/images/howitworks-contests-icons_03.png')?>" >Choose Your <br /> Favourite</li></a>
      </ul>
      <a href="<?= site_url('how-it-works/contests-employers') ?>" id="learn-more" class="align-right">Learn more</a>
  </div>

  <? $this->load->view('includes/did-you-know') ?>

  <? $contests = $this->project->exampleProjects( $projectTypeId , 10, 0, $projectId) ?>
  <? if(count($contests)<10): ?>
  <? $typeIds=array('1','33','13','17','18','9','11','34','7','15','35') ?>
  <? $key=array_search($projectTypeId, $typeIds); unset($typeIds[$key]) ?>
  <? $contests = array_merge($contests, $this->project->exampleProjects( $typeIds, 10-count($contests))) ?>
  <? $projectTypeName = '' ?>
  <? endif ?>
    <div id="featured" class="span prepend-top append-bottom clear">
      <h2>Featured <?= $projectTypeName ?> Design Contests</h2>
    </div>
    <div class="design-contests">
      <table class="table span-full table-striped featured-table">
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
              <a href="<?= createProjectURL($featured_contest->id) ?>"><img src="<?= $featured_contest->winners(1)->entry()->file()->thumb('small_thumb_bucket') ?>" width="60" height="60" alt="<?= $featured_contest->owner()->_html->user_name ?>'s new logo" /></a>
              <div class="hidden tooltip" >
                <img class="entry-thumb" src="<?= $featured_contest->winners(1)->entry()->file()->thumb() ?>"/>
              </div>
            </td>
            <td class="span-16 last">
              <div class="title"><a href="<?= createProjectURL($featured_contest->id) ?>"><?= $featured_contest->_html->name ?></a></div>
              <div class="desc"><a href="<?= createProjectURL($featured_contest->id) ?>">
              <?= $featured_contest->_html->product_description ?></a></div>
            </td>
            <td class="span-3 prize">
              <a href="<?= createProjectURL($featured_contest->id) ?>"><?= $featured_contest->combinedPrizeAmounts() ?></a>
            </td>
            <td class="span-3 last entries">
              <a href="<?= createProjectURL($featured_contest->id) ?>"><?= $featured_contest->numberOfEntries(null, array('dt_entries.deleted' => 0)) ?></a>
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
      <div class="row">
        <div class="span6 append-bottom">
          <strong>Can I use the same design contest process for more than just logo design?</strong><br />
          <span class="space-above blue-exclamation">Yes!</span>
          We've had many happy customers use our process to create great business websites as well as business cards and stationery.
        </div>
        <div class="span5 last append-bottom">
          <strong>How many design entries will I get to choose from?</strong><br />
          At the moment we average over 125 designs per contest.  This number varies depending on the prize amount and goes up dramatically if you are actively providing quality feedback.  More feedback = more designs!
        </div>
      </div>
      <div class="row">
        <div class="space-above span6">
          <strong>If I just want to work with one designer, is that ok?</strong><br />
          <span class="space-above blue-exclamation">Yes!</span>
          If you have a favorite graphic designer that you would like to have dedicate his full time to your logo project, you can do that by either <a href=<?= site_url('browse/people') ?> >hiring them directly</a> via their profile or by <a href=<?= site_url('start-a-design-project') ?> >posting a project</a> and inviting them to apply.
        </div>
        <div class="span5 last space-above">
          <strong>I really like a specific concept, but need to get a few tweaks done... is that ok?</strong><br />
          <span class="space-above blue-exclamation">Yes!</span>
          After you select the winner of your contest you can ask for finishing touches from the winning designer until you are 100% satisfied.
        </div>
      </div>
    </div>
  <? endif ?>

  <div class="align-center clear">
    <a class="action append-bottom medium" href="<?= site_url('start-a-design-contest/'.$projectTypeUrlName) ?>">Start a <?= $button_label ?> Design Contest!</a>
  </div>
<? endif ?>
