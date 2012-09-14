<div id="content" itemscope="itemscope" itemType="http://schema.org/CreativeWork" >
  <div id="entry-page" class="container">
    <? $this->load->view('projects/header') ?>
    <?
      $ci =& get_instance();
      $ci->load->helper('miniprofile');
      $thumb = $ci->load->model_temp('entry');
      $dtuser = $ci->load->model_temp('dt_user');
      // This variable is set if we are coming from a designer page, rather than a contest page.
      $dset = $this->input->get('d');
      ?>
    <? if( $this->auth_user->loggedIn() || empty( $og_title ) ): ?>
      <h2>
        <span itemprop="genre"><?= $entry->project()->projectType()->_html->name ?> Design </span> by
        <a rel="author" href="<?= createProjectURL($entry->project()).'?desid='.$entry->designer()->id ?>">
          <span itemprop="author"><?= $entry->designer()->_html->displayName(false) ?></span>
        </a>
        - Entry No. <?= $entry->number ?> in the <?= $entry->project()->projectType()->_html->name ?> Design Contest "<?= $entry->project()->_html->name ?>"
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

    <div class="images prepend-top append-bottom">
      <div class="<?= ($entry->isWinner()) ? 'winner-ribbon hidden' : '' ?>" ></div>
      <img itemprop="image" src="<?= $entry->file()->link() ?>" alt="<?= $entry->project()->projectType()->_html->name . ' Design by ' . $entry->designer()->_html->displayName(false) . ' - Entry No. ' . $entry->number . ' in the ' . $entry->project()->projectType()->_html->name . ' Design Contest '. $entry->project()->_html->name . '.' ?>" class="entry hidden" />
    </div>

    <? if($this->auth_user->loggedIn() and !empty($entry->description) || empty($og_description)): ?>
      <h2 id="desc-title"><?= $entry->project()->projectType()->_html->name ?> Description:</h2>
      <p><span itemprop="description"><?= $entry->_html->description ?></span></p>
    <? endif ?>

    <? if(!empty($entry->disclaimer)): ?>
      <h2 id="disc-title">Disclaimer:</h2>
      <p><?= nl2br(auto_link($entry->_html->disclaimer, 'both', true)) ?></p>
    <? endif ?>

    <h2 id="mini-profile-title">Entry designed by:</h2>
    <div class="span-23">
      <?
        $arr = array('user' => $entry->designer(), 'showStats' => true, 'limit' => 500);
        $this->load->view('includes/mini-profile/mini-profile-expand', $arr);
      ?>
    </div>

    <?
      // Only display this section if the contest is not blind or the person is allowed to see it.
      // This happens if the contest is not blind OR the contest has ended OR the contest holder is
      // looking at this page OR the entry owner is looking at his own entries.
    ?>
    <? if( !$entry->project()->has('ps') || $entry->project->ended() || $this->auth_user->owns( $entry->project() ) || ( $dset && $this->auth_user->owns( $entry ) ) ): ?>
      <? if ($dset): ?>
        <h2 id="scroller-title">More entries from <?= $entry->designer()->_html->displayName(false) ?>:</h2>
      <? else: ?>
        <h2 id="scroller-title">More entries from this contest:</h2>
      <? endif ?>

      <div id="tS2" class="jThumbnailScroller">
        <div class="jTscrollerContainer">
          <div class="jTscroller">
            <?
              $dtuser->load($entry->designer());
              if ($dset)
              {
                $entrylist = $entry->project()->entries(null, null, "designer_id = ".$entry->designer()->id." AND withdrawn = 0 AND old_withdrawn = 0 AND deleted = 0");
                $suffix = "?d=t";
              }
              else
              {
                $entrylist = $entry->project()->entries(null, null, "withdrawn = 0 AND old_withdrawn = 0 AND deleted = 0");
                $suffix = "";
              }
              foreach ($entrylist as $item):
                $thumb->load($item); ?>
                <? if ($thumb->id == $entry->id): ?>
                  <a class="current" href="<?= createEntryURL($thumb).$suffix ?>"><img itemprop="image" class="thumb" src="<?= $thumb->file()->thumb() ?>" /></a>
                <? else: ?>
                  <a href="<?= createEntryURL($thumb).$suffix ?>"><img itemprop="image" class="thumb" src="<?= $thumb->file()->thumb() ?>" /></a>
                <? endif ?>
            <? endforeach ?>
          </div>
        </div>
      </div>

      <div id="entry-nav" class="append-bottom">
        <a href="#" id="prev"><< Previous Entry</a>
        <a href="#" id="next">Next Entry >></a>
      </div>

      <? if( $entry->project()->winnersSelected() ): ?>
        <h3 class="align-center center">Want a unique <?= $name ?> design like this one?</h3>
        <div class="span-18 prepend-2 center last">
          <a class="action span-18 prepend-3 large" href="<?= site_url('designtourney/projects/new') . '?pti=' . $project->projectType()->id . '&amp;step=2' ?>">Get Your Perfect <?= ($name=='custom' ? ucwords($name).' Design' : ucwords($name) ) ?> Now!</a>
        </div>
        <? $this->load->view('includes/did-you-know') ?>
      <? endif ?>
    <? endif ?>

    <?
      if
      (
        ($this->auth_user->owns($entry->project()) || $this->auth_user->owns($entry)) &&
        ((!$entry->project()->winnersSelected()) || $this->auth_user->isAdministrator())
      ):
    ?>
      <?= $this->load->view('designtourney/projects/entry_discussion') ?>
    <? endif ?>
  </div>
</div>
