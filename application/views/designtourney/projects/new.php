  <div id="header-yellow"></div>
  <div class="start-a-contest">
    <div class="container">
      <div class="span-23 start-a-design append-bottom">
        <img src="#" class="right"></img>
        <h1>Start a Design Contest</h1>
      </div>
      <div class="span-24">
        <div class="span-21">
          <ul id="tabs" class="steps">
            <li class="current"><span>1</span><a href="#project-type" id="tab1">Design Project Type</a></li>
            <li class="future"><span>2</span><a href="#create-brief" id="tab2">Design Brief</a></li>
            <li class="future"><span>3</span><a href="#contest-details" id="tab3">Design Contest Details</a></li>
            <li class="future"><span>4</span><a href="#start-contest" id="tab4" class="action disabled right">Start Your Contest</a></li>
          <ul>
        </div>
      
      </div>
    </div>
    <div class="tabContent step-1" id="project-type">
      <? $this->load->view('designtourney/projects/project-types'); ?>
    </div>

    <form id="brief-form" action="<?= HTW.'designtourney/ajax/saveBrief' ?>" method="post" enctype="multipart/form-data">
    <div class="step-2" id="create-brief">
    </div>
    <div class="step-3" id="contest-details">
    </div>
    <div class="step-4" id="start-contest">
    </div>
    </form>
  </div>
