  <div id="header-yellow"></div>
  <div id="content" class="start-a-contest">
    <div class="container">
      <div class="span-23 start-a-design append-bottom">
        <img src="#" class="right"></img>
        <h1>Start a Design Contest</h1>
      </div>
      <div class="span-24">
        <div class="span-21">
          <ul id="tabs">
            <li><a href="#project-type" id="tab1">Design Project Type</a></li>
            <li><a href="#create-brief" id="tab2">Design Brief</a></li>
            <li><a href="#contest-details" id="tab3">Design Contest Details</a></li>
          <ul>
        </div>
        <div class="span-3 last">
          <a href="#start-contest" class="action disabled right">Start Your Contest</a>
        </div>
      </div>
    </div>
    <div class="tabContent step-1" id="project-type">
      <? include('application/views/designtourney/projects/project-types.php'); ?>
    </div>
    <div class="step-2" id="create-brief">
      <div id="create-brief"></div>
    </div>
    <div class="step-3" id="contest-details">
      <? include('application/views/designtourney/projects/contest-details.php'); ?>
    </div>
    <div class="step-4" id="start-contest">
      <? include('application/views/designtourney/projects/start-contest.php'); ?>
    </div>
        
    <?= form_hidden('project_type_id',''); ?>
    <?= form_hidden('draft_id', $draft->id ); ?>
  </div>
