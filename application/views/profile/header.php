<? // PAGE HEADER ?>
<div id="page-header">
  <? // top part ?>
  <div class = "span-15 frame grey last append-bottom">
    <div class = "span-2 relative" id = "avatar-container">
      <img src="<?= $this->user->avatar() ?>" alt ="&nbsp"/>
      <? if(!$edit): ?>
        <? $badge = $user->htwApproved(); ?>
        <? if( $badge ): ?>
          <img src="<?= $badge->url(); ?>" class="approval_badge" alt="">
        <? endif ?>
      <? endif ?>
    </div>
    <div class ="span-12 prepend-small2 last">
      <div class = "span-12 last header-xlg">
        <?= $user->displayName(true) ?>
      </div>
      <div class = "span-12 last">
        <img src="<?= site_url('application/images/flags/'.$user->address()->country()->_uri->flag()) ?>" alt="flag of <?= $user->address()->country()->_html->name ?>" title="<?= $user->address()->country()->_html->name ?>" />
        <?= $user->address()->country()->_html->name ?>
        <!-- <span class = "divider"></span>
        Local Time -->
      </div>
      <hr>
      <? if($edit): ?>
        <div class = "span-13" id = "keyword-container">
          <?= form_hidden('all_skills',json_encode($skills) ) ?>
          <form id="keywordDescription-form" action="<?= site_url('users/processProfileKeyword') ?>" method="post">
          <?= form_hidden('input_keyword', $input_keyword) ?>
          <?= form_textarea(array('name' => 'keyword_description', 'id' => 'keyword_description', 'maxlength'=>200, 'class'=>'span-12 hidden','value'=>$keyword_description)) ?>
          </form>
          <div class = "placeholder span-12" id = "keyword"><?= empty($keyword_description_html)?'<i>Tell the world what skills you have...</i>':$keyword_description_html?></div>
        </div>
      <? else: ?>
        <div class = "left" id = "keyword"><?= $keyword_description_html?></div>
      <? endif ?>
    </div>

    <? if($edit): ?>
      <div class = "relative span-12" id = "status-container">
        <form id="profileStatus-form" action="<?= site_url('users/processProfileStatus') ?>" method="post">
          <?= form_textarea(array('name' => 'status', 'id' => 'status', 'maxlength'=>140, 'class'=>'span-12')) ?>
        </form>
        <div class = "span-14 <?= empty($user->status)?'':'hidden' ?>" id = "status-placeholder">Tell the world what you are working on...</div> 
        <div class = "span-14 hidden" id = "status-box">
         <?= empty($user->status)?'Tell the world you current status or feelings...':$user->status ?>
        </div>
      </div>
    <? elseif(!empty($user->status)): ?>
      <div class = "span-14" id = "status-box">
        <?= $user->status ?>
      </div>
    <? endif ?>
    <? if($edit or !empty($featuredSkills)): ?>
      <div class = "span-15 header-lg">FEATURED SKILLS &#38; SERVICES</div>
      <div class = "span-15" id ="featured-skills-container">
        <? if(empty($featuredSkills)): ?>
          <a href = "#add-new-featured-skill" class = "add-info">+Highlight your top skills by featuring them in Skills section</a>
        <? else: ?>
          <? foreach($featuredSkills as $skill): ?>
            <a class = "action yellow narrow small append-bottom1"><?= $skill->name ?></a>
          <? endforeach ?>
        <? endif ?>
      </div>
    <? endif ?>
  </div>
  
  
  <? // Tabs ?>
  <? $viewPublic = $edit ? '' : ($owns?'/true':'') ?>
  <ul id="tabs" class="buttons dark-grey">
    <li class="first" id = "overview">
      <a href="<?= site_url('profile/'.$user->_uri->user_name.'/overview'.$viewPublic) ?>" title="Overview">Overview</a>
    </li>
    <li class="" id = "feedback">
      <a href="<?= site_url('profile/'.$user->_uri->user_name.'/feedback'.$viewPublic) ?>" title="Feedback & History">Feedback &#38; History</a>
    </li>
    <li class="last" id = "portfolio">
      <a href="<?= site_url('profile/'.$user->_uri->user_name.'/portfolio'.$viewPublic) ?>" title="Portfolio">Portfolio</a>
    </li>
  </ul>
</div>

