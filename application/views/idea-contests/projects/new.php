<? foreach( project::$_BUDGET_TYPES as $budgetType ): ?>
  <input type="hidden" id="<?= $budgetType['name'] ?>-type-id" value="<?= $budgetType['id'] ?>" />
<? endforeach ?>
<div id="new-project">
  <div id="budget-box">
    <? #include('budget_box.php'); ?>
  </div>
  <div id="header-yellow">
    <div class="container">
      <h1>Select Your Contest Type:</h1>
      <div class="coming-soon-arrow">
        <img src="<?= site_url('application/images/coming-soon-arrow.png') ?>" alt="coming soon arrow" />
        <img src="<?= site_url('application/images/coming-soon-arrow.png') ?>" alt="coming soon arrow" />
      </div>
      <div id="sub-tabs" class="icons">
        <ul>
          <li class="design"><a href="<?= HTW.'designtourney/projects/new/' ?>">Design Contests</a></li>
          <li class="idea current"><a href="<?= HTW.'idea-contests/projects/new/' ?>">Idea Contests</a></li>
          <li class="video"><a href="#">Video Contests</a></li>
          <li class="sound"><a href="#">Sound Contests</a></li>
        </ul>
      </div>
    </div>
  </div>
  <div id="content" class="prepend-top">
    <div class="container">
      <? foreach( $categories as $category ): $category = $categoryObject->load($category) ?>
        <div class="span-24 append-bottom">
          <div class="span-3">
            <h3><?= $category->name ?></h3>
          </div>
          <div class="span-21 last">
            <? foreach( $category->projectTypes() as $projectType ): $projectType = $projectTypeObject->load($projectType) ?> 
              <div class="span-6 box">
                <div class="span-6 last">
                  <?= form_hidden('project_type_id',$projectType->id,false) ?>
                  <h4><?= $projectType->name ?></h4>
                  <?= $projectType->description ?>
                </div>
              </div>
            <? endforeach ?>
          </div>
        </div>
      <? endforeach ?>
      <div class="span-24 align-right">
          <a href="#" class="action large" id="step-1">Continue</a>
      </div>
    </div>
  </div>
</div>
</div>
