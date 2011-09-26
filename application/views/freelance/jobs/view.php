<div id="content" class="container prepend-top" itemscope="itemscope" itemtype="http://schema.org/Event">

  <? // PAGE HEADER ?>
  <div id="page-header">
    <? // TITLE ?>
    <div id="page-title">
      <!--  <a href="">< Back to wherever we came from</a> -->
      <h1 itemprop="name"><?= $job->_html->name ?></h1>  
      Posted by 
      <span itemprop="performers" itemscope="itemscope" itemType="http://schema.org/Person">
        <a itemprop="url" rel="author" href="<?= site_url('employer-profile/'.$job->owner()->_html->user_name) ?>">
          <span itemprop="name"><?= $job->owner()->_html->displayName(false) ?></span>
        </a>
      </span>
       in 
        <?= $job->subcategory()->category()->_html->name ?>&nbsp;&raquo;&nbsp;<?= $job->subcategory()->_html->name ?>
      <? if( !$this->auth_user->loggedIn() ): ?>
      <div class="span-24">
        <a href="<?= site_url('designtourney/projects/new') ?>" class="action-right right">Start Your Contest Now!</a>
      </div>
      <? endif ?>
    </div>

    <? // STATUS BAR AND ACTIONS ?>
    <div id="status-bar" class="container">
      <div class="frame grey span-24">
        <? // ACTION LINKS ?>
        <ul>
        <? if( $project->published() ): ?>
          <li><a href="#" id="showStats" class="icon-statistics statistics">Show Statistics</a></li>
        <? endif ?>
        <? if( $this->auth_user->owns($project) ): ?>
          <? if( $project->published() ): ?> <!--  and $project->is('gt') -->
            <li><a href="#" id="vote" class="mail icon-colleagues" rel="#ask_div">Ask Your Colleagues</a></li>
            <div id="ask_div" class="tooltip">
              Want to know how your friends or colleagues feel about the entries? Send them this unique link and ask them to vote for their favourite designs:
              <br /><br />
              <a href="<?= site_url('designtourney/projects/vote/'.$project->id.'/'.$project->_html->code) ?>">
                <?= site_url('designtourney/projects/vote/'.$project->id.'/'.$project->_html->code) ?>
              </a>
            </div>
            <? if( !$project->ended() ): ?>
            <li><a href="#" class="close icon-delete">Close Contest Early</a></li>
            <div id="close_div" class="tooltip">
              Are you sure you want to end your contest early?  Notifications will be sent out to all participants.
              <br /><br />
              <a href="<?= site_url('designtourney/projects/closeContest/'.$project->id) ?>" class="action right">End Contest</a>
            </div>
            <? endif ?>
          <? else: ?>
            <li><a href="<?= site_url('designtourney/projects/new/'.$this->project->id) ?>" class="update icon-EDIT">Update brief</a>
            <li><a href="<?= HTW.'designtourney/projects/delete/'.$project->id ?>" title="delete project" class="delete-project icon-delete">Delete Draft</a>
          <? endif ?>
        <? endif ?>
        </ul>
        
        <? // PROJECT SUMMARY 
        $date = diff($project->end_date());
        if( $date )
          $time_remaining = $date->days.' d '.$date->hours.' h '.$date->minutes.' m';
        else
          $time_remaining = 'Ended';

        if( is_null($project->last_rated) )
          $last_rated = 'Not rated yet';
        else
          $last_rated = 'Rated <abbr class="timeago" title="'.$project->last_rated.'">'.date('F j, Y, g:i a', strtotime($project->last_rated)).'</abbr>';
        ?>
        <table>
        <thead>
          <tr>
            <th><span class="icon-prize">prize</span></th>
            <th><span class="icon-entries">entries</span></th>
            <th><span class="icon-time">time remaining</span></th>
            <th><span class="icon-rated">last rated</span></th>
          </tr>
        </thead>    
        <tbody>
          <tr>
            <td class="large"><?= money( $project->combinedPrizeAmounts(),true) ?></td>
            <td class="large"><?= $project->numberOfEntries() ?></td>
            <td class="large"><?= $time_remaining ?></td>
            <td class="large"><?= $last_rated ?></div>
          </tr>
        </tbody>
        </table>
      </div>
    </div>
    
    <? // SUB-NAVIGATION ?>
    <div id="subnavigation" class="container">
      <ul class="button-tabs">
        <? // TABS AVAILABLE FOR EVERYBODY ?>
        <li <?= ($page == "brief") ? 'class="current"' : '' ?>>
          <a href="<?= site_url('designtourney/project/'.url_title($project->name).'/brief/'.$project->id) ?>">Read Brief</a>
        </li>
        <? if( $this->project->published() ): ?>
        <li <?= ($page == "entries") ? 'class="current"' : '' ?>>
          <a href="<?= site_url('designtourney/project/'.url_title($project->name).'/entries/'.$project->id) ?>">View Entries</a>
        </li>
        <? endif ?>
        
        <? // CONTEST HOLDER ONLY ?>
        <? if( $this->auth_user->owns($project) ): ?>
          <? if( $this->project->published() and !$project->ended() ): ?>
          <li <?= ($page == "rating")? 'class="current"' : '' ?>>
            <a href="<?= site_url('designtourney/entries/rate/'.$project->id) ?>">Rate Entries</a>
          </li>
          <? endif ?>
        <? endif ?>
      </ul>
    </div>
  </div>

  <? // PAGE CONTENT ?>
  <div id="page-content" class="container">  
    <? if( $mktBanner and !$this->auth_user->owns($project) and $project->winnersSelected() ): ?>
      <?= $this->load->view('projects/mkt-top') ?>
    <? endif ?>

    <? $this->load->view($content_file) ?>

    <? if( $page != 'download' ): ?>
      <?= $this->load->view('projects/discussion') ?>
    <? endif ?>   
    
    <? if( $project->winnersSelected() ): ?>
      <?= $this->load->view('projects/mkt-bottom') ?>
    <? endif ?>
  </div>
</div>
