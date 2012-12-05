<?
  // work-around polluted namespace
  if (isset($data) && (!is_array($data)))
  {
    $data = array();
  }
?>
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
  <input type="hidden" name="is_blind" id="is_blind" value="<?= ($project->has('ps') && (!$project->ended())) ? 1 : 0 ?>" />
  <input type="hidden" name="entry_count" id="entry_count" value="<?= $project->numberOfEntries() ?>" />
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
          If you are unable to verify your payment method, contact us at 1-888-771-9675 and <a href="<?= site_url('settings') ?> ">ensure the phone number you supplied with your contact information</a> is correct so we can contact you if necessary.
          <br /><br />
          Or, you may <a href="<?= site_url('/financials/payments/') ?>">complete verification for your payment methods</a> to immediately activate your contest.
        </div>
      </div>
    </div>
  <? endif ?>

  <? $health = $project->healthiness() ?>
  <?= form_hidden('health', $health); ?>

  <? // TITLE ?>
  <div id="page-title" class="container span-24">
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
      <? if( $this->auth_user->owns($project) && !$project->ended() ): ?>
        <li><a href="<?= site_url('designtourney/projects/edit/'.$project->id) ?>" id="edit-brief" class="icon-edit">Update Brief</a></li>
      <? endif ?>
      <!-- <li><a href="#" id="showStats" class="icon-statistics statistics">Show Statistics</a></li> -->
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
                  <form id="js-ask-form" method="post"<?=empty($project->code) ? '' : ' class="hidden"' ?>>
                    <?= form_hidden('project_id', $project->id) ?>
                    <div class="js-ask-who">
                      <h5>First, choose who you would like to rate your entries:</h5>
                      <?=form_checkbox(array('name' => 'ask-friends', 'value' => 'on', 'checked' => !empty($project->hot_or_not_friends), 'id' => 'ask-friends')) ?>
                      <?=form_label('Your invited friends', 'ask-friends') ?><br />
                      <?=form_checkbox(array('name' => 'ask-designers', 'value' => 'on', 'checked' => !empty($project->hot_or_not_designers), 'id' => 'ask-designers')) ?>
                      <?=form_label('Designers who are competing in the contest', 'ask-designers') ?><br />
                      <?=form_checkbox(array('name' => 'ask-public', 'value' => 'on', 'checked' => !empty($project->hot_or_not_public), 'id' => 'ask-public')) ?>
                      <?=form_label('The HiretheWorld community', 'ask-public') ?>
                      <br /><br />
                      <h5>And which entries would you like them to rate?</h5>
                      <?
                        $entry_conditions['dt_entries.deleted'] = 0;
                        $entry_conditions['dt_entries.withdrawn'] = 0;
                      ?>
                      <? if( $project->numberOfEntries(1, $entry_conditions, true) <= 0 ) : ?>
                        <?=form_radio(array('name' => 'rating', 'value' => 0, 'checked' => $project->hot_or_not_entry_rating == 0, 'id' => 'ask-0-stars')) ?>
                        <?=form_label('All of your entries('.$project->numberOfEntries(0, $entry_conditions, true).' entries)', 'ask-0-stars') ?><br />
                      <? else: ?>
                        <? for ($i = 5; $i >= 0; $i--): ?>
                          <? if( $project->numberOfEntries($i, $entry_conditions, true) > 0 ) : ?>
                            <?= form_radio(array('name' => 'rating', 'value' => $i, 'checked' => $project->hot_or_not_entry_rating == $i, 'id' => 'ask-'.$i.'-stars')) ?>
                            <? if ($i == 0): ?>
                              <?= form_label('All entries', 'ask-'.$i.'-stars') ?>
                            <? else: ?>
                              <?= form_label('Your rated '.$i.' stars and above ('.$project->numberOfEntries($i, $entry_conditions, true).' entries)', 'ask-'.$i.'-stars') ?>
                            <? endif ?>
                            <br />
                          <? endif ?>
                        <? endfor ?>
                      <? endif ?>
                    </div>
                  </form>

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
        <li><a href="<?= site_url('designtourney/projects/delete/'.$project->id) ?>" title="delete project" class="delete-project icon-delete">Delete Draft</a></li>
      <? endif ?>
    <? endif ?>
    </ul>

    <table class="statusbar span-19 last">
      <thead>
        <tr>
          <th>
            <? if( $this->auth_user->isProvider() ): ?>
              <span class="icon-prize">prize</span>
            <? else: ?>
              <span class="icon-prize">package</span>
            <? endif ?>
          </th>
          <th><span class="icon-entries">entries</span></th>
          <? if( $project->ended() ): ?>
          <th><span class="icon-time">date ended</span></th>
          <? else: ?>
          <th><span class="icon-time">time left</span></th>
          <? endif ?>
          <th><span class="icon-rated">last rated</span></th>
          <th class="last-child"><span class="icon-profile-add">health status</span></th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <? if( $this->auth_user->isProvider() ): ?>
            <td>
              <?= money( $project->combinedPrizeAmounts() - $project->tourneyCharge(), true) ?>
            </td>
          <? else: ?>
            <td style="text-align: center;">
              <?
                $budgetType = (object) $project->budgetType();
              ?>
              <? if( $budgetType->code == 'Pro' ): ?>
                <img class="pro" src="<?= site_url('application/images/elite-badge.png') ?>" alt="Elite Project">
              <? elseif( $budgetType->code == 'Standard'): ?>
                <img class="pro" src="<?= site_url('application/images/pro-badge.png') ?>" alt="Professional Project">
              <? else: ?>
                <img class="pro" src="<?= site_url('application/images/budget-badge.png') ?>" alt="Budget Project">
              <? endif ?>
            </td>
          <? endif ?>
          <td><?= $project->numberOfEntries(null, array('dt_entries.deleted' => 0)) ?></td>
          <? if( $project->ended() ): ?>
            <td><?= dateShort($project->end_date()) ?></td>
          <? else: ?>
            <td><?= $project->remainingTime('short') ?></td>
          <? endif ?>
          <td>
            <? if( is_null($project->last_rated) ): ?>
              Not rated yet
            <? else: ?>
               <abbr class="timeago" title="<?=$project->last_rated ?>"></abbr>
            <? endif?>
          </td>
          <td class="last-child">
            <?
              if ((diff('now', $project->start_date)->days <= 2) && ($project->numberOfEntries() <= 20))
              {
                $health_color = 'info';
                $health_text = 'AWAITING ENTRIES';
                if( $this->auth_user->owns($project) )
                {
                  $health_title = 'The health status of your project is calculated
                  based on your engagement with the designers involved in the contest.
                  A contest is considered healthy if it has comments and designs are
                  rated frequently. Having a healthy contest attracts more designers.';
                }
                else
                {
                  $health_title = 'Health status of a contest is calculated based on
                  a contest holder\'s engagement with the designers. It is too early
                  to calculate the status.';
                }

                $health_active = false;
              }
              elseif( $health > 50 )
              {
                $health_color = 'success';
                $health_text = 'HEALTHY';

                if( $this->auth_user->owns($project) )
                {
                  $health_title = 'You\'ve been checking on your contest frequently,
                  and have been providing regular feedback for your designers.
                  Awesome job! You\'re on track for a great design!';
                }
                else
                {
                  $health_title = 'This contest holder is super active!';
                }

                $health_active = true;
              }
              elseif ($health > 40)
              {
                $health_color = 'warning';
                $health_text = 'NEEDS ATTENTION';
                if( $this->auth_user->owns($project) )
                {
                  $health_title = 'A healthy contest encourages designers to submit
                  more and better designs. You can improve the health of your contest
                  by providing feedback and rating your designs more often.';
                }
                else
                {
                  $health_title = 'The contest holder is taking a breather, hopefully they\'ll be back shortly.';
                }

                $health_active = true;
              }
              else
              {
                $health_color = 'danger';
                $health_text = 'UNHEALTHY';
                if( $this->auth_user->owns($project) )
                {
                  $health_title = 'A healthy contest encourages designers to submit
                  more and better designs. You can improve the health of your contest
                  by providing feedback and rating your designs more often.';
                }
                else
                {
                  $health_title = 'The contest holder isn\'t very active.';
                }

                $health_active = true;
              }
            ?>
            <div title="<?= $health_title ?>" class="health-progress progress <?= $health_active ? 'active' : '' ?> span-4 progress-<?= $health_color ?>">
              <div class="bar" style="width: 100%"><?= $health_text ?></div>
            </div>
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
          <td>
            <? if( $project->extended ): ?>
              <a href="#" id="contest-extension">Contest Extended!</a>
              <div class="hidden" id="contest-extension-content">
                <p>The contest holder has purchased a 5 days extension!</p>
              </div>
            <? endif ?>
          </td>
          <td></td>
          <td class = "last-child"></td>
        </tr>
      </tbody>
      <? if ($page == 'entries'): ?>
      <tfoot>
        <tr>
          <td colspan="4" class="info-bar">
            <div id="dsubmit">
              <?
                if
                (
                  $entry->project()->ended() ||
                  (
                    $this->auth_user->exists() &&
                    (
                      $this->auth_user->owns($entry) ||
                      $this->auth_user->owns($entry->project())
                    )
                  )
                ):
              ?>
                <meta itemprop="interactionCount" content="UserLikes:<?= $entry->numberOfVotes() ?>" />
                <ul class="list-items left">
                  <li class="rating">
                    <? for ( $k = 1; $k <= 5; $k++ ): ?>
                      <?= form_radio('rating_'.$entry->id, $k, $entry->rating == $k, 'class="star" disabled="disabled"') ?>
                    <? endfor ?>
                  </li>
                </ul>
              <? endif ?>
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
