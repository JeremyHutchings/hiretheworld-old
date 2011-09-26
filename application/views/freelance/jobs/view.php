<div id="content" class="container prepend-top" itemscope="itemscope" itemtype="http://schema.org/Event">

  <? // PAGE HEADER ?>
  <div id="page-header">
    <? // TITLE ?>
    <div id="page-title">
      <!--  <a href="">< Back to wherever we came from</a> -->
      <h1 itemprop="name"><?= $job->_html->title ?></h1>  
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
      <div class="frame grey span-24 append-bottom">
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
        
        <? // JOB SUMMARY ?>
        <table>
        <thead>
          <tr>
            <th><span class="icon-prize">budget</span></th>
            <th><span class="icon-entries">applicants</span></th>
            <th><span class="icon-time">application deadline</span></th>
          </tr>
        </thead>    
        <tbody>
          <tr>
            <td class="large"><?= $job->terms('short') ?></td>
            <td class="large"><?= $job->numberOfCandidates() ?></td>
            <td class="large"><?= dateShort($job->expiry_date) ?></td>
          </tr>
        </tbody>
        </table>
      </div>
    </div>
    
    <? // SUB-NAVIGATION ?>
    <ul id="subnavigation" class="button-tabs">
      <? // TABS AVAILABLE FOR EVERYBODY ?>
      <li <?= ($page == "description") ? 'class="current"' : '' ?>>
        <a href="<?= site_url('freelance/jobs/view/'.$job->id.'/description') ?>">Job Description</a>
      </li>
      
      <? // JOB OWNER ONLY ?>
      <? if( $this->auth_user->owns($job) ): ?>
        <li <?= ($page == "candidates")? 'class="current"' : '' ?>>
          <a href="<?= site_url('freelance/jobs/view/'.$job->id.'/candidates') ?>">Applicants</a>
        </li>
      <? endif ?>
    </ul>
  </div>

  <? // PAGE CONTENT ?>
  <div id="page-content" class="container">  
    <? $this->load->view($content_file) ?>
  </div>
</div>
