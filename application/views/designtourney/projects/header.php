<? // POP-UP MESSAGE WINDOW ?>
<div id="message-box" class="hidden">
  <form id="message-form" method="post" action="<?= site_url('messages/send') ?>" enctype="multipart/form-data">
    <div class="span-3">
      <?= form_label('Subject','subject') ?>
    </div>
    <div class="span-6 last">
      <?= form_input('subject','','class="span-6 last required"') ?>
    </div>
    <div class="span-9 last">
      <?= form_textarea('body','','class="span-9 last required"') ?>
    </div>
    <div class="span-3">
      <?= form_label('Attachment') ?>
    </div>
    <div class="span-6 last">
      <?= form_upload('attachment') ?><br />
      <span class="hint">File size should be less than 50 MB.</span>
    </div>
    <?= form_hidden('receiver_name',$project->owner()->displayName()) ?>
    <?= form_hidden('receiver_id',$project->owner()->id) ?>
    <?= form_hidden('ajax','1') ?>
  </form>
</div>

<? // PAGE HEADER ?>
<div id="page-header" itemscope="itemscope" itemtype="http://schema.org/Event">

  <? // HIDDEN FIELDS ?>
  <input type="hidden" id="page_number" value="<?= isset($page_number)? $page_number : '1'?>" />
  <input type="hidden" name="project_id" value="<?= $project->id ?>" />
  <? if( $page == 'entries' ): ?>
    <input type="hidden" id="uri" value="project/<?= url_title($project->name) ?>/entries/<?= $project->id ?>" />
  <? elseif( $page == 'rating' ): ?>
    <input type="hidden" id="uri" value="entries/rate/<?= $project->id ?>" />
    <?= form_hidden('rating','1') ?>
  <? endif ?>

  <? // PROJECT MICRODATA  ?>
  <meta itemprop="startDate" content="<?= $project->start_date ?>"/>
  <meta itemprop="endDate"   content="<?= date_format(date_add(date_create($project->start_date), date_interval_create_from_date_string($project->length.' days')), 'Y-m-d H:i:s') ?>"/>
  <meta itemprop="duration"  content="<?= $project->length?>"/>

  <? // TITLE ?>
  <div id="page-title" class="container span-24">
    <!-- <a href="<?= $_SERVER['HTTP_REFERER'] ?>">&lt;&nbsp;Back</a> -->
    <h1 itemprop="name"><?= $project->_html->name ?></h1>
    <div class = "span-16">Held by:
    <span itemprop="performers" itemscope="itemscope" itemType="http://schema.org/Person">
      <a itemprop="url" rel="author" href="<?= site_url('employer-profile/'.$project->owner()->_uri->user_name) ?>">
        <span itemprop="name"><?= $project->owner()->_html->displayName() ?></span></a>
    </span>
    </div>
    <!--
    <a href="#" class="icon-facebook span-3">Share on Facebook</a>
    <a href="#" class="icon-twitter">Share On Twitter</a> -->
  </div>

  <? // Show project status bar and toolbar only for contest owners, contest winners and for open projects ?>
  <? // For other users on closed projects show marketing banner ?>
  <? if( $project->winnersSelected() and !$this->auth_user->owns($project) and !$this->auth_user->wins($project) ): ?>
  <?  $this->load->view('projects/mkt_banner') ?>
  <? else: ?>

  <? // STATUS BAR AND ACTIONS ?>
  <div id="status-bar"  class="frame toolbar grey span-23 append-bottom last">
    <? // ACTION LINKS ?>
    <ul>
    <? if( $project->published() ): ?>
      <li><a href="#" id="showStats" class="icon-statistics statistics">Show Statistics</a></li>
    <? endif ?>
    <? if( $this->auth_user->owns($project) ): ?>
      <? if( $project->published() ): ?> <!--  and $project->has('gt') -->
        <li><a href="#" id="vote" class="mail icon-colleagues" rel="#ask_div">Ask Your Colleagues</a></li>
        <div id="ask_div" class="tooltip">
        <h5> Ask Your Friends </h5>
          Want to know how your friends or colleagues feel about the entries? Send them this unique link and ask them to vote for their favourite designs:
          <br /><br />
          <form action = ''>
          <input type = 'text' readonly = 'true' id = 'page_link' value = '<?= site_url('designtourney/projects/vote/'.$project->id.'/'.$project->_uri->code) ?>'>
          </form>
          <a href="<?= site_url('designtourney/projects/vote/'.$project->id.'/'.$project->_uri->code) ?>">

          </a>
        </div>
        <? if( !$project->ended() ): ?>
        <li><a href="#" class="close icon-delete">Close Contest Early</a></li>
        <div id="close_div" class="tooltip">
        <h5>End Contest</h5>
          Are you sure you want to end your contest early?  Notifications will be sent out to all participants.
        </div>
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
            <?= money( $project->combinedPrizeAmounts(),true) ?>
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
            <? elseif ($this->auth_user->owns($project)): ?>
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
    </table>
  </div>
  <? endif ?>

  <? // SUBNAVIGATION ?>
  <ul id="tabs" class="buttons dark-grey">
    <li class="first <?= ($page== 'brief')? 'current' : '' ?>">
      <a href="<?= site_url('designtourney/project/'.url_title($project->name).'/brief/'.$project->id) ?>">Read Brief</a>
    </li>
    <? if( $this->project->published() ): ?>
      <? if( $this->auth_user->owns($project) and !$project->ended() ) $show_rate_entries = true; else $show_rate_entries = false; ?>

      <li class="<?= (!$show_rate_entries) ? 'last' : '' ?> <?= ($page== 'entries') ? 'current' : '' ?>">
        <a href="<?= site_url('designtourney/project/'.url_title($project->name).'/entries/'.$project->id) ?>">View Entries</a>
      </li>

      <? if( $show_rate_entries ): ?>
      <li class="last <?= ($page == 'rating') ? 'current' : '' ?>">
        <a href="<?= site_url('designtourney/entries/rate/'.$project->id) ?>">Rate Entries</a>
      </li>
      <? endif ?>
    <? endif ?>
  </ul>

  <? // CALL-TO-ACTION BUTTONS ?>
  <? if( $this->project->published() ): ?>
    <? // CONTEST OWNER ?>
    <? if( $this->auth_user->owns($project) ): ?>
      <? if( $project->ended()): ?>
        <? if( $this->project->winnersSelected() ): ?>
          <a class="action-tab <?= ($page == 'wrapup') ? 'current' : '' ?>" href="<?= site_url('designtourney/projects/wrap-up/'.$project->id) ?>">Complete Wrap Up</a>
        <? else: ?>
          <a class="action-tab <?= ($page == 'rating') ? 'current' : '' ?>" href="<?= site_url('designtourney/entries/rate/'.$project->id) ?>">Complete Wrap Up</a>
        <? endif ?>
      <? endif ?>
      <? if( !$project->winnersSelected() ): ?>
        <a class="action-tab <?= ($page == 'addons') ? 'current' : '' ?>" href="<?= site_url('designtourney/projects/add-ons/'.$project->id) ?>">Upgrade Contest</a>
      <? endif ?>

    <? else: ?>
      <? // CONTEST WINNER ?>
      <? if( $project->ended() and $this->auth_user->mustCompleteWrapUp($project) ): ?>
        <a class="action-tab <?= ($page == 'wrapup') ? 'current' : '' ?>" href="<?= site_url('designtourney/projects/wrap-up/'.$project->id) ?>">Complete Wrap Up</a>

      <? // OTHER USERS ?>
      <? elseif( !$project->ended() ): ?>
        <a class="action-tab <?= ($page == 'add') ? 'current' : '' ?>" href="<?= site_url('designtourney/entries/add/'.$project->id) ?>">Submit an Entry</a>
      <? endif ?>
    <? endif ?>
    <? if( !$this->auth_user->loggedIn()): ?>
      <a href="<?= site_url('designtourney/projects/new') ?>" class="action-tab">Start Your Contest Now!</a>
    <? endif ?>
  <? endif ?>
  <div id="statsContainer" class = "hidden"></div>
  <? if ($this->session->userdata('canVote'.$project->id) and ($this->project->owner()->id != $this->auth_user->id) and $page == 'entries'): ?>
    <div class="important span-24 prepend-top">
      <p>To Friends:</p>

      <p>Thanks for helping me choose a winner! Browse the entries below and tell me which ones you like by clicking on the green "thumbs up" icon. You can then leave your name so I know who likes what. Thanks again!</p>
    </div>
  <? endif ?>
</div>
