<div class="navigation hidden"><?= $this->pagination->create_links(); ?></div>
<div id="designs" class="clearfix">
  <div class="filters">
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

  <? foreach($projects as $project) : ?>
    <?
      $this->load->helper('string');
      $numEntries = $project->entryCount;
      $project = $projectObject->load($project);
      $winner = null;
      $entries = $project->getUniqueEntries();
      $entry = $entryObject->load($entries[0]);

      $width = round(min(450 * sqrt(pow($numEntries, 0.8) / 250), 250));
      //$width = 250 * (mt_rand(30,100) / 100);
      $span = mt_rand(2,5);
    ?>
    <div class="design-wrapper">
      <div class="design" >
        <div class="thumbs" style="display: inline-block;">
          <img alt="Design Contest Entry" src="<?= $entry->file()->thumb() ?>" style="width: <?= $width ?>px;" class="project-thumb">
          <? for($i = 1; $i < count($entries); $i++ ) : ?>
            <? $entry = $entryObject->load($entries[$i]); ?>
            <img alt="Design Contest Entry" src="<?= $entry->file()->thumb() ?>" style="width: 250px;" class="cycle runner-up hidden">
          <? endfor ?>
        </div>
        <div class="project-info hidden">
          <b>Contest Type:</b> <?= $project->projectType()->name ?><br/>
          <b>Cost:</b> <?= money($project->combinedPrizeAmounts(), true) ?><br/>
          <b>Entries:</b> <?= $numEntries ?><br/>
          <b>Description: </b><br />
          <?= $project->public_description ?>
          <br />
        </div>
        <div class="project-name">
          <?= $project->organization_name ?>
        </div>
      </div>
    </div>
  <? endforeach ?>
</div>

<?php
/*    <div class="span-24">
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
*/