<div id="content" itemscope="itemscope" itemType="http://schema.org/CreativeWork" >
  <div id="entry-page" class="container">
    <? $this->load->view('projects/header') ?>
    <? if( $this->auth_user->loggedIn() || empty( $og_title ) ): ?>
      <h2>
        <span itemprop="genre"><?= $entry->project()->projectType()->_html->name ?> Design </span> by
        <a rel="author" href="<?= profileLink($entry->designer()) ?>">
          <span itemprop="author"><?= $entry->designer()->_html->user_name ?></span>
        </a>
        - Entry No. <?= $entry->number ?>
      </h2>
    <? elseif( !empty( $og_title ) ) : ?>
      <h2 itemprop="title"><?= $og_title ?></h2>
    <? endif ?>

    <? $name = strtolower($project->projectType()->_html->name) ?>
    <? if( $entry->isWinner() ): ?>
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
    <div class = "span-24">
      <img itemprop="image" src="<?= $entry->file()->link() ?>" alt="<?= $entry->project()->winnersSelected() ? $ratingDescription.' by '.$entry->designer()->_html->user_name : 'Entry' ?>" class="prepend-top append-bottom entry hidden" />
    </div>

    <? if($this->auth_user->loggedIn() and !empty($entry->description) || empty($og_description)): ?>
      <h5><?= $entry->project()->projectType()->_html->name ?> Description:</h5>
      <p><span itemprop="description"><?= $entry->_html->description ?></span></p>
    <? elseif( !empty( $og_description ) ) : ?>
      <h5 itemprop="description"><?= $og_description ?></h5>
    <? endif ?>

    <? if(!empty($entry->disclaimer)): ?>
      <h5>Disclaimer:</h5>
      <p><?= nl2br(auto_link($entry->_html->disclaimer, 'both', true)) ?></p>
    <? endif ?>

    <? if( !$entry->project()->winnersSelected() or $this->auth_user->isAdministrator() ): ?>
      <div class="contest">
        <?= $this->load->view('comments/form', array(
          'system_project_id' => $entry->project()->project_get_project_id(),
          'employer_id' => $entry->project()->owner_id,
          'freelancer_id' => $entry->designer_id
        )); ?>
      </div>
      <div class="contest comments span-24 last">
        <div class="comment-thread">
          <?= $this->load->view('comments/list'); ?>
        </div class="comment-thread">
      </div>
    <? else: ?>
      <h3 class="align-center center">Want a unique <?= $name ?> design like this one?</h3>
      <div class="span-18 prepend-2 center last">
        <a class="action span-18 prepend-3 large" href="<?= site_url('designtourney/projects/new') . '?pti=' . $project->projectType()->id . '&amp;step=2' ?>">Get Your Perfect <?= ($name=='custom' ? ucwords($name).' Design' : ucwords($name) ) ?> Now!</a>
      </div>
    <? endif ?>
  </div>
</div>
