  <div id="header-yellow"></div>
  <div id="content" class="start-a-contest">
    <div class="container">
      <div class="span-23 start-a-design append-bottom">
        <img src="#" class="right"></img>
        <h1>Start a Design Contest</h1>
      </div>
    </div>
    <div class="container">
      <div id="tabs">
        <ul>
          <li><a href="#project-type">Design Project Type</a></li>
          <li><a href="#create-brief">Design Brief</a></li>
          <li><a href="#contest-details">Design Contest Details</a></li>
        <ul>
      </div>
      <a href="#start-contest" class="action disabled right">Start Your Contest</a>
    </div>

    <div class="tabContent step-1" id="project-type">
      <? include('application/views/designtourney/projects/project-types.php'); ?>
    </div>
    <div class="tabContent step-2" id="create-brief">
      <? include('application/views/designtourney/projects/create-brief.php'); ?>
    </div>
    <div class="tabContent step-3" id="contest-details">
      <? include('application/views/designtourney/projects/contest-details.php'); ?>
    </div>
    <div class="tabContent step-4" id="start-contest">
      <? include('application/views/designtourney/projects/start-contest.php'); ?>
    </div>
    
    <?= form_hidden('project_type_id',''); ?>
  </div>
