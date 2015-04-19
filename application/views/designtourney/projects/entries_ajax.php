<?
  $phone_number = $project->owner()->address()->country()->country_code . $project->owner()->address()->phone_number;
  $phone_number = str_replace('+', '', $phone_number);
  $phone_number = str_replace(' ', '', $phone_number);
  $phone_number = str_replace('-', '', $phone_number);

  $phone_number = '+'.$phone_number;
?>
<div id="verification" style="display:none">
  <? if($project->verification_counter < 5): ?>
    <h3 class="span-full text-center">Please take a moment to verify you payment, before we can publish your contest</h3>
    <p class="no-entries">When ready, click the button below and we will call you at <span id="vpe" class="hide"><strong>+<?= $project->owner()->address()->country()->country_code ?>&nbsp;&nbsp;</strong><input type="text" style="margin-top: 5px;" name="vpe" value="<?= $project->owner()->address()->phone_number ?>" /></span><strong id="vp"><?= $phone_number ?></strong> with instructions. If your phone number is incorrect, <a href="#" id="edit-verification-number">click here to change it</a>. If you have trouble verifying your payment, please email us at support@hiretheworld.com or call us at 1.888.771.9675</p>
    <p class="no-entries">
      <a href="#" data-number="2" class="btn btn-success btn-xlarge" id="call_now">Call now!</a>
    </p>
  <? else: ?>
    <h3 class="span-full text-center">Please take a moment to verify you payment, before we can publish your contest</h3>
    <p class="no-entries">Please email us at support@hiretheworld.com or call us at 1.888.771.9675 to verify your payment.</p>
  <? endif ?>
</div>
<div id="secure_code" style="display:none">
  <p class="no-entries">We are calling you right now. Once the call is placed, please enter the code that is being read to you in the box below and click "Verify now"</p>
  <p class="no-entries">
    <input type="text" id="secure_digits" style="margin-bottom: -5px;" />
    <a href="#" data-number="2" class="btn btn-success btn-large" id="verify_now">Verify now!</a>
  </p>
</div>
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
            <? foreach ($project->entries(null, null, array('dt_entries.rating' => $i, 'dt_entries.deleted' => 0, 'dt_entries.withdrawn' => 0), null) as $entry): ?>
              <? $entry = $entryObject->load($entry) ?>
              <? $container = $this->config->item('container_bucket') ?>
              <? $rel = $entry->file()->thumb() ?>
              <? $rel_small = $entry->file()->thumb('small_thumb_bucket') ?>
              <? $entry_alt = $project->projectType()->_html->name.' Design #'.$entry->number.' by '.$entry->designer()->_html->displayName(true); ?>
              <li id="li-<?= $entry->id ?>" class="entries-block-rating <?= $entry->isWinner() ? 'winner' : '' ?>">
                <div class="hd">
                  <ul class="list-items <?= $entry->rating > 0 ? 'hidden' : '' ?>">
                    <li class="rating-div">
                      <? if ( $entry->isWinner() ): ?>
                        <div class="font-dark last">
                          Winner <?= $entry->winner_rank ?>
                        </div>
                      <? elseif ($entry->rating >= -1 && !$entry->deleted && !$entry->withdrawn): ?>
                        <? for ( $k = 1; $k <= 5; $k++ ): ?>
                          <?= form_radio('rating_'.$entry->id, $k, $entry->rating == $k, 'class="star"') ?>
                        <? endfor ?>
                      <? endif ?>
                    </li>
                  </ul>
                </div>
                <div class="bd font-dark">
                  <img class="image_preview" src="<?= $rel_small ?>" alt="#<?= $entry_alt ?>" />
                  <div class="image-tip">
                    <img src="<?= $rel ?>" alt="#<?= $entry_alt ?>" />
                    <? if( $isAdmin or (!$entry->withdrawn and !$entry->deleted) ): ?>
                    <div class="text-left font-white word-wrap">
                      <?= $entry->description.'<br /><hr />'.nl2br($entry->disclaimer) ?>
                    </div>
                    <? endif ?>
                  </div>
                </div>
                <div class="ft">
                  <? if (isset($project) && $this->auth_user->owns($project) && $entry->rating > -1 && !$entry->deleted && !$entry->withdrawn): ?>
                  <div class="not-interested">
                    <? if ( !$project->status('Complete') and $project->ended() and !$entry->isWinner() ): ?>
                      <? if ($project->systemProject()->project_has_unverified_funds): ?>
                        [ <a href="#" class="winner-btn unverified">winner</a> ]
                      <? else: ?>
                        [ <a href="#" class="winner-btn">winner</a> ]
                      <? endif ?>
                    <? elseif ( $project->ended() and $entry->isWinner() ): ?>
                      Winner # <?= $entry->winner_rank ?>
                    <? endif ?>
                    <?= form_hidden('entry_id', $entry->id) ?>
                  </div>
                  <? endif ?>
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
            <? foreach ($project->entries(null, 1, array('dt_entries.rating' => $i, 'dt_entries.deleted' => 0, 'dt_entries.withdrawn' => 0)) as $entry): ?>
              <? $entry = $entryObject->load($entry) ?>
              <? $container = $this->config->item('container_bucket') ?>
              <? $rel = $entry->file()->thumb() ?>
              <? $rel_small = $entry->file()->thumb('small_thumb_bucket') ?>
              <? $entry_alt = $project->projectType()->_html->name.' Design #'.$entry->number.' by '.$entry->designer()->_html->displayName(true); ?>
              <li id="li-<?= $entry->id ?>" class="entries-block-rating <?= $entry->isWinner() ? 'winner' : '' ?>">
                <div class="hd">
                  <ul class="list-items <?= $entry->rating > 0 ? 'hidden' : '' ?>">
                    <li class="rating-div">
                      <? if( $entry->isWinner() ): ?>
                        <div class="font-dark last">
                          Winner <?= $entry->winner_rank ?>
                        </div>
                      <? elseif ($entry->rating >= -1 && !$entry->deleted && !$entry->withdrawn): ?>
                        <? for( $k = 1; $k <= 5; $k++ ): ?>
                          <?= form_radio('rating_'.$entry->id, $k, $entry->rating == $k, 'class="star"') ?>
                        <? endfor ?>
                      <? endif ?>
                    </li>
                  </ul>
                </div>
                <div class="bd">
                  <img class="image_preview" src="<?= $rel_small ?>" alt="#<?= $entry_alt ?>" />
                  <div class="image-tip">
                    <img src="<?= $rel ?>" alt="#<?= $entry_alt ?>" />
                    <? if( $isAdmin or (!$entry->withdrawn and !$entry->deleted) ): ?>
                    <div class="text-left font-white word-wrap">
                      <?= $entry->description.'<br /><hr />'.nl2br($entry->disclaimer) ?>
                    </div>
                    <? endif ?>
                  </div>
                </div>
                <div class="ft">
                  <? if (isset($project) && $this->auth_user->owns($project) && $entry->rating > -1 && !$entry->deleted && !$entry->withdrawn): ?>
                    <div class="not-interested">
                      <? if ( !$project->status('Complete') and $project->ended() and !$entry->isWinner() ): ?>
                        <? if ($project->systemProject()->project_has_unverified_funds): ?>
                          [ <a href="#" class="winner-btn unverified">winner</a> ]
                        <? else: ?>
                          [ <a href="#" class="winner-btn">winner</a> ]
                        <? endif ?>
                      <? endif ?>
                      <?= form_hidden('entry_id', $entry->id) ?>
                    </div>
                  <? endif ?>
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
  <? if ( count($entries) > 0 ): $c=0; ?>
    <ul class="entry prepend-1 append-1 last">
      <? if ( $this->auth_user->canView($project) or $this->session->userdata('canVote'.$project->id) ): ?>
        <? foreach ( $entries as $entry ): $c++;?>
          <? $entry = $entryObject->load($entry) ?>
          <? // FOR BLIND CONTESTS, ONLY SHOW THE IMAGE TO THE CONTEST OWNER AND THE ENTRY OWNER ?>
          <?
            if( (!$project->has('ps')) || $project->ended() || $this->auth_user->owns( $entry ) || $this->auth_user->owns($project) ):

            $deleted_class = ($isAdmin && $entry->deleted) ? 'deleted' : '';
            $runner_up_class = ( $order == 'mkt' && !$entry->isWinner() && $c < 5 && $project->winnersSelected() && $page_number == 1) ? 'runner-up' : '';
            $container = $this->config->item('container_bucket');
            $rel = ((!$isAdmin) && ($entry->deleted || $entry->old_withdrawn)) ? get_link($container, 'static'.'/withdrawn.png', false) : $entry->file()->thumb();

            $entry_alt = $project->projectType()->_html->name.' Design #'.$entry->number.' by '.$entry->designer()->_html->displayName(true);

            if ((!$isAdmin) && ($entry->deleted || $entry->withdrawn))
            {
              $href = '#';
            }
            else if ($page == 'designer_entries')
            {
              $href = createEntryURL($entry).'?d=t';
            }
            else
            {
              $href = createEntryURL($entry);
            }

            ?>

            <li class="entries-block <?= $deleted_class ?> <?=($entry->isWinner() && $page != 'designer_entries') ? 'winner' : '' ?> <?= $runner_up_class ?>" itemscope="itemscope" itemType="http://schema.org/CreativeWork">
            <div class="<?= ($entry->isWinner() && $page != 'designer_entries') ? 'winner-ribbon' : '' ?> <?= ($runner_up_class == 'runner-up' && $page != 'designer_entries') ? 'runner-up-ribbon' : '' ?>" ></div>
              <div class="hd <?= $project->winnersSelected() ? 'closed-contests-hd' : 'open-contests-hd' ?>">
                <ul class="list-items">
                  <? if ( $isAdmin && $entry->deleted ) : ?>
                    <li class="deleted"><?= $deleted_class ?></li>
                  <? endif ?>
                  <? if ( $canViewRatings || $this->auth_user->id == $entry->designer_id ): ?>
                    <meta itemprop="interactionCount" content="UserLikes:<?= $entry->numberOfVotes() ?>" />
                    <li class="rating">
                      <? if ( $entry->isWinner() && $page != 'designer_entries'): ?>
                        <div class="font-dark last">Winner <?= $entry->winner_rank; ?></div>
                      <? elseif ($entry->rating > -1 && !$entry->deleted && !$entry->withdrawn): ?>
                        <? for ( $k = 1; $k <= 5; $k++ ): ?>
                          <?= form_radio('rating_'.$entry->id, $k, $entry->rating == $k, 'class="star"') ?>
                        <? endfor ?>
                      <? endif ?>
                    </li>
                    <? if ( isset( $project ) and $this->auth_user->owns($project) ): ?>
                      <? if( !empty($project->code) ) : ?>
                        <li class="hot-or-not-rating hot-or-not-average">
                          <? $avg_votes = $entry->getAverageVoteRating() ?>
                          <?= round($avg_votes->avg, 1) ?>
                        </li>
                      <? endif ?>
                    <? elseif ( isset($project) and $this->auth_user->owns($entry)): ?>
                      <? if( !empty($project->code) ) : ?>
                        <? $avg_votes = $entry->getAverageVoteRating() ?>
                        <li class="hot-or-not-rating hot-or-not-total" title="<?= $avg_votes->num ?>">
                          <?= $avg_votes->num ?>
                        </li>
                      <? endif ?>
                    <? endif ?>
                  <? endif ?>
                </ul>
              </div>
              <div class="bd">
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
                <a href="<?= $href ?>" rel="<?= $rel ?>" class="preview" >
                  <img class="image_preview" width="174" src="<?= $rel ?>" alt="<?= $project->winnersSelected() ? $ratingDescription.' by '.$entry->designer()->_html->user_name.($entry->designer()->address()->country()->_html->name ? ' from '.$entry->designer()->address()->country()->_html->name : '') : '#'.$entry->number ?>" />
                </a>
                <div class="image-tip">
                  <img src="<?= $rel ?>" width="300" alt="#<?= $entry_alt ?>" />
                  <? if( $isAdmin or (!$entry->withdrawn and !$entry->deleted) ): ?>
                  <div class="text-left font-white word-wrap">
                    <?= $entry->description . '<br />'; ?>
                    <? if(strlen($entry->disclaimer) > 0) : ?>
                      <hr /> <?= nl2br($entry->disclaimer) ?>
                    <? endif ?>
                  </div>
                  <? endif ?>
                </div>
              </div>
              <div class="ft">
                <ul>
                  <li class="num">
                    <a href="<?= $href ?>" nowrap="nowrap" rel="<?= $rel ?>" class="preview" title="<?= $entry->description ?>">
                      <meta itemprop="description" content="<?= $entry->description ?>" />
                      <? // in closed contests pages: if the contest type and "Design" is too wide for the entry box, display only the contest type ?>
                      <? $contestType = $project->projectType()->_html->name.' Design' ?>
                      <span itemprop="name"><?= $contestType ?> #<?= $entry->number ?></span>
                    </a>
                  </li>
                  <li class="name <?= $project->winnersSelected() ? 'closed-contest' : '' ?>">
                    <? if (!$this->auth_user->loggedIn() && $entry->designer()->isPrivate()): ?>
                      <a rel="author" href="<?= createProjectURL($project).'?desid='.$entry->designer()->id ?>" title="View this designer's entries in this contest." class="<?= $entry->isWinner() && $page != 'designer_entries' ? 'action small narrow' : '' ?>">
                        <span itemprop="author">Private User</span>
                      </a>
                    <? else : ?>
                      <a rel="author" href="<?= createProjectURL($project).'?desid='.$entry->designer()->id ?>" title="View <?= $entry->designer()->_html->user_name ?>'s entries in this contest." class="<?= $entry->isWinner() && $page != 'designer_entries' ? 'action small narrow' : '' ?>">
                        <span itemprop="author"><?=  $entry->designer()->_html->user_name ?></span>
                      </a>
                    <? endif ?>
                  </li>
                  <? if ( $entry->designer()->address()->country()->_html->name != '' && ($this->auth_user->loggedIn() || !$entry->designer()->isPrivate()) ): ?>
                    <li class="country" title="<?= $entry->designer()->address()->country()->_html->name ?>">
                      <img src="<?= site_url('application/images/flags/'.$entry->designer()->address()->country()->_uri->flag()) ?>" alt="from <?= $entry->designer()->address()->country()->_html->name ?>" />
                    </li>
                  <? endif ?>
                  <? /*<li>
                    <? $room = $entry->project()->project_get_project_id()."-".$entry->project()->project_get_owner_id() ?>
                    <div class="presence presence_<?= $room ?>_<?= $entry->designer()->user_name ?>">&nbsp;</div>
                  </li> */ ?>
                  <? if (isset($project) && !$project->winnersSelected() && $this->auth_user->owns($project) && $entry->rating > -1 && !$entry->deleted && !$entry->withdrawn && !$entry->isWinner()): ?>
                    <? if ( ($project->ended() and !$project->status('Complete') ) || ( $project->refunded && $this->auth_user->isAdministrator() )  ): ?>
                      <li class="winner-select">
                        <div class="not-interested">
                          <? if ($project->systemProject()->project_has_unverified_funds): ?>
                            [ <a href="#" class="winner-btn unverified">winner</a> ]
                          <? else: ?>
                            [ <a href="#" class="winner-btn">winner</a> ]
                          <? endif ?>
                          <?= form_hidden('entry_id', $entry->id) ?>
                        </div>
                      </li>
                    <? endif ?>
                  <? endif ?>
                  <?
                    $diff = diff('now', $this->entry->date);
                    // You can only withdraw entries for the first hour after making them; after that, delete only.
                    if (($diff->days > 0) || ($diff->hours > 0)) {
                      $action = 'withdraw';
                      $action_icon = 'icon-minus-sign';
                    } else {
                      $action = 'delete';
                      $action_icon = 'icon-trash';
                    }
                  ?>
                  <li class="delete" onClick ="return confirm('Are you sure you wish to <?= $action ?> this entry?')">
                    <? if ($this->auth_user->owns($entry) && !$entry->deleted && !$entry->withdrawn && !$entry->isWinner()): ?>
                      <a href="<?= site_url('designtourney/entries/delete/'.$entry->id) ?>" title="<?= ucfirst($action) ?> Entry" class="<?= $action_icon ?>"></a>
                    <? endif ?>
                  </li>

                </ul>
              </div>
            <?
              if( !$project->has('see') and !$project->has('nda') )
              {
                $data['assets']['share_ref'] = 'contest-gallery';
                $data['assets']['share_link'] = share_url( $entry );
                $this->load->view('includes/social-widgets/social-widget-gallery-v2', $data);
              }
            ?>
            </li>
          <? endif ?>
        <? endforeach ?>
      <? endif ?>
    </ul>
  <? endif ?>
<? endif ?>
