<!--     <div class="filters">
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
      <?php
      /*
        $data['assets']['share_ref'] = 'design-examples';
        $data['assets']['share_link'] = site_url('designtourney/projects/examples');

        // no spanning
        $data['box_span'] = '';
        $data['incentives_class'] = '';

        $this->session->set_userdata('social_ref', 'design-examples');
        $this->load->view('includes/social-widgets/social-widget-vert', $data);
         */
      ?>
    </div> -->
<div id="page-header-wrapper" s>
  <div class="page-header container">
    <h1>Design Contests Gallery</h1>
    <p>
      Click on each box for more information
    </p>
    <?= form_hidden('selected_filters', json_encode($filters)) ?>
    <select class="filters span-8 htw">
      <option value="all">All Designs</option>
      <option value="logo">Logo Design</option>
      <option value="webpage">Web Page Design</option>
      <option value="stationery">Stationery Design</option>
      <option value="other">Other</option>
    </select>
    <div class="select-values span-14"></div>
  </div>
</div>

<div id="designs" class="clearfix">
  <div class="navigation hidden"><?= $this->pagination->create_links(); ?></div>
  <? foreach($projects as $project) : ?>
    <?
      $this->load->helper('string');
      $numEntries = $project->entryCount;
      $project_global_id = $project->global_id;
      $project = $projectObject->load($project);
      $entries = $project->getUniqueEntries();
      $entry = $entryObject->load($entries[0]);
      $width = round(min(450 * sqrt(pow($numEntries, 0.8) / 250), 250));
      $show_cta = ((mt_rand(0, 1000) / 10) > 98); // 2.5% chance
      $love_count = isset($project_loves[$project_global_id]) ? $project_loves[$project_global_id] : 0;
      $love_text = $love_count == 1 ? $love_count . ' love' : $love_count . ' loves';
      $loved = (isset($user_loves[$project_global_id]) && $user_loves[$project_global_id] == 1);
    ?>
    <? if( $show_cta ) : ?>
      <div class="design-wrapper">
        <div class="design" >
          <a href="<?= site_url('designtourney/projects/new/') ?>" class="action huge cta">Start a Design Contest</a>
        </div>
      </div>
    <? endif ?>

    <div class="design-wrapper">
      <div class="design" >
        <div class="design-cycle">
          <div class="runner-up-ribbon hidden"></div>
          <div class="winner-ribbon hidden"></div>
          <div class="thumbs" style="display: inline-block;">
            <img alt="Design Contest Entry" src="<?= $entry->file()->thumb() ?>" style="width: <?= $width ?>px;" class="project-thumb">
            <? for($i = 1; $i < count($entries); $i++ ) : ?>
              <? $entry = $entryObject->load($entries[$i]); ?>
              <img alt="Design Contest Entry" src="<?= $entry->file()->thumb() ?>" style="width: 250px;" class="cycle runner-up hidden">
            <? endfor ?>
          </div>
          <div class="hover-project-info hidden">
            <p>
              <?= ucwords($project->owner()->displayName()) ?> paid <strong><?= money($project->combinedPrizeAmounts(), true) ?></strong> and got <strong><?= $numEntries ?></strong> designs!
            </p>
          </div>
        </div>
        <div class="project-info hidden">
          <b>Contest Type:</b> <?= $project->projectType()->name ?><br/>
          <b>Cost:</b> <?= money($project->combinedPrizeAmounts(), true) ?><br/>
          <b>Entries:</b> <?= $numEntries ?><br/>
          <b>Description: </b><br />
          <?= $project->public_description ?>
          <br />
          <a href="<?= site_url('designtourney/projects/love/'. $project_global_id . '/' . $loved)  ?>" class="action yellow tiny love-btn"><?= $love_text ?> | <?= $loved ? 'UnLove' : 'Love' ?></a>
        </div>
        <div class="project-stats">
          <div class="center clearfix">
            <div class="views">213</div>
            <div class="comments">421</div>
            <a class="loves love-btn" href="<?= site_url('designtourney/projects/love/'. $project_global_id . '/' . $loved)  ?>"><?= $love_count ?></a>
          </div>
        </div>
        <div class="project-name">
          <p>
            <? if( !empty($project->organization_name) ) : ?>
              <?= $project->organization_name ?>
            <? else : ?>
              <?= $project->name ?>
            <? endif ?>
          </p>
        </div>
      </div>
    </div>
  <? endforeach ?>
</div>
