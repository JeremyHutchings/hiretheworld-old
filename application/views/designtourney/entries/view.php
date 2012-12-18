<div id="content" itemscope="itemscope" itemType="http://schema.org/CreativeWork" >
  <div id="entry-page" class="container">
    <div class="row">
      <div class="span12">
        <div id="page-title">
          <? if ($page == 'designer'): ?>
            <h1 itemprop="name"><?= $user_name."'s entries for ".$project->_html->name ?></h1>
          <? else: ?>
            <h1 itemprop="name"><?= $project->_html->name ?></h1>
          <? endif ?>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="span12">
        <div class="well well-small">
          <? $this->load->view('projects/header-v2') ?>
          <div class="row">
            <div class="span">
              <?
                $ci = &get_instance();
                $ci->load->helper('miniprofile');
                $thumb = $ci->load->model_temp('entry');
                $dtuser = $ci->load->model_temp('dt_user');
                // This variable is set if we are coming from a designer page, rather than a contest page.
                $dset = $this->input->get('d');
              ?>
              <? if( $this->auth_user->loggedIn() || empty( $og_title ) ): ?>
                <h2 class="span">
                  <span itemprop="genre"><?= $entry->project()->projectType()->_html->name ?> Design </span> by
                  <a rel="author" href="<?= createProjectURL($entry->project()).'?desid='.$entry->designer()->id ?>">
                    <span itemprop="author"><?= $entry->designer()->_html->displayName(false) ?></span>
                  </a>
                  - Entry No. <?= $entry->number ?> in the <?= $entry->project()->projectType()->_html->name ?> Design Contest "<?= $entry->project()->_html->name ?>"
                </h2>
              <? elseif( !empty( $og_title ) ) : ?>
                <h2 itemprop="title" class="span"><?= $og_title ?></h2>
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

              <div class="images">
                <div class="<?= ($entry->isWinner()) ? 'winner-ribbon hidden' : '' ?>" ></div>
                <img itemprop="image" src="<?= $entry->file()->link() ?>" alt="<?= $entry->project()->projectType()->_html->name . ' Design by ' . $entry->designer()->_html->displayName(false) . ' - Entry No. ' . $entry->number . ' in the ' . $entry->project()->projectType()->_html->name . ' Design Contest '. $entry->project()->_html->name . '.' ?>" class="entry hidden" />
              </div>

              <? if($this->auth_user->loggedIn() and !empty($entry->description) || empty($og_description)): ?>
                <h2 id="desc-title" class="span"><?= $entry->project()->projectType()->_html->name ?> Description:</h2>
                <p class="span"><span itemprop="description"><?= $entry->_html->description ?></span></p>
              <? endif ?>

              <? if (!empty($tags)): ?>
                <h2 id="tags-title" class="span">Tags:</h2>
                <div id="tag-cloud">
                  <? foreach ($tags as $tag): ?>
                    <a class="tag"><?= $tag ?></a>
                  <? endforeach ?>
                </div>
              <? endif ?>

              <? if(!empty($entry->disclaimer)): ?>
                <h2 id="disc-title" class="span">Disclaimer:</h2>
                <p class="span" style="word-break: break-all"><?= nl2br(auto_link($entry->_html->disclaimer, 'both', true)) ?></p>
              <? endif ?>

              <h2 id="mini-profile-title" class="span">Entry designed by:</h2>
              <div class="row">
                <div class="span-full">
                  <?
                    $arr = array('user' => $entry->designer(), 'showStats' => true, 'limit' => 500);
                    $this->load->view('includes/mini-profile/mini-profile-expand', $arr);
                  ?>
                </div>
              </div>

              <?
                // Only display this section if the contest is not blind or the person is allowed to see it.
                // This happens if the contest is not blind OR the contest has ended OR the contest holder is
                // looking at this page OR the entry owner is looking at his own entries.
              ?>
              <? if( !$entry->project()->has('ps') || $entry->project->ended() || $this->auth_user->owns( $entry->project() ) || ( $dset && $this->auth_user->owns( $entry ) ) ): ?>
                <? if ($dset): ?>
                  <h2 id="scroller-title" class="span">More entries from <?= $entry->designer()->_html->displayName(false) ?>:</h2>
                <? else: ?>
                  <h2 id="scroller-title" class="span">More entries from this contest:</h2>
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
                    <a class="action span-18 prepend-3 large" href="<?= site_url('start-a-design-contest/'.$project->projectType()->url_name) ?>">Get Your Perfect <?= ($name=='custom' ? ucwords($name).' Design' : ucwords($name) ) ?> Now!</a>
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
                <?= $this->load->view('designtourney/projects/entry_discussion', array(
                      'assets' => $assets
                )) ?>
              <? endif ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
