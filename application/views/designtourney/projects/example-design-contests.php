<div id="example-contest-page">
  <input type="hidden" id="page_num" value="<?= $page_num ?>"/>
  <div id="ajax-loader" class="noprint hidden">
    <img src="<?= site_url('application/images/ajax.gif?vers=1.0', true) ?>" alt="ajax-loader" />
  </div>
  <div id="content" class="container">

  <div id="page-header" itemscope="itemscope" itemtype="http://schema.org/Event">
    <div class="span-24 portalBlock ">
      <div class="portalHeaderEdit">
        <h1>Example Design Contests</h1>
        <a class="action small" id="start-button" href="<?= site_url('designtourney/projects/new') ?>">Start a Design Contest!</a>
      </div>
      <div class="portalContent">
        <?= form_checkbox(array('name' => 'all','id' => 'all', 'checked' => empty($filter))) ?>
        <?= form_label('All', 'all') ?>
        <br/>
        <?= form_checkbox(array('name' => 'designs[]','id' => 'logo-design','value' => 'logo', 'checked' => in_array('1', $filter))) ?>
        <?= form_label('Logo Design', 'logo-design') ?>
        <?= form_checkbox(array('name' => 'designs[]','id' => 'webpage','value' => 'webpage', 'checked' => in_array('33', $filter))) ?>
        <?= form_label('Web Page Design', 'webpage') ?>
        <?= form_checkbox(array('name' => 'designs[]','id' => 'stationery','value' => 'stationery', 'checked' => in_array('13', $filter))) ?>
        <?= form_label('Stationery Design', 'stationery') ?>
        <?= form_checkbox(array('name' => 'designs[]','id' => 'other','value' => 'other', 'checked' => in_array('17', $filter))) ?>
        <?= form_label('Other', 'other') ?>
      </div>
    </div>
  </div>
  <div id="projects">
  <div class="pagination right"><?= $this->pagination->create_links(); ?></div>
    <? foreach($projects as $project): $numEntries = $project->entryCount; $project = $projectObject->load($project) ?>
      <? $winner = null; ?>
        <div class="span-24">
        <? $entries = $project->getUniqueEntries(); ?>
        <? if(count($entries)<4): ?>
          <? $filter = array() ?>
          <? foreach ($entries as $value): ?>
            <? array_push($filter, $value->id) ?>
          <? endforeach ?>
          <? $entries = array_merge($entries, $project->getMoreEntries($filter, 4-count($entries))) ?>
        <? endif ?>
        <? foreach ($entries as $key => $value): ?>
          <? $entry = $entryObject->load($value);
              if($value->is_winner)
              {
                $place='winner';
                if(empty($winner))
                  $winner = $value->user_name;
              }
              else
                $place='runner-up';
          ?>
          <? $image = $entry->file()->thumb(); ?>
          <div id="thumbnail" class="thumb span-5">
            <a class="image_preview" href="<?= createProjectURL($project) ?>">
              <img src="<?= $image ?>" alt="#<?= $key ?>"/>
              <div class="<?= $place ?>"></div>
            </a>
            <div class="image-tip hidden">
              <img src="<?= $image ?>" alt="#<?= $entry->number ?>" />
            </div>
          </div>
        <? endforeach ?>
        <div class="right info-box span-4 last">
          Contest Type: <?= $project->projectType()->name ?><br/>
          Cost: <?= money($project->combinedPrizeAmounts(), true) ?><br/>
          Entries: <?= $numEntries ?><br/>
          Winner: <a href="<?= site_url('profile').$winner ?>"><?=$winner ?></a><br/>
          <a class="action silver small" href="<?= createProjectURL($project) ?>">View Contest</a>
        </div>
      </div>
    <? endforeach ?>
    <div class="pagination right append-bottom prepend-top"><?= $this->pagination->create_links(); ?></div>
   </div>

    <div class="align-center clear">
    </div>
  </div>
</div>
