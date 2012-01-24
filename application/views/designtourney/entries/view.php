<div id="content" itemscope="itemscope" itemType="http://schema.org/CreativeWork" >
  <div id="entry-page" class="container">
    <? $this->load->view('projects/header') ?>
    <h2>
      <span itemprop="genre"><?= $entry->project()->projectType()->_html->name ?> Design </span> by
      <a rel="author" href="<?= site_url('freelancer-profile/'.$entry->designer()->_uri->user_name) ?>">
        <span itemprop="author"><?= $entry->designer()->_html->user_name ?></span>
      </a>
      - Entry No. <?= $entry->number ?>
    </h2>

    <? $name = strtolower($project->projectType()->_html->name) ?>
    <? if( $entry->rank() ): ?>
      <? $ratingDescription = 'Best '.$name.' design' ?>
    <? elseif( $entry->rating == 5 ): ?>
      <? $ratingDescription = 'Amazing '.$name.' design' ?>
    <? elseif( $entry->rating == 4 ): ?>
      <? $ratingDescription = 'Great '.$name.' design' ?>
    <? elseif( $entry->rating == 3 ): ?>
      <? $ratingDescription = 'Good '.$name.' design' ?>
    <? else: ?>
      <? $ratingDescription = $project->projectType()->_html->name.' design' ?>
    <? endif ?>
    <?
      $bucket = $entry->project()->bucket();
      $container = $this->config->item('container_bucket');
    ?>
    <div class = "span-24">
      <img src="<?= get_link($container,$bucket.'/'.$entry->name()) ?>" alt="<?= $entry->project()->winnersSelected() ? $ratingDescription.' by '.$entry->designer()->_html->user_name : 'Entry' ?>" class="prepend-top append-bottom entry hidden" />
    </div>

    <? if(!empty($entry->description)): ?>
      <h5><?= $entry->project()->projectType()->_html->name ?> Description:</h5>
      <p><span itemprop="description"><?= $entry->_html->description ?></span></p>
    <? endif ?>

    <? if(!empty($entry->disclaimer)): ?>
      <h5>Disclaimer:</h5>
      <p><?= nl2br($entry->_html->disclaimer) ?></p>
    <? endif ?>

    <? if( !$entry->project()->winnersSelected() or $this->auth_user->isAdministrator() ): ?>
      <div class="discussion-div span-24 last">
        <?= $entry_discussion ?>
      </div>
    <? else: ?>
      <h3 class="align-center center">Want a unique <?= $name ?> design like this one?</h3>
      <div class="span-18 prepend-2 center last">
        <a class="action span-18 prepend-3 large" href="<?= site_url('designtourney/projects/new') . '?pti=' . $project->projectType()->id . '&amp;step=2' ?>">Get Your Perfect <?= ($name=='custom' ? ucwords($name).' Design' : ucwords($name) ) ?> Now!</a>
      </div>
    <? endif ?>
  </div>
</div>
