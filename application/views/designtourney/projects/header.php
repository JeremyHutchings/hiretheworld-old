<? // POP-UP MESSAGE WINDOW ?>
<div id="message-box" class="hidden">
  <form id="message-form" method="post" action="<?= site_url('messages/send') ?>" enctype="multipart/form-data">
    <div class="span-3">
      <?= form_label('Subject', 'subject') ?>
    </div>
    <div class="span-6 last">
      <?= form_input('subject', '', 'class="span-6 last required"') ?>
    </div>
    <div class="span-9 last">
      <?= form_textarea('body', '', 'class="span-9 last required"') ?>
    </div>
    <div class="span-3">
      <?= form_label('Attachment') ?>
    </div>
    <div class="span-6 last">
      <?= form_upload('attachment') ?><br />
      <span class="hint">File size should be less than 50 MB.</span>
    </div>
    <?= form_hidden('receiver_name', $project->owner()->displayName()) ?>
    <?= form_hidden('receiver_id', $project->owner()->id) ?>
    <?= form_hidden('ajax', '1') ?>
  </form>
</div>

<? // PAGE HEADER ?>
<div id="page-header" itemscope="itemscope" itemtype="http://schema.org/Event">

  <? // HIDDEN FIELDS ?>
  <input type="hidden" name="page_number" id="page_number" value="<?= isset($page_number)? $page_number : '1'?>" />
  <input type="hidden" name="project_id" value="<?= $project->id ?>" />
  <? if( $page == 'entries' ): ?>
    <input type="hidden" id="uri" value="project/<?= url_title($project->name) .'/'. $project->id ?>" />
  <? elseif( $page == 'rating' ): ?>
    <input type="hidden" id="uri" value="entries/rate/<?= $project->id ?>" />
    <?= form_hidden('owner_is_rating', '1') ?>
  <? elseif( $page == 'designer' ): ?>
    <input type="hidden" name="designer_id" value="<?= $user_id ?>" />
  <? endif ?>

  <? // PROJECT MICRODATA  ?>
  <meta itemprop="startDate" content="<?= $project->start_date ?>"/>
  <meta itemprop="endDate"   content="<?= date_format(date_add(date_create($project->start_date), date_interval_create_from_date_string($project->length.' days')), 'Y-m-d H:i:s') ?>"/>
  <meta itemprop="duration"  content="<?= $project->length?>"/>

  <? if (($project->status('Moderation')) && $project->systemProject()->project_has_unverified_funds): ?>
    <div id="notification-messages" class="span-24">
      <div class="notification-message-container notification-class-warn">
        <div class="notification-message-content">
          You contest has been created successfully, but it has been paused while we attempt to verify your payment method.
          <br /><br />
          Verifying your payment method will immediately activate your contest.
          <br /><br />
          If you are unable to verify your payment method, contact us at 1-888-771-9675 and <a href="<?= site_url('users/settings') ?> ">ensure the phone number you supplied with your contact information</a> is correct so we can contact you if necessary.
          <br /><br />
          Or, you may <a href="<?= site_url('/financials/payments/') ?>">complete verification for your payment methods</a> to immediately activate your contest.
        </div>
      </div>
    </div>
  <? endif ?>

  <? // TITLE ?>
  <div id="page-title" class="container span-24">
    <!-- <a href="<?= $_SERVER['HTTP_REFERER'] ?>">&lt;&nbsp;Back</a> -->
    <? if ($page == 'designer'): ?>
      <h1 itemprop="name"><?= $user_name."'s entries for ".$project->_html->name ?></h1>
    <? else: ?>
      <h1 itemprop="name"><?= $project->_html->name ?></h1>
    <? endif ?>
    <div class = "span-16">Held by:
    <span itemprop="performers" itemscope="itemscope" itemType="http://schema.org/Person">
      <a itemprop="url" rel="author" href="<?= profileLink($project->owner()) ?>">
        <span itemprop="name"><?= $project->owner()->_html->displayName() ?></span></a>
    </span>
    </div>
    <!--
    <a href="#" class="icon-facebook span-3">Share on Facebook</a>
    <a href="#" class="icon-twitter">Share On Twitter</a> -->
  </div>
  <? // Show project status bar and toolbar only for contest owners, contest winners and for open projects ?>
  <? // For other users on closed projects show marketing banner ?>
  <? if( $project->winnersSelected() and !$this->auth_user->owns($project) and !$this->auth_user->wins($project) and $page != 'entries' ): ?>
  <?  $this->load->view('projects/mkt_banner') ?>
  <? else: ?>

  <? // STATUS BAR AND ACTIONS ?>
  <div id="status-bar"  class="frame toolbar grey span-23 append-bottom last">
    <? // ACTION LINKS ?>
    <ul>
    <? if( $project->published() ): ?>
      <li><a href="#" id="showStats" class="icon-statistics statistics">Show Statistics</a></li>
      <? if ( !$this->auth_user->owns($project) && $project->isHoNUnlocked() &&
                (($project->hot_or_not_designers != NULL && $this->auth_user->designedFor($project)) || $project->hot_or_not_public != NULL)
            ) : ?>
        <a href="<?= hot_or_not_share($project, '') ?>" class="action yellow small design-jury-btn">
          Design Jury Open <br/>
          <span class="small">help rate the entries</span>
        </a>
      <? endif ?>
    <? endif ?>
    <? if( $this->auth_user->owns($project) ): ?>
      <? if( $project->published() ): ?> <!--  and $project->has('gt') -->
        <? if( !$project->refunded ): ?>
          <? if( !$project->ended() ): ?>
          <li><a href="#" class="close icon-delete close-btn <?= $project->numberOfEntries(null, array('dt_entries.deleted' => 0)) == 0 ? 'locked' : '' ?>">Close Contest Early</a></li>
          <div id="close_div" class="hidden">
          <h5>End Contest</h5>
            Are you sure you want to end your contest early?  Notifications will be sent out to all participants.
          </div>
          <? endif ?>
          <li>
            <? $hon_unlocked = $project->isHoNUnlocked() ?>
            <a href="#" id="vote" class="mail icon-colleagues <?= $hon_unlocked ? 'unlocked' : 'locked' ?>" rel="#ask_div">Ask The Design Jury</a>
            <? if( $hon_unlocked ) : ?>
              <? if( $this->auth_user->mustSee('hot_or_not_unlocked') ) : ?>
                <div class="hot-or-not-unlocked">
                  Unlocked! <strong>Ask The Design Jury</strong> to rate your entries to help you choose your new <?= strtolower($project->getContestTypeName()) ?> design!
                </div>
              <? endif ?>
              <div id="ask-container" class="hidden">
                <div id="ask-div">
                  <?= form_hidden('project_code', $project->code) ?>
                  <? if ( empty($project->code) ) : ?>
                    <form id="js-ask-form" action="<?= site_url('designtourney/hotornot/generateLink/' . $project->id .'/') ?>" method="post">
                      <?= form_hidden('project_id', $project->id) ?>
                      <div class="js-ask-who">
                        <h5>First, choose who you would like to rate your entries:</h5>
                        <input type="checkbox" value="on" checked="checked" id="ask-friends" name="ask-friends"> <label for="ask-friends">Your invited friends</label><br />
                        <input type="checkbox" value="on" id="ask-designers" name="ask-designers"> <label for="ask-designers">Designers who are competing in the contest</label><br />
                        <input type="checkbox" value="on" id="ask-public" name="ask-public"> <label for="ask-public">The HiretheWorld community</label>
                        <br /><br />
                        <h5>And which entries would you like them to rate?</h5>
                        <?
                          $entry_conditions['dt_entries.deleted'] = 0;
                          $entry_conditions['dt_entries.withdrawn'] = 0;
                        ?>
                        <? if( $project->numberOfEntries(5, $entry_conditions, true) > 0 ) : ?>
                          <input type="radio" id="ask-5-stars" checked="checked" value="5" name="rating" /> <label for="ask-5-stars">Your rated 5 stars only (<?= $project->numberOfEntries(5, $entry_conditions, true) ?> entries)</label><br />
                        <? endif ?>
                        <? if( $project->numberOfEntries(4, $entry_conditions, true) > 0 ) : ?>
                          <input type="radio" id="ask-4-stars" value="4" name="rating" /> <label for="ask-4-stars">Your rated 4 stars or higher (<?= $project->numberOfEntries(4, $entry_conditions, true) ?> entries)</label><br />
                        <? endif ?>
                        <? if( $project->numberOfEntries(3, $entry_conditions, true) > 0 ) : ?>
                          <input type="radio" id="ask-3-stars" value="3" name="rating" /> <label for="ask-3-stars">Your rated 3 stars or higher (<?= $project->numberOfEntries(3, $entry_conditions, true) ?> entries)</label><br />
                        <? endif ?>
                        <? if( $project->numberOfEntries(2, $entry_conditions, true) > 0 ) : ?>
                          <input type="radio" id="ask-2-stars" value="2" name="rating" /> <label for="ask-2-stars">Your rated 2 stars or higher (<?= $project->numberOfEntries(2, $entry_conditions, true) ?> entries)</label><br />
                        <? endif ?>
                        <? if( $project->numberOfEntries(1, $entry_conditions, true) > 0 ) : ?>
                          <input type="radio" id="ask-1-stars" value="1" name="rating" /> <label for="ask-1-stars">Your rated 1 stars or higher (<?= $project->numberOfEntries(1, $entry_conditions, true) ?> entries)</label><br />
                        <? endif ?>
                        <? if( $project->numberOfEntries(1, $entry_conditions, true) <= 0 ) : ?>
                          <input type="radio" id="ask-0-stars" checked="checked"  value="0" name="rating" /> <label for="ask-0-stars">All of your entries (<?= $project->numberOfEntries(0, $entry_conditions, true) ?> entries)</label><br />
                        <? endif ?>
                      </div>
                    </form>
                  <? endif ?>

                  <div id="js-ask-links" class="<?= empty($project->code) ? 'hidden' : '' ?>">
                    <h5>How to get lots of feedback:</h5>
                    <p>Take this url and share it with your friends:</p>
                    <? if( !empty($project->code) )
                      {
                        $data['assets']['share_ref'] = 'hot-or-not-page';
                        $data['assets']['share_link'] = hot_or_not_share( $project, $project->code );
                      }
                      else
                      {
                        $data['assets']['share_link'] = '';
                        $data['assets']['share_ref'] = '';
                      }
                    ?>
                    <input type="text" readonly="true" id="share_link" name="share_link" value="<?= $data['assets']['share_link'] ?>" />
                    <br /><br />
                    <p>
                      Sign in and share to these networks:
                      <div id="js-share-links">
                      <?
                        if( !empty($project->code) )
                        {
                          $this->session->set_userdata('social_ref', 'hot-or-not-page');
                          $this->load->view('includes/social-widgets/social-widget-vert', $data);
                        }
                      ?>
                      </div>
                    </p>
                  </div>
                </div>
              </div>
            <? endif ?>

            <div id="vote-qtip" class="hidden <?= $hon_unlocked ? 'unlocked' : 'locked' ?>">
              <? if( !$hon_unlocked ) : ?>
                <?= Project::$_HOT_OR_NOT_ENTRY_THRESHOLD - $project->numberOfEntries(null, array('dt_entries.deleted'=>0, 'dt_entries.withdrawn'=> 0)) ?> more entries until<br />
                <strong>Design Jury</strong><br />
                unlocks!
              <? endif ?>
            </div>
          </li>
        <? endif ?>
      <? else: ?>
        <li><a href="<?= site_url('designtourney/projects/new/'.$this->project->id) ?>" class="update icon-EDIT">Update brief</a></li>
        <li><a href="<?= site_url('designtourney/projects/delete/'.$project->id) ?>" title="delete project" class="delete-project icon-delete">Delete Draft</a></li>
      <? endif ?>
    <? endif ?>
    </ul>

    <table class="statusbar span-19 last">
      <thead>
        <tr>
          <th><span class="icon-prize">prize</span></th>
          <th><span class="icon-entries">entries</span></th>
          <? if( $project->ended() ): ?>
          <th><span class="icon-time">date ended</span></th>
          <? else: ?>
          <th><span class="icon-time">time remaining</span></th>
          <? endif ?>
          <th class="last-child"><span class="icon-rated">last rated</span></th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>
            <?= money( $project->combinedPrizeAmounts(), true) ?>
          </td>
          <td><?= $project->numberOfEntries(null, array('dt_entries.deleted' => 0)) ?></td>
          <? if( $project->ended() ): ?>
          <td><?= dateShort($project->end_date()) ?></td>
          <? else: ?>
          <td><?= $project->remainingTime('short') ?></td>
          <? endif ?>
          <td class = "last-child">
          <? if( is_null($project->last_rated) ): ?>
            Not rated yet
          <? else: ?>
             <abbr class="timeago" title="<?=$project->last_rated ?>"></abbr>
          <? endif?>
          </td>
        </tr>
        <tr>
          <td>
            <? if ($project->numberOfPrizes() > 1): ?>
              <a href="#" id="more-prizes">more prizes</a>
              <div class="hidden large" id="more-prizes-content">
                <? $num = 1; ?>
                <? foreach ($project->prizes() as $prize): ?>
                  <p><strong><?= ordinal($num) ?> prize: </strong><?= money($prize->amount) ?></p>
                <? $num++; ?>
                <? endforeach ?>
              </div>
            <? elseif ($this->auth_user->owns($project) && !$project->refunded): ?>
              <a href="#" id="add-prize">no secondary prize</a>
              <div class="hidden" id="add-prize-content">
                <p><a href="<?= site_url('designtourney/projects/add-ons/'.$project->id) ?>">Upgrade your contest</a> and add more prizes to receive more and higher quality entries</a></p>
              </div>
            <? endif ?>
          </td>
          <td></td>
          <td><? if( $project->extended ): ?>
                <a href="#" id="contest-extension">Contest Extended!</a>
                <div class="hidden" id="contest-extension-content">
                <p>The contest holder has purchased a 5 days extension!</p>
              </div>
              <? endif ?>
          </td>
          <td class = "last-child"></td>
        </tr>
      </tbody>
      <? if ($page == 'entries'): ?>
      <tfoot>
        <tr>
          <td colspan="4" class="info-bar">
            <div id="dsubmit">
              <meta itemprop="interactionCount" content="UserLikes:<?= $entry->numberOfVotes() ?>" />
              <ul class="list-items left">
                <li class="rating">
                  <? for ( $k = 1; $k <= 5; $k++ ): ?>
                    <?= form_radio('rating_'.$entry->id, $k, $entry->rating == $k, 'class="star" disabled="disabled"') ?>
                  <? endfor ?>
                </li>
              </ul>
            </div>
            <div id="date">
              <?
              $this->load->helper('date');
              $utc = convertLocaltoUTCString($entry->date, 'Y-m-d H:i:s', true);
              $local = convertUTCtoLocalString($utc, 'Y-m-d H:i:s', false);
              ?>
              Entry Submitted on: <b><?= date("F j, Y  g:i a", strtotime($local)) ?></b>
            </div>
          </td>
        </tr>
      </tfoot>
    <? endif ?>
    </table>
  </div>
  <? endif ?>

  <?
    if( !$project->has('see') and !$project->has('nda') )
    {
      // Individual entry page
      if( !empty($page) and $page == 'entries' )
      {
        $data['assets']['share_ref'] = 'single-entry';
        $data['assets']['share_link'] = share_url( $entry );
        $this->session->set_userdata('social_ref', 'single-entry');
      }
      else
      {
        $data['assets']['share_ref'] = 'contest-gallery';
        $data['assets']['share_link'] = share_url( $project );
        $this->session->set_userdata('social_ref', 'contest-gallery');
      }
      $this->load->view('includes/social-widgets/social-widget-vert', $data);
    }
  ?>

  <div id="statsContainer" class = "hidden"></div>
  <? if ($this->session->userdata('canVote'.$project->id) and ($this->project->owner()->id != $this->auth_user->id) and $page == 'entries'): ?>
    <div class="important span-24 prepend-top">
      <p>Thanks for helping me choose a winner! Browse the entries below and tell me which ones you like by clicking on the green "thumbs up" icon. You can then leave your name so I know who likes what. Thanks again!</p>
    </div>
  <? endif ?>
  <? $this->load->view('projects/default-brief'); ?>
</div>
