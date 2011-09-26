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
          <li><a href="#" id="showStats" class="icon-statistics statistics">Show Statistics</a></li>
          <li><a href="<?= site_url('freelance/jobs/edit/'.$job->id) ?>" class="update icon-edit">Edit Description</a></li>
          <li><a href="<?= site_url('freelance/jobs/delete/'.$job->id) ?>" title="delete project" class="delete icon-delete">Delete Draft</a></li>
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
