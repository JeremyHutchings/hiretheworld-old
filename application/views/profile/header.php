<? // PAGE HEADER ?>
<div id="page-header">
  <? // top part ?>
  <div class = "span-15 frame grey last append-bottom" itemscope="itemscope" itemtype="http://schema.org/Person">
    <div class = "span-2 relative" id = "avatar-container">
      <? if($edit): ?>
        <a href = "<?= site_url('settings')?>"><img itemprop="image" class="avatar" src="<?= $this->user->avatar(120) ?>" alt =""/></a>
      <? else: ?>
        <img itemprop="image" class="avatar" src="<?= $this->user->avatar(120) ?>" alt =""/>
      <? endif ?>
      <? $badge = $user->htwApproved(); ?>
      <? if( $badge ): ?>
        <img src="<?= $badge->url(); ?>" class="approval_badge" alt="">
        <span class = "approval_badge_tooltip hidden">HiretheWorld Approvided Freelancer</span>
      <? endif ?>
    </div>
    <div class ="span-12 prepend-quarter last">
      <div class = "span-12 last header-xlg" itemprop="name">
        <?= $user->displayName(true) ?>
      </div>
      <div class = "country" itemprop="nationality" itemscope="itemscope" itemtype="Country">
        <? if($edit): ?>
        <a id="settings-link" href="<?= site_url('settings') ?>">
        <? endif ?>
          <img itemprop="image" class="flag" src="<?= site_url('application/images/flags/'.$user->address()->country()->_uri->flag()) ?>" alt="" title="<?= $user->address()->country()->_html->name ?>" />
          <span itemprop="name"><?= $user->address()->country()->_html->name ?></span>
        <? if($edit): ?>
        </a>
        <? endif ?>
        <!-- <span class = "divider"></span>
        Local Time -->
      </div>
      <div id = "hourly-rate" class="last">
        <?= $this->load->view('profile/hourly-rate-section'); ?>
      </div>
      <hr>
      <? if($edit): ?>
        <div class = "span-13" id = "keyword-container">
          <?= form_hidden('all_skills',json_encode($skills) ) ?>
          <form id="keywordDescription-form" action="<?= site_url('users/processProfileKeyword') ?>" method="post">
          <?= form_hidden('input_keyword', $input_keyword) ?>
          <?= form_textarea(array('name' => 'keyword_description', 'id' => 'keyword_description', 'maxlength'=>200, 'class'=>'span-12 hidden','value'=>$keyword_description)) ?>
          </form>
          <div itemprop="description" class = "placeholder span-12" id = "keyword"><?= empty($keyword_description_html)?'<i>Tell the world what skills you have...</i>':$keyword_description_html?></div>
        </div>
        <div class = "span-12 align-right prepend-small2 hidden" id = "update-btn-container">
          <a href = "#" class = "action small narrow">Update</a>
        </div>
      <? else: ?>
        <div itemprop="description"  class = "left" id = "keyword"><?= $keyword_description_html?></div>
      <? endif ?>
    </div>

    <? if(false and $edit): ?>
      <div class = "relative span-12" id = "status-container">
        <form id="profileStatus-form" action="<?= site_url('users/processProfileStatus') ?>" method="post">
          <?= form_textarea(array('name' => 'status', 'id' => 'status', 'maxlength'=>140, 'class'=>'span-12')) ?>
        </form>
        <div class = "span-14 <?= empty($user->status)?'':'hidden' ?>" id = "status-placeholder">Tell the world what you are working on...</div>
        <div class = "span-14 hidden" id = "status-box">
        </div>
      </div>
    <? elseif(false and !empty($user->status)): ?>
      <div class = "span-14" id = "status-box">
        <?= $user->status ?>
      </div>
    <? endif ?>
    <? if($edit or !empty($featuredSkills)): ?>
      <div class = "span-15 header-lg">FEATURED SKILLS &#38; SERVICES</div>
      <div id="featured-skills-container">
      <input type="hidden" name="section_name" value="featured_skills" />
        <? if(empty($featuredSkills)): ?>
          <a href = "#add-new-featured-skill" class = "add-info">+Highlight your top skills by featuring them in Skills section</a>
        <? else: ?>
          <? foreach($featuredSkills as $skill): ?>
            <div class="featured-skill" id = "body">
              <?= form_hidden('skill_id', $skill->id) ?>
              <a class = "action yellow narrow small append-bottom1"><?= $skill->name ?></a>
            </div>
          <? endforeach ?>
        <? endif ?>
      </div>
    <? endif ?>
  </div>


  <? // Tabs ?>
  <? $viewPublic = $edit ? '' : ($owns?'/true':'') ?>
  <? $skills = $user->skills(null, 'desc'); ?>
  <? if(!$edit): ?>
  <? if(( count($portfolioObj->all($user)) > 0 )): ?>
    <? if(empty($user->employments) and empty($user->education) and empty($skills) and (strlen($user->_html->about) <= 0)): ?>
      <ul id="tabs" class="buttons dark-grey">
        <li class="first" id = "feedback">
          <a href="#" title="Feedback & History">Feedback &#38; History</a>
        </li>
        <li class="last" id = "portfolio">
        <a href="#" title="Portfolio">Portfolio</a>
      </li>
      </ul>
    <? else: ?>
      <ul id="tabs" class="buttons dark-grey">
        <li class="first" id = "overview">
          <a href="#" title="Overview">Overview</a>
        </li>
        <li class="" id = "feedback">
          <a href="#" title="Feedback & History">Feedback &#38; History</a>
        </li>
        <li class="last" id = "portfolio">
        <a href="#" title="Portfolio">Portfolio</a>
      </li>
      </ul>
    <? endif ?>
  <? else: ?>
    <? if(empty($user->employments) and empty($user->education) and empty($skills) and (strlen($user->_html->about) <= 0)): ?>
      <ul id="tabs" class="buttons dark-grey">
        <li class="first last" id = "feedback">
          <a href="#" title="Feedback & History">Feedback &#38; History</a>
        </li>
      </ul>
    <? else: ?>
      <ul id="tabs" class="buttons dark-grey">
        <li class="first" id = "overview">
          <a href="#" title="Overview">Overview</a>
        </li>
        <li class="last" id = "feedback">
          <a href="#" title="Feedback & History">Feedback &#38; History</a>
        </li>
      </ul>
    <? endif ?>
  <? endif ?>
  <? else: ?>
    <ul id="tabs" class="buttons dark-grey">
        <li class="first" id = "overview">
          <a href="#" title="Overview">Overview</a>
        </li>
        <li class="" id = "feedback">
          <a href="#" title="Feedback & History">Feedback &#38; History</a>
        </li>
        <li class="last" id = "portfolio">
        <a href="#" title="Portfolio">Portfolio</a>
      </li>
    </ul>
  <? endif ?>
</div>

