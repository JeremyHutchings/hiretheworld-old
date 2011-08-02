
<div id="new-project" onload="init()">
  <div id="header-yellow">
    <? /*<div class="container">
      <h1>Select Your Contest Type:</h1>
      <div class="coming-soon-arrow">
        <img src="<?= site_url('application/images/coming-soon-arrow.png') ?>" alt="coming soon arrow" />
      </div>
      <div id="sub-tabs" class="icons">
        <ul>
          <li class="current design"><a href="<?= HTW.'designtourney/projects/new/' ?>">Design Contests</a></li>
          <li class="idea"><a href="<?= HTW.'idea-contests/projects/new/' ?>">Idea Contests</a></li>
          <li class="video"><a href="<?= HTW.'viral-contests/contests/new/' ?>">Video Contests</a></li>
          <li class="sound"><a href="#">Sound Contests</a></li>
        </ul>
      </div> */ ?>
    </div>
  </div>
  <div id="content">
    <div class="container">
      <div class="span-23 start-a-design append-bottom">
        <div class="span-11"><h1>Start a Design Contest</h1></div>
        <div class="span-11">
          <img src="#"></img>
        </div>
      </div>
    </div>
    <div class="container">
      <div id="tabs">
      <ul>
        <li><a href="#project-type">Design Project Type</a></li>
        <li><a href="#create-brief">Design Brief</a></li>
        <li><a href="#contest-details">Design Contest Details</a></li>
        <li><a href="#start-contest">Start Your Contest</a><li>
      <ul>
      </div>
    </div>
    
        <div class="tabContent" id="project-type">
          <? include('application/views/designtourney/projects/project-types.php'); ?>
        </div>
        <div class="tabContent" id="create-brief">
          <? include('application/views/designtourney/projects/create-brief.php'); ?>
        </div>
        <div class="tabContent" id="contest-details">
          <? include('application/views/designtourney/projects/contest-details.php'); ?>
        </div>
        <div class="tabContent" id="start-contest">
          <? include('application/views/designtourney/projects/start-contest.php'); ?>
        </div>

    </div> 
  </div>
</div>
