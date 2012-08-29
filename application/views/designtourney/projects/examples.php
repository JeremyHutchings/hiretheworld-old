<div id="page-header-wrapper">
  <div class="page-header container">
    <h1>Design Contests Gallery</h1>
    <h2>The easiest &amp; most affordable way to buy custom graphic design</h2>
    <div class="header-cta left span-24">
      <ol class="steps left">
        <li>Tell us what you need designed</li>
        <li>Get 50 - 200+ designs created in a few days</li>
        <li>Choose the design you love or your money back</li>
      </ol>
      <a class="action medium right header-start-btn" href="<?= site_url('designtourney/projects/new/') ?>">Start a Design Contest</a>
    </div>
    <?= form_hidden('selected_filters', json_encode($filters)) ?>
    <select class="filters span-4 htw">
      <option value="all">All Designs</option>
      <option value="logo">Logo Design</option>
      <option value="webpage">Web Page Design</option>
      <option value="stationery">Business Card Design</option>
      <option value="other">Other</option>
    </select>
    <div class="select-values span-14"></div>
  </div>
</div>
<div id="page-social" class="clearfix">
  <?php
    $data['assets']['share_ref'] = 'design-examples';
    $data['assets']['share_link'] = site_url('graphic-design/examples/all/');

    // no spanning
    $data['box_span'] = '';
    $data['incentives_class'] = '';

    $this->session->set_userdata('social_ref', 'design-examples');
    if( !$this->input->is_ajax_request() )
      $this->load->view('includes/social-widgets/social-widget-hor', $data);
  ?>
</div>

<div id="designs" class="clearfix">
  <div class="navigation hidden"><?= $this->pagination->create_links(); ?></div>
  <? // ONE CTA BUTTON PER PAGE // ?>
  <? $seen_cta = false ?>
  <? foreach($projects as $project) : ?>
    <?
      $this->load->helper('string');

      $numEntries = $project->entryCount;
      $cost = money($project->prize_amount, true);
      $project_type = $project->project_type;
      $project_global_id = $project->global_id;

      $project = $projectObject->load($project);
      $winner = $project->winners(1);
      $winner_entry = $winner->entry();

      $width = round(min(450 * sqrt(pow($numEntries, 0.8) / 250), 250));

      $show_cta = ((mt_rand(0, 1000) / 10) > 70); // 30% chance, So we get a random position on each page

      $love_count = isset($project_loves[$project_global_id]) ? $project_loves[$project_global_id] : 0;
      $view_count = isset($project_views[$project_global_id]) ? $project_views[$project_global_id] : 0;
      $loved = (isset($user_loves[$project_global_id]) && $user_loves[$project_global_id] == 1);
    ?>
    <? if( $show_cta && !$seen_cta) : ?>
      <? $seen_cta = true ?>
      <div class="design-wrapper">
        <div class="design cta-box" >
          <a href="<?= site_url('designtourney/projects/new/') ?>" class="action huge cta">Start a Design Contest</a>
        </div>
      </div>
    <? endif ?>

    <div class="design-wrapper">
      <div class="design">
        <?= form_hidden('project_id', $project->id); ?>
        <div class="design-title hidden"><a class="title-view" href="#"><h3><?=$project->name ?></h3></a></div>
        <div class="design-cycle">
          <div class="runner-up-ribbon hidden"></div>
          <div class="winner-ribbon hidden"></div>
          <div class="thumbs" style="display: inline-block;">
            <img alt="Design Contest Entry" src="<?= $winner_entry->file()->thumb() ?>" style="width: <?= $width ?>px;" width="<?= $width ?>" height="<?= $width ?>" class="project-thumb">
          </div>
          <div class="hover-project-info hidden">
            <p>
            <?= ucwords($project->owner(true)->displayName()) ?> paid <strong><?= $cost ?></strong> and got <strong><?= $numEntries ?></strong> designs!
            </p>
          </div>
        </div>
        <div class="project-info hidden">
          <b>Contest Type:</b> <?= $project_type ?><br/>
          <b>Cost:</b> <?=$cost ?><br/>
          <b>Entries:</b> <?= $numEntries ?><br/>
          <b>Description: </b><br />
          <?= $project->public_description ?>
        </div>
        <div class="project-stats">
          <div class="left">
            <span class="short"><?= $cost ?> <?= $project_type ?></span>
            <span class="extended hidden"><a class="title-view" href="#"><?= $project_type ?> design contest: <?= $numEntries ?> custom designs / <?= $project->designersCount() ?> designers / <?= $project->length ?> days - Only <?= money($cost, true) ?></a></span>
          </div>
          <div class="right clearfix views-loves">
            <a class="views" href="<?= createProjectURL($project) ?>">
              <?= form_hidden('project_global_id', $project_global_id) ?>
              <span class="count"><?= $view_count ?></span>
            </a>
            <a class="loves <?= $loved ? 'loved' : '' ?> love-btn" href="<?= site_url('designtourney/projects/love/'. $project_global_id . '/' . $loved)  ?>"><?= $love_count ?></a>
          </div>
        </div>
      </div>
    </div>
  <? endforeach ?>
</div>
<? //$this->htw_debug->profile() ?>