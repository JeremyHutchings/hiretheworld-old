<input type="hidden" id="base_url" value="<?= base_url() ?>" />
<input type="hidden" id="page_num" value="<?= $page_num ?>"/>
<div id="ajax-loader" class="noprint hidden">
      <img src="<?= site_url('application/images/ajax.gif?vers=1.0', true) ?>" alt="ajax-loader" />
  </div>
<div id="content" class="container">

<div id="page-header" itemscope="itemscope" itemtype="http://schema.org/Event">
  <div class="span-24 portalBlock ">
    <div class="portalHeaderEdit">
      <h3>Example Design Contests</h3>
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
<div id='projects'>
  <div class="pagination right append-top prepend-bottom"><?= $this->pagination->create_links(); ?></div>
  <? foreach($projects as $project): $project = $projectObject->load($project) ?>
      <div class="span-24">
      <? $entries = $project->getUniqueEntries();
        $numEntries = count($entries); ?>
      <? for( $i=0; $i<4; $i++ ): ?>
      <?  if( $numEntries > $i )
            $entry = $entryObject->load($entries[$i]);
          if($i==0)
          {
            $place='winner';
            $winner = $entries[$i]->user_name;
          }
          else
            $place='runner-up';
      ?>
      <? $container = $this->config->item('container_bucket'); ?>
      <? $image = get_link($container, $project->thumbsBucket().'/'.$entry->name()); ?>
      <div id="thumbnail" class="thumb">
        <a class="image_preview" href="<?= site_url('designtourney/project').url_title($project->name).'/'.$project->id ?>">
          <img src="<?= $image ?>" alt="#<?= $i ?>"/>
          <div class="<?= $place ?>"></div>
        </a>
        <div class="image-tip hidden">
          <img src="<?= $image ?>" alt="#<?= $entry->number ?>" />
        </div>
      </div>
      <? endfor ?>
      <div class="right info-box">
        Contest Type: <?= $project->projectType()->name ?><br/>
        Cost: <?= money($project->combinedPrizeAmounts(), true) ?><br/>
        Entries: <?= $numEntries ?><br/>
        Winner: <a href="<?= site_url('profile').$winner ?>"><?=$winner ?></a><br/>
        <a class="action silver small" href="<?= site_url('designtourney/project').url_title($project->name).'/'.$project->id ?>">View Contest</a>
      </div>
    </div>
  <? endforeach ?>
  <div class="pagination right append-bottom prepend-top"><?= $this->pagination->create_links(); ?></div>
 </div>

  <div class="align-center clear">
  </div>
</div>
