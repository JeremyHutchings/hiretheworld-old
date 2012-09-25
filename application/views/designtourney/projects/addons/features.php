<? $new_contest = isset($new_contest) ? $new_contest : false ?>
<div class="span-22 prepend-top">
  <h3 class="title features">Add features</h3>
</div>

<div class="span-22 category-description">
  Add any of these features to ensure a great contest with maximized results!
</div>

<div class="span-23" id="new-project-features">
  <? foreach( $project->features('existing') as $feature ): ?>
    <? if( !$project->has($feature) || $new_contest ): ?>
      <? $add_classes =  $project->has($feature) ? 'added silver' : '' ?>
      <? $add_label =  $project->has($feature) ? 'ADDED' : 'ADD' ?>
      <? $add_icon = $project->has($feature) ? 'check' : 'add' ?>
      <div class="addon-box span-10" id="<?= $feature['code'] ?>-box">
        <?= form_checkbox(array('name'=>'features['.$feature['id'].']', 'id'=>$feature['code'] ,'value'=>$feature['id'],'checked'=> $project->has($feature), 'class' => 'hidden')) ?>
        <div class="addon-name"><?= $feature['name'] ?></div>
        <div class="addon-price">Free</div>
        <div class="addon-description"><?= $feature['description'] ?></div>
        <a href="#" class="action add-btn multi-click <?= $add_classes ?>">
          <div class="icon <?= $add_icon ?>"></div>
          <div class="text"><?= $add_label ?></div>
        </a>
      </div>
    <? endif ?>
  <? endforeach ?>

  <? foreach( $project->features('not-existing') as $feature ): ?>
    <? if($feature['can_edit']) : ?>
      <? $has_feature = $project->has($feature) || ($project->has('nda') and $feature['code'] == 'see'); ?>
      <? $disabled = ($has_feature && !$new_contest) ? 'disabled' : '' ?>

      <? $add_classes =  $has_feature ? 'added silver' : '' ?>
      <? $add_label =  $has_feature ? 'ADDED' : 'ADD' ?>
      <? $add_icon = $has_feature  ? 'check' : 'add' ?>

      <div class="addon-box span-10" id="<?= $feature['code'] ?>-box">
        <?= form_checkbox(array('name'=>'features['.$feature['id'].']', 'id'=>$feature['code'], 'value'=>$feature['id'], 'checked'=> $has_feature, 'class' => 'hidden' )) ?>
        <div class="addon-name">
          <? if( $feature['code'] == 'nda' ) : ?>
            Stealth Mode
          <? else : ?>
            <?= $feature['name'] ?>
          <? endif ?>
        </div>
        <div class="addon-price"><?= money($feature['price'],true) ?></div>
        <div class="addon-description">
          <?= $feature['description'] ?>
          <? if( ($feature['code']=='nda') and (!$project->has('nda')) ): ?>
              Note: Non-Disclosure includes Search Engine Exclusion
          <? endif ?>
          <? if( $feature['code'] == 'see' ): ?>
            <?
              // If we're looking at SEE, then display a note about
              // inclusion in stealth mode
            ?>
            <br />
            Search Engine Exclusion is included in Stealth Mode.
          <? endif ?>

        </div>
        <a href="#" class="action add-btn multi-click <?= $add_classes ?> <?= $disabled ?>">
          <div class="icon <?= $add_icon ?>"></div>
          <div class="text"><?= $add_label ?></div>
        </a>
      </div>
    <? endif ?>
  <? endforeach ?>

  <? // ONLY SHOW CONTEST EXTENSION IF WE ARE ON THE ADDONS PAGE ?>
  <? if( !$new_contest ) : ?>
    <? $add_classes =  $project->extended ? 'added silver disabled' : '' ?>
    <? $add_label =  $project->extended ? 'ADDED' : 'ADD' ?>
    <? $add_icon = $project->extended ? 'check' : 'add' ?>
    <div class="addon-box span-10">
      <?= form_checkbox(array('name'=>'extend','id'=>'extend','value'=>1,'checked'=>false, 'class'=> 'hidden')) ?>
      <div class="addon-name">Extend your contest</div>
      <div class="addon-price"><?= money(project::$_EXTENSION_FEE,true) ?></div>
      <div class="addon-description"><?= 'Extend your contest for ' . project::$_EXTENSION_LENGTH . ' days if you need more time to pick a winner or you want to see more entries come in' ?></div>
      <a href="#" class="action add-btn multi-click <?= $add_classes ?>">
        <div class="icon <?= $add_icon ?>"></div>
        <div class="text"><?= $add_label ?></div>
      </a>
    </div>
  <? endif ?>

  <? // SHOW THE CONTEST LENGTH SLIDER WHEN STARTING A NEW CONTEST // ?>
  <? if( $new_contest ) : ?>
    <? $tl = $project->feature('tl', true); ?>
    <div class="addon-box span-10">
      <div class="addon-name">Contest Timeline</div>
      <div class="addon-price"><span id="contest-timeline-length-value">Included</span></div>
      <div class="addon-description">
        Your Contest Length is:
        <span class="contest-timeline-length">
          <span id="contest-timeline-length-days"><?= empty($project->length) ? 7 : $project->length ?></span> Days
        </span>
        <div class="span-8 value-slider-container last">
          <div id="length" class="value-slider"></div>
          <div id="length-labels"></div>
        </div>
        <div class="span-8 contest-length"></div>
        <?= form_hidden ('length', $project->length ) ?>
      </div>
    </div>
  <? endif ?>
</div>