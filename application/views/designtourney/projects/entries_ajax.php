<?= ( isset($project) and $this->auth_user->owns($project) and !$project->status('Complete') ) ? form_hidden('enable-rating', '1') : '' ?>
<? if ( isset($prizes) ): ?>
  <div id="winner_selection" class="winner_selector">
    <p>Please select an award to assign to this entry.</p>
    <?= form_open('designtourney/entries/winner', array('name'=>'winner', 'id'=>'winner-form')) ?>
    <?= form_dropdown('prize_rank', $prizes, false, 'class="required"') ?>
    <?= form_hidden('id') ?>
    <?= form_close() ?>
  </div>
<? endif ?>
<? if ( $rating == 'yes' ): ?>
  <? if ( $project->numberOfEntries() > 0 ): ?>
    <? for ( $i = 5; $i >= 1; $i-- ): ?>
      <div class="<?= $i == 5 ? 'first-bucket' : '' ?> bucket-shape">
        <div class="bucket-inside-corner left-header-image"></div>
        <div class="bucket-inside background-header">
          <div class="stars<?= $i ?>-big"></div>
          <div class="icon-restore restore" id="restore<?= $i ?>"></div>
        </div>
        <div class="bucket-inside-corner right-header-image"></div>
        <div class="bucket-box containsoverflow">
          <ul class="list" id="list<?= $i ?>">
            <? foreach ( $project->entries(null, 1, array('dt_entries.rating'=>$i, 'dt_entries.deleted'=>0), null) as $entry ): ?>
              <? $entry = $entryObject->load($entry) ?>
              <? $bucket = $entry->project()->thumbsBucket() ?>
              <? $container = $this->config->item('container_bucket') ?>
              <? $rel = get_link($container, $bucket.'/'.$entry->name()) ?>
              <? $rel_small = get_link($container, $entry->project()->thumbsBucket('small').'/'.$entry->name()) ?>
              <li id="li-<?= $entry->id ?>" class="entries-block-rating <?= $entry->isWinner() ? 'winner' : '' ?>">
                <div class="hd" style="height: 1px"></div>
                <div class="bd font-dark">
                  <img class="image_preview" src="<?= $rel_small ?>" alt="#<?= $entry->number ?>" />
                  <div class="tooltip">
                    <img src="<?= $rel ?>" alt="#<?= $entry->number ?>" />
                    <div class="text-left font-white word-wrap">
                      <?= $entry->description.'<br /><hr />'.nl2br($entry->disclaimer) ?>
                    </div>
                  </div>
                </div>
                <div class="ft">
                  <? if ( isset($project) and $this->auth_user->owns($project) and $entry->rating > -1 and !$entry->deleted ): ?>
                  <div class="not-interested">
                    <? if ( !$project->status('Complete') and $project->ended() and !$entry->isWinner() ): ?>
                      [ <a href="#" class="winner">winner</a> ]
                    <? elseif ( $project->ended() and $entry->isWinner() ): ?>
                      Winner # <?= $entry->rank() ?>
                    <? endif ?>
                    <?= form_hidden('entry_id', $entry->id) ?>
                  </div>
                  <? endif ?>
                  <ul class="list-items <?= $entry->rating > 0 ? 'hidden' : '' ?>">
                    <li class="rating-div">
                      <? if ( $entry->isWinner() ): ?>
                        <div class="font-dark last">
                          Winner <?= $entry->isWinner() ?>
                          <? if ($this->auth_user->owns($project)): ?>
                          <p>
                            <a href = "<?= site_url('designtourney/projects/wrapup/'.$project->id.'/#prize-'.$entry->isWinner(), true) ?>">
                            <? if (!$entry->winner()->confirmed): ?>
                              Download Files
                            <? elseif (!$project->status('Complete') && ($entry->winner()->requiresRating() and !$this->auth_user->rated($entry->winner()))): ?>
                              Give Feedback
                            <? endif ?>
                            </a>
                          </p>
                          <? endif ?>
                        </div>
                      <? elseif ( $entry->rating >= -1 and !$entry->deleted ): ?>
                        <? for ( $k = 1; $k <= 5; $k++ ): ?>
                          <?= form_radio('rating_'.$entry->id, $k, $entry->rating == $k, 'class="star"') ?>
                        <? endfor ?>
                      <? endif ?>
                    </li>
                  </ul>
                </div>
              </li>
            <? endforeach ?>
            <li class="entries-block-rating empty"></li>
          </ul>
        </div>
      </div>
     <? endfor ?>
  <? endif ?>
  <div class="bottom-slider-box">
    <div class="navigate-info">
      <div class="nav-left-top">
        <a href="#" class="navigate-image-left back"></a>
      </div>
      <div class="nav-left-bottom">
        <a href="#" class="navigate2-image-left beginning"></a>
      </div>
    </div>
    <div class="slider-images">
      <div class="list-container">
        <? for ( $i = 0; $i > -1; $i--): ?>
          <ul class="list" id="list<?= $i ?>" <?= $i == -1 ? 'style="display: none"' : '' ?>>
            <? foreach ( $project->entries(null, 1, array('dt_entries.rating'=>$i, 'dt_entries.deleted'=>0)) as $entry ): ?>
              <? $entry = $entryObject->load($entry) ?>
              <? $bucket = $entry->project()->thumbsBucket() ?>
              <? $container = $this->config->item('container_bucket') ?>
              <? $rel = get_link($container,$bucket.'/'.$entry->name()) ?>
              <? $rel_small = get_link($container,$entry->project()->thumbsBucket('small').'/'.$entry->name()) ?>
              <li id="li-<?= $entry->id ?>" class="entries-block-rating <?= $entry->isWinner() ? 'winner' : '' ?>">
                <div class="hd" style="height: 1px"></div>
                <div class="bd">
                  <img class="image_preview" src="<?= $rel_small ?>" alt="#<?= $entry->number ?>" />
                  <div class="tooltip">
                    <img src="<?= $rel ?>" alt="#<?= $entry->number ?>" />
                    <div class="text-left font-white word-wrap">
                      <?= $entry->description.'<br /><hr />'.nl2br($entry->disclaimer) ?>
                    </div>
                  </div>
                </div>
                <div class="ft">
                  <? if ( isset($project) and $this->auth_user->owns($project) and $entry->rating > -1 and !$entry->deleted ): ?>
                    <div class="not-interested">
                      <? if ( !$project->status('Complete') and $project->ended() and !$entry->isWinner() ): ?>
                        [ <a href="#" class="winner">winner</a> ]
                      <? endif ?>
                      <?= form_hidden('entry_id', $entry->id) ?>
                    </div>
                  <? endif ?>
                  <ul class="list-items <?= $entry->rating > 0 ? 'hidden' : '' ?>">
                    <li class="rating-div">
                      <? if ( $entry->isWinner() ): ?>
                        <div class="font-dark last">
                          Winner <?= $entry->isWinner() ?>
                          <? if ($this->auth_user->owns($project)): ?>
                          <p>
                            <a href = "<?= site_url('designtourney/projects/wrapup/'.$project->id.'/#prize-'.$entry->isWinner(), true) ?>">
                            <? if (!$entry->winner()->confirmed): ?>
                              Download Files
                            <? elseif (!$project->status('Complete') && ($entry->winner()->requiresRating() and !$this->auth_user->rated($entry->winner()))): ?>
                              Give Feedback
                            <? endif ?>
                            </a>
                          </p>
                          <? endif ?>
                        </div>
                      <? elseif ( $entry->rating >= -1 and !$entry->deleted ): ?>
                        <? for( $k = 1; $k <= 5; $k++ ): ?>
                          <?= form_radio('rating_'.$entry->id, $k, $entry->rating == $k, 'class="star"') ?>
                        <? endfor ?>
                      <? endif ?>
                    </li>
                  </ul>
                </div>
              </li>
            <? endforeach ?>
            <li class="entries-block-rating empty"></li>
          </ul>
        <? endfor ?>
      </div>
    </div>
    <div class="navigate2-info">
      <div class="nav-right-top">
        <a href="#" class="navigate-image-right forward"></a>
      </div>
      <div class="nav-right-bottom">
        <a href="#" class="navigate2-image-right end"></a>
      </div>
    </div>
  </div>
<? else: ?>
  <? if ( count($entries) > 0 ): ?>
    <ul class="entry prepend-1 append-1 last">
      <? foreach ( $entries as $entry ): ?>
        <? $entry = $entryObject->load($entry) ?>
        <? if ( $this->auth_user->canView($entry) or $this->session->userdata('canVote'.$project->id) ): ?>
          <li class="entries-block" itemscope="itemscope" itemType="http://schema.org/CreativeWork">
            <div class="hd <?= $project->winnersSelected() ? 'closed-contests-hd' : 'open-contests-hd' ?>">
              <ul class="list-items">
                <li class="num-div <?= $project->winnersSelected() ? 'closed-contests-num-div' : '' ?>">
                  <? $bucket = $entry->project()->thumbsBucket() ?>
                  <? $container = $this->config->item('container_bucket') ?>
                  <? $rel = $entry->deleted ? get_link($container, 'static'.'/withdrawn.png') : get_link($container, $bucket.'/'.$entry->name()) ?>
                  <? $href = $entry->deleted ? '#' : site_url('designtourney/entries/view/'.$entry->id) ?>
                  <a href="<?= $href ?>" nowrap="nowrap" rel="<?= $rel ?>" class="preview" <title="<?= $entry->description ?>">
                  <meta itemprop="description" content="<?= $entry->description ?>" />
                    <? // in closed contests pages: if the contest type and "Design" is too wide for the entry box, display only the contest type ?>
                    <? $contestType = $project->projectType()->_html->name.' Design' ?>
                    <? if( strlen($contestType) > 22 ): ?>
                      <? $contestType = substr($contestType, 0, strlen($contestType)-7); ?>
                    <? endif ?>
                    <span itemprop="name"><?= $project->winnersSelected() ? $contestType.' ' : '' ?>#<?= $entry->number ?></span>
                  </a>
                </li>
                <? if( $project->winnersSelected() ): ?>
                  <br />
                <? endif ?>
                <li class="name-title-div <?= $project->winnersSelected() ? 'closed-contests-name-title-div' : '' ?>">
                  <span class="no-link <?= $project->winnersSelected() ? '' : 'open-contests-name-title-div-span' ?>">by<?= !$project->winnersSelected() ? ':' : '' ?></span>
                </li>
                <li class="name-div <?= $project->winnersSelected() ? 'closed-contests-name-div' : '' ?>">
                  <a rel="author" href="<?= site_url('freelancer-profile/'.$entry->designer()->_html->user_name) ?>" title="view <?= $entry->designer()->_html->user_name ?>'s profile">
                    <span itemprop="author"><?= $project->winnersSelected() ? $entry->designer()->_html->user_name : $entry->designer()->_html->trimmedUsername() ?></span>
                  </a>
                </li>
                <? if ( $entry->designer()->address()->country()->_html->name != '' ): ?>
                  <li class="country-div" title="<?= $entry->designer()->address()->country()->_html->name ?>">
                    <img src="<?= site_url('application/images/flags/'.$entry->designer()->address()->country()->_html->flag()) ?>" alt="Flag of <?= $entry->designer()->address()->country()->_html->name ?>" />
                  </li>
                <? endif ?>
                <li class="del-div" onClick ="return confirm('Are you sure you wish to delete this entry?')">
                  <? if ( $this->auth_user->owns($entry) and !$entry->deleted and !$entry->isWinner() ): ?>
                    <a href="<?= site_url('designtourney/entries/delete/'.$entry->id) ?>" title="delete">delete</a>
                  <? endif ?>
                </li>
              </ul>
            </div>
            <div class="bd">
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
              <a href="<?= $href ?>" rel="<?= $rel ?>" class="preview" ><img class="image_preview" src="<?= $rel ?>" alt="<?= $project->winnersSelected() ? $ratingDescription.' by '.$entry->designer()->_html->user_name.($entry->designer()->address()->country()->_html->name ? ' from '.$entry->designer()->address()->country()->_html->name : '') : '#'.$entry->number ?>" /></a>
              <div class="tooltip gray18_tooltip_adapter">
                <img src="<?= $rel ?>" alt="#<?= $entry->number ?>" />
                <div class="text-left font-white word-wrap">
                  <?= $entry->description.'<br /><hr />'.nl2br($entry->disclaimer) ?>
                </div>
              </div>
            </div>
            <div class="ft">
              <? if ( isset($project) and !$project->winnersSelected() and $this->auth_user->owns($project) and $entry->rating > -1 and !$entry->deleted and !$entry->isWinner() ): ?>
                <? if ( $project->ended() and !$project->status('Complete') ): ?>
                  <div class="not-interested">
                    [ <a href="#" class="winner">winner</a> ]
                    <?= form_hidden('entry_id', $entry->id) ?>
                  </div>
                <? endif ?>
              <? endif ?>
              <ul class="list-items <?= $project->winnersSelected() ? 'closed-contests-list-items' : 'open-contests-list-items' ?>">
                <? if ( $canViewRatings || $this->auth_user->id == $entry->designer_id ): ?>
                  <? if ( isset($project) ): ?>
                    <li class="thumb-div up-img">
                      <? if ( $this->session->userdata('canVote'.$project->id) ): ?>
                        <a href="#" title="I Like This" id="<?= $entry->id ?>" class="thumb-up"></a>
                      <? else: ?>
                        <img src="<?= site_url('application/images/projects/thumb_up.jpg') ?>" alt="Friend Voting" />
                      <? endif ?>
                    </li>
                  <? endif ?>
                  <? if ( isset( $project ) and $this->auth_user->owns($project) ): ?>
                    <li class="total-div owner">
                      <a class="owner" href="#<?= $entry->id ?>_voters" rel="#<?= $entry->id ?>_voters"><?= $entry->numberOfVotes() ?></a>
                    </li>
                    <div id="<?= $entry->id ?>_voters" class="white_tooltip">
                      <h3><?= $entry->numberOfVotes() ?> votes from:</h3>
                      <p><?= $entry->voters() ?></p>
                    </div>
                  <? elseif ( isset($project) ): ?>
                    <li class="total-div" title="<?= $entry->numberOfVotes() ?> friends like this">
                      <?= $entry->numberOfVotes() ?>
                    </li>
                  <? endif ?>
                  <meta itemprop="interactionCount" content="UserLikes:<?= $entry->numberOfVotes() ?>" />
                  <li class="rating-div">
                    <? if ( $entry->isWinner() ): ?>
                      <div class="font-dark last">Winner <?= $entry->isWinner() ?>
                        <? if ($this->auth_user->owns($project)): ?>
                          <br \>
                          <a href = "<?= site_url('designtourney/projects/wrapup/'.$project->id.'/#prize-'.$entry->isWinner(), true) ?>">
                          <? if (!$entry->winner()->confirmed): ?>
                            Download Files
                          <? elseif (!$project->status('Complete') && ($entry->winner()->requiresRating() and !$this->auth_user->rated($entry->winner()))): ?>
                            Give Feedback
                          <? endif ?>
                          </a>
                        <? endif ?>
                      </div>
                    <? elseif ( $entry->rating > -1 and !$entry->deleted ): ?>
                      <? for ( $k = 1; $k <= 5; $k++ ): ?>
                        <?= form_radio('rating_'.$entry->id, $k, $entry->rating == $k, 'class="star"') ?>
                      <? endfor ?>
                    <? endif ?>
                  </li>
                <? endif ?>
              </ul>
            </div>
          </li>
        <? endif ?>
      <? endforeach ?>
    </ul>
  <? endif ?>
<? endif ?>