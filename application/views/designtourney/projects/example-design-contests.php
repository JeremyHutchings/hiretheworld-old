<div id="content" class="container">

<div id="page-header" itemscope="itemscope" itemtype="http://schema.org/Event">
  <div class="span-24 portalBlock ">
    <div class="prepend-1 portalHeader">
      Example Design Contests
      <a class="action append-bottom medium" href="<?= site_url('designtourney/projects/new') ?>">Start a Design Contest!</a>
    </div>
    <div class="portalContent">
      Insert Filters Heres
    </div>
  </div>
</div>

<?
    $projectTypeName = 'Book Cover';
    switch ($projectTypeName)
    {
      case 'Book Cover' :
        $mkt_designs = $this->project->mktProjects($projectTypeName);
        $button_label = $projectObject->projectType()->_html->name;
        $example_contest_link = site_url('designtourney/project/Unique-Book-Cover-Design-Wanted-for-The-Legacy-Lawyers-TheLegacyLawyers.com/1200/');
        $example_contest_winner = "/mkt/images/how-it-works/contests/samples/1200.png";
        $example_contest_runner_0 = "/mkt/images/how-it-works/contests/samples/1200-2.png";
        $example_contest_runner_1 = "/mkt/images/how-it-works/contests/samples/1200-3.png";
        $example_contest_runner_2 = "/mkt/images/how-it-works/contests/samples/1200-4.png";
        break;
      case 'Button & Icon' :
      case 'Logo' :
        $mkt_designs = $this->project->mktProjects($projectTypeName);
        $button_label = $projectObject->projectType()->_html->name;
        $example_contest_link = site_url('designtourney/project/The-Big-Game-Show-logo/205');
        $example_contest_winner = "/mkt/images/how-it-works/contests/samples/205.png";
        $example_contest_runner_0 = "/mkt/images/how-it-works/contests/samples/205-2.png";
        $example_contest_runner_1 = "/mkt/images/how-it-works/contests/samples/205-3.png";
        $example_contest_runner_2 = "/mkt/images/how-it-works/contests/samples/205-4.png";
        break;
      case 'Package Graphics' :
      case 'Print' :
      case 'Stationery' :
        $mkt_designs = $this->project->mktProjects($projectTypeName);
        $button_label = $projectObject->projectType()->_html->name;
        $example_contest_link = site_url('designtourney/project/Unique-Stationery-Design-Wanted-for-Shayda-Faris/1191/');
        $example_contest_winner = "/mkt/images/how-it-works/contests/samples/1191.png";
        $example_contest_runner_0 = "/mkt/images/how-it-works/contests/samples/1191-2.png";
        $example_contest_runner_1 = "/mkt/images/how-it-works/contests/samples/1191-3.png";
        $example_contest_runner_2 = "/mkt/images/how-it-works/contests/samples/1191-4.png";
        break;
      case 'Custom' :
        $mkt_designs = $this->project->mktProjects($projectTypeName);
        $button_label = $projectObject->projectType()->_html->name;
        break;
      case 'Web Page' :
        $mkt_designs = $this->project->mktProjects('website');
        $button_label = $projectObject->projectType()->_html->name;
        $example_contest_link = site_url('designtourney/project/SwarmJam.com-website-facelift/325/');
        $example_contest_winner = "/mkt/images/how-it-works/contests/samples/325.png";
        $example_contest_runner_0 = "/mkt/images/how-it-works/contests/samples/325-2.png";
        $example_contest_runner_1 = "/mkt/images/how-it-works/contests/samples/325-3.png";
        $example_contest_runner_2 = "/mkt/images/how-it-works/contests/samples/325-4.png";
        break;
      default :
        $mkt_designs = array();
        $button_label = 'Design';
    }
  ?>
  <div class="pagination right append-top prepend-bottom"><?= $this->pagination->create_links(); ?></div>
  <? foreach($projects as $project): $project = $projectObject->load($project) ?>
    <?= $project->_html->name ?>
    <br/>
  <? endforeach ?>
  <div class="pagination right append-bottom prepend-top"><?= $this->pagination->create_links(); ?></div>
  <? if (count($mkt_designs)): ?>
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
        <a href="<?= site_url('logo-design') ?>" class="curve-arrow span-16 align-center">see more sample design contests</a>
      </div>
    </div>
  <? endif ?>

  <div class="align-center clear">
  </div>
</div>