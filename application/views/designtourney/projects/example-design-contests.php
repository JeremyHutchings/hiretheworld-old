<div id="content" class="container">

<div id="page-header" itemscope="itemscope" itemtype="http://schema.org/Event">
  <div class="span-24 portalBlock ">
    <div class="portalHeaderEdit">
      <h3>Example Design Contests</h3>
      <a class="action append-bottom medium" href="<?= site_url('designtourney/projects/new') ?>">Start a Design Contest!</a>
    </div>
    <div class="portalContent">
      <?= form_checkbox('all','', TRUE) ?>
      <?= form_label('All', 'all') ?>
      <br/>
      <?= form_checkbox('logos','', TRUE) ?>
      <?= form_label('Logo Design', 'logos') ?>
      <?= form_checkbox('websites','', TRUE) ?>
      <?= form_label('Web Page Design', 'websites') ?>
      <?= form_checkbox('stationery','', TRUE) ?>
      <?= form_label('Stationery Design', 'stationery') ?>
      <?= form_checkbox('other','', TRUE) ?>
      <?= form_label('Other', 'other') ?>
    </div>
  </div>
</div>
  <div class="pagination right append-top prepend-bottom"><?= $this->pagination->create_links(); ?></div>
  <? foreach($projects as $project): $project = $projectObject->load($project) ?>
    <? $numEntries = $project->numberOfEntries()?>
      <? if($numEntries>0): ?>
      <div class="span-24">
      <?$entries=$project->entries();
        for($i=0;$i<4;$i++){
           if($numEntries>$i){
             $entry=$entryObject->load($entries[$i]);
             if($i==0){
              $place='winner';
              $winner=$entry->designer()->user_name;
             }else
              $place='runner-up';
             $container = $this->config->item('container_bucket');
             $image = get_link($container, $entry->project()->thumbsBucket().'/'.$entry->name());
             echo '<div class="'.$place.'">
                    <a class="image_preview" href="'.site_url('designtourney/entries/view').$entry->id.'"><img src="'.$image.'" alt="#'.$i.'" /></a>'.
                    '<div class="tooltip">
                      <img src="'.$image.'" alt="#'.$entry->number.'" />
                      <div class="text-left font-white word-wrap">
                        '.$entry->description."<br /><hr />".nl2br($entry->disclaimer).'
                      </div>
                    </div>
                  </div>';
           }
        } ?>
        <div class="span-5 right info-box">
          Contest Type: <?= $project->projectType()->name ?><br/>
          Cost: <?= money($project->combinedPrizeAmounts(), true) ?><br/>
          Entries: <?= $numEntries ?><br/>
          Winner: <a href="<?= site_url('profile').$winner ?>"><?=$winner ?></a><br/>
          <a class="action silver small" href="<?= site_url('designtourney/project').url_title($this->project->name).'/'.$project->id ?>">View Contest</a>
        </div>
      </div>
    <? endif ?>
  <? endforeach ?>
  <div class="pagination right append-bottom prepend-top"><?= $this->pagination->create_links(); ?></div>

  <div class="align-center clear">
  </div>
</div>