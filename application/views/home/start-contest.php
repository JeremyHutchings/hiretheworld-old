<div id="start-contest">
  <div id="header-yellow"></div>
  <div id="content" class="container">
    <h1 class="align-center prepend-top">Choose your contest type:</h1>
    <div class="frame grey span-24">
      <div class="span-24 prepend-top text-center ">
        <a href= <?= site_url("designtourney/projects/new/?pti=1&step=2", true) ?>><img src="<?= site_url('application/images/choose-contest-logos.png') ?>" alt="Logo design example" /></a>
        <a href= <?= site_url("designtourney/projects/new/?pti=33&step=2", true) ?>><img src="<?= site_url('application/images/choose-contest-websites.png') ?>" alt="Web page design example" /></a>
        <a href= <?= site_url("designtourney/projects/new/?pti=13&step=2", true) ?>><img src="<?= site_url('application/images/choose-contest-stationery.png') ?>" alt="staionery design example" /></a>
        <a href= <?= site_url("designtourney/projects/new/?pti=35&step=2", true) ?>><img src="<?= site_url('application/images/choose-contest-other.png') ?>" alt="custom design example" /></a>
      </div>
      <div class="span-24 text-center" id="design">
        <a href= <?= site_url("designtourney/projects/new/?pti=1&step=2", true) ?>><h2>Logos</h2></a>
        <a href= <?= site_url("designtourney/projects/new/?pti=33&step=2", true) ?>><h2>Websites</h2></a>
        <a href= <?= site_url("designtourney/projects/new/?pti=13&step=2", true) ?>><h2>Stationery</h2></a>
        <a href= <?= site_url("designtourney/projects/new/?pti=35&step=2", true) ?>><h2 class="last">Other</h2></a>
      </div>
      <div class="span-24 text-center prepend-top append-bottom">
        <a href="<?= site_url('designtourney/projects/new') ?>" title="Start a design contest" class="action large">Start a Design Contest</a>
        <br />
        <a href="<?= site_url('graphic-design') ?>" title="see how it works">How Design Contests Work</a>
      </div>
    </div>
    <div class="frame grey span-24 prepend-top">
      <div class="span-10 prepend-top">
        <a href="<?= site_url('idea-contests/projects/new') ?>"><img src="<?= site_url('application/images/choose-contest-idea.png') ?>" alt="light bulb for idea contest" /></a>
      </div>
      <div class="span-14 prepend-top last" id="idea">
        <a href="<?= site_url('idea-contests/projects/new') ?>"><h2>Domain Naming</h2></a>
        <a href="<?= site_url('idea-contests/projects/new') ?>"><h2>Company Naming</h2></a>
        <a href="<?= site_url('idea-contests/projects/new') ?>"><h2>Creative Problem Solving</h2></a>
      </div>
      <div class="span-24 text-center prepend-top append-bottom">
        <a href="<?= site_url('idea-contests/projects/new') ?>" title="Start an idea contest" class="action large">Start an Idea Contest</a>
        <br />
        <a href="<?= site_url('how-it-works/idea-contests') ?>" title="see how it works">How Idea Contests Work</a>
      </div>
    </div>
  </div>
</div>
